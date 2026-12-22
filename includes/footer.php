<?php
// BrandList - shared page footer (includes/footer.php)
// Category links come from MongoDB, so the footer always matches the live data.
$footerCategories = [];
try {
    $footerCategories = $db->categories->find([], ['sort' => ['category_name' => 1]])->toArray();
} catch (Throwable $e) {
    $footerCategories = [];
}
?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-col">
            <a class="logo" href="index.php">
                <img class="logo-mark-img" src="assets/images/brandlist-mark.png" alt="BrandList logo" width="42" height="42">
                <span class="logo-text">BrandList<small>All Brands. One List.</small></span>
            </a>
            <p>The brands you love and their best offers — all in one place.</p>
            <div class="social-links">
                <a href="https://www.facebook.com/" target="_blank" rel="noopener" aria-label="BrandList on Facebook">f</a>
                <a href="https://www.instagram.com/" target="_blank" rel="noopener" aria-label="BrandList on Instagram">&#9998;</a>
                <a href="https://x.com/" target="_blank" rel="noopener" aria-label="BrandList on X">X</a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="brands.php">All Brands</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="deals.php">Latest Deals</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Categories</h4>
            <ul>
                <?php foreach ($footerCategories as $cat): ?>
                    <li><a href="categories.php?slug=<?= esc($cat['slug']) ?>"><?= esc($cat['category_name']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contact</h4>
            <ul>
                <li>BrandList — All Brands. One List.</li>
                <li><a href="mailto:hello@brandlist.pk">hello@brandlist.pk</a></li>
                <li><a href="admin/index.php">Admin Login</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">&copy; <?= date('Y') ?> BrandList — All Brands. One List. Every deal is checked on the brand's official website.</div>
    </div>
</footer>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script src="assets/js/main.js"></script>
</body>
</html>
