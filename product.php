<?php
require_once __DIR__ . '/config/functions.php';

$slug = $_GET['slug'] ?? '';
if ($slug === '') redirect('index.php');

$stmt = $pdo->prepare("SELECT p.*, c.name AS category_name FROM products p
                        LEFT JOIN categories c ON p.category_id = c.id
                        WHERE p.slug = :slug LIMIT 1");
$stmt->execute([':slug' => $slug]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    redirect('index.php');
}

$pageTitle = $product['name'];

// Related products
$relStmt = $pdo->prepare("SELECT * FROM products WHERE category_id = :cat AND id != :id LIMIT 4");
$relStmt->execute([':cat' => $product['category_id'], ':id' => $product['id']]);
$related = $relStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>/index.php">Home</a> /
            <span><?= clean($product['category_name'] ?? 'Products') ?></span> /
            <span><?= clean($product['name']) ?></span>
        </div>

        <div class="product-detail">
            <div class="product-detail-image">
                <img src="<?= productImage($product['image']) ?>" alt="<?= clean($product['name']) ?>">
            </div>
            <div class="product-detail-info">
                <span class="category-tag"><?= clean($product['category_name'] ?? 'Uncategorized') ?></span>
                <h1><?= clean($product['name']) ?></h1>

                <div class="product-price">
                    <span class="price-current large"><?= formatPrice($product['price']) ?></span>
                    <?php if (!empty($product['old_price']) && $product['old_price'] > $product['price']): ?>
                        <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                    <?php endif; ?>
                </div>

                <p class="product-description"><?= nl2br(clean($product['description'])) ?></p>

                <p class="stock-status <?= $product['stock'] > 0 ? 'in-stock' : 'out-stock' ?>">
                    <?= $product['stock'] > 0 ? $product['stock'] . ' in stock' : 'Out of stock' ?>
                </p>

                <?php if ($product['stock'] > 0): ?>
                <form action="<?= BASE_URL ?>/add_to_cart.php" method="POST" class="add-form-detail">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="redirect" value="product.php?slug=<?= urlencode($product['slug']) ?>">
                    <label for="qty">Quantity</label>
                    <div class="qty-control">
                        <button type="button" class="qty-btn" data-action="minus">-</button>
                        <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button type="button" class="qty-btn" data-action="plus">+</button>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Add to Cart</button>
                </form>
                <?php else: ?>
                    <button class="btn btn-primary btn-block" disabled>Out of stock</button>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($related)): ?>
        <div class="related-section">
            <h2 class="section-title">You may also like</h2>
            <div class="product-grid">
                <?php foreach ($related as $p): ?>
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
