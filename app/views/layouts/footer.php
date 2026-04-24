</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="nav-brand" style="margin-bottom:12px;">
                    <span class="brand-icon">👗</span>
                    <span style="font-size:1.3rem;">Ima<strong>Store</strong></span>
                </div>
                <p>Toko baju online terpercaya dengan koleksi fashion terbaik untuk semua kesempatan.</p>
            </div>
            <div>
                <h4 class="footer-title">Belanja</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>/home">Semua Produk</a></li>
                    <li><a href="<?= BASE_URL ?>/cart">Keranjang</a></li>
                    <li><a href="<?= BASE_URL ?>/orders">Pesanan Saya</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Akun</h4>
                <ul class="footer-links">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="<?= BASE_URL ?>/logout">Keluar</a></li>
                    <?php else: ?>
                        <li><a href="<?= BASE_URL ?>/login">Login</a></li>
                        <li><a href="<?= BASE_URL ?>/register">Daftar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Hubungi Kami</h4>
                <ul class="footer-links">
                    <li>📧 admin@imastore.com</li>
                    <li>📱 +62 812 3456 7890</li>
                    <li>📍 Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> ImaStore. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>

<script>
// Mobile nav toggle
document.getElementById('navToggle')?.addEventListener('click', function () {
    document.querySelector('.nav-links').classList.toggle('open');
});
</script>
</body>
</html>
