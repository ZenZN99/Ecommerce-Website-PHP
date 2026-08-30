<?php
require_once __DIR__ . '/config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('cart.php');
}

$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = (int)($_POST['quantity'] ?? 1);

if (isset($_SESSION['cart'][$productId])) {
    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
        setFlash('success', 'Item removed from cart.');
    } else {
        // Clamp to available stock
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = :id");
        $stmt->execute([':id' => $productId]);
        $stock = (int)$stmt->fetchColumn();
        $_SESSION['cart'][$productId]['quantity'] = min($quantity, max(1, $stock));
        setFlash('success', 'Cart updated.');
    }
}

redirect('cart.php');
