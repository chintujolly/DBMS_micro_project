<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'admin') { header('Location: dashboard.php'); exit(); }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$username || !$password) {
        $error = 'Please enter both username and password.';
    } else {
        require_once 'database/connect.php';
        require_once 'includes/audit.php';
        $stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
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
                header('Location: dashboard.php');
                exit();
            }
        }
        $error = 'Invalid username or password.';
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — AcadMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/landing.css">
<style>
.login-page {
    min-height: 100vh; display: flex; align-items: center;
    justify-content: center; padding: 24px; position: relative; z-index: 1;
}
.login-box {
    background: #141b24; border: 1px solid rgba(255,255,255,0.10);
    border-radius: 22px; padding: 44px 40px; width: 100%; max-width: 420px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.5);
    animation: fadeUp 0.35s ease both;
}
@keyframes fadeUp { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
.login-icon {
    width: 64px; height: 64px; border-radius: 18px;
    background: rgba(49,130,206,0.15); border: 1px solid rgba(49,130,206,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; color: #63b3ed; margin: 0 auto 20px;
}
.login-box h2 {
    font-family: 'Syne', sans-serif; font-size: 1.45rem; font-weight: 800;
    color: #fff; text-align: center; margin-bottom: 6px; letter-spacing: -0.02em;
}
.login-sub { font-size: 0.83rem; color: rgba(255,255,255,0.35); text-align: center; margin-bottom: 28px; }
.login-error {
    background: rgba(229,62,62,0.12); border: 1px solid rgba(229,62,62,0.3);
    border-radius: 10px; color: #fc8181; font-size: 0.82rem;
    padding: 11px 14px; margin-bottom: 18px;
    display: flex; align-items: center; gap: 8px;
}
.login-label {
    display: block; font-size: 0.74rem; font-weight: 600;
    color: rgba(255,255,255,0.45); margin-bottom: 7px; letter-spacing: 0.05em;
    text-transform: uppercase;
}
.login-input {
    width: 100%; background: rgba(255,255,255,0.06);
    border: 1.5px solid rgba(255,255,255,0.10); border-radius: 10px;
    color: #fff; padding: 12px 14px; font-size: 0.9rem; outline: none;
    margin-bottom: 16px; transition: border-color 0.18s; font-family: inherit;
}
.login-input:focus { border-color: rgba(99,179,237,0.5); background: rgba(255,255,255,0.08); }
.login-input::placeholder { color: rgba(255,255,255,0.2); }
.login-btn {
    width: 100%; padding: 13px; border-radius: 11px; border: none;
    background: linear-gradient(135deg, #2b6cb0, #3182ce); color: #fff;
    font-size: 0.92rem; font-weight: 700; cursor: pointer;
    transition: all 0.18s; display: flex; align-items: center; justify-content: center;
    gap: 8px; font-family: inherit; margin-top: 4px;
}
.login-btn:hover { transform: translateY(-1px); opacity: 0.92; }
.login-hint { font-size: 0.72rem; color: rgba(255,255,255,0.2); text-align: center; margin-top: 14px; }
.back-link {
    display: flex; align-items: center; justify-content: center; gap: 6px;
    margin-top: 20px; font-size: 0.8rem; color: rgba(255,255,255,0.3);
    text-decoration: none; transition: color 0.15s;
}
.back-link:hover { color: rgba(255,255,255,0.6); }
</style>
</head>
<body>
<div class="glow glow-1"></div>
<div class="glow glow-2"></div>

<nav class="land-nav">
    <a href="index.php" class="land-logo" style="text-decoration:none;">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <span class="logo-text">AcadMS</span>
    </a>
    <div style="font-size:0.75rem;color:rgba(255,255,255,0.3);">Admin Portal</div>
</nav>

<div class="login-page">
    <div class="login-box">
        <div class="login-icon"><i class="bi bi-shield-fill"></i></div>
        <h2>Admin Login</h2>
        <p class="login-sub">Sign in to access the administrator dashboard</p>

        <?php if ($error): ?>
        <div class="login-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="admin_login.php">
            <label class="login-label">Username</label>
            <input type="text" name="username" class="login-input"
                   placeholder="Enter your username" required autocomplete="username"
                   value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">

            <label class="login-label">Password</label>
            <input type="password" name="password" class="login-input"
                   placeholder="Enter your password" required autocomplete="current-password">

            <button type="submit" class="login-btn">
                <i class="bi bi-shield-lock-fill"></i> Sign In as Admin
            </button>
        </form>

        <p class="login-hint">Default credentials: admin / admin123</p>
        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Back to role selection
        </a>
    </div>
</div>
</body>
</html>
