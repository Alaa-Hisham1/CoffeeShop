<?php
// include config
require_once __DIR__ .'/includes/config.php';

// Include header
require_once __DIR__.'/includes/header.php';
?>

<!-- Start Home Section -->
<div class="home sm-100">
    <div class="layer">
        <div class="caption">
            <h1>We serve the richest coffee</h1>
            <h1>Start your day with a coffee</h1>
        </div>
    </div>
</div>
<!-- End Home Section -->

<div class="defination" id="defination">
    <div class="container">
        <div class="video sm-100 lg-50">
            <video loop autoplay muted src="<?= ASSETS ?>videos/coffee-break.mp4"></video>
        </div>
        <div class="txt sm-100 lg-50">
            <h2>Who we are?</h2>
            <p>We are a passionate coffee shop that believes coffee is much more than just a beverage — it’s a way of life. Since the day we opened our doors, our mission has been simple: to create a place where people can gather, relax, and connect over a truly exceptional cup of coffee. Every day, we are inspired by the vibrant energy of our community and the rich traditions behind every coffee bean. We carefully select our beans from trusted farms around the world, working closely with farmers who share our values of sustainability, ethical trade, and quality craftsmanship. Each batch of coffee is roasted to perfection and brewed with love, ensuring that every sip delivers a rich, full-bodied flavor that awakens the senses. We are proud to offer more than just coffee. Our menu features a delicious selection of teas, handcrafted pastries, and wholesome snacks, all made with the same dedication to quality and care. We believe in supporting local artisans and small businesses, and you’ll often find locally made goods showcased in our shop. Beyond our menu, we are deeply committed to giving back to the community that has given us so much — through charity events, environmental initiatives, and partnerships with local organizations.</p>
        </div>
    </div>
</div>

<?php
// Include footer
require_once __DIR__.'/includes/footer.php';
?>
