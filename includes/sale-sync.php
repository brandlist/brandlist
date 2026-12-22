<?php
// BrandList - AUTO SALE SYNC
// Website khud brands ki official sale pages check karti hai aur jo
// percentage wahan show ho rahi ho, wohi BrandList par laga deti hai.
// Har brand 6 ghante mein ek dafa check hota hai; ek page load par
// sirf 1 brand check hota hai taake website kabhi slow na ho.
// Agar kisi brand ki website na khule ya percentage na mile to purani
// verified percentage hi rehti hai - andazay se kuch nahi likha jata.

function saleSyncTargets(): array
{
    // key => [official sale page URL, local slug ya null]
    return [
        // International brands (card label cache se update hota hai)
        'nike'     => ['https://www.nike.com/sa/en/sale', null],
        'zara'     => ['https://www.zara.com/us/en/sale-l1195.html', null],
        'hm'       => ['https://www2.hm.com/en_us/sale.html', null],
        'adidas'   => ['https://www.adidas.com/us/sale', null],
        'levis'    => ['https://www.levi.com/US/en_US/sale/c/levi_sale', null],
        'mango'    => ['https://shop.mango.com/us/en/c/women/sale', null],
        'puma'     => ['https://us.puma.com/us/en/sale', null],
        'sephora'  => ['https://www.sephora.com/sale', null],
        'ikea'     => ['https://www.ikea.com/us/en/offers/', null],
        'samsung'  => ['https://www.samsung.com/pk/offer/holiday/', 'samsung-pakistan'],
        'apple'    => ['https://www.apple.com/shop/refurbished', null],
        // Local brands (database ki deal bhi update hoti hai)
        'sapphire'          => ['https://pk.sapphireonline.pk/collections/shop-by-category-sale', 'sapphire'],
        'khaadi'            => ['https://pk.khaadi.com/sale/', 'khaadi'],
        'gulahmed'          => ['https://www.gulahmedshop.com/collections/sale', 'gul-ahmed'],
        'limelight'         => ['https://www.limelight.pk/collections/women-sale', 'limelight'],
        'outfitters'        => ['https://outfitters.com.pk/collections/women-season-end-sale-upto-50-off', 'outfitters'],
        'generation'        => ['https://generation.com.pk/collections/50-off', 'generation'],
        'alkaramstudio'     => ['https://www.alkaramstudio.com/collections/sale', 'alkaram-studio'],
        'alkaram'           => ['https://www.alkaramstudio.com/collections/sale', 'alkaram-studio'],
        'nishatlinen'       => ['https://nishatlinen.com/collections/sale26', 'nishat-linen'],
        'sanasafinaz'       => ['https://www.sanasafinaz.com/collections/sale', 'sana-safinaz'],
        'bonanzasatrangi'   => ['https://bonanzasatrangi.com/collections/winter-2026', 'bonanza-satrangi'],
        'junaidjamshed'     => ['https://www.junaidjamshed.com/collections/sale', 'junaid-jamshed'],
        'edenrobe'          => ['https://edenrobe.com/collections/women-sale', 'edenrobe'],
        'bata'              => ['https://www.bata.com.pk/collections/super-sale', 'bata'],
        'servis'            => ['https://servis.pk/collections/sale', 'servis'],
        'stylo'             => ['https://stylo.pk/collections/sale', 'stylo'],
        'ndure'             => ['https://www.ndure.com/collections/sale', 'ndure'],
        'borjan'            => ['https://www.borjan.com.pk/collections/sale', 'borjan'],
        'insignia'          => ['https://insignia.com.pk/collections/sale', 'insignia'],
        'ecs'               => ['https://shopecs.com/collections/sale', 'ecs'],
        'masarratmisbah'    => ['https://masarratmakeup.com/collections/end-of-year-sale', 'masarrat-misbah'],
        'conatural'         => ['https://conaturalintl.com/collections/sale', 'conatural'],
        'saeedghani'        => ['https://saeedghani.pk/collections/flat-24-off', 'saeed-ghani'],
        'rivajuk'           => ['https://rivaj-uk.com/collections/season-end-sale-2026', 'rivaj-uk'],
        'lusciouscosmetics' => ['https://iloveluscious.com/collections/clearance', 'luscious-cosmetics'],
        'muntahajewellery'  => ['https://muntahajewellery.com/collections/azadi-sale', 'muntaha-jewellery'],
        'audionic'          => ['https://audionic.co/collections/anniversary-sale', 'audionic'],
        'interwood'         => ['https://interwood.pk/collections/sale', 'interwood'],
        'habitt'            => ['https://habitt.com/collections/sale-26-27', 'habitt'],
        'chenone'           => ['https://chenone.com/en-pakistan/collections/sale', 'chenone'],
    ];
}

function saleSyncCacheFile(): string
{
    return __DIR__ . '/../data/sale-cache.json';
}

function saleSyncCache(): array
{
    if (!isset($GLOBALS['__saleSyncCache'])) {
        $GLOBALS['__saleSyncCache'] = [];
        $file = saleSyncCacheFile();
        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $GLOBALS['__saleSyncCache'] = $decoded;
            }
        }
    }
    return $GLOBALS['__saleSyncCache'];
}

// Official page ke text se sab se bari sale percentage nikaalo.
// Sirf wazeh sale wording qabool hai: "up to 50% off", "flat 40%",
// "50% OFF" badges. Aam percentages (masalan cotton 100%) nahi li jatin.
function saleSyncExtractPercent(string $html): ?int
{
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
    // Sirf wazeh headline wording qabool hai: "up to 50% off" ya
    // "flat 40% off". Kisi ek product ke badge ki percentage headline
    // se zyada ho sakti hai, is liye wo kabhi nahi li jati - jo
    // percentage official website ke headline mein hai, wohi lagti hai.
    foreach (['/up\s*to\s*(\d{1,2})\s*%\s*off/i', '/flat\s*(\d{1,2})\s*%\s*off/i'] as $pattern) {
        if (preg_match_all($pattern, $text, $m)) {
            $best = null;
            foreach ($m[1] as $value) {
                $pct = (int) $value;
                if ($pct >= 5 && $pct <= 90 && ($best === null || $pct > $best)) {
                    $best = $pct;
                }
            }
            if ($best !== null) {
                return $best;
            }
        }
    }
    return null;
}

function saleSyncFetch(string $url): ?string
{
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 3,
            'follow_location' => 1,
            'max_redirects' => 3,
            'ignore_errors' => true,
            'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0 Safari/537.36\r\nAccept-Language: en-US,en;q=0.9\r\n",
        ],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $html = @file_get_contents($url, false, $context);
    if ($html === false || strlen($html) < 500) {
        return null;
    }
    return substr($html, 0, 1500000);
}

// Page load par bulaya jata hai. Jo brands 6 ghante se check nahi hue,
// un mein se sirf 1 ko abhi check karke percentage update
// kar deta hai. $db mile to local brands ki deal bhi database mein
// update ho jati hai.
function saleSyncTick($db = null): void
{
    try {
        $cache = saleSyncCache();
        $now = time();
        $due = [];
        foreach (saleSyncTargets() as $key => [$url, $slug]) {
            $checkedAt = (int) ($cache[$key]['checked_at'] ?? 0);
            if ($now - $checkedAt >= 6 * 3600) {
                $due[$key] = [$url, $slug, $checkedAt];
            }
        }
        if (!$due) {
            return;
        }
        // Sab se purane pehle, taake har brand bari bari update ho.
        uasort($due, fn ($a, $b) => $a[2] <=> $b[2]);
        $due = array_slice($due, 0, 1, true);

        $changed = false;
        foreach ($due as $key => [$url, $slug]) {
            $html = saleSyncFetch($url);
            $pct = $html !== null ? saleSyncExtractPercent($html) : null;
            $cache[$key] = [
                'percent' => $pct ?? ($cache[$key]['percent'] ?? null),
                'checked_at' => $now,
                'source_url' => $url,
            ];
            $changed = true;

            if ($pct !== null && $slug !== null && $db !== null) {
                $brand = $db->brands->findOne(['slug' => $slug]);
                if ($brand) {
                    $db->discounts->updateMany(
                        ['brand_id' => $brand['_id'], 'status' => 'active'],
                        ['$set' => [
                            'discount_percentage' => $pct,
                            'end_date' => new MongoDB\BSON\UTCDateTime(strtotime('+30 days') * 1000),
                            'updated_at' => new MongoDB\BSON\UTCDateTime(),
                        ]]
                    );
                }
            }
        }

        if ($changed) {
            $dir = dirname(saleSyncCacheFile());
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            @file_put_contents(saleSyncCacheFile(), json_encode($cache, JSON_PRETTY_PRINT), LOCK_EX);
            // Isi page par nayi percentage foran nazar aaye.
            $GLOBALS['__saleSyncCache'] = $cache;
        }
    } catch (Throwable $e) {
        // Sale sync kabhi website ko rokay nahi.
    }
}

// Cache mein taaza percentage ho to wahi istemal karo.
function saleSyncCachedPercent(string $name): ?int
{
    $key = preg_replace('/[^a-z0-9]/', '', strtolower($name));
    // Database slug aur sync key ka farq (masalan samsung-pakistan).
    $aliases = ['samsungpakistan' => 'samsung'];
    $key = $aliases[$key] ?? $key;
    $cache = saleSyncCache();
    if (isset($cache[$key]['percent']) && $cache[$key]['percent'] !== null) {
        return (int) $cache[$key]['percent'];
    }
    return null;
}
