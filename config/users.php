<?php
/**
 * File-based User Storage
 * Data pengguna disimpan dalam array PHP
 * 
 * Password menggunakan password_hash() PHP
 * Untuk generate password baru, gunakan: password_hash('password', PASSWORD_DEFAULT)
 */

// Data user
// Password hash untuk "admin123" - Generated dengan password_hash('admin123', PASSWORD_DEFAULT)
$GLOBALS['users_data'] = [
    [
        'id_user' => 1,
        'username' => 'admin',
        'password' => '$2y$10$GffPErEscZqt37qJBUvsVenrVMNwgJC8H9S37VNw1yYqiCieMas9G', // admin123
        'nama_lengkap' => 'Administrator',
        'role' => 'admin'
    ],
    [
        'id_user' => 2,
        'username' => 'petugas1',
        'password' => '$2y$10$/KGbmYLuK0Eh4XKsfdPAluXuWvl/I13ylKF5G3tqoW5gfUNclzItC', // admin123
        'nama_lengkap' => 'Petugas Kesehatan 1',
        'role' => 'petugas'
    ],
    [
        'id_user' => 3,
        'username' => 'petugas2',
        'password' => '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', // admin123
        'nama_lengkap' => 'Petugas Kesehatan 2',
        'role' => 'petugas'
    ],
    [
        'id_user' => 4,
        'username' => 'user1',
        'password' => '$2y$10$GffPErEscZqt37qJBUvsVenrVMNwgJC8H9S37VNw1yYqiCieMas9G', // admin123
        'nama_lengkap' => 'User Umum 1',
        'role' => 'user'
    ],
    [
        'id_user' => 5,
        'username' => 'user2',
        'password' => '$2y$10$GffPErEscZqt37qJBUvsVenrVMNwgJC8H9S37VNw1yYqiCieMas9G', // admin123
        'nama_lengkap' => 'User Umum 2',
        'role' => 'user'
    ]
];

/**
 * Fungsi untuk mendapatkan semua data user
 * @return array
 */
function getUsersData() {
    if (!isset($GLOBALS['users_data'])) {
        // Fallback jika $GLOBALS tidak tersedia
        return [
            [
                'id_user' => 1,
                'username' => 'admin',
                'password' => '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', // admin123
                'nama_lengkap' => 'Administrator',
                'role' => 'admin'
            ],
            [
                'id_user' => 2,
                'username' => 'petugas1',
                'password' => '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', // admin123
                'nama_lengkap' => 'Petugas Kesehatan 1',
                'role' => 'petugas'
            ],
            [
                'id_user' => 3,
                'username' => 'petugas2',
                'password' => '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', // admin123
                'nama_lengkap' => 'Petugas Kesehatan 2',
                'role' => 'petugas'
            ],
            [
                'id_user' => 4,
                'username' => 'user1',
                'password' => '$2y$10$GffPErEscZqt37qJBUvsVenrVMNwgJC8H9S37VNw1yYqiCieMas9G', // admin123
                'nama_lengkap' => 'User Umum 1',
                'role' => 'user'
            ],
            [
                'id_user' => 5,
                'username' => 'user2',
                'password' => '$2y$10$GffPErEscZqt37qJBUvsVenrVMNwgJC8H9S37VNw1yYqiCieMas9G', // admin123
                'nama_lengkap' => 'User Umum 2',
                'role' => 'user'
            ]
        ];
    }
    return $GLOBALS['users_data'];
}

/**
 * Fungsi untuk mendapatkan user berdasarkan username
 * @param string $username
 * @return array|null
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
 * @param int $id_user
 * @return array|null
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
 * @param string $password Password plain text
 * @param string $hash Password hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>

