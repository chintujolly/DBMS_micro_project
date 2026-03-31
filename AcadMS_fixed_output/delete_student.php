<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: view_students.php');
    exit();
}

// Prepared statement — prevents SQL injection
$stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

header("Location: view_students.php?deleted=success");
exit();
?>
