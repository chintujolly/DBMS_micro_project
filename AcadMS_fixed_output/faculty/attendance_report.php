<?php
define('BASE_URL','../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$fac_active = 'att_report';
$fac_id = (int)$_SESSION['faculty_id'];

$fac_courses=$conn->query("SELECT c.course_id,c.course_name FROM faculty_courses fc JOIN courses c ON fc.course_id=c.course_id WHERE fc.faculty_id=$fac_id");
$fc_arr=[]; while($r=$fac_courses->fetch_assoc()) $fc_arr[]=$r;
$filter_course = (int)($_GET['course_id']??0);
$ci_list = implode(',', array_map(fn($x)=>$x['course_id'], $fc_arr ?: [['course_id'=>0]]));
$where_c = $filter_course ? "AND a.course_id=$filter_course" : "AND a.course_id IN ($ci_list)";

$report=$conn->query("SELECT s.student_id,s.full_name,s.reg_number,c.course_name,
    COUNT(*) AS total,
    SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) AS attended,
    ROUND(SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END)*100.0/COUNT(*),1) AS pct
    FROM attendance a
    JOIN students s ON a.student_id=s.student_id
    JOIN courses c ON a.course_id=c.course_id
    WHERE 1=1 $where_c
    GROUP BY s.student_id,s.full_name,s.reg_number,c.course_name
    ORDER BY pct ASC");
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Attendance Report — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>:root{--nav-active-txt:#d69e2e;--nav-active-bg:rgba(214,158,46,0.12);}.sidebar .brand-logo{background:linear-gradient(135deg,#975a16,#d69e2e);}
.pct-bar{height:8px;background:#e2e8f0;border-radius:4px;overflow:hidden;min-width:80px;}
.pct-fill{height:100%;border-radius:4px;}
</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">Attendance Report</span><span class="topbar-breadcrumb">Faculty &rsaquo; Reports</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Attendance Report</h1><p>Overview of student attendance across your courses.</p></div>
        <div class="content-card" style="margin-bottom:16px;"><div class="card-body" style="padding:14px 20px;">
            <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                <select name="course_id" class="form-control" style="max-width:280px;">
                    <option value="">All My Courses</option>
                    <?php foreach($fc_arr as $fc): ?>
                    <option value="<?php echo $fc['course_id'];?>" <?php if($filter_course==$fc['course_id']) echo 'selected';?>><?php echo htmlspecialchars($fc['course_name']);?></option>
                    <?php endforeach;?>
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filter</button>
                <a href="attendance_report.php" class="btn btn-ghost btn-sm">Clear</a>
            </form>
        </div></div>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-bar-chart-line-fill"></i> Attendance Overview</div></div>
            <div class="table-wrap">
                <table><thead><tr><th>#</th><th>Student</th><th>Course</th><th>Total</th><th>Attended</th><th>Missed</th><th>Attendance %</th><th>Status</th></tr></thead>
                <tbody>
                <?php $i=1; while($row=$report->fetch_assoc()):
                    $pct=(float)$row['pct'];
                    $color = $pct>=75?'#38a169':($pct>=60?'#d69e2e':'#e53e3e');
                    $label = $pct>=75?'<span class="badge badge-green">Good</span>':($pct>=60?'<span class="badge badge-amber">At Risk</span>':'<span class="badge badge-red">Low</span>');
                    $missed = $row['total']-$row['attended'];
                ?>
                <tr>
                    <td><?php echo $i++;?></td>
                    <td><strong><?php echo htmlspecialchars($row['full_name']);?></strong><br><small style="color:var(--text-muted)"><?php echo htmlspecialchars($row['reg_number']);?></small></td>
                    <td><?php echo htmlspecialchars($row['course_name']);?></td>
                    <td><?php echo $row['total'];?></td>
                    <td><?php echo $row['attended'];?></td>
                    <td><?php echo $missed;?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="pct-bar" style="flex:1"><div class="pct-fill" style="width:<?php echo min(100,$pct);?>%;background:<?php echo $color;?>"></div></div>
                            <strong style="color:<?php echo $color;?>;min-width:42px"><?php echo $pct;?>%</strong>
                        </div>
                    </td>
                    <td><?php echo $label;?></td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
