<?php
/**
 * Script Instalasi Database
 * 
 * Akses melalui browser: http://localhost/KLASIFIKASI_GIZI_ANAK/database/install.php
 * 
 * HATI-HATI: Script ini akan membuat database baru dan menghapus data yang sudah ada!
 */

// Cegah akses langsung jika tidak melalui browser
if (php_sapi_name() === 'cli') {
    die("Script ini harus diakses melalui browser!\n");
}

require_once __DIR__ . '/../config/database.php';

$step = $_GET['step'] ?? '1';
$message = '';
$error = '';

// Step 1: Form konfirmasi
if ($step == '1' && $_SERVER['REQUEST_METHOD'] == 'GET') {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Instalasi Database - Sistem Klasifikasi Gizi Bayi</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 50px 0;
            }
            .install-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                padding: 2rem;
                max-width: 600px;
                margin: 0 auto;
            }
        </style>
    </head>
    <body>
        <div class="install-card">
            <div class="text-center mb-4">
                <i class="bi bi-database-fill" style="font-size: 4rem; color: #667eea;"></i>
                <h2 class="mt-3">Instalasi Database</h2>
                <p class="text-muted">Sistem Klasifikasi Status Gizi Bayi</p>
            </div>
            
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill"></i> 
                <strong>Peringatan!</strong> Proses instalasi akan:
                <ul class="mb-0 mt-2">
                    <li>Membuat database baru: <code>db_gizi_bayi</code></li>
                    <li>Menghapus database yang sudah ada (jika ada)</li>
                    <li>Membuat semua tabel, view, dan stored procedure</li>
                    <li>Mengisi data sample untuk testing</li>
                </ul>
            </div>
            
            <div class="mb-3">
                <h5>Konfigurasi Database:</h5>
                <table class="table table-sm">
                    <tr>
                        <td><strong>Host:</strong></td>
                        <td><?php echo DB_HOST; ?></td>
                    </tr>
                    <tr>
                        <td><strong>User:</strong></td>
                        <td><?php echo DB_USER; ?></td>
                    </tr>
                    <tr>
                        <td><strong>Database:</strong></td>
                        <td><?php echo DB_NAME; ?></td>
                    </tr>
                </table>
            </div>
            
            <form method="GET" action="">
                <input type="hidden" name="step" value="2">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="confirm" required>
                    <label class="form-check-label" for="confirm">
                        Saya mengerti dan setuju untuk melanjutkan instalasi
                    </label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-play-fill"></i> Mulai Instalasi
                    </button>
                    <a href="../index.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Step 2: Proses instalasi
if ($step == '2') {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Instalasi Database - Proses</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 50px 0;
            }
            .install-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                padding: 2rem;
                max-width: 800px;
                margin: 0 auto;
            }
            .log-item {
                padding: 8px;
                margin: 5px 0;
                border-left: 3px solid #667eea;
                background: #f8f9fa;
            }
            .log-success { border-left-color: #28a745; }
            .log-error { border-left-color: #dc3545; }
        </style>
    </head>
    <body>
        <div class="install-card">
            <div class="text-center mb-4">
                <i class="bi bi-gear-fill" style="font-size: 4rem; color: #667eea;"></i>
                <h2 class="mt-3">Memproses Instalasi...</h2>
            </div>
            
            <div id="log-container">
                <?php
                // Baca file SQL
                $sql_file = __DIR__ . '/db_gizi_bayi.sql';
                
                if (!file_exists($sql_file)) {
                    echo '<div class="alert alert-danger">File SQL tidak ditemukan: ' . $sql_file . '</div>';
                    exit;
                }
                
                $sql_content = file_get_contents($sql_file);
                
                // Split by semicolon (dengan mempertimbangkan DELIMITER)
                $queries = [];
                $current_query = '';
                $delimiter = ';';
                
                $lines = explode("\n", $sql_content);
                foreach ($lines as $line) {
                    $line = trim($line);
                    
                    // Skip komentar dan baris kosong
                    if (empty($line) || strpos($line, '--') === 0 || strpos($line, '/*') === 0) {
                        continue;
                    }
                    
                    // Handle DELIMITER
                    if (stripos($line, 'DELIMITER') !== false) {
                        if (stripos($line, 'DELIMITER //') !== false) {
                            $delimiter = '//';
                        } else {
                            $delimiter = ';';
                        }
                        continue;
                    }
                    
                    $current_query .= $line . "\n";
                    
                    if (substr(rtrim($line), -strlen($delimiter)) === $delimiter) {
                        $query = trim($current_query);
                        $query = rtrim($query, $delimiter);
                        if (!empty($query)) {
                            $queries[] = $query;
                        }
                        $current_query = '';
                    }
                }
                
                // Koneksi tanpa database (untuk create database)
                $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
                
                if ($conn->connect_error) {
                    echo '<div class="alert alert-danger">Koneksi gagal: ' . $conn->connect_error . '</div>';
                    exit;
                }
                
                $success_count = 0;
                $error_count = 0;
                
                foreach ($queries as $index => $query) {
                    if (empty(trim($query))) continue;
                    
                    // Execute query
                    if ($conn->multi_query($query)) {
                        do {
                            if ($result = $conn->store_result()) {
                                $result->free();
                            }
                        } while ($conn->next_result());
                        
                        $success_count++;
                        echo '<div class="log-item log-success">';
                        echo '<i class="bi bi-check-circle-fill text-success"></i> Query ' . ($index + 1) . ' berhasil dieksekusi';
                        echo '</div>';
                    } else {
                        $error_count++;
                        echo '<div class="log-item log-error">';
                        echo '<i class="bi bi-x-circle-fill text-danger"></i> Query ' . ($index + 1) . ' gagal: ' . htmlspecialchars($conn->error);
                        echo '</div>';
                    }
                }
                
                $conn->close();
                
                // Test koneksi ke database baru
                $test_conn = getConnection();
                if ($test_conn) {
                    echo '<div class="alert alert-success mt-4">';
                    echo '<h5><i class="bi bi-check-circle-fill"></i> Instalasi Selesai!</h5>';
                    echo '<p>Database berhasil dibuat dan dikonfigurasi.</p>';
                    echo '<p><strong>Total Query:</strong> ' . count($queries) . '</p>';
                    echo '<p><strong>Berhasil:</strong> ' . $success_count . '</p>';
                    echo '<p><strong>Gagal:</strong> ' . $error_count . '</p>';
                    echo '</div>';
                    closeConnection($test_conn);
                } else {
                    echo '<div class="alert alert-danger mt-4">';
                    echo '<h5><i class="bi bi-x-circle-fill"></i> Instalasi Gagal!</h5>';
                    echo '<p>Gagal terhubung ke database setelah instalasi.</p>';
                    echo '</div>';
                }
                ?>
            </div>
            
            <div class="mt-4 text-center">
                <a href="../index.php" class="btn btn-primary">
                    <i class="bi bi-house-fill"></i> Kembali ke Beranda
                </a>
                <a href="../login.php" class="btn btn-success">
                    <i class="bi bi-box-arrow-in-right"></i> Login ke Sistem
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>

