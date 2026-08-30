<?php
require_once __DIR__ . '/config/functions.php';
requireLogin();

$pageTitle = 'My Orders';

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY created_at DESC");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$itemsStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = :oid");

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="page-title">My Orders</h1>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <p>You haven't placed any orders yet.</p>
                <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <?php
                        $itemsStmt->execute([':oid' => $order['id']]);
                        $items = $itemsStmt->fetchAll();
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <strong>Order #<?= $order['id'] ?></strong>
                                <span class="order-date"><?= date('M d, Y - H:i', strtotime($order['created_at'])) ?></span>
                            </div>
                            <span class="order-status status-<?= clean($order['status']) ?>"><?= ucfirst($order['status']) ?></span>
                        </div>
                        <div class="order-items">
                            <?php foreach ($items as $item): ?>
                                <div class="order-item-row">
                                    <span><?= clean($item['product_name']) ?> &times; <?= $item['quantity'] ?></span>
                                    <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="order-footer">
                            <span>Shipping to: <?= clean($order['address']) ?></span>
                            <strong>Total: <?= formatPrice($order['total']) ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
