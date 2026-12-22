<?php
// BrandList - Brand Details page (brand-details.php?slug=...)
// Shows the brand, its active + expired deals, and user reviews.
// Logged-in users can add a review (rating 1-5 + comment).
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
$brand = $slug !== '' ? $db->brands->findOne(['slug' => $slug], ['typeMap' => $TYPEMAP]) : null;
if (!$brand) {
    http_response_code(404);
    $pageTitle = 'Brand not found';
    $activePage = 'brands';
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container"><div class="empty"><h3>Brand not found</h3><p>The brand you are looking for does not exist.</p><p><a class="btn" href="brands.php">Back to All Brands</a></p></div></div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = brandDisplayName($brand);
$activePage = 'brands';
$now = new MongoDB\BSON\UTCDateTime();

// --- Handle a new review (POST, logged-in users only) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_review'])) {
    requireLogin();
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $rating = (int) ($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($rating < 1 || $rating > 5) {
            setFlash('error', 'Please choose a rating from 1 to 5 stars.');
        } elseif ($comment === '' || mb_strlen($comment) > 500) {
            setFlash('error', 'Please write a short review (1-500 characters).');
        } else {
            $db->reviews->insertOne([
                'user_id'  => new MongoDB\BSON\ObjectId(currentUser()['id']),
                'brand_id' => $brand['_id'],
                'rating'   => $rating,
                'comment'  => $comment,
                'created_at' => new MongoDB\BSON\UTCDateTime(),
            ]);
            setFlash('success', 'Thank you! Your review was added.');
        }
    }
    redirect('brand-details.php?slug=' . urlencode($slug));
}

// --- Recently viewed brands (kept in the session, max 5) ---
$_SESSION['recently_viewed'] = $_SESSION['recently_viewed'] ?? [];
$_SESSION['recently_viewed'] = array_values(array_unique(array_merge([$slug], $_SESSION['recently_viewed'])));
$_SESSION['recently_viewed'] = array_slice($_SESSION['recently_viewed'], 0, 5);

$category = $db->categories->findOne(['_id' => $brand['category_id']], ['typeMap' => $TYPEMAP]);
$activeDeals = $db->discounts->find(
    ['brand_id' => $brand['_id'], 'status' => 'active', 'start_date' => ['$lte' => $now], 'end_date' => ['$gte' => $now]],
    ['typeMap' => $TYPEMAP, 'sort' => ['discount_percentage' => -1]]
)->toArray();
$expiredDeals = $db->discounts->find(
    ['brand_id' => $brand['_id'], 'end_date' => ['$lt' => $now]],
    ['typeMap' => $TYPEMAP, 'sort' => ['end_date' => -1]]
)->toArray();
$reviews = $db->reviews->find(['brand_id' => $brand['_id']], ['typeMap' => $TYPEMAP, 'sort' => ['created_at' => -1]])->toArray();

// Reviewer names (one lookup per review is fine for a demo-sized list).
$reviewerNames = [];
foreach ($reviews as $r) {
    $u = $db->users->findOne(['_id' => $r['user_id']], ['typeMap' => $TYPEMAP, 'projection' => ['name' => 1]]);
    $reviewerNames[(string) $r['_id']] = $u['name'] ?? 'A BrandList user';
}
$avgRating = $reviews ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : null;

$inWishlist = false;
if (isLoggedIn()) {
    $inWishlist = $db->wishlists->countDocuments([
        'user_id' => new MongoDB\BSON\ObjectId(currentUser()['id']),
        'brand_id' => $brand['_id'],
    ]) > 0;
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <p><a href="brands.php">&larr; All Brands</a></p>
        <div class="brand-hero">
            <div class="mono" style="background:<?= esc(brandColor($brand)) ?>"><?= brandLogoImg($brand) ?><?= esc(brandInitial($brand)) ?></div>
            <div style="flex:1;min-width:240px">
                <h1><?= esc(brandDisplayName($brand)) ?></h1>
                <p>
                    <span class="pill"><?= esc($category['category_name'] ?? '') ?></span>
                    <?php if (brandLocationDisplay($brand) !== ''): ?><span class="pill grey"><?= esc(brandLocationDisplay($brand)) ?></span><?php endif; ?>
                    <?php
                    // Same sale-status rule as brand cards: verified
                    // percentage -> "Sale Live · Up to X% OFF", verified
                    // sale without percentage -> "Sale Live", otherwise
                    // "No Sale". Percentages are never invented.
                    $verifiedPct = verifiedLocalSalePercent((string) ($brand['slug'] ?? ''));
                    if ($verifiedPct !== null && $verifiedPct > 0 && $activeDeals) {
                        $detailsSaleLabel = 'Sale Live · Up to ' . $verifiedPct . '% OFF';
                        $detailsSaleLive = true;
                    } elseif ($verifiedPct === 0 && $activeDeals) {
                        $detailsSaleLabel = 'Sale Live';
                        $detailsSaleLive = true;
                    } elseif (($brand['source'] ?? '') === 'api') {
                        require_once __DIR__ . '/includes/global-brands.php';
                        $detailsSaleLabel = curatedSaleLabel((string) ($brand['brand_name'] ?? ''));
                        $detailsSaleLive = $detailsSaleLabel !== 'No Sale';
                    } else {
                        $detailsSaleLabel = 'No Sale';
                        $detailsSaleLive = false;
                    }
                    ?>
                    <span class="pill <?= $detailsSaleLive ? 'green' : 'grey' ?>"><?= esc($detailsSaleLabel) ?></span>
                    <?php if ($avgRating): ?><span class="pill amber">&#9733; <?= $avgRating ?> / 5</span><?php endif; ?>
                </p>
                <p style="color:var(--grey)"><?= esc(cleanDisplayText($brand['description'] ?? '')) ?></p>
                <div class="card-actions">
                    <a class="btn" href="<?= esc($brand['website']) ?>" target="_blank" rel="noopener">Visit Official Website &#8599;</a>
                    <?php if ($activeDeals && !empty($brand['sale_url'])): ?><a class="btn btn-sale" href="<?= esc($brand['sale_url']) ?>" target="_blank" rel="noopener">Check Sale &#8599;</a><?php endif; ?>
                    <button type="button" class="btn btn-outline js-wishlist<?= $inWishlist ? ' in-wishlist' : '' ?>" data-brand-id="<?= esc((string) $brand['_id']) ?>"><?= $inWishlist ? '&hearts; Saved' : '&#9825; Add to Wishlist' ?></button>
                </div>
            </div>
        </div>

        <h2 style="margin-bottom:1rem">Active Deals</h2>
        <?php if ($activeDeals): ?>
            <div class="grid grid-deals">
                <?php foreach ($activeDeals as $deal): ?>
                    <?php $inCompare = in_array((string) $deal['_id'], $_SESSION['compare'] ?? [], true); include __DIR__ . '/includes/deal-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty"><h3>No Sale</h3><p>Is brand par abhi koi sale nahi hai. Jab sale aayegi to yahan show hogi.</p></div>
        <?php endif; ?>

        <?php if ($expiredDeals): ?>
            <h2 style="margin:2.4rem 0 1rem">Expired Deals</h2>
            <div class="grid grid-deals">
                <?php foreach ($expiredDeals as $deal): ?>
                    <?php $inCompare = false; include __DIR__ . '/includes/deal-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h2 style="margin:2.4rem 0 1rem">User Reviews</h2>
        <?php if ($reviews): ?>
            <?php foreach ($reviews as $r): ?>
                <div class="review">
                    <div class="stars"><?= str_repeat('&#9733;', (int) $r['rating']) . str_repeat('&#9734;', 5 - (int) $r['rating']) ?></div>
                    <p><?= esc($r['comment']) ?></p>
                    <small>by <?= esc($reviewerNames[(string) $r['_id']]) ?> &middot; <?= fmtDate($r['created_at']) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color:var(--grey)">No reviews yet. Be the first to review this brand.</p>
        <?php endif; ?>

        <?php if (isLoggedIn()): ?>
            <div class="form-card wide" style="margin:1.6rem 0 0">
                <h3>Write a Review</h3>
                <form action="brand-details.php?slug=<?= esc($slug) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="rating">Rating</label>
                            <select name="rating" id="rating" required>
                                <option value="">Choose...</option>
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Very Good</option>
                                <option value="3">3 - Good</option>
                                <option value="2">2 - Fair</option>
                                <option value="1">1 - Poor</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comment">Your review</label>
                            <input type="text" name="comment" id="comment" maxlength="500" placeholder="What did you think of this brand?" required>
                        </div>
                    </div>
                    <button class="btn" type="submit" name="add_review" value="1">Submit Review</button>
                </form>
            </div>
        <?php else: ?>
            <p style="margin-top:1.4rem"><a class="btn btn-outline" href="login.php">Log in to write a review</a></p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
