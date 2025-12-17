<?php
$page_title = 'Hasil Klasifikasi Status Gizi';
require_once '../../includes/user_header.php';
require_once '../../algorithms/zscore_calculator.php';

$error = '';
$hasil = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_anak = trim($_POST['nama_anak'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $usia_bulan = (int)($_POST['usia_bulan'] ?? 0);
    $berat_badan = (float)($_POST['berat_badan'] ?? 0);
    $tinggi_badan = (float)($_POST['tinggi_badan'] ?? 0);
    
    // Z-Score (jika diinput manual)
    $zscore_bbu = !empty($_POST['zscore_bbu']) ? (float)$_POST['zscore_bbu'] : null;
    $zscore_tbu = !empty($_POST['zscore_tbu']) ? (float)$_POST['zscore_tbu'] : null;
    $zscore_bbtb = !empty($_POST['zscore_bbtb']) ? (float)$_POST['zscore_bbtb'] : null;
    $zscore_imtu = !empty($_POST['zscore_imtu']) ? (float)$_POST['zscore_imtu'] : null;
    
    // Validasi
    if (empty($nama_anak) || empty($jenis_kelamin) || $usia_bulan <= 0 || $berat_badan <= 0 || $tinggi_badan <= 0) {
        $error = 'Semua field wajib harus diisi dengan benar!';
    } else {
        // Hitung Z-Score jika tidak diinput manual
        if ($zscore_bbu === null) {
            $zscore_bbu = calculateBBU($berat_badan, $usia_bulan, $jenis_kelamin);
        }
        if ($zscore_tbu === null) {
            $zscore_tbu = calculateTBU($tinggi_badan, $usia_bulan, $jenis_kelamin);
        }
        if ($zscore_bbtb === null) {
            $zscore_bbtb = calculateBBTB($berat_badan, $tinggi_badan, $jenis_kelamin);
        }
        if ($zscore_imtu === null) {
            $zscore_imtu = calculateIMTU($berat_badan, $tinggi_badan, $usia_bulan, $jenis_kelamin);
        }
        
        // Interpretasi setiap Z-Score
        $hasil = [
            'nama_anak' => $nama_anak,
            'jenis_kelamin' => $jenis_kelamin,
            'usia_bulan' => $usia_bulan,
            'berat_badan' => $berat_badan,
            'tinggi_badan' => $tinggi_badan,
            'bbu' => interpretasiZScore($zscore_bbu, 'BBU'),
            'tbu' => interpretasiZScore($zscore_tbu, 'TBU'),
            'bbtb' => interpretasiZScore($zscore_bbtb, 'BBTB'),
            'imtu' => interpretasiZScore($zscore_imtu, 'IMTU')
        ];
    }
} else {
    header('Location: dashboard.php');
    exit();
}
?>
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-clipboard-check-fill"></i> Hasil Klasifikasi Status Gizi</h2>
        <p class="text-muted">Hasil analisis berdasarkan 4 indeks antropometri</p>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?php echo htmlspecialchars($error); ?>
        <a href="dashboard.php" class="btn btn-sm btn-outline-danger ms-2">Kembali</a>
    </div>
<?php elseif ($hasil): ?>
    <!-- Informasi Anak -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-person-fill"></i> Data Anak</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Nama:</strong><br>
                    <?php echo htmlspecialchars($hasil['nama_anak']); ?>
                </div>
                <div class="col-md-3">
                    <strong>Jenis Kelamin:</strong><br>
                    <?php echo $hasil['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                </div>
                <div class="col-md-2">
                    <strong>Usia:</strong><br>
                    <?php echo $hasil['usia_bulan']; ?> bulan
                </div>
                <div class="col-md-2">
                    <strong>Berat Badan:</strong><br>
                    <?php echo number_format($hasil['berat_badan'], 2); ?> kg
                </div>
                <div class="col-md-2">
                    <strong>Tinggi Badan:</strong><br>
                    <?php echo number_format($hasil['tinggi_badan'], 2); ?> cm
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hasil 4 Indeks -->
    <div class="row">
        <!-- BB/U -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-<?php echo $hasil['bbu']['warna']; ?> text-white">
                    <h5 class="mb-0"><i class="bi bi-1-circle-fill"></i> BB/U (Berat Badan menurut Umur)</h5>
                </div>
                <div class="card-body text-center">
                    <h2 class="text-<?php echo $hasil['bbu']['warna']; ?>">
                        <?php echo number_format($hasil['bbu']['zscore'], 2); ?>
                    </h2>
                    <h5 class="mb-2">
                        <span class="badge bg-<?php echo $hasil['bbu']['warna']; ?>">
                            <?php echo htmlspecialchars($hasil['bbu']['kategori']); ?>
                        </span>
                    </h5>
                    <p class="lead mb-0"><?php echo htmlspecialchars($hasil['bbu']['status']); ?></p>
                    <hr>
                    <p class="small text-muted mb-0">
                        Mengidentifikasi masalah gizi berupa kekurangan atau sangat kekurangan gizi. 
                        Langkah awal dalam skrining gizi.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- TB/U -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-<?php echo $hasil['tbu']['warna']; ?> text-white">
                    <h5 class="mb-0"><i class="bi bi-2-circle-fill"></i> TB/U (Tinggi Badan menurut Umur)</h5>
                </div>
                <div class="card-body text-center">
                    <h2 class="text-<?php echo $hasil['tbu']['warna']; ?>">
                        <?php echo number_format($hasil['tbu']['zscore'], 2); ?>
                    </h2>
                    <h5 class="mb-2">
                        <span class="badge bg-<?php echo $hasil['tbu']['warna']; ?>">
                            <?php echo htmlspecialchars($hasil['tbu']['kategori']); ?>
                        </span>
                    </h5>
                    <p class="lead mb-0"><?php echo htmlspecialchars($hasil['tbu']['status']); ?></p>
                    <hr>
                    <p class="small text-muted mb-0">
                        Mendeteksi kondisi stunting (gangguan pertumbuhan). 
                        Penting untuk pemantauan jangka panjang.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- BB/TB -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-<?php echo $hasil['bbtb']['warna']; ?> text-white">
                    <h5 class="mb-0"><i class="bi bi-3-circle-fill"></i> BB/TB (Berat Badan menurut Tinggi Badan)</h5>
                </div>
                <div class="card-body text-center">
                    <h2 class="text-<?php echo $hasil['bbtb']['warna']; ?>">
                        <?php echo number_format($hasil['bbtb']['zscore'], 2); ?>
                    </h2>
                    <h5 class="mb-2">
                        <span class="badge bg-<?php echo $hasil['bbtb']['warna']; ?>">
                            <?php echo htmlspecialchars($hasil['bbtb']['kategori']); ?>
                        </span>
                    </h5>
                    <p class="lead mb-0"><?php echo htmlspecialchars($hasil['bbtb']['status']); ?></p>
                    <hr>
                    <p class="small text-muted mb-0">
                        Menunjukkan keseimbangan antara berat dan tinggi badan. 
                        Mengidentifikasi wasting, obesitas, atau malnutrisi akut.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- IMT/U -->
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header bg-<?php echo $hasil['imtu']['warna']; ?> text-white">
                    <h5 class="mb-0"><i class="bi bi-4-circle-fill"></i> IMT/U (Indeks Massa Tubuh menurut Umur)</h5>
                </div>
                <div class="card-body text-center">
                    <h2 class="text-<?php echo $hasil['imtu']['warna']; ?>">
                        <?php echo number_format($hasil['imtu']['zscore'], 2); ?>
                    </h2>
                    <h5 class="mb-2">
                        <span class="badge bg-<?php echo $hasil['imtu']['warna']; ?>">
                            <?php echo htmlspecialchars($hasil['imtu']['kategori']); ?>
                        </span>
                    </h5>
                    <p class="lead mb-0"><?php echo htmlspecialchars($hasil['imtu']['status']); ?></p>
                    <hr>
                    <p class="small text-muted mb-0">
                        Menilai status gizi dengan mempertimbangkan berat badan dan tinggi badan terhadap usia. 
                        Sensitif untuk prediksi risiko obesitas.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Rekomendasi -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-lightbulb-fill"></i> Rekomendasi</h5>
        </div>
        <div class="card-body">
            <?php
            $rekomendasi = [];
            if ($hasil['bbu']['zscore'] < -2) {
                $rekomendasi[] = "Perlu peningkatan asupan gizi untuk mengatasi berat badan rendah";
            }
            if ($hasil['tbu']['zscore'] < -2) {
                $rekomendasi[] = "Konsultasi dengan dokter spesialis anak untuk mengatasi stunting";
            }
            if ($hasil['bbtb']['zscore'] < -2) {
                $rekomendasi[] = "Perlu perhatian khusus untuk mengatasi wasting (berat badan rendah untuk tinggi badan)";
            }
            if ($hasil['imtu']['zscore'] > 2) {
                $rekomendasi[] = "Perlu pengaturan pola makan dan aktivitas fisik untuk mengatasi obesitas";
            }
            if (empty($rekomendasi)) {
                $rekomendasi[] = "Status gizi dalam kondisi baik. Pertahankan pola makan sehat dan aktivitas fisik yang seimbang.";
            }
            ?>
            <ul class="mb-0">
                <?php foreach ($rekomendasi as $rec): ?>
                    <li><?php echo htmlspecialchars($rec); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    
    <div class="mt-4 text-center">
        <a href="dashboard.php" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Cek Lagi
        </a>
        <button onclick="window.print()" class="btn btn-secondary">
            <i class="bi bi-printer-fill"></i> Cetak Hasil
        </button>
    </div>
<?php endif; ?>

<?php require_once '../../includes/user_footer.php'; ?>

