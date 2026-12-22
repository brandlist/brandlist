<?php
// BrandList - Admin: Manage Discounts (admin/discounts.php) - full CRUD + activate/deactivate.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/layout.php';

requireAdmin();

$brands = $db->brands->find([], ['typeMap' => $TYPEMAP, 'sort' => ['brand_name' => 1]])->toArray();
$brandNames = [];
foreach ($brands as $b) {
    $brandNames[(string) $b['_id']] = $b['brand_name'];
}

$action = $_GET['action'] ?? 'list';
$editId = toObjectId($_GET['id'] ?? '');
$editDeal = ($action === 'edit' && $editId) ? $db->discounts->findOne(['_id' => $editId], ['typeMap' => $TYPEMAP]) : null;
if ($action === 'edit' && !$editDeal) {
    setFlash('error', 'Deal not found.');
    redirect('discounts.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_discount'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $dealId = toObjectId($_POST['discount_id'] ?? '');
        $brandId = toObjectId($_POST['brand_id'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $pct = (int) ($_POST['discount_percentage'] ?? 0);
        $coupon = trim($_POST['coupon_code'] ?? '');
        $start = trim($_POST['start_date'] ?? '');
        $end = trim($_POST['end_date'] ?? '');
        $source = trim($_POST['source_url'] ?? '');
        $status = $_POST['status'] === 'inactive' ? 'inactive' : 'active';
        $isDemo = isset($_POST['is_demo']) ? true : false;

        if (!$brandId) {
            setFlash('error', 'Please choose a brand.');
        } elseif ($title === '') {
            setFlash('error', 'Deal title is required.');
        } elseif ($pct < 0 || $pct > 100) {
            setFlash('error', 'Discount must be between 0 and 100 percent.');
        } elseif ($start === '' || $end === '' || strtotime($end) < strtotime($start)) {
            setFlash('error', 'Please enter valid start and end dates (end date after start date).');
        } elseif ($source !== '' && !validUrl($source)) {
            setFlash('error', 'Please enter a valid deal URL (starting with https://).');
        } else {
            $data = [
                'brand_id' => $brandId,
                'title' => $title,
                'description' => $description,
                'discount_percentage' => $pct,
                'coupon_code' => $coupon !== '' ? $coupon : null,
                'start_date' => toUTCDateTime($start),
                'end_date' => toUTCDateTime($end, '23:59:59'),
                'source_url' => $source,
                'status' => $status,
                'is_demo' => $isDemo,
                'updated_at' => new MongoDB\BSON\UTCDateTime(),
            ];
            if ($dealId) {
                $db->discounts->updateOne(['_id' => $dealId], ['$set' => $data]);
                setFlash('success', 'Deal updated.');
            } else {
                $data['created_at'] = new MongoDB\BSON\UTCDateTime();
                $db->discounts->insertOne($data);
                setFlash('success', 'Deal added.');
            }
            redirect('discounts.php');
        }
    }
    redirect($dealId ? 'discounts.php?action=edit&id=' . (string) $dealId : 'discounts.php?action=add');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_discount'])) {
    if (csrf_check()) {
        $dealId = toObjectId($_POST['discount_id'] ?? '');
        if ($dealId) {
            $db->discounts->deleteOne(['_id' => $dealId]);
            setFlash('success', 'Deal deleted.');
        }
    } else {
        setFlash('error', 'Security check failed. Please try again.');
    }
    redirect('discounts.php');
}

// Activate / deactivate with one click.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_discount'])) {
    if (csrf_check()) {
        $dealId = toObjectId($_POST['discount_id'] ?? '');
        $deal = $dealId ? $db->discounts->findOne(['_id' => $dealId], ['typeMap' => $TYPEMAP]) : null;
        if ($deal) {
            $newStatus = ($deal['status'] ?? 'active') === 'active' ? 'inactive' : 'active';
            $db->discounts->updateOne(['_id' => $dealId], ['$set' => ['status' => $newStatus]]);
            setFlash('success', 'Deal ' . ($newStatus === 'active' ? 'activated.' : 'deactivated.'));
        }
    } else {
        setFlash('error', 'Security check failed. Please try again.');
    }
    redirect('discounts.php');
}

$deals = $db->discounts->find([], ['typeMap' => $TYPEMAP, 'sort' => ['end_date' => -1]])->toArray();

adminHead($action === 'add' ? 'Add Deal' : ($editDeal ? 'Edit Deal' : 'Manage Discounts'), 'discounts');
?>

<div class="admin-top">
    <h1 style="margin:0"><?= $action === 'add' ? 'Add Deal' : ($editDeal ? 'Edit Deal' : 'Manage Discounts') ?></h1>
    <?php if ($action === 'list'): ?><a class="btn" href="discounts.php?action=add">+ Add Deal</a><?php endif; ?>
</div>

<?php if ($action === 'add' || $editDeal): ?>
    <div class="form-card wide" style="margin:0">
        <form action="discounts.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="discount_id" value="<?= $editDeal ? esc((string) $editDeal['_id']) : '' ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="brand_id">Brand *</label>
                    <select name="brand_id" id="brand_id" required>
                        <option value="">Choose...</option>
                        <?php foreach ($brands as $b): ?>
                            <option value="<?= esc((string) $b['_id']) ?>"<?= ($editDeal && (string) $editDeal['brand_id'] === (string) $b['_id']) ? ' selected' : '' ?>><?= esc($b['brand_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="discount_percentage">Discount % (0-100) *</label>
                    <input type="number" name="discount_percentage" id="discount_percentage" min="0" max="100" value="<?= $editDeal ? (int) $editDeal['discount_percentage'] : '20' ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="title">Deal Title *</label>
                <input type="text" name="title" id="title" maxlength="150" value="<?= $editDeal ? esc($editDeal['title']) : old('title') ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3" maxlength="500"><?= $editDeal ? esc($editDeal['description'] ?? '') : old('description') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date *</label>
                    <input type="date" name="start_date" id="start_date" value="<?= $editDeal ? $editDeal['start_date']->toDateTime()->format('Y-m-d') : '' ?>" required>
                </div>
                <div class="form-group">
                    <label for="end_date">End Date *</label>
                    <input type="date" name="end_date" id="end_date" value="<?= $editDeal ? $editDeal['end_date']->toDateTime()->format('Y-m-d') : '' ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="coupon_code">Coupon Code (optional)</label>
                    <input type="text" name="coupon_code" id="coupon_code" maxlength="40" value="<?= $editDeal ? esc($editDeal['coupon_code'] ?? '') : '' ?>">
                    <small>Leave empty if there is no coupon code — never invent one.</small>
                </div>
                <div class="form-group">
                    <label for="source_url">Deal URL</label>
                    <input type="url" name="source_url" id="source_url" maxlength="300" value="<?= $editDeal ? esc($editDeal['source_url'] ?? '') : old('source_url') ?>" placeholder="https://...">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="active"<?= ($editDeal && ($editDeal['status'] ?? 'active') === 'active') ? ' selected' : '' ?>>Active</option>
                        <option value="inactive"<?= ($editDeal && ($editDeal['status'] ?? '') === 'inactive') ? ' selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>&nbsp;</label>
                    <label class="checkbox-line"><input type="checkbox" name="is_demo" value="1"<?= ($editDeal && !empty($editDeal['is_demo'])) ? ' checked' : '' ?>> Unverified deal (not checked on the official website yet)</label>
                </div>
            </div>
            <button class="btn" type="submit" name="save_discount" value="1"><?= $editDeal ? 'Save Changes' : 'Add Deal' ?></button>
            <a class="btn btn-outline" href="discounts.php">Cancel</a>
        </form>
    </div>
<?php else: ?>
    <div class="table-wrap"><table class="data">
        <thead><tr><th>Deal</th><th>Brand</th><th>Discount</th><th>Dates</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($deals as $d): ?>
                <tr>
                    <td><strong><?= esc($d['title']) ?></strong><?php if (!empty($d['is_demo'])): ?> <span class="pill grey">Unverified</span><?php endif; ?></td>
                    <td><?= esc($brandNames[(string) $d['brand_id']] ?? '-') ?></td>
                    <td><?= (int) $d['discount_percentage'] ?>%</td>
                    <td><?= fmtDate($d['start_date'] ?? null) ?> &ndash; <?= fmtDate($d['end_date'] ?? null) ?></td>
                    <td><?= esc(dealStatus($d)) ?></td>
                    <td>
                        <a class="btn btn-small btn-outline" href="discounts.php?action=edit&id=<?= esc((string) $d['_id']) ?>">Edit</a>
                        <form action="discounts.php" method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="discount_id" value="<?= esc((string) $d['_id']) ?>">
                            <button class="btn btn-small btn-outline" type="submit" name="toggle_discount" value="1"><?= ($d['status'] ?? 'active') === 'active' ? 'Deactivate' : 'Activate' ?></button>
                        </form>
                        <form action="discounts.php" method="post" class="inline-form" onsubmit="return confirm('Delete this deal?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="discount_id" value="<?= esc((string) $d['_id']) ?>">
                            <button class="btn btn-small btn-danger" type="submit" name="delete_discount" value="1">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>

<?php adminFoot(); ?>
