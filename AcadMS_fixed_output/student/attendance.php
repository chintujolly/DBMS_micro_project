<?php
define('BASE_URL','../');
$required_role='student';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$stu_active='attendance';
$stu_id=(int)$_SESSION['student_id'];

// Per-course attendance
$att_by_course=$conn->query("SELECT c.course_name,c.course_code,
    COUNT(*) total,
    SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) attended,
    ROUND(SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END)*100.0/COUNT(*),1) pct
    FROM attendance a JOIN courses c ON a.course_id=c.course_id
    WHERE a.student_id=$stu_id GROUP BY a.course_id ORDER BY c.course_name");

// Recent attendance records
$recent=$conn->query("SELECT a.att_date,a.status,c.course_name FROM attendance a JOIN courses c ON a.course_id=c.course_id WHERE a.student_id=$stu_id ORDER BY a.att_date DESC LIMIT 15");

// Overall
$overall=$conn->query("SELECT COUNT(*) total,SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) attended FROM attendance WHERE student_id=$stu_id")->fetch_assoc();
$att_total=$overall['total']??0; $att_attended=$overall['attended']??0;
$att_missed=$att_total-$att_attended;
$att_pct=$att_total>0?round($att_attended*100/$att_total,1):0;

// Monthly attendance data for chart
$monthly=$conn->query("SELECT DATE_FORMAT(att_date,'%Y-%m') ym, COUNT(*) total, SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) attended FROM attendance WHERE student_id=$stu_id GROUP BY ym ORDER BY ym LIMIT 6");
$m_labels=[]; $m_pcts=[];
while($r=$monthly->fetch_assoc()){ $m_labels[]=$r['ym']; $m_pcts[]=$r['total']>0?round($r['attended']*100/$r['total'],1):0; }
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Attendance — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root{--nav-active-txt:#38b2ac;--nav-active-bg:rgba(56,178,172,0.12);}
.sidebar .brand-logo{background:linear-gradient(135deg,#285e61,#38b2ac);}
.pct-bar{height:8px;background:#e2e8f0;border-radius:4px;overflow:hidden;flex:1;}
.pct-fill{height:100%;border-radius:4px;}
.att-status-present{color:#276749;font-weight:600;} .att-status-absent{color:#c53030;font-weight:600;}
</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">My Attendance</span><span class="topbar-breadcrumb">Student &rsaquo; Attendance</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Attendance Overview</h1><p>Track your attendance across all courses.</p></div>
        <!-- Summary Cards -->
        <div class="stats-grid">
            <div class="stat-card blue delay-1">
                <div class="stat-icon"><i class="bi bi-calendar3"></i></div>
                <div class="stat-label">Total Lectures</div>
                <div class="stat-value" data-count="<?php echo $att_total;?>">0</div>
                <div class="stat-sub">All courses combined</div>
            </div>
            <div class="stat-card green delay-2">
                <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="stat-label">Attended</div>
                <div class="stat-value" data-count="<?php echo $att_attended;?>">0</div>
                <div class="stat-sub">Lectures present</div>
            </div>
            <div class="stat-card rose delay-3">
                <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                <div class="stat-label">Missed</div>
                <div class="stat-value" data-count="<?php echo $att_missed;?>">0</div>
                <div class="stat-sub">Lectures absent</div>
            </div>
            <div class="stat-card <?php echo $att_pct>=75?'green':($att_pct>=60?'amber':'rose');?> delay-4">
                <div class="stat-icon"><i class="bi bi-percent"></i></div>
                <div class="stat-label">Overall %</div>
                <div class="stat-value"><?php echo $att_pct;?>%</div>
                <div class="stat-sub"><?php echo $att_pct>=75?'Good standing':($att_pct>=60?'At risk':'Critically low');?></div>
            </div>
        </div>

        <?php if($att_pct<60 && $att_total>0): ?>
        <div class="alert alert-danger" style="margin-bottom:16px;">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <strong>Warning:</strong> Your attendance is below 60%. You may be barred from examinations. Please attend all upcoming lectures.
        </div>
        <?php elseif($att_pct<75 && $att_total>0): ?>
        <div class="alert alert-info" style="margin-bottom:16px;">
            <i class="bi bi-info-circle-fill"></i>
            <strong>Notice:</strong> Your attendance is between 60–75%. Maintain at least 75% to avoid issues.
        </div>
        <?php endif;?>

        <div class="charts-grid" style="gap:20px;margin-bottom:20px;">
        <!-- Per-course breakdown -->
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-book-fill"></i> Attendance by Course</div></div>
            <div class="table-wrap">
                <?php if($att_by_course->num_rows>0): ?>
                <table><thead><tr><th>Course</th><th>Total</th><th>Attended</th><th>%</th></tr></thead><tbody>
                <?php while($c=$att_by_course->fetch_assoc()):
                    $p=(float)$c['pct'];
                    $col=$p>=75?'#38a169':($p>=60?'#d69e2e':'#e53e3e');
                ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($c['course_name']);?></strong></td>
                    <td><?php echo $c['total'];?></td>
                    <td><?php echo $c['attended'];?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="pct-bar"><div class="pct-fill" style="width:<?php echo min(100,$p);?>%;background:<?php echo $col;?>"></div></div>
                            <strong style="color:<?php echo $col;?>;min-width:40px"><?php echo $p;?>%</strong>
                        </div>
                    </td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-calendar"></i><p>No attendance records yet.</p></div><?php endif;?>
            </div>
        </div>
        <!-- Recent records -->
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-clock-history"></i> Recent Attendance</div></div>
            <div class="table-wrap">
                <?php if($recent->num_rows>0): ?>
                <table><thead><tr><th>Date</th><th>Course</th><th>Status</th></tr></thead><tbody>
                <?php while($r=$recent->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['att_date']);?></td>
                    <td><?php echo htmlspecialchars($r['course_name']);?></td>
                    <td class="att-status-<?php echo strtolower($r['status']);?>">
                        <i class="bi bi-<?php echo $r['status']==='Present'?'check-circle-fill':'x-circle-fill';?>"></i>
                        <?php echo $r['status'];?>
                    </td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-calendar3"></i><p>No attendance records found.</p></div><?php endif;?>
            </div>
        </div>
        </div>

        <!-- Trend chart -->
        <?php if(!empty($m_labels)): ?>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-graph-up"></i> Monthly Attendance Trend</div></div>
            <div class="card-body"><div class="chart-container" style="height:220px;"><canvas id="attTrendChart"></canvas></div></div>
        </div>
        <?php endif;?>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<?php if(!empty($m_labels)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('attTrendChart'),{
    type:'line',
    data:{labels:<?php echo json_encode($m_labels);?>,datasets:[{label:'Attendance %',data:<?php echo json_encode($m_pcts);?>,borderColor:'#38b2ac',backgroundColor:'rgba(56,178,172,0.1)',tension:0.4,fill:true,pointRadius:5,pointHoverRadius:7}]},
    options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,max:100,ticks:{callback:v=>v+'%'},grid:{color:'#edf2f7'}},x:{grid:{display:false}}}}
});
</script>
<?php endif;?>
<script src="../js/app.js"></script>
</body></html>
