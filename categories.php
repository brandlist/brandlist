<?php
// BrandList - Categories page (categories.php)
// Category cards come from MongoDB. Clicking one lists only that category's brands.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/global-brands.php';

// Auto sale sync: official websites se taaza sale percentages.
saleSyncTick($db);

$pageTitle = 'Categories';
$activePage = 'categories';

$slug = trim($_GET['slug'] ?? '');
$categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();

$selected = null;
$brands = [];
foreach ($categories as $cat) {
    if ($slug !== '' && $cat['slug'] === $slug) {
        $selected = $cat;
    }
}
if ($selected) {
    $brands = $db->brands->find(['category_id' => $selected['_id']], ['typeMap' => $TYPEMAP, 'sort' => ['brand_name' => 1]])->toArray();
    // Every collection is a rich mix: local labels interleaved with the
    // curated global icons of this category.
    $brands = mixBrandLists($brands, curatedBrands($selected['slug']));
    $pageTitle = $selected['category_name'] . ' Brands';
}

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
            <span class="eyebrow">Browse</span>
            <h1><?= $selected ? esc($selected['category_name']) : 'Categories' ?></h1>
            <p><?= $selected ? esc(categoryDescription($selected)) : 'Choose a collection to explore.' ?></p>
        </div>

        <?php if ($selected): ?>
            <p style="margin-bottom:1.4rem"><a class="btn btn-outline btn-small" href="categories.php">&larr; All Categories</a></p>
            <?php if ($brands): ?>
                <p style="color:var(--grey);margin-bottom:1.4rem">Showing brands in our collection — search any other brand to add it instantly.</p>
                <div class="grid grid-brands">
                    <?php foreach ($brands as $brand): ?>
                        <?php $catName = $brand['category_name'] ?? $selected['category_name']; $inWishlist = in_array((string) $brand['_id'], $wishlistIds, true); include __DIR__ . '/includes/brand-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty"><h3>New brands are on their way</h3><p>Search any brand you love and it will appear here instantly.</p></div>
            <?php endif; ?>
        <?php else: ?>
            <div class="grid grid-cats">
                <?php foreach ($categories as $cat): ?>
                    <a class="card cat-card" href="categories.php?slug=<?= esc($cat['slug']) ?>">
                        <span class="cat-icon"><?= categoryIcon($cat['icon'] ?? 'gem') ?></span>
                        <h3><?= esc($cat['category_name']) ?></h3>
                        <p><?= esc(categoryDescription($cat)) ?></p>
                        <span class="cat-explore">Explore the Collection &rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
