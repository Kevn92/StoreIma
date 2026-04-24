<?php
$pageTitle = 'Checkout';
require APP_PATH . '/views/layouts/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="page-title">💳 Checkout</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="checkout-layout">
            <!-- Form -->
            <div class="checkout-form-wrap">
                <form action="<?= BASE_URL ?>/checkout/process" method="POST" id="checkoutForm">
                    <div class="card">
                        <div class="card-header">
                            <h3>📍 Alamat Pengiriman</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="4"
                                          placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos"
                                          required><?= e($_POST['alamat'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card" style="margin-top:20px">
                        <div class="card-header">
                            <h3>💳 Metode Pembayaran</h3>
                        </div>
                        <div class="card-body">
                            <div class="payment-options">
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="transfer_bank"
                                           <?= ($_POST['metode_pembayaran'] ?? '') === 'transfer_bank' ? 'checked' : '' ?>>
                                    <div class="payment-card">
                                        <span class="payment-icon">🏦</span>
                                        <div>
                                            <strong>Transfer Bank</strong>
                                            <p>BCA / Mandiri / BNI / BRI</p>
                                        </div>
                                    </div>
                                </label>
                                <label class="payment-option">
                                    <input type="radio" name="metode_pembayaran" value="cod"
                                           <?= ($_POST['metode_pembayaran'] ?? 'cod') === 'cod' ? 'checked' : '' ?>>
                                    <div class="payment-card">
                                        <span class="payment-icon">💵</span>
                                        <div>
                                            <strong>COD (Bayar di Tempat)</strong>
                                            <p>Bayar saat paket tiba</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:24px">
                        ✅ Buat Pesanan
                    </button>
                </form>
            </div>

            <!-- Summary -->
            <div class="checkout-summary">
                <div class="card">
                    <div class="card-header">
                        <h3>📋 Ringkasan Pesanan</h3>
                    </div>
                    <div class="card-body">
                        <?php foreach ($items as $item): ?>
                            <div class="checkout-item">
                                <img src="<?= productImage($item['gambar']) ?>"
                                     alt="<?= e($item['nama']) ?>" class="checkout-item-img">
                                <div class="checkout-item-info">
                                    <p class="checkout-item-name"><?= e($item['nama']) ?></p>
                                    <p class="checkout-item-meta"><?= $item['qty'] ?> × <?= formatRupiah($item['harga']) ?></p>
                                </div>
                                <span class="checkout-item-sub"><?= formatRupiah($item['subtotal']) ?></span>
                            </div>
                        <?php endforeach; ?>
                        <div class="summary-divider"></div>
                        <div class="summary-row total">
                            <span>Total Pembayaran</span>
                            <span class="summary-total"><?= formatRupiah($total) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>
