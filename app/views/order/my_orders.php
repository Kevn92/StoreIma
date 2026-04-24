<?php
$pageTitle = 'Pesanan Saya';
require APP_PATH . '/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="page-title">📦 Pesanan Saya</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <h3>Belum Ada Pesanan</h3>
                <p>Mulai belanja dan buat pesanan pertama Anda!</p>
                <a href="<?= BASE_URL ?>/home" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-card-header">
                            <div>
                                <span class="order-id">Order #<?= $order['id'] ?></span>
                                <span class="order-date"><?= date('d M Y, H:i', strtotime($order['tanggal'])) ?></span>
                            </div>
                            <span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                        </div>
                        <div class="order-card-body">
                            <div class="order-info-row">
                                <span>💳 <?= $order['metode_pembayaran'] === 'cod' ? 'COD (Bayar di Tempat)' : 'Transfer Bank' ?></span>
                                <span>📍 <?= e(mb_substr($order['alamat'], 0, 50)) ?>...</span>
                            </div>
                            <div class="order-total-row">
                                <strong>Total: <?= formatRupiah($order['total']) ?></strong>
                                <a href="<?= BASE_URL ?>/orders/detail?id=<?= $order['id'] ?>" class="btn btn-outline btn-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
