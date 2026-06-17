<?php
session_start();
require_once __DIR__ . '/../config/settings.php';
$settings = loadSettings();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LONDRIYUK</title>
    <link rel="stylesheet" href="/londriyuk/assets/css/style.css">
    <link rel="stylesheet" href="/londriyuk/assets/css/print.css" media="print">
</head>
<body>
    <nav class="topbar">
        <div class="brand-block">
            <div class="brand-icon"></div>
            <div class="brand-text">
                <div class="brand-name"><?php echo htmlspecialchars($settings['store_name'] ?? 'Londriyuk Laundry'); ?></div>
                <div class="brand-sub"><?php echo htmlspecialchars($settings['store_address'] ?? 'Sistem Manajemen Laundry'); ?></div>
            </div>
        </div>
        <div class="nav-links">
            <a href="/londriyuk/index.php" class="<?php echo $currentPage === 'index.php' ? 'active' : ''; ?>"><span class="nav-icon icon-dashboard"></span><span>Dashboard</span></a>
            <a href="/londriyuk/pages/pelanggan.php" class="<?php echo $currentPage === 'pelanggan.php' ? 'active' : ''; ?>"><span class="nav-icon icon-user"></span><span>Pelanggan</span></a>
            <a href="/londriyuk/pages/transaksi.php" class="<?php echo $currentPage === 'transaksi.php' ? 'active' : ''; ?>"><span class="nav-icon icon-transaction"></span><span>Transaksi</span></a>
            <a href="/londriyuk/pages/layanan.php" class="<?php echo $currentPage === 'layanan.php' ? 'active' : ''; ?>"><span class="nav-icon icon-service"></span><span>Layanan</span></a>
            <a href="/londriyuk/pages/laporan.php" class="<?php echo $currentPage === 'laporan.php' ? 'active' : ''; ?>"><span class="nav-icon icon-report"></span><span>Laporan</span></a>
            <a href="/londriyuk/pages/pengaturan.php" class="<?php echo $currentPage === 'pengaturan.php' ? 'active' : ''; ?>"><span class="nav-icon icon-settings"></span><span>Pengaturan</span></a>
        </div>
        <a href="/londriyuk/logout.php" class="user-menu">
            <span class="user-avatar"></span>
            <span class="user-name">Logout</span>
        </a>
    </nav>
    <div class="container">