<?php
define('BASE_URL','../');
$required_role='student';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$stu_active='transcript';
$stu_id=(int)$_SESSION['student_id'];

$stu=$conn->query("SELECT s.*,d.dept_name FROM students s LEFT JOIN departments d ON s.dept_id=d.dept_id WHERE s.student_id=$stu_id")->fetch_assoc();
$grades=$conn->query("SELECT c.course_name,c.course_code,c.credits,g.marks,g.grade_letter,g.grade_point,g.exam_date FROM registrations r JOIN courses c ON r.course_id=c.course_id JOIN grades g ON r.reg_id=g.reg_id WHERE r.student_id=$stu_id ORDER BY c.course_name");
$gpa_row=$conn->query("SELECT ROUND(AVG(g.grade_point),2) gpa,SUM(c.credits) total_credits FROM registrations r JOIN grades g ON r.reg_id=g.reg_id JOIN courses c ON r.course_id=c.course_id WHERE r.student_id=$stu_id")->fetch_assoc();
$gpa=$gpa_row['gpa']??0; $total_credits=$gpa_row['total_credits']??0;
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Transcript — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--nav-active-txt:#38b2ac;--nav-active-bg:rgba(56,178,172,0.12);}
.sidebar .brand-logo{background:linear-gradient(135deg,#285e61,#38b2ac);}
/* Print styles */
@media print {
    .sidebar,.topbar,.sidebar-toggle,.sidebar-overlay,.app-footer,.btn,.no-print{display:none!important;}
    .main-content{margin-left:0!important;}
    .transcript-doc{box-shadow:none!important;border:1px solid #ccc!important;}
}
.transcript-doc{background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:40px;max-width:700px;box-shadow:var(--shadow-md);}
.t-header{text-align:center;border-bottom:2px solid var(--accent);padding-bottom:20px;margin-bottom:24px;}
.t-uni{font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:var(--text-primary);}
.t-subtitle{font-size:0.85rem;color:var(--text-muted);margin-top:4px;}
.t-student-info{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:24px;background:var(--surface-2);border:1px solid var(--border);border-radius:10px;padding:16px 20px;}
.t-info-item{font-size:0.82rem;} .t-info-label{font-weight:700;color:var(--text-secondary);} .t-info-val{color:var(--text-primary);}
.t-gpa-box{background:linear-gradient(135deg,#ebf4ff,#e6fffa);border:1px solid #90cdf4;border-radius:10px;padding:16px 24px;text-align:center;margin-top:20px;}
.t-gpa-val{font-family:'Syne',sans-serif;font-size:2.4rem;font-weight:800;color:var(--accent);}
.t-gpa-label{font-size:0.75rem;color:var(--text-muted);font-weight:700;text-transform:uppercase;letter-spacing:0.1em;}
</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">Transcript</span><span class="topbar-breadcrumb">Student &rsaquo; Transcript</span></div>
        <div class="topbar-right no-print" style="display:flex;gap:8px;">
            <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer-fill"></i> Print / Save PDF</button>
        </div>
    </div>
    <div class="page-body">
        <div class="page-header no-print"><h1>My Academic Transcript</h1><p>Complete record of your courses and grades.</p></div>
        <div class="transcript-doc">
            <div class="t-header">
                <div style="font-size:2rem;color:var(--accent);margin-bottom:8px;"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="t-uni">AcadMS — Academic Management System</div>
                <div class="t-subtitle">Official Academic Transcript &nbsp;&bull;&nbsp; Generated: <?php echo date('d M Y');?></div>
            </div>
            <div class="t-student-info">
                <div class="t-info-item"><span class="t-info-label">Student Name: </span><span class="t-info-val"><?php echo htmlspecialchars($stu['full_name']??'');?></span></div>
                <div class="t-info-item"><span class="t-info-label">Reg. Number: </span><span class="t-info-val"><?php echo htmlspecialchars($stu['reg_number']??'');?></span></div>
                <div class="t-info-item"><span class="t-info-label">Department: </span><span class="t-info-val"><?php echo htmlspecialchars($stu['dept_name']??'');?></span></div>
                <div class="t-info-item"><span class="t-info-label">Semester: </span><span class="t-info-val"><?php echo $stu['semester']??'—';?></span></div>
                <div class="t-info-item"><span class="t-info-label">Join Year: </span><span class="t-info-val"><?php echo $stu['join_year']??'—';?></span></div>
                <div class="t-info-item"><span class="t-info-label">Email: </span><span class="t-info-val"><?php echo htmlspecialchars($stu['email']??'');?></span></div>
            </div>

            <?php if($grades->num_rows>0): ?>
            <table style="width:100%;border-collapse:collapse;font-size:0.875rem;margin-bottom:16px;">
                <thead><tr style="background:#f4f6f9;">
                    <th style="padding:10px 12px;text-align:left;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:#718096;border-bottom:2px solid #e2e8f0;">Course Name</th>
                    <th style="padding:10px 12px;text-align:left;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:#718096;border-bottom:2px solid #e2e8f0;">Code</th>
                    <th style="padding:10px 12px;text-align:center;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:#718096;border-bottom:2px solid #e2e8f0;">Credits</th>
                    <th style="padding:10px 12px;text-align:center;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:#718096;border-bottom:2px solid #e2e8f0;">Marks</th>
                    <th style="padding:10px 12px;text-align:center;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:#718096;border-bottom:2px solid #e2e8f0;">Grade</th>
                    <th style="padding:10px 12px;text-align:center;font-size:0.72rem;text-transform:uppercase;letter-spacing:0.08em;color:#718096;border-bottom:2px solid #e2e8f0;">GP</th>
                </tr></thead>
                <tbody>
                <?php while($g=$grades->fetch_assoc()):?>
                <tr>
                    <td style="padding:10px 12px;border-bottom:1px solid #edf2f7;font-weight:500;color:#1a202c;"><?php echo htmlspecialchars($g['course_name']);?></td>
                    <td style="padding:10px 12px;border-bottom:1px solid #edf2f7;color:#2b6cb0;font-size:0.82rem;"><?php echo htmlspecialchars($g['course_code']??'');?></td>
                    <td style="padding:10px 12px;border-bottom:1px solid #edf2f7;text-align:center;"><?php echo $g['credits'];?></td>
                    <td style="padding:10px 12px;border-bottom:1px solid #edf2f7;text-align:center;font-weight:600;"><?php echo $g['marks'];?></td>
                    <td style="padding:10px 12px;border-bottom:1px solid #edf2f7;text-align:center;">
                        <strong style="color:<?php echo $g['grade_letter']==='F'?'#c53030':($g['grade_letter']==='O'?'#276749':'#2b6cb0');?>"><?php echo htmlspecialchars($g['grade_letter']);?></strong>
                    </td>
                    <td style="padding:10px 12px;border-bottom:1px solid #edf2f7;text-align:center;"><?php echo $g['grade_point'];?></td>
                </tr>
                <?php endwhile;?>
                </tbody>
            </table>
            <div class="t-gpa-box">
                <div class="t-gpa-label">Cumulative Grade Point Average</div>
                <div class="t-gpa-val"><?php echo $gpa?:'-';?></div>
                <div style="font-size:0.78rem;color:var(--text-muted);margin-top:4px;">Total Credits Earned: <?php echo $total_credits;?></div>
            </div>
            <?php else: ?><div class="empty-state"><i class="bi bi-award"></i><p>No grade records available yet.</p></div><?php endif;?>

            <div style="margin-top:30px;padding-top:16px;border-top:1px dashed var(--border);font-size:0.72rem;color:var(--text-muted);text-align:center;">
                This transcript is computer-generated. &nbsp;&bull;&nbsp; AcadMS — Academic Management System &nbsp;&bull;&nbsp; <?php echo date('Y');?>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
