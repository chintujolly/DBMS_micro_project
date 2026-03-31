<?php
define('BASE_URL','../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$fac_active = 'dashboard';
$fac_id = (int)$_SESSION['faculty_id'];

// Faculty's courses
$courses_q = $conn->query("SELECT c.course_id,c.course_name,c.course_code,c.credits,
    (SELECT COUNT(*) FROM registrations r WHERE r.course_id=c.course_id) AS enrolled
    FROM faculty_courses fc JOIN courses c ON fc.course_id=c.course_id
    WHERE fc.faculty_id=$fac_id");
$my_courses = [];
while ($r = $courses_q->fetch_assoc()) $my_courses[] = $r;

$total_courses = count($my_courses);
$course_ids = array_column($my_courses,'course_id');
$ci_list = implode(',', array_map('intval', $course_ids ?: [0]));

// Total students across my courses
$stu_cnt = $conn->query("SELECT COUNT(DISTINCT r.student_id) c FROM registrations r WHERE r.course_id IN ($ci_list)")->fetch_assoc()['c'] ?? 0;

// Pending grades (registered but no grade)
$pending = $conn->query("SELECT COUNT(*) c FROM registrations r LEFT JOIN grades g ON r.reg_id=g.reg_id WHERE r.course_id IN ($ci_list) AND g.grade_id IS NULL")->fetch_assoc()['c'] ?? 0;

// Avg marks in my courses
$avg_row = $conn->query("SELECT ROUND(AVG(g.marks),1) a FROM grades g JOIN registrations r ON g.reg_id=r.reg_id WHERE r.course_id IN ($ci_list)")->fetch_assoc();
$avg_marks = $avg_row['a'] ?? 0;

// Recent activity
$recent_q = $conn->query("SELECT action,log_time FROM audit_log ORDER BY log_id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Faculty Dashboard — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root { --nav-active-txt:#d69e2e; --nav-active-bg:rgba(214,158,46,0.12); }
.sidebar .brand-logo { background:linear-gradient(135deg,#975a16,#d69e2e); }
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
            <span class="topbar-title">Faculty Dashboard</span>
            <span class="topbar-breadcrumb">Home &rsaquo; Overview</span>
        </div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['faculty_name']??'Faculty'); ?></h1>
            <p>Here's an overview of your courses and student performance.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card amber delay-1">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-label">My Courses</div>
                <div class="stat-value" data-count="<?php echo $total_courses;?>">0</div>
                <div class="stat-sub">Assigned courses</div>
            </div>
            <div class="stat-card blue delay-2">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-label">Total Students</div>
                <div class="stat-value" data-count="<?php echo $stu_cnt;?>">0</div>
                <div class="stat-sub">Across all courses</div>
            </div>
            <div class="stat-card rose delay-3">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-label">Pending Grades</div>
                <div class="stat-value" data-count="<?php echo $pending;?>">0</div>
                <div class="stat-sub">Not yet graded</div>
            </div>
            <div class="stat-card teal delay-4">
                <div class="stat-icon"><i class="bi bi-calculator-fill"></i></div>
                <div class="stat-label">Avg Marks</div>
                <div class="stat-value"><?php echo $avg_marks?:'-';?></div>
                <div class="stat-sub">Across my courses</div>
            </div>
        </div>


        <!-- Quick Actions -->
        <div class="content-card" style="margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title"><i class="bi bi-lightning-fill"></i> Quick Actions</div>
            </div>
            <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="my_courses.php"      class="btn btn-primary btn-sm"><i class="bi bi-book-fill"></i> My Courses</a>
                <a href="enter_marks.php"     class="btn btn-outline btn-sm"><i class="bi bi-pencil-square"></i> Enter Marks</a>
                <a href="mark_attendance.php" class="btn btn-outline btn-sm"><i class="bi bi-calendar-check"></i> Mark Attendance</a>
                <a href="student_list.php"    class="btn btn-ghost btn-sm"><i class="bi bi-people"></i> View Students</a>
                <a href="attendance_report.php" class="btn btn-ghost btn-sm"><i class="bi bi-bar-chart-line"></i> Attendance Report</a>
            </div>
        </div>

        <!-- My Courses -->
        <div class="content-card">
            <div class="card-header">
                <div class="card-header-title"><i class="bi bi-book-fill"></i> My Assigned Courses</div>
                <a href="my_courses.php" class="btn btn-ghost btn-sm">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
                <?php if ($my_courses): ?>
                <table>
                    <thead><tr><th>#</th><th>Course</th><th>Code</th><th>Credits</th><th>Enrolled</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php $i=1; foreach ($my_courses as $c): ?>
                    <tr>
                        <td><span class="badge badge-blue"><?php echo $i++;?></span></td>
                        <td><strong><?php echo htmlspecialchars($c['course_name']);?></strong></td>
                        <td><code style="color:var(--accent);font-size:0.8rem"><?php echo htmlspecialchars($c['course_code']??'');?></code></td>
                        <td><?php echo (int)$c['credits'];?> credits</td>
                        <td><span class="badge badge-teal"><?php echo (int)$c['enrolled'];?> students</span></td>
                        <td style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="enter_marks.php?course_id=<?php echo $c['course_id'];?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Marks</a>
                            <a href="mark_attendance.php?course_id=<?php echo $c['course_id'];?>" class="btn btn-ghost btn-sm"><i class="bi bi-calendar-check"></i> Attendance</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="empty-state"><i class="bi bi-book"></i><p>No courses assigned yet.</p></div>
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
