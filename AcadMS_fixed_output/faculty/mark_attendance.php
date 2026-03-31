<?php
define('BASE_URL','../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
require_once '../includes/audit.php';
$fac_active = 'attendance';
$fac_id = (int)$_SESSION['faculty_id'];

$msg=''; $err='';
// Handle POST — bulk attendance save
if($_SERVER['REQUEST_METHOD']==='POST'){
    $course_id = (int)($_POST['course_id']??0);
    $att_date  = trim($_POST['att_date']??'');
    $statuses  = $_POST['status'] ?? [];
    if($course_id && $att_date && $statuses){
        $conn->begin_transaction();
        try {
            $stmt=$conn->prepare("INSERT INTO attendance (student_id,course_id,att_date,status) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE status=VALUES(status)");
            foreach($statuses as $stu_id => $status){
                $sid=(int)$stu_id;
                $st=in_array($status,['Present','Absent'])?$status:'Present';
                $stmt->bind_param('iiss',$sid,$course_id,$att_date,$st);
                $stmt->execute();
            }
            $stmt->close();
            $conn->commit();
            $msg="Attendance saved for ".count($statuses)." student(s) on ".htmlspecialchars($att_date);
            log_action($conn,$fac_id,"Faculty marked attendance for course $course_id","attendance",null);
        } catch(Exception $e){ $conn->rollback(); $err="Failed to save attendance."; }
    } else { $err="Please fill all fields."; }
}

// Faculty courses
$fac_courses=$conn->query("SELECT c.course_id,c.course_name FROM faculty_courses fc JOIN courses c ON fc.course_id=c.course_id WHERE fc.faculty_id=$fac_id");
$fc_arr=[]; while($r=$fac_courses->fetch_assoc()) $fc_arr[]=$r;

$filter_course = (int)($_GET['course_id']??0);
$filter_date   = $_GET['att_date'] ?? date('Y-m-d');

$students_q = null;
if($filter_course){
    $students_q=$conn->query("SELECT s.student_id,s.full_name,s.reg_number,
        (SELECT a.status FROM attendance a WHERE a.student_id=s.student_id AND a.course_id=$filter_course AND a.att_date='".mysqli_real_escape_string($conn,$filter_date)."' LIMIT 1) AS today_status
        FROM registrations r JOIN students s ON r.student_id=s.student_id
        WHERE r.course_id=$filter_course ORDER BY s.full_name");
}
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Mark Attendance — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--nav-active-txt:#d69e2e;--nav-active-bg:rgba(214,158,46,0.12);}
.sidebar .brand-logo{background:linear-gradient(135deg,#975a16,#d69e2e);}
.att-toggle { display:flex; gap:6px; }
.att-btn { padding:5px 14px; border-radius:6px; border:1.5px solid var(--border); cursor:pointer; font-size:0.82rem; font-weight:600; background:var(--surface-2); color:var(--text-muted); transition:all 0.15s; }
.att-btn.present-btn.selected { background:#f0fff4; border-color:#68d391; color:#276749; }
.att-btn.absent-btn.selected  { background:#fff5f5; border-color:#fc8181; color:#c53030; }
</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">Mark Attendance</span><span class="topbar-breadcrumb">Faculty &rsaquo; Attendance</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Mark Attendance</h1><p>Select course and date, then mark each student's attendance.</p></div>
        <?php if($msg): ?><div class="alert alert-success" data-autohide><i class="bi bi-check-circle-fill"></i> <?php echo $msg;?></div><?php endif;?>
        <?php if($err): ?><div class="alert alert-danger" data-autohide><i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($err);?></div><?php endif;?>

        <!-- Filter -->
        <div class="content-card" style="margin-bottom:16px;"><div class="card-body" style="padding:14px 20px;">
            <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <select name="course_id" class="form-control" style="max-width:280px;" required>
                    <option value="">— Select Course —</option>
                    <?php foreach($fc_arr as $fc): ?>
                    <option value="<?php echo $fc['course_id'];?>" <?php if($filter_course==$fc['course_id']) echo 'selected';?>><?php echo htmlspecialchars($fc['course_name']);?></option>
                    <?php endforeach;?>
                </select>
                <input type="date" name="att_date" class="form-control" style="max-width:180px;" value="<?php echo htmlspecialchars($filter_date);?>" required>
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-people"></i> Load</button>
            </form>
        </div></div>

        <?php if($students_q && $students_q->num_rows > 0): ?>
        <form method="POST">
            <input type="hidden" name="course_id" value="<?php echo $filter_course;?>">
            <input type="hidden" name="att_date" value="<?php echo htmlspecialchars($filter_date);?>">
            <div class="content-card">
                <div class="card-header">
                    <div class="card-header-title"><i class="bi bi-calendar-check-fill"></i> Attendance — <?php echo htmlspecialchars($filter_date);?></div>
                    <div style="display:flex;gap:8px;">
                        <button type="button" onclick="markAll('Present')" class="btn btn-success btn-sm"><i class="bi bi-check-all"></i> All Present</button>
                        <button type="button" onclick="markAll('Absent')" class="btn btn-danger btn-sm"><i class="bi bi-x-circle"></i> All Absent</button>
                    </div>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>#</th><th>Reg No</th><th>Student Name</th><th>Present</th><th>Absent</th></tr></thead>
                        <tbody>
                        <?php $i=1; $students_q->data_seek(0); while($row=$students_q->fetch_assoc()):
                            $curr=$row['today_status']??'Present';
                        ?>
                        <tr>
                            <td><?php echo $i++;?></td>
                            <td><code style="font-size:0.8rem;color:var(--accent)"><?php echo htmlspecialchars($row['reg_number']);?></code></td>
                            <td><strong><?php echo htmlspecialchars($row['full_name']);?></strong></td>
                            <td>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="status[<?php echo $row['student_id'];?>]" value="Present" <?php if($curr==='Present') echo 'checked';?>>
                                    <span style="color:#276749;font-weight:600;font-size:0.82rem;">Present</span>
                                </label>
                            </td>
                            <td>
                                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                    <input type="radio" name="status[<?php echo $row['student_id'];?>]" value="Absent" <?php if($curr==='Absent') echo 'checked';?>>
                                    <span style="color:#c53030;font-weight:600;font-size:0.82rem;">Absent</span>
                                </label>
                            </td>
                        </tr>
                        <?php endwhile;?>
                        </tbody>
                    </table>
                </div>
                <div style="padding:16px 22px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save-fill"></i> Save Attendance</button>
                </div>
            </div>
        </form>
        <?php elseif($filter_course): ?>
        <div class="empty-state"><i class="bi bi-people"></i><p>No students registered in this course.</p></div>
        <?php else: ?>
        <div class="empty-state"><i class="bi bi-calendar"></i><p>Select a course and date above to mark attendance.</p></div>
        <?php endif;?>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
<script>
function markAll(status){
    document.querySelectorAll(`input[type=radio][value="${status}"]`).forEach(r=>r.checked=true);
}
</script>
</body></html>
