<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Redirect already-logged-in users
if (!empty($_SESSION['admin_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'admin')     { header('Location: dashboard.php'); exit(); }
if (!empty($_SESSION['faculty_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'faculty') { header('Location: faculty/dashboard.php'); exit(); }
if (!empty($_SESSION['student_logged_in']) && ($_SESSION['auth_role'] ?? '') === 'student') { header('Location: student/dashboard.php'); exit(); }

$show_login = $_GET['role'] ?? '';
$auth_error = isset($_GET['auth']) ? 'Session expired. Please login again.' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AcadMS — Academic Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/landing.css">
<style>
/* Extra landing-page styles for role selection */
.role-section { display:flex; flex-direction:column; align-items:center; gap:16px; margin-top:16px; }
.role-cards { display:flex; gap:16px; flex-wrap:wrap; justify-content:center; }
.role-card {
    background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);
    border-radius:18px; padding:28px 32px; text-align:center; cursor:pointer;
    transition:all 0.2s; min-width:150px; color:#fff; text-decoration:none;
    display:flex; flex-direction:column; align-items:center; gap:10px;
}
.role-card:hover { transform:translateY(-4px); border-color:rgba(99,179,237,0.5); background:rgba(99,179,237,0.08); }
.role-card.admin-card:hover { border-color:rgba(56,178,172,0.6); background:rgba(56,178,172,0.08); }
.role-card.faculty-card:hover { border-color:rgba(214,158,46,0.6); background:rgba(214,158,46,0.08); }
.role-icon { font-size:2.2rem; }
.role-title { font-family:'Syne',sans-serif; font-size:1rem; font-weight:700; }
.role-desc { font-size:0.78rem; color:rgba(255,255,255,0.45); }
.section-heading {
    font-family:'Syne',sans-serif; font-size:1.2rem; font-weight:700;
    color:rgba(255,255,255,0.85); text-align:center; margin-bottom:4px;
}
.section-sub { font-size:0.85rem; color:rgba(255,255,255,0.38); text-align:center; margin-bottom:18px; }


    background:#141b24; border:1px solid rgba(255,255,255,0.12); border-radius:20px;
    padding:36px 40px; width:100%; max-width:420px; position:relative;
}

</style>
</head>
<body>
<div class="glow glow-1"></div>
<div class="glow glow-2"></div>

<!-- NAV -->
<nav class="land-nav">
    <div class="land-logo">
        <div class="logo-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <span class="logo-text">AcadMS</span>
    </div>
    <div style="font-size:0.75rem;color:rgba(255,255,255,0.3);">Academic Management System &nbsp;&bull;&nbsp; 2026</div>
</nav>

<!-- HERO -->
<section class="hero" style="padding-bottom:0;">
    <div class="hero-tag"><i class="bi bi-stars"></i> University ERP Portal</div>
    <h1>AcadMS &mdash; <span class="hl">Academic Management System</span></h1>
    <p style="max-width:560px;margin:0 auto 32px;">
        This portal allows administrators, faculty, and students to manage academic data,
        track performance, and access institutional resources — all in one place.
    </p>

    <!-- ROLE SELECTION -->
    <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:24px;padding:32px 40px;max-width:640px;margin:0 auto 16px;">
        <div class="section-heading">Who are you?</div>
        <div class="section-sub">Select your role to access the portal</div>
        <div class="role-cards">
            <a class="role-card admin-card" href="admin_login.php">
                <div class="role-icon" style="color:#63b3ed;"><i class="bi bi-shield-fill"></i></div>
                <div class="role-title">Admin</div>
                <div class="role-desc">Full system access</div>
            </a>
            <a class="role-card faculty-card" href="faculty_login.php">
                <div class="role-icon" style="color:#f6c957;"><i class="bi bi-person-badge-fill"></i></div>
                <div class="role-title">Faculty</div>
                <div class="role-desc">Courses &amp; marks</div>
            </a>
            <a class="role-card" href="student_login.php">
                <div class="role-icon" style="color:#4fd1c5;"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="role-title">Student</div>
                <div class="role-desc">View grades &amp; attendance</div>
            </a>
        </div>
    </div>
</section>
<section class="features" style="margin-top:40px;">
    <div class="feature-card d1">
        <div class="feature-icon"><i class="bi bi-person-plus-fill"></i></div>
        <div class="feature-title">Student Management</div>
        <div class="feature-desc">Register, update, and manage student records with full CRUD operations.</div>
    </div>
    <div class="feature-card d2">
        <div class="feature-icon"><i class="bi bi-calendar-check-fill"></i></div>
        <div class="feature-title">Attendance Tracking</div>
        <div class="feature-desc">Mark and monitor student attendance per course with visual analytics.</div>
    </div>
    <div class="feature-card d3">
        <div class="feature-icon"><i class="bi bi-pencil-square"></i></div>
        <div class="feature-title">Marks &amp; Grades</div>
        <div class="feature-desc">Enter exam marks and auto-calculate grade letters and grade points.</div>
    </div>
    <div class="feature-card d4">
        <div class="feature-icon"><i class="bi bi-bar-chart-line-fill"></i></div>
        <div class="feature-title">Analytics &amp; Reports</div>
        <div class="feature-desc">Visual dashboards for performance, attendance, and course statistics.</div>
    </div>
</section>

<footer class="land-footer">
    &copy; 2026 AcadMS &mdash; Academic Management System &nbsp;&bull;&nbsp; DBMS Project
</footer>

<script src="js/landing.js"></script>
</body>
</html>
