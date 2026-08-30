<?php

/**
 * Zen Store - Core config, session & helper functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'Zen Store');
define('BASE_URL', '/zen-store'); // change to your project folder / domain path
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');
define('CURRENCY', '$');

require_once __DIR__ . '/db.php';

/* ---------- Security helpers ---------- */

function clean(string $value)
{
    return htmlspecialchars(trim($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path)
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
}

function requireLogin()
{
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Please login to continue.';
        redirect('login.php');
    }
}

function requireAdmin()
{
    if (!isAdmin()) {
        redirect('index.php');
    }
}

function generateCsrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(string $token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

/* ---------- Flash messages ---------- */

function setFlash(string $type, string $message)
{
    $_SESSION['flash_' . $type] = $message;
}

function getFlash(string $type)
{
    if (!empty($_SESSION['flash_' . $type])) {
        $msg = $_SESSION['flash_' . $type];
        unset($_SESSION['flash_' . $type]);
        return $msg;
    }
    return null;
}

/* ---------- Cart helpers (session based) ---------- */

function getCart()
{
    return $_SESSION['cart'] ?? [];
}

function cartCount()
{
    $count = 0;
    foreach (getCart() as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

function cartTotal()
{
    $total = 0;
    foreach (getCart() as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

/* ---------- Formatting ---------- */

function formatPrice(float | int $price)
{
    return CURRENCY . number_format((float)$price, 2);
}

function productImage(string $image)
{
    $path = UPLOAD_PATH . $image;
    if ($image && file_exists($path)) {
        return UPLOAD_URL . $image;
    }
    return BASE_URL . '/assets/images/no-image.png';
}
