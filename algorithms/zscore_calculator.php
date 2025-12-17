<?php
/**
 * Kalkulator Z-Score untuk 4 Indeks Antropometri
 * Berdasarkan Standar WHO
 */

/**
 * Fungsi untuk menghitung Z-Score BB/U (Berat Badan menurut Umur)
 * @param float $bb Berat badan (kg)
 * @param int $usia Usia (bulan)
 * @param string $jenis_kelamin 'L' atau 'P'
 * @return float Z-Score BB/U
 */
function calculateBBU($bb, $usia, $jenis_kelamin) {
    // Data referensi WHO (contoh - untuk implementasi lengkap perlu tabel lengkap WHO)
    // Ini adalah perkiraan, untuk produksi perlu menggunakan tabel WHO lengkap
    
    // Median berat badan berdasarkan usia dan jenis kelamin (kg)
    $median = getMedianBBU($usia, $jenis_kelamin);
    
    // Standar deviasi (SD)
    $sd = getSDBBU($usia, $jenis_kelamin);
    
    if ($sd == 0) return 0;
    
    $zscore = ($bb - $median) / $sd;
    return round($zscore, 2);
}

/**
 * Fungsi untuk menghitung Z-Score TB/U (Tinggi Badan menurut Umur)
 * @param float $tb Tinggi badan (cm)
 * @param int $usia Usia (bulan)
 * @param string $jenis_kelamin 'L' atau 'P'
 * @return float Z-Score TB/U
 */
function calculateTBU($tb, $usia, $jenis_kelamin) {
    $median = getMedianTBU($usia, $jenis_kelamin);
    $sd = getSDTBU($usia, $jenis_kelamin);
    
    if ($sd == 0) return 0;
    
    $zscore = ($tb - $median) / $sd;
    return round($zscore, 2);
}

/**
 * Fungsi untuk menghitung Z-Score BB/TB (Berat Badan menurut Tinggi Badan)
 * @param float $bb Berat badan (kg)
 * @param float $tb Tinggi badan (cm)
 * @param string $jenis_kelamin 'L' atau 'P'
 * @return float Z-Score BB/TB
 */
function calculateBBTB($bb, $tb, $jenis_kelamin) {
    $median = getMedianBBTB($tb, $jenis_kelamin);
    $sd = getSDBBTB($tb, $jenis_kelamin);
    
    if ($sd == 0) return 0;
    
    $zscore = ($bb - $median) / $sd;
    return round($zscore, 2);
}

/**
 * Fungsi untuk menghitung Z-Score IMT/U (Indeks Massa Tubuh menurut Umur)
 * @param float $bb Berat badan (kg)
 * @param float $tb Tinggi badan (cm)
 * @param int $usia Usia (bulan)
 * @param string $jenis_kelamin 'L' atau 'P'
 * @return float Z-Score IMT/U
 */
function calculateIMTU($bb, $tb, $usia, $jenis_kelamin) {
    // Hitung IMT
    $tb_meter = $tb / 100; // Convert cm ke meter
    $imt = $bb / ($tb_meter * $tb_meter);
    
    $median = getMedianIMTU($usia, $jenis_kelamin);
    $sd = getSDIMTU($usia, $jenis_kelamin);
    
    if ($sd == 0) return 0;
    
    $zscore = ($imt - $median) / $sd;
    return round($zscore, 2);
}

/**
 * Fungsi untuk interpretasi Z-Score
 * @param float $zscore Z-Score
 * @param string $indeks Jenis indeks ('BBU', 'TBU', 'BBTB', 'IMTU')
 * @return array Interpretasi dengan kategori dan status
 */
function interpretasiZScore($zscore, $indeks = 'BBU') {
    $kategori = '';
    $status = '';
    $warna = '';
    
    if ($zscore >= 3) {
        $kategori = 'Sangat Tinggi';
        $status = 'Obesitas Berat';
        $warna = 'danger';
    } elseif ($zscore >= 2) {
        $kategori = 'Tinggi';
        $status = 'Obesitas';
        $warna = 'warning';
    } elseif ($zscore >= 1) {
        $kategori = 'Di Atas Normal';
        $status = 'Berisiko Obesitas';
        $warna = 'info';
    } elseif ($zscore >= -1) {
        $kategori = 'Normal';
        $status = 'Gizi Baik';
        $warna = 'success';
    } elseif ($zscore >= -2) {
        $kategori = 'Di Bawah Normal';
        $status = 'Gizi Kurang';
        $warna = 'warning';
    } elseif ($zscore >= -3) {
        $kategori = 'Rendah';
        $status = 'Gizi Buruk';
        $warna = 'danger';
    } else {
        $kategori = 'Sangat Rendah';
        $status = 'Gizi Buruk Berat';
        $warna = 'danger';
    }
    
    // Khusus untuk TB/U (Stunting)
    if ($indeks == 'TBU' && $zscore < -2) {
        $status = 'Stunting';
    }
    
    // Khusus untuk BB/TB (Wasting)
    if ($indeks == 'BBTB' && $zscore < -2) {
        $status = 'Wasting';
    }
    
    return [
        'zscore' => $zscore,
        'kategori' => $kategori,
        'status' => $status,
        'warna' => $warna
    ];
}

// ========== FUNGSI HELPER UNTUK MEDIAN DAN SD ==========
// Catatan: Data ini adalah contoh. Untuk produksi, gunakan tabel WHO lengkap

function getMedianBBU($usia, $jenis_kelamin) {
    // Contoh data median (kg) - perlu diganti dengan tabel WHO lengkap
    $data = [
        'L' => [6 => 7.5, 12 => 9.5, 18 => 11.0, 24 => 12.5, 30 => 13.5],
        'P' => [6 => 7.0, 12 => 9.0, 18 => 10.5, 24 => 12.0, 30 => 13.0]
    ];
    
    // Interpolasi sederhana
    $key = $jenis_kelamin;
    $ages = array_keys($data[$key]);
    $closest = $ages[0];
    foreach ($ages as $age) {
        if (abs($age - $usia) < abs($closest - $usia)) {
            $closest = $age;
        }
    }
    
    return $data[$key][$closest] ?? 10.0;
}

function getSDBBU($usia, $jenis_kelamin) {
    // SD biasanya sekitar 1.0-1.5 kg
    return 1.2;
}

function getMedianTBU($usia, $jenis_kelamin) {
    $data = [
        'L' => [6 => 65, 12 => 75, 18 => 82, 24 => 87, 30 => 92],
        'P' => [6 => 63, 12 => 73, 18 => 80, 24 => 85, 30 => 90]
    ];
    
    $key = $jenis_kelamin;
    $ages = array_keys($data[$key]);
    $closest = $ages[0];
    foreach ($ages as $age) {
        if (abs($age - $usia) < abs($closest - $usia)) {
            $closest = $age;
        }
    }
    
    return $data[$key][$closest] ?? 75.0;
}

function getSDTBU($usia, $jenis_kelamin) {
    return 3.0; // SD untuk tinggi badan biasanya 2-4 cm
}

function getMedianBBTB($tb, $jenis_kelamin) {
    // Median BB untuk tinggi tertentu (kg)
    // Perkiraan: BB normal = (TB - 100) * 0.9 untuk dewasa, untuk anak berbeda
    return ($tb - 50) * 0.15; // Perkiraan untuk anak
}

function getSDBBTB($tb, $jenis_kelamin) {
    return 1.5;
}

function getMedianIMTU($usia, $jenis_kelamin) {
    // Median IMT berdasarkan usia
    $data = [
        'L' => [6 => 16.0, 12 => 16.5, 18 => 17.0, 24 => 17.5, 30 => 18.0],
        'P' => [6 => 15.5, 12 => 16.0, 18 => 16.5, 24 => 17.0, 30 => 17.5]
    ];
    
    $key = $jenis_kelamin;
    $ages = array_keys($data[$key]);
    $closest = $ages[0];
    foreach ($ages as $age) {
        if (abs($age - $usia) < abs($closest - $usia)) {
            $closest = $age;
        }
    }
    
    return $data[$key][$closest] ?? 16.5;
}

function getSDIMTU($usia, $jenis_kelamin) {
    return 1.5;
}
?>

