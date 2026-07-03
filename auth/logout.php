<?php
// =====================================================
// PROSES LOGOUT - Hancurkan session
// =====================================================

session_start();

// Hapus semua data session
$_SESSION = [];

// Hancurkan session
session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit;
?>