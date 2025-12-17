<?php
/**
 * File-based User Storage - Example
 * 
 * Copy file ini ke users.php dan sesuaikan data user sesuai kebutuhan
 * 
 * Untuk generate password hash baru, gunakan:
 * php -r "echo password_hash('password_anda', PASSWORD_DEFAULT);"
 * 
 * Atau akses: http://localhost/KLASIFIKASI_GIZI_ANAK/helpers/password_generator.php
 */

return [
    [
        'id_user' => 1,
        'username' => 'admin',
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // admin123
        'nama_lengkap' => 'Administrator',
        'role' => 'admin'
    ],
    [
        'id_user' => 2,
        'username' => 'petugas1',
        'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // admin123
        'nama_lengkap' => 'Petugas Kesehatan 1',
        'role' => 'petugas'
    ]
];

/**
 * Fungsi untuk mendapatkan semua data user
 */
function getUsersData() {
    if (!isset($GLOBALS['users_data'])) {
        return [];
    }
    return $GLOBALS['users_data'];
}

/**
 * Fungsi untuk mendapatkan user berdasarkan username
 */
function getUserByUsername($username) {
    $users = getUsersData();
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            return $user;
        }
    }
    return null;
}

/**
 * Fungsi untuk mendapatkan user berdasarkan ID
 */
function getUserById($id_user) {
    $users = getUsersData();
    foreach ($users as $user) {
        if ($user['id_user'] == $id_user) {
            return $user;
        }
    }
    return null;
}

/**
 * Fungsi untuk verifikasi password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>

