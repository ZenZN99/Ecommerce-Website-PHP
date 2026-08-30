<?php
require_once __DIR__ . '/config/functions.php';
$pageTitle = 'Your Cart';
$cart = getCart();
require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="page-title">Your Cart</h1>

        <?php if (empty($cart)): ?>
            <div class="empty-state">
                <p>Your cart is empty.</p>
                <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <?php foreach ($cart as $item): ?>
                        <div class="cart-item">
                            <img src="<?= productImage($item['image']) ?>" alt="<?= clean($item['name']) ?>">
                            <div class="cart-item-info">
                                <h3><?= clean($item['name']) ?></h3>
                                <p class="price-current"><?= formatPrice($item['price']) ?></p>
                            </div>
                            <form action="<?= BASE_URL ?>/update_cart.php" method="POST" class="cart-qty-form">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0">
                                <button type="submit" class="btn btn-outline btn-sm">Update</button>
                            </form>
                            <div class="cart-item-subtotal">
                                <?= formatPrice($item['price'] * $item['quantity']) ?>
                            </div>
                            <a href="<?= BASE_URL ?>/remove_from_cart.php?id=<?= $item['id'] ?>" class="remove-link" aria-label="Remove">&times;</a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span><?= formatPrice(cartTotal()) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?= formatPrice(cartTotal()) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>/checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                    <a href="<?= BASE_URL ?>/index.php" class="btn btn-link">Continue Shopping</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
