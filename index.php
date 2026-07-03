<?php
// =====================================================
// FILE INDEX - Pintu masuk utama aplikasi
// =====================================================

session_start();

// Jika sudah login, ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}

// Jika belum login, ke halaman login
header('Location: auth/login.php');
exit;
?>