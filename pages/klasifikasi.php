<?php
$page_title = 'Klasifikasi Status Gizi';
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../algorithms/knn.php';

$error = '';
$hasil_klasifikasi = null;
$rekomendasi = null;

// Proses klasifikasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['klasifikasi'])) {
    $id_bayi = isset($_POST['id_bayi']) ? (int)$_POST['id_bayi'] : 0;
    $k_value = isset($_POST['k_value']) ? (int)$_POST['k_value'] : 5;
    
    if ($id_bayi > 0) {
        // Ambil data bayi
        $conn = getConnection();
        $stmt = $conn->prepare("SELECT * FROM tbl_data_bayi WHERE id_bayi = ?");
        $stmt->bind_param("i", $id_bayi);
        $stmt->execute();
        $result = $stmt->get_result();
        $bayi = $result->fetch_assoc();
        $stmt->close();
        
        if ($bayi) {
            // Lakukan klasifikasi K-NN
            $hasil = knnClassify(
                $bayi['berat_badan'],
                $bayi['tinggi_badan'],
                $bayi['usia_bulan'],
                $bayi['jenis_kelamin'],
                $k_value
            );
            
            if ($hasil['status'] == 'success') {
                // Simpan hasil klasifikasi ke database
                $confidence = isset($hasil['confidence']) ? $hasil['confidence'] : null;
                $stmt = $conn->prepare("INSERT INTO tbl_klasifikasi (id_bayi, status_gizi, k_value, confidence) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isid", $id_bayi, $hasil['status_gizi'], $k_value, $confidence);
                $stmt->execute();
                $stmt->close();
                
                $hasil_klasifikasi = $hasil;
                $rekomendasi = getRecommendation($hasil['status_gizi']);
            } else {
                $error = $hasil['message'];
            }
        } else {
            $error = 'Data bayi tidak ditemukan!';
        }
        closeConnection($conn);
    } else {
        $error = 'Pilih data bayi terlebih dahulu!';
    }
}

// Ambil semua data bayi untuk dropdown
$conn = getConnection();
$result = $conn->query("SELECT * FROM tbl_data_bayi ORDER BY nama_bayi ASC");
$data_bayi = [];
while ($row = $result->fetch_assoc()) {
    $data_bayi[] = $row;
}
closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-calculator-fill"></i> Klasifikasi Status Gizi</h2>
        <p class="text-muted">Klasifikasi status gizi bayi menggunakan algoritma K-Nearest Neighbors (K-NN)</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Form Klasifikasi -->
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-input-cursor-text"></i> Input Data</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="formKlasifikasi">
                    <div class="mb-3">
                        <label for="id_bayi" class="form-label">Pilih Data Bayi <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_bayi" name="id_bayi" required>
                            <option value="">-- Pilih Data Bayi --</option>
                            <?php foreach ($data_bayi as $bayi): ?>
                                <option value="<?php echo $bayi['id_bayi']; ?>" 
                                        data-bb="<?php echo $bayi['berat_badan']; ?>"
                                        data-tb="<?php echo $bayi['tinggi_badan']; ?>"
                                        data-usia="<?php echo $bayi['usia_bulan']; ?>"
                                        data-jk="<?php echo $bayi['jenis_kelamin']; ?>">
                                    <?php echo htmlspecialchars($bayi['nama_bayi']); ?> 
                                    (<?php echo $bayi['jenis_kelamin'] == 'L' ? 'L' : 'P'; ?>, 
                                    <?php echo $bayi['usia_bulan']; ?> bln, 
                                    BB: <?php echo $bayi['berat_badan']; ?> kg, 
                                    TB: <?php echo $bayi['tinggi_badan']; ?> cm)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="k_value" class="form-label">Nilai K (Jumlah Tetangga) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="k_value" name="k_value" value="5" min="3" max="15" required>
                        <small class="text-muted">Rekomendasi: 5 (default)</small>
                    </div>
                    
                    <div id="previewData" class="alert alert-info" style="display: none;">
                        <strong>Preview Data:</strong><br>
                        <span id="previewText"></span>
                    </div>
                    
                    <button type="submit" name="klasifikasi" class="btn btn-primary w-100">
                        <i class="bi bi-play-fill"></i> Proses Klasifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Hasil Klasifikasi -->
    <div class="col-md-7 mb-4">
        <?php if ($hasil_klasifikasi): ?>
            <div class="card mb-3">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle-fill"></i> Hasil Klasifikasi</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h3 class="mb-2">
                            <span class="badge bg-<?php 
                                echo $hasil_klasifikasi['status_gizi'] == 'Gizi Baik' ? 'success' : 
                                    ($hasil_klasifikasi['status_gizi'] == 'Gizi Kurang' ? 'warning' : 
                                    ($hasil_klasifikasi['status_gizi'] == 'Stunting' ? 'danger' : 'info')); 
                            ?> fs-4">
                                <?php echo htmlspecialchars($hasil_klasifikasi['status_gizi']); ?>
                            </span>
                        </h3>
                        <p class="text-muted mb-0">
                            Confidence: <strong><?php echo number_format($hasil_klasifikasi['confidence'], 2); ?>%</strong><br>
                            K-Value: <strong><?php echo $hasil_klasifikasi['k_value']; ?></strong>
                        </p>
                    </div>
                    
                    <hr>
                    
                    <h6><i class="bi bi-info-circle"></i> Detail Voting:</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Status Gizi</th>
                                    <th>Jumlah Vote</th>
                                    <th>Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($hasil_klasifikasi['votes'] as $status => $vote): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($status); ?></td>
                                    <td><?php echo $vote; ?></td>
                                    <td><?php echo number_format(($vote / $hasil_klasifikasi['k_value']) * 100, 2); ?>%</td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php if ($rekomendasi): ?>
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-lightbulb-fill"></i> Rekomendasi</h5>
                </div>
                <div class="card-body">
                    <h6><?php echo htmlspecialchars($rekomendasi['title']); ?></h6>
                    <p><?php echo htmlspecialchars($rekomendasi['message']); ?></p>
                    <hr>
                    <h6>Tindakan yang Disarankan:</h6>
                    <ul>
                        <?php foreach ($rekomendasi['actions'] as $action): ?>
                            <li><?php echo htmlspecialchars($action); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center text-muted">
                    <i class="bi bi-info-circle" style="font-size: 3rem;"></i>
                    <p class="mt-3">Pilih data bayi dan klik "Proses Klasifikasi" untuk melihat hasil</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Preview data saat memilih bayi
document.getElementById('id_bayi').addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    if (option.value) {
        const bb = option.getAttribute('data-bb');
        const tb = option.getAttribute('data-tb');
        const usia = option.getAttribute('data-usia');
        const jk = option.getAttribute('data-jk');
        
        document.getElementById('previewData').style.display = 'block';
        document.getElementById('previewText').innerHTML = 
            `Nama: ${option.text.split('(')[0].trim()}<br>` +
            `Jenis Kelamin: ${jk == 'L' ? 'Laki-laki' : 'Perempuan'}<br>` +
            `Usia: ${usia} bulan<br>` +
            `Berat Badan: ${bb} kg<br>` +
            `Tinggi Badan: ${tb} cm`;
    } else {
        document.getElementById('previewData').style.display = 'none';
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

