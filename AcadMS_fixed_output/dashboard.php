<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';
$active_page = 'dashboard';

$total_students      = $conn->query("SELECT COUNT(*) c FROM students")->fetch_assoc()['c'] ?? 0;
$total_courses       = $conn->query("SELECT COUNT(*) c FROM courses")->fetch_assoc()['c'] ?? 0;
$total_registrations = $conn->query("SELECT COUNT(*) c FROM registrations")->fetch_assoc()['c'] ?? 0;
$total_departments   = $conn->query("SELECT COUNT(*) c FROM departments")->fetch_assoc()['c'] ?? 0;
$avg_row  = $conn->query("SELECT AVG(marks) a FROM grades")->fetch_assoc();
$avg_marks= round($avg_row['a'] ?? 0, 1);
$pass_row = $conn->query("SELECT (SUM(CASE WHEN marks>=40 THEN 1 ELSE 0 END)*100.0/NULLIF(COUNT(*),0)) p FROM grades")->fetch_assoc();
$pass_pct = round($pass_row['p'] ?? 0, 1);

$recent = $conn->query("SELECT s.student_id,s.full_name,s.email,d.dept_name,s.join_year FROM students s LEFT JOIN departments d ON s.dept_id=d.dept_id ORDER BY s.student_id DESC LIMIT 5");

// FIXED: grades→registrations→students (no g.student_id)
$top_students = $conn->query("SELECT s.student_id,s.full_name,s.reg_number,d.dept_name,
    ROUND(AVG(g.marks),1) AS avg_marks, COUNT(g.grade_id) AS subjects
    FROM students s
    JOIN registrations r ON s.student_id=r.student_id
    JOIN grades g        ON r.reg_id=g.reg_id
    LEFT JOIN departments d ON s.dept_id=d.dept_id
    GROUP BY s.student_id,s.full_name,s.reg_number,d.dept_name
    ORDER BY avg_marks DESC LIMIT 5");

// Audit log recent
$recent_log = $conn->query("SELECT action,log_time FROM audit_log ORDER BY log_id DESC LIMIT 5");

// Attendance overview
$att_overall = $conn->query("SELECT COUNT(*) total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) attended FROM attendance")->fetch_assoc();
$att_pct = ($att_overall['total']>0) ? round($att_overall['attended']*100/$att_overall['total'],1) : 0;

// Faculty count
$faculty_cnt = $conn->query("SELECT COUNT(*) c FROM faculty")->fetch_assoc()['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard — AcadMS</title>
<link rel="stylesheet" href="css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'includes/sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <span class="topbar-title">Admin Dashboard</span>
            <span class="topbar-breadcrumb">Home &rsaquo; Overview</span>
        </div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header">
            <h1>Academic Overview</h1>
            <p>System-wide snapshot of students, faculty, courses, and performance metrics.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card blue delay-1"><div class="stat-icon"><i class="bi bi-people-fill"></i></div><div class="stat-label">Total Students</div><div class="stat-value" data-count="<?php echo (int)$total_students;?>">0</div><div class="stat-sub">Enrolled in system</div></div>
            <div class="stat-card teal delay-2"><div class="stat-icon"><i class="bi bi-book-fill"></i></div><div class="stat-label">Total Courses</div><div class="stat-value" data-count="<?php echo (int)$total_courses;?>">0</div><div class="stat-sub">Active courses</div></div>
            <div class="stat-card amber delay-3"><div class="stat-icon"><i class="bi bi-journal-check"></i></div><div class="stat-label">Registrations</div><div class="stat-value" data-count="<?php echo (int)$total_registrations;?>">0</div><div class="stat-sub">Course enrolments</div></div>
            <div class="stat-card green delay-4"><div class="stat-icon"><i class="bi bi-building"></i></div><div class="stat-label">Departments</div><div class="stat-value" data-count="<?php echo (int)$total_departments;?>">0</div><div class="stat-sub">Academic depts</div></div>
            <div class="stat-card indigo delay-5"><div class="stat-icon"><i class="bi bi-calculator-fill"></i></div><div class="stat-label">Avg Marks</div><div class="stat-value"><?php echo $avg_marks;?></div><div class="stat-sub">Across all grades</div></div>
            <div class="stat-card rose delay-6"><div class="stat-icon"><i class="bi bi-patch-check-fill"></i></div><div class="stat-label">Pass Rate</div><div class="stat-value"><?php echo $pass_pct;?>%</div><div class="stat-sub">Marks &ge; 40</div></div>
        </div>

        <!-- Extra info row -->
        <div class="stats-grid" style="margin-bottom:24px;">
            <div class="stat-card amber delay-1"><div class="stat-icon"><i class="bi bi-person-badge-fill"></i></div><div class="stat-label">Faculty</div><div class="stat-value" data-count="<?php echo (int)$faculty_cnt;?>">0</div><div class="stat-sub">Teaching staff</div></div>
            <div class="stat-card <?php echo $att_pct>=75?'green':($att_pct>=60?'amber':'rose');?> delay-2"><div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div><div class="stat-label">Avg Attendance</div><div class="stat-value"><?php echo $att_pct;?>%</div><div class="stat-sub"><a href="admin/attendance_reports.php" style="color:inherit;text-decoration:underline;">View reports</a></div></div>
        </div>

        <!-- Quick actions -->
        <div class="content-card" style="margin-bottom:20px;">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-lightning-fill"></i> Quick Actions</div></div>
            <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="add_student.php"             class="btn btn-primary btn-sm"><i class="bi bi-person-plus-fill"></i> Add Student</a>
                <a href="view_students.php"            class="btn btn-primary btn-sm"><i class="bi bi-people-fill"></i> Manage Students</a>
                <a href="register_course.php"          class="btn btn-outline btn-sm"><i class="bi bi-journal-plus"></i> Manage Courses</a>
                <a href="add_marks.php"                class="btn btn-outline btn-sm"><i class="bi bi-pencil-square"></i> Enter Marks</a>
                <a href="reports.php"                  class="btn btn-outline btn-sm"><i class="bi bi-bar-chart-line"></i> View Reports</a>
                <a href="admin/attendance_reports.php" class="btn btn-ghost btn-sm"><i class="bi bi-calendar-check"></i> Attendance</a>
                <a href="admin/audit_log.php"          class="btn btn-ghost btn-sm"><i class="bi bi-journal-text"></i> Audit Log</a>
            </div>
        </div>

        <div class="charts-grid" style="gap:20px;margin-bottom:20px;">
        <!-- Recent Students -->
        <div class="content-card">
            <div class="card-header">
                <div class="card-header-title"><i class="bi bi-clock-history"></i> Recently Added Students</div>
                <a href="view_students.php" class="btn btn-ghost btn-sm">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
                <?php if(mysqli_num_rows($recent)>0): ?>
                <table><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Department</th><th>Action</th></tr></thead><tbody>
                <?php $i=1; while($row=mysqli_fetch_assoc($recent)): ?>
                <tr>
                    <td><span class="badge badge-blue"><?php echo $i++;?></span></td>
                    <td><strong><?php echo htmlspecialchars($row['full_name']);?></strong></td>
                    <td style="color:var(--text-muted)"><?php echo htmlspecialchars($row['email']);?></td>
                    <td><span class="badge badge-teal"><?php echo htmlspecialchars($row['dept_name']??'—');?></span></td>
                    <td><a href="update_student.php?id=<?php echo $row['student_id'];?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Edit</a></td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-people"></i><p>No students yet. <a href="add_student.php">Add first student.</a></p></div><?php endif;?>
            </div>
        </div>

        <!-- Recent Audit Log -->
        <div class="content-card">
            <div class="card-header">
                <div class="card-header-title"><i class="bi bi-journal-text"></i> Recent Activity</div>
                <a href="admin/audit_log.php" class="btn btn-ghost btn-sm">View All</a>
            </div>
            <div class="table-wrap">
                <?php if($recent_log->num_rows>0): ?>
                <table><thead><tr><th>Action</th><th>Time</th></tr></thead><tbody>
                <?php while($log=$recent_log->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($log['action']);?></td>
                    <td style="color:var(--text-muted);font-size:0.78rem;white-space:nowrap"><?php echo $log['log_time'];?></td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-journal"></i><p>No activity logged yet.</p></div><?php endif;?>
            </div>
        </div>
        </div>

        <!-- Top 5 Performers -->
        <div class="content-card" style="margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title"><i class="bi bi-trophy-fill" style="color:#d69e2e"></i> Top 5 Performing Students</div>
                <a href="reports.php" class="btn btn-ghost btn-sm">Full Report <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-wrap">
                <?php if($top_students && mysqli_num_rows($top_students)>0): ?>
                <table><thead><tr><th>Rank</th><th>Student</th><th>Reg No.</th><th>Dept</th><th>Subjects</th><th>Avg Marks</th></tr></thead><tbody>
                <?php $rank=1; while($row=mysqli_fetch_assoc($top_students)): ?>
                <tr>
                    <td><span class="rank-badge rank-<?php echo $rank<=3?$rank:'other';?>"><?php echo '#'.$rank;?></span></td>
                    <td><strong><?php echo htmlspecialchars($row['full_name']);?></strong></td>
                    <td><span class="badge badge-blue"><?php echo htmlspecialchars($row['reg_number']);?></span></td>
                    <td><span class="badge badge-teal"><?php echo htmlspecialchars($row['dept_name']??'—');?></span></td>
                    <td><?php echo (int)$row['subjects'];?></td>
                    <td><div class="marks-bar-wrap"><div class="marks-bar-bg"><div class="marks-bar-fill" style="width:<?php echo min(100,$row['avg_marks']);?>%"></div></div><strong><?php echo $row['avg_marks'];?></strong></div></td>
                </tr>
                <?php $rank++; endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-trophy"></i><p>No grade data yet. <a href="add_marks.php">Add marks.</a></p></div><?php endif;?>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</main>
</div>
<script src="js/app.js"></script>
</body>
</html>
