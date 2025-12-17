<?php
/**
 * Konfigurasi Session
 */

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Fungsi untuk cek apakah user sudah login
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Fungsi untuk cek role user
 */
function getUserRole() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

/**
 * Fungsi untuk redirect jika belum login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit();
    }
}

/**
 * Fungsi untuk redirect jika bukan admin
 */
function requireAdmin() {
    requireLogin();
    if (getUserRole() !== 'admin') {
        header('Location: ../pages/dashboard.php');
        exit();
    }
}

/**
 * Fungsi untuk redirect jika bukan user (role user)
 */
function requireUser() {
    requireLogin();
    if (getUserRole() !== 'user') {
        header('Location: ../pages/dashboard.php');
        exit();
    }
}

/**
 * Fungsi untuk redirect jika bukan admin atau petugas
 */
function requireAdminOrPetugas() {
    requireLogin();
    $role = getUserRole();
    if ($role !== 'admin' && $role !== 'petugas') {
        header('Location: ../pages/user/dashboard.php');
        exit();
    }
}
?>

