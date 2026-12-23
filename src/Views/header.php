<?php
/** @var string $pageTitle */
$viewer = current_user();
$dashboardType = $dashboardType ?? '';
$dashboardPath = basename($_SERVER['SCRIPT_NAME'] ?? '');
$dashboardName = $viewer ? explode(' ', trim($viewer->getName()))[0] : 'Pembaca';
$dashboardInitial = $viewer ? strtoupper(substr($dashboardName, 0, 1)) : 'R';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f2eb">
    <title><?= e($pageTitle ?? 'Ruang Baca') ?> | Ruang Baca</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if ($dashboardType !== ''): ?><link rel="stylesheet" href="assets/css/dashboard.css"><?php endif; ?>
</head>
<body class="<?= $dashboardType !== '' ? 'dashboard-body' : '' ?>">
<?php if ($dashboardType !== ''): ?>
<div class="dashboard-shell dashboard-<?= e($dashboardType) ?>">
    <aside class="dashboard-sidebar" id="dashboard-sidebar">
        <a class="dashboard-brand" href="<?= $dashboardType === 'admin' ? 'admin.php' : 'index.php' ?>">
            <span class="dashboard-brand-mark">rb.</span>
            <span>ruangbaca<small>Digital Library</small></span>
        </a>
        <nav class="dashboard-side-nav" aria-label="Navigasi dashboard">
            <?php if ($viewer && $viewer->isAdmin()): ?>
                <a class="<?= $dashboardPath === 'admin.php' && !isset($_GET['edit']) ? 'is-active' : '' ?>" href="admin.php"><span>▦</span>Dashboard</a>
                <a href="admin.php#daftar-buku"><span>▤</span>Katalog Buku</a>
                <a href="admin.php#transaksi"><span>◷</span>Peminjaman</a>
                <a href="index.php"><span>⌂</span>Lihat Katalog</a>
            <?php elseif ($viewer): ?>
                <a class="<?= $dashboardPath === 'index.php' ? 'is-active' : '' ?>" href="index.php"><span>▦</span>Dashboard</a>
                <a href="index.php#katalog"><span>▤</span>Katalog Buku</a>
                <a class="<?= $dashboardPath === 'peminjaman.php' ? 'is-active' : '' ?>" href="peminjaman.php"><span>◷</span>Peminjaman</a>
                <a class="<?= $dashboardPath === 'riwayat.php' ? 'is-active' : '' ?>" href="riwayat.php"><span>◷</span>Riwayat</a>
            <?php else: ?>
                <a class="<?= $dashboardPath === 'index.php' ? 'is-active' : '' ?>" href="index.php"><span>▦</span>Beranda</a>
                <a href="index.php#katalog"><span>▤</span>Katalog Buku</a>
                <a class="<?= $dashboardPath === 'login.php' ? 'is-active' : '' ?>" href="login.php"><span>↪</span>Masuk</a>
                <a class="<?= $dashboardPath === 'register.php' ? 'is-active' : '' ?>" href="register.php"><span>＋</span>Daftar gratis</a>
            <?php endif; ?>
        </nav>
        <div class="dashboard-side-bottom">
            <span class="dashboard-role"><?= $dashboardType === 'admin' ? 'Ruang Admin' : ($viewer ? 'Ruang Member' : 'Ruang Pengunjung') ?></span>
            <?php if ($viewer): ?>
                <a href="logout.php"><span>↪</span>Keluar</a>
            <?php else: ?>
                <a href="register.php"><span>♡</span>Gabung Ruang Baca</a>
            <?php endif; ?>
        </div>
    </aside>
    <div class="dashboard-main">
        <header class="dashboard-topbar">
            <button class="dashboard-menu-toggle" type="button" aria-label="Buka navigasi dashboard" aria-expanded="false" aria-controls="dashboard-sidebar">☰</button>
            <label class="dashboard-search"><span aria-hidden="true">⌕</span><input id="book-search" type="search" placeholder="Cari buku favoritmu..." aria-label="Cari buku"></label>
            <div class="dashboard-user">
                <span class="dashboard-user-dot" aria-hidden="true">♧</span>
                <?php if ($viewer): ?>
                    <span class="dashboard-avatar"><?= e($dashboardInitial) ?></span>
                    <span class="dashboard-user-name"><?= e($dashboardName) ?><small><?= $viewer->isAdmin() ? 'Admin' : 'Member' ?></small></span>
                    <span class="dashboard-chevron" aria-hidden="true">⌄</span>
                <?php else: ?>
                    <a class="dashboard-guest-login" href="login.php">Masuk <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
            </div>
        </header>
        <main class="page-shell">
<?php else: ?>
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">rb.</span><span>ruang<span class="brand-light">baca</span></span></a>
    <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Navigasi utama">
        <a href="index.php">Jelajahi</a>
        <?php if ($viewer): ?>
            <a href="riwayat.php">Pinjaman saya</a>
            <?php if ($viewer->isAdmin()): ?><a href="admin.php">Dashboard admin</a><?php endif; ?>
            <span class="nav-greeting">Hai, <?= e(explode(' ', $viewer->getName())[0]) ?></span>
            <a class="button button-small button-outline" href="logout.php">Keluar</a>
        <?php else: ?>
            <a href="login.php">Masuk</a>
            <a class="button button-small" href="register.php">Gabung gratis</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-shell">
<?php endif; ?>
<?php if ($message = flash('success')): ?><div class="notice notice-success" role="status"><?= e($message) ?></div><?php endif; ?>
<?php if ($message = flash('error')): ?><div class="notice notice-error" role="alert"><?= e($message) ?></div><?php endif; ?>
