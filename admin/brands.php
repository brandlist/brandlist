<?php
// BrandList - Admin: Manage Brands (admin/brands.php) - full CRUD.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/layout.php';

requireAdmin();

$categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();
$categoryNames = [];
foreach ($categories as $cat) {
    $categoryNames[(string) $cat['_id']] = $cat['category_name'];
}

$action = $_GET['action'] ?? 'list';
$editId = toObjectId($_GET['id'] ?? '');
$editBrand = ($action === 'edit' && $editId) ? $db->brands->findOne(['_id' => $editId], ['typeMap' => $TYPEMAP]) : null;
if ($action === 'edit' && !$editBrand) {
    setFlash('error', 'Brand not found.');
    redirect('brands.php');
}

// --- Create / update (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_brand'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $brandId = toObjectId($_POST['brand_id'] ?? '');
        $name = trim($_POST['brand_name'] ?? '');
        $slug = slugify(trim($_POST['slug'] ?? '') ?: $name);
        $description = trim($_POST['description'] ?? '');
        $categoryId = toObjectId($_POST['category_id'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $color = trim($_POST['color'] ?? '#7B2230');
        $saleUrl = trim($_POST['sale_url'] ?? '');
        $isFeatured = isset($_POST['is_featured']);

        $slugTaken = $db->brands->findOne(
            array_filter(['slug' => $slug, '_id' => $brandId ? ['$ne' => $brandId] : null]),
            ['projection' => ['_id' => 1]]
        );

        if ($name === '' || $slug === '') {
            setFlash('error', 'Brand name is required.');
        } elseif ($description === '') {
            setFlash('error', 'Please write a short description.');
        } elseif (!$categoryId) {
            setFlash('error', 'Please choose a category.');
        } elseif ($website === '' || !validUrl($website)) {
            setFlash('error', 'Please enter a valid official website URL (starting with https://).');
        } elseif ($saleUrl !== '' && !validUrl($saleUrl)) {
            setFlash('error', 'Please enter a valid sale page URL (starting with https://) or leave it empty.');
        } elseif ($slugTaken) {
            setFlash('error', 'That URL slug is already used by another brand.');
        } else {
            $data = [
                'brand_name' => $name,
                'slug' => $slug,
                'description' => $description,
                'category_id' => $categoryId,
                'logo' => ['initial' => strtoupper(substr($name, 0, 1)), 'color' => $color],
                'website' => $website,
                'location' => $location,
                'is_featured' => $isFeatured,
                'updated_at' => new MongoDB\BSON\UTCDateTime(),
            ];
            if ($saleUrl !== '') {
                $data['sale_url'] = $saleUrl;
            }
            if ($brandId) {
                $db->brands->updateOne(['_id' => $brandId], ['$set' => $data]);
                if ($saleUrl === '') {
                    $db->brands->updateOne(['_id' => $brandId], ['$unset' => ['sale_url' => '']]);
                }
                setFlash('success', 'Brand updated.');
            } else {
                $data['created_at'] = new MongoDB\BSON\UTCDateTime();
                $db->brands->insertOne($data);
                setFlash('success', 'Brand added.');
            }
            redirect('brands.php');
        }
    }
    redirect($brandId ? 'brands.php?action=edit&id=' . (string) $brandId : 'brands.php?action=add');
}

// --- Delete (POST) - also removes the brand's deals, wishlist rows and reviews ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_brand'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $brandId = toObjectId($_POST['brand_id'] ?? '');
        if ($brandId) {
            $db->brands->deleteOne(['_id' => $brandId]);
            $db->discounts->deleteMany(['brand_id' => $brandId]);
            $db->wishlists->deleteMany(['brand_id' => $brandId]);
            $db->reviews->deleteMany(['brand_id' => $brandId]);
            setFlash('success', 'Brand and its deals were deleted.');
        }
    }
    redirect('brands.php');
}

$brands = $db->brands->find([], ['typeMap' => $TYPEMAP, 'sort' => ['brand_name' => 1]])->toArray();
$palette = ['#7B2230', '#A8556B', '#8C6D5A', '#6B7B5E', '#4A5D6B', '#9C7A3C', '#715C8C'];

adminHead($action === 'add' ? 'Add Brand' : ($editBrand ? 'Edit Brand' : 'Manage Brands'), 'brands');
?>

<div class="admin-top">
    <h1 style="margin:0"><?= $action === 'add' ? 'Add Brand' : ($editBrand ? 'Edit Brand' : 'Manage Brands') ?></h1>
    <?php if ($action === 'list'): ?><a class="btn" href="brands.php?action=add">+ Add Brand</a><?php endif; ?>
</div>

<?php if ($action === 'add' || $editBrand): ?>
    <div class="form-card wide" style="margin:0">
        <form action="brands.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="brand_id" value="<?= $editBrand ? esc((string) $editBrand['_id']) : '' ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="brand_name">Brand Name *</label>
                    <input type="text" name="brand_name" id="brand_name" maxlength="100" value="<?= $editBrand ? esc($editBrand['brand_name']) : old('brand_name') ?>" required>
                </div>
                <div class="form-group">
                    <label for="slug">URL Slug</label>
                    <input type="text" name="slug" id="slug" maxlength="100" value="<?= $editBrand ? esc($editBrand['slug']) : old('slug') ?>">
                    <small>Leave empty to generate from the name (e.g. "khaadi").</small>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Short Description *</label>
                <textarea name="description" id="description" rows="3" maxlength="500" required><?= $editBrand ? esc($editBrand['description']) : old('description') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">Choose...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= esc((string) $cat['_id']) ?>"<?= ($editBrand && (string) $editBrand['category_id'] === (string) $cat['_id']) ? ' selected' : '' ?>><?= esc($cat['category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="location">Location (city)</label>
                    <input type="text" name="location" id="location" maxlength="80" value="<?= $editBrand ? esc($editBrand['location'] ?? '') : old('location') ?>" placeholder="e.g. Lahore">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="website">Official Website *</label>
                    <input type="url" name="website" id="website" maxlength="200" value="<?= $editBrand ? esc($editBrand['website']) : old('website') ?>" placeholder="https://example.com" required>
                </div>
                <div class="form-group">
                    <label for="color">Monogram Colour</label>
                    <select name="color" id="color">
                        <?php foreach ($palette as $c): ?>
                            <option value="<?= $c ?>"<?= ($editBrand && ($editBrand['logo']['color'] ?? '') === $c) ? ' selected' : '' ?>><?= $c ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="sale_url">Sale Page URL (for the "Check Sale" button)</label>
                    <input type="url" name="sale_url" id="sale_url" maxlength="200" value="<?= $editBrand ? esc($editBrand['sale_url'] ?? '') : old('sale_url') ?>" placeholder="https://example.com/collections/sale">
                    <small>Leave empty if the brand has no sale page — then no "Check Sale" button shows. The button also needs an active deal.</small>
                </div>
                <div class="form-group">
                    <label>&nbsp;</label>
                    <div class="checkbox-line"><input type="checkbox" name="is_featured" id="is_featured" value="1"<?= ($editBrand && !empty($editBrand['is_featured'])) ? ' checked' : '' ?>> <label for="is_featured" style="display:inline;font-weight:500">Featured brand (shows on the homepage)</label></div>
                </div>
            </div>
            <button class="btn" type="submit" name="save_brand" value="1"><?= $editBrand ? 'Save Changes' : 'Add Brand' ?></button>
            <a class="btn btn-outline" href="brands.php">Cancel</a>
        </form>
    </div>
<?php else: ?>
    <div class="table-wrap"><table class="data">
        <thead><tr><th>Brand</th><th>Category</th><th>Website</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($brands as $b): ?>
                <tr>
                    <td><strong><?= esc($b['brand_name']) ?></strong><?= !empty($b['is_featured']) ? ' &#9733;' : '' ?><br><small style="color:var(--grey)"><?= esc($b['slug']) ?></small></td>
                    <td><?= esc($categoryNames[(string) $b['category_id']] ?? '-') ?></td>
                    <td><a href="<?= esc($b['website']) ?>" target="_blank" rel="noopener"><?= esc(parse_url($b['website'], PHP_URL_HOST) ?: $b['website']) ?></a></td>
                    <td>
                        <a class="btn btn-small btn-outline" href="brands.php?action=edit&id=<?= esc((string) $b['_id']) ?>">Edit</a>
                        <form action="brands.php" method="post" class="inline-form" onsubmit="return confirm('Delete this brand and all its deals?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="brand_id" value="<?= esc((string) $b['_id']) ?>">
                            <button class="btn btn-small btn-danger" type="submit" name="delete_brand" value="1">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>

<?php adminFoot(); ?>
