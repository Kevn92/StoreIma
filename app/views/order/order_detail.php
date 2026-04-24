<?php
$pageTitle = 'Detail Pesanan #' . $order['id'];
require APP_PATH . '/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <nav class="breadcrumb">
            <a href="<?= BASE_URL ?>/orders">Pesanan Saya</a>
            <span>›</span>
            <span>Order #<?= $order['id'] ?></span>
        </nav>

        <h1 class="page-title">Detail Pesanan #<?= $order['id'] ?></h1>

        <div class="order-detail-grid">
            <div>
                <!-- Info Order -->
                <div class="card">
                    <div class="card-header">
                        <h3>Informasi Pesanan</h3>
                        <span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                    </div>
                    <div class="card-body">
                        <table class="info-table">
                            <tr><th>ID Pesanan</th><td>#<?= $order['id'] ?></td></tr>
                            <tr><th>Tanggal</th><td><?= date('d M Y, H:i', strtotime($order['tanggal'])) ?></td></tr>
                            <tr><th>Metode Bayar</th><td><?= $order['metode_pembayaran'] === 'cod' ? 'COD (Bayar di Tempat)' : 'Transfer Bank' ?></td></tr>
                            <tr><th>Status</th><td><span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td></tr>
                        </table>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="card" style="margin-top:16px">
                    <div class="card-header"><h3>📍 Alamat Pengiriman</h3></div>
                    <div class="card-body">
                        <p><?= nl2br(e($order['alamat'])) ?></p>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="card">
                <div class="card-header"><h3>📦 Produk Dipesan</h3></div>
                <div class="card-body">
                    <?php foreach ($items as $item): ?>
                        <div class="checkout-item">
                            <img src="<?= productImage($item['gambar']) ?>"
                                 alt="<?= e($item['nama']) ?>" class="checkout-item-img">
                            <div class="checkout-item-info">
                                <p class="checkout-item-name"><?= e($item['nama']) ?></p>
                                <p class="checkout-item-meta"><?= $item['qty'] ?> pcs</p>
                            </div>
                            <span class="checkout-item-sub"><?= formatRupiah($item['subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div class="summary-divider"></div>
                    <div class="summary-row total">
                        <strong>Total Pembayaran</strong>
                        <strong class="summary-total"><?= formatRupiah($order['total']) ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/orders" class="btn btn-outline btn-sm" style="margin-top:20px">← Kembali ke Pesanan</a>
    </div>
</section>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
