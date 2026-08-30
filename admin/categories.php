<?php
$pageTitle = 'Categories';
require_once __DIR__ . '/includes/header.php';

function slugifyCat($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    if ($name !== '') {
        $slug = slugifyCat($name);
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug) VALUES (:name, :slug)");
        try {
            $stmt->execute([':name' => $name, ':slug' => $slug]);
            setFlash('success', 'Category added.');
        } catch (PDOException $e) {
            setFlash('error', 'Category already exists.');
        }
    }
    redirect('admin/categories.php');
}

// Delete category
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = :id");
    $stmt->execute([':id' => $id]);
    setFlash('success', 'Category deleted.');
    redirect('admin/categories.php');
}

$categories = $pdo->query("SELECT c.*, COUNT(p.id) AS product_count
                            FROM categories c LEFT JOIN products p ON p.category_id = c.id
                            GROUP BY c.id ORDER BY c.name")->fetchAll();
?>

<div class="admin-panel">
    <h2>Add Category</h2>
    <form method="POST" action="categories.php" class="admin-form inline-form">
        <input type="hidden" name="add_category" value="1">
        <input type="text" name="name" placeholder="Category name" required>
        <button type="submit" class="btn btn-primary">Add</button>
    </form>
</div>

<div class="admin-panel">
    <h2>All Categories</h2>
    <table class="admin-table">
        <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= clean($cat['name']) ?></td>
                <td><?= clean($cat['slug']) ?></td>
                <td><?= $cat['product_count'] ?></td>
                <td>
                    <a href="categories.php?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
