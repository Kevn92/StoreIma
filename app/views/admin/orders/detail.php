<?php
$pageTitle = 'Detail Pesanan #' . $order['id'];
require APP_PATH . '/views/layouts/admin_header.php';
?>

<div class="admin-section-header">
    <h3>Detail Pesanan #<?= $order['id'] ?></h3>
    <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-outline btn-sm">← Kembali</a>
</div>

<div class="order-detail-grid">
    <div>
        <div class="card">
            <div class="card-header">
                <h4>Informasi Pesanan</h4>
                <span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
            </div>
            <div class="card-body">
                <table class="info-table">
                    <tr><th>ID Pesanan</th><td>#<?= $order['id'] ?></td></tr>
                    <tr><th>Customer</th><td><?= e($order['username']) ?></td></tr>
                    <tr><th>Tanggal</th><td><?= date('d M Y, H:i', strtotime($order['tanggal'])) ?></td></tr>
                    <tr><th>Metode Bayar</th><td><?= $order['metode_pembayaran'] === 'cod' ? 'COD' : 'Transfer Bank' ?></td></tr>
                    <tr><th>Total</th><td><strong><?= formatRupiah($order['total']) ?></strong></td></tr>
                </table>

                <div style="margin-top:16px">
                    <form action="<?= BASE_URL ?>/admin/orders/update-status" method="POST">
                        <input type="hidden" name="id" value="<?= $order['id'] ?>">
                        <div class="form-group">
                            <label class="form-label">Ubah Status</label>
                            <select name="status" class="form-control">
                                <?php foreach (['pending','diproses','dikirim','selesai','dibatalkan'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                                        <?= ucfirst($s) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Status</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card" style="margin-top:16px">
            <div class="card-header"><h4>📍 Alamat Pengiriman</h4></div>
            <div class="card-body">
                <p><?= nl2br(e($order['alamat'])) ?></p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h4>📦 Produk Dipesan</h4></div>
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

<?php require APP_PATH . '/views/layouts/admin_footer.php'; ?>
