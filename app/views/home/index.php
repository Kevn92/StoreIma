<?php
$pageTitle = 'Produk Kami';
require APP_PATH . '/views/layouts/header.php';
?>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">✨ Fashion Terbaik</span>
            <h1 class="hero-title">Tampil Stylish<br>dengan <span class="text-gradient">ImaStore</span></h1>
            <p class="hero-desc">Koleksi baju premium pilihan terkurasi, nyaman dipakai untuk semua kesempatan dengan harga terjangkau.</p>
            <a href="#products" class="btn btn-primary btn-lg">Lihat Koleksi →</a>
        </div>
    </div>
    <div class="hero-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
</section>

<!-- PRODUCTS SECTION -->
<section class="section" id="products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Koleksi Produk</h2>
            <p class="section-sub">Temukan pilihan fashion terbaik kami</p>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <div class="empty-icon">👕</div>
                <h3>Belum Ada Produk</h3>
                <p>Produk akan segera hadir. Pantai terus!</p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="<?= BASE_URL ?>/product/detail?id=<?= $product['id'] ?>" class="product-img-link">
                            <div class="product-img-wrap">
                                <img src="<?= productImage($product['gambar']) ?>"
                                     alt="<?= e($product['nama']) ?>"
                                     class="product-img"
                                     loading="lazy">
                                <?php if ($product['stok'] == 0): ?>
                                    <span class="badge-sold-out">Habis</span>
                                <?php elseif ($product['stok'] <= 5): ?>
                                    <span class="badge-low-stock">Stok Terbatas</span>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="product-info">
                            <h3 class="product-name">
                                <a href="<?= BASE_URL ?>/product/detail?id=<?= $product['id'] ?>"><?= e($product['nama']) ?></a>
                            </h3>
                            <p class="product-desc"><?= e(mb_substr($product['deskripsi'], 0, 80)) ?>...</p>
                            <div class="product-footer">
                                <span class="product-price"><?= formatRupiah($product['harga']) ?></span>
                                <?php if ($product['stok'] > 0): ?>
                                    <a href="<?= BASE_URL ?>/product/detail?id=<?= $product['id'] ?>" class="btn btn-primary btn-sm">Beli</a>
                                <?php else: ?>
                                    <span class="btn btn-disabled btn-sm">Habis</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- PAGINATION -->
            <?php if ($pages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $pages; $i++): ?>
                        <a href="<?= BASE_URL ?>/home?page=<?= $i ?>"
                           class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">🚚</span>
                <h4>Pengiriman Cepat</h4>
                <p>Pesanan dikirim dalam 1-3 hari kerja ke seluruh Indonesia</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">💎</span>
                <h4>Kualitas Premium</h4>
                <p>Bahan pilihan berkualitas tinggi yang nyaman dipakai</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🔒</span>
                <h4>Pembayaran Aman</h4>
                <p>Transaksi terlindungi dengan sistem keamanan terpercaya</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">↩️</span>
                <h4>Mudah Dikembalikan</h4>
                <p>Garansi pengembalian produk dalam 7 hari jika tidak sesuai</p>
            </div>
        </div>
    </div>
</section>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
