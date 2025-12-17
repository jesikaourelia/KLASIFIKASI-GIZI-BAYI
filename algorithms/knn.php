<?php
/**
 * Algoritma K-Nearest Neighbors (K-NN)
 * Untuk Klasifikasi Status Gizi Bayi
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Fungsi untuk menghitung jarak Euclidean
 * @param array $point1 Data point pertama [bb, tb, usia]
 * @param array $point2 Data point kedua [bb, tb, usia]
 * @return float Jarak Euclidean
 */
function euclideanDistance($point1, $point2) {
    $sum = 0;
    for ($i = 0; $i < count($point1); $i++) {
        $sum += pow($point1[$i] - $point2[$i], 2);
    }
    return sqrt($sum);
}

/**
 * Fungsi untuk normalisasi data menggunakan Min-Max Scaling
 * @param array $data Array data yang akan dinormalisasi
 * @param array $minValues Nilai minimum untuk setiap fitur
 * @param array $maxValues Nilai maksimum untuk setiap fitur
 * @return array Data yang sudah dinormalisasi
 */
function normalizeData($data, $minValues, $maxValues) {
    $normalized = [];
    for ($i = 0; $i < count($data); $i++) {
        $range = $maxValues[$i] - $minValues[$i];
        if ($range == 0) {
            $normalized[$i] = 0;
        } else {
            $normalized[$i] = ($data[$i] - $minValues[$i]) / $range;
        }
    }
    return $normalized;
}

/**
 * Fungsi untuk mendapatkan min dan max dari dataset
 * @param array $dataset Array dataset latih
 * @return array Array dengan 'min' dan 'max' untuk setiap fitur
 */
function getMinMaxFromDataset($dataset) {
    if (empty($dataset)) {
        return ['min' => [0, 0, 0], 'max' => [1, 1, 1]];
    }
    
    $min = [PHP_INT_MAX, PHP_INT_MAX, PHP_INT_MAX];
    $max = [PHP_INT_MIN, PHP_INT_MIN, PHP_INT_MIN];
    
    foreach ($dataset as $row) {
        $min[0] = min($min[0], $row['bb']);
        $min[1] = min($min[1], $row['tb']);
        $min[2] = min($min[2], $row['usia']);
        
        $max[0] = max($max[0], $row['bb']);
        $max[1] = max($max[1], $row['tb']);
        $max[2] = max($max[2], $row['usia']);
    }
    
    return ['min' => $min, 'max' => $max];
}

/**
 * Fungsi utama K-NN untuk klasifikasi
 * @param float $bb Berat badan (kg)
 * @param float $tb Tinggi badan (cm)
 * @param int $usia Usia (bulan)
 * @param string $jenis_kelamin Jenis kelamin ('L' atau 'P')
 * @param int $k Jumlah tetangga terdekat (default: 5)
 * @return array Hasil klasifikasi dengan status gizi dan detail
 */
function knnClassify($bb, $tb, $usia, $jenis_kelamin, $k = 5) {
    $conn = getConnection();
    
    // Ambil dataset latih yang sesuai jenis kelamin
    $query = "SELECT bb, tb, usia, status_gizi FROM tbl_dataset_latih WHERE jenis_kelamin = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $jenis_kelamin);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $dataset = [];
    while ($row = $result->fetch_assoc()) {
        $dataset[] = [
            'bb' => (float)$row['bb'],
            'tb' => (float)$row['tb'],
            'usia' => (int)$row['usia'],
            'status_gizi' => $row['status_gizi']
        ];
    }
    $stmt->close();
    closeConnection($conn);
    
    if (empty($dataset)) {
        return [
            'status' => 'error',
            'message' => 'Dataset latih kosong untuk jenis kelamin ini'
        ];
    }
    
    // Normalisasi data
    $minMax = getMinMaxFromDataset($dataset);
    $inputPoint = [$bb, $tb, $usia];
    $normalizedInput = normalizeData($inputPoint, $minMax['min'], $minMax['max']);
    
    // Hitung jarak ke semua data latih
    $distances = [];
    foreach ($dataset as $index => $data) {
        $dataPoint = [$data['bb'], $data['tb'], $data['usia']];
        $normalizedData = normalizeData($dataPoint, $minMax['min'], $minMax['max']);
        $distance = euclideanDistance($normalizedInput, $normalizedData);
        
        $distances[] = [
            'index' => $index,
            'distance' => $distance,
            'status_gizi' => $data['status_gizi']
        ];
    }
    
    // Urutkan berdasarkan jarak (terdekat ke terjauh)
    usort($distances, function($a, $b) {
        return $a['distance'] <=> $b['distance'];
    });
    
    // Ambil k tetangga terdekat
    $kNeighbors = array_slice($distances, 0, $k);
    
    // Voting untuk menentukan kelas
    $votes = [];
    foreach ($kNeighbors as $neighbor) {
        $status = $neighbor['status_gizi'];
        if (!isset($votes[$status])) {
            $votes[$status] = 0;
        }
        $votes[$status]++;
    }
    
    // Tentukan status gizi dengan suara terbanyak
    arsort($votes);
    $predictedStatus = array_key_first($votes);
    
    return [
        'status' => 'success',
        'status_gizi' => $predictedStatus,
        'k_value' => $k,
        'neighbors' => $kNeighbors,
        'votes' => $votes,
        'confidence' => ($votes[$predictedStatus] / $k) * 100
    ];
}

/**
 * Fungsi untuk menghitung Z-Score (standar WHO)
 * @param float $value Nilai yang akan dihitung
 * @param float $median Median referensi
 * @param float $sd Standar deviasi referensi
 * @return float Z-Score
 */
function calculateZScore($value, $median, $sd) {
    if ($sd == 0) return 0;
    return ($value - $median) / $sd;
}

/**
 * Fungsi untuk mendapatkan rekomendasi berdasarkan status gizi
 * @param string $status_gizi Status gizi yang terklasifikasi
 * @return array Rekomendasi tindakan
 */
function getRecommendation($status_gizi) {
    $recommendations = [
        'Gizi Baik' => [
            'title' => 'Status Gizi Baik',
            'message' => 'Anak memiliki status gizi yang baik. Pertahankan pola makan sehat dan aktivitas fisik yang seimbang.',
            'actions' => [
                'Lanjutkan pemberian ASI/MPASI sesuai usia',
                'Berikan makanan bergizi seimbang',
                'Pantau pertumbuhan secara berkala (bulanan)',
                'Ajak anak aktif bermain'
            ]
        ],
        'Gizi Kurang' => [
            'title' => 'Status Gizi Kurang',
            'message' => 'Anak mengalami gizi kurang. Perlu peningkatan asupan gizi dan pemantauan ketat.',
            'actions' => [
                'Tingkatkan frekuensi makan (5-6 kali sehari)',
                'Berikan makanan padat gizi dan tinggi kalori',
                'Konsultasi dengan ahli gizi atau dokter',
                'Pantau berat badan setiap 2 minggu',
                'Pastikan asupan protein dan karbohidrat cukup'
            ]
        ],
        'Stunting' => [
            'title' => 'Status Stunting',
            'message' => 'Anak mengalami stunting (pendek). Perlu intervensi gizi dan pemantauan tinggi badan.',
            'actions' => [
                'Konsultasi segera dengan dokter spesialis anak',
                'Tingkatkan asupan protein dan kalsium',
                'Pastikan kualitas tidur yang cukup',
                'Pantau tinggi badan setiap bulan',
                'Berikan suplementasi sesuai anjuran dokter',
                'Hindari infeksi berulang'
            ]
        ],
        'Obesitas' => [
            'title' => 'Status Obesitas',
            'message' => 'Anak mengalami obesitas. Perlu pengaturan pola makan dan aktivitas fisik.',
            'actions' => [
                'Konsultasi dengan ahli gizi untuk diet seimbang',
                'Kurangi makanan tinggi gula dan lemak',
                'Tingkatkan aktivitas fisik harian',
                'Pantau berat badan secara berkala',
                'Berikan porsi makan sesuai kebutuhan',
                'Hindari makanan cepat saji dan minuman manis'
            ]
        ]
    ];
    
    return $recommendations[$status_gizi] ?? [
        'title' => 'Status Tidak Diketahui',
        'message' => 'Tidak dapat memberikan rekomendasi untuk status ini.',
        'actions' => ['Konsultasi dengan tenaga kesehatan']
    ];
}
?>

