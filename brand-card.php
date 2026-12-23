<?php
// BrandList - brand card partial (includes/brand-card.php)
// Expects: $brand (array), $catName (string), $inWishlist (bool, optional),
// $activeDealBrandIds (optional: brand-id strings that have an active deal),
// $activeDealDiscounts (optional: brand-id => highest active deal % off).
// The "Check Sale" button shows only when the brand has an active deal AND
// a verified official sale page (sale_url) — it opens the sale page, not the homepage.
// Curated global brands (source = curated, from includes/global-brands.php)
// render identically; their "View Details" runs the live search, which
// finds the brand through the API and saves it into MongoDB, and their
// "Check Sale" opens the brand's official website.
$inWishlist = $inWishlist ?? false;
$activeDealBrandIds = $activeDealBrandIds ?? [];
$activeDealDiscounts = $activeDealDiscounts ?? [];
$isCurated = ($brand['source'] ?? '') === 'curated';
$showSale = !empty($brand['sale_url']) && isset($activeDealBrandIds[(string) $brand['_id']]);
// Sale status pill, exactly as specified:
//   verified sale + percentage -> "Sale Live · Up to 50% OFF"
//   verified sale, no percentage -> "Sale Live"
//   no confirmed sale -> "No Sale"
// Percentages come only from the verified maps (official websites);
// nothing is ever invented. "Check Sale" remains a button, not a pill.
$saleLabel = 'No Sale';
$saleLive = false;
if ($isCurated) {
    $saleLabel = $brand['sale_label'] ?? 'No Sale';
    $saleLive = $saleLabel !== 'No Sale';
} elseif (!empty($brand['sale_percent'])) {
    // Official website se check ki hui asal sale percentage.
    $saleLabel = 'Sale Live · Up to ' . (int) $brand['sale_percent'] . '% OFF';
    $saleLive = true;
} elseif (!empty($activeDealDiscounts[(string) $brand['_id']])) {
    $saleLabel = 'Sale Live · Up to ' . (int) $activeDealDiscounts[(string) $brand['_id']] . '% OFF';
    $saleLive = true;
} elseif (verifiedLocalSalePercent((string) ($brand['slug'] ?? '')) === 0
          && isset($activeDealBrandIds[(string) $brand['_id']])) {
    // Sale confirmed on the official site, but no percentage stated.
    $saleLabel = 'Sale Live';
    $saleLive = true;
} elseif (($brand['source'] ?? '') === 'api') {
    require_once __DIR__ . '/global-brands.php';
    $saleLabel = curatedSaleLabel((string) ($brand['brand_name'] ?? ''));
    $saleLive = $saleLabel !== 'No Sale';
}
$detailsUrl = $isCurated
    ? 'search.php?q=' . urlencode($brand['brand_name'])
    : 'brand-details.php?slug=' . $brand['slug'];
?>
<article class="card">
    <div class="mono" style="background:<?= esc(brandColor($brand)) ?>"><?= brandLogoImg($brand) ?><?= esc(brandInitial($brand)) ?></div>
    <h3><a href="<?= esc($detailsUrl) ?>"><?= esc(brandDisplayName($brand)) ?></a></h3>
    <span class="meta"><?= esc($catName) ?><?= brandLocationDisplay($brand) !== '' ? ' &middot; ' . esc(brandLocationDisplay($brand)) : '' ?></span>
    <?php if (in_array($brand['source'] ?? '', ['api', 'curated'], true)): ?><span class="pill">&#127757; International</span><?php endif; ?>
    <span class="pill <?= $saleLive ? 'green' : 'grey' ?>"><?= esc($saleLabel) ?></span>
    <p class="desc"><?= esc(cleanDisplayText($brand['description'] ?? '')) ?></p>
    <div class="card-actions">
        <a class="btn btn-small" href="<?= esc($detailsUrl) ?>">View Details</a>
        <?php if ($isCurated && $saleLive && !empty($brand['website'])): ?>
            <a class="btn btn-small btn-sale" href="<?= esc($brand['website']) ?>" target="_blank" rel="noopener">Check Sale &#8599;</a>
        <?php elseif ($showSale): ?>
            <a class="btn btn-small btn-sale" href="<?= esc($brand['sale_url']) ?>" target="_blank" rel="noopener">Check Sale &#8599;</a>
        <?php endif; ?>
        <?php if (!empty($brand['website'])): ?><a class="btn btn-small btn-outline" href="<?= esc($brand['website']) ?>" target="_blank" rel="noopener">Visit Website &#8599;</a><?php endif; ?>
        <?php if (!$isCurated): ?>
            <button type="button" class="btn btn-small btn-outline js-wishlist<?= $inWishlist ? ' in-wishlist' : '' ?>" data-brand-id="<?= esc((string) $brand['_id']) ?>"><?= $inWishlist ? '&hearts; Saved' : '&#9825; Wishlist' ?></button>
        <?php endif; ?>
    </div>
</article>
