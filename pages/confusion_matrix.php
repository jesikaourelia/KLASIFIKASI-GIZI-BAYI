<?php
$page_title = 'Evaluasi Model - Confusion Matrix';
require_once '../includes/header.php';
require_once '../config/session.php';
requireAdmin();
require_once '../config/database.php';
require_once '../algorithms/knn.php';

$conn = getConnection();

// Proses evaluasi model
$evaluasi_result = null;
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['evaluasi'])) {
    $k_value = isset($_POST['k_value']) ? (int)$_POST['k_value'] : 5;
    
    // Ambil dataset latih sebagai test data (untuk evaluasi)
    $result = $conn->query("SELECT * FROM tbl_dataset_latih");
    $test_data = [];
    while ($row = $result->fetch_assoc()) {
        $test_data[] = $row;
    }
    
    if (count($test_data) > 0) {
        // Split data: ambil 80% untuk training, 20% untuk testing
        shuffle($test_data);
        $split_point = (int)(count($test_data) * 0.8);
        $training_set = array_slice($test_data, 0, $split_point);
        $testing_set = array_slice($test_data, $split_point);
        
        // Simpan training set sementara (untuk klasifikasi)
        // Lakukan klasifikasi pada testing set
        $true_positive = 0;
        $true_negative = 0;
        $false_positive = 0;
        $false_negative = 0;
        
        $confusion_matrix = [
            'Gizi Baik' => ['TP' => 0, 'TN' => 0, 'FP' => 0, 'FN' => 0],
            'Gizi Kurang' => ['TP' => 0, 'TN' => 0, 'FP' => 0, 'FN' => 0],
            'Stunting' => ['TP' => 0, 'TN' => 0, 'FP' => 0, 'FN' => 0],
            'Obesitas' => ['TP' => 0, 'TN' => 0, 'FP' => 0, 'FN' => 0]
        ];
        
        // Simpan dataset latih asli
        $original_dataset = [];
        $result = $conn->query("SELECT * FROM tbl_dataset_latih");
        while ($row = $result->fetch_assoc()) {
            $original_dataset[] = $row;
        }
        
        // Untuk setiap data testing, klasifikasi menggunakan training set
        foreach ($testing_set as $test_item) {
            $actual = $test_item['status_gizi'];
            
            // Klasifikasi menggunakan K-NN dengan training set
            $hasil = knnClassify(
                $test_item['bb'],
                $test_item['tb'],
                $test_item['usia'],
                $test_item['jenis_kelamin'],
                $k_value
            );
            
            $predicted = $hasil['status_gizi'] ?? 'Unknown';
            
            // Update confusion matrix untuk setiap kelas
            foreach (['Gizi Baik', 'Gizi Kurang', 'Stunting', 'Obesitas'] as $class) {
                if ($actual == $class && $predicted == $class) {
                    $confusion_matrix[$class]['TP']++;
                } elseif ($actual != $class && $predicted == $class) {
                    $confusion_matrix[$class]['FP']++;
                } elseif ($actual == $class && $predicted != $class) {
                    $confusion_matrix[$class]['FN']++;
                } else {
                    $confusion_matrix[$class]['TN']++;
                }
            }
        }
        
        // Hitung metrik evaluasi
        $total_tp = array_sum(array_column($confusion_matrix, 'TP'));
        $total_fp = array_sum(array_column($confusion_matrix, 'FP'));
        $total_fn = array_sum(array_column($confusion_matrix, 'FN'));
        $total_tn = array_sum(array_column($confusion_matrix, 'TN'));
        
        $total = $total_tp + $total_tn + $total_fp + $total_fn;
        $akurasi = $total > 0 ? ($total_tp + $total_tn) / $total : 0;
        
        // Hitung precision, recall, F1-score untuk setiap kelas
        $metrics = [];
        foreach ($confusion_matrix as $class => $cm) {
            $tp = $cm['TP'];
            $fp = $cm['FP'];
            $fn = $cm['FN'];
            
            $precision = ($tp + $fp) > 0 ? $tp / ($tp + $fp) : 0;
            $recall = ($tp + $fn) > 0 ? $tp / ($tp + $fn) : 0;
            $f1_score = ($precision + $recall) > 0 ? 2 * ($precision * $recall) / ($precision + $recall) : 0;
            
            $metrics[$class] = [
                'precision' => $precision,
                'recall' => $recall,
                'f1_score' => $f1_score
            ];
        }
        
        // Simpan hasil evaluasi ke database
        $stmt = $conn->prepare("INSERT INTO tbl_confusion_matrix (`tp`, `tn`, `fp`, `fn`, `akurasi`, `precision`, `recall`, `f1_score`)VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $avg_precision = array_sum(array_column($metrics, 'precision')) / count($metrics);
        $avg_recall = array_sum(array_column($metrics, 'recall')) / count($metrics);
        $avg_f1 = array_sum(array_column($metrics, 'f1_score')) / count($metrics);
        $stmt->bind_param("iiiidddd", $total_tp, $total_tn, $total_fp, $total_fn, $akurasi, $avg_precision, $avg_recall, $avg_f1);
        $stmt->execute();
        $stmt->close();
        
        $evaluasi_result = [
            'confusion_matrix' => $confusion_matrix,
            'metrics' => $metrics,
            'akurasi' => $akurasi,
            'total_tp' => $total_tp,
            'total_tn' => $total_tn,
            'total_fp' => $total_fp,
            'total_fn' => $total_fn,
            'total_samples' => count($testing_set),
            'k_value' => $k_value
        ];
    }
}

// Ambil riwayat evaluasi
$result = $conn->query("SELECT * FROM tbl_confusion_matrix ORDER BY tanggal_evaluasi DESC LIMIT 10");
$riwayat = [];
while ($row = $result->fetch_assoc()) {
    $riwayat[] = $row;
}

closeConnection($conn);
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-bar-chart-fill"></i> Evaluasi Model - Confusion Matrix</h2>
        <p class="text-muted">Evaluasi akurasi algoritma K-NN menggunakan confusion matrix</p>
    </div>
</div>

<!-- Form Evaluasi -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-calculator"></i> Jalankan Evaluasi</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="k_value" class="form-label">Nilai K <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="k_value" name="k_value" value="5" min="3" max="15" required>
                    <small class="text-muted">Jumlah tetangga terdekat untuk klasifikasi</small>
                </div>
                <div class="col-md-8 mb-3 d-flex align-items-end">
                    <button type="submit" name="evaluasi" class="btn btn-primary">
                        <i class="bi bi-play-fill"></i> Jalankan Evaluasi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($evaluasi_result): ?>
<!-- Hasil Evaluasi -->
<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="bi bi-check-circle-fill"></i> Hasil Evaluasi</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white text-center">
                    <div class="card-body">
                        <h6>Akurasi</h6>
                        <h2><?php echo number_format($evaluasi_result['akurasi'] * 100, 2); ?>%</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white text-center">
                    <div class="card-body">
                        <h6>Total Samples</h6>
                        <h2><?php echo $evaluasi_result['total_samples']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white text-center">
                    <div class="card-body">
                        <h6>K-Value</h6>
                        <h2><?php echo $evaluasi_result['k_value']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white text-center">
                    <div class="card-body">
                        <h6>True Positive</h6>
                        <h2><?php echo $evaluasi_result['total_tp']; ?></h2>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Confusion Matrix Table -->
        <h5 class="mb-3">Confusion Matrix per Kelas</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kelas</th>
                        <th>True Positive (TP)</th>
                        <th>True Negative (TN)</th>
                        <th>False Positive (FP)</th>
                        <th>False Negative (FN)</th>
                        <th>Precision</th>
                        <th>Recall</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($evaluasi_result['confusion_matrix'] as $class => $cm): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($class); ?></strong></td>
                        <td><?php echo $cm['TP']; ?></td>
                        <td><?php echo $cm['TN']; ?></td>
                        <td><?php echo $cm['FP']; ?></td>
                        <td><?php echo $cm['FN']; ?></td>
                        <td><?php echo number_format($evaluasi_result['metrics'][$class]['precision'] * 100, 2); ?>%</td>
                        <td><?php echo number_format($evaluasi_result['metrics'][$class]['recall'] * 100, 2); ?>%</td>
                        <td><?php echo number_format($evaluasi_result['metrics'][$class]['f1_score'] * 100, 2); ?>%</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Riwayat Evaluasi -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Riwayat Evaluasi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped data-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>Tanggal</th>
                        <th>TP</th>
                        <th>TN</th>
                        <th>FP</th>
                        <th>FN</th>
                        <th>Akurasi</th>
                        <th>Precision</th>
                        <th>Recall</th>
                        <th>F1-Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted">Belum ada riwayat evaluasi</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayat as $item): ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($item['tanggal_evaluasi'])); ?></td>
                            <td><?php echo $item['tp']; ?></td>
                            <td><?php echo $item['tn']; ?></td>
                            <td><?php echo $item['fp']; ?></td>
                            <td><?php echo $item['fn']; ?></td>
                            <td><strong><?php echo number_format($item['akurasi'] * 100, 2); ?>%</strong></td>
                            <td><?php echo number_format($item['precision'] * 100, 2); ?>%</td>
                            <td><?php echo number_format($item['recall'] * 100, 2); ?>%</td>
                            <td><?php echo number_format($item['f1_score'] * 100, 2); ?>%</td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

