<?php
$title = 'Home';
require 'includes/header.php';

$slides = [
    [
        'Walk the city your way',
        'Court and running-inspired sneakers from $84.',
        'Sneakers',
        'assets/img/img1.jpg'
    ],
    [
        'Evenings, elevated',
        'Pointed pumps and evening heels in rich tones.',
        'Women\'s Heels',
        'assets/img/img2.jpg'
    ],
    [
        'Ready for colder days',
        'Chelsea and lace-up boots with grounded soles.',
        'Boots',
        'assets/img/img3.jpg'
    ]
];
?>

<!-- HERO SLIDER -->
<section class="slider" aria-roledescription="carousel">

    <?php foreach ($slides as $i => [$h, $p, $c, $s]): ?>
        <div class="slide s<?= $i ?><?= $i ? '' : ' on' ?>">
            <div>
                <h1><?= e($h) ?></h1>
                <p><?= e($p) ?></p>
                <a class="btn light" href="products.php?cat=<?= urlencode($c) ?>">
                    Shop <?= e(strtolower($c)) ?>
                </a>
            </div>
            <img src="<?= e($s) ?>" alt="<?= e($h) ?>">
        </div>
    <?php endforeach; ?>

    <div class="dots">
        <?php for ($i = 0; $i < 3; $i++): ?>
            <button aria-label="Show banner <?= $i + 1 ?>"></button>
        <?php endfor; ?>
    </div>

</section>


<!-- ABOUT SECTION -->
<section class="wrap home-about" id="about">

    <h2>Welcome to SoleVella</h2>

    <p>
        Step into a world where fashion meets comfort.
        At SoleVella, we believe every step should reflect your
        personality and confidence.
    </p>

    <p>
        Discover our collection of stylish sneakers, elegant heels,
        comfortable casual shoes and fashionable boots.
        Find your perfect pair for every occasion.
    </p>

    <a href="about.php" class="btn">Read More About Us</a>

</section>


<!-- PRODUCTS SECTION -->
<section class="wrap home-products" id="products">

    <h2>Explore Our Collection</h2>

    <p>Find your perfect pair from our latest footwear collection.</p>

    <div class="grid">

        <?php foreach (PRODUCTS as $slug => $product): ?>
            <?php card($slug); ?>
        <?php endforeach; ?>

    </div>

    <div class="center-btn">
        <a href="products.php" class="btn">View All Products</a>
    </div>

</section>


<!-- CATEGORY SECTION -->
<section class="wrap home-categories" id="categories">

    <h2>Shop By Category</h2>

    <div class="cats">

        <?php foreach (array_unique(array_column(PRODUCTS, 1)) as $c): ?>

            <a href="products.php?cat=<?= urlencode($c) ?>">
                <?= e($c) ?>
            </a>

        <?php endforeach; ?>

    </div>

</section>


<!-- PRICING SECTION -->
<section class="wrap home-pricing" id="pricing">

    <h2>Our Pricing</h2>

    <p>Quality footwear at prices you'll love.</p>

    <div class="grid">

        <article class="card">
            <h3>Sneakers</h3>
            <h2>From $84</h2>
            <p>Comfortable and stylish everyday sneakers.</p>
            <a href="products.php?cat=Sneakers" class="btn">Explore Sneakers</a>
        </article>

        <article class="card">
            <h3>Women's Heels</h3>
            <h2>From $109</h2>
            <p>Elegant heels for every special occasion.</p>
            <a href="products.php?cat=Women%27s%20Heels" class="btn">Explore Heels</a>
        </article>

        <article class="card">
            <h3>Boots</h3>
            <h2>From $139</h2>
            <p>Fashionable boots for everyday adventures.</p>
            <a href="products.php?cat=Boots" class="btn">Explore Boots</a>
        </article>

        <article class="card">
            <h3>Casual Shoes</h3>
            <h2>From $79</h2>
            <p>Relaxed footwear for everyday comfort.</p>
            <a href="products.php?cat=Casual%20Shoes" class="btn">Explore Casual Shoes</a>
        </article>

    </div>

</section>


<!-- WHY CHOOSE US -->
<section class="wrap home-why">

    <h2>Why Choose SoleVella?</h2>

    <div class="grid">

        <article class="card">
            <h3>Modern Styles</h3>
            <p>Discover fashionable footwear for every occasion.</p>
        </article>

        <article class="card">
            <h3>Everyday Comfort</h3>
            <p>Explore footwear designed for your everyday lifestyle.</p>
        </article>

        <article class="card">
            <h3>Easy Ordering</h3>
            <p>Submit your order request with a simple process.</p>
        </article>

        <article class="card">
            <h3>Clear Pricing</h3>
            <p>Review your complete order total before payment.</p>
        </article>

    </div>

</section>


<!-- FAQ SECTION -->
<section class="wrap home-faq" id="faq">

    <h2>Frequently Asked Questions</h2>

    <details>
        <summary>How can I order shoes?</summary>
        <p>Select your shoes, choose your size and add them to your cart.
        Then submit your order request.</p>
    </details>

    <details>
        <summary>Do I need to pay online?</summary>
        <p>No. No payment or card details are collected on this website.</p>
    </details>

    <details>
        <summary>What shoe sizes are available?</summary>
        <p>Available US shoe sizes are displayed on individual product pages.</p>
    </details>

    <details>
        <summary>How much is shipping?</summary>
        <p>Shipping and applicable taxes will be confirmed through email.</p>
    </details>

    <details>
        <summary>Can I cancel my order?</summary>
        <p>You can cancel your order request before making payment.</p>
    </details>

    <div class="center-btn">
        <a href="faq.php" class="btn">View All FAQs</a>
    </div>

</section>


<!-- ORDERING PROCESS -->
<section class="wrap home-order" id="ordering">

    <h2>How Ordering Works</h2>

    <ol>
        <li>Add your favourite shoes and sizes to your cart.</li>
        <li>Send an order request with your US shipping details.</li>
        <li>We email you to confirm availability, shipping, taxes and total.</li>
        <li>Review the details and decide whether to proceed with payment.</li>
    </ol>

</section>



<?php require 'includes/footer.php'; ?>
```