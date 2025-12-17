<?php
/**
 * Konfigurasi Database MySQL
 * Database: db_gizi_bayi
 * 
 * INSTRUKSI:
 * 1. Sesuaikan konfigurasi database di bawah sesuai dengan setting XAMPP/MySQL Anda
 * 2. Pastikan MySQL sudah running di XAMPP
 * 3. Import file database/db_gizi_bayi.sql ke phpMyAdmin
 */

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_gizi_bayi');
define('DB_PORT', 3306);

/**
 * Fungsi koneksi database MySQL
 * Menggunakan MySQLi untuk koneksi yang aman
 * 
 * @return mysqli|false Koneksi database atau false jika gagal
 */
function getConnection() {
    try {
        // Buat koneksi MySQLi
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        
        // Cek koneksi
        if ($conn->connect_error) {
            error_log("Koneksi database gagal: " . $conn->connect_error);
            die("
                <div style='padding: 20px; font-family: Arial;'>
                    <h2 style='color: #dc3545;'>❌ Error Koneksi Database</h2>
                    <p><strong>Pesan Error:</strong> " . htmlspecialchars($conn->connect_error) . "</p>
                    <h3>Langkah Perbaikan:</h3>
                    <ol>
                        <li>Pastikan MySQL sudah running di XAMPP</li>
                        <li>Buka phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>
                        <li>Import file <code>database/db_gizi_bayi.sql</code></li>
                        <li>Atau buat database manual dengan nama: <strong>db_gizi_bayi</strong></li>
                        <li>Cek konfigurasi di <code>config/database.php</code></li>
                    </ol>
                    <p><a href='index.php' style='color: #667eea;'>← Kembali ke Beranda</a></p>
                </div>
            ");
        }
        
        // Set charset ke UTF-8 untuk support karakter Indonesia
        $conn->set_charset("utf8mb4");
        
        // Set timezone (opsional)
        $conn->query("SET time_zone = '+07:00'");
        
        return $conn;
    } catch (Exception $e) {
        error_log("Exception koneksi database: " . $e->getMessage());
        die("
            <div style='padding: 20px; font-family: Arial;'>
                <h2 style='color: #dc3545;'>❌ Error Koneksi Database</h2>
                <p><strong>Exception:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
                <p><a href='index.php' style='color: #667eea;'>← Kembali ke Beranda</a></p>
            </div>
        ");
    }
}

/**
 * Fungsi untuk menutup koneksi database
 * 
 * @param mysqli $conn Koneksi database yang akan ditutup
 */
function closeConnection($conn) {
    if ($conn && $conn instanceof mysqli) {
        $conn->close();
    }
}

/**
 * Fungsi untuk test koneksi database
 * Berguna untuk debugging
 * 
 * @return bool True jika koneksi berhasil, false jika gagal
 */
function testConnection() {
    try {
        $conn = getConnection();
        if ($conn) {
            closeConnection($conn);
            return true;
        }
        return false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Fungsi untuk execute query dengan error handling
 * 
 * @param mysqli $conn Koneksi database
 * @param string $query SQL query
 * @return mysqli_result|bool Hasil query atau false jika gagal
 */
function executeQuery($conn, $query) {
    try {
        $result = $conn->query($query);
        if (!$result) {
            error_log("Query error: " . $conn->error . " | Query: " . $query);
            return false;
        }
        return $result;
    } catch (Exception $e) {
        error_log("Exception execute query: " . $e->getMessage());
        return false;
    }
}

/**
 * Fungsi untuk escape string (prevent SQL injection)
 * Gunakan ini jika tidak menggunakan prepared statements
 * 
 * @param mysqli $conn Koneksi database
 * @param string $string String yang akan di-escape
 * @return string String yang sudah di-escape
 */
function escapeString($conn, $string) {
    return $conn->real_escape_string($string);
}
?>

