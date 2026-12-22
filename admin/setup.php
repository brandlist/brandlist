<?php
// BrandList - First Admin Setup (admin/setup.php)
// This page works ONLY while no admin user exists yet.
// There is NO hardcoded admin password anywhere in this project.
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$adminCount = $db->users->countDocuments(['role' => 'admin']);
$alreadyExists = $adminCount > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$alreadyExists) {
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
        } elseif (mb_strlen($password) < 8) {
            setFlash('error', 'Admin password must be at least 8 characters long.');
        } elseif ($password !== $confirm) {
            setFlash('error', 'Passwords do not match.');
        } elseif ($db->users->countDocuments(['email' => $email]) > 0) {
            setFlash('error', 'An account with this email already exists.');
        } else {
            $db->users->insertOne([
                'name' => $name,
                'email' => $email,
                'password' => hashPassword($password),
                'role' => 'admin',
                'created_at' => new MongoDB\BSON\UTCDateTime(),
            ]);
            setFlash('success', 'Admin account created. Please log in.');
            redirect('index.php');
        }
    }
    redirect('setup.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Setup | BrandList</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<section class="section">
    <div class="container">
        <div class="form-card">
            <h1 style="text-align:center;margin-bottom:.4rem">Create the First Admin</h1>
            <?php $flash = getFlash(); if ($flash): ?><div class="flash flash-<?= esc($flash['type']) ?>"><?= esc($flash['message']) ?></div><?php endif; ?>
            <?php if ($alreadyExists): ?>
                <div class="flash flash-info">An admin account already exists. This setup page is now disabled for security. Please use the <a href="index.php">admin login</a>.</div>
            <?php else: ?>
                <p style="text-align:center;color:var(--grey)">This one-time setup creates the first administrator. Keep the password safe — it is stored only as a hash.</p>
                <form action="setup.php" method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" minlength="8" required>
                        <small>At least 8 characters.</small>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" minlength="8" required>
                    </div>
                    <button class="btn btn-block" type="submit">Create Admin Account</button>
                </form>
            <?php endif; ?>
            <p style="text-align:center;margin-top:1rem;font-size:.9rem"><a href="../index.php">&larr; Back to website</a></p>
        </div>
    </div>
</section>
</body>
</html>
