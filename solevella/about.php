<?php $title = 'About';
require 'includes/header.php'; ?>
<section class="wrap text">
    <h1>About SoleVella</h1>
    <h2>What we offer</h2>
    <p>SoleVella is an online footwear shop for US customers, with a focused edit of sneakers, women’s heels, boots and
        casual shoes. A small range makes it easier to compare and choose.</p>
    <h2>How we work</h2>
    <p>You send a request, we check availability and confirm the full cost by email, and you decide whether to go ahead.
        Our prices are shown in US dollars.</p>
    <h2>Talk to us</h2>
    <p>Questions about a style or size are welcome by email before you order.</p>
    <p>Contact: <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p>
</section>
<?php require 'includes/footer.php';
