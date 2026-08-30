<?php
/** Expects $p (product row) in scope */
$discount = 0;
if (!empty($p['old_price']) && $p['old_price'] > $p['price']) {
    $discount = round((($p['old_price'] - $p['price']) / $p['old_price']) * 100);
}
?>
<div class="product-card">
    <a href="<?= BASE_URL ?>/product.php?slug=<?= urlencode($p['slug']) ?>" class="product-thumb">
        <img src="<?= productImage($p['image']) ?>" alt="<?= clean($p['name']) ?>" loading="lazy">
        <?php if ($discount > 0): ?><span class="badge-sale">-<?= $discount ?>%</span><?php endif; ?>
        <?php if ((int)$p['stock'] === 0): ?><span class="badge-stock">Out of stock</span><?php endif; ?>
    </a>
    <div class="product-info">
        <a href="<?= BASE_URL ?>/product.php?slug=<?= urlencode($p['slug']) ?>" class="product-name"><?= clean($p['name']) ?></a>
        <div class="product-price">
            <span class="price-current"><?= formatPrice($p['price']) ?></span>
            <?php if (!empty($p['old_price']) && $p['old_price'] > $p['price']): ?>
                <span class="price-old"><?= formatPrice($p['old_price']) ?></span>
            <?php endif; ?>
        </div>
        <form action="<?= BASE_URL ?>/add_to_cart.php" method="POST" class="add-form">
            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
            <input type="hidden" name="redirect" value="index.php">
            <button type="submit" class="btn btn-outline" <?= (int)$p['stock'] === 0 ? 'disabled' : '' ?>>
                <?= (int)$p['stock'] === 0 ? 'Unavailable' : 'Add to Cart' ?>
            </button>
        </form>
    </div>
</div>
