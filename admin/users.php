<?php
// BrandList - Admin: Manage Users (admin/users.php)
// View users, change roles, delete users - with safety guards:
// never demote the last admin, never delete yourself.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/layout.php';

requireAdmin();

$action = $_GET['action'] ?? 'list';
$viewId = toObjectId($_GET['id'] ?? '');
$viewUser = ($action === 'view' && $viewId) ? $db->users->findOne(['_id' => $viewId], ['typeMap' => $TYPEMAP]) : null;
if ($action === 'view' && !$viewUser) {
    setFlash('error', 'User not found.');
    redirect('users.php');
}

// --- Change a user's role (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $targetId = toObjectId($_POST['user_id'] ?? '');
        $newRole = $_POST['role'] === 'admin' ? 'admin' : 'user';
        $target = $targetId ? $db->users->findOne(['_id' => $targetId], ['typeMap' => $TYPEMAP]) : null;
        if (!$target) {
            setFlash('error', 'User not found.');
        } elseif ((string) $target['_id'] === currentUser()['id']) {
            setFlash('error', 'You cannot change your own role.');
        } elseif ($target['role'] === 'admin' && $newRole === 'user' && $db->users->countDocuments(['role' => 'admin']) <= 1) {
            setFlash('error', 'You cannot demote the last admin.');
        } else {
            $db->users->updateOne(['_id' => $targetId], ['$set' => ['role' => $newRole]]);
            setFlash('success', 'Role updated for ' . $target['name'] . '.');
        }
    }
    redirect('users.php');
}

// --- Delete a user (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $targetId = toObjectId($_POST['user_id'] ?? '');
        $target = $targetId ? $db->users->findOne(['_id' => $targetId], ['typeMap' => $TYPEMAP]) : null;
        if (!$target) {
            setFlash('error', 'User not found.');
        } elseif ((string) $target['_id'] === currentUser()['id']) {
            setFlash('error', 'You cannot delete your own account.');
        } elseif ($target['role'] === 'admin' && $db->users->countDocuments(['role' => 'admin']) <= 1) {
            setFlash('error', 'You cannot delete the last admin.');
        } else {
            $db->users->deleteOne(['_id' => $targetId]);
            $db->wishlists->deleteMany(['user_id' => $targetId]);
            $db->reviews->deleteMany(['user_id' => $targetId]);
            setFlash('success', 'User deleted.');
        }
    }
    redirect('users.php');
}

$users = $db->users->find([], ['typeMap' => $TYPEMAP, 'sort' => ['created_at' => -1]])->toArray();

adminHead($viewUser ? 'User Details' : 'Manage Users', 'users');
?>

<div class="admin-top">
    <h1 style="margin:0"><?= $viewUser ? 'User Details' : 'Manage Users' ?></h1>
    <?php if ($viewUser): ?><a class="btn btn-outline" href="users.php">&larr; All Users</a><?php endif; ?>
</div>

<?php if ($viewUser): ?>
    <div class="form-card wide" style="margin:0">
        <p><strong>Name:</strong> <?= esc($viewUser['name']) ?></p>
        <p><strong>Email:</strong> <?= esc($viewUser['email']) ?></p>
        <p><strong>Role:</strong> <?= esc($viewUser['role']) ?></p>
        <p><strong>Joined:</strong> <?= fmtDate($viewUser['created_at']) ?></p>
        <p><strong>Wishlist items:</strong> <?= $db->wishlists->countDocuments(['user_id' => $viewUser['_id']]) ?></p>
        <p><strong>Reviews written:</strong> <?= $db->reviews->countDocuments(['user_id' => $viewUser['_id']]) ?></p>
        <?php if ((string) $viewUser['_id'] !== currentUser()['id']): ?>
            <form action="users.php" method="post" style="margin-top:1rem">
                <?= csrf_field() ?>
                <input type="hidden" name="user_id" value="<?= esc((string) $viewUser['_id']) ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label for="role">Change Role</label>
                        <select name="role" id="role">
                            <option value="user"<?= $viewUser['role'] === 'user' ? ' selected' : '' ?>>User</option>
                            <option value="admin"<?= $viewUser['role'] === 'admin' ? ' selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button class="btn" type="submit" name="change_role" value="1">Update Role</button>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <p style="color:var(--grey)">This is your own account — you cannot change your own role here.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-wrap"><table class="data">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= esc($u['name']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><span class="pill<?= $u['role'] === 'admin' ? '' : ' grey' ?>"><?= esc($u['role']) ?></span></td>
                    <td><?= fmtDate($u['created_at']) ?></td>
                    <td>
                        <a class="btn btn-small btn-outline" href="users.php?action=view&id=<?= esc((string) $u['_id']) ?>">View</a>
                        <?php if ((string) $u['_id'] !== currentUser()['id']): ?>
                            <form action="users.php" method="post" class="inline-form" onsubmit="return confirm('Delete this user?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= esc((string) $u['_id']) ?>">
                                <button class="btn btn-small btn-danger" type="submit" name="delete_user" value="1">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php endif; ?>

<?php adminFoot(); ?>
