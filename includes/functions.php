<?php
// BrandList - shared helper functions (includes/functions.php)
// Every output that comes from the database or user input goes through esc().

// Escape a string for safe HTML output (prevents XSS).
function esc($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ---------- CSRF protection ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . esc(csrf_token()) . '">';
}

function csrf_check(): bool
{
    return isset($_POST['csrf_token'])
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// ---------- Redirect + flash messages ----------
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

// One-time message shown on the next page (type: success | error | info).
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// ---------- Text helpers ----------
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

// Validate a website URL before saving or linking to it.
function validUrl(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

// Keep a form field value after a failed submit.
function old(string $key, string $default = ''): string
{
    return esc($_POST[$key] ?? $default);
}

// ---------- Dates ----------
function fmtDate($value): string
{
    if ($value instanceof MongoDB\BSON\UTCDateTime) {
        return $value->toDateTime()->format('d M Y');
    }
    if ($value instanceof DateTimeInterface) {
        return $value->format('d M Y');
    }
    if (is_string($value) && $value !== '') {
        return date('d M Y', strtotime($value));
    }
    return '';
}

// Convert an HTML date input (YYYY-MM-DD) into a MongoDB UTCDateTime.
function toUTCDateTime(string $date, string $time = '00:00:00'): MongoDB\BSON\UTCDateTime
{
    return new MongoDB\BSON\UTCDateTime(new DateTime($date . ' ' . $time));
}

// ---------- Deal status ----------
// A deal is ACTIVE only when: status = active AND today is inside its date window.
function dealStatus(array $deal): string
{
    $now = new MongoDB\BSON\UTCDateTime();
    if (($deal['status'] ?? 'active') !== 'active') {
        return 'inactive';
    }
    if (!empty($deal['end_date']) && $deal['end_date'] < $now) {
        return 'expired';
    }
    if (!empty($deal['start_date']) && $deal['start_date'] > $now) {
        return 'upcoming';
    }
    return 'active';
}

function isDealActive(array $deal): bool
{
    return dealStatus($deal) === 'active';
}

function isDealExpired(array $deal): bool
{
    return !empty($deal['end_date'])
        && $deal['end_date'] < new MongoDB\BSON\UTCDateTime();
}

// Days left before a deal expires (0 when already expired).
function dealDaysLeft(array $deal): int
{
    if (empty($deal['end_date'])) {
        return 0;
    }
    $seconds = ($deal['end_date']->toDateTime()->getTimestamp() - time());
    return max(0, (int) ceil($seconds / 86400));
}

// ---------- Active-deal brand lookup ----------
// Brand IDs (as strings) that have at least one ACTIVE deal right now.
// Used to decide whether a brand card shows its "Check Sale" button —
// a button needs BOTH an active deal AND a sale_url on the brand.
function activeDealBrandIds($db): array
{
    $now = new MongoDB\BSON\UTCDateTime();
    $ids = [];
    $cursor = $db->discounts->find(
        ['status' => 'active', 'start_date' => ['$lte' => $now], 'end_date' => ['$gte' => $now]],
        ['typeMap' => ['root' => 'array', 'document' => 'array'], 'projection' => ['brand_id' => 1]]
    );
    foreach ($cursor as $deal) {
        $ids[(string) $deal['brand_id']] = true;
    }
    return $ids;
}

// VERIFIED local sale percentages, by brand slug. Every value was
// confirmed on the brand's OFFICIAL sale page on 16 December 2026
// (see update-deals.php for each source URL); Alkaram, Audionic,
// Sapphire and Khaadi were re-confirmed on 20 December 2026.
// 0 = sale confirmed but the official page states no percentage.
// A brand NOT in this map has no confirmed sale: no percentage is
// ever shown for it, whatever an old database row may contain.
function verifiedLocalSalePercents(): array
{
    return [
        // 21 December 2026 ko official websites par dobara check ki hui
        // percentages. 0 ka matlab: sale confirm hai lekin official
        // website par percentage likhi nahi, is liye sirf "Sale Live".
        'sapphire' => 70, 'khaadi' => 70, 'gul-ahmed' => 60,
        'limelight' => 50, 'outfitters' => 50, 'generation' => 50,
        'alkaram-studio' => 50, 'nishat-linen' => 50, 'sana-safinaz' => 0,
        'bonanza-satrangi' => 0, 'junaid-jamshed' => 70, 'edenrobe' => 60,
        'bata' => 50, 'servis' => 30, 'stylo' => 51, 'ndure' => 50,
        'borjan' => 60, 'insignia' => 50, 'ecs' => 50,
        'masarrat-misbah' => 0, 'conatural' => 50, 'saeed-ghani' => 24,
        'rivaj-uk' => 50, 'luscious-cosmetics' => 50,
        'mcdonalds-pakistan' => 0, 'pizza-hut-pakistan' => 0,
        'muntaha-jewellery' => 0, 'samsung-pakistan' => 45,
        'audionic' => 80, 'interwood' => 50, 'habitt' => 70,
        'chenone' => 50,
    ];
}

// Verified percentage for one local brand slug, or null when the brand
// has no confirmed sale on its official website.
function verifiedLocalSalePercent(?string $slug): ?int
{
    if ($slug === null || $slug === '') {
        return null;
    }
    // Auto sale sync ne official website se taaza percentage check ki
    // ho to wohi sab se pehle; warna neeche wali verified percentage.
    require_once __DIR__ . '/sale-sync.php';
    $live = saleSyncCachedPercent($slug);
    if ($live !== null) {
        return $live;
    }
    $map = verifiedLocalSalePercents();
    return $map[$slug] ?? null;
}

// Highest ACTIVE deal discount per brand, keyed by brand-id string.
// Display rule: only VERIFIED percentages are returned (from the map
// above), never a raw database figure - an old or unverified deal row
// can never put an invented percentage on a brand card.
function activeDealMaxDiscount($db): array
{
    $now = new MongoDB\BSON\UTCDateTime();
    $slugById = [];
    foreach ($db->brands->find([], ['typeMap' => ['root' => 'array', 'document' => 'array'],
                                 'projection' => ['slug' => 1]]) as $brand) {
        $slugById[(string) $brand['_id']] = (string) ($brand['slug'] ?? '');
    }
    $map = [];
    $cursor = $db->discounts->find(
        ['status' => 'active', 'start_date' => ['$lte' => $now], 'end_date' => ['$gte' => $now]],
        ['typeMap' => ['root' => 'array', 'document' => 'array'],
         'projection' => ['brand_id' => 1, 'discount_percentage' => 1]]
    );
    foreach ($cursor as $deal) {
        $id = (string) $deal['brand_id'];
        $verified = verifiedLocalSalePercent($slugById[$id] ?? null);
        if ($verified !== null && $verified > 0) {
            $map[$id] = $verified;
        }
    }
    return $map;
}

// ---------- Brand monogram ----------
// Brand logos are NOT hotlinked. Each brand gets a monogram tile:
// its initial letter on a soft colour from the palette.
function monogramColor(string $seed): string
{
    $palette = ['#7B2230', '#A8556B', '#8C6D5A', '#6B7B5E', '#4A5D6B', '#9C7A3C', '#715C8C'];
    return $palette[abs(crc32($seed)) % count($palette)];
}

function brandInitial(array $brand): string
{
    if (!empty($brand['logo']['initial'])) {
        return $brand['logo']['initial'];
    }
    return strtoupper(substr($brand['brand_name'] ?? 'B', 0, 1));
}

function brandColor(array $brand): string
{
    if (!empty($brand['logo']['color'])) {
        return $brand['logo']['color'];
    }
    return monogramColor($brand['brand_name'] ?? 'BrandList');
}

// Real brand logo image (the brand's official favicon, via Google's favicon
// service). Returns an <img> tag, or '' when the brand has no logo URL —
// then the monogram letter underneath shows instead. The img covers the
// tile; onerror removes it, so a failed load falls back to the monogram.
function brandLogoImg(array $brand): string
{
    if (empty($brand['logo_url'])) {
        return '';
    }
    return '<img class="brand-logo" src="' . esc($brand['logo_url']) . '" alt="' . esc($brand['brand_name'] ?? 'Brand') . ' logo" loading="lazy" onerror="this.remove()">';
}

// ---------- Category icons ----------
// Small inline SVG line icons, keyed by the icon name stored in the category.
function categoryIcon(string $key): string
{
    $icons = [
        'shirt'   => '<path d="M8 4 4 6l1.5 3L8 8v12h8V8l2.5 1L20 6l-4-2a3 3 0 0 1-8 0Z"/>',
        'shoe'    => '<path d="M3 16v-2l3-1 4-5h3l2 3 4 2 2 1v2H3Z"/><path d="M3 19h18"/>',
        'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z"/><path d="M18 15l.8 2.2L21 18l-2.2.8L18 21l-.8-2.2L15 18l2.2-.8L18 15Z"/>',
        'gem'     => '<path d="M7 4h10l3 5-8 11L4 9l3-5Z"/><path d="M4 9h16M12 20 8.5 9 12 4l3.5 5L12 20"/>',
        'food'    => '<path d="M7 3v7a2 2 0 0 0 4 0V3M9 3v18"/><path d="M17 3c-2 0-3 2.5-3 5v3h3v10"/>',
        'home'    => '<path d="M4 11 12 4l8 7v9h-6v-6h-4v6H4v-9Z"/>',
        'chip'    => '<rect x="7" y="7" width="10" height="10" rx="2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
        'gadget'  => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
        'cart'    => '<circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M3 3h2l2.5 12h10L20 7H6"/>',
    ];
    $path = $icons[$key] ?? $icons['gem'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

// ---------- Category descriptions ----------
// Elegant display copy for categories, keyed by slug. This overrides the
// seeded database text so the site always reads beautifully, whatever is
// stored. Unknown slugs fall back to the stored text with country-specific
// wording gently removed.
function categoryDescription(array $cat): string
{
    $copy = [
        'clothing-fashion' => 'Timeless labels and seasonal collections — ready-to-wear, couture and everyday elegance.',
        'shoes-footwear' => 'From everyday comfort to statement heels and sneakers — footwear for every step.',
        'beauty-skincare' => 'Makeup, skincare and fragrance from the houses beauty lovers swear by.',
        'accessories' => 'Jewellery, bags, watches and finishing touches that complete the look.',
        'food-restaurants' => 'Beloved restaurants and cafés — from fine dining to your favourite comfort food.',
        'home-lifestyle' => 'Furniture, bedding and décor to make every space feel beautifully yours.',
        'electronics' => 'Appliances and home technology from names trusted in homes everywhere.',
        'tech-gadgets' => 'Phones, audio and wearables from the world\'s most innovative tech houses.',
        'grocery-supermarkets' => 'Everyday essentials and gourmet finds from leading supermarkets.',
        'international-brands' => 'Iconic names from across the globe, gathered in one elegant list.',
    ];
    $slug = (string) ($cat['slug'] ?? '');
    if (isset($copy[$slug])) {
        return $copy[$slug];
    }
    $text = (string) ($cat['description'] ?? '');
    $text = str_ireplace(['Pakistani and international ', 'Pakistani ', 'Pakistan\'s ', ' in Pakistan', 'Pakistan'], ['', '', '', '', ''], $text);
    return trim(preg_replace('/\s+/', ' ', $text));
}


// Elegant display text: stored brand/deal descriptions may carry old
// country-specific wording; the site now presents every brand as part of
// one global collection, so that wording is gently removed on display.
// The database itself is never changed.
function cleanDisplayText(?string $text): string
{
    $text = (string) ($text ?? '');
    $text = str_ireplace(
        ["Pakistan's ", 'Pakistani and international ', 'Pakistani ', 'in Pakistan', 'all over Pakistan', 'across Pakistan', 'Pakistan'],
        ['the ', '', '', '', 'everywhere', 'everywhere', ''],
        $text
    );
    $text = str_ireplace(['Online Exclusive Sale', 'Exclusive '], ['Online Sale', ''], $text);
    $text = preg_replace('/\s+/', ' ', $text);
    $text = preg_replace('/\s+([,.])/', '$1', $text);
    return trim($text);
}

// Brand name as shown on screen (stored name is unchanged in the database).
function brandDisplayName(array $brand): string
{
    $name = trim((string) ($brand['brand_name'] ?? 'Brand'));
    $name = preg_replace('/\s+Pakistan$/i', '', $name);
    return $name !== '' ? $name : 'Brand';
}

// Location as shown on screen; hidden when it is only a country name.
function brandLocationDisplay(array $brand): string
{
    $loc = trim((string) ($brand['location'] ?? ''));
    return strcasecmp($loc, 'Pakistan') === 0 ? '' : $loc;
}

// ---------- Pagination ----------
// Returns ['page'=>int, 'perPage'=>int, 'skip'=>int, 'totalPages'=>int]
function paginate(int $total, int $perPage, int $page): array
{
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    return ['page' => $page, 'perPage' => $perPage, 'skip' => ($page - 1) * $perPage, 'totalPages' => $totalPages];
}

// Simple page links for a paginated list. $baseUrl already contains ? and filters.
function paginationLinks(array $pg, string $baseUrl): string
{
    if ($pg['totalPages'] <= 1) {
        return '';
    }
    $html = '<nav class="pagination" aria-label="Pages">';
    for ($i = 1; $i <= $pg['totalPages']; $i++) {
        $class = $i === $pg['page'] ? ' class="active"' : '';
        $sep = str_contains($baseUrl, '?') ? '&' : '?';
        $html .= '<a href="' . esc($baseUrl . $sep . 'page=' . $i) . '"' . $class . '>' . $i . '</a>';
    }
    return $html . '</nav>';
}

// Safely turn a string into a MongoDB ObjectId, or null when invalid.
function toObjectId(?string $id): ?MongoDB\BSON\ObjectId
{
    if (!$id || !preg_match('/^[a-f0-9]{24}$/i', $id)) {
        return null;
    }
    try {
        return new MongoDB\BSON\ObjectId($id);
    } catch (Throwable $e) {
        return null;
    }
}
