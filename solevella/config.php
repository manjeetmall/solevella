<?php
// ===== Edit these settings =====
const SITE = 'SoleVella';
const BUSINESS_EMAIL = 'orders@solevella.com'; // Must be a mailbox you own
const BUSINESS_ADDRESS = '432 Main Street, Suite 204 New York, NY 10001 United States 🇺🇸';
const PRODUCTS = [
  'sneaker-aero' => ['Aero Court Sneaker', 'Sneakers', 89, '7,8,9,10,11,12', 'A low-profile court shape.', 'assets/img/img4.jpg'],

  'sneaker-stride' => ['Stride Runner', 'Sneakers', 99, '7,8,9,10,11,12', 'A light sporty silhouette.', 'assets/img/img5.jpg'],
  'sneaker-metro' => ['Metro Retro Sneaker', 'Sneakers', 84, '6,7,8,9,10,11', 'Vintage-inspired lines.', 'assets/img/img6.jpg'],
  'heel-aria' => ['Aria Pointed Pump', 'Women\'s Heels', 109, '5,6,7,8,9,10', 'A clean pointed toe.', 'assets/img/img7.jpg'],
  'heel-luna' => ['Luna Evening Heel', 'Women\'s Heels', 119, '5,6,7,8,9,10', 'An elegant evening heel.', 'assets/img/img8.jpg'],
  'boot-harbor' => ['Harbor Chelsea Boot', 'Boots', 139, '7,8,9,10,11,12', 'A pull-on ankle boot.', 'assets/img/img9.jpg'],
  'boot-summit' => ['Summit Lace Boot', 'Boots', 149, '7,8,9,10,11,12', 'A rugged lace-up boot.', 'assets/img/img10.jpg'],
  'casual-drift' => ['Drift Loafer', 'Casual Shoes', 79, '6,7,8,9,10,11', 'An easy slip-on shoe.', 'assets/img/img11.jpg'],
  'casual-oak' => ['Oak Everyday Shoe', 'Casual Shoes', 94, '7,8,9,10,11,12', 'A smart casual shoe.', 'assets/img/img12.jpg'],
];
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$_SESSION['cart'] ??= [];

function e($v)
{
  return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}
function money($n)
{
  return '$' . number_format($n, 2);
}
function csrf()
{
  return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function img($slug)
{ // A .jpg, .png or .webp with the same name overrides the .svg
  foreach (['jpg', 'png', 'webp', 'svg'] as $x) {
    $f = "assets/img/img1/$slug.$x";
    if (is_file(__DIR__ . "/$f"))
      return $f;
  }
  return '';
}
function card($s)
{
  [$name, $cat, $price, $sizes, $desc, $image] = PRODUCTS[$s]; ?>
  <article class="card">
    <div class="shot"><img src="<?= e($image) ?>" alt="<?= e($name) ?>" loading="lazy"></div>
    <p class="muted"><?= e($cat) ?></p>
    <h3><?= e($name) ?></h3>
    <p><?= e($desc) ?></p>
    <strong><?= money($price) ?></strong>
    <form method="post" action="cart.php" class="row"><?= csrf() ?>
      <input type="hidden" name="action" value="add"><input type="hidden" name="slug" value="<?= e($s) ?>">
      <select name="size" required aria-label="US size for <?= e($name) ?>">
        <option value="">US size</option>
        <?php foreach (explode(',', $sizes) as $z)
          echo "<option>$z</option>"; ?>
      </select>
      <button class="btn">Add to cart</button>
    </form>
  </article>
  <?php
}
