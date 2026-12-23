<?php
// BrandList - REAL SALES UPDATE (update-deals.php)
// Ye file brandlist folder mein copy karo aur browser mein ek dafa kholo:
//   http://localhost/brandlist/update-deals.php
// Ye demo deals hata kar asal verified sales laga deti hai (official
// websites par 21 December 2026 ko dobara check ki hui), har brand ka sale page
// link update karti hai aur Muntaha Jewellery ka logo laga deti hai.
// Users / admin account ko kuch nahi hota. Dobara chalana bhi safe hai.

$realDeals = [
    ["sapphire", "Special Offers Sale – Flat 20% to 70% Off", "Sapphire official sale page lists flat 20%, 30%, 40%, 50% and 70% off tiers on selected items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 70, "https://pk.sapphireonline.pk/collections/shop-by-category-sale"],
    ["khaadi", "Sale – Flat 70% Off", "Khaadi official sale page: flat 70% off on 462 items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 70, "https://pk.khaadi.com/sale/flat-70/"],
    ["gul-ahmed", "New Year Sale – Up to 60% Off", "Gul Ahmed official New Year Sale, up to 60% off. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 60, "https://www.gulahmedshop.com/collections/sale-ideas-pret-ready-to-wear"],
    ["limelight", "Winter Sale – Up to 50% Off", "Limelight official Winter Sale with 30% to 50% off on selected items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://www.limelight.pk/collections/winter-sale-1"],
    ["outfitters", "Women Season End Sale – Up to 50% Off", "Outfitters official Women Season End Sale, up to 50% off. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://outfitters.com.pk/collections/women-season-end-sale-upto-50-off"],
    ["generation", "Sale – 50% Off", "Generation official sale collection with 50% off items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://generation.com.pk/collections/50-off"],
    ["alkaram-studio", "Alkaram Sale – Up to 50% Off", "Alkaram official sale: flat 30%, 40% and up to 50% discount. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://www.alkaramstudio.com/collections/sale"],
    ["nishat-linen", "Winter Sale – Up to 50% Off", "Nishat Linen official sale, up to 50% off. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://nishatlinen.com/collections/sale26"],
    ["sana-safinaz", "Sale – Selected Styles Reduced", "Sana Safinaz official sale collection with reduced prices; no percentage stated on the official site. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 0, "https://www.sanasafinaz.com/collections/sale"],
    ["bonanza-satrangi", "Winter Sale – Selected Styles Reduced", "Bonanza Satrangi official Winter collection sale; no percentage stated on the official site. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 0, "https://bonanzasatrangi.com/collections/winter-2026"],
    ["junaid-jamshed", "Sale – Up to 70% Off", "J. official sale collection with 20% to 70% off badges observed. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 70, "https://www.junaidjamshed.com/collections/sale-boys-girls"],
    ["edenrobe", "Women's Clothing Sale – Up to 60% Off", "Edenrobe official women sale, discounts from 20% up to 60%. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 60, "https://edenrobe.com/collections/women-sale"],
    ["bata", "Super Sale – Up to 50% Off", "Bata official Super Sale, up to 50% off. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://www.bata.com.pk/collections/super-sale"],
    ["servis", "Season Sale – Flat 30% Off", "Servis official Season Sale, 30% off on shown products. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 30, "https://servis.pk/collections/kids-sale"],
    ["stylo", "Online Sale – Flat 51% Off", "Stylo official Online Sale, flat 51% off. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 51, "https://stylo.pk/collections/kids-sale"],
    ["ndure", "Sale – Up to 50% Off", "Ndure official sale page with 20%, 30% and 50% off items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://www.ndure.com/collections/sale"],
    ["borjan", "Sale – Up to 60% Off", "Borjan official sale page with 40%, 50% and 60% off items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 60, "https://www.borjan.com.pk/collections/sale"],
    ["insignia", "12.12 Online Sale – Up to 50% Off", "Insignia official sale, up to 50% off on selected stock. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://insignia.com.pk/collections/sale"],
    ["ecs", "Discounted Dazzle – Up to 50% Off", "ECS official sale, up to 50% off on selected items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://shopecs.com/collections/sale"],
    ["masarrat-misbah", "Year End Sale – Selected Products Reduced", "Masarrat Misbah official Year End Sale collection with reduced prices; no percentage stated on the official site. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 0, "https://masarratmakeup.com/collections/winter-end-sale"],
    ["conatural", "Sale – Flat 50% Off on Clearance Items", "Conatural official sale page; selected clearance items are flat 50% off. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://conaturalintl.com/collections/sale"],
    ["saeed-ghani", "Flat 24% Off Sale", "Saeed Ghani official flat 24% off collection. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 24, "https://saeedghani.pk/collections/flat-24-off"],
    ["rivaj-uk", "Mega Beauty Sale – Up to 50% Off", "Rivaj UK official Mega Beauty Sale with up to 50% off items. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://rivaj-uk.com/collections/mega-beauty-sale"],
    ["luscious-cosmetics", "Gala Sale – Up to 50% Off", "Luscious official Gala Sale, up to 50% off. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://iloveluscious.com/collections/clearance"],
    ["mcdonalds-pakistan", "Trending Offers – Coffee & Chapli Deals", "McDonald's Pakistan official offers, e.g. two 8oz coffees for Rs. 900 and Chapli deals from Rs. 300. No percentage discount stated. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 0, "https://www.mcdonalds.com.pk/trending-now/"],
    ["pizza-hut-pakistan", "Hut Pe Hut Wednesday BOGO + Meal Deals", "Pizza Hut Pakistan official menu deals, including Wednesday buy-one-get-one and priced meal deals. No percentage discount stated. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 0, "https://www.pizzahutpakistan.com/en/menu"],
    ["muntaha-jewellery", "Sale – Selected Jewellery Reduced", "Muntaha Jewellery official sale is live with special sale prices; no percentage stated on the official site. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 0, "https://muntahajewellery.com/collections/azadi-sale"],
    ["samsung-pakistan", "Holiday Season Sale – Up to 45% Off", "Samsung Pakistan official Holiday Season Sale, up to 45% off selected products, 9 to 31 December 2026. Verified on the brand's official website on 16 December 2026.", 45, "https://www.samsung.com/pk/offer/holiday/"],
    ["audionic", "Anniversary Sale – Up to 80% Off", "Audionic official Anniversary Sale, up to 80% off site-wide. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 80, "https://audionic.co/collections/anniversary-sale"],
    ["interwood", "Mega Winter Sale – Up to 50% Off", "Interwood official Mega Winter Sale, up to 50% off. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://interwood.pk/collections/sale"],
    ["habitt", "Sale – Up to 70% Off", "Habitt official sale, up to 70% off. Verified on the brand's official website on 21 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 70, "https://habitt.com/collections/sale-26-27"],
    ["chenone", "Winter Sale – Up to 50% Off", "ChenOne official Winter Sale with 10% to 50% off badges observed. Verified on the brand's official website on 16 December 2026. Sale end date was not stated on the official site; this listing is kept until 31 December 2026 and should be re-checked after that.", 50, "https://chenone.com/en-pakistan/collections/sale"],
];

$messages = [];
$errors = [];
$done = false;

if (!extension_loaded('mongodb')) {
    $errors[] = 'PHP ki MongoDB extension lagi hui nahi hai. Pehle wo lagao, phir ye page refresh karo.';
} else {
    require_once __DIR__ . '/vendor/autoload.php';
    try {
        $client = new MongoDB\Client(getenv('MONGO_URI') ?: ($_ENV['MONGO_URI'] ?? 'mongodb://127.0.0.1:27017'), [], ['serverSelectionTimeoutMS' => 3000]);
        $db = $client->selectDatabase(getenv('MONGO_DB') ?: ($_ENV['MONGO_DB'] ?? 'brandlist_db'));
        $db->command(['ping' => 1]);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1) Purani saari deals (demo wali) hatao.
            $deleted = $db->discounts->deleteMany([]);
            $messages[] = 'Purani deals hata di: ' . $deleted->getDeletedCount();

            // 2) Har brand ka sale link update karo; jin brands par abhi
            //    sale nahi hai, un ka purana sale link hata do.
            $slugsWithSale = array_column($realDeals, 0);
            $db->brands->updateMany(
                ['slug' => ['$nin' => $slugsWithSale]],
                ['$unset' => ['sale_url' => '']]
            );

            // 3) Asal deals daalo. Visit Deal seedha brand ke sale page par jayega.
            $inserted = 0;
            $missing = [];
            foreach ($realDeals as [$slug, $title, $desc, $pct, $url]) {
                $brand = $db->brands->findOne(['slug' => $slug], ['typeMap' => ['root' => 'array', 'document' => 'array']]);
                if (!$brand) { $missing[] = $slug; continue; }
                $db->brands->updateOne(['_id' => $brand['_id']], ['$set' => ['sale_url' => $url, 'updated_at' => new MongoDB\BSON\UTCDateTime()]]);
                $db->discounts->insertOne([
                    'brand_id' => $brand['_id'],
                    'title' => $title,
                    'description' => $desc,
                    'discount_percentage' => $pct,
                    'coupon_code' => null,
                    'start_date' => new MongoDB\BSON\UTCDateTime(strtotime('2026-12-16T00:00:00Z') * 1000),
                    'end_date' => new MongoDB\BSON\UTCDateTime(strtotime('2026-12-31T23:59:59Z') * 1000),
                    'source_url' => $url,
                    'status' => 'active',
                    'is_demo' => false,
                    'created_at' => new MongoDB\BSON\UTCDateTime(),
                    'updated_at' => new MongoDB\BSON\UTCDateTime(),
                ]);
                $inserted++;
            }
            $messages[] = 'Asal verified sales lag gayin: ' . $inserted . ' brands par sale hai.';
            if ($missing) {
                $messages[] = 'Ye brands database mein nahi mile: ' . implode(', ', $missing);
            }

            // 4) Muntaha Jewellery ka logo + sahi website links.
            $db->brands->updateOne(
                ['slug' => 'muntaha-jewellery'],
                ['$set' => ['logo_url' => 'assets/images/muntaha-logo.png', 'updated_at' => new MongoDB\BSON\UTCDateTime()]]
            );
            $messages[] = 'Muntaha Jewellery ka logo lag gaya.';
            $db->brands->updateOne(['slug' => 'pizza-hut-pakistan'], ['$set' => ['website' => 'https://www.pizzahutpakistan.com']]);
            $db->brands->updateOne(['slug' => 'interwood'], ['$set' => ['website' => 'https://interwood.pk']]);

            $done = true;
        }
    } catch (Throwable $e) {
        $errors[] = 'MongoDB se connection nahi ho raha. Check karo MongoDB chal raha hai, phir page refresh karo. Asal error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ur">
<head>
<meta charset="utf-8">
<title>BrandList - Real Sales Update</title>
<style>
body{font-family:sans-serif;max-width:640px;margin:50px auto;padding:0 20px;line-height:1.7;color:#222}
button{background:#7B2230;color:#fff;border:0;padding:14px 28px;font-size:18px;border-radius:10px;cursor:pointer}
.ok{background:#e7f6e7;border:1px solid #8c8;padding:14px 18px;border-radius:10px}
.err{background:#fdeaea;border:1px solid #d88;padding:14px 18px;border-radius:10px}
a{color:#7B2230;font-weight:bold}
</style>
</head>
<body>
<h1>BrandList - Real Sales Update</h1>
<?php foreach ($errors as $e): ?>
  <p class="err"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<?php if ($done): ?>
  <div class="ok">
    <p><strong>Mubarak ho! Asal sales lag gayin.</strong></p>
    <ul><?php foreach ($messages as $m): ?><li><?= htmlspecialchars($m) ?></li><?php endforeach; ?></ul>
  </div>
  <p>Ab website kholo aur deals check karo:</p>
  <p><a href="deals.php">Deals kholo</a> &nbsp;|&nbsp; <a href="index.php">Website kholo</a></p>
<?php elseif (empty($errors)): ?>
  <p>Ye update demo deals hata kar <strong>asal sales</strong> laga dega jo
  16 December 2026 ko har brand ki official website par check ki gayi hain.
  Har deal ka link seedha brand ke <strong>sale page</strong> par jayega.
  Muntaha Jewellery ka logo bhi lag jayega.
  Tumhara admin account aur users bilkul mehfooz rahenge.</p>
  <form method="post">
    <button type="submit">Real Sales Lagao</button>
  </form>
<?php endif; ?>
</body>
</html>
