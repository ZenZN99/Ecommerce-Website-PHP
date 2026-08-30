<?php
require_once __DIR__ . '/config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$productId = (int)($_POST['product_id'] ?? 0);
$quantity  = max(1, (int)($_POST['quantity'] ?? 1));
$redirectTo = $_POST['redirect'] ?? 'index.php';

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $productId]);
$product = $stmt->fetch();

if (!$product || $product['stock'] < 1) {
    setFlash('error', 'This product is not available.');
    redirect($redirectTo);
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];

if (isset($cart[$productId])) {
    $newQty = $cart[$productId]['quantity'] + $quantity;
    $cart[$productId]['quantity'] = min($newQty, $product['stock']);
} else {
    $cart[$productId] = [
        'id'       => $product['id'],
        'name'     => $product['name'],
        'price'    => $product['price'],
        'image'    => $product['image'],
        'quantity' => min($quantity, $product['stock']),
    ];
}

$_SESSION['cart'] = $cart;

setFlash('success', $product['name'] . ' was added to your cart.');
redirect($redirectTo);
