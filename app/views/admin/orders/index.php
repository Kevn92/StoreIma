<?php
$pageTitle = 'Kelola Pesanan';
require APP_PATH . '/views/layouts/admin_header.php';
?>

<div class="admin-section-header">
    <h3>Semua Pesanan</h3>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <div class="empty-state">
        <div class="empty-icon">📦</div>
        <p>Belum ada pesanan masuk.</p>
    </div>
<?php else: ?>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong>#<?= $order['id'] ?></strong></td>
                        <td><?= e($order['username']) ?></td>
                        <td><?= formatRupiah($order['total']) ?></td>
                        <td><?= $order['metode_pembayaran'] === 'cod' ? 'COD' : 'Transfer' ?></td>
                        <td>
                            <form action="<?= BASE_URL ?>/admin/orders/update-status" method="POST" class="inline-form">
                                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                <select name="status" class="status-select status-<?= $order['status'] ?>"
                                        onchange="this.form.submit()">
                                    <?php foreach (['pending','diproses','dikirim','selesai','dibatalkan'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                                            <?= ucfirst($s) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        </td>
                        <td><?= date('d M Y', strtotime($order['tanggal'])) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/admin/orders/detail?id=<?= $order['id'] ?>"
                               class="btn btn-outline btn-xs">Detail</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require APP_PATH . '/views/layouts/admin_footer.php'; ?>
