<?php
// BrandList - REAL SALES FIX (fix-sales.php)
// Har brand ki OFFICIAL website check karke jo sale percentage wahan
// headline mein show ho rahi ho (up to X% off / flat X% off), wohi
// BrandList par laga deta hai. Jis brand ki website na khule ya
// percentage na mile, us par kuch nahi likha jata - andaza kabhi nahi.
// Ek dafa button dabane par 40 brands check hote hain; dobara dabane
// par agle brands check honge.
set_time_limit(110);
$messages = []; $errors = []; $done = false;
if (!extension_loaded('mongodb')) {
    $errors[] = 'MongoDB extension nahi lagi.';
} else {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $uri = getenv('MONGO_URI') ?: ($_ENV['MONGO_URI'] ?? 'mongodb://127.0.0.1:27017');
        $dbName = getenv('MONGO_DB') ?: ($_ENV['MONGO_DB'] ?? 'brandlist_db');
        $client = new MongoDB\Client($uri, [], ['serverSelectionTimeoutMS' => 5000]);
        $db = $client->selectDatabase($dbName);
        $db->command(['ping' => 1]);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fetch = function ($url) {
                $ctx = stream_context_create(['http' => ['method' => 'GET', 'timeout' => 4,
                    'follow_location' => 1, 'max_redirects' => 3, 'ignore_errors' => true,
                    'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/124.0 Safari/537.36\r\nAccept-Language: en-US,en;q=0.9\r\n"],
                    'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]]);
                $html = @file_get_contents($url, false, $ctx);
                return ($html === false || strlen($html) < 500) ? null : substr($html, 0, 1500000);
            };
            $extract = function ($html) {
                $text = html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8');
                foreach (['/up\s*to\s*(\d{1,2})\s*%\s*off/i', '/flat\s*(\d{1,2})\s*%\s*off/i'] as $p) {
                    if (preg_match_all($p, $text, $m)) {
                        $best = null;
                        foreach ($m[1] as $v) { $pct = (int) $v;
                            if ($pct >= 5 && $pct <= 90 && ($best === null || $pct > $best)) $best = $pct; }
                        if ($best !== null) return $best;
                    }
                }
                return null;
            };
            // Sab se pehle wo brands jo abhi tak check nahi hue.
            $brands = iterator_to_array($db->brands->find(
                ['website' => ['$exists' => true, '$ne' => '']],
                ['typeMap' => ['root' => 'array', 'document' => 'array'],
                 'sort' => ['sale_checked_at' => 1], 'limit' => 40]));
            $found = 0; $checked = 0;
            foreach ($brands as $brand) {
                $checked++;
                $urls = [];
                if (!empty($brand['sale_url'])) $urls[] = $brand['sale_url'];
                $site = rtrim((string) $brand['website'], '/');
                $urls[] = $site . '/collections/sale';
                $urls[] = $site;
                $pct = null; $usedUrl = null;
                foreach (array_unique($urls) as $url) {
                    $html = $fetch($url);
                    if ($html !== null) { $pct = $extract($html); if ($pct !== null) { $usedUrl = $url; break; } }
                }
                $set = ['sale_checked_at' => new MongoDB\BSON\UTCDateTime()];
                if ($pct !== null) {
                    $found++;
                    $set['sale_percent'] = $pct;
                    $set['sale_url'] = $usedUrl;
                    $messages[] = $brand['brand_name'] . ' — Sale Live · Up to ' . $pct . '% OFF (official website se)';
                    $db->discounts->updateOne(
                        ['brand_id' => $brand['_id'], 'status' => 'active'],
                        ['$set' => ['brand_id' => $brand['_id'], 'status' => 'active',
                            'title' => 'Sale – Up to ' . $pct . '% Off',
                            'description' => 'Verified on the brand official website.',
                            'discount_percentage' => $pct, 'deal_url' => $usedUrl,
                            'start_date' => new MongoDB\BSON\UTCDateTime(),
                            'end_date' => new MongoDB\BSON\UTCDateTime(strtotime('+30 days') * 1000),
                            'updated_at' => new MongoDB\BSON\UTCDateTime()],
                         '$setOnInsert' => ['created_at' => new MongoDB\BSON\UTCDateTime()]],
                        ['upsert' => true]);
                }
                $db->brands->updateOne(['_id' => $brand['_id']], ['$set' => $set]);
            }
            $messages[] = 'Is dafa check hue brands: ' . $checked . ' | Sale mili: ' . $found;
            $messages[] = 'Baaki brands ke liye button dobara dabayein.';
            $done = true;
        }
    } catch (Throwable $e) {
        $errors[] = 'Database connection nahi ho raha: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>BrandList - Real Sales</title>
<style>body{font-family:sans-serif;max-width:640px;margin:50px auto;padding:0 20px;line-height:1.7;color:#222}
button{background:#7B2230;color:#fff;border:0;padding:14px 28px;font-size:18px;border-radius:10px;cursor:pointer}
.ok{background:#e7f6e7;border:1px solid #8c8;padding:14px 18px;border-radius:10px}
.err{background:#fdeaea;border:1px solid #d88;padding:14px 18px;border-radius:10px}</style></head><body>
<h1>BrandList - Real Sales</h1>
<p>Button dabane par har brand ki official website check hogi aur jo asal sale wahan hogi, wohi BrandList par lag jayegi.</p>
<?php foreach ($errors as $e): ?><div class="err"><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
<?php if ($done): ?><div class="ok"><strong>Ho gaya.</strong><ul>
<?php foreach ($messages as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post"><button type="submit">Real Sales Check Karo</button></form>
</body></html>
