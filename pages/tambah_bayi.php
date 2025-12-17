<?php
$page_title = 'Tambah Data Bayi';
require_once '../includes/header.php';
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $nama_bayi = trim($_POST['nama_bayi'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $usia_bulan = (int)($_POST['usia_bulan'] ?? 0);
    $berat_badan = (float)($_POST['berat_badan'] ?? 0);
    $tinggi_badan = (float)($_POST['tinggi_badan'] ?? 0);
    $tanggal_input = $_POST['tanggal_input'] ?? date('Y-m-d');
    
    // Validasi
    if (empty($nama_bayi) || empty($jenis_kelamin) || $usia_bulan <= 0 || $berat_badan <= 0 || $tinggi_badan <= 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO tbl_data_bayi (nama_bayi, jenis_kelamin, usia_bulan, berat_badan, tinggi_badan, tanggal_input, id_user_input) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $user_id = $_SESSION['user_id'];
        $stmt->bind_param("ssiddsi", $nama_bayi, $jenis_kelamin, $usia_bulan, $berat_badan, $tinggi_badan, $tanggal_input, $user_id);
        
        if ($stmt->execute()) {
            $success = 'Data bayi berhasil ditambahkan!';
            echo "<script>setTimeout(() => window.location.href='data_bayi.php', 1500);</script>";
        } else {
            $error = 'Gagal menambahkan data: ' . $conn->error;
        }
        $stmt->close();
        closeConnection($conn);
    }
}
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-person-plus-fill"></i> Tambah Data Bayi</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="formTambahBayi">
                    <div class="mb-3">
                        <label for="nama_bayi" class="form-label">Nama Bayi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_bayi" name="nama_bayi" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="usia_bulan" class="form-label">Usia (bulan) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="usia_bulan" name="usia_bulan" min="1" max="60" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="berat_badan" class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="berat_badan" name="berat_badan" min="0.1" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="tinggi_badan" name="tinggi_badan" min="0.1" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_input" class="form-label">Tanggal Input</label>
                        <input type="date" class="form-control" id="tanggal_input" name="tanggal_input" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="simpan" class="btn btn-primary">
                            <i class="bi bi-save-fill"></i> Simpan
                        </button>
                        <a href="data_bayi.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle-fill"></i> Informasi</h6>
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    <strong>Catatan:</strong><br>
                    • Pastikan data yang diinput sudah benar<br>
                    • Usia dalam satuan bulan (1-60 bulan)<br>
                    • Berat badan dalam kilogram (kg)<br>
                    • Tinggi badan dalam sentimeter (cm)<br>
                    • Data ini akan digunakan untuk klasifikasi status gizi
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

