<?php
// BrandList - global brand lookup (includes/brand-api.php)
//
// Sir ki requirement: user jo bhi brand search kare — kahin ka bhi ho ya
// duniya ke kisi bhi mulk ka — wo show hona chahiye.
//
// Tareeqa (koi paid server nahi, koi API key lazmi nahi):
//   1. Pehle apna MongoDB check hota hai (search.php mein).
//   2. Brand wahan na mile to ye file FREE keyless sources se dhoondti hai:
//        - Wikidata API  (brand/company, official website, country)
//        - Wikipedia     (description, aur Zara jaisi brands ke liye backup)
//        - Google favicon service (brand ka logo, website ke domain se)
//   3. Mila hua brand MongoDB mein save ho jata hai (source = 'api'), taake
//      agli dafa wo database se foran show ho, API call ki zaroorat na pare.
//
// Optional: agar .env mein BRANDFETCH_CLIENT_ID set ho to Brandfetch ki
// free Brand Search API bhi use hoti hai (behtar name -> domain matching).
// Us ke baghair bhi sab kuch chalta hai.
//
// Note: live discount % koi API nahi deti. API se brand, logo aur official
// website aati hai; sale check karne ke liye "Visit Website" / official
// sale page ka link use hota hai. Deals admin khud verify karke add karta hai.

// ---------- Chhota HTTP helper (curl ho to curl, warna file_get_contents) ----------
function brandApiHttpGetJson(string $url, int $timeoutSeconds = 6): ?array
{
    $userAgent = 'BrandList/1.0 (+https://brandlist.pk)';
    $body = null;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeoutSeconds,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_USERAGENT      => $userAgent,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($body === false || $status < 200 || $status >= 300) {
            return null;
        }
    } else {
        $context = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => $timeoutSeconds,
                'ignore_errors' => true,
                'header'        => "User-Agent: $userAgent\r\nAccept: application/json\r\n",
            ],
        ]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            return null;
        }
    }

    $data = json_decode((string) $body, true);
    return is_array($data) ? $data : null;
}

// Search query saaf karo: sirf munasib lambai aur characters.
function brandApiCleanQuery(string $q): string
{
    $q = trim(preg_replace('/\s+/', ' ', $q));
    if (mb_strlen($q) < 2 || mb_strlen($q) > 60) {
        return '';
    }
    // URL / code jaisi cheezon par API call mat karo.
    if (preg_match('#https?://|www\.|[<>{}\[\]\\\\]#i', $q)) {
        return '';
    }
    return $q;
}

// ---------- Optional: Brandfetch free Brand Search (sirf key ho to) ----------
function brandApiBrandfetchLookup(string $q): ?array
{
    $clientId = trim((string) ($_ENV['BRANDFETCH_CLIENT_ID'] ?? (getenv('BRANDFETCH_CLIENT_ID') ?: '')));
    if ($clientId === '') {
        return null;
    }
    $url = 'https://api.brandfetch.io/v2/search/' . rawurlencode($q)
        . '?c=' . rawurlencode($clientId);
    $data = brandApiHttpGetJson($url);
    if (!$data) {
        return null;
    }
    // Response aam tor par list hoti hai: [{name, domain, icon, claimed}, ...]
    $rows = isset($data[0]) && is_array($data[0]) ? $data : ($data['results'] ?? []);
    foreach ($rows as $row) {
        $name = trim((string) ($row['name'] ?? ''));
        $domain = trim((string) ($row['domain'] ?? ''));
        if ($name === '' || $domain === '' || !preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $domain)) {
            continue;
        }
        // Sirf qareebi match qabool karo, har result brand nahi hota.
        if (stripos($name, $q) === false && stripos($q, $name) === false) {
            continue;
        }
        return [
            'brand_name'  => $name,
            'description' => $name . ' is an international brand. Visit the official website to explore its products and latest offers.',
            'website'     => 'https://' . strtolower($domain),
            'logo_url'    => !empty($row['icon']) ? (string) $row['icon']
                : 'https://www.google.com/s2/favicons?domain=' . rawurlencode($domain) . '&sz=128',
            'location'    => 'International',
            'category_hint' => '',
            'source'      => 'api',
        ];
    }
    return null;
}

// ---------- Wikidata helpers ----------

// Entity ke claims se ek property ki values nikalo.
function brandApiClaimValues(array $entity, string $property): array
{
    $values = [];
    foreach ($entity['claims'][$property] ?? [] as $claim) {
        $value = $claim['mainsnak']['datavalue']['value'] ?? null;
        if (is_array($value) && isset($value['id'])) {
            $values[] = $value['id'];
        } elseif (is_string($value)) {
            $values[] = $value;
        }
    }
    return $values;
}

// Bohat si official websites mein se sab se saaf (root domain wali) chuno.
function brandApiBestWebsite(array $urls, string $brandName = ''): string
{
    $best = '';
    $bestScore = PHP_INT_MAX;
    foreach ($urls as $url) {
        if (!is_string($url) || !preg_match('#^https?://#i', $url)) {
            continue;
        }
        $host = parse_url($url, PHP_URL_HOST) ?? '';
        $path = trim((string) (parse_url($url, PHP_URL_PATH) ?? ''), '/');
        if ($host === '') {
            continue;
        }
        // Chhota path = root website. Locale wale pages (apple.com/de) peeche.
        $score = strlen($path) * 10 + strlen($host);
        if (str_starts_with($host, 'www.')) {
            $score -= 5;
        }
        // Brand ke naam wala domain sab se behtar hai (apple.com, mac.com nahi).
        $brandToken = preg_replace('/[^a-z0-9]/', '', strtolower($brandName));
        $hostToken = preg_replace('/[^a-z0-9]/', '', strtolower($host));
        if ($brandToken !== '' && str_contains($hostToken, $brandToken)) {
            $score -= 100;
        }
        if ($score < $bestScore) {
            $bestScore = $score;
            $best = 'https://' . strtolower($host);
        }
    }
    return $best;
}

// Kya ye Wikidata result waqai ek brand/company lagta hai?
// (Insaan, jagah, gaana, film waghera reject ho jate hain.)
function brandApiScoreEntity(array $entity, string $q, int $position): int
{
    $label = $entity['labels']['en']['value'] ?? '';
    $description = strtolower($entity['descriptions']['en']['value'] ?? '');
    $instanceOf = brandApiClaimValues($entity, 'P31');
    $websites = brandApiClaimValues($entity, 'P856');

    // Sakht reject: insaan / naam / jagah / media waghera.
    $rejectTypes = ['Q5', 'Q202444', 'Q101352', 'Q515', 'Q532', 'Q486972', 'Q11424', 'Q7366', 'Q7889', 'Q482994'];
    if (array_intersect($instanceOf, $rejectTypes)) {
        return -100;
    }
    $rejectWords = ['given name', 'family name', 'actress', 'actor', 'singer', 'municipality',
        'village', 'city in', 'town in', 'metro station', 'railway station', 'video game',
        'film', 'song', 'album', 'footballer', 'politician', 'river', 'mountain'];
    foreach ($rejectWords as $word) {
        if (str_contains($description, $word)) {
            return -100;
        }
    }
    if (!$websites) {
        return -50; // Official website ke baghair brand save nahi kar sakte.
    }

    $score = 0;
    $labelLower = strtolower($label);
    $qLower = strtolower($q);
    if ($labelLower === $qLower) {
        $score += 60; // Exact naam sab se ahem hai (Zara, Zara Home nahi).
    } elseif (str_starts_with($labelLower, $qLower)) {
        $score += 20;
    } elseif (str_contains($labelLower, $qLower)) {
        $score += 10;
    }
    // Company / brand / enterprise type.
    $companyTypes = ['Q4830453', 'Q6881511', 'Q891723', 'Q431289', 'Q167037', 'Q783794',
        'Q1058914', 'Q1616075', 'Q507619', 'Q190117', 'Q43229', 'Q6881511'];
    if (array_intersect($instanceOf, $companyTypes)) {
        $score += 40;
    }
    $companyWords = ['company', 'brand', 'retailer', 'manufacturer', 'chain', 'fashion house',
        'corporation', 'enterprise', 'conglomerate', 'label', 'store', 'restaurant'];
    foreach ($companyWords as $word) {
        if (str_contains($description, $word)) {
            $score += 20;
            break;
        }
    }
    $score += 20; // Official website mojood hai.
    $score += max(0, 10 - $position * 2); // Upar wala result zyada bharosay wala.
    return $score;
}

// Description se maujooda categories mein se qareebi category ka andaza.
function brandApiCategoryHint(string $description): string
{
    $d = strtolower($description);
    $map = [
        'shoes-footwear'       => ['shoe', 'footwear', 'sneaker', 'sportswear', 'athletic'],
        'clothing-fashion'     => ['fashion', 'clothing', 'apparel', 'retailer', 'luxury goods'],
        'beauty-skincare'      => ['cosmetic', 'beauty', 'skincare', 'makeup', 'perfume'],
        'accessories'          => ['jewellery', 'jewelry', 'watch', 'handbag', 'eyewear'],
        'food-restaurants'     => ['restaurant', 'fast food', 'coffee', 'food chain', 'pizza', 'burger'],
        'home-lifestyle'       => ['furniture', 'home decor', 'household'],
        'electronics'          => ['electronics', 'appliance', 'television'],
        'tech-gadgets'         => ['technology', 'software', 'smartphone', 'computer', 'internet'],
        'grocery-supermarkets' => ['supermarket', 'grocery', 'hypermarket'],
    ];
    foreach ($map as $slug => $words) {
        foreach ($words as $word) {
            if (str_contains($d, $word)) {
                return $slug;
            }
        }
    }
    return '';
}

// Wikidata entity ko BrandList brand array mein badlo.
function brandApiEntityToBrand(array $entity, string $q): ?array
{
    $label = trim((string) ($entity['labels']['en']['value'] ?? ''));
    $website = brandApiBestWebsite(brandApiClaimValues($entity, 'P856'), $label);
    if ($label === '' || $website === '') {
        return null;
    }

    // "Apple Inc." / "Adidas AG" jaisay naam saaf karo jab user ne short naam likha ho.
    $cleanName = preg_replace('/[,\s]+(Inc\.?|AG|Ltd\.?|LLC|GmbH|S\.A\.)$/i', '', $label);
    if (strtolower($cleanName) === strtolower($q)) {
        $label = $cleanName;
    }
    if (mb_strlen($label) > 100) {
        $label = mb_substr($label, 0, 100);
    }

    // Description: pehle Wikipedia summary, warna Wikidata ki short description.
    $description = '';
    $wikiTitle = $entity['sitelinks']['enwiki']['title'] ?? '';
    if ($wikiTitle !== '') {
        $summary = brandApiHttpGetJson(
            'https://en.wikipedia.org/api/rest_v1/page/summary/' . rawurlencode(str_replace(' ', '_', $wikiTitle))
        );
        $description = trim((string) ($summary['extract'] ?? ''));
    }
    if ($description === '') {
        $short = trim((string) ($entity['descriptions']['en']['value'] ?? ''));
        $description = $short !== ''
            ? $label . ' — ' . ucfirst($short) . '. Visit the official website to explore products and latest offers.'
            : $label . ' is an international brand. Visit the official website to explore products and latest offers.';
    }
    if (mb_strlen($description) > 490) {
        $description = rtrim(mb_substr($description, 0, 487)) . '...';
    }

    // Country (location) — P17 se, label alag se fetch karo.
    $location = 'International';
    $countryIds = brandApiClaimValues($entity, 'P17');
    if ($countryIds) {
        $country = brandApiHttpGetJson(
            'https://www.wikidata.org/w/api.php?action=wbgetentities&format=json&props=labels&languages=en&ids='
            . rawurlencode($countryIds[0])
        );
        $countryLabel = $country['entities'][$countryIds[0]]['labels']['en']['value'] ?? '';
        if ($countryLabel !== '' && mb_strlen($countryLabel) <= 80) {
            $location = $countryLabel;
        }
    }

    $host = parse_url($website, PHP_URL_HOST) ?? '';
    return [
        'brand_name'    => $label,
        'description'   => $description,
        'website'       => $website,
        'logo_url'      => 'https://www.google.com/s2/favicons?domain=' . rawurlencode($host) . '&sz=128',
        'location'      => $location,
        'category_hint' => brandApiCategoryHint($description . ' ' . ($entity['descriptions']['en']['value'] ?? '')),
        'source'        => 'api',
    ];
}

// Entities ka batch fetch karo aur sab se acha brand chuno.
function brandApiPickBestEntity(array $ids, string $q): ?array
{
    if (!$ids) {
        return null;
    }
    $data = brandApiHttpGetJson(
        'https://www.wikidata.org/w/api.php?action=wbgetentities&format=json'
        . '&props=claims|labels|descriptions|sitelinks&languages=en&ids='
        . rawurlencode(implode('|', array_slice($ids, 0, 10)))
    );
    if (!$data || empty($data['entities'])) {
        return null;
    }
    $best = null;
    $bestScore = 69; // Is se kam score wala result qabool nahi.
    foreach (array_values($ids) as $position => $id) {
        $entity = $data['entities'][$id] ?? null;
        if (!$entity || isset($entity['missing'])) {
            continue;
        }
        $score = brandApiScoreEntity($entity, $q, $position);
        if ($score > $bestScore) {
            $bestScore = $score;
            $best = $entity;
        }
    }
    return $best ? brandApiEntityToBrand($best, $q) : null;
}

// ---------- Asal lookup: duniya bhar se brand dhoondo ----------
function fetchGlobalBrand(string $query): ?array
{
    $q = brandApiCleanQuery($query);
    if ($q === '') {
        return null;
    }

    // 1) Optional Brandfetch (sirf free key .env mein ho to).
    $brand = brandApiBrandfetchLookup($q);
    if ($brand) {
        return $brand;
    }

    // 2) Wikidata search (keyless, free).
    $search = brandApiHttpGetJson(
        'https://www.wikidata.org/w/api.php?action=wbsearchentities&format=json&language=en&type=item&limit=10&search='
        . rawurlencode($q)
    );
    $ids = [];
    foreach ($search['search'] ?? [] as $row) {
        if (!empty($row['id'])) {
            $ids[] = $row['id'];
        }
    }
    $brand = brandApiPickBestEntity($ids, $q);
    if ($brand) {
        return $brand;
    }

    // 3) Backup: Wikipedia search "<brand> brand" — Zara jaisi brands
    //    Wikidata search ke top results mein nahi aati, yahan mil jati hain.
    $wiki = brandApiHttpGetJson(
        'https://en.wikipedia.org/w/api.php?action=query&list=search&format=json&srlimit=5&srsearch='
        . rawurlencode($q . ' brand')
    );
    $titles = [];
    foreach ($wiki['query']['search'] ?? [] as $row) {
        if (!empty($row['title'])) {
            $titles[] = $row['title'];
        }
    }
    if ($titles) {
        $props = brandApiHttpGetJson(
            'https://en.wikipedia.org/w/api.php?action=query&prop=pageprops&format=json&titles='
            . rawurlencode(implode('|', $titles))
        );
        // Wikipedia search ki tartib barqarar rakho (Zara, Zara Home se pehle).
        $qidByTitle = [];
        foreach ($props['query']['pages'] ?? [] as $page) {
            $qid = $page['pageprops']['wikibase_item'] ?? '';
            if ($qid !== '' && !empty($page['title'])) {
                $qidByTitle[$page['title']] = $qid;
            }
        }
        $wikiIds = [];
        foreach ($titles as $title) {
            if (isset($qidByTitle[$title])) {
                $wikiIds[] = $qidByTitle[$title];
            }
        }
        $brand = brandApiPickBestEntity($wikiIds, $q);
        if ($brand) {
            return $brand;
        }
    }

    return null; // Brand kahin nahi mila — search page "No Results" dikhayega.
}

// ---------- Mila hua brand MongoDB mein save karo ----------
function saveGlobalBrand($db, array $typeMap, string $query): ?array
{
    $found = fetchGlobalBrand($query);
    if (!$found) {
        return null;
    }

    // Category: hint mile to wo, warna "International Brands" (khud ban jayegi).
    $category = null;
    if (!empty($found['category_hint'])) {
        $category = $db->categories->findOne(['slug' => $found['category_hint']], ['typeMap' => $typeMap]);
    }
    if (!$category) {
        $category = $db->categories->findOne(['slug' => 'international-brands'], ['typeMap' => $typeMap]);
        if (!$category) {
            $insert = $db->categories->insertOne([
                'category_name' => 'International Brands',
                'slug'          => 'international-brands',
                'description'   => 'International brands from around the world, added automatically through brand search.',
                'icon'          => 'gem',
                'created_at'    => new MongoDB\BSON\UTCDateTime(),
            ]);
            $category = $db->categories->findOne(['_id' => $insert->getInsertedId()], ['typeMap' => $typeMap]);
        }
    }

    $slug = slugify($found['brand_name']);
    if ($slug === '') {
        return null;
    }
    // Slug pehle se hai to wahi brand wapas karo (duplicate nahi banega).
    $existing = $db->brands->findOne(['slug' => $slug], ['typeMap' => $typeMap]);
    if ($existing) {
        // Naam milta julta lekin website mukhtalif ho to alag slug do.
        $existingHost = parse_url($existing['website'] ?? '', PHP_URL_HOST) ?? '';
        $newHost = parse_url($found['website'], PHP_URL_HOST) ?? '';
        if ($existingHost === $newHost || ($existing['source'] ?? '') === 'api') {
            return $existing;
        }
        $slug .= '-international';
        $existing = $db->brands->findOne(['slug' => $slug], ['typeMap' => $typeMap]);
        if ($existing) {
            return $existing;
        }
    }

    $now = new MongoDB\BSON\UTCDateTime();
    $doc = [
        'brand_name'  => $found['brand_name'],
        'slug'        => $slug,
        'description' => $found['description'],
        'category_id' => $category['_id'],
        'logo'        => [
            'initial' => strtoupper(mb_substr($found['brand_name'], 0, 1)),
            'color'   => monogramColor($found['brand_name']),
        ],
        'logo_url'    => $found['logo_url'],
        'website'     => $found['website'],
        'location'    => $found['location'],
        'is_featured' => false,
        'source'      => 'api',
        'created_at'  => $now,
        'updated_at'  => $now,
    ];
    try {
        $result = $db->brands->insertOne($doc);
        $doc['_id'] = $result->getInsertedId();
        return $doc;
    } catch (Throwable $e) {
        // Unique slug index ki wajah se duplicate ruk jaye to mojooda brand do.
        return $db->brands->findOne(['slug' => $slug], ['typeMap' => $typeMap]);
    }
}

// ---------- Live suggestions ke liye naam (api/brand-suggest.php) ----------
function brandApiSuggestions(string $query, int $limit = 6): array
{
    $q = brandApiCleanQuery($query);
    if ($q === '') {
        return [];
    }
    $search = brandApiHttpGetJson(
        'https://www.wikidata.org/w/api.php?action=wbsearchentities&format=json&language=en&type=item&limit=10&search='
        . rawurlencode($q),
        4
    );
    $names = [];
    $companyWords = ['company', 'brand', 'retailer', 'manufacturer', 'chain', 'fashion',
        'corporation', 'enterprise', 'conglomerate', 'label', 'restaurant', 'store'];
    foreach ($search['search'] ?? [] as $row) {
        $label = trim((string) ($row['label'] ?? ''));
        $description = strtolower((string) ($row['description'] ?? ''));
        if ($label === '') {
            continue;
        }
        foreach ($companyWords as $word) {
            if (str_contains($description, $word)) {
                $names[$label] = true;
                break;
            }
        }
        if (count($names) >= $limit) {
            break;
        }
    }
    return array_keys($names);
}
