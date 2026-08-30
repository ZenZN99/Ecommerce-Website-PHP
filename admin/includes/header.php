<?php
require_once __DIR__ . '/../../config/functions.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? clean($pageTitle) . ' - Admin' : 'Admin' ?> | Zen Store</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="<?= BASE_URL ?>/admin/index.php" class="logo">Zen<span>Store</span></a>
        <nav class="admin-nav">
            <a href="<?= BASE_URL ?>/admin/index.php">Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/products.php">Products</a>
            <a href="<?= BASE_URL ?>/admin/categories.php">Categories</a>
            <a href="<?= BASE_URL ?>/admin/orders.php">Orders</a>
            <a href="<?= BASE_URL ?>/index.php">View Store</a>
            <a href="<?= BASE_URL ?>/logout.php">Logout</a>
        </nav>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <h1><?= isset($pageTitle) ? clean($pageTitle) : 'Dashboard' ?></h1>
            <span>Hi, <?= clean($_SESSION['full_name']) ?></span>
        </header>

        <div class="admin-content">
        <?php
        $flashSuccess = getFlash('success');
        $flashError = getFlash('error');
        ?>
        <?php if ($flashSuccess): ?><div class="alert alert-success"><?= clean($flashSuccess) ?></div><?php endif; ?>
        <?php if ($flashError): ?><div class="alert alert-error"><?= clean($flashError) ?></div><?php endif; ?>
