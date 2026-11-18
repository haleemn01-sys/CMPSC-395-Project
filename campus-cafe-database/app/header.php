<?php
start_app_session();
$current = basename($_SERVER['SCRIPT_NAME']);
$nav = empty($_SESSION['staff_id']) ? [] : [
    'index.php'     => 'Dashboard',
    'menu.php'      => 'Menu',
    'customers.php' => 'Customers',
    'orders.php'    => 'Orders',
    'sales.php'     => 'Sales',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Campus Cafe') ?> · Campus Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">☕ Campus Cafe</a>
    <nav>
        <?php foreach ($nav as $file => $label): ?>
            <a href="<?= $file ?>" class="<?= $current === $file ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach; ?>
        <?php if (!empty($_SESSION['staff_id'])): ?>
            <span class="staff-name"><?= e($_SESSION['staff_name'] ?? $_SESSION['staff_username']) ?></span>
            <form method="post" action="logout.php" class="inline">
                <?= csrf_field() ?>
                <button class="nav-logout" type="submit">Log out</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash <?= e($_SESSION['flash']['type']) ?>"><?= e($_SESSION['flash']['message']) ?></div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
