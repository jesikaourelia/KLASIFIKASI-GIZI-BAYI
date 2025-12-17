<?php
/**
 * Test Password Hash
 * Akses: http://localhost/KLASIFIKASI_GIZI_ANAK/test_password.php
 */

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> " . htmlspecialchars($password) . "</p>";
echo "<p><strong>Hash Baru:</strong> <code>" . htmlspecialchars($hash) . "</code></p>";

// Test dengan hash yang ada
$old_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
echo "<hr>";
echo "<h3>Test Hash Lama:</h3>";
echo "<p><strong>Hash Lama:</strong> <code>" . htmlspecialchars($old_hash) . "</code></p>";
$verify_old = password_verify($password, $old_hash);
echo "<p><strong>Verifikasi Hash Lama:</strong> " . ($verify_old ? "✅ BENAR" : "❌ SALAH") . "</p>";

// Test dengan hash baru
echo "<hr>";
echo "<h3>Test Hash Baru:</h3>";
$verify_new = password_verify($password, $hash);
echo "<p><strong>Verifikasi Hash Baru:</strong> " . ($verify_new ? "✅ BENAR" : "❌ SALAH") . "</p>";

echo "<hr>";
echo "<h3>Copy hash di atas dan paste ke file config/users.php</h3>";
?>

