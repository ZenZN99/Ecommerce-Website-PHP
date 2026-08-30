<?php
$pageTitle = 'Products';
require_once __DIR__ . '/includes/header.php';

// Delete product
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $img = $stmt->fetchColumn();

    $del = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $del->execute([':id' => $id]);

    if ($img && file_exists(UPLOAD_PATH . $img)) {
        @unlink(UPLOAD_PATH . $img);
    }
    setFlash('success', 'Product deleted.');
    redirect('admin/products.php');
}

$products = $pdo->query("SELECT p.*, c.name AS category_name FROM products p
                          LEFT JOIN categories c ON p.category_id = c.id
                          ORDER BY p.created_at DESC")->fetchAll();
?>

<div class="admin-panel">
    <div class="panel-header">
        <h2>All Products</h2>
        <a href="product-form.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><img src="<?= productImage($p['image']) ?>" class="table-thumb" alt=""></td>
                <td><?= clean($p['name']) ?></td>
                <td><?= clean($p['category_name'] ?? '-') ?></td>
                <td><?= formatPrice($p['price']) ?></td>
                <td><?= $p['stock'] ?></td>
                <td class="table-actions">
                    <a href="product-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <a href="products.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
            <tr><td colspan="6">No products yet.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
