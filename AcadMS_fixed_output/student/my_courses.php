<?php
define('BASE_URL','../');
$required_role='student';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$stu_active='courses';
$stu_id=(int)$_SESSION['student_id'];
$courses=$conn->query("SELECT c.course_name,c.course_code,c.credits,r.reg_date,g.marks,g.grade_letter,g.grade_point FROM registrations r JOIN courses c ON r.course_id=c.course_id LEFT JOIN grades g ON r.reg_id=g.reg_id WHERE r.student_id=$stu_id ORDER BY c.course_name");
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>My Courses — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>:root{--nav-active-txt:#38b2ac;--nav-active-bg:rgba(56,178,172,0.12);}.sidebar .brand-logo{background:linear-gradient(135deg,#285e61,#38b2ac);}</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">My Courses</span><span class="topbar-breadcrumb">Student &rsaquo; Courses</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>My Enrolled Courses</h1><p>All courses you are currently registered in.</p></div>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-book-fill"></i> Course List</div></div>
            <div class="table-wrap">
                <?php if($courses->num_rows>0): ?>
                <table><thead><tr><th>#</th><th>Course Name</th><th>Code</th><th>Credits</th><th>Registered On</th><th>Marks</th><th>Grade</th></tr></thead><tbody>
                <?php $i=1; while($c=$courses->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++;?></td>
                    <td><strong><?php echo htmlspecialchars($c['course_name']);?></strong></td>
                    <td><code style="color:var(--accent);font-size:0.8rem"><?php echo htmlspecialchars($c['course_code']??'');?></code></td>
                    <td><?php echo $c['credits'];?></td>
                    <td style="color:var(--text-muted)"><?php echo substr($c['reg_date']??'',0,10);?></td>
                    <td><?php echo $c['marks']??'<span style="color:var(--text-muted)">—</span>';?></td>
                    <td><?php echo $c['grade_letter']?'<span class="badge badge-blue">'.htmlspecialchars($c['grade_letter']).'</span>':'<span style="color:var(--text-muted)">—</span>';?></td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-book"></i><p>You are not enrolled in any courses yet.</p></div><?php endif;?>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
