<?php
// BrandList - About Us page (about.php)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'About Us';
$activePage = 'about';
include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container" style="max-width:760px">
        <div class="section-head" style="text-align:left;margin:0 0 1.6rem;max-width:none">
            <span class="eyebrow">About BrandList</span>
            <h1>All Brands. One List.</h1>
        </div>
        <p>BrandList brings together the brands you love and the offers worth your time — all in one beautiful list. Instead of visiting ten different websites to find a sale, you open one list and see the brands, their collections and their latest deals in one place.</p>
        <p>From beloved local labels to global icons like Nike, Zara and Apple, every brand sits side by side here. And if a name you love is not on the list yet, simply search for it — it will appear instantly and join the collection.</p>
        <h2 style="margin-top:2rem">Our mission</h2>
        <p>Shopping should feel simple and joyful. Our mission is to save you time and money: one honest list where you can discover brands, compare offers and shop with confidence, without opening a dozen tabs.</p>
        <h2 style="margin-top:2rem">How it works</h2>
        <ul style="list-style:disc;padding-left:1.4rem;margin-bottom:1rem">
            <li><strong>Discover</strong> — browse brands by collection, from clothing and beauty to food and electronics.</li>
            <li><strong>Search any name</strong> — from anywhere in the world. If it is not in our collection yet, it appears instantly.</li>
            <li><strong>Compare offers</strong> — put up to three deals side by side and pick the best one.</li>
            <li><strong>Save your favourites</strong> — build a personal wishlist of the brands you love.</li>
            <li><strong>Shop on the official website</strong> — every deal takes you straight to the brand's own sale page.</li>
        </ul>
        <h2 style="margin-top:2rem">What we stand for</h2>
        <ul style="list-style:disc;padding-left:1.4rem;margin-bottom:1rem">
            <li><strong>Honest offers</strong> — we never invent a discount or a coupon code.</li>
            <li><strong>Every brand welcome</strong> — local favourites and global icons, together in one list.</li>
            <li><strong>Simple and beautiful</strong> — clear words, clean design, no clutter.</li>
        </ul>
        <h2 style="margin-top:2rem">An honest note about deals</h2>
        <p>Deals change every week. Every deal on BrandList is checked on the brand's official website before it is published — BrandList never invents a discount. Clicking a deal opens the brand's official sale page, where you can confirm the latest price.</p>
        <p><a class="btn" href="brands.php">Explore Brands</a> <a class="btn btn-outline" href="contact.php">Contact Us</a></p>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
