<?php
$page_title = 'Data Bayi';
require_once '../includes/header.php';
require_once '../config/database.php';

$conn = getConnection();

// Proses hapus
if (isset($_GET['hapus']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM tbl_data_bayi WHERE id_bayi = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>Swal.fire({icon: 'success', title: 'Berhasil', text: 'Data berhasil dihapus!'}).then(() => window.location.href='data_bayi.php');</script>";
    }
    $stmt->close();
}

// Ambil semua data bayi
$result = $conn->query("SELECT * FROM tbl_data_bayi ORDER BY tanggal_input DESC");
$data_bayi = [];
while ($row = $result->fetch_assoc()) {
    $data_bayi[] = $row;
}

closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-people-fill"></i> Data Bayi</h2>
            <a href="tambah_bayi.php" class="btn btn-primary">
                <i class="bi bi-plus-circle-fill"></i> Tambah Data Bayi
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bayi</th>
                        <th>Jenis Kelamin</th>
                        <th>Usia (bulan)</th>
                        <th>Berat Badan (kg)</th>
                        <th>Tinggi Badan (cm)</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data_bayi)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data bayi</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($data_bayi as $bayi): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($bayi['nama_bayi']); ?></td>
                            <td><?php echo $bayi['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></td>
                            <td><?php echo $bayi['usia_bulan']; ?></td>
                            <td><?php echo number_format($bayi['berat_badan'], 2); ?></td>
                            <td><?php echo number_format($bayi['tinggi_badan'], 2); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($bayi['tanggal_input'])); ?></td>
                            <td>
                                <a href="edit_bayi.php?id=<?php echo $bayi['id_bayi']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="?hapus=1&id=<?php echo $bayi['id_bayi']; ?>" 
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

