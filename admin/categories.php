<?php
// BrandList - Admin: Manage Categories (admin/categories.php) - full CRUD.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/layout.php';

requireAdmin();

$action = $_GET['action'] ?? 'list';
$editId = toObjectId($_GET['id'] ?? '');
$editCat = ($action === 'edit' && $editId) ? $db->categories->findOne(['_id' => $editId], ['typeMap' => $TYPEMAP]) : null;
if ($action === 'edit' && !$editCat) {
    setFlash('error', 'Category not found.');
    redirect('categories.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_category'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $catId = toObjectId($_POST['category_id'] ?? '');
        $name = trim($_POST['category_name'] ?? '');
        $slug = slugify(trim($_POST['slug'] ?? '') ?: $name);
        $description = trim($_POST['description'] ?? '');
        $icon = trim($_POST['icon'] ?? 'gem');

        $slugTaken = $db->categories->findOne(
            array_filter(['slug' => $slug, '_id' => $catId ? ['$ne' => $catId] : null]),
            ['projection' => ['_id' => 1]]
        );

        if ($name === '' || $slug === '') {
            setFlash('error', 'Category name is required.');
        } elseif ($slugTaken) {
            setFlash('error', 'That URL slug is already used by another category.');
        } else {
            $data = ['category_name' => $name, 'slug' => $slug, 'description' => $description, 'icon' => $icon];
            if ($catId) {
                $db->categories->updateOne(['_id' => $catId], ['$set' => $data]);
                setFlash('success', 'Category updated.');
            } else {
                $data['created_at'] = new MongoDB\BSON\UTCDateTime();
                $db->categories->insertOne($data);
                setFlash('success', 'Category added.');
            }
            redirect('categories.php');
        }
    }
    redirect($catId ? 'categories.php?action=edit&id=' . (string) $catId : 'categories.php?action=add');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_category'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $catId = toObjectId($_POST['category_id'] ?? '');
        if ($catId) {
            // Safety: never delete a category that still has brands.
            if ($db->brands->countDocuments(['category_id' => $catId]) > 0) {
                setFlash('error', 'This category still has brands. Move or delete those brands first.');
            } else {
                $db->categories->deleteOne(['_id' => $catId]);
                setFlash('success', 'Category deleted.');
            }
        }
    }
    redirect('categories.php');
}

$categories = $db->categories->find([], ['typeMap' => $TYPEMAP, 'sort' => ['category_name' => 1]])->toArray();
$icons = ['shirt' => 'Shirt (Clothing)', 'shoe' => 'Shoe (Footwear)', 'sparkle' => 'Sparkle (Beauty)', 'gem' => 'Gem (Accessories)', 'food' => 'Food (Restaurants)', 'home' => 'Home (Lifestyle)', 'chip' => 'Chip (Electronics)'];

adminHead($action === 'add' ? 'Add Category' : ($editCat ? 'Edit Category' : 'Manage Categories'), 'categories');
?>

<div class="admin-top">
    <h1 style="margin:0"><?= $action === 'add' ? 'Add Category' : ($editCat ? 'Edit Category' : 'Manage Categories') ?></h1>
    <?php if ($action === 'list'): ?><a class="btn" href="categories.php?action=add">+ Add Category</a><?php endif; ?>
</div>

<?php if ($action === 'add' || $editCat): ?>
    <div class="form-card wide" style="margin:0">
        <form action="categories.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="category_id" value="<?= $editCat ? esc((string) $editCat['_id']) : '' ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="category_name">Category Name *</label>
                    <input type="text" name="category_name" id="category_name" maxlength="80" value="<?= $editCat ? esc($editCat['category_name']) : old('category_name') ?>" required>
                </div>
                <div class="form-group">
                    <label for="slug">URL Slug</label>
                    <input type="text" name="slug" id="slug" maxlength="80" value="<?= $editCat ? esc($editCat['slug']) : old('slug') ?>">
                    <small>Leave empty to generate from the name.</small>
                </div>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="3" maxlength="300"><?= $editCat ? esc($editCat['description'] ?? '') : old('description') ?></textarea>
            </div>
            <div class="form-group">
                <label for="icon">Icon</label>
                <select name="icon" id="icon">
                    <?php foreach ($icons as $key => $label): ?>
                        <option value="<?= esc($key) ?>"<?= ($editCat && ($editCat['icon'] ?? '') === $key) ? ' selected' : '' ?>><?= esc($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn" type="submit" name="save_category" value="1"><?= $editCat ? 'Save Changes' : 'Add Category' ?></button>
            <a class="btn btn-outline" href="categories.php">Cancel</a>
        </form>
    </div>
<?php else: ?>
    <div class="table-wrap"><table class="data">
        <thead><tr><th>Category</th><th>Brands</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><strong><?= esc($cat['category_name']) ?></strong><br><small style="color:var(--grey)"><?= esc($cat['description'] ?? '') ?></small></td>
                    <td><?= $db->brands->countDocuments(['category_id' => $cat['_id']]) ?></td>
                    <td>
                        <a class="btn btn-small btn-outline" href="categories.php?action=edit&id=<?= esc((string) $cat['_id']) ?>">Edit</a>
                        <form action="categories.php" method="post" class="inline-form" onsubmit="return confirm('Delete this category?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="category_id" value="<?= esc((string) $cat['_id']) ?>">
                            <button class="btn btn-small btn-danger" type="submit" name="delete_category" value="1">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>

<?php adminFoot(); ?>
