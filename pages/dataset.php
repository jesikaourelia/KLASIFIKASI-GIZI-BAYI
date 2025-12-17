<?php
$page_title = 'Dataset Latih';
require_once '../includes/header.php';
require_once '../config/session.php';
requireAdmin(); // Hanya admin yang bisa akses
require_once '../config/database.php';

$conn = getConnection();

// Proses hapus
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM tbl_dataset_latih WHERE id_dataset = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>Swal.fire({icon: 'success', title: 'Berhasil', text: 'Data berhasil dihapus!'}).then(() => window.location.href='dataset.php');</script>";
    }
    $stmt->close();
}

// Ambil semua dataset
$result = $conn->query("SELECT * FROM tbl_dataset_latih ORDER BY created_at DESC");
$dataset = [];
while ($row = $result->fetch_assoc()) {
    $dataset[] = $row;
}

// Statistik dataset
$result = $conn->query("SELECT status_gizi, COUNT(*) as jumlah FROM tbl_dataset_latih GROUP BY status_gizi");
$statistik = [];
while ($row = $result->fetch_assoc()) {
    $statistik[$row['status_gizi']] = $row['jumlah'];
}

closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-database-fill"></i> Dataset Latih</h2>
            <a href="tambah_dataset.php" class="btn btn-primary">
                <i class="bi bi-plus-circle-fill"></i> Tambah Data
            </a>
        </div>
        <p class="text-muted">Kelola dataset training untuk algoritma K-NN</p>
    </div>
</div>

<!-- Statistik Dataset -->
<div class="row mb-4">
    <?php foreach ($statistik as $status => $jumlah): ?>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <h5><?php echo htmlspecialchars($status); ?></h5>
                <h2 class="text-primary"><?php echo $jumlah; ?></h2>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Berat Badan (kg)</th>
                        <th>Tinggi Badan (cm)</th>
                        <th>Usia (bulan)</th>
                        <th>Jenis Kelamin</th>
                        <th>Status Gizi</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dataset)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data dataset</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($dataset as $data): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo number_format($data['bb'], 2); ?></td>
                            <td><?php echo number_format($data['tb'], 2); ?></td>
                            <td><?php echo $data['usia']; ?></td>
                            <td><?php echo $data['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $data['status_gizi'] == 'Gizi Baik' ? 'success' : 
                                        ($data['status_gizi'] == 'Gizi Kurang' ? 'warning' : 
                                        ($data['status_gizi'] == 'Stunting' ? 'danger' : 'info')); 
                                ?>">
                                    <?php echo htmlspecialchars($data['status_gizi']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($data['created_at'])); ?></td>
                            <td>
                                <a href="edit_dataset.php?id=<?php echo $data['id_dataset']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="?hapus=1&id=<?php echo $data['id_dataset']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus data ini?');">
                                    <i class="bi bi-trash-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

