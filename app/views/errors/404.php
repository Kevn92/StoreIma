<?php
$pageTitle = '404 - Halaman Tidak Ditemukan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - ImaStore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="auth-body">
<div class="auth-container">
    <div class="auth-card" style="text-align:center">
        <div style="font-size:5rem;margin-bottom:16px">🔍</div>
        <h1 style="font-size:5rem;font-weight:800;color:var(--primary);margin:0">404</h1>
        <h2 style="margin-top:8px">Halaman Tidak Ditemukan</h2>
        <p style="color:var(--text-muted);margin:12px 0 24px">
            Halaman yang Anda cari tidak ada atau telah dipindahkan.
        </p>
        <a href="<?= BASE_URL ?>/home" class="btn btn-primary">← Kembali ke Beranda</a>
    </div>
</div>
</body>
</html>
