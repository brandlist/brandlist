<?php
// BrandList - Newsletter subscribe handler (newsletter.php)
// Saves the email in newsletter_subscribers and sends the visitor back.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
        } elseif ($db->newsletter_subscribers->countDocuments(['email' => $email]) > 0) {
            setFlash('info', 'You are already subscribed. Thank you!');
        } else {
            $db->newsletter_subscribers->insertOne([
                'email' => $email,
                'created_at' => new MongoDB\BSON\UTCDateTime(),
            ]);
            setFlash('success', 'Thank you for subscribing! You will hear from us when new deals arrive.');
        }
    }
}
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';
// Only redirect back inside this site (never to an outside URL).
if (!str_starts_with($back, 'http://localhost') && !str_starts_with($back, 'https://') && !str_starts_with($back, '/')) {
    $back = 'index.php';
}
if (parse_url($back, PHP_URL_HOST) && !in_array(parse_url($back, PHP_URL_HOST), ['localhost', '127.0.0.1'], true)) {
    $back = 'index.php';
}
redirect($back);
