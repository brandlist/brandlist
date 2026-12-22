<?php
// BrandList - Sign Up page (signup.php)
// Validates input, rejects duplicate emails, stores only a hashed password.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Sign Up';
$activePage = '';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($name === '' || mb_strlen($name) > 100) {
            setFlash('error', 'Please enter your full name.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
        } elseif (mb_strlen($password) < 6) {
            setFlash('error', 'Password must be at least 6 characters long.');
        } elseif ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
        } elseif ($db->users->countDocuments(['email' => $email]) > 0) {
            setFlash('error', 'An account with this email already exists. Please log in instead.');
        } else {
            $result = $db->users->insertOne([
                'name'       => $name,
                'email'      => $email,
                'password'   => hashPassword($password), // never store plain text
                'role'       => 'user',
                'created_at' => new MongoDB\BSON\UTCDateTime(),
            ]);
            $user = $db->users->findOne(['_id' => $result->getInsertedId()], ['typeMap' => $TYPEMAP]);
            loginUser((object) $user);
            setFlash('success', 'Welcome to BrandList, ' . $name . '! Your account was created.');
            redirect('dashboard.php');
        }
    }
    redirect('signup.php');
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-card">
            <h1 style="text-align:center;margin-bottom:.4rem">Create an Account</h1>
            <p style="text-align:center;color:var(--grey)">Save brands, compare deals and write reviews.</p>
            <form action="signup.php" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" maxlength="100" value="<?= old('name') ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= old('email') ?>" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" minlength="6" required autocomplete="new-password">
                    <small>At least 6 characters.</small>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" minlength="6" required autocomplete="new-password">
                </div>
                <button class="btn btn-block" type="submit">Create Account</button>
            </form>
            <p style="text-align:center;margin-top:1rem">Already have an account? <a href="login.php">Log in</a></p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
