<?php
// BrandList - Home page (index.php)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/global-brands.php';

// Auto sale sync: official websites se taaza sale percentages.
saleSyncTick($db);

$pageTitle = 'All Your Favourite Brands, One Place';
$activePage = 'home';

// --- Data for the page (all from MongoDB) ---
$categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();
$categoryNames = [];
foreach ($categories as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
}

// Featured brands: Muntaha Jewellery (the owner's own brand) first, then the
// other brands flagged is_featured in the seed data, A-Z (max 7 more).
$featured = [];
$muntaha = $db->brands->findOne(['slug' => 'muntaha-jewellery'], ['typeMap' => $TYPEMAP]);
if ($muntaha) {
    $featured[] = $muntaha;
}
$others = $db->brands->find(
    ['slug' => ['$ne' => 'muntaha-jewellery'], 'is_featured' => true],
    ['typeMap' => $TYPEMAP, 'sort' => ['brand_name' => 1], 'limit' => 7]
)->toArray();
// Mix the featured local labels with curated global icons so the first
// screen reads as one list: local, global, local, global...
$featuredGlobal = [];
foreach (['Nike', 'Zara', 'Apple', 'Gucci', 'Sephora', 'Samsung'] as $pickName) {
    $pick = curatedBrandByName($pickName);
    if ($pick) {
        $featuredGlobal[] = $pick;
    }
}
$featured = array_merge($featured, mixBrandLists($others, $featuredGlobal));

// Latest ACTIVE deals, highest discount first (max 3 local, mixed below
// with global sale cards).
$now = new MongoDB\BSON\UTCDateTime();
$dealDocs = $db->discounts->find(
    ['status' => 'active', 'start_date' => ['$lte' => $now], 'end_date' => ['$gte' => $now]],
    ['typeMap' => $TYPEMAP, 'sort' => ['discount_percentage' => -1], 'limit' => 3]
)->toArray();
$brandMap = [];
foreach ($db->brands->find([], ['typeMap' => $TYPEMAP])->toArray() as $b) {
    $brandMap[(string) $b['_id']] = $b;
}
// Home deals grid: local verified deals interleaved with global
// sale cards (Nike, Zara, H&M...) — a visible mix.
$homeDealPairs = [];
foreach ($dealDocs as $deal) {
    $homeDealPairs[] = ['deal' => $deal, 'brand' => $brandMap[(string) $deal['brand_id']] ?? null];
}
$homeDeals = mixDealLists($homeDealPairs, array_slice(globalDealCards(), 0, 3));

// Brands with an active deal right now (for the "Check Sale" button on cards).
$activeDealBrandIds = activeDealBrandIds($db);
$activeDealDiscounts = activeDealMaxDiscount($db);

// Which brands are already in this user's wishlist (to paint the buttons)?
$wishlistIds = [];
if (isLoggedIn()) {
    foreach ($db->wishlists->find(['user_id' => new MongoDB\BSON\ObjectId(currentUser()['id'])], ['typeMap' => $TYPEMAP])->toArray() as $w) {
        $wishlistIds[] = (string) $w['brand_id'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-inner">
        <div>
            <span class="eyebrow">Brands You Love &middot; Deals You'll Love</span>
            <h1>All Your Favourite Brands, <em>One Place.</em></h1>
            <p class="lead">Discover the brands you love and their best offers — search any name, from anywhere, all in one place.</p>
            <div class="hero-actions">
                <a class="btn" href="brands.php">Explore Brands</a>
                <a class="btn btn-outline" href="deals.php">Discover Deals</a>
            </div>
            <div class="hero-stats">
                <div><strong class="stat-word">Handpicked for You</strong><span>Brands chosen with care</span></div>
                <div><strong class="stat-word">Verified Offers</strong><span>Checked on official websites</span></div>
                <div><strong class="stat-word">One Beautiful List</strong><span>Beloved labels &amp; global icons</span></div>
            </div>
        </div>
        <a class="hero-banner" href="deals.php">
            <img src="assets/images/hero-banner.jpg" alt="The brands you love, one list">
            <span class="hero-banner-text"><strong>ALL BRANDS. ONE LIST.</strong><span>The brands you love, one list</span></span>
        </a>
    </div>
</section>

<section class="circle-menu-wrap" aria-label="Browse categories">
    <div class="container">
        <div class="circle-menu">
            <?php foreach ($categories as $cat): ?>
                <a class="circle-item" href="categories.php?slug=<?= esc($cat['slug']) ?>">
                    <span class="circle-thumb"><?= categoryIcon($cat['icon'] ?? 'gem') ?></span>
                    <span class="circle-label"><?= esc($cat['category_name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <p class="swipe-hint">Swipe for more &rarr;</p>
    </div>
</section>

<?php
// Global icons showcase: well-known international brands as search
// shortcuts. Clicking one searches it — the live API finds and saves it
// in MongoDB if it is not already in the database.
$globalIcons = [
    'Nike' => 'nike.com', 'Zara' => 'zara.com', 'Apple' => 'apple.com',
    'Adidas' => 'adidas.com', 'H&M' => 'hm.com', 'Gucci' => 'gucci.com',
    'Samsung' => 'samsung.com', 'IKEA' => 'ikea.com', 'Toyota' => 'toyota.com',
    "McDonald's" => 'mcdonalds.com', "L'Oreal" => 'loreal.com', 'Sony' => 'sony.com',
    'Puma' => 'puma.com', 'Levi\'s' => 'levi.com', 'Nestle' => 'nestle.com',
    'Dior' => 'dior.com', 'Honda' => 'honda.com', 'Pepsi' => 'pepsi.com',
];
?>
<section class="section global-section" aria-label="Global icons">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">The Global Edit</span>
            <h2>Global Icons</h2>
            <p>From Nike to Zara — search any brand in the world and watch it appear, logo, official website and all.</p>
        </div>
        <div class="global-strip">
            <?php foreach ($globalIcons as $wbName => $wbDomain): ?>
                <a class="global-chip" href="search.php?q=<?= urlencode($wbName) ?>" title="Search <?= esc($wbName) ?>">
                    <img src="https://www.google.com/s2/favicons?domain=<?= esc($wbDomain) ?>&amp;sz=128" alt="<?= esc($wbName) ?> logo" loading="lazy" width="44" height="44">
                    <span><?= esc($wbName) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <p style="text-align:center;margin-top:1.4rem"><a class="btn" href="brands.php">Explore All Brands</a></p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Latest Deals</span>
            <h2>Today's Best Discounts</h2>
            <p>Verified sales beside official offers from global icons — click any deal to open the brand's official website.</p>
        </div>
        <?php if ($homeDeals): ?>
            <div class="grid grid-deals">
                <?php foreach ($homeDeals as $pair): ?>
                    <?php $deal = $pair['deal']; $brand = $pair['brand']; $inCompare = in_array((string) $deal['_id'], $_SESSION['compare'] ?? [], true); include __DIR__ . '/includes/deal-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <p style="text-align:center;margin-top:1.6rem"><a class="btn btn-outline" href="deals.php">View All Deals</a></p>
        <?php else: ?>
            <div class="empty"><h3>No active deals right now</h3><p>Check back soon for new verified sales.</p></div>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Featured Brands</span>
            <h2>Loved Around the World</h2>
            <p>A handpicked selection of favourites — including Muntaha Jewellery, our own handmade label. Search any other name and it will join the list.</p>
        </div>
        <?php if ($featured): ?>
            <div class="grid grid-brands">
                <?php foreach ($featured as $brand): ?>
                    <?php $catName = $brand['category_name'] ?? ($categoryNames[(string) $brand['category_id']] ?? ''); $inWishlist = in_array((string) $brand['_id'], $wishlistIds, true); include __DIR__ . '/includes/brand-card.php'; ?>
                <?php endforeach; ?>
            </div>
            <p style="text-align:center;margin-top:1.6rem"><a class="btn btn-outline" href="brands.php">View All Brands</a></p>
        <?php else: ?>
            <div class="empty"><h3>Brands are on their way</h3><p>Search any name above and it will appear here instantly.</p></div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Why Choose BrandList</span>
            <h2>One List. Every Deal.</h2>
        </div>
        <div class="features">
            <div class="feature"><div class="f-num">01</div><h3>All Brands in One Place</h3><p>Fashion, beauty, food, tech and more — every favourite, gathered in one elegant list.</p></div>
            <div class="feature"><div class="f-num">02</div><h3>Easy Deal Discovery</h3><p>Filter by category, discount or expiry and jump straight to the brand's official website.</p></div>
            <div class="feature"><div class="f-num">03</div><h3>Smart Search &amp; Filters</h3><p>Search any name, from anywhere — even one not in our collection yet — and sort by the best offers.</p></div>
            <div class="feature"><div class="f-num">04</div><h3>Save Your Favourites</h3><p>Wishlist the brands you love and compare up to three deals side by side.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Browse Categories</span>
            <h2>Shop By Category</h2>
        </div>
        <div class="grid grid-cats">
            <?php foreach ($categories as $cat): ?>
                <a class="card cat-card" href="categories.php?slug=<?= esc($cat['slug']) ?>">
                    <span class="cat-icon"><?= categoryIcon($cat['icon'] ?? 'gem') ?></span>
                    <h3><?= esc($cat['category_name']) ?></h3>
                    <p><?= esc(categoryDescription($cat)) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="newsletter">
            <h2>Never Miss a Deal</h2>
            <p>Subscribe for the newest offers from the brands you love, delivered to your inbox.</p>
            <form action="newsletter.php" method="post">
                <?= csrf_field() ?>
                <input type="email" name="email" placeholder="Your email address" required aria-label="Email address">
                <button class="btn btn-light" type="submit">Subscribe</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
