<?php
$pageTitle = 'Dashboard Admin';
require APP_PATH . '/views/layouts/admin_header.php';
?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#6366f1,#8b5cf6)">👕</div>
        <div class="stat-info">
            <p class="stat-label">Total Produk</p>
            <h2 class="stat-value"><?= $totalProducts ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#f59e0b,#ef4444)">📦</div>
        <div class="stat-info">
            <p class="stat-label">Total Pesanan</p>
            <h2 class="stat-value"><?= $totalOrders ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#10b981,#059669)">👥</div>
        <div class="stat-info">
            <p class="stat-label">Total User</p>
            <h2 class="stat-value"><?= $totalUsers ?></h2>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg,#3b82f6,#1d4ed8)">💰</div>
        <div class="stat-info">
            <p class="stat-label">Total Pendapatan</p>
            <h2 class="stat-value" style="font-size:1.1rem"><?= formatRupiah($totalRevenue) ?></h2>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="<?= BASE_URL ?>/admin/products/create" class="btn btn-primary">+ Tambah Produk</a>
    <a href="<?= BASE_URL ?>/admin/products" class="btn btn-outline">Kelola Produk</a>
    <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-outline">Kelola Pesanan</a>
</div>

<!-- Recent Orders -->
<div class="admin-section">
    <div class="admin-section-header">
        <h3>Pesanan Terbaru</h3>
        <a href="<?= BASE_URL ?>/admin/orders" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <?php if (empty($recentOrders)): ?>
        <p class="text-muted">Belum ada pesanan.</p>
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
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= e($order['username']) ?></td>
                            <td><?= formatRupiah($order['total']) ?></td>
                            <td><?= $order['metode_pembayaran'] === 'cod' ? 'COD' : 'Transfer' ?></td>
                            <td><span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                            <td><?= date('d M Y', strtotime($order['tanggal'])) ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/orders/detail?id=<?= $order['id'] ?>" class="btn btn-outline btn-xs">Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require APP_PATH . '/views/layouts/admin_footer.php'; ?>
