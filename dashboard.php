<?php
// BrandList - User Dashboard (dashboard.php) - login required.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();
$pageTitle = 'My Dashboard';
$activePage = '';

$userId = new MongoDB\BSON\ObjectId(currentUser()['id']);
$user = $db->users->findOne(['_id' => $userId], ['typeMap' => $TYPEMAP]);

// Wishlist brands.
$wishlist = $db->wishlists->find(['user_id' => $userId], ['typeMap' => $TYPEMAP, 'sort' => ['created_at' => -1]])->toArray();
$wishlistBrandIds = array_map(fn($w) => $w['brand_id'], $wishlist);
$savedBrands = [];
if ($wishlistBrandIds) {
    $savedBrands = $db->brands->find(['_id' => ['$in' => $wishlistBrandIds]], ['typeMap' => $TYPEMAP])->toArray();
}
$brandMap = [];
foreach ($savedBrands as $b) {
    $brandMap[(string) $b['_id']] = $b;
}
$categoryNames = [];
foreach ($db->categories->find([], ['typeMap' => $TYPEMAP])->toArray() as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
}

// Recently viewed brands (slugs stored in the session by brand-details.php).
$recentBrands = [];
foreach ($_SESSION['recently_viewed'] ?? [] as $slug) {
    $b = $db->brands->findOne(['slug' => $slug], ['typeMap' => $TYPEMAP]);
    if ($b) {
        $recentBrands[] = $b;
    }
}

$activeDealBrandIds = activeDealBrandIds($db);
$activeDealDiscounts = activeDealMaxDiscount($db);
include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head" style="text-align:left;margin:0 0 1.6rem;max-width:none">
            <span class="eyebrow">My Account</span>
            <h1>Welcome, <?= esc(currentUser()['name']) ?></h1>
            <p><?= esc(currentUser()['email']) ?> &middot; Member since <?= $user ? fmtDate($user['created_at']) : '' ?> &middot; Role: <?= esc(currentUser()['role']) ?></p>
        </div>

        <div class="stat-grid">
            <div class="stat"><strong><?= count($savedBrands) ?></strong><span>Saved Brands</span></div>
            <div class="stat"><strong><?= count($recentBrands) ?></strong><span>Recently Viewed</span></div>
            <div class="stat"><strong><?= count($_SESSION['compare'] ?? []) ?></strong><span>Deals in Compare</span></div>
        </div>

        <h2 style="margin-bottom:1rem">My Saved Brands</h2>
        <?php if ($savedBrands): ?>
            <div class="grid grid-brands">
                <?php foreach ($savedBrands as $brand): ?>
                    <?php $catName = $categoryNames[(string) $brand['category_id']] ?? ''; $inWishlist = true; include __DIR__ . '/includes/brand-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty"><h3>No saved brands yet</h3><p>Tap the heart on any brand to save it here.</p><p><a class="btn" href="brands.php">Explore Brands</a></p></div>
        <?php endif; ?>

        <?php if ($recentBrands): ?>
            <h2 style="margin:2.4rem 0 1rem">Recently Viewed</h2>
            <div class="grid grid-brands">
                <?php foreach ($recentBrands as $brand): ?>
                    <?php $catName = $categoryNames[(string) $brand['category_id']] ?? ''; $inWishlist = in_array((string) $brand['_id'], $wishlistBrandIds ? array_map('strval', $wishlistBrandIds) : [], true); include __DIR__ . '/includes/brand-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
