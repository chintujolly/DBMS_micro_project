<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Redirect to role-specific portal — check auth_role to prevent cross-role confusion
if (!empty($_SESSION['admin_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'admin') {
    header('Location: dashboard.php'); exit();
} elseif (!empty($_SESSION['faculty_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'faculty') {
    header('Location: faculty/dashboard.php'); exit();
} elseif (!empty($_SESSION['student_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'student') {
    header('Location: student/dashboard.php'); exit();
} else {
    // No valid session — clear any stale data and redirect to login
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
}
