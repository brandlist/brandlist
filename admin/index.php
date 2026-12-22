<?php
// BrandList - Admin Login (admin/index.php)
// Only users with role = admin can enter the admin panel.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn() && isAdmin()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $user = $db->users->findOne(['email' => $email], ['typeMap' => $TYPEMAP]);
        if (!$user || $user['role'] !== 'admin' || !password_verify($password, $user['password'])) {
            setFlash('error', 'Incorrect admin email or password.');
        } else {
            loginUser((object) $user);
            setFlash('success', 'Welcome back, Admin.');
            redirect('dashboard.php');
        }
    }
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | BrandList</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<section class="section">
    <div class="container">
        <div class="form-card">
            <h1 style="text-align:center;margin-bottom:.4rem">Admin Login</h1>
            <p style="text-align:center;color:var(--grey)">BrandList administration panel.</p>
            <?php $flash = getFlash(); if ($flash): ?><div class="flash flash-<?= esc($flash['type']) ?>"><?= esc($flash['message']) ?></div><?php endif; ?>
            <form action="index.php" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="email">Admin Email</label>
                    <input type="email" name="email" id="email" required autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password">
                </div>
                <button class="btn btn-block" type="submit">Login as Admin</button>
            </form>
            <p style="text-align:center;margin-top:1rem;font-size:.9rem">No admin account yet? <a href="setup.php">Create the first admin</a></p>
            <p style="text-align:center;font-size:.9rem"><a href="../index.php">&larr; Back to website</a></p>
        </div>
    </div>
</section>
</body>
</html>
