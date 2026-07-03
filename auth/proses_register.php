<?php
// AKTIFKAN ERROR REPORTING (untuk debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// =====================================================
// PROSES REGISTER - Menerima data form & simpan ke DB
// =====================================================

session_start();

// Sambungkan ke database
require_once '../config/koneksi.php';

// Cek: pastikan request datang dari form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// Ambil data dari form
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

// ===== VALIDASI INPUT =====

// 1. Cek semua field terisi
if (empty($nama_lengkap) || empty($email) || empty($password)) {
    $_SESSION['pesan_error'] = 'Semua field wajib diisi!';
    header('Location: register.php');
    exit;
}

// 2. Cek format email valid
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['pesan_error'] = 'Format email tidak valid!';
    header('Location: register.php');
    exit;
}

// 3. Cek panjang password minimal 6 karakter
if (strlen($password) < 6) {
    $_SESSION['pesan_error'] = 'Password minimal 6 karakter!';
    header('Location: register.php');
    exit;
}

// 4. Cek password dan konfirmasi sama
if ($password !== $konfirmasi_password) {
    $_SESSION['pesan_error'] = 'Password dan konfirmasi tidak cocok!';
    header('Location: register.php');
    exit;
}

// ===== CEK EMAIL SUDAH TERDAFTAR =====

try {
    $cek = $koneksi->prepare("SELECT id FROM users WHERE email = ?");
    $cek->execute([$email]);

    if ($cek->fetch()) {
        $_SESSION['pesan_error'] = 'Email sudah terdaftar! Silakan login.';
        header('Location: register.php');
        exit;
    }

    // ===== ENKRIPSI PASSWORD =====
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // ===== SIMPAN KE DATABASE =====
    $simpan = $koneksi->prepare("
        INSERT INTO users (nama_lengkap, email, password)
        VALUES (?, ?, ?)
    ");
    $simpan->execute([$nama_lengkap, $email, $password_hash]);

    // Sukses!
    $_SESSION['pesan_sukses'] = 'Pendaftaran berhasil! Silakan login.';
    header('Location: login.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['pesan_error'] = 'Terjadi kesalahan: ' . $e->getMessage();
    header('Location: register.php');
    exit;
}
?>