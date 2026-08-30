<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();
$totalRevenue  = $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status != 'cancelled'")->fetchColumn();

$recentOrders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-label">Total Products</span>
        <span class="stat-value"><?= $totalProducts ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total Orders</span>
        <span class="stat-value"><?= $totalOrders ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Customers</span>
        <span class="stat-value"><?= $totalUsers ?></span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Total Revenue</span>
        <span class="stat-value"><?= formatPrice($totalRevenue) ?></span>
    </div>
</div>

<div class="admin-panel">
    <h2>Recent Orders</h2>
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
        <?php foreach ($recentOrders as $order): ?>
            <tr>
                <td>#<?= $order['id'] ?></td>
                <td><?= clean($order['full_name']) ?></td>
                <td><?= formatPrice($order['total']) ?></td>
                <td><span class="order-status status-<?= clean($order['status']) ?>"><?= ucfirst($order['status']) ?></span></td>
                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($recentOrders)): ?>
            <tr><td colspan="5">No orders yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
