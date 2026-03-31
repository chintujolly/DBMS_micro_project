<?php
// includes/auth.php — Multi-role authentication guard
// Define BASE_URL and required role(s) BEFORE including this file.
// Usage:  $required_role = 'admin';   require_once 'includes/auth.php';
//         $required_role = 'faculty'; require_once 'includes/auth.php';
//         $required_role = 'student'; require_once 'includes/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    // Harden session cookie: HttpOnly, SameSite=Strict, Secure on HTTPS
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

// Prevent browser from caching protected pages
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// $required_role MUST be set before including this file.
if (!isset($required_role)) {
    error_log('AUTH ERROR: $required_role not set in ' . $_SERVER['SCRIPT_FILENAME']);
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Internal configuration error: access role not defined.';
    exit();
}

$_required = $required_role;

// Check if the session has the new auth_role field (set on login after the security fix).
// If auth_role exists, it must match. If it doesn't exist yet (old session), fall back
// to the legacy per-role flag only — and stamp auth_role now to normalise the session.
$_has_role_stamp = !empty($_SESSION['auth_role']);

$_logged_in = false;

if ($_required === 'admin') {
    if (!empty($_SESSION['admin_logged_in'])) {
        if (!$_has_role_stamp || $_SESSION['auth_role'] === 'admin') {
            $_logged_in = true;
            if (!$_has_role_stamp) $_SESSION['auth_role'] = 'admin'; // migrate old session
        }
    }
}

if ($_required === 'faculty') {
    if (!empty($_SESSION['faculty_logged_in'])) {
        if (!$_has_role_stamp || $_SESSION['auth_role'] === 'faculty') {
            $_logged_in = true;
            if (!$_has_role_stamp) $_SESSION['auth_role'] = 'faculty';
        }
    }
}

if ($_required === 'student') {
    if (!empty($_SESSION['student_logged_in'])) {
        if (!$_has_role_stamp || $_SESSION['auth_role'] === 'student') {
            $_logged_in = true;
            if (!$_has_role_stamp) $_SESSION['auth_role'] = 'student';
        }
    }
}

if (!$_logged_in) {
    $base = defined('BASE_URL') ? BASE_URL : '';
    $login_map = [
        'admin'   => 'admin_login.php',
        'faculty' => 'faculty_login.php',
        'student' => 'student_login.php',
    ];
    $login_page = $login_map[$_required] ?? 'index.php';
    header('Location: ' . $base . $login_page . '?auth=required&role=' . urlencode($_required));
    exit();
}
