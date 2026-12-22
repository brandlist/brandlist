<?php
// BrandList - curated global brands (includes/global-brands.php)
//
// A handpicked collection of famous international brands, shown mixed
// (interleaved) with the brands stored in MongoDB so every page reads as
// one beautiful list: beloved local labels beside global icons.
//
// Curated brands are NOT stored in the database. Their cards look exactly
// like database brand cards; "View Details" goes through search.php, where
// the live API lookup finds the brand and saves it into MongoDB, after
// which its full details page, wishlist and reviews all work as usual.
// Logos are the brand's official-domain favicon (same approach as the API
// brands) with the monogram tile as fallback.

require_once __DIR__ . '/sale-sync.php';

function curatedCategoryNames(): array
{
    return [
        'clothing-fashion'    => 'Clothing & Fashion',
        'shoes-footwear'      => 'Shoes & Footwear',
        'beauty-skincare'     => 'Beauty & Skincare',
        'accessories'         => 'Accessories',
        'food-restaurants'    => 'Food & Restaurants',
        'home-lifestyle'      => 'Home & Lifestyle',
        'electronics'         => 'Electronics',
        'tech-gadgets'        => 'Tech & Gadgets',
        'grocery-supermarkets' => 'Grocery & Supermarkets',
        'international-brands' => 'Global Icons',
    ];
}

// [brand name, official domain, home city, one elegant line]
function curatedBrandsData(): array
{
    return [
        'clothing-fashion' => [
            ['Zara', 'zara.com', 'A Coruña', 'Spanish fashion house loved for elegant, ever-changing seasonal collections.'],
            ['H&M', 'hm.com', 'Stockholm', 'Swedish fashion favourite — everyday style with a designer touch.'],
            ['Nike', 'nike.com', 'Beaverton', 'The world\'s most iconic sportswear label, from sneakers to street style.'],
            ['Adidas', 'adidas.com', 'Herzogenaurach', 'German sportswear giant behind timeless sneakers and athletic wear.'],
            ['Levi\'s', 'levi.com', 'San Francisco', 'The original denim house — jeans that defined generations.'],
            ['Uniqlo', 'uniqlo.com', 'Tokyo', 'Japanese essentials crafted with simplicity, quality and care.'],
            ['Mango', 'mango.com', 'Barcelona', 'Mediterranean fashion with a refined, feminine spirit.'],
            ['Ralph Lauren', 'ralphlauren.com', 'New York', 'Timeless American elegance, from polo shirts to evening wear.'],
            ['Calvin Klein', 'calvinklein.com', 'New York', 'Minimalist fashion house famous for denim, basics and fragrance.'],
            ['Tommy Hilfiger', 'tommy.com', 'New York', 'Classic American style with a fresh, preppy twist.'],
        ],
        'shoes-footwear' => [
            ['Puma', 'puma.com', 'Herzogenaurach', 'Sporty sneakers and street style from the German athletic house.'],
            ['New Balance', 'newbalance.com', 'Boston', 'Beloved for comfort-first sneakers with a retro soul.'],
            ['Converse', 'converse.com', 'Boston', 'Home of the Chuck Taylor — the sneaker that never goes out of style.'],
            ['Vans', 'vans.com', 'California', 'Skate-born classics, from Old Skool to slip-ons.'],
            ['Skechers', 'skechers.com', 'California', 'Everyday comfort footwear for the whole family.'],
            ['Reebok', 'reebok.com', 'Boston', 'Fitness heritage meets classic court sneakers.'],
            ['ASICS', 'asics.com', 'Kobe', 'Japanese running shoes trusted by athletes everywhere.'],
            ['Timberland', 'timberland.com', 'New Hampshire', 'Iconic boots built for the outdoors, worn everywhere.'],
            ['Dr. Martens', 'drmartens.com', 'London', 'Legendary British boots with unmistakable attitude.'],
            ['Steve Madden', 'stevemadden.com', 'New York', 'Fashion-forward heels, boots and sneakers with city energy.'],
        ],
        'beauty-skincare' => [
            ['L\'Oreal', 'loreal.com', 'Paris', 'The world\'s leading beauty house — hair, skin and makeup icons.'],
            ['MAC', 'maccosmetics.com', 'Toronto', 'Professional makeup loved by artists and beauty lovers alike.'],
            ['Sephora', 'sephora.com', 'Paris', 'The beauty destination for makeup, skincare and fragrance.'],
            ['Dior', 'dior.com', 'Paris', 'French luxury house of couture, fragrance and radiant beauty.'],
            ['Chanel', 'chanel.com', 'Paris', 'Timeless Parisian elegance in fashion, fragrance and beauty.'],
            ['Maybelline', 'maybelline.com', 'New York', 'Everyday makeup essentials loved in every makeup bag.'],
            ['The Ordinary', 'theordinary.com', 'Toronto', 'Honest, clinical skincare with simple, effective formulas.'],
            ['Nivea', 'nivea.com', 'Hamburg', 'Gentle skincare classics trusted by families for generations.'],
            ['Garnier', 'garnier.com', 'Paris', 'Naturally inspired hair and skin care for everyday glow.'],
            ['Estee Lauder', 'esteelauder.com', 'New York', 'Luxury skincare and makeup from a legendary beauty house.'],
        ],
        'accessories' => [
            ['Gucci', 'gucci.com', 'Florence', 'Italian luxury house of bags, jewellery and statement style.'],
            ['Louis Vuitton', 'louisvuitton.com', 'Paris', 'The iconic French maison of handbags and travel elegance.'],
            ['Rolex', 'rolex.com', 'Geneva', 'Swiss watchmaking at its most legendary.'],
            ['Ray-Ban', 'ray-ban.com', 'Milan', 'Home of the Aviator and Wayfarer — eyewear icons forever.'],
            ['Michael Kors', 'michaelkors.com', 'New York', 'Polished handbags, watches and accessories with city glamour.'],
            ['Coach', 'coach.com', 'New York', 'American leather house beloved for handbags and wallets.'],
            ['Swarovski', 'swarovski.com', 'Wattens', 'Austrian crystal jewellery that catches every light.'],
            ['Fossil', 'fossil.com', 'Texas', 'Vintage-inspired watches, bags and leather goods.'],
            ['Pandora', 'pandora.net', 'Copenhagen', 'Danish charm jewellery to tell your own story.'],
            ['Tiffany & Co.', 'tiffany.com', 'New York', 'The legendary jeweller of the little blue box.'],
        ],
        'food-restaurants' => [
            ['McDonald\'s', 'mcdonalds.com', 'Chicago', 'The golden arches — burgers and fries loved on every continent.'],
            ['KFC', 'kfc.com', 'Kentucky', 'World-famous fried chicken with its secret blend of spices.'],
            ['Domino\'s', 'dominos.com', 'Michigan', 'Hot, fresh pizza delivered to doors everywhere.'],
            ['Pizza Hut', 'pizzahut.com', 'Texas', 'The original pizza restaurant, beloved for pan pizza nights.'],
            ['Starbucks', 'starbucks.com', 'Seattle', 'Coffeehouse culture, one handcrafted cup at a time.'],
            ['Subway', 'subway.com', 'Connecticut', 'Fresh sandwiches made exactly the way you like them.'],
            ['Burger King', 'bk.com', 'Miami', 'Flame-grilled Whoppers and bold fast-food classics.'],
            ['Nestle', 'nestle.com', 'Vevey', 'Swiss food giant behind beloved chocolates, coffee and more.'],
            ['Coca-Cola', 'coca-cola.com', 'Atlanta', 'The world\'s most famous drink, refreshing generations.'],
            ['Pepsi', 'pepsi.com', 'New York', 'Bold cola and snacks enjoyed around the globe.'],
        ],
        'home-lifestyle' => [
            ['IKEA', 'ikea.com', 'Älmhult', 'Swedish home furnishing that makes beautiful living affordable.'],
            ['Muji', 'muji.com', 'Tokyo', 'Japanese minimalism for home, stationery and everyday life.'],
            ['Zara Home', 'zarahome.com', 'A Coruña', 'Elegant bedding, tableware and décor with a fashion eye.'],
            ['West Elm', 'westelm.com', 'New York', 'Modern furniture and décor with artisan warmth.'],
            ['Pottery Barn', 'potterybarn.com', 'San Francisco', 'Classic, comfortable furniture for beautiful homes.'],
            ['Crate & Barrel', 'crateandbarrel.com', 'Chicago', 'Contemporary furniture and housewares with clean lines.'],
            ['Williams Sonoma', 'williams-sonoma.com', 'San Francisco', 'Premium cookware and gourmet finds for home chefs.'],
            ['Anthropologie', 'anthropologie.com', 'Philadelphia', 'Bohemian clothing, décor and gifts full of character.'],
            ['Dyson', 'dyson.com', 'Singapore', 'Revolutionary vacuums, fans and hair technology.'],
            ['Nespresso', 'nespresso.com', 'Lausanne', 'Café-quality coffee at home, one capsule at a time.'],
        ],
        'electronics' => [
            ['Samsung', 'samsung.com', 'Seoul', 'Korean technology giant — phones, TVs and home appliances.'],
            ['Sony', 'sony.com', 'Tokyo', 'Japanese icon of cameras, audio, TVs and PlayStation.'],
            ['LG', 'lg.com', 'Seoul', 'Innovative TVs, appliances and displays for modern homes.'],
            ['Dell', 'dell.com', 'Texas', 'Laptops and computers trusted by students and professionals.'],
            ['HP', 'hp.com', 'California', 'Computers and printers found in homes and offices everywhere.'],
            ['Lenovo', 'lenovo.com', 'Beijing', 'Home of ThinkPad — laptops built for work and play.'],
            ['Xiaomi', 'mi.com', 'Beijing', 'Smart phones and gadgets with remarkable value.'],
            ['Bose', 'bose.com', 'Massachusetts', 'Legendary sound — headphones and speakers that immerse.'],
            ['Philips', 'philips.com', 'Amsterdam', 'Dutch innovation in health, lighting and home appliances.'],
            ['Panasonic', 'panasonic.com', 'Osaka', 'Japanese electronics from cameras to home comfort.'],
        ],
        'tech-gadgets' => [
            ['Apple', 'apple.com', 'Cupertino', 'iPhone, Mac and Apple Watch — design icons of our time.'],
            ['Microsoft', 'microsoft.com', 'Redmond', 'Windows, Surface and Xbox from the software giant.'],
            ['Google', 'google.com', 'Mountain View', 'Search, Pixel phones and smart devices for everyday life.'],
            ['Amazon', 'amazon.com', 'Seattle', 'Echo, Kindle and Fire — devices woven into daily life.'],
            ['Logitech', 'logitech.com', 'Lausanne', 'Keyboards, mice and webcams loved by creators everywhere.'],
            ['JBL', 'jbl.com', 'Los Angeles', 'Bold, powerful sound in speakers and headphones.'],
            ['GoPro', 'gopro.com', 'California', 'Action cameras that capture every adventure.'],
            ['DJI', 'dji.com', 'Shenzhen', 'Drones and cameras that changed how we film the world.'],
            ['Fitbit', 'fitbit.com', 'San Francisco', 'Wearables that keep health and fitness beautifully simple.'],
            ['Garmin', 'garmin.com', 'Kansas', 'GPS watches for runners, explorers and athletes.'],
        ],
        'grocery-supermarkets' => [
            ['Walmart', 'walmart.com', 'Arkansas', 'The world\'s largest retailer — everything under one roof.'],
            ['Tesco', 'tesco.com', 'London', 'British supermarket favourite for everyday essentials.'],
            ['Carrefour', 'carrefour.com', 'Paris', 'French hypermarket giant found across continents.'],
            ['Aldi', 'aldi.com', 'Essen', 'Smart, affordable groceries without the fuss.'],
            ['Lidl', 'lidl.com', 'Neckarsulm', 'German discount supermarket with surprising quality.'],
            ['Costco', 'costco.com', 'Washington', 'Warehouse shopping with beloved Kirkland Signature finds.'],
            ['Whole Foods', 'wholefoodsmarket.com', 'Austin', 'Organic and natural groceries with a gourmet heart.'],
            ['Trader Joe\'s', 'traderjoes.com', 'California', 'Quirky, beloved grocery finds you cannot get anywhere else.'],
            ['Metro', 'metro.de', 'Düsseldorf', 'Wholesale food and essentials for businesses and families.'],
            ['Spar', 'spar-international.com', 'Amsterdam', 'Neighbourhood supermarkets in countries around the world.'],
        ],
    ];
}

// VERIFIED sale percentages only. Rule: a percentage is shown only when
// it was confirmed on the brand's OFFICIAL website. Checked 20 Dec 2026:
//   Nike 50%  - Nike Saudi official store: Up to 50% Off + Extra 20% Off select styles (checked 21 Dec 2026)
//   Zara 40%  - zara.com/us "Selected Items 40% Off" page
//   H&M 70%   - hm.com Last Chance up to 70% off (21 Dec 2026)
//   Adidas 50% - adidas.com Holiday Gifting Sale up to 50% off (21 Dec 2026)
//   Levi's 0   - sale live, percentage official site par confirm nahi (21 Dec 2026)
//   Mango 50% - Mango official sale announcements, up to 50% off
//   Puma 50%  - puma.com End of Season Sale up to 50% off (21 Dec 2026)
//   Sephora 0  - sale live, percentage official site par confirm nahi (21 Dec 2026)
//   IKEA 30%  - ikea.com holiday deals up to 30% off (21 Dec 2026)
//   Samsung 45% - samsung.com/pk Holiday Season Sale up to 45% off
//   Apple 15% - Apple Certified Refurbished saves up to 15%
//   McDonald's 0 - meal deals confirmed, no percentage stated
// Every other global brand returns null: NO percentage is invented for
// them, and their card pill reads "No Sale" until a sale is confirmed
// on the official website.
function curatedSalePercent(string $name): ?int
{
    $map = [
        'nike' => 50, 'zara' => 40, 'hm' => 70, 'adidas' => 50,
        'levis' => 0, 'mango' => 50, 'puma' => 50, 'sephora' => 0,
        'ikea' => 30, 'samsung' => 45, 'apple' => 15, 'mcdonalds' => 0,
    ];
    $key = preg_replace('/[^a-z0-9]/', '', strtolower($name));
    // Auto sale sync: official website se taaza check ki hui percentage
    // sab se pehle; na ho to neeche wali verified percentage.
    $live = saleSyncCachedPercent($name);
    if ($live !== null) {
        return $live;
    }
    return $map[$key] ?? null;
}

// Sale status pill text, exactly as the site owner specified:
//   sale confirmed with percentage -> "Sale Live · Up to 50% OFF"
//   sale confirmed, no percentage  -> "Sale Live" (meal deals add that)
//   no confirmed sale              -> "No Sale"
function curatedSaleLabel(string $name): string
{
    $pct = curatedSalePercent($name);
    if ($pct === null) {
        return 'No Sale';
    }
    if ($pct === 0) {
        return 'Sale Live · Meal Deals';
    }
    return 'Sale Live · Up to ' . $pct . '% OFF';
}

// Shape one curated row exactly like a database brand document, so the
// existing brand card renders it without any special casing beyond links.
function curatedBrandCard(array $row, string $categorySlug): array
{
    [$name, $domain, $city, $description] = $row;
    $names = curatedCategoryNames();
    return [
        '_id' => 'curated-' . slugify($name),
        'brand_name' => $name,
        'slug' => slugify($name),
        'description' => $description,
        'category_id' => 'curated-' . $categorySlug,
        'category_slug' => $categorySlug,
        'category_name' => $names[$categorySlug] ?? 'Global Icons',
        'logo' => ['initial' => strtoupper(substr($name, 0, 1)), 'color' => monogramColor($name)],
        'logo_url' => 'https://www.google.com/s2/favicons?domain=' . $domain . '&sz=128',
        'website' => 'https://www.' . $domain,
        'sale_url' => '',
        'location' => $city,
        'is_featured' => false,
        'source' => 'curated',
        'sale_percent' => curatedSalePercent($name),
        'sale_label' => curatedSaleLabel($name),
    ];
}

// Curated brands for one category slug, or the whole collection when null.
// 'international-brands' returns a handpicked cross-category selection.
function curatedBrands(?string $categorySlug = null): array
{
    $data = curatedBrandsData();
    if ($categorySlug === 'international-brands') {
        $picks = ['Nike', 'Zara', 'Apple', 'Gucci', 'Samsung', 'IKEA', 'Sephora', 'Adidas', 'Sony', 'Starbucks', 'Dior', 'Rolex'];
        $out = [];
        foreach ($picks as $pick) {
            $brand = curatedBrandByName($pick);
            if ($brand) {
                $out[] = $brand;
            }
        }
        return $out;
    }
    if ($categorySlug !== null) {
        $out = [];
        foreach ($data[$categorySlug] ?? [] as $row) {
            $out[] = curatedBrandCard($row, $categorySlug);
        }
        return $out;
    }
    $out = [];
    foreach ($data as $slug => $rows) {
        foreach ($rows as $row) {
            $out[] = curatedBrandCard($row, $slug);
        }
    }
    return $out;
}

function curatedBrandByName(string $name): ?array
{
    foreach (curatedBrandsData() as $slug => $rows) {
        foreach ($rows as $row) {
            if (strcasecmp($row[0], $name) === 0) {
                return curatedBrandCard($row, $slug);
            }
        }
    }
    return null;
}

// Normalised key for de-duplication: "Levi's" and "Levis" are one brand.
function brandNameKey(string $name): string
{
    return preg_replace('/[^a-z0-9]/', '', strtolower($name));
}

// Interleave database brands with curated global brands so the first
// screen is always visibly mixed: local, global, local, global...
// Curated brands already present in the database (e.g. saved earlier by
// the API search) are skipped so nothing ever shows twice.
function mixBrandLists(array $localBrands, array $curated): array
{
    $seen = [];
    foreach ($localBrands as $brand) {
        $seen[brandNameKey((string) ($brand['brand_name'] ?? ''))] = true;
    }
    $global = [];
    foreach ($curated as $brand) {
        $key = brandNameKey((string) $brand['brand_name']);
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $global[] = $brand;
        }
    }
    $mixed = [];
    $i = 0;
    $j = 0;
    while ($i < count($localBrands) || $j < count($global)) {
        if ($i < count($localBrands)) {
            $mixed[] = $localBrands[$i++];
        }
        if ($j < count($global)) {
            $mixed[] = $global[$j++];
        }
    }
    return $mixed;
}

// ---------- Global deals ----------
// Full-detail sale cards for famous international brands, shown mixed with
// the local deals. EVERY percentage below was confirmed on the brand's
// official website on 20 December 2026 (sources in the comment above
// curatedSalePercent). Brands whose official site confirms no sale
// percentage get NO card here and NO percentage anywhere - for example
// Gucci's own FAQ states Gucci does not offer sales online, so Gucci
// shows "No Sale" and has no deal card.
// [brand, category slug, title, % off, description, start, end, coupon, source url]
function globalDealCards(?string $categorySlug = null): array
{
    $checked = ' Checked on the brand\'s official website on 21 December 2026; final prices are confirmed there.';
    $picks = [
        ['Nike', 'clothing-fashion', 'Sale - Up to 50% Off + Extra 20% Off Select Styles', 50,
            'Nike sale styles are up to 50% off on sneakers, running shoes, hoodies and sportswear, with an extra 20% off select styles on the official Nike store.' . $checked,
            '2026-12-21', '2026-12-31', '', ''],
        ['Zara', 'clothing-fashion', 'Selected Items - 40% Off', 40,
            'Zara selected items are 40% off on the official website - jackets, knitwear, dresses, shoes and bags for women, men and kids, prices as marked.' . $checked,
            '2026-12-20', '2026-12-31', '', ''],
        ['H&M', 'clothing-fashion', 'End of Season Sale - Last Chance Up to 70% Off', 70,
            'H&M end of season sale is live in stores and on hm.com with last chance styles up to 70% off - tops, dresses, jeans, knitwear and kids\' clothing.' . $checked,
            '2026-12-09', '2026-12-31', '', ''],
        ['Adidas', 'shoes-footwear', 'Holiday Gifting Sale - Up to 50% Off', 50,
            'Adidas Holiday Gifting Sale takes up to 50% off tons of styles - shoes, clothing and accessories on the official website.' . $checked,
            '2026-12-21', '2026-12-31', '', ''],
        ['Apple', 'tech-gadgets', 'Certified Refurbished - Save Up to 15%', 15,
            'Apple Certified Refurbished products save up to 15% with a one-year warranty. Students and teachers also get education pricing on Mac and iPad on the official website.' . $checked,
            '2026-12-20', '2026-12-31', '', ''],
        ['Samsung', 'electronics', 'Holiday Season Sale - Up to 45% Off', 45,
            'Samsung Holiday Season Sale with savings up to 45% off selected phones, TVs, home appliances and more, 9 to 31 December 2026 on the official website.' . $checked,
            '2026-12-09', '2026-12-31', '', 'https://www.samsung.com/pk/offer/holiday/'],
        ['Sephora', 'beauty-skincare', 'Holiday Sale - Selected Beauty Offers', 0,
            'Sephora Holiday Sale is live on the official website with reduced prices on selected makeup, skincare, fragrance and gift sets. No overall percentage is stated there.' . $checked,
            '2026-12-17', '2026-12-27', '', ''],
        ['IKEA', 'home-lifestyle', 'Holiday Deals - Up to 30% Off', 30,
            'IKEA holiday deals take up to 30% off select furniture and decor - furniture, storage, bedding, lighting and home accessories while stocks last.' . $checked,
            '2026-12-03', '2027-01-11', '', ''],
        ['Levi\'s', 'clothing-fashion', 'Sale - Selected Styles Reduced', 0,
            'Levi\'s sale is live on the official website with reduced prices on selected styles, prices as marked - jeans, denim jackets, tees and shirts.' . $checked,
            '2026-12-16', '2026-12-28', '', ''],
        ['Puma', 'shoes-footwear', 'End of Season Sale - Up to 50% Off', 50,
            'Puma End of Season Sale takes up to 50% off shoes, clothing and accessories, plus an extra 15% off selected styles with code EXTRA15.' . $checked,
            '2026-12-18', '2027-01-06', '', ''],
        ['McDonald\'s', 'food-restaurants', 'Trending Offers - Coffee & Chapli Deals', 0,
            'McDonald\'s official trending offers include two 8oz coffees for Rs. 900 and Chapli deals from Rs. 300, plus a new app deal every day until 29 December. No percentage discount is stated.' . $checked,
            '2026-11-30', '2026-12-29', '', 'https://www.mcdonalds.com.pk/trending-now/'],
    ];
    $out = [];
    foreach ($picks as [$name, $slug, $title, $pct, $description, $startDate, $endDate, $coupon, $sourceUrl]) {
        if ($categorySlug !== null && $slug !== $categorySlug) {
            continue;
        }
        $brand = curatedBrandByName($name);
        if (!$brand) {
            continue;
        }
        $out[] = [
            'deal' => [
                '_id' => 'global-deal-' . slugify($name),
                'brand_id' => $brand['_id'],
                'title' => $title,
                'description' => $description,
                'discount_percentage' => $pct,
                'coupon_code' => $coupon,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'source_url' => $sourceUrl !== '' ? $sourceUrl : $brand['website'],
                'status' => 'active',
                'is_demo' => false,
                'is_global' => true,
            ],
            'brand' => $brand,
        ];
    }
    return $out;
}

// Interleave local deal pairs with global deal pairs, local first, so the
// deals grid opens with a visible mix. Pairs are ['deal'=>..., 'brand'=>...].
function mixDealLists(array $localPairs, array $globalPairs): array
{
    $mixed = [];
    $i = 0;
    $j = 0;
    while ($i < count($localPairs) || $j < count($globalPairs)) {
        if ($i < count($localPairs)) {
            $mixed[] = $localPairs[$i++];
        }
        if ($j < count($globalPairs)) {
            $mixed[] = $globalPairs[$j++];
        }
    }
    return $mixed;
}
