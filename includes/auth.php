<?php
// BrandList - sessions + authentication helpers (includes/auth.php)
// Sessions are started here, before any HTML output.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// The logged-in user, stored in the session as a small array (never the password).
function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

function isAdmin(): bool
{
    $user = currentUser();
    return $user !== null && ($user['role'] ?? '') === 'admin';
}

// Stop the page and send the visitor to the login page.
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

// Stop the page unless the visitor is a logged-in admin.
function requireAdmin(): void
{
    if (!isLoggedIn() || !isAdmin()) {
        setFlash('error', 'Admin access only. Please log in as an administrator.');
        redirect('admin/index.php');
    }
}

// Log a user in: regenerate the session id (prevents session fixation)
// and store only the safe fields in the session.
function loginUser(object $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (string) $user->_id,
        'name'  => $user->name,
        'email' => $user->email,
        'role'  => $user->role,
    ];
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

// Passwords are NEVER stored in plain text.
function hashPassword(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}
