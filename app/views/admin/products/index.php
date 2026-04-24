<?php
$pageTitle = 'Kelola Produk';
require APP_PATH . '/views/layouts/admin_header.php';
?>

<div class="admin-section-header">
    <h3>Daftar Produk</h3>
    <a href="<?= BASE_URL ?>/admin/products/create" class="btn btn-primary">+ Tambah Produk</a>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<?php if (empty($products)): ?>
    <div class="empty-state">
        <div class="empty-icon">👕</div>
        <p>Belum ada produk. Tambahkan produk pertama Anda!</p>
        <a href="<?= BASE_URL ?>/admin/products/create" class="btn btn-primary">Tambah Produk</a>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $i => $p): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td>
                            <img src="<?= productImage($p['gambar']) ?>"
                                 alt="<?= e($p['nama']) ?>" class="table-product-img">
                        </td>
                        <td>
                            <strong><?= e($p['nama']) ?></strong>
                            <p class="table-desc"><?= e(mb_substr($p['deskripsi'], 0, 60)) ?>...</p>
                        </td>
                        <td><?= formatRupiah($p['harga']) ?></td>
                        <td>
                            <?php if ($p['stok'] == 0): ?>
                                <span class="badge-danger">Habis</span>
                            <?php elseif ($p['stok'] <= 5): ?>
                                <span class="badge-warning"><?= $p['stok'] ?></span>
                            <?php else: ?>
                                <span class="badge-success"><?= $p['stok'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="action-td">
                            <a href="<?= BASE_URL ?>/admin/products/edit?id=<?= $p['id'] ?>"
                               class="btn btn-outline btn-xs">✏ Edit</a>
                            <form action="<?= BASE_URL ?>/admin/products/delete" method="POST" class="inline-form">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-xs"
                                        onclick="return confirm('Hapus produk ini?')">🗑 Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/admin_footer.php'; ?>
