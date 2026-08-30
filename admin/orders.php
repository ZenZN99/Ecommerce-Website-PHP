<?php
$pageTitle = 'Orders';
require_once __DIR__ . '/includes/header.php';

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = (int)$_POST['order_id'];
    $status  = $_POST['status'];
    $allowed = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
    if (in_array($status, $allowed, true)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $status, ':id' => $orderId]);
        setFlash('success', 'Order #' . $orderId . ' status updated.');
    }
    redirect('admin/orders.php');
}

$orders = $pdo->query("SELECT o.*, u.email FROM orders o
                        JOIN users u ON o.user_id = u.id
                        ORDER BY o.created_at DESC")->fetchAll();
?>

<div class="admin-panel">
    <h2>All Orders</h2>
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Customer</th><th>Email</th><th>Total</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td>#<?= $order['id'] ?></td>
                <td><?= clean($order['full_name']) ?></td>
                <td><?= clean($order['email']) ?></td>
                <td><?= formatPrice($order['total']) ?></td>
                <td>
                    <form method="POST" action="orders.php" class="status-form">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <select name="status" onchange="this.form.submit()">
                            <?php foreach (['pending','processing','shipped','completed','cancelled'] as $s): ?>
                                <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($orders)): ?>
            <tr><td colspan="6">No orders yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
