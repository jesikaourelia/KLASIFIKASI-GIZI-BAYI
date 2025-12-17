<?php
$page_title = 'Tambah Dataset Latih';
require_once '../includes/header.php';
require_once '../config/session.php';
requireAdmin();
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $bb = (float)($_POST['bb'] ?? 0);
    $tb = (float)($_POST['tb'] ?? 0);
    $usia = (int)($_POST['usia'] ?? 0);
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $status_gizi = $_POST['status_gizi'] ?? '';
    
    if ($bb <= 0 || $tb <= 0 || $usia <= 0 || empty($jenis_kelamin) || empty($status_gizi)) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO tbl_dataset_latih (bb, tb, usia, jenis_kelamin, status_gizi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ddiss", $bb, $tb, $usia, $jenis_kelamin, $status_gizi);
        
        if ($stmt->execute()) {
            $success = 'Data dataset berhasil ditambahkan!';
            echo "<script>setTimeout(() => window.location.href='dataset.php', 1500);</script>";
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
        <h2><i class="bi bi-database-add"></i> Tambah Dataset Latih</h2>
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
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="bb" class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="bb" name="bb" min="0.1" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tb" class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="tb" name="tb" min="0.1" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="usia" class="form-label">Usia (bulan) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="usia" name="usia" min="1" max="60" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status_gizi" class="form-label">Status Gizi <span class="text-danger">*</span></label>
                        <select class="form-select" id="status_gizi" name="status_gizi" required>
                            <option value="">Pilih Status Gizi</option>
                            <option value="Gizi Baik">Gizi Baik</option>
                            <option value="Gizi Kurang">Gizi Kurang</option>
                            <option value="Stunting">Stunting</option>
                            <option value="Obesitas">Obesitas</option>
                        </select>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="simpan" class="btn btn-primary">
                            <i class="bi bi-save-fill"></i> Simpan
                        </button>
                        <a href="dataset.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

