<?php
define('BASE_URL', '../');
$required_role = 'student';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$stu_active = 'profile';

$stu_id = (int)($_SESSION['student_id'] ?? 0);

// Student record with department
$stu = $conn->query(
    "SELECT s.*, d.dept_name
     FROM students s
     LEFT JOIN departments d ON s.dept_id = d.dept_id
     WHERE s.student_id = $stu_id"
)->fetch_assoc();

// Enrolled courses with grade if available
$enrolled_q = $conn->query(
    "SELECT c.course_name, c.course_code, c.credits,
            g.marks, g.grade_letter, g.grade_point
     FROM registrations r
     JOIN courses c ON r.course_id = c.course_id
     LEFT JOIN grades g ON r.reg_id = g.reg_id
     WHERE r.student_id = $stu_id
     ORDER BY c.course_name"
);
$enrolled = [];
while ($row = $enrolled_q->fetch_assoc()) $enrolled[] = $row;
$course_cnt = count($enrolled);

// Attendance summary per course
$att_q = $conn->query(
    "SELECT c.course_name, c.course_code,
            COUNT(*) AS total,
            SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) AS attended
     FROM attendance a
     JOIN courses c ON a.course_id = c.course_id
     WHERE a.student_id = $stu_id
     GROUP BY c.course_id, c.course_name, c.course_code
     ORDER BY c.course_name"
);
$att_data = [];
while ($row = $att_q->fetch_assoc()) {
    $row['pct'] = $row['total'] > 0 ? round($row['attended'] * 100 / $row['total'], 1) : 0;
    $att_data[] = $row;
}

// Overall attendance
$att_overall = $conn->query(
    "SELECT COUNT(*) total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) attended
     FROM attendance WHERE student_id = $stu_id"
)->fetch_assoc();
$att_pct = ($att_overall['total'] > 0)
    ? round($att_overall['attended'] * 100 / $att_overall['total'], 1)
    : 0;

// GPA
$gpa_row = $conn->query(
    "SELECT ROUND(AVG(g.grade_point), 2) gpa
     FROM registrations r
     JOIN grades g ON r.reg_id = g.reg_id
     WHERE r.student_id = $stu_id"
)->fetch_assoc();
$gpa = $gpa_row['gpa'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root { --nav-active-txt: #38b2ac; --nav-active-bg: rgba(56,178,172,0.12); }
.sidebar .brand-logo { background: linear-gradient(135deg, #285e61, #38b2ac); }
.profile-hero {
    background: linear-gradient(135deg, #001a1a 0%, #003333 100%);
    border-radius: var(--radius-lg);
    padding: 36px 32px;
    display: flex; align-items: center; gap: 28px;
    margin-bottom: 24px;
    border: 1px solid rgba(56,178,172,0.2);
}
.profile-avatar-lg {
    width: 96px; height: 96px;
    background: linear-gradient(135deg, #285e61, #38b2ac);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 2.6rem; color: #fff; flex-shrink: 0;
    box-shadow: 0 0 0 5px rgba(56,178,172,0.18);
}
.profile-hero-info h2 {
    font-family: 'Syne', sans-serif; font-size: 1.6rem; font-weight: 800;
    color: #fff; margin-bottom: 4px;
}
.profile-hero-info p  { color: rgba(255,255,255,0.45); font-size: 0.88rem; margin-bottom: 10px; }
.role-pill {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(56,178,172,0.15); border: 1px solid rgba(56,178,172,0.3);
    color: #4fd1c5; border-radius: 20px; padding: 5px 16px;
    font-size: 0.75rem; font-weight: 700; letter-spacing: 0.07em; text-transform: uppercase;
}
.info-row {
    display: flex; gap: 16px; padding: 13px 0;
    border-bottom: 1px solid var(--border); align-items: flex-start;
}
.info-row:last-child { border-bottom: none; }
.info-label {
    font-size: 0.73rem; font-weight: 700; color: var(--text-muted);
    text-transform: uppercase; letter-spacing: 0.07em; min-width: 160px; flex-shrink: 0;
}
.info-val { font-size: 0.9rem; color: var(--text-primary); font-weight: 500; }
.att-bar-wrap { display: flex; align-items: center; gap: 8px; }
.att-bar-bg {
    flex: 1; height: 7px; background: rgba(255,255,255,0.07);
    border-radius: 4px; max-width: 160px;
}
.att-bar-fill { height: 100%; border-radius: 4px; transition: width 0.5s ease; }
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
            <span class="topbar-title">My Profile</span>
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
            <p>Your academic profile, enrolled courses, and attendance summary.</p>
        </div>

        <!-- Hero -->
        <div class="profile-hero">
            <div class="profile-avatar-lg"><i class="bi bi-mortarboard-fill"></i></div>
            <div class="profile-hero-info">
                <h2><?php echo htmlspecialchars($stu['full_name'] ?? ''); ?></h2>
                <p>
                    <?php echo htmlspecialchars($stu['dept_name'] ?? '—'); ?>
                    &nbsp;&bull;&nbsp;
                    <?php echo htmlspecialchars($stu['reg_number'] ?? ''); ?>
                    &nbsp;&bull;&nbsp; Semester <?php echo $stu['semester'] ?? '—'; ?>
                </p>
                <div class="role-pill">
                    <i class="bi bi-mortarboard-fill"></i> Student
                </div>
            </div>
        </div>

        <!-- Quick stats -->
        <div class="stats-grid" style="max-width:700px; margin-bottom:20px;">
            <div class="stat-card teal delay-1">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-label">Enrolled Courses</div>
                <div class="stat-value" data-count="<?php echo $course_cnt; ?>">0</div>
                <div class="stat-sub">Active registrations</div>
            </div>
            <div class="stat-card indigo delay-2">
                <div class="stat-icon"><i class="bi bi-star-fill"></i></div>
                <div class="stat-label">GPA</div>
                <div class="stat-value"><?php echo $gpa ? number_format($gpa, 2) : '—'; ?></div>
                <div class="stat-sub">Cumulative grade point</div>
            </div>
            <div class="stat-card <?php echo $att_pct >= 75 ? 'green' : ($att_pct >= 60 ? 'amber' : 'rose'); ?> delay-3">
                <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
                <div class="stat-label">Overall Attendance</div>
                <div class="stat-value"><?php echo $att_pct; ?>%</div>
                <div class="stat-sub">
                    <?php if ($att_pct < 75): ?>
                        <span style="color:#fc8181;">⚠ Below 75% minimum</span>
                    <?php else: ?>
                        Within required range
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Personal Information -->
        <div class="content-card" style="max-width:680px; margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-person-fill"></i> Personal Information
                </div>
            </div>
            <div class="card-body">
                <?php
                $fields = [
                    ['Registration Number', '<code style="color:var(--accent)">'.htmlspecialchars($stu['reg_number']??'—').'</code>'],
                    ['Full Name',     htmlspecialchars($stu['full_name']   ?? '—')],
                    ['Email',         htmlspecialchars($stu['email']       ?? '—')],
                    ['Phone',         htmlspecialchars($stu['phone']       ?? '—')],
                    ['Department',    '<span class="badge badge-teal">'.htmlspecialchars($stu['dept_name']??'—').'</span>'],
                    ['Join Year',     htmlspecialchars($stu['join_year']   ?? '—')],
                    ['Semester',      htmlspecialchars($stu['semester']    ?? '—')],
                    ['Gender',        htmlspecialchars($stu['gender']      ?? '—')],
                ];
                foreach ($fields as [$lbl, $val]): ?>
                <div class="info-row">
                    <div class="info-label"><?php echo $lbl; ?></div>
                    <div class="info-val"><?php echo $val; ?></div>
                </div>
                <?php endforeach; ?>
                <div class="alert alert-info" style="margin-top:16px; margin-bottom:0;">
                    <i class="bi bi-info-circle-fill"></i>
                    To update your profile details, please contact the admin office.
                </div>
            </div>
        </div>

        <!-- Enrolled Courses -->
        <div class="content-card" style="max-width:680px; margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-book-fill"></i> Enrolled Courses
                </div>
                <a href="my_courses.php" class="btn btn-ghost btn-sm">
                    Full View <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                <?php if ($enrolled): ?>
                <div class="table-wrap" style="margin:-4px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Code</th>
                                <th>Credits</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($enrolled as $c): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($c['course_name']); ?></strong></td>
                            <td><code style="font-size:0.78rem;color:var(--accent)"><?php echo htmlspecialchars($c['course_code']??''); ?></code></td>
                            <td><?php echo (int)$c['credits']; ?> cr</td>
                            <td>
                                <?php if ($c['grade_letter']): ?>
                                    <span class="badge badge-blue"><?php echo htmlspecialchars($c['grade_letter']); ?></span>
                                    <small style="color:var(--text-muted)"> (<?php echo $c['marks']; ?>/100)</small>
                                <?php else: ?>
                                    <span style="color:var(--text-muted); font-size:0.8rem;">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-book"></i>
                    <p>Not registered in any courses yet.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Attendance Summary -->
        <div class="content-card" style="max-width:680px;">
            <div class="card-header">
                <div class="card-header-title">
                    <i class="bi bi-calendar-check-fill"></i> Attendance Summary
                </div>
                <a href="attendance.php" class="btn btn-ghost btn-sm">
                    Full Report <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body">
                <?php if ($att_data): ?>
                <div class="table-wrap" style="margin:-4px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Attended</th>
                                <th>Total</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($att_data as $a): ?>
                        <?php $color = $a['pct'] >= 75 ? '#68d391' : ($a['pct'] >= 60 ? '#d69e2e' : '#fc8181'); ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($a['course_name']); ?></strong>
                                <br><code style="font-size:0.72rem;color:var(--text-muted)"><?php echo htmlspecialchars($a['course_code']??''); ?></code>
                            </td>
                            <td><?php echo $a['attended']; ?></td>
                            <td><?php echo $a['total']; ?></td>
                            <td>
                                <div class="att-bar-wrap">
                                    <div class="att-bar-bg">
                                        <div class="att-bar-fill"
                                             style="width:<?php echo $a['pct']; ?>%;background:<?php echo $color; ?>;"></div>
                                    </div>
                                    <strong style="color:<?php echo $color; ?>; font-size:0.85rem; min-width:40px;">
                                        <?php echo $a['pct']; ?>%
                                    </strong>
                                    <?php if ($a['pct'] < 75): ?>
                                        <i class="bi bi-exclamation-triangle-fill" style="color:#fc8181; font-size:0.8rem;" title="Below 75%"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-calendar"></i>
                    <p>No attendance records yet.</p>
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
