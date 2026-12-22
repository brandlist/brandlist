<?php
// BrandList - deal card partial (includes/deal-card.php)
// Expects: $deal (array), $brand (array|null), $inCompare (bool, optional).
// Global deals (is_global, from includes/global-brands.php) render with
// exactly the same detail as local deals. Every percentage shown was
// confirmed on the brand's official website; a local deal whose brand
// has no verified percentage shows no % figure at all. Sale status
// pill reads "Sale Live" (or "Expired" once the sale has ended).
$inCompare = $inCompare ?? false;
$isGlobalDeal = !empty($deal['is_global']);
$expired = $isGlobalDeal ? false : isDealExpired($deal);
$daysLeft = $isGlobalDeal ? 0 : dealDaysLeft($deal);
// Display percentage: global cards carry verified figures; local cards
// show only the verified figure for that brand (null = show no %).
$displayPct = (int) ($deal['discount_percentage'] ?? 0);
if (!$isGlobalDeal) {
    $verifiedPct = $brand ? verifiedLocalSalePercent((string) ($brand['slug'] ?? '')) : null;
    $displayPct = $verifiedPct ?? 0;
}
?>
<article class="card<?= $expired ? ' deal-expired' : '' ?>">
    <div class="deal-head">
        <?php if ($brand): ?>
            <div class="mono small" style="background:<?= esc(brandColor($brand)) ?>"><?= brandLogoImg($brand) ?><?= esc(brandInitial($brand)) ?></div>
            <div>
                <strong><?= esc(brandDisplayName($brand)) ?></strong><br>
                <span class="meta"><?= esc(cleanDisplayText($deal['title'] ?? '')) ?></span>
            </div>
        <?php else: ?>
            <strong><?= esc(cleanDisplayText($deal['title'] ?? '')) ?></strong>
        <?php endif; ?>
        <?php if ($displayPct > 0): ?>
            <span class="deal-pct" style="margin-left:auto"><?= $displayPct ?><small>% OFF</small></span>
        <?php else: ?>
            <span class="deal-pct" style="margin-left:auto">DEAL</span>
        <?php endif; ?>
    </div>
    <p class="desc"><?= esc(cleanDisplayText($deal['description'] ?? '')) ?></p>
    <div>
        <?php if ($isGlobalDeal): ?>
            <span class="pill green">Sale Live</span>
            <span class="pill">&#127757; International</span>
            <span class="pill green">Official Website</span>
        <?php elseif ($expired): ?>
            <span class="pill">Expired</span>
        <?php elseif ($daysLeft > 0 && $daysLeft <= 7): ?>
            <span class="pill amber">Ending soon &middot; <?= $daysLeft ?> day<?= $daysLeft === 1 ? '' : 's' ?> left</span>
        <?php else: ?>
            <span class="pill green">Sale Live</span>
        <?php endif; ?>
        <?php if (!empty($deal['coupon_code'])): ?><span class="pill">Code: <?= esc($deal['coupon_code']) ?></span><?php endif; ?>
    </div>
    <p class="deal-dates"><?= fmtDate($deal['start_date'] ?? null) ?> &ndash; <?= fmtDate($deal['end_date'] ?? null) ?></p>
    <div class="card-actions">
        <?php if (!empty($deal['source_url'])): ?>
            <a class="btn btn-small" href="<?= esc($deal['source_url']) ?>" target="_blank" rel="noopener">Visit Deal &#8599;</a>
        <?php endif; ?>
        <?php if (!$expired && !$isGlobalDeal): ?>
            <button type="button" class="btn btn-small btn-outline js-compare<?= $inCompare ? ' in-compare' : '' ?>" data-deal-id="<?= esc((string) $deal['_id']) ?>"><?= $inCompare ? '&check; In Compare' : '+ Compare' ?></button>
        <?php endif; ?>
    </div>
</article>
