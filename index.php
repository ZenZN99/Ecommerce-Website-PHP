<?php
require_once __DIR__ . '/config/functions.php';

$pageTitle = 'Home';

// Filters
$search = trim($_GET['search'] ?? '');
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT p.*, c.name AS category_name FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND p.name LIKE :search";
    $params[':search'] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $sql .= " AND p.category_id = :cat";
    $params[':cat'] = $categoryId;
}
$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$featuredStmt = $pdo->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 4");
$featured = $featuredStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="eyebrow">New Season Collection</span>
            <h1>Simple living, <br>thoughtfully curated.</h1>
            <p>Discover premium products designed for balance, quality and calm — all in one place.</p>
            <a href="#products" class="btn btn-primary">Shop Now</a>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="hero-circle"></div>
        </div>
    </div>
</section>

<?php if (!empty($featured) && $search === '' && $categoryId === 0): ?>
<section class="section">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        <div class="product-grid">
            <?php foreach ($featured as $p): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="categories">
    <div class="container">
        <h2 class="section-title">Shop by Category</h2>
        <div class="category-grid">
            <a href="index.php" class="category-chip <?= $categoryId === 0 ? 'active' : '' ?>">All</a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?category=<?= $cat['id'] ?>" class="category-chip <?= $categoryId === (int)$cat['id'] ? 'active' : '' ?>">
                    <?= clean($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="products">
    <div class="container">
        <h2 class="section-title">
            <?= $search !== '' ? 'Search results for "' . clean($search) . '"' : 'All Products' ?>
        </h2>

        <?php if (empty($products)): ?>
            <p class="empty-state">No products found. Try a different search or category.</p>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $p): ?>
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
