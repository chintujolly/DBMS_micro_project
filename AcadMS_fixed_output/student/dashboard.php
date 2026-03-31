<?php
define('BASE_URL','../');
$required_role = 'student';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$stu_active = 'dashboard';
$stu_id = (int)$_SESSION['student_id'];

// Student info
$stu = $conn->query("SELECT s.*,d.dept_name FROM students s LEFT JOIN departments d ON s.dept_id=d.dept_id WHERE s.student_id=$stu_id")->fetch_assoc();

// GPA
$gpa_row = $conn->query("SELECT ROUND(AVG(g.grade_point),2) gpa, COUNT(g.grade_id) cnt FROM registrations r JOIN grades g ON r.reg_id=g.reg_id WHERE r.student_id=$stu_id")->fetch_assoc();
$gpa = $gpa_row['gpa'] ?? 0;
$graded = $gpa_row['cnt'] ?? 0;

// Course count
$course_cnt = $conn->query("SELECT COUNT(*) c FROM registrations WHERE student_id=$stu_id")->fetch_assoc()['c'] ?? 0;

// Attendance overall
$att_row = $conn->query("SELECT COUNT(*) total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) attended FROM attendance WHERE student_id=$stu_id")->fetch_assoc();
$att_pct = ($att_row['total']>0) ? round($att_row['attended']*100/$att_row['total'],1) : 0;

// Recent grades
$recent_grades = $conn->query("SELECT c.course_name,g.marks,g.grade_letter,g.grade_point FROM registrations r JOIN courses c ON r.course_id=c.course_id JOIN grades g ON r.reg_id=g.reg_id WHERE r.student_id=$stu_id ORDER BY g.grade_id DESC LIMIT 5");

// Courses
$my_courses = $conn->query("SELECT c.course_name,c.course_code,c.credits FROM registrations r JOIN courses c ON r.course_id=c.course_id WHERE r.student_id=$stu_id ORDER BY c.course_name");
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Student Dashboard — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--nav-active-txt:#38b2ac;--nav-active-bg:rgba(56,178,172,0.12);}
.sidebar .brand-logo{background:linear-gradient(135deg,#285e61,#38b2ac);}
.att-ring { width:80px;height:80px;position:relative;display:inline-flex;align-items:center;justify-content:center; }
.att-ring svg { position:absolute;inset:0;width:100%;height:100%;transform:rotate(-90deg); }
.att-ring-val { font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;color:var(--text-primary);line-height:1;z-index:1; }
</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">My Dashboard</span><span class="topbar-breadcrumb">Home &rsaquo; Overview</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header">
            <h1>Hello, <?php echo htmlspecialchars($stu['full_name']??'Student');?> 👋</h1>
            <p><?php echo htmlspecialchars($stu['dept_name']??'');?> &nbsp;&bull;&nbsp; <?php echo htmlspecialchars($stu['reg_number']??'');?> &nbsp;&bull;&nbsp; Semester <?php echo $stu['semester']??'—';?></p>
        </div>
        <div class="stats-grid">
            <div class="stat-card teal delay-1">
                <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                <div class="stat-label">Enrolled Courses</div>
                <div class="stat-value" data-count="<?php echo $course_cnt;?>">0</div>
                <div class="stat-sub">Active registrations</div>
            </div>
            <div class="stat-card indigo delay-2">
                <div class="stat-icon"><i class="bi bi-star-fill"></i></div>
                <div class="stat-label">Current GPA</div>
                <div class="stat-value"><?php echo $gpa?:'-';?></div>
                <div class="stat-sub"><?php echo $graded;?> course(s) graded</div>
            </div>
            <div class="stat-card <?php echo $att_pct>=75?'green':($att_pct>=60?'amber':'rose');?> delay-3">
                <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
                <div class="stat-label">Attendance</div>
                <div class="stat-value"><?php echo $att_pct;?>%</div>
                <div class="stat-sub">Overall attendance rate</div>
            </div>
            <div class="stat-card blue delay-4">
                <div class="stat-icon"><i class="bi bi-building"></i></div>
                <div class="stat-label">Department</div>
                <div class="stat-value" style="font-size:1rem;line-height:1.3"><?php echo htmlspecialchars($stu['dept_name']??'—');?></div>
                <div class="stat-sub">Join Year: <?php echo $stu['join_year']??'—';?></div>
            </div>
        </div>


        <!-- Quick Actions -->
        <div class="content-card" style="margin-bottom:20px;">
            <div class="card-header">
                <div class="card-header-title"><i class="bi bi-lightning-fill"></i> Quick Actions</div>
            </div>
            <div class="card-body" style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="my_courses.php"  class="btn btn-primary btn-sm"><i class="bi bi-book-fill"></i> My Courses</a>
                <a href="my_grades.php"   class="btn btn-outline btn-sm"><i class="bi bi-award-fill"></i> My Grades</a>
                <a href="attendance.php"  class="btn btn-outline btn-sm"><i class="bi bi-calendar-check-fill"></i> Attendance</a>
                <a href="transcript.php"  class="btn btn-ghost btn-sm"><i class="bi bi-file-text-fill"></i> Transcript</a>
                <a href="profile.php"     class="btn btn-ghost btn-sm"><i class="bi bi-person-circle"></i> My Profile</a>
            </div>
        </div>

        <div class="charts-grid" style="gap:20px;">
            <!-- My Courses -->
            <div class="content-card">
                <div class="card-header"><div class="card-header-title"><i class="bi bi-book-fill"></i> My Courses</div><a href="my_courses.php" class="btn btn-ghost btn-sm">View All</a></div>
                <div class="table-wrap">
                    <?php if($my_courses->num_rows>0): ?>
                    <table><thead><tr><th>Course</th><th>Code</th><th>Credits</th></tr></thead><tbody>
                    <?php while($c=$my_courses->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($c['course_name']);?></strong></td>
                        <td><code style="font-size:0.8rem;color:var(--accent)"><?php echo htmlspecialchars($c['course_code']??'');?></code></td>
                        <td><?php echo $c['credits'];?></td>
                    </tr>
                    <?php endwhile;?>
                    </tbody></table>
                    <?php else: ?><div class="empty-state"><i class="bi bi-book"></i><p>Not registered in any courses yet.</p></div><?php endif;?>
                </div>
            </div>
            <!-- Recent Grades -->
            <div class="content-card">
                <div class="card-header"><div class="card-header-title"><i class="bi bi-award-fill"></i> Recent Grades</div><a href="my_grades.php" class="btn btn-ghost btn-sm">All Grades</a></div>
                <div class="table-wrap">
                    <?php if($recent_grades->num_rows>0): ?>
                    <table><thead><tr><th>Course</th><th>Marks</th><th>Grade</th><th>GP</th></tr></thead><tbody>
                    <?php while($g=$recent_grades->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($g['course_name']);?></td>
                        <td><?php echo $g['marks'];?></td>
                        <td><span class="badge badge-blue"><?php echo htmlspecialchars($g['grade_letter']);?></span></td>
                        <td><?php echo $g['grade_point'];?></td>
                    </tr>
                    <?php endwhile;?>
                    </tbody></table>
                    <?php else: ?><div class="empty-state"><i class="bi bi-award"></i><p>No grades recorded yet.</p></div><?php endif;?>
                </div>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
