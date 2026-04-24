<?php
$pageTitle = 'Edit Produk';
require APP_PATH . '/views/layouts/admin_header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="form-card">
    <div class="form-card-header">
        <h3>Edit Produk</h3>
        <a href="<?= BASE_URL ?>/admin/products" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <form action="<?= BASE_URL ?>/admin/products/update" method="POST" enctype="multipart/form-data" id="editForm">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <div class="form-grid">
            <div class="form-group">
                <label for="nama" class="form-label">Nama Produk <span class="required">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control"
                       value="<?= e($product['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label for="harga" class="form-label">Harga (Rp) <span class="required">*</span></label>
                <input type="number" id="harga" name="harga" class="form-control"
                       min="1" step="500" value="<?= $product['harga'] ?>" required>
            </div>
            <div class="form-group">
                <label for="stok" class="form-label">Stok <span class="required">*</span></label>
                <input type="number" id="stok" name="stok" class="form-control"
                       min="0" value="<?= $product['stok'] ?>" required>
            </div>
            <div class="form-group form-group-full">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"><?= e($product['deskripsi']) ?></textarea>
            </div>
            <div class="form-group form-group-full">
                <label class="form-label">Gambar Produk</label>
                <div class="current-img-wrap">
                    <?php if ($product['gambar']): ?>
                        <p class="form-hint">Gambar saat ini:</p>
                        <img src="<?= productImage($product['gambar']) ?>"
                             alt="<?= e($product['nama']) ?>" class="current-img" id="imagePreview">
                    <?php else: ?>
                        <img id="imagePreview" class="img-preview" src="" alt="Preview" style="display:none">
                    <?php endif; ?>
                </div>
                <div class="file-upload-area" id="fileArea">
                    <input type="file" id="gambar" name="gambar" class="file-input"
                           accept="image/jpeg,image/png,image/webp,image/gif"
                           onchange="previewImage(this)">
                    <div class="file-upload-placeholder">
                        <span class="upload-icon">📁</span>
                        <p>Klik untuk ganti gambar (opsional)</p>
                        <small>JPG, PNG, WEBP, GIF (maks. 2MB)</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Perbarui Produk</button>
            <a href="<?= BASE_URL ?>/admin/products" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            const preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.style.display = 'block';
            preview.classList.add('current-img');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require APP_PATH . '/views/layouts/admin_footer.php'; ?>
