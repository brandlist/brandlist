<?php
// BrandList - shared page header (includes/header.php)
// Every public page sets $pageTitle (and optionally $activePage) before including this file.
$wishlistCount = 0;
if (isLoggedIn()) {
    try {
        $wishlistCount = $db->wishlists->countDocuments([
            'user_id' => new MongoDB\BSON\ObjectId(currentUser()['id']),
        ]);
    } catch (Throwable $e) {
        $wishlistCount = 0;
    }
}
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($pageTitle ?? 'BrandList') ?> | BrandList - All Brands. One List.</title>
<meta name="description" content="Discover the brands you love and their best offers — all in one place.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="icon" href="assets/images/brandlist-mark.png" type="image/png">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="index.php" aria-label="BrandList home">
            <img class="logo-mark-img" src="assets/images/brandlist-mark.png" alt="BrandList logo" width="42" height="42">
            <span class="logo-text">BrandList<small>All Brands. One List.</small></span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">&#9776;</button>
        <nav class="main-nav" id="mainNav" aria-label="Main navigation">
            <a href="index.php" class="<?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">Home</a>
            <a href="brands.php" class="<?= ($activePage ?? '') === 'brands' ? 'active' : '' ?>">Brands</a>
            <a href="categories.php" class="<?= ($activePage ?? '') === 'categories' ? 'active' : '' ?>">Categories</a>
            <a href="deals.php" class="<?= ($activePage ?? '') === 'deals' ? 'active' : '' ?>">Latest Deals</a>
            <a href="about.php" class="<?= ($activePage ?? '') === 'about' ? 'active' : '' ?>">About Us</a>
            <a href="contact.php" class="<?= ($activePage ?? '') === 'contact' ? 'active' : '' ?>">Contact</a>
        </nav>
        <div class="header-actions">
            <form class="header-search" action="search.php" method="get" role="search">
                <input type="search" name="q" id="headerSearch" list="brandSuggestions" autocomplete="off" placeholder="Search any brand..." aria-label="Search brands or deals" value="<?= esc($_GET['q'] ?? '') ?>">
                <datalist id="brandSuggestions"></datalist>
                <button type="submit" aria-label="Search">&#128269;</button>
            </form>
            <a class="icon-link" href="wishlist.php" aria-label="My wishlist" title="My wishlist">&#9825;<?php if ($wishlistCount > 0): ?><span class="badge" id="wishlistCount"><?= $wishlistCount ?></span><?php endif; ?></a>
            <a class="icon-link" href="compare.php" aria-label="Compare deals" title="Compare deals">&#8646;</a>
            <?php if (isLoggedIn()): ?>
                <a class="btn btn-small" href="dashboard.php"><?= esc(explode(' ', currentUser()['name'])[0]) ?>'s Dashboard</a>
                <a class="link-quiet" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="btn btn-small" href="login.php">Login</a>
                <a class="btn btn-small btn-outline" href="signup.php">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</header>
<main class="site-main">
<?php if ($flash): ?>
    <div class="container"><div class="flash flash-<?= esc($flash['type']) ?>"><?= esc($flash['message']) ?></div></div>
<?php endif; ?>
