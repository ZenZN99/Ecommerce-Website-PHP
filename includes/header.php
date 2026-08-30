<?php require_once __DIR__ . '/../config/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? clean($pageTitle) . ' - ' . SITE_NAME : SITE_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= BASE_URL ?>/index.php" class="logo">Zen<span>Store</span></a>

        <form class="search-form" action="<?= BASE_URL ?>/index.php" method="GET">
            <input type="text" name="search" placeholder="Search products..." value="<?= clean($_GET['search'] ?? '') ?>">
            <button type="submit" aria-label="Search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
        </form>

        <nav class="main-nav">
            <a href="<?= BASE_URL ?>/index.php">Home</a>
            <a href="<?= BASE_URL ?>/index.php#categories">Categories</a>
            <a href="<?= BASE_URL ?>/cart.php" class="cart-link">
                Cart
                <span class="cart-badge"><?= cartCount() ?></span>
            </a>
            <?php if (isLoggedIn()): ?>
                <?php if (isAdmin()): ?>
                    <a href="<?= BASE_URL ?>/admin/index.php">Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/orders.php">My Orders</a>
                <a href="<?= BASE_URL ?>/logout.php">Logout (<?= clean($_SESSION['full_name']) ?>)</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login.php">Login</a>
                <a href="<?= BASE_URL ?>/register.php" class="btn-nav">Sign Up</a>
            <?php endif; ?>
        </nav>

        <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main>
<?php
$flashSuccess = getFlash('success');
$flashError = getFlash('error');
?>
<?php if ($flashSuccess): ?>
    <div class="container"><div class="alert alert-success"><?= clean($flashSuccess) ?></div></div>
<?php endif; ?>
<?php if ($flashError): ?>
    <div class="container"><div class="alert alert-error"><?= clean($flashError) ?></div></div>
<?php endif; ?>
