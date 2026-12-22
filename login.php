<?php
// BrandList - Login page (login.php)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Login';
$activePage = '';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $user = $db->users->findOne(['email' => $email], ['typeMap' => $TYPEMAP]);
        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Incorrect email or password. Please try again.');
        } else {
            loginUser((object) $user);
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php');
        }
    }
    redirect('login.php');
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-card">
            <h1 style="text-align:center;margin-bottom:.4rem">Welcome Back</h1>
            <p style="text-align:center;color:var(--grey)">Log in to your BrandList account.</p>
            <form action="login.php" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= old('email') ?>" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password">
                </div>
                <button class="btn btn-block" type="submit">Login</button>
            </form>
            <p style="text-align:center;margin-top:1rem">Don't have an account? <a href="signup.php">Sign up</a></p>
            <p style="text-align:center;color:var(--grey);font-size:.88rem">Are you an admin? <a href="admin/index.php">Admin login</a></p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
