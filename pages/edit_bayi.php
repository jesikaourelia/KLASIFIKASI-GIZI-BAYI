<?php
$page_title = 'Edit Data Bayi';
require_once '../includes/header.php';
require_once '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';
$success = '';

// Ambil data bayi
$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM tbl_data_bayi WHERE id_bayi = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$bayi = $result->fetch_assoc();
$stmt->close();

if (!$bayi) {
    header('Location: data_bayi.php');
    exit();
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $nama_bayi = trim($_POST['nama_bayi'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $usia_bulan = (int)($_POST['usia_bulan'] ?? 0);
    $berat_badan = (float)($_POST['berat_badan'] ?? 0);
    $tinggi_badan = (float)($_POST['tinggi_badan'] ?? 0);
    $tanggal_input = $_POST['tanggal_input'] ?? date('Y-m-d');
    
    if (empty($nama_bayi) || empty($jenis_kelamin) || $usia_bulan <= 0 || $berat_badan <= 0 || $tinggi_badan <= 0) {
        $error = 'Semua field harus diisi dengan benar!';
    } else {
        $stmt = $conn->prepare("UPDATE tbl_data_bayi SET nama_bayi=?, jenis_kelamin=?, usia_bulan=?, berat_badan=?, tinggi_badan=?, tanggal_input=? WHERE id_bayi=?");
        $stmt->bind_param("ssiddsi", $nama_bayi, $jenis_kelamin, $usia_bulan, $berat_badan, $tinggi_badan, $tanggal_input, $id);
        
        if ($stmt->execute()) {
            $success = 'Data bayi berhasil diupdate!';
            echo "<script>setTimeout(() => window.location.href='data_bayi.php', 1500);</script>";
        } else {
            $error = 'Gagal mengupdate data: ' . $conn->error;
        }
        $stmt->close();
    }
}

closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-pencil-fill"></i> Edit Data Bayi</h2>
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
                    <div class="mb-3">
                        <label for="nama_bayi" class="form-label">Nama Bayi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_bayi" name="nama_bayi" value="<?php echo htmlspecialchars($bayi['nama_bayi']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="L" <?php echo $bayi['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?php echo $bayi['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="usia_bulan" class="form-label">Usia (bulan) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="usia_bulan" name="usia_bulan" value="<?php echo $bayi['usia_bulan']; ?>" min="1" max="60" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="berat_badan" class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="berat_badan" name="berat_badan" value="<?php echo $bayi['berat_badan']; ?>" min="0.1" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" id="tinggi_badan" name="tinggi_badan" value="<?php echo $bayi['tinggi_badan']; ?>" min="0.1" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_input" class="form-label">Tanggal Input</label>
                        <input type="date" class="form-control" id="tanggal_input" name="tanggal_input" value="<?php echo $bayi['tanggal_input']; ?>" required>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" name="update" class="btn btn-primary">
                            <i class="bi bi-save-fill"></i> Update
                        </button>
                        <a href="data_bayi.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

