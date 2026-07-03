<?php
session_start();

$pesan_error = $_SESSION['pesan_error'] ?? '';
$pesan_sukses = $_SESSION['pesan_sukses'] ?? '';
unset($_SESSION['pesan_error'], $_SESSION['pesan_sukses']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Laporan Keuangan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-card">

        <div class="auth-logo">
            <div class="auth-logo-icon">
                <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M1 11h3V6H1v5zm4 2h2V4H5v9zm4-5h2v3H9v-3zm4-4h2v8h-2V4z"/>
                </svg>
            </div>
            <div>
                <span class="auth-logo-text">Laporan Keuangan</span>
                <span class="auth-logo-sub">UMKM</span>
            </div>
        </div>

        <h1 class="auth-title">Buat Akun</h1>
        <p class="auth-subtitle">Daftarkan akun baru untuk mulai menggunakan sistem</p>

        <?php if ($pesan_error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($pesan_error) ?></div>
        <?php endif; ?>

        <?php if ($pesan_sukses): ?>
            <div class="alert alert-success"><?= htmlspecialchars($pesan_sukses) ?></div>
        <?php endif; ?>

        <form action="proses_register.php" method="POST">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap"
                       placeholder="Contoh: Budi Santoso" required autocomplete="name">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       placeholder="contoh@email.com" required autocomplete="email">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Minimal 6 karakter" required minlength="6" autocomplete="new-password">
            </div>

            <div class="form-group">
                <label for="konfirmasi_password">Konfirmasi Password</label>
                <input type="password" id="konfirmasi_password" name="konfirmasi_password"
                       placeholder="Ulangi password" required minlength="6" autocomplete="new-password">
            </div>

            <button type="submit" class="btn btn-primary btn-full">Buat Akun</button>
        </form>

        <p class="auth-link">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </p>
    </div>
</div>
</body>
</html>
