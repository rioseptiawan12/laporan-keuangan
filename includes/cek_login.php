<?php
// =====================================================
// CEK LOGIN - Proteksi halaman dari akses tanpa login
// File ini di-include di setiap halaman yang butuh login
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login, paksa ke halaman login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
?>