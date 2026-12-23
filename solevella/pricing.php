<?php $title='Pricing'; require 'includes/header.php'; ?>
<section class="wrap"><h1>Pricing</h1><p>Per pair, in US dollars. Shipping and any sales tax are not included; we send them to you in writing before you pay.</p>
<div class="scroll"><table><tr><th>Shoe</th><th>Category</th><th>US sizes</th><th>Price</th></tr>
<?php foreach(PRODUCTS as [$n,$c,$pr,$sz]) echo '<tr><td>'.e($n).'</td><td>'.e($c).'</td><td>'.str_replace(',',', ',$sz).'</td><td>'.money($pr).'</td></tr>'; ?></table></div>
<p><a class="btn" href="products.php">Shop all shoes</a></p></section>
<?php require 'includes/footer.php';
