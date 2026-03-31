<?php
define('BASE_URL','../');
$required_role='admin';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$active_page='audit';

$logs=$conn->query("SELECT al.*,u.username FROM audit_log al LEFT JOIN users u ON al.user_id=u.user_id ORDER BY al.log_id DESC LIMIT 100");
$total_logs=$conn->query("SELECT COUNT(*) c FROM audit_log")->fetch_assoc()['c']??0;
?><!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Audit Log — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include '../includes/sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">Audit Log</span><span class="topbar-breadcrumb">Admin &rsaquo; Audit Logs</span></div>
        <div class="topbar-right"><span class="badge badge-blue"><?php echo $total_logs;?> total entries</span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Activity Audit Log</h1><p>Track all actions performed in the system. Showing last 100 entries.</p></div>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-journal-text"></i> Recent Activity</div></div>
            <div class="table-wrap">
                <?php if($logs->num_rows>0): ?>
                <table><thead><tr><th>#</th><th>Time</th><th>User</th><th>Action</th><th>Table</th><th>Record ID</th></tr></thead><tbody>
                <?php while($log=$logs->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $log['log_id'];?></td>
                    <td style="color:var(--text-muted);font-size:0.8rem;white-space:nowrap"><?php echo $log['log_time'];?></td>
                    <td><span class="badge badge-teal"><?php echo htmlspecialchars($log['username']??'System');?></span></td>
                    <td><?php echo htmlspecialchars($log['action']);?></td>
                    <td><?php echo htmlspecialchars($log['table_name']??'—');?></td>
                    <td><?php echo $log['record_id']??'—';?></td>
                </tr>
                <?php endwhile;?>
                </tbody></table>
                <?php else: ?><div class="empty-state"><i class="bi bi-journal"></i><p>No audit log entries yet.</p></div><?php endif;?>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
