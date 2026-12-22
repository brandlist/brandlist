<?php
// BrandList - live brand suggestions (api/brand-suggest.php?q=Nik)
// Search box mein likhte hue brand names suggest karta hai:
// pehle apne MongoDB se, phir free Wikidata API se (duniya bhar ke brands).
// Sirf naam wapas bhejta hai; brand asal mein search.php par API se add hota hai.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/brand-api.php';

header('Content-Type: application/json; charset=utf-8');

$q = brandApiCleanQuery(trim($_GET['q'] ?? ''));
if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode(['suggestions' => []]);
    exit;
}

$names = [];
try {
    $local = $db->brands->find(
        ['brand_name' => new MongoDB\BSON\Regex(preg_quote($q, '/'), 'i')],
        ['typeMap' => $TYPEMAP, 'projection' => ['brand_name' => 1], 'sort' => ['brand_name' => 1], 'limit' => 6]
    )->toArray();
    foreach ($local as $brand) {
        $names[brandDisplayName($brand)] = true;
    }
} catch (Throwable $e) {
    // Database masla ho to bhi API suggestions try karo.
}

if (count($names) < 6) {
    try {
        foreach (brandApiSuggestions($q, 6) as $name) {
            $names[$name] = true;
            if (count($names) >= 8) {
                break;
            }
        }
    } catch (Throwable $e) {
        // Internet na ho to sirf local suggestions jayengi.
    }
}

echo json_encode(['suggestions' => array_keys($names)]);
