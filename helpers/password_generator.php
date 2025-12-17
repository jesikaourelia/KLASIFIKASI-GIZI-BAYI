<?php
/**
 * Helper untuk Generate Password Hash
 * 
 * File ini digunakan untuk generate password hash baru
 * Jalankan melalui browser: http://localhost/KLASIFIKASI_GIZI_ANAK/helpers/password_generator.php
 */

// Password yang ingin di-hash
$password = 'admin123'; // Ganti dengan password yang diinginkan

// Generate hash
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> " . htmlspecialchars($password) . "</p>";
echo "<p><strong>Hash:</strong> <code>" . htmlspecialchars($hash) . "</code></p>";
echo "<p>Copy hash di atas dan update ke database atau file SQL.</p>";

// Verifikasi
if (password_verify($password, $hash)) {
    echo "<p style='color: green;'>✓ Hash berhasil diverifikasi!</p>";
} else {
    echo "<p style='color: red;'>✗ Hash gagal diverifikasi!</p>";
}
?>

