<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'message'=>'Method not allowed.']); exit(); }

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
if (!$username || !$password) { echo json_encode(['success'=>false,'message'=>'Please fill in all fields.']); exit(); }

require_once 'database/connect.php';
require_once 'includes/audit.php';

$stmt = $conn->prepare("SELECT user_id,username,password,role FROM users WHERE username=?");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if ($password === $user['password']) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['auth_role']        = 'admin';
        $_SESSION['admin_user_id']   = $user['user_id'];
        $_SESSION['admin_username']  = $user['username'];
        $_SESSION['admin_role']      = $user['role'];
        log_action($conn, $user['user_id'], 'Admin logged in', 'users', $user['user_id']);
        echo json_encode(['success'=>true,'redirect'=>'dashboard.php']);
        exit();
    }
}
echo json_encode(['success'=>false,'message'=>'Invalid username or password.']);
$stmt->close();
exit();
