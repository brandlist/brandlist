<?php
// BrandList - Wishlist toggle API (api/wishlist.php)
// POST { brand_id, csrf_token } -> JSON { ok, in_wishlist, count, message }
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['ok' => false, 'login_required' => true, 'error' => 'Please log in first.']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    echo json_encode(['ok' => false, 'error' => 'Security check failed.']);
    exit;
}

$brandId = toObjectId($_POST['brand_id'] ?? '');
if (!$brandId || !$db->brands->findOne(['_id' => $brandId], ['projection' => ['_id' => 1]])) {
    echo json_encode(['ok' => false, 'error' => 'Brand not found.']);
    exit;
}

$userId = new MongoDB\BSON\ObjectId(currentUser()['id']);
$existing = $db->wishlists->findOne(['user_id' => $userId, 'brand_id' => $brandId]);

if ($existing) {
    $db->wishlists->deleteOne(['_id' => $existing['_id']]);
    $inWishlist = false;
    $message = 'Removed from your wishlist.';
} else {
    // The unique index on (user_id, brand_id) also prevents duplicates.
    $db->wishlists->insertOne([
        'user_id' => $userId,
        'brand_id' => $brandId,
        'created_at' => new MongoDB\BSON\UTCDateTime(),
    ]);
    $inWishlist = true;
    $message = 'Added to your wishlist.';
}

$count = $db->wishlists->countDocuments(['user_id' => $userId]);
echo json_encode(['ok' => true, 'in_wishlist' => $inWishlist, 'count' => $count, 'message' => $message]);
