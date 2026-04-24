<?php
$pageTitle = 'Keranjang Belanja';
require APP_PATH . '/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="page-title">🛒 Keranjang Belanja</h1>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <h3>Keranjang Kosong</h3>
                <p>Yuk mulai belanja dan temukan produk favoritmu!</p>
                <a href="<?= BASE_URL ?>/home" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <!-- Items -->
                <div class="cart-items">
                    <?php foreach ($items as $item): ?>
                        <div class="cart-item">
                            <img src="<?= productImage($item['gambar']) ?>"
                                 alt="<?= e($item['nama']) ?>" class="cart-item-img">
                            <div class="cart-item-info">
                                <h3 class="cart-item-name"><?= e($item['nama']) ?></h3>
                                <p class="cart-item-price"><?= formatRupiah($item['harga']) ?> / pcs</p>
                                <p class="cart-item-stock">Stok: <?= $item['stok'] ?> pcs</p>
                            </div>
                            <div class="cart-item-actions">
                                <!-- Update qty -->
                                <form action="<?= BASE_URL ?>/cart/update" method="POST" class="inline-form">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <div class="qty-control small">
                                        <button type="submit" name="qty" value="<?= max(1, $item['qty'] - 1) ?>" class="qty-btn">−</button>
                                        <span class="qty-display"><?= $item['qty'] ?></span>
                                        <button type="submit" name="qty" value="<?= min($item['stok'], $item['qty'] + 1) ?>" class="qty-btn">+</button>
                                    </div>
                                </form>
                                <div class="cart-item-subtotal"><?= formatRupiah($item['subtotal']) ?></div>
                                <!-- Remove -->
                                <form action="<?= BASE_URL ?>/cart/remove" method="POST" class="inline-form">
                                    <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="btn-icon-danger"
                                            onclick="return confirm('Hapus item ini dari keranjang?')">🗑</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Summary -->
                <div class="cart-summary">
                    <h3 class="summary-title">Ringkasan Belanja</h3>
                    <div class="summary-row">
                        <span>Total Item</span>
                        <span><?= count($items) ?> produk</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Harga</span>
                        <span><?= formatRupiah($total) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>/checkout" class="btn btn-primary btn-block btn-lg">
                        Lanjut Checkout →
                    </a>
                    <a href="<?= BASE_URL ?>/home" class="btn btn-outline btn-block" style="margin-top:10px">
                        ← Lanjut Belanja
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
