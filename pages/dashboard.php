<?php
$page_title = 'Dashboard';
require_once '../includes/header.php';
require_once '../config/database.php';

$conn = getConnection();

// Statistik umum
$stats = [];

// Total data bayi
$result = $conn->query("SELECT COUNT(*) as total FROM tbl_data_bayi");
$stats['total_bayi'] = $result->fetch_assoc()['total'];

// Total klasifikasi
$result = $conn->query("SELECT COUNT(*) as total FROM tbl_klasifikasi");
$stats['total_klasifikasi'] = $result->fetch_assoc()['total'];

// Total dataset latih
$result = $conn->query("SELECT COUNT(*) as total FROM tbl_dataset_latih");
$stats['total_dataset'] = $result->fetch_assoc()['total'];

// Statistik status gizi
$result = $conn->query("SELECT status_gizi, COUNT(*) as jumlah FROM tbl_klasifikasi GROUP BY status_gizi");
$status_gizi = [];
while ($row = $result->fetch_assoc()) {
    $status_gizi[$row['status_gizi']] = $row['jumlah'];
}

// Data untuk chart (5 klasifikasi terakhir)
$result = $conn->query("SELECT k.*, b.nama_bayi, b.tanggal_input 
                        FROM tbl_klasifikasi k 
                        JOIN tbl_data_bayi b ON k.id_bayi = b.id_bayi 
                        ORDER BY k.tanggal_klasifikasi DESC 
                        LIMIT 5");
$recent_classifications = [];
while ($row = $result->fetch_assoc()) {
    $recent_classifications[] = $row;
}

closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
        <p class="text-muted">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</p>
    </div>
</div>

<!-- Statistik Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Data Bayi</h6>
                        <h2 class="mb-0"><?php echo $stats['total_bayi']; ?></h2>
                    </div>
                    <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Total Klasifikasi</h6>
                        <h2 class="mb-0"><?php echo $stats['total_klasifikasi']; ?></h2>
                    </div>
                    <i class="bi bi-calculator-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Dataset Latih</h6>
                        <h2 class="mb-0"><?php echo $stats['total_dataset']; ?></h2>
                    </div>
                    <i class="bi bi-database-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Status Gizi</h6>
                        <h2 class="mb-0"><?php echo count($status_gizi); ?></h2>
                    </div>
                    <i class="bi bi-pie-chart-fill" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart Status Gizi -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart-fill"></i> Distribusi Status Gizi</h5>
            </div>
            <div class="card-body">
                <canvas id="statusGiziChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Klasifikasi Terbaru -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Klasifikasi Terbaru</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recent_classifications)): ?>
                    <p class="text-muted text-center">Belum ada data klasifikasi</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nama Bayi</th>
                                    <th>Status Gizi</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_classifications as $item): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['nama_bayi']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $item['status_gizi'] == 'Gizi Baik' ? 'success' : 
                                                ($item['status_gizi'] == 'Gizi Kurang' ? 'warning' : 
                                                ($item['status_gizi'] == 'Stunting' ? 'danger' : 'info')); 
                                        ?>">
                                            <?php echo htmlspecialchars($item['status_gizi']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($item['tanggal_klasifikasi'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Chart Status Gizi
const ctx = document.getElementById('statusGiziChart').getContext('2d');
const statusGiziData = <?php echo json_encode($status_gizi); ?>;
const labels = Object.keys(statusGiziData);
const data = Object.values(statusGiziData);
const colors = {
    'Gizi Baik': 'rgba(40, 167, 69, 0.8)',
    'Gizi Kurang': 'rgba(255, 193, 7, 0.8)',
    'Stunting': 'rgba(220, 53, 69, 0.8)',
    'Obesitas': 'rgba(23, 162, 184, 0.8)'
};

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: labels.map(label => colors[label] || 'rgba(128, 128, 128, 0.8)'),
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

