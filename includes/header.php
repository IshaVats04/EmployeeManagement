<?php
/**
 * Page header: opens the HTML document, shows the navigation and any flash message.
 *
 * Each page sets these variables before including this file:
 *   $pageTitle   text shown in the browser tab
 *   $basePath    '' for pages in the main folder, '../' for pages inside employees/
 *   $currentPage name of the menu item to highlight
 */
$pageTitle   = $pageTitle ?? APP_NAME;
$basePath    = $basePath ?? '';
$currentPage = $currentPage ?? '';
$isLoggedIn  = !empty($_SESSION['admin_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e($basePath) ?>assets/css/style.css">
    <script src="<?= e($basePath) ?>assets/js/main.js" defer></script>
</head>
<body>

<?php if ($isLoggedIn): ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e($basePath) ?>dashboard.php"><?= e(APP_NAME) ?></a>

        <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="main-nav">Menu</button>

        <nav id="main-nav" class="main-nav">
            <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>"
               href="<?= e($basePath) ?>dashboard.php">Dashboard</a>
            <a class="<?= $currentPage === 'employees' ? 'active' : '' ?>"
               href="<?= e($basePath) ?>employees/index.php">Employees</a>
            <a class="<?= $currentPage === 'add' ? 'active' : '' ?>"
               href="<?= e($basePath) ?>employees/create.php">Add Employee</a>

            <span class="user-tag">Signed in as <?= e($_SESSION['admin_username'] ?? '') ?></span>

            <form method="post" action="<?= e($basePath) ?>logout.php" class="logout-form"
                  data-confirm="Do you want to log out?">
                <?= csrfField() ?>
                <button type="submit" class="btn-link">Logout</button>
            </form>
        </nav>
    </div>
</header>
<?php endif; ?>

<main class="container">
    <?= renderFlash() ?>
