<?php
define('BASE_URL', '../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$fac_active = 'profile';

$fac_id    = (int)($_SESSION['faculty_id']   ?? 0);
$fac_name  = $_SESSION['faculty_name']  ?? 'Faculty';
$fac_code  = $_SESSION['faculty_code']  ?? '';
$fac_email = $_SESSION['faculty_email'] ?? '';

// Full faculty record with department
$fac = null;
if ($fac_id) {
    try {
        $stmt = $conn->prepare(
            "SELECT f.faculty_id, f.faculty_code, f.full_name, f.email, f.phone,
                    f.dept_id, f.created_at, d.dept_name
             FROM faculty f
             LEFT JOIN departments d ON f.dept_id = d.dept_id
             WHERE f.faculty_id = ?"
        );
        $stmt->bind_param('i', $fac_id);
        $stmt->execute();
        $fac = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        // created_at missing on old DB — fallback without it
        $stmt = $conn->prepare(
            "SELECT f.faculty_id, f.faculty_code, f.full_name, f.email, f.phone,
                    f.dept_id, d.dept_name
             FROM faculty f
             LEFT JOIN departments d ON f.dept_id = d.dept_id
             WHERE f.faculty_id = ?"
        );
        $stmt->bind_param('i', $fac_id);
        $stmt->execute();
        $fac = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

// Courses taught — full list with enrolment counts
$courses_q = $conn->query(
    "SELECT c.course_id, c.course_name, c.course_code, c.credits,
            (SELECT COUNT(*) FROM registrations r WHERE r.course_id = c.course_id) AS enrolled
     FROM faculty_courses fc
     JOIN courses c ON fc.course_id = c.course_id
     WHERE fc.faculty_id = $fac_id
     ORDER BY c.course_name"
);
$courses_taught = [];
while ($row = $courses_q->fetch_assoc()) $courses_taught[] = $row;
$course_cnt = count($courses_taught);

// Attendance stats across my courses
$ci_list = implode(',', array_map('intval', array_column($courses_taught, 'course_id') ?: [0]));
$att_row = $conn->query(
    "SELECT COUNT(*) total,
            SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) attended
     FROM attendance WHERE course_id IN ($ci_list)"
)->fetch_assoc();
$att_total   = (int)($att_row['total']   ?? 0);
$att_present = (int)($att_row['attended'] ?? 0);
$att_pct     = $att_total > 0 ? round($att_present * 100 / $att_total, 1) : 0;

// Total students across my courses
$stu_cnt = $conn->query(
    "SELECT COUNT(DISTINCT r.student_id) c FROM registrations r WHERE r.course_id IN ($ci_list)"
)->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faculty Profile — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root { --nav-active-txt: #d69e2e; --nav-active-bg: rgba(214,158,46,0.12); }
.sidebar .brand-logo { background: linear-gradient(135deg, #975a16, #d69e2e); }
.profile-hero {
    background: linear-gradient(135deg, #1a1200 0%, #2d1f00 100%);
    border-radius: var(--radius-lg);
    padding: 36px 32px;
    display: flex; align-items: center; gap: 28px;
    margin-bottom: 24px;
    border: 1px solid rgba(214,158,46,0.2);
}
.profile-avatar-lg {
    width: 96px; height: 96px;
    background: linear-gradient(135deg, #975a16, #d69e2e);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 2.6rem; color: #fff; flex-shrink: 0;
    box-shadow: 0 0 0 5px rgba(214,158,46,0.18);
}
.profile-hero-info h2 {
    font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800;
    color: #fff; margin-bottom: 4px;
}
.profile-hero-info p  { color: rgba(255,255,255,0.45); font-size: 0.88rem; margin-bottom: 10px; }
.role-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(214,158,46,0.15); border: 1px solid rgba(214,158,46,0.3);
    color: #f6c957; border-radius: 20px; padding: 5px 16px;
    font-size: 0.75rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase;
}
.info-row {
    display: flex; gap: 16px; padding: 14px 0;
    border-bottom: 1px solid var(--border); align-items: flex-start;
}
.info-row:last-child { border-bottom: none; }
.info-label {
    font-size: 0.73rem; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: 0.07em; min-width: 160px; flex-shrink: 0;
}
.info-val { font-size: 0.9rem; color: var(--text-primary); font-weight: 500; }
.course-chip {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(214,158,46,0.1); border: 1px solid rgba(214,158,46,0.25);
    border-radius: 8px; padding: 5px 10px; font-size: 0.78rem;
    color: rgba(255,255,255,0.8); margin: 3px 2px;
}
.course-chip code { color: #f6c957; font-size: 0.72rem; }
</style>
</head>
<body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <span class="topbar-title">Faculty Profile</span>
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
            <p>Your faculty account details, department, and teaching assignments.</p>
        </div>

        <!-- Hero -->
        <div class="profile-hero">
            <div class="profile-avatar-lg"><i class="bi bi-person-badge-fill"></i></div>
            <div class="profile-hero-info">
                <h2><?php echo htmlspecialchars($fac['full_name'] ?? $fac_name); ?></h2>
                <p>
                    <?php echo htmlspecialchars($fac['dept_name'] ?? 'Faculty Member'); ?>
                    &nbsp;&bull;&nbsp;
                    <?php echo htmlspecialchars($fac['faculty_code'] ?? $fac_code); ?>
                </p>
                <div class="role-pill">
                    <i class="bi bi-person-badge-fill"></i> Faculty Member
                </div>
            </div>
        </div>

        <!-- Quick stats row -->
        <div class="stats-grid" style="max-width:700px; margin-bottom:20px;">
            <div class="stat-card amber delay-1">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-label">Courses Teaching</div>
                <div class="stat-value" data-count="<?php echo $course_cnt; ?>">0</div>
                <div class="stat-sub">Assigned this term</div>
            </div>
            <div class="stat-card blue delay-2">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-label">Total Students</div>
                <div class="stat-value" data-count="<?php echo $stu_cnt; ?>">0</div>
                <div class="stat-sub">Across all courses</div>
            </div>
            <div class="stat-card <?php echo $att_pct>=75?'green':($att_pct>=60?'amber':'rose'); ?> delay-3">
                <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
                <div class="stat-label">Class Attendance</div>
                <div class="stat-value"><?php echo $att_pct; ?>%</div>
                <div class="stat-sub">Overall attendance rate</div>
            </div>
        </div>

        <!-- Personal Info -->
        <div class="content-card" style="max-width:680px; margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-person-badge-fill"></i> Personal Information
                </div>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <div class="info-label">Full Name</div>
                    <div class="info-val"><?php echo htmlspecialchars($fac['full_name'] ?? $fac_name); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Faculty Code</div>
                    <div class="info-val">
                        <code style="color:var(--accent)">
                            <?php echo htmlspecialchars($fac['faculty_code'] ?? $fac_code); ?>
                        </code>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-val">
                        <?php echo htmlspecialchars($fac['email'] ?? $fac_email ?: '—'); ?>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone</div>
                    <div class="info-val">
                        <?php echo htmlspecialchars($fac['phone'] ?? '—'); ?>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Department</div>
                    <div class="info-val">
                        <span class="badge badge-teal">
                            <?php echo htmlspecialchars($fac['dept_name'] ?? '—'); ?>
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Role</div>
                    <div class="info-val">
                        <span class="badge badge-amber">Faculty</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Account Created</div>
                    <div class="info-val">
                        <?php
                        if (!empty($fac['created_at'])) {
                            echo date('d M Y, h:i A', strtotime($fac['created_at']));
                        } else {
                            echo '<span style="color:var(--text-muted);">—</span>';
                        }
                        ?>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Session Status</div>
                    <div class="info-val">
                        <span class="badge badge-green">
                            <i class="bi bi-circle-fill" style="font-size:0.45rem"></i> Active
                        </span>
                    </div>
                </div>

                <div class="alert alert-info" style="margin-top:20px; margin-bottom:0;">
                    <i class="bi bi-info-circle-fill"></i>
                    To update your profile details, please contact the admin office.
                </div>
            </div>
        </div>

        <!-- Courses Taught -->
        <div class="content-card" style="max-width:680px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-book-fill"></i> Courses Taught
                </div>
                <a href="my_courses.php" class="btn btn-ghost btn-sm">
                    Full View <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                <?php if ($courses_taught): ?>
                <div class="table-wrap" style="margin:-4px -4px 0;">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Course Name</th>
                                <th>Code</th>
                                <th>Credits</th>
                                <th>Students Enrolled</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($courses_taught as $i => $c): ?>
                        <tr>
                            <td><span class="badge badge-amber"><?php echo $i + 1; ?></span></td>
                            <td><strong><?php echo htmlspecialchars($c['course_name']); ?></strong></td>
                            <td>
                                <code style="color:var(--accent); font-size:0.8rem">
                                    <?php echo htmlspecialchars($c['course_code'] ?? '—'); ?>
                                </code>
                            </td>
                            <td><?php echo (int)$c['credits']; ?> cr</td>
                            <td>
                                <span class="badge badge-teal">
                                    <?php echo (int)$c['enrolled']; ?> students
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-book"></i>
                    <p>No courses assigned yet.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body>
</html>
