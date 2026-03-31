<?php
define('BASE_URL','../');
$required_role='student';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$stu_active='grades';
$stu_id=(int)$_SESSION['student_id'];
$grades=$conn->query("SELECT c.course_name,c.course_code,c.credits,g.marks,g.grade_letter,g.grade_point,g.exam_date,g.remarks FROM registrations r JOIN courses c ON r.course_id=c.course_id JOIN grades g ON r.reg_id=g.reg_id WHERE r.student_id=$stu_id ORDER BY c.course_name");
$gpa_row=$conn->query("SELECT ROUND(AVG(g.grade_point),2) gpa FROM registrations r JOIN grades g ON r.reg_id=g.reg_id WHERE r.student_id=$stu_id")->fetch_assoc();
$gpa=$gpa_row['gpa']??0;
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>My Grades — AcadMS</title>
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
        <div class="topbar-left"><span class="topbar-title">My Grades</span><span class="topbar-breadcrumb">Student &rsaquo; Grades</span></div>
        <div class="topbar-right"><a href="transcript.php" class="btn btn-primary btn-sm"><i class="bi bi-file-text"></i> View Transcript</a></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>My Grades</h1><p>Your academic performance across all registered courses.</p></div>
        <div class="stats-grid" style="margin-bottom:20px;">
            <div class="stat-card indigo delay-1">
                <div class="stat-icon"><i class="bi bi-star-fill"></i></div>
                <div class="stat-label">Cumulative GPA</div>
                <div class="stat-value"><?php echo $gpa?:'-';?></div>
                <div class="stat-sub">Out of 10.0</div>
            </div>
        </div>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-award-fill"></i> Grade Report</div></div>
            <div class="table-wrap">
                <?php if($grades->num_rows>0): ?>
                <table><thead><tr><th>#</th><th>Course</th><th>Code</th><th>Credits</th><th>Marks</th><th>Grade</th><th>Grade Point</th><th>Exam Date</th><th>Remarks</th></tr></thead>
                <tbody>
                <?php $i=1; while($g=$grades->fetch_assoc()):
                    $gl=$g['grade_letter'];
                    $bc=$gl==='O'||$gl==='A+'?'badge-green':($gl==='F'?'badge-red':'badge-blue');
                ?>
                <tr>
                    <td><?php echo $i++;?></td>
                    <td><strong><?php echo htmlspecialchars($g['course_name']);?></strong></td>
                    <td><code style="color:var(--accent);font-size:0.8rem"><?php echo htmlspecialchars($g['course_code']??'');?></code></td>
                    <td><?php echo $g['credits'];?></td>
                    <td><strong><?php echo $g['marks'];?></strong>/100</td>
                    <td><span class="badge <?php echo $bc;?>"><?php echo htmlspecialchars($gl);?></span></td>
                    <td><?php echo $g['grade_point'];?></td>
                    <td><?php echo $g['exam_date']??'—';?></td>
                    <td style="color:var(--text-muted)"><?php echo htmlspecialchars($g['remarks']??'—');?></td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-award"></i><p>No grades available yet.</p></div><?php endif;?>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
