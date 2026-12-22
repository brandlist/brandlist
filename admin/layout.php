<?php
// BrandList - shared admin layout (admin/layout.php)
// Admin pages call requireAdmin(), then adminHead($title, $active), then adminFoot().
function adminHead(string $title, string $active): void
{
    $flash = getFlash();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title) ?> | BrandList Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="logo" href="../index.php">
            <img class="logo-mark-img" src="../assets/images/brandlist-mark.png" alt="BrandList logo" width="42" height="42">
            <span class="logo-text">BrandList<small>Admin Panel</small></span>
        </a>
        <nav aria-label="Admin navigation">
            <a href="dashboard.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="brands.php" class="<?= $active === 'brands' ? 'active' : '' ?>">Manage Brands</a>
            <a href="categories.php" class="<?= $active === 'categories' ? 'active' : '' ?>">Manage Categories</a>
            <a href="discounts.php" class="<?= $active === 'discounts' ? 'active' : '' ?>">Manage Discounts</a>
            <a href="users.php" class="<?= $active === 'users' ? 'active' : '' ?>">Manage Users</a>
            <a href="../index.php" target="_blank" rel="noopener">View Website &#8599;</a>
            <a href="../logout.php">Logout (<?= esc(currentUser()['name'] ?? 'Admin') ?>)</a>
        </nav>
    </aside>
    <main class="admin-main">
        <?php if ($flash): ?>
            <div class="flash flash-<?= esc($flash['type']) ?>" style="margin:0 0 1.2rem"><?= esc($flash['message']) ?></div>
        <?php endif; ?>
    <?php
}

function adminFoot(): void
{
    ?>
    </main>
</div>
</body>
</html>
    <?php
}
