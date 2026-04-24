<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'ImaStore') ?> - ImaStore</title>
    <meta name="description" content="ImaStore - Toko Baju Online Terpercaya, Fashion Terbaik dengan Harga Terjangkau">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container nav-inner">
        <a href="<?= BASE_URL ?>/home" class="nav-brand">
            <span class="brand-icon">👗</span>
            <span>Ima<strong>Store</strong></span>
        </a>
        <div class="nav-links">
            <a href="<?= BASE_URL ?>/home" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/home') !== false) ? 'active' : '' ?>">Produk</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/cart" class="nav-link cart-btn">
                    🛒 Keranjang
                    <?php $cnt = getCartCount(); if ($cnt > 0): ?>
                        <span class="cart-badge"><?= $cnt ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= BASE_URL ?>/orders" class="nav-link">Pesanan Saya</a>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link admin-link">⚙ Admin</a>
                <?php endif; ?>

                <div class="nav-user">
                    <span class="user-avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></span>
                    <span class="user-name"><?= e($_SESSION['username']) ?></span>
                </div>
                <a href="<?= BASE_URL ?>/logout" class="btn btn-outline btn-sm">Keluar</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login" class="nav-link">Login</a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm">Daftar</a>
            <?php endif; ?>
        </div>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">☰</button>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main class="main-content">
