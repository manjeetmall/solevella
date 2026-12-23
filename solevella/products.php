<?php $title = 'Products';
require 'includes/header.php';
$cats = array_unique(array_column(PRODUCTS, 1));
$cat = is_string($_GET['cat'] ?? null) ? $_GET['cat'] : '';
if (!in_array($cat, $cats, true))
    $cat = ''; ?>
<section class="wrap">
    <h1><?= e($cat ?: 'All shoes') ?></h1>
    <p>Choose a US size, then add to your cart. Availability is confirmed by email.</p>
    <div class="cats"><a
            href="products.php">All</a><?php foreach ($cats as $c)
                echo '<a href="products.php?cat=' . urlencode($c) . '">' . e($c) . '</a>'; ?>
    </div>
    <div class="grid"><?php foreach (PRODUCTS as $s => $p)
        if (!$cat || $p[1] === $cat)
            card($s); ?></div>
</section>
<?php require 'includes/footer.php';
