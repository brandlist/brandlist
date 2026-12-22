<?php
// BrandList - MongoDB connection (config/db.php)
// Uses the official mongodb/mongodb Composer package.
// MongoDB is the ONLY database used in this project - no MySQL anywhere.
if (!extension_loaded('mongodb')) {
    http_response_code(500);
    die('<!DOCTYPE html><html><head><meta charset="utf-8"><title>BrandList</title></head>'
        . '<body style="font-family:sans-serif;max-width:640px;margin:60px auto;line-height:1.7">'
        . '<h1>Ek cheez reh gayi hai</h1>'
        . '<p>PHP ki MongoDB extension (php_mongodb.dll) abhi lagi hui nahi hai.</p>'
        . '<p>GUIDE wali file ka <strong>Step 3</strong> karo, phir XAMPP mein Apache '
        . 'Stop karke dobara Start karo, aur ye page refresh karo.</p>'
        . '</body></html>');
}
require_once __DIR__ . '/../vendor/autoload.php';

// --- Load settings from .env (simple parser, no extra package needed) ---
$envFile = __DIR__ . '/../.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $_ENV[trim($parts[0])] = trim($parts[1]);
        }
    }
}

// --- Real environment variables (Render/hosting) win over .env ---
// Local XAMPP par .env waisa hi chalta hai; hosting par .env file nahi
// hoti, wahan ye values server ke environment se aati hain.
foreach (['MONGO_URI', 'MONGO_DB', 'BASE_URL', 'BRANDFETCH_CLIENT_ID'] as $envKey) {
    $envValue = getenv($envKey);
    if ($envValue !== false && $envValue !== '') {
        $_ENV[$envKey] = $envValue;
    }
}

$mongoUri = $_ENV['MONGO_URI'] ?? 'mongodb://127.0.0.1:27017';
$dbName   = $_ENV['MONGO_DB']  ?? 'brandlist_db';

if (!defined('BASE_URL')) {
    define('BASE_URL', rtrim($_ENV['BASE_URL'] ?? '', '/'));
}

try {
    $mongoClient = new MongoDB\Client($mongoUri);
    // Ping the server so a stopped MongoDB fails fast with a clear message.
    $mongoClient->selectDatabase($dbName)->command(['ping' => 1]);
    $db = $mongoClient->selectDatabase($dbName);
    // Return plain PHP arrays (not BSONDocument objects) from every query.
    $TYPEMAP = ['root' => 'array', 'document' => 'array'];
} catch (Throwable $e) {
    http_response_code(500);
    die('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Database error - BrandList</title></head>'
        . '<body style="font-family:sans-serif;max-width:640px;margin:60px auto;line-height:1.6">'
        . '<h1>MongoDB nahi chal raha</h1>'
        . '<p>Website MongoDB se connect nahi ho pa rahi. GUIDE wali file ka '
        . '<strong>Step 2</strong> check karo: MongoDB install hai aur chal raha hai ya nahi, '
        . 'phir ye page refresh karo.</p>'
        . '<p>Agar database abhi banaya hi nahi, to pehle '
        . '<a href="install.php">install.php</a> kholo aur button dabao.</p>'
        . '</body></html>');
}
