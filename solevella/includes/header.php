<?php require_once __DIR__ . '/../config.php'; ?>
<!doctype html>
<html lang="en-US">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title ?? 'Shoes') ?> | <?= SITE ?></title>
    <meta name="description" content="Sneakers, heels, boots and casual shoes, priced in USD.">
    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,700&family=Jost:wght@400;500&display=swap"
        rel="stylesheet">
    <link rel="shortcut icon" href="/assets/img/img2.jpg" type="image/x-icon">    
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/main.js" defer></script>
</head>

<body>
    <header class="top"><a class="logo" href="index.php"><?= SITE ?></a>
        <button class="menu" aria-expanded="false" aria-controls="nav">Menu</button>
        <nav id="nav">
            <?php foreach (['index' => 'Home', 'about' => 'About', 'products' => 'Products', 'pricing' => 'Pricing', 'faq' => 'FAQ'] as $p => $l): ?>
                <a href="<?= $p ?>.php" <?= basename($_SERVER['SCRIPT_NAME']) === "$p.php" ? ' aria-current="page"' : '' ?>><?= $l ?></a><?php endforeach; ?>
            <a class="bag" href="cart.php">Cart (<?= array_sum($_SESSION['cart']) ?>)</a>
        </nav>
    </header>
    <main>