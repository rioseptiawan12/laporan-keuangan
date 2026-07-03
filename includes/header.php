<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$halaman_aktif = basename($_SERVER['PHP_SELF']);
$avatar_letter = strtoupper(substr($_SESSION['nama_lengkap'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan UMKM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">

    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="sidebar-logo-icon">
                <svg class="nav-icon" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M1 5a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H2a1 1 0 01-1-1V5zm6 0a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H8a1 1 0 01-1-1V5zM1 11a1 1 0 011-1h3a1 1 0 011 1v2a1 1 0 01-1 1H2a1 1 0 01-1-1v-2zm6 0a1 1 0 011-1h3a1 1 0 011 1v2a1 1 0 01-1 1H8a1 1 0 01-1-1v-2z"/>
                </svg>
            </div>
            <div>
                <span class="sidebar-logo-text">Laporan Keuangan</span>
                <span class="sidebar-logo-sub">UMKM</span>
            </div>
        </div>

        <p class="sidebar-section-label">Menu</p>

        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="dashboard.php" class="<?= $halaman_aktif === 'dashboard.php' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                        <path d="M1 3a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H3a2 2 0 01-2-2V3zm6 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H9a2 2 0 01-2-2V3zM1 9a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H3a2 2 0 01-2-2V9zm6 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H9a2 2 0 01-2-2V9z"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="kategori.php" class="<?= $halaman_aktif === 'kategori.php' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                        <path d="M2 3a1 1 0 011-1h3.5l1.207 1.5H13a1 1 0 011 1v7a1 1 0 01-1 1H3a1 1 0 01-1-1V3z"/>
                    </svg>
                    Kategori
                </a>
            </li>
            <li class="nav-item">
                <a href="transaksi.php" class="<?= $halaman_aktif === 'transaksi.php' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                        <path d="M5 3L1 7h3v6h2V7h3L5 3zm6 10l4-4h-3V3h-2v6H7l4 4z"/>
                    </svg>
                    Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a href="laporan.php" class="<?= $halaman_aktif === 'laporan.php' ? 'active' : '' ?>">
                    <svg class="nav-icon" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                        <path d="M1 11h3V6H1v5zm4 2h2V4H5v9zm4-5h2v3H9v-3zm4-4h2v8h-2V4z"/>
                    </svg>
                    Laporan
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-user-avatar" aria-hidden="true"><?= $avatar_letter ?></div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Guest') ?></div>
                    <div class="sidebar-user-role">Admin</div>
                </div>
            </div>
            <a href="../auth/logout.php" class="btn-logout">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path d="M10 3.5a.5.5 0 00-.5-.5h-7a.5.5 0 00-.5.5v9a.5.5 0 00.5.5h7a.5.5 0 00.5-.5V10h1v2.5A1.5 1.5 0 019.5 14h-7A1.5 1.5 0 011 12.5v-9A1.5 1.5 0 012.5 2h7A1.5 1.5 0 0111 3.5V6h-1V3.5z"/>
                    <path d="M15.854 8.354a.5.5 0 000-.708l-3-3a.5.5 0 00-.708.708L14.293 7.5H5.5a.5.5 0 000 1h8.793l-2.147 2.146a.5.5 0 00.708.708l3-3z"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
