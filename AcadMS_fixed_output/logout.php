<?php
// logout.php — Destroys session completely and redirects to home
if (session_status() === PHP_SESSION_NONE) session_start();

// Clear all session variables first
$_SESSION = [];

// Delete the session cookie from the browser
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}

// Destroy the session on the server
session_destroy();

// Prevent back-button from showing cached protected page
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

header('Location: index.php');
exit();
