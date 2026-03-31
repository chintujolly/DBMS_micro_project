<?php
define('BASE_URL','../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$fac_active = 'courses';
$fac_id = (int)$_SESSION['faculty_id'];
$courses_q = $conn->query("SELECT c.course_id,c.course_name,c.course_code,c.credits,
    (SELECT COUNT(*) FROM registrations r WHERE r.course_id=c.course_id) AS enrolled,
    (SELECT COUNT(*) FROM registrations r2 JOIN grades g ON r2.reg_id=g.reg_id WHERE r2.course_id=c.course_id) AS graded,
    (SELECT ROUND(AVG(g2.marks),1) FROM grades g2 JOIN registrations r3 ON g2.reg_id=r3.reg_id WHERE r3.course_id=c.course_id) AS avg_marks
    FROM faculty_courses fc JOIN courses c ON fc.course_id=c.course_id WHERE fc.faculty_id=$fac_id");
?><!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>My Courses — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>:root{--nav-active-txt:#d69e2e;--nav-active-bg:rgba(214,158,46,0.12);}.sidebar .brand-logo{background:linear-gradient(135deg,#975a16,#d69e2e);}</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">My Courses</span><span class="topbar-breadcrumb">Faculty &rsaquo; Courses</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>My Assigned Courses</h1><p>Courses you are responsible for teaching and grading.</p></div>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-book-fill"></i> Course List</div></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Course Name</th><th>Code</th><th>Credits</th><th>Enrolled</th><th>Graded</th><th>Avg Marks</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php $i=1; while ($c=$courses_q->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++;?></td>
                        <td><strong><?php echo htmlspecialchars($c['course_name']);?></strong></td>
                        <td><code style="color:var(--accent)"><?php echo htmlspecialchars($c['course_code']??'');?></code></td>
                        <td><?php echo $c['credits'];?></td>
                        <td><span class="badge badge-teal"><?php echo $c['enrolled'];?></span></td>
                        <td><span class="badge badge-green"><?php echo $c['graded']??0;?></span></td>
                        <td><?php echo $c['avg_marks']??'—';?></td>
                        <td style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="enter_marks.php?course_id=<?php echo $c['course_id'];?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Marks</a>
                            <a href="mark_attendance.php?course_id=<?php echo $c['course_id'];?>" class="btn btn-ghost btn-sm"><i class="bi bi-calendar-check"></i> Attend</a>
                            <a href="student_list.php?course_id=<?php echo $c['course_id'];?>" class="btn btn-ghost btn-sm"><i class="bi bi-people"></i> Students</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
