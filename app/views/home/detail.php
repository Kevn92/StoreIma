<?php
$pageTitle = e($product['nama']);
require APP_PATH . '/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="<?= BASE_URL ?>/home">Beranda</a>
            <span>›</span>
            <span><?= e($product['nama']) ?></span>
        </nav>

        <div class="product-detail-grid">
            <!-- Image -->
            <div class="product-detail-img-wrap">
                <img src="<?= productImage($product['gambar']) ?>"
                     alt="<?= e($product['nama']) ?>"
                     class="product-detail-img">
                <?php if ($product['stok'] == 0): ?>
                    <div class="detail-badge sold-out">Stok Habis</div>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div class="product-detail-info">
                <h1 class="detail-title"><?= e($product['nama']) ?></h1>

                <div class="detail-price"><?= formatRupiah($product['harga']) ?></div>

                <div class="detail-stock">
                    <?php if ($product['stok'] > 0): ?>
                        <span class="stock-available">✓ Stok tersedia: <?= $product['stok'] ?> pcs</span>
                    <?php else: ?>
                        <span class="stock-empty">✗ Stok habis</span>
                    <?php endif; ?>
                </div>

                <div class="detail-desc">
                    <h3>Deskripsi Produk</h3>
                    <p><?= nl2br(e($product['deskripsi'])) ?></p>
                </div>

                <?php if ($product['stok'] > 0): ?>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form action="<?= BASE_URL ?>/cart/add" method="POST" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                            <div class="qty-group">
                                <label for="qty" class="form-label">Jumlah</label>
                                <div class="qty-control">
                                    <button type="button" class="qty-btn" onclick="changeQty(-1)">−</button>
                                    <input type="number" id="qty" name="qty" value="1"
                                           min="1" max="<?= $product['stok'] ?>" class="qty-input">
                                    <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                                </div>
                            </div>
                            <div class="detail-actions">
                                <button type="submit" class="btn btn-primary btn-lg btn-block">
                                    🛒 Tambah ke Keranjang
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="login-prompt">
                            <p>Silakan <a href="<?= BASE_URL ?>/login">login</a> terlebih dahulu untuk membeli produk ini.</p>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="out-of-stock-msg">
                        <p>Maaf, produk ini sedang tidak tersedia.</p>
                    </div>
                <?php endif; ?>

                <a href="<?= BASE_URL ?>/home" class="btn btn-outline btn-sm" style="margin-top:12px">← Kembali Belanja</a>
            </div>
        </div>
    </div>
</section>

<script>
function changeQty(delta) {
    const inp = document.getElementById('qty');
    let val = parseInt(inp.value) + delta;
    const max = parseInt(inp.max);
    if (val < 1) val = 1;
    if (val > max) val = max;
    inp.value = val;
}
</script>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
