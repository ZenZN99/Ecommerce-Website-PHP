<?php
$pageTitle = 'Product Form';
require_once __DIR__ . '/includes/header.php';

$editId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = [
    'id' => 0,
    'name' => '',
    'slug' => '',
    'description' => '',
    'price' => '',
    'old_price' => '',
    'stock' => '',
    'category_id' => '',
    'image' => '',
    'is_featured' => 0,
];
$errors = [];

if ($editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $editId]);
    $found = $stmt->fetch();
    if ($found) $product = $found;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

function slugify(string $text)
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') . '-' . substr(uniqid(), -5);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $categoryId  = (int)($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price       = (float)($_POST['price'] ?? 0);
    $oldPrice    = $_POST['old_price'] !== '' ? (float)$_POST['old_price'] : null;
    $stock       = (int)($_POST['stock'] ?? 0);
    $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;
    $imageName   = $product['image'];
    if ($name === '') $errors[] = 'Product name is required.';
    if ($price <= 0) $errors[] = 'Price must be greater than 0.';

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        } elseif ($_FILES['image']['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Image must be smaller than 3MB.';
        } else {
            $newName = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . $newName)) {
                $imageName = $newName;
            } else {
                $errors[] = 'Failed to upload image.';
            }
        }
    }

    if (empty($errors)) {
        if ($editId > 0) {
            $stmt = $pdo->prepare("UPDATE products SET category_id=:cat, name=:name, description=:desc,
                                    price=:price, old_price=:old_price, stock=:stock, image=:image, is_featured=:feat
                                    WHERE id=:id");
            $stmt->execute([
                ':cat' => $categoryId ?: null,
                ':name' => $name,
                ':desc' => $description,
                ':price' => $price,
                ':old_price' => $oldPrice,
                ':stock' => $stock,
                ':image' => $imageName,
                ':feat' => $isFeatured,
                ':id' => $editId,
            ]);
            setFlash('success', 'Product updated successfully.');
        } else {
            $slug = slugify($name);
            $stmt = $pdo->prepare("INSERT INTO products (category_id, name, slug, description, price, old_price, stock, image, is_featured)
                                    VALUES (:cat, :name, :slug, :desc, :price, :old_price, :stock, :image, :feat)");
            $stmt->execute([
                ':cat' => $categoryId ?: null,
                ':name' => $name,
                ':slug' => $slug,
                ':desc' => $description,
                ':price' => $price,
                ':old_price' => $oldPrice,
                ':stock' => $stock,
                ':image' => $imageName ?: 'no-image.png',
                ':feat' => $isFeatured,
            ]);
            setFlash('success', 'Product added successfully.');
        }
        redirect('admin/products.php');
    }
}
?>

<div class="admin-panel">
    <h2><?= $editId > 0 ? 'Edit Product' : 'Add New Product' ?></h2>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endforeach; ?>

    <form method="POST" action="product-form.php<?= $editId > 0 ? '?id=' . $editId : '' ?>" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div>
                <label>Product Name</label>
                <input type="text" name="name" value="<?= clean($product['name']) ?>" required>
            </div>
            <div>
                <label>Category</label>
                <select name="category_id">
                    <option value="">-- Select --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= clean($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Price</label>
                <input type="number" step="0.01" name="price" value="<?= clean($product['price']) ?>" required>
            </div>
            <div>
                <label>Old Price (optional, for discount)</label>
                <input type="number" step="0.01" name="old_price" value="<?= clean($product['old_price']) ?>">
            </div>
            <div>
                <label>Stock Quantity</label>
                <input type="number" name="stock" value="<?= clean($product['stock']) ?>" required>
            </div>
            <div>
                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">
                <?php if ($product['image']): ?>
                    <img src="<?= productImage($product['image']) ?>" class="table-thumb" style="margin-top:8px;">
                <?php endif; ?>
            </div>
        </div>

        <label>Description</label>
        <textarea name="description" rows="5"><?= clean($product['description']) ?></textarea>

        <label class="checkbox-label">
            <input type="checkbox" name="is_featured" <?= $product['is_featured'] ? 'checked' : '' ?>>
            Show as Featured Product
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $editId > 0 ? 'Update Product' : 'Add Product' ?></button>
            <a href="products.php" class="btn btn-link">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>