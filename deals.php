<?php
// BrandList - Latest Deals page (deals.php)
// Active deals in the main section, expired deals in a separate section.
// Every percentage shown was confirmed on the brand's official website.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/global-brands.php';

// Auto sale sync: official websites se taaza sale percentages.
saleSyncTick($db);

$pageTitle = 'Latest Deals';
$activePage = 'deals';

$filter = trim($_GET['filter'] ?? 'all');
$now = new MongoDB\BSON\UTCDateTime();

// Map the category filters to category slugs.
$filterCategorySlug = [
    'clothing' => 'clothing-fashion',
    'shoes'    => 'shoes-footwear',
    'beauty'   => 'beauty-skincare',
    'food'     => 'food-restaurants',
][$filter] ?? null;

// Brands for lookup + category filtering.
$brands = $db->brands->find([], ['typeMap' => $TYPEMAP])->toArray();
$brandMap = [];
$categoryOfBrand = [];
foreach ($brands as $b) {
    $brandMap[(string) $b['_id']] = $b;
    $categoryOfBrand[(string) $b['_id']] = (string) $b['category_id'];
}
$brandIdsInCategory = null;
if ($filterCategorySlug) {
    $cat = $db->categories->findOne(['slug' => $filterCategorySlug], ['typeMap' => $TYPEMAP]);
    $brandIdsInCategory = [];
    if ($cat) {
        foreach ($brands as $b) {
            if ((string) $b['category_id'] === (string) $cat['_id']) {
                $brandIdsInCategory[] = $b['_id'];
            }
        }
    }
}

// --- Active deals ---
$activeFilter = ['status' => 'active', 'start_date' => ['$lte' => $now], 'end_date' => ['$gte' => $now]];
if ($brandIdsInCategory !== null) {
    $activeFilter['brand_id'] = ['$in' => $brandIdsInCategory];
}
$sort = ['discount_percentage' => -1];
if ($filter === 'expiring') {
    $activeFilter['end_date'] = ['$gte' => $now, '$lte' => new MongoDB\BSON\UTCDateTime(strtotime('+7 days') * 1000)];
    $sort = ['end_date' => 1];
}
$activeDeals = $db->discounts->find($activeFilter, ['typeMap' => $TYPEMAP, 'sort' => $sort])->toArray();

// Mix global sale cards (Nike, Zara, H&M, Adidas...) between the
// local verified deals. They join the All view and their category filter;
// Highest Discount and Expiring Soon stay purely local and factual.
$localDealPairs = [];
foreach ($activeDeals as $deal) {
    $localDealPairs[] = ['deal' => $deal, 'brand' => $brandMap[(string) $deal['brand_id']] ?? null];
}
$globalPairs = in_array($filter, ['highest', 'expiring'], true)
    ? []
    : globalDealCards($filterCategorySlug);
$mixedDeals = mixDealLists($localDealPairs, $globalPairs);

// --- Expired deals (end date already passed), shown separately ---
$expiredFilter = ['end_date' => ['$lt' => $now]];
if ($brandIdsInCategory !== null) {
    $expiredFilter['brand_id'] = ['$in' => $brandIdsInCategory];
}
$expiredDeals = $db->discounts->find($expiredFilter, ['typeMap' => $TYPEMAP, 'sort' => ['end_date' => -1]])->toArray();

$filters = [
    'all' => 'All Deals', 'clothing' => 'Clothing', 'shoes' => 'Shoes',
    'beauty' => 'Beauty', 'food' => 'Food', 'highest' => 'Highest Discount',
    'expiring' => 'Expiring Soon',
];

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Discounts</span>
            <h1>Latest Deals</h1>
            <p>Handpicked offers from the brands you love. Compare, then shop on the official website.</p>
        </div>

        <div class="demo-notice"><strong>Real sales:</strong> local offers sit beside sale cards from global icons like Nike, Zara and H&amp;M. Clicking Visit Deal always opens the brand's official website, where final prices are confirmed. Sales can end or change, so always confirm the price there.</div>

        <div class="chip-row" style="margin-bottom:1.6rem">
            <?php foreach ($filters as $key => $label): ?>
                <a class="chip<?= $filter === $key ? ' active' : '' ?>" href="deals.php?filter=<?= esc($key) ?>"><?= esc($label) ?></a>
            <?php endforeach; ?>
        </div>

        <h2 style="margin-bottom:1rem">Active Deals</h2>
        <?php if ($mixedDeals): ?>
            <div class="grid grid-deals">
                <?php foreach ($mixedDeals as $pair): ?>
                    <?php $deal = $pair['deal']; $brand = $pair['brand']; $inCompare = in_array((string) $deal['_id'], $_SESSION['compare'] ?? [], true); include __DIR__ . '/includes/deal-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty"><h3>No active deals match this filter</h3><p>Try a different filter, or check the expired deals below.</p></div>
        <?php endif; ?>

        <?php if ($expiredDeals): ?>
            <h2 style="margin:2.4rem 0 1rem">Expired Deals</h2>
            <p style="color:var(--grey);margin-bottom:1rem">These offers have ended and are shown only for reference.</p>
            <div class="grid grid-deals">
                <?php foreach ($expiredDeals as $deal): ?>
                    <?php $brand = $brandMap[(string) $deal['brand_id']] ?? null; $inCompare = false; include __DIR__ . '/includes/deal-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
