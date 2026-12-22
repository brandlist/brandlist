<?php
// BrandList - Logout (logout.php)
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logoutUser();
setFlash('success', 'You have been logged out.');
redirect('index.php');
