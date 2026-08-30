<?php
require_once __DIR__ . '/config/functions.php';

$productId = (int)($_GET['id'] ?? 0);

if (isset($_SESSION['cart'][$productId])) {
    unset($_SESSION['cart'][$productId]);
    setFlash('success', 'Item removed from cart.');
}

redirect('cart.php');
