<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['student_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'student') { header('Location: student/dashboard.php'); exit(); }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = trim($_POST['password']   ?? '');

    if (!$identifier || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        require_once 'database/connect.php';
        $stmt = $conn->prepare(
            "SELECT s.student_id, s.reg_number, s.full_name, s.email, sa.password
             FROM students s
             JOIN student_accounts sa ON s.student_id = sa.student_id
             WHERE s.reg_number = ? OR s.email = ? LIMIT 1"
        );
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows === 1) {
            $stu = $res->fetch_assoc();
            if ($password === $stu['password']) {
                session_regenerate_id(true);
                $_SESSION['student_logged_in'] = true;
                $_SESSION['auth_role']          = 'student';
                $_SESSION['student_id']        = $stu['student_id'];
                $_SESSION['student_name']      = $stu['full_name'];
                $_SESSION['student_regnum']    = $stu['reg_number'];
                $_SESSION['student_email']     = $stu['email'];
                header('Location: student/dashboard.php');
                exit();
            }
        }
        $error = 'Invalid credentials. Check your registration number or email and password.';
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login — AcadMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/landing.css">
<style>
.login-page {
    min-height: 100vh; display: flex; align-items: center;
    justify-content: center; padding: 24px; position: relative; z-index: 1;
}
.login-box {
    background: #141b24; border: 1px solid rgba(56,178,172,0.15);
    border-radius: 22px; padding: 44px 40px; width: 100%; max-width: 420px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.5);
    animation: fadeUp 0.35s ease both;
}
@keyframes fadeUp { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
.login-icon {
    width: 64px; height: 64px; border-radius: 18px;
    background: rgba(56,178,172,0.15); border: 1px solid rgba(56,178,172,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; color: #4fd1c5; margin: 0 auto 20px;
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
.login-input:focus { border-color: rgba(79,209,197,0.5); background: rgba(255,255,255,0.08); }
.login-input::placeholder { color: rgba(255,255,255,0.2); }
.login-btn {
    width: 100%; padding: 13px; border-radius: 11px; border: none;
    background: linear-gradient(135deg, #285e61, #38b2ac); color: #fff;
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
<div class="glow glow-1" style="background:rgba(40,94,97,0.12);"></div>
<div class="glow glow-2"></div>

<nav class="land-nav">
    <a href="index.php" class="land-logo" style="text-decoration:none;">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <span class="logo-text">AcadMS</span>
    </a>
    <div style="font-size:0.75rem;color:rgba(255,255,255,0.3);">Student Portal</div>
</nav>

<div class="login-page">
    <div class="login-box">
        <div class="login-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <h2>Student Login</h2>
        <p class="login-sub">Sign in to view your grades, attendance, and transcript</p>

        <?php if ($error): ?>
        <div class="login-error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="student_login.php">
            <label class="login-label">Registration Number or Email</label>
            <input type="text" name="identifier" class="login-input"
                   placeholder="e.g. REG2024001 or arjun@example.com" required
                   value="<?php echo htmlspecialchars($_POST['identifier'] ?? ''); ?>">

            <label class="login-label">Password</label>
            <input type="password" name="password" class="login-input"
                   placeholder="Enter your password" required autocomplete="current-password">

            <button type="submit" class="login-btn">
                <i class="bi bi-mortarboard-fill"></i> Sign In as Student
            </button>
        </form>

        <p class="login-hint">Default password: student123</p>
        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Back to role selection
        </a>
    </div>
</div>
</body>
</html>
