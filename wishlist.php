<?php
// BrandList - Wishlist page (wishlist.php) - login required.
// Wishlist rows live in MongoDB (wishlists collection), one row per user+brand.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();
$pageTitle = 'My Wishlist';
$activePage = '';

$userId = new MongoDB\BSON\ObjectId(currentUser()['id']);

// Remove one brand from the wishlist (POST form with CSRF token).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $brandId = toObjectId($_POST['brand_id'] ?? '');
        if ($brandId) {
            $db->wishlists->deleteOne(['user_id' => $userId, 'brand_id' => $brandId]);
            setFlash('success', 'Removed from your wishlist.');
        }
    }
    redirect('wishlist.php');
}

$rows = $db->wishlists->find(['user_id' => $userId], ['typeMap' => $TYPEMAP, 'sort' => ['created_at' => -1]])->toArray();
$brandIds = array_map(fn($w) => $w['brand_id'], $rows);
$brands = [];
if ($brandIds) {
    foreach ($db->brands->find(['_id' => ['$in' => $brandIds]], ['typeMap' => $TYPEMAP])->toArray() as $b) {
        $brands[(string) $b['_id']] = $b;
    }
}
$categoryNames = [];
foreach ($db->categories->find([], ['typeMap' => $TYPEMAP])->toArray() as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Saved</span>
            <h1>My Wishlist</h1>
            <p>The brands you love, saved in one beautiful list.</p>
        </div>

        <?php if ($rows): ?>
            <div class="grid grid-brands">
                <?php foreach ($rows as $row): ?>
                    <?php $brand = $brands[(string) $row['brand_id']] ?? null; if (!$brand) continue; ?>
                    <?php $catName = $categoryNames[(string) $brand['category_id']] ?? ''; ?>
                    <article class="card">
                        <div class="mono" style="background:<?= esc(brandColor($brand)) ?>"><?= esc(brandInitial($brand)) ?></div>
                        <h3><a href="brand-details.php?slug=<?= esc($brand['slug']) ?>"><?= esc(brandDisplayName($brand)) ?></a></h3>
                        <span class="meta"><?= esc($catName) ?></span>
                        <p class="desc"><?= esc(cleanDisplayText($brand['description'] ?? '')) ?></p>
                        <div class="card-actions">
                            <a class="btn btn-small" href="brand-details.php?slug=<?= esc($brand['slug']) ?>">View Details</a>
                            <form action="wishlist.php" method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="brand_id" value="<?= esc((string) $brand['_id']) ?>">
                                <button class="btn btn-small btn-outline" type="submit" name="remove" value="1">Remove</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty">
                <h3>Your wishlist is empty</h3>
                <p>Save brands you love and find them here later.</p>
                <p><a class="btn" href="brands.php">Explore Brands</a></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
