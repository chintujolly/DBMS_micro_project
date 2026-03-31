<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';
$active_page = 'profile';

$user_id  = (int)($_SESSION['admin_user_id'] ?? 0);
$username = $_SESSION['admin_username'] ?? 'Admin';
$role     = $_SESSION['admin_role']     ?? 'admin';

// Safe query — only columns guaranteed to exist in ALL versions of the DB.
// `created_at` is added safely via ALTER in setup_database.sql;
// we handle its possible absence here too.
$user = null;
if ($user_id) {
    try {
        $stmt = $conn->prepare("SELECT user_id, username, role, created_at FROM users WHERE user_id = ?");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        // `created_at` column missing on old DB — fall back to safe query
        $stmt = $conn->prepare("SELECT user_id, username, role FROM users WHERE user_id = ?");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// System stats for the info panel
$total_students  = $conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c']  ?? 0;
$total_faculty   = $conn->query("SELECT COUNT(*) c FROM faculty")->fetch_assoc()['c']   ?? 0;
$total_courses   = $conn->query("SELECT COUNT(*) c FROM courses")->fetch_assoc()['c']   ?? 0;
$total_depts     = $conn->query("SELECT COUNT(*) c FROM departments")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Profile — AcadMS</title>
<link rel="stylesheet" href="css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
.profile-hero {
    background: linear-gradient(135deg, #0d1117 0%, #1a2332 100%);
    border-radius: var(--radius-lg);
    padding: 36px 32px;
    display: flex;
    align-items: center;
    gap: 28px;
    margin-bottom: 24px;
    border: 1px solid rgba(99,179,237,0.15);
}
.profile-avatar-lg {
    width: 96px; height: 96px;
    background: linear-gradient(135deg, #2b6cb0, #38b2ac);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 2.6rem; color: #fff;
    flex-shrink: 0;
    box-shadow: 0 0 0 5px rgba(99,179,237,0.18);
}
.profile-hero-info h2 {
    font-family: 'Syne', sans-serif;
    font-size: 1.6rem; font-weight: 800;
    color: #fff; margin-bottom: 4px;
}
.profile-hero-info p { color: rgba(255,255,255,0.45); font-size: 0.88rem; margin-bottom: 10px; }
.role-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(99,179,237,0.15); border: 1px solid rgba(99,179,237,0.3);
    color: #63b3ed; border-radius: 20px; padding: 5px 16px;
    font-size: 0.75rem; font-weight: 700; letter-spacing: 0.07em;
    text-transform: uppercase;
}
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
.info-row {
    display: flex; gap: 16px; padding: 14px 0;
    border-bottom: 1px solid var(--border); align-items: flex-start;
}
.info-row:last-child { border-bottom: none; }
.info-label {
    font-size: 0.73rem; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: 0.07em; min-width: 150px; flex-shrink: 0;
}
.info-val { font-size: 0.9rem; color: var(--text-primary); font-weight: 500; }
.system-stat-grid {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 12px; margin-top: 4px;
}
.sys-stat {
    background: rgba(255,255,255,0.04); border: 1px solid var(--border);
    border-radius: 12px; padding: 14px 16px; text-align: center;
}
.sys-stat-val {
    font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800;
    color: #63b3ed; line-height: 1;
}
.sys-stat-lbl { font-size: 0.72rem; color: var(--text-muted); margin-top: 4px; }
</style>
</head>
<body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'includes/sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <span class="topbar-title">Admin Profile</span>
            <span class="topbar-breadcrumb">
                <a href="dashboard.php" style="color:inherit;text-decoration:none;">Dashboard</a>
                &rsaquo; My Profile
            </span>
        </div>
        <div class="topbar-right">
            <a href="dashboard.php" class="btn btn-outline btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <div class="page-body">
        <div class="page-header">
            <h1>My Profile</h1>
            <p>Administrator account information and system overview.</p>
        </div>

        <!-- Hero card -->
        <div class="profile-hero">
            <div class="profile-avatar-lg"><i class="bi bi-shield-fill"></i></div>
            <div class="profile-hero-info">
                <h2><?php echo htmlspecialchars(ucfirst($username)); ?></h2>
                <p>System Administrator &nbsp;&bull;&nbsp; AcadMS Academic Portal</p>
                <div class="role-pill">
                    <i class="bi bi-shield-check-fill"></i>
                    <?php echo htmlspecialchars(ucfirst($role)); ?> Access
                </div>
            </div>
        </div>

        <!-- Account Information -->
        <div class="content-card" style="max-width:680px; margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-person-fill"></i> Account Information
                </div>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <div class="info-label">Username</div>
                    <div class="info-val">
                        <code style="color:var(--accent); font-size:0.95rem;">
                            <?php echo htmlspecialchars($username); ?>
                        </code>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-val" style="color:var(--text-muted);">
                        Not configured &nbsp;
                        <span style="font-size:0.75rem;color:var(--text-muted);">(contact IT to set up email)</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Role</div>
                    <div class="info-val">
                        <span class="badge badge-blue">
                            <i class="bi bi-shield-fill"></i>
                            <?php echo htmlspecialchars(ucfirst($role)); ?>
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">User ID</div>
                    <div class="info-val" style="color:var(--text-muted);">#<?php echo $user_id; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Account Created</div>
                    <div class="info-val">
                        <?php
                        if (!empty($user['created_at'])) {
                            echo date('d M Y, h:i A', strtotime($user['created_at']));
                        } else {
                            echo '<span style="color:var(--text-muted);">—</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Portal Access</div>
                    <div class="info-val">
                        <span class="badge badge-green">
                            <i class="bi bi-check-circle-fill"></i> Full Admin Access
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Session Status</div>
                    <div class="info-val">
                        <span class="badge badge-teal">
                            <i class="bi bi-circle-fill" style="font-size:0.45rem"></i> Active
                        </span>
                    </div>
                </div>

                <div class="alert alert-info" style="margin-top:20px; margin-bottom:0;">
                    <i class="bi bi-info-circle-fill"></i>
                    To change your password or update account details, contact the system administrator.
                </div>
            </div>
        </div>

        <!-- System Overview (read-only stats) -->
        <div class="content-card" style="max-width:680px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-bar-chart-fill"></i> System Overview
                </div>
                <a href="dashboard.php" class="btn btn-ghost btn-sm">
                    Full Dashboard <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="system-stat-grid">
                    <div class="sys-stat">
                        <div class="sys-stat-val"><?php echo $total_students; ?></div>
                        <div class="sys-stat-lbl">Students</div>
                    </div>
                    <div class="sys-stat">
                        <div class="sys-stat-val" style="color:#d69e2e;"><?php echo $total_faculty; ?></div>
                        <div class="sys-stat-lbl">Faculty</div>
                    </div>
                    <div class="sys-stat">
                        <div class="sys-stat-val" style="color:#4fd1c5;"><?php echo $total_courses; ?></div>
                        <div class="sys-stat-lbl">Courses</div>
                    </div>
                    <div class="sys-stat">
                        <div class="sys-stat-val" style="color:#68d391;"><?php echo $total_depts; ?></div>
                        <div class="sys-stat-lbl">Departments</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php include 'includes/footer.php'; ?>
</main>
</div>
<script src="js/app.js"></script>
</body>
</html>
