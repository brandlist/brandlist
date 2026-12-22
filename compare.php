<?php
// BrandList - Compare Deals page (compare.php) - login required.
// Up to 3 deals, kept in the session. The highest discount is highlighted.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();
$pageTitle = 'Compare Deals';
$activePage = '';

$_SESSION['compare'] = $_SESSION['compare'] ?? [];

// Remove one deal from the comparison (POST form with CSRF token).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $id = $_POST['deal_id'] ?? '';
        $_SESSION['compare'] = array_values(array_filter($_SESSION['compare'], fn($x) => $x !== $id));
        setFlash('success', 'Deal removed from comparison.');
    }
    redirect('compare.php');
}

// Clear the whole comparison.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear'])) {
    if (csrf_check()) {
        $_SESSION['compare'] = [];
        setFlash('success', 'Comparison cleared.');
    }
    redirect('compare.php');
}

$dealIds = array_map(fn($id) => toObjectId($id), $_SESSION['compare']);
$dealIds = array_values(array_filter($dealIds));
$deals = [];
if ($dealIds) {
    $deals = $db->discounts->find(['_id' => ['$in' => $dealIds]], ['typeMap' => $TYPEMAP])->toArray();
    // Keep the session order.
    $order = array_flip($_SESSION['compare']);
    usort($deals, fn($a, $b) => ($order[(string) $a['_id']] ?? 0) <=> ($order[(string) $b['_id']] ?? 0));
}
$brandMap = [];
foreach ($db->brands->find([], ['typeMap' => $TYPEMAP])->toArray() as $b) {
    $brandMap[(string) $b['_id']] = $b;
}
$categoryNames = [];
foreach ($db->categories->find([], ['typeMap' => $TYPEMAP])->toArray() as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
}
// Only verified percentages are compared/shown; unverified rows show no %.
foreach ($deals as &$dealRow) {
    $dealBrand = $brandMap[(string) $dealRow['brand_id']] ?? null;
    $dealRow['discount_percentage'] = $dealBrand
        ? (verifiedLocalSalePercent((string) ($dealBrand['slug'] ?? '')) ?? 0)
        : 0;
}
unset($dealRow);
$maxDiscount = $deals ? max(array_column($deals, 'discount_percentage')) : 0;

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Side by side</span>
            <h1>Compare Deals</h1>
            <p>Add up to 3 deals from the deals page and compare them here. The highest discount is highlighted.</p>
        </div>

        <?php if ($deals): ?>
            <div class="table-wrap">
                <table class="data">
                    <thead>
                        <tr><th></th>
                            <?php foreach ($deals as $deal): ?>
                                <th><?= esc(isset($brandMap[(string) $deal['brand_id']]) ? brandDisplayName($brandMap[(string) $deal['brand_id']]) : 'Deal') ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><th>Deal</th><?php foreach ($deals as $deal): ?><td><?= esc(cleanDisplayText($deal['title'] ?? '')) ?></td><?php endforeach; ?></tr>
                        <tr><th>Category</th><?php foreach ($deals as $deal): ?><td><?= esc($categoryNames[(string) (($brandMap[(string) $deal['brand_id']] ?? [])['category_id'] ?? '')] ?? '-') ?></td><?php endforeach; ?></tr>
                        <tr><th>Discount</th><?php foreach ($deals as $deal): ?><td class="<?= $maxDiscount > 0 && (int) $deal['discount_percentage'] === (int) $maxDiscount ? 'best' : '' ?>"><?= (int) $deal['discount_percentage'] > 0 ? (int) $deal['discount_percentage'] . '% OFF' : 'Sale Live' ?><?= $maxDiscount > 0 && (int) $deal['discount_percentage'] === (int) $maxDiscount ? ' &starf; Highest' : '' ?></td><?php endforeach; ?></tr>
                        <tr><th>Coupon Code</th><?php foreach ($deals as $deal): ?><td><?= !empty($deal['coupon_code']) ? esc($deal['coupon_code']) : '-' ?></td><?php endforeach; ?></tr>
                        <tr><th>Valid Until</th><?php foreach ($deals as $deal): ?><td><?= fmtDate($deal['end_date'] ?? null) ?></td><?php endforeach; ?></tr>
                        <tr><th>Deal Link</th><?php foreach ($deals as $deal): ?><td><?php if (!empty($deal['source_url'])): ?><a href="<?= esc($deal['source_url']) ?>" target="_blank" rel="noopener">Visit Deal &#8599;</a><?php else: ?>-<?php endif; ?></td><?php endforeach; ?></tr>
                        <tr><th></th><?php foreach ($deals as $deal): ?><td>
                            <form action="compare.php" method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="deal_id" value="<?= esc((string) $deal['_id']) ?>">
                                <button class="btn btn-small btn-outline" type="submit" name="remove" value="1">Remove</button>
                            </form>
                        </td><?php endforeach; ?></tr>
                    </tbody>
                </table>
            </div>
            <p style="margin-top:1.2rem">
                <a class="btn btn-outline" href="deals.php">Add More Deals</a>
                <form action="compare.php" method="post" class="inline-form">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline" type="submit" name="clear" value="1">Clear Comparison</button>
                </form>
            </p>
        <?php else: ?>
            <div class="empty">
                <h3>No deals to compare yet</h3>
                <p>Go to the deals page and tap "+ Compare" on up to 3 deals.</p>
                <p><a class="btn" href="deals.php">Browse Deals</a></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
