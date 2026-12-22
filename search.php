<?php
// BrandList - Search Results page (search.php)
// Searches brand names, category names and deal titles in MongoDB.
// Filters: category, min/max discount, active-only. Sort: highest discount / A-Z.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/brand-api.php'; // Global brand API fallback
require_once __DIR__ . '/includes/sale-sync.php';

// Auto sale sync: official websites se taaza sale percentages.
saleSyncTick($db);

$pageTitle = 'Search Results';
$activePage = 'brands';

$q = trim($_GET['q'] ?? '');
$categorySlug = trim($_GET['category'] ?? '');
$minDiscount = isset($_GET['min']) && $_GET['min'] !== '' ? (int) $_GET['min'] : null;
$maxDiscount = isset($_GET['max']) && $_GET['max'] !== '' ? (int) $_GET['max'] : null;
$activeOnly = isset($_GET['active']) && $_GET['active'] === '1';
$sort = $_GET['sort'] ?? 'az';
$page = max(1, (int) ($_GET['page'] ?? 1));

$categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();
$categoryNames = [];
$categoryIdBySlug = [];
foreach ($categories as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
    $categoryIdBySlug[$cat['slug']] = $cat['_id'];
}

// --- Global brand API fallback ---
// Brand apne database mein na mile to free API (Wikidata/Wikipedia) se
// duniya bhar se dhoond kar MongoDB mein save kar do, phir normal card
// ki tarah show karo. Agli dafa ye brand database se foran milega.
$apiBrandAdded = null;
if ($q !== '' && $categorySlug === '' && brandApiCleanQuery($q) !== '') {
    $localNameMatches = $db->brands->countDocuments([
        'brand_name' => new MongoDB\BSON\Regex(preg_quote($q, '/'), 'i'),
    ]);
    if ($localNameMatches === 0) {
        try {
            $apiBrandAdded = saveGlobalBrand($db, $TYPEMAP, $q);
        } catch (Throwable $e) {
            $apiBrandAdded = null; // Internet/API masla ho to normal search chale.
        }
        if ($apiBrandAdded) {
            // Nayi category bani ho sakti hai, is liye categories dobara lo.
            $categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();
            $categoryNames = [];
            $categoryIdBySlug = [];
            foreach ($categories as $cat) {
                $categoryNames[(string) $cat['_id']] = $cat['category_name'];
                $categoryIdBySlug[$cat['slug']] = $cat['_id'];
            }
        }
    }
}

// --- Brand search ---
$brandFilter = [];
if ($q !== '') {
    $brandFilter['$or'] = [
        ['brand_name' => new MongoDB\BSON\Regex(preg_quote($q, '/'), 'i')],
        ['description' => new MongoDB\BSON\Regex(preg_quote($q, '/'), 'i')],
    ];
}
// A search term that matches a category name also matches its brands.
if ($q !== '') {
    foreach ($categories as $cat) {
        if (stripos($cat['category_name'], $q) !== false) {
            $brandFilter['$or'][] = ['category_id' => $cat['_id']];
        }
    }
}
if ($categorySlug !== '' && isset($categoryIdBySlug[$categorySlug])) {
    $brandFilter['category_id'] = $categoryIdBySlug[$categorySlug];
}

$totalBrands = $db->brands->countDocuments($brandFilter);
$pg = paginate($totalBrands, 9, $page);
$sortOrder = $sort === 'az' ? ['brand_name' => 1] : ['brand_name' => 1];
$brands = $db->brands->find($brandFilter, ['typeMap' => $TYPEMAP, 'sort' => $sortOrder, 'skip' => $pg['skip'], 'limit' => $pg['perPage']])->toArray();

// --- Deal search (by title + the same discount filters) ---
$now = new MongoDB\BSON\UTCDateTime();
$dealFilter = [];
if ($q !== '') {
    $dealFilter['title'] = new MongoDB\BSON\Regex(preg_quote($q, '/'), 'i');
}
if ($minDiscount !== null) {
    $dealFilter['discount_percentage']['$gte'] = $minDiscount;
}
if ($maxDiscount !== null) {
    $dealFilter['discount_percentage']['$lte'] = $maxDiscount;
}
if ($activeOnly) {
    $dealFilter['status'] = 'active';
    $dealFilter['start_date'] = ['$lte' => $now];
    $dealFilter['end_date'] = ['$gte' => $now];
}
if ($categorySlug !== '' && isset($categoryIdBySlug[$categorySlug])) {
    $catBrandIds = [];
    foreach ($db->brands->find(['category_id' => $categoryIdBySlug[$categorySlug]], ['typeMap' => $TYPEMAP, 'projection' => ['_id' => 1]])->toArray() as $b) {
        $catBrandIds[] = $b['_id'];
    }
    $dealFilter['brand_id'] = ['$in' => $catBrandIds];
}
$dealSort = $sort === 'discount' ? ['discount_percentage' => -1] : ['discount_percentage' => -1];
$deals = $db->discounts->find($dealFilter, ['typeMap' => $TYPEMAP, 'sort' => $dealSort, 'limit' => 12])->toArray();

$brandMap = [];
foreach ($db->brands->find([], ['typeMap' => $TYPEMAP])->toArray() as $b) {
    $brandMap[(string) $b['_id']] = $b;
}
$activeDealBrandIds = activeDealBrandIds($db);
$activeDealDiscounts = activeDealMaxDiscount($db);
$wishlistIds = [];
if (isLoggedIn()) {
    foreach ($db->wishlists->find(['user_id' => new MongoDB\BSON\ObjectId(currentUser()['id'])], ['typeMap' => $TYPEMAP])->toArray() as $w) {
        $wishlistIds[] = (string) $w['brand_id'];
    }
}

// Keep the current filters in the pagination links.
$baseUrl = 'search.php?' . http_build_query(array_filter([
    'q' => $q, 'category' => $categorySlug, 'min' => $minDiscount,
    'max' => $maxDiscount, 'active' => $activeOnly ? '1' : null, 'sort' => $sort,
]));

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Search</span>
            <h1>Search Results</h1>
            <?php if ($q !== ''): ?><p>Showing results for "<strong><?= esc($q) ?></strong>"</p><?php endif; ?>
        </div>

        <form class="toolbar" action="search.php" method="get">
            <input type="search" name="q" placeholder="Search brands, categories or deals..." value="<?= esc($q) ?>">
            <select name="category" aria-label="Category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= esc($cat['slug']) ?>"<?= $categorySlug === $cat['slug'] ? ' selected' : '' ?>><?= esc($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="min" placeholder="Min % off" min="0" max="100" value="<?= $minDiscount !== null ? $minDiscount : '' ?>" style="width:110px" aria-label="Minimum discount">
            <input type="number" name="max" placeholder="Max % off" min="0" max="100" value="<?= $maxDiscount !== null ? $maxDiscount : '' ?>" style="width:110px" aria-label="Maximum discount">
            <label class="checkbox-line"><input type="checkbox" name="active" value="1"<?= $activeOnly ? ' checked' : '' ?>> Active only</label>
            <select name="sort" aria-label="Sort">
                <option value="az"<?= $sort === 'az' ? ' selected' : '' ?>>A to Z</option>
                <option value="discount"<?= $sort === 'discount' ? ' selected' : '' ?>>Highest discount</option>
            </select>
            <button class="btn" type="submit">Search</button>
        </form>

        <?php if ($apiBrandAdded): ?>
            <div class="flash flash-success" style="margin-bottom:1.2rem">
                &#127757; <strong><?= esc(brandDisplayName($apiBrandAdded)) ?></strong> has joined the BrandList collection.
            </div>
        <?php endif; ?>

        <?php if (!$brands && !$deals): ?>
            <div class="empty">
                <h3>No Results Found</h3>
                <p>We could not find that name just yet. Check the spelling, try a different keyword, or clear a filter. (Searching beyond our collection needs an internet connection.)</p>
                <p><a class="btn" href="brands.php">Browse All Brands</a></p>
            </div>
        <?php else: ?>
            <?php if ($brands): ?>
                <h2 style="margin-bottom:1rem">Brands</h2>
                <div class="grid grid-brands">
                    <?php foreach ($brands as $brand): ?>
                        <?php $catName = $categoryNames[(string) $brand['category_id']] ?? ''; $inWishlist = in_array((string) $brand['_id'], $wishlistIds, true); include __DIR__ . '/includes/brand-card.php'; ?>
                    <?php endforeach; ?>
                </div>
                <?= paginationLinks($pg, $baseUrl) ?>
            <?php endif; ?>

            <?php if ($deals): ?>
                <h2 style="margin:2.4rem 0 1rem">Matching Deals</h2>
                <div class="grid grid-deals">
                    <?php foreach ($deals as $deal): ?>
                        <?php $brand = $brandMap[(string) $deal['brand_id']] ?? null; $inCompare = in_array((string) $deal['_id'], $_SESSION['compare'] ?? [], true); include __DIR__ . '/includes/deal-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
