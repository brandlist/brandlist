<?php
// BrandList - Admin Dashboard (admin/dashboard.php)
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/layout.php';

requireAdmin();

$now = new MongoDB\BSON\UTCDateTime();
$totalUsers = $db->users->countDocuments();
$totalBrands = $db->brands->countDocuments();
$totalCategories = $db->categories->countDocuments();
$totalDiscounts = $db->discounts->countDocuments();
$activeDeals = $db->discounts->countDocuments(['status' => 'active', 'start_date' => ['$lte' => $now], 'end_date' => ['$gte' => $now]]);
$expiredDeals = $db->discounts->countDocuments(['end_date' => ['$lt' => $now]]);

// Aggregation: total brands in each category ($lookup + $group).
$brandsPerCategory = $db->categories->aggregate([
    ['$lookup' => ['from' => 'brands', 'localField' => '_id', 'foreignField' => 'category_id', 'as' => 'brands']],
    ['$project' => ['category_name' => 1, 'brand_count' => ['$size' => '$brands']]],
    ['$sort' => ['brand_count' => -1]],
], ['typeMap' => $TYPEMAP])->toArray();

// Latest registered users.
$recentUsers = $db->users->find([], ['typeMap' => $TYPEMAP, 'sort' => ['created_at' => -1], 'limit' => 5])->toArray();

adminHead('Dashboard', 'dashboard');
?>
<h1>Dashboard</h1>
<p>Welcome back, <?= esc(currentUser()['name']) ?>. Here is what's happening on BrandList.</p>

<div class="stat-grid">
    <div class="stat"><strong><?= $totalUsers ?></strong><span>Total Users</span></div>
    <div class="stat"><strong><?= $totalBrands ?></strong><span>Total Brands</span></div>
    <div class="stat"><strong><?= $totalCategories ?></strong><span>Total Categories</span></div>
    <div class="stat"><strong><?= $totalDiscounts ?></strong><span>Total Discounts</span></div>
    <div class="stat"><strong><?= $activeDeals ?></strong><span>Active Deals</span></div>
    <div class="stat"><strong><?= $expiredDeals ?></strong><span>Expired Deals</span></div>
</div>

<div class="form-row" style="grid-template-columns:1fr 1fr">
    <div>
        <h2 style="font-size:1.3rem;margin-bottom:.8rem">Brands per Category</h2>
        <div class="table-wrap"><table class="data">
            <thead><tr><th>Category</th><th>Brands</th></tr></thead>
            <tbody>
                <?php foreach ($brandsPerCategory as $row): ?>
                    <tr><td><?= esc($row['category_name']) ?></td><td><?= (int) $row['brand_count'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
    <div>
        <h2 style="font-size:1.3rem;margin-bottom:.8rem">Latest Users</h2>
        <div class="table-wrap"><table class="data">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th></tr></thead>
            <tbody>
                <?php foreach ($recentUsers as $u): ?>
                    <tr><td><?= esc($u['name']) ?></td><td><?= esc($u['email']) ?></td><td><?= esc($u['role']) ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
        <p style="margin-top:1rem"><a class="btn btn-small" href="brands.php">Add a Brand</a> <a class="btn btn-small btn-outline" href="discounts.php">Add a Deal</a></p>
    </div>
</div>

<?php adminFoot(); ?>
