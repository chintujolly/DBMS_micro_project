<?php
define('BASE_URL','../');
$required_role='admin';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$active_page='attendance';

// Overall stats
$total_records=$conn->query("SELECT COUNT(*) c FROM attendance")->fetch_assoc()['c']??0;
$total_present=$conn->query("SELECT COUNT(*) c FROM attendance WHERE status='Present'")->fetch_assoc()['c']??0;
$overall_pct=$total_records>0?round($total_present*100/$total_records,1):0;

// At-risk students (< 60%)
$at_risk=$conn->query("SELECT s.full_name,s.reg_number,
    COUNT(*) total, SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) attended,
    ROUND(SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END)*100.0/COUNT(*),1) pct
    FROM attendance a JOIN students s ON a.student_id=s.student_id
    GROUP BY a.student_id,s.full_name,s.reg_number
    HAVING pct < 60 ORDER BY pct ASC LIMIT 10");

// Per course average
$by_course=$conn->query("SELECT c.course_name,c.course_code,
    COUNT(DISTINCT a.student_id) students,
    COUNT(*) total, SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) attended,
    ROUND(SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END)*100.0/COUNT(*),1) pct
    FROM attendance a JOIN courses c ON a.course_id=c.course_id
    GROUP BY a.course_id ORDER BY pct ASC");

// All students overview
$all_students=$conn->query("SELECT s.full_name,s.reg_number,d.dept_name,
    COUNT(*) total, SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) attended,
    ROUND(SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END)*100.0/COUNT(*),1) pct
    FROM attendance a JOIN students s ON a.student_id=s.student_id LEFT JOIN departments d ON s.dept_id=d.dept_id
    GROUP BY a.student_id,s.full_name,s.reg_number,d.dept_name ORDER BY pct ASC");
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Attendance Reports — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>.pct-bar{height:8px;background:#e2e8f0;border-radius:4px;overflow:hidden;flex:1;min-width:60px;}.pct-fill{height:100%;border-radius:4px;}</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include '../includes/sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">Attendance Reports</span><span class="topbar-breadcrumb">Admin &rsaquo; Attendance</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Attendance Analytics</h1><p>System-wide attendance overview, at-risk students, and per-course statistics.</p></div>
        <div class="stats-grid">
            <div class="stat-card blue delay-1"><div class="stat-icon"><i class="bi bi-calendar3"></i></div><div class="stat-label">Total Records</div><div class="stat-value" data-count="<?php echo $total_records;?>">0</div></div>
            <div class="stat-card green delay-2"><div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div><div class="stat-label">Present</div><div class="stat-value" data-count="<?php echo $total_present;?>">0</div></div>
            <div class="stat-card rose delay-3"><div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div><div class="stat-label">Absent</div><div class="stat-value" data-count="<?php echo $total_records-$total_present;?>">0</div></div>
            <div class="stat-card <?php echo $overall_pct>=75?'green':($overall_pct>=60?'amber':'rose');?> delay-4"><div class="stat-icon"><i class="bi bi-percent"></i></div><div class="stat-label">Overall %</div><div class="stat-value"><?php echo $overall_pct;?>%</div></div>
        </div>

        <!-- At-risk alert -->
        <?php if($at_risk->num_rows>0): ?>
        <div class="content-card" style="margin-bottom:20px;border-left:4px solid #e53e3e;">
            <div class="card-header" style="background:#fff5f5;">
                <div class="card-header-title" style="color:#c53030;"><i class="bi bi-exclamation-triangle-fill"></i> Students At Risk (Below 60% Attendance)</div>
            </div>
            <div class="table-wrap">
                <table><thead><tr><th>Student</th><th>Reg No</th><th>Total</th><th>Attended</th><th>Attendance %</th></tr></thead><tbody>
                <?php while($r=$at_risk->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($r['full_name']);?></strong></td>
                    <td><code style="font-size:0.8rem;color:var(--danger)"><?php echo htmlspecialchars($r['reg_number']);?></code></td>
                    <td><?php echo $r['total'];?></td>
                    <td><?php echo $r['attended'];?></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <div class="pct-bar"><div class="pct-fill" style="width:<?php echo min(100,$r['pct']);?>%;background:#e53e3e"></div></div>
                            <strong style="color:#e53e3e"><?php echo $r['pct'];?>%</strong>
                        </div>
                    </td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
            </div>
        </div>
        <?php endif;?>

        <div class="charts-grid" style="gap:20px;margin-bottom:20px;">
        <!-- By course -->
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-book-fill"></i> Attendance by Course</div></div>
            <div class="table-wrap"><table><thead><tr><th>Course</th><th>Students</th><th>Total</th><th>Attendance %</th></tr></thead><tbody>
            <?php while($c=$by_course->fetch_assoc()): $p=(float)$c['pct']; $col=$p>=75?'#38a169':($p>=60?'#d69e2e':'#e53e3e'); ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($c['course_name']);?></strong><br><small style="color:var(--text-muted)"><?php echo htmlspecialchars($c['course_code']??'');?></small></td>
                <td><?php echo $c['students'];?></td>
                <td><?php echo $c['total'];?></td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div class="pct-bar"><div class="pct-fill" style="width:<?php echo min(100,$p);?>%;background:<?php echo $col;?>"></div></div>
                        <strong style="color:<?php echo $col;?>"><?php echo $p;?>%</strong>
                    </div>
                </td>
            </tr>
            <?php endwhile;?>
            </tbody></table></div>
        </div>
        <!-- All students -->
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-people-fill"></i> All Students Overview</div></div>
            <div class="table-wrap"><table><thead><tr><th>Student</th><th>Dept</th><th>Total</th><th>%</th></tr></thead><tbody>
            <?php while($s=$all_students->fetch_assoc()): $p=(float)$s['pct']; $col=$p>=75?'#38a169':($p>=60?'#d69e2e':'#e53e3e'); ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($s['full_name']);?></strong><br><small style="color:var(--text-muted)"><?php echo htmlspecialchars($s['reg_number']);?></small></td>
                <td><?php echo htmlspecialchars($s['dept_name']??'—');?></td>
                <td><?php echo $s['total'];?></td>
                <td><strong style="color:<?php echo $col;?>"><?php echo $p;?>%</strong></td>
            </tr>
            <?php endwhile;?>
            </tbody></table></div>
        </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
