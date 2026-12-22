<?php
// BrandList - Compare toggle API (api/compare.php)
// POST { deal_id, csrf_token } -> JSON { ok, in_compare, message }
// The comparison list lives in the session and holds at most 3 deals.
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

$dealId = trim($_POST['deal_id'] ?? '');
$oid = toObjectId($dealId);
if (!$oid || !$db->discounts->findOne(['_id' => $oid], ['projection' => ['_id' => 1]])) {
    echo json_encode(['ok' => false, 'error' => 'Deal not found.']);
    exit;
}

$_SESSION['compare'] = $_SESSION['compare'] ?? [];
if (in_array($dealId, $_SESSION['compare'], true)) {
    $_SESSION['compare'] = array_values(array_filter($_SESSION['compare'], fn($x) => $x !== $dealId));
    echo json_encode(['ok' => true, 'in_compare' => false, 'message' => 'Removed from comparison.']);
    exit;
}
if (count($_SESSION['compare']) >= 3) {
    echo json_encode(['ok' => false, 'error' => 'You can compare up to 3 deals. Remove one first.']);
    exit;
}
$_SESSION['compare'][] = $dealId;
echo json_encode(['ok' => true, 'in_compare' => true, 'message' => 'Added to comparison.']);
