<?php
define('BASE_URL','../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
require_once '../includes/audit.php';
$fac_active = 'marks';
$fac_id = (int)$_SESSION['faculty_id'];

function calc_grade($m){
    if($m>=90) return ['O',10.0];  if($m>=80) return ['A+',9.0];
    if($m>=70) return ['A',8.0];   if($m>=60) return ['B+',7.0];
    if($m>=50) return ['B',6.0];   if($m>=40) return ['C',5.0];
    return ['F',0.0];
}

$msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $reg_id    = (int)$_POST['reg_id'];
    $marks     = (int)$_POST['marks'];
    $exam_date = trim($_POST['exam_date']??'');
    $remarks   = trim($_POST['remarks']??'');
    [$gl,$gp]  = calc_grade($marks);
    $stmt=$conn->prepare("INSERT INTO grades (reg_id,marks,grade_letter,grade_point,exam_date,remarks) VALUES(?,?,?,?,?,?) ON DUPLICATE KEY UPDATE marks=VALUES(marks),grade_letter=VALUES(grade_letter),grade_point=VALUES(grade_point),exam_date=VALUES(exam_date),remarks=VALUES(remarks)");
    $stmt->bind_param('iisdss',$reg_id,$marks,$gl,$gp,$exam_date,$remarks);
    try { $stmt->execute(); $msg="Marks saved! Grade: <strong>$gl</strong> (GP: $gp)";
        log_action($conn,$_SESSION['faculty_id'],"Faculty entered marks","grades",$reg_id);
    } catch(Exception $e){ $err="Failed to save marks."; }
    $stmt->close();
}

$filter_course = (int)($_GET['course_id']??0);
$fac_courses = $conn->query("SELECT c.course_id,c.course_name FROM faculty_courses fc JOIN courses c ON fc.course_id=c.course_id WHERE fc.faculty_id=$fac_id");
$fc_arr=[]; while($r=$fac_courses->fetch_assoc()) $fc_arr[]=$r;

$regs_q = null;
if($filter_course){
    $regs_q=$conn->query("SELECT r.reg_id,s.full_name,s.reg_number,g.marks,g.grade_letter FROM registrations r JOIN students s ON r.student_id=s.student_id LEFT JOIN grades g ON r.reg_id=g.reg_id WHERE r.course_id=$filter_course ORDER BY s.full_name");
}
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Enter Marks — AcadMS</title>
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
        <div class="topbar-left"><span class="topbar-title">Enter Marks</span><span class="topbar-breadcrumb">Faculty &rsaquo; Marks</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Enter Exam Marks</h1><p>Select a course, then click on a student to enter their marks.</p></div>
        <?php if($msg): ?><div class="alert alert-success" data-autohide><i class="bi bi-check-circle-fill"></i> <?php echo $msg;?></div><?php endif;?>
        <?php if($err): ?><div class="alert alert-danger" data-autohide><i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($err);?></div><?php endif;?>
        <!-- Course Filter -->
        <div class="content-card" style="margin-bottom:16px;"><div class="card-body" style="padding:14px 20px;">
            <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <select name="course_id" class="form-control" style="max-width:280px;" required>
                    <option value="">— Select Course —</option>
                    <?php foreach($fc_arr as $fc): ?>
                    <option value="<?php echo $fc['course_id'];?>" <?php if($filter_course==$fc['course_id']) echo 'selected';?>><?php echo htmlspecialchars($fc['course_name']);?></option>
                    <?php endforeach;?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Load Students</button>
            </form>
        </div></div>
        <?php if($regs_q): ?>
        <!-- Mark Entry Form -->
        <div class="charts-grid" style="gap:20px;">
        <div class="content-card"><div class="card-header"><div class="card-header-title"><i class="bi bi-pencil-square"></i> Enter Marks for a Student</div></div>
        <div class="card-body">
            <form method="POST">
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Select Student</label>
                    <select name="reg_id" id="reg_id_sel" class="form-control" required>
                        <option value="">— Pick student —</option>
                        <?php $regs_q->data_seek(0); while($r=$regs_q->fetch_assoc()): ?>
                        <option value="<?php echo $r['reg_id'];?>" data-marks="<?php echo $r['marks']??'';?>">
                            <?php echo htmlspecialchars($r['full_name'].' ('.$r['reg_number'].')');?>
                            <?php if($r['marks']!==null) echo ' — Current: '.$r['marks'].' ('.$r['grade_letter'].')';?>
                        </option>
                        <?php endwhile;?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Marks (0–100)</label>
                    <input type="number" name="marks" id="marks_inp" class="form-control" min="0" max="100" placeholder="e.g. 78" required>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Exam Date</label>
                    <input type="date" name="exam_date" class="form-control" required>
                </div>
                <div class="form-group" style="margin-bottom:18px;">
                    <label class="form-label">Remarks (optional)</label>
                    <input type="text" name="remarks" class="form-control" placeholder="Optional remarks">
                </div>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save-fill"></i> Save Marks</button>
            </form>
        </div></div>
        <!-- Student table -->
        <div class="content-card"><div class="card-header"><div class="card-header-title"><i class="bi bi-people-fill"></i> Students in This Course</div></div>
        <div class="table-wrap">
            <table><thead><tr><th>Name</th><th>Reg No</th><th>Marks</th><th>Grade</th></tr></thead><tbody>
            <?php $regs_q->data_seek(0); while($r=$regs_q->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($r['full_name']);?></td>
                <td><code style="font-size:0.8rem;color:var(--accent)"><?php echo htmlspecialchars($r['reg_number']);?></code></td>
                <td><?php echo $r['marks']??'<span style="color:var(--text-muted)">—</span>';?></td>
                <td><?php echo $r['grade_letter'] ? '<span class="badge badge-blue">'.$r['grade_letter'].'</span>' : '<span style="color:var(--text-muted)">—</span>';?></td>
            </tr>
            <?php endwhile;?>
            </tbody></table>
        </div></div>
        </div>
        <?php else: ?><div class="empty-state"><i class="bi bi-journal-text"></i><p>Select a course above to load students and enter marks.</p></div><?php endif;?>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
<script>
document.getElementById('reg_id_sel')?.addEventListener('change', function(){
    const m = this.options[this.selectedIndex]?.dataset.marks;
    if(m) document.getElementById('marks_inp').value = m;
});
</script>
</body></html>
