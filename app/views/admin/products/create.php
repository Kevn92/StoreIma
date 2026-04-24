<?php
$pageTitle = 'Tambah Produk';
require APP_PATH . '/views/layouts/admin_header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="form-card">
    <div class="form-card-header">
        <h3>Tambah Produk Baru</h3>
        <a href="<?= BASE_URL ?>/admin/products" class="btn btn-outline btn-sm">← Kembali</a>
    </div>
    <form action="<?= BASE_URL ?>/admin/products/store" method="POST" enctype="multipart/form-data" id="productForm">
        <div class="form-grid">
            <div class="form-group">
                <label for="nama" class="form-label">Nama Produk <span class="required">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control"
                       placeholder="Contoh: Kemeja Oxford Premium"
                       value="<?= e($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="harga" class="form-label">Harga (Rp) <span class="required">*</span></label>
                <input type="number" id="harga" name="harga" class="form-control"
                       placeholder="Contoh: 150000" min="1" step="500"
                       value="<?= e($_POST['harga'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="stok" class="form-label">Stok <span class="required">*</span></label>
                <input type="number" id="stok" name="stok" class="form-control"
                       placeholder="Jumlah stok" min="0"
                       value="<?= e($_POST['stok'] ?? '') ?>" required>
            </div>
            <div class="form-group form-group-full">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"
                          placeholder="Deskripsi lengkap produk..."><?= e($_POST['deskripsi'] ?? '') ?></textarea>
            </div>
            <div class="form-group form-group-full">
                <label for="gambar" class="form-label">Gambar Produk</label>
                <div class="file-upload-area" id="fileArea">
                    <input type="file" id="gambar" name="gambar" class="file-input"
                           accept="image/jpeg,image/png,image/webp,image/gif"
                           onchange="previewImage(this)">
                    <div class="file-upload-placeholder" id="fileLabel">
                        <span class="upload-icon">📁</span>
                        <p>Klik untuk pilih gambar atau drag & drop</p>
                        <small>JPG, PNG, WEBP, GIF (maks. 2MB)</small>
                    </div>
                    <img id="imagePreview" class="img-preview" src="" alt="Preview" style="display:none">
                </div>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Simpan Produk</button>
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
            document.getElementById('fileLabel').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
document.getElementById('fileArea').addEventListener('dragover', (e) => {
    e.preventDefault();
    e.currentTarget.classList.add('drag-over');
});
document.getElementById('fileArea').addEventListener('dragleave', (e) => {
    e.currentTarget.classList.remove('drag-over');
});
document.getElementById('fileArea').addEventListener('drop', (e) => {
    e.preventDefault();
    e.currentTarget.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    document.getElementById('gambar').files = e.dataTransfer.files;
    previewImage(document.getElementById('gambar'));
});
</script>

<?php require APP_PATH . '/views/layouts/admin_footer.php'; ?>
