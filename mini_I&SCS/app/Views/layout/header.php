<?php
use App\Core\Security;
$loggedIn = !empty($_SESSION['user']);
$currentPage = (string) ($_GET['page'] ?? 'home');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Security::escape($appName ?? 'Inventory & Stock Control') ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="<?= $loggedIn ? '' : 'login-page' ?>">
<?php if ($loggedIn): ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebarNavigation">
        <a class="brand" href="index.php?page=dashboard">
            <span class="brand-mark">IS</span>
            <span>Stock Control</span>
        </a>
        <nav class="nav-list" aria-label="Main navigation">
            <a class="<?= $currentPage === 'home' ? 'active' : '' ?>" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?> href="index.php?page=home">Home</a>
            <a class="<?= $currentPage === 'about' ? 'active' : '' ?>" <?= $currentPage === 'about' ? 'aria-current="page"' : '' ?> href="index.php?page=about">About</a>
            <a class="<?= $currentPage === 'contact' ? 'active' : '' ?>" <?= $currentPage === 'contact' ? 'aria-current="page"' : '' ?> href="index.php?page=contact">Contact</a>
            <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>" <?= $currentPage === 'dashboard' ? 'aria-current="page"' : '' ?> href="index.php?page=dashboard">Dashboard</a>
            <a class="<?= $currentPage === 'products' ? 'active' : '' ?>" <?= $currentPage === 'products' ? 'aria-current="page"' : '' ?> href="index.php?page=products">Products</a>
            <a class="<?= $currentPage === 'suppliers' ? 'active' : '' ?>" <?= $currentPage === 'suppliers' ? 'aria-current="page"' : '' ?> href="index.php?page=suppliers">Suppliers</a>
            <a class="<?= $currentPage === 'movements' ? 'active' : '' ?>" <?= $currentPage === 'movements' ? 'aria-current="page"' : '' ?> href="index.php?page=movements">Stock movements</a>
            <a class="<?= $currentPage === 'reports' ? 'active' : '' ?>" <?= $currentPage === 'reports' ? 'aria-current="page"' : '' ?> href="index.php?page=reports">Reports</a>
            <a class="<?= $currentPage === 'account' ? 'active' : '' ?>" <?= $currentPage === 'account' ? 'aria-current="page"' : '' ?> href="index.php?page=account">My account</a>
        </nav>
        <div class="sidebar-user">
            <strong><?= Security::escape($_SESSION['user']['username']) ?></strong>
            <span><?= Security::escape(ucfirst($_SESSION['user']['role'])) ?></span>
            <a href="index.php?page=logout">Sign out</a>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <button class="menu-button" type="button" aria-label="Toggle navigation" aria-controls="sidebarNavigation" aria-expanded="false" id="menuButton">Menu</button>
            <div class="topbar-actions">
                <span class="status-dot" aria-hidden="true"></span>
                <span>System online</span>
            </div>
        </header>
        <div class="content-wrap">
<?php else: ?>
<header class="public-header">
    <a class="brand" href="index.php?page=home">
        <span class="brand-mark">IS</span>
        <span>Inventory Control</span>
    </a>
    <nav class="public-nav" aria-label="Main navigation">
        <a class="<?= $currentPage === 'home' ? 'active' : '' ?>" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?> href="index.php?page=home">Home</a>
        <a class="<?= $currentPage === 'about' ? 'active' : '' ?>" <?= $currentPage === 'about' ? 'aria-current="page"' : '' ?> href="index.php?page=about">About</a>
        <a class="<?= $currentPage === 'contact' ? 'active' : '' ?>" <?= $currentPage === 'contact' ? 'aria-current="page"' : '' ?> href="index.php?page=contact">Contact</a>
        <a class="<?= $currentPage === 'register' ? 'active' : '' ?>" <?= $currentPage === 'register' ? 'aria-current="page"' : '' ?> href="index.php?page=register">Register</a>
        <a class="button primary <?= $currentPage === 'login' ? 'active' : '' ?>" <?= $currentPage === 'login' ? 'aria-current="page"' : '' ?> href="index.php?page=login">Sign in</a>
    </nav>
 </header>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert success" role="status"><?= Security::escape($_SESSION['flash_success']) ?></div>
    <?php unset($_SESSION['flash_success']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['flash_error'])): ?>
    <div class="alert error" role="alert"><?= Security::escape($_SESSION['flash_error']) ?></div>
    <?php unset($_SESSION['flash_error']); ?>
<?php endif; ?>
