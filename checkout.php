<?php
require_once __DIR__ . '/config/functions.php';

requireLogin();

$cart = getCart();
if (empty($cart)) {
    redirect('cart.php');
}

$pageTitle = 'Checkout';
$errors = [];

$userStmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$userStmt->execute([':id' => $_SESSION['user_id']]);
$user = $userStmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid session, please try again.';
    }

    $fullName = trim($_POST['full_name'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    if ($fullName === '') $errors[] = 'Full name is required.';
    if ($phone === '') $errors[] = 'Phone number is required.';
    if ($address === '') $errors[] = 'Shipping address is required.';

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Re-validate stock at checkout time
            foreach ($cart as $item) {
                $stockStmt = $pdo->prepare("SELECT stock FROM products WHERE id = :id FOR UPDATE");
                $stockStmt->execute([':id' => $item['id']]);
                $stock = (int)$stockStmt->fetchColumn();
                if ($stock < $item['quantity']) {
                    throw new Exception($item['name'] . ' no longer has enough stock.');
                }
            }

            $total = cartTotal();

            $orderStmt = $pdo->prepare("INSERT INTO orders (user_id, full_name, phone, address, total, status)
                                         VALUES (:user_id, :full_name, :phone, :address, :total, 'pending')");
            $orderStmt->execute([
                ':user_id'   => $_SESSION['user_id'],
                ':full_name' => $fullName,
                ':phone'     => $phone,
                ':address'   => $address,
                ':total'     => $total,
            ]);
            $orderId = $pdo->lastInsertId();

            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                                        VALUES (:order_id, :product_id, :product_name, :price, :quantity)");
            $updateStockStmt = $pdo->prepare("UPDATE products SET stock = stock - :qty WHERE id = :id");

            foreach ($cart as $item) {
                $itemStmt->execute([
                    ':order_id'     => $orderId,
                    ':product_id'   => $item['id'],
                    ':product_name' => $item['name'],
                    ':price'        => $item['price'],
                    ':quantity'     => $item['quantity'],
                ]);
                $updateStockStmt->execute([
                    ':qty' => $item['quantity'],
                    ':id'  => $item['id'],
                ]);
            }

            $pdo->commit();

            unset($_SESSION['cart']);
            setFlash('success', 'Your order #' . $orderId . ' was placed successfully!');
            redirect('orders.php');

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Order failed: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="page-title">Checkout</h1>

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= clean($error) ?></div>
        <?php endforeach; ?>

        <div class="cart-layout">
            <form method="POST" action="checkout.php" class="checkout-form">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

                <h3>Shipping Details</h3>

                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= clean($user['full_name']) ?>" required>

                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" value="<?= clean($user['phone'] ?? '') ?>" required>

                <label for="address">Shipping Address</label>
                <textarea id="address" name="address" rows="4" required><?= clean($user['address'] ?? '') ?></textarea>

                <p class="payment-note">Payment method: <strong>Cash on Delivery</strong></p>

                <button type="submit" class="btn btn-primary btn-block">Place Order</button>
            </form>

            <div class="cart-summary">
                <h3>Order Summary</h3>
                <?php foreach ($cart as $item): ?>
                    <div class="summary-row">
                        <span><?= clean($item['name']) ?> &times; <?= $item['quantity'] ?></span>
                        <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?= formatPrice(cartTotal()) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
