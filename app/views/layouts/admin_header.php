<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> - ImaStore Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
</head>
<body class="admin-body">

<div class="admin-layout">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">👗</span>
            <span>Ima<strong>Store</strong></span>
        </div>
        <div class="sidebar-label">Menu Utama</div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/admin/dashboard" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">
                <span class="sidebar-icon">📊</span> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/admin/products" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'products') !== false ? 'active' : '' ?>">
                <span class="sidebar-icon">👕</span> Produk
            </a>
            <a href="<?= BASE_URL ?>/admin/orders" class="sidebar-link <?= strpos($_SERVER['REQUEST_URI'], 'orders') !== false ? 'active' : '' ?>">
                <span class="sidebar-icon">📦</span> Pesanan
            </a>
        </nav>
        <div class="sidebar-divider"></div>
        <div class="sidebar-label">Akun</div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/home" class="sidebar-link">
                <span class="sidebar-icon">🏠</span> Lihat Toko
            </a>
            <a href="<?= BASE_URL ?>/logout" class="sidebar-link logout-link">
                <span class="sidebar-icon">🚪</span> Keluar
            </a>
        </nav>
        <div class="sidebar-user">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></div>
            <div>
                <div class="sidebar-username"><?= e($_SESSION['username']) ?></div>
                <div class="sidebar-role">Administrator</div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="admin-main">
        <header class="admin-topbar">
            <button class="sidebar-toggle" id="sidebarToggle">☰</button>
            <h1 class="admin-page-title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
            <div class="topbar-right">
                <span class="topbar-user">Halo, <?= e($_SESSION['username']) ?></span>
            </div>
        </header>
        <div class="admin-content">
