<?php
// =====================================================
// PROSES LOGIN - Verifikasi email & password
// =====================================================

session_start();
require_once '../config/koneksi.php';

// Cek: pastikan request datang dari form POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Ambil data dari form
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi: pastikan tidak kosong
if (empty($email) || empty($password)) {
    $_SESSION['pesan_error'] = 'Email dan password wajib diisi!';
    header('Location: login.php');
    exit;
}

try {
    // Cari user berdasarkan email
    $cek = $koneksi->prepare("SELECT * FROM users WHERE email = ?");
    $cek->execute([$email]);
    $user = $cek->fetch();

    // Jika email tidak ditemukan
    if (!$user) {
        $_SESSION['pesan_error'] = 'Email atau password salah!';
        header('Location: login.php');
        exit;
    }

    // Verifikasi password (cocokkan password input dengan hash di database)
    if (!password_verify($password, $user['password'])) {
        $_SESSION['pesan_error'] = 'Email atau password salah!';
        header('Location: login.php');
        exit;
    }

    // ===== LOGIN BERHASIL =====
    // Simpan data user ke session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['email'] = $user['email'];

    // Redirect ke dashboard
    header('Location: ../pages/dashboard.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['pesan_error'] = 'Terjadi kesalahan: ' . $e->getMessage();
    header('Location: login.php');
    exit;
}
?>