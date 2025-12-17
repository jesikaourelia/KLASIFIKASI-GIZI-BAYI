<?php
$page_title = 'Laporan';
require_once '../includes/header.php';
require_once '../config/database.php';

$conn = getConnection();

// Ambil semua hasil klasifikasi
$result = $conn->query("SELECT k.*, b.nama_bayi, b.jenis_kelamin, b.usia_bulan, b.berat_badan, b.tinggi_badan, b.tanggal_input
                        FROM tbl_klasifikasi k
                        JOIN tbl_data_bayi b ON k.id_bayi = b.id_bayi
                        ORDER BY k.tanggal_klasifikasi DESC");
$laporan = [];
while ($row = $result->fetch_assoc()) {
    $laporan[] = $row;
}

// Statistik untuk chart
$result = $conn->query("SELECT status_gizi, COUNT(*) as jumlah FROM tbl_klasifikasi GROUP BY status_gizi");
$chart_data = [];
while ($row = $result->fetch_assoc()) {
    $chart_data[$row['status_gizi']] = $row['jumlah'];
}

// Data untuk grafik pertumbuhan (berdasarkan tanggal)
$result = $conn->query("SELECT DATE(tanggal_klasifikasi) as tanggal, COUNT(*) as jumlah 
                        FROM tbl_klasifikasi 
                        GROUP BY DATE(tanggal_klasifikasi) 
                        ORDER BY tanggal DESC 
                        LIMIT 30");
$growth_data = [];
while ($row = $result->fetch_assoc()) {
    $growth_data[] = $row;
}

closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2><i class="bi bi-graph-up"></i> Laporan Klasifikasi</h2>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer-fill"></i> Cetak Laporan
            </button>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row mb-4">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pie-chart-fill"></i> Distribusi Status Gizi</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart-fill"></i> Trend Klasifikasi (30 Hari Terakhir)</h5>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Laporan -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-table"></i> Data Laporan Klasifikasi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bayi</th>
                        <th>Jenis Kelamin</th>
                        <th>Usia (bln)</th>
                        <th>BB (kg)</th>
                        <th>TB (cm)</th>
                        <th>Status Gizi</th>
                        <th>K-Value</th>
                        <th>Tanggal Klasifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($laporan)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada data laporan</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($laporan as $item): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($item['nama_bayi']); ?></td>
                            <td><?php echo $item['jenis_kelamin'] == 'L' ? 'L' : 'P'; ?></td>
                            <td><?php echo $item['usia_bulan']; ?></td>
                            <td><?php echo number_format($item['berat_badan'], 2); ?></td>
                            <td><?php echo number_format($item['tinggi_badan'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $item['status_gizi'] == 'Gizi Baik' ? 'success' : 
                                        ($item['status_gizi'] == 'Gizi Kurang' ? 'warning' : 
                                        ($item['status_gizi'] == 'Stunting' ? 'danger' : 'info')); 
                                ?>">
                                    <?php echo htmlspecialchars($item['status_gizi']); ?>
                                </span>
                            </td>
                            <td><?php echo $item['k_value']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($item['tanggal_klasifikasi'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Chart Distribusi Status Gizi
const ctx1 = document.getElementById('statusChart').getContext('2d');
const statusData = <?php echo json_encode($chart_data); ?>;
const labels1 = Object.keys(statusData);
const data1 = Object.values(statusData);
const colors1 = {
    'Gizi Baik': 'rgba(40, 167, 69, 0.8)',
    'Gizi Kurang': 'rgba(255, 193, 7, 0.8)',
    'Stunting': 'rgba(220, 53, 69, 0.8)',
    'Obesitas': 'rgba(23, 162, 184, 0.8)'
};

new Chart(ctx1, {
    type: 'doughnut',
    data: {
        labels: labels1,
        datasets: [{
            data: data1,
            backgroundColor: labels1.map(label => colors1[label] || 'rgba(128, 128, 128, 0.8)'),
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

// Chart Trend
const ctx2 = document.getElementById('trendChart').getContext('2d');
const trendData = <?php echo json_encode($growth_data); ?>;
const labels2 = trendData.map(item => new Date(item.tanggal).toLocaleDateString('id-ID', {day: 'numeric', month: 'short'}));
const data2 = trendData.map(item => item.jumlah);

new Chart(ctx2, {
    type: 'line',
    data: {
        labels: labels2,
        datasets: [{
            label: 'Jumlah Klasifikasi',
            data: data2,
            borderColor: 'rgba(102, 126, 234, 1)',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>

