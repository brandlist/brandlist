<?php
// BrandList - All Brands page (brands.php)
// Search box + category filter, all read live from MongoDB.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/global-brands.php';

// Auto sale sync: official websites se taaza sale percentages.
saleSyncTick($db);

$pageTitle = 'All Brands';
$activePage = 'brands';

$search = trim($_GET['q'] ?? '');
$categorySlug = trim($_GET['category'] ?? '');

$categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();
$categoryNames = [];
$categoryIdBySlug = [];
foreach ($categories as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
    $categoryIdBySlug[$cat['slug']] = $cat['_id'];
}

// Build the MongoDB filter from the search box and category dropdown.
$filter = [];
if ($search !== '') {
    $filter['brand_name'] = new MongoDB\BSON\Regex(preg_quote($search, '/'), 'i');
}
if ($categorySlug !== '' && isset($categoryIdBySlug[$categorySlug])) {
    $filter['category_id'] = $categoryIdBySlug[$categorySlug];
}

$brands = $db->brands->find($filter, ['typeMap' => $TYPEMAP, 'sort' => ['brand_name' => 1]])->toArray();

// Mix in the curated global brands (filtered the same way) so the directory
// opens as a visible blend of beloved local labels and global icons.
$curated = curatedBrands(isset($categoryIdBySlug[$categorySlug]) ? $categorySlug : null);
if ($search !== '') {
    $curated = array_values(array_filter($curated, function ($brand) use ($search) {
        return stripos($brand['brand_name'], $search) !== false
            || stripos($brand['description'], $search) !== false;
    }));
}
$brands = mixBrandLists($brands, $curated);

// Brands with an active deal right now (for the "Check Sale" button on cards).
$activeDealBrandIds = activeDealBrandIds($db);
$activeDealDiscounts = activeDealMaxDiscount($db);

$wishlistIds = [];
if (isLoggedIn()) {
    foreach ($db->wishlists->find(['user_id' => new MongoDB\BSON\ObjectId(currentUser()['id'])], ['typeMap' => $TYPEMAP])->toArray() as $w) {
        $wishlistIds[] = (string) $w['brand_id'];
    }
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Directory</span>
            <h1>All Brands</h1>
            <p>Beloved local labels and global icons, side by side. Search any other name and we will find it for you instantly.</p>
        </div>

        <form class="toolbar" action="brands.php" method="get">
            <input type="search" name="q" placeholder="Search brands..." value="<?= esc($search) ?>" aria-label="Search brands">
            <select name="category" aria-label="Filter by category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['slug']) ?>"<?= $categorySlug === $cat['slug'] ? ' selected' : '' ?>><?= esc($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn" type="submit">Filter</button>
            <?php if ($search !== '' || $categorySlug !== ''): ?><a class="btn btn-outline" href="brands.php">Clear</a><?php endif; ?>
        </form>

        <?php if ($brands): ?>
            <p style="color:var(--grey);margin-bottom:1.4rem">Showing brands in our collection — search any other brand to add it instantly.</p>
            <div class="grid grid-brands">
                <?php foreach ($brands as $brand): ?>
                    <?php $catName = $brand['category_name'] ?? ($categoryNames[(string) $brand['category_id']] ?? ''); $inWishlist = in_array((string) $brand['_id'], $wishlistIds, true); include __DIR__ . '/includes/brand-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty"><h3>Not in our collection yet</h3><p>Try the search above — any brand in the world can be found and added instantly.</p></div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
