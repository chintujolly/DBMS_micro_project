<?php
// includes/sidebar.php — Admin sidebar
// BASE_URL must be defined before including this file:
//   Root pages: define('BASE_URL', '');
//   admin/ subpages: define('BASE_URL', '../');
if (!isset($active_page)) $active_page = '';
$_base = defined('BASE_URL') ? BASE_URL : '';

$nav = [
    ['id'=>'dashboard',     'href'=>'dashboard.php',                'icon'=>'grid-2',         'label'=>'Dashboard'],
    ['id'=>'add_student',   'href'=>'add_student.php',              'icon'=>'person-plus',    'label'=>'Add Student'],
    ['id'=>'view_students', 'href'=>'view_students.php',            'icon'=>'people',         'label'=>'View Students'],
    ['id'=>'register',      'href'=>'register_course.php',          'icon'=>'journal-plus',   'label'=>'Register Course'],
    ['id'=>'marks',         'href'=>'add_marks.php',                'icon'=>'pencil-square',  'label'=>'Add Marks'],
    ['id'=>'attendance',    'href'=>'admin/attendance_reports.php', 'icon'=>'calendar-check', 'label'=>'Attendance'],
    ['id'=>'reports',       'href'=>'reports.php',                  'icon'=>'bar-chart-line', 'label'=>'Reports'],
    ['id'=>'audit',         'href'=>'admin/audit_log.php',          'icon'=>'journal-text',   'label'=>'Audit Logs'],
    ['id'=>'profile',       'href'=>'admin_profile.php',            'icon'=>'person-circle',  'label'=>'My Profile'],
];
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="brand-text">
            <span class="brand-name">AcadMS</span>
            <span class="brand-sub">Admin Portal</span>
        </div>
    </div>

    <!-- Clickable user pill → profile page -->
    <a href="<?php echo $_base; ?>admin_profile.php" class="sidebar-user"
       style="text-decoration:none;display:flex;align-items:center;gap:10px;cursor:pointer;transition:background 0.18s;"
       onmouseover="this.style.background='rgba(255,255,255,0.07)'"
       onmouseout="this.style.background=''">
        <div class="user-avatar"><i class="bi bi-shield-fill"></i></div>
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
            <span class="user-role">Administrator</span>
        </div>
        <i class="bi bi-chevron-right" style="margin-left:auto;font-size:0.65rem;color:rgba(255,255,255,0.25);"></i>
    </a>

    <div class="nav-section-label"><i class="bi bi-grid-3x3-gap"></i>&nbsp;NAVIGATION</div>
    <nav class="sidebar-nav">
        <?php foreach ($nav as $item): ?>
        <a href="<?php echo $_base . $item['href']; ?>"
           class="nav-item <?php echo ($active_page === $item['id']) ? 'active' : ''; ?>">
            <i class="bi bi-<?php echo $item['icon']; ?> nav-icon"></i>
            <span class="nav-label"><?php echo $item['label']; ?></span>
            <?php if ($active_page === $item['id']): ?><span class="nav-indicator"></span><?php endif; ?>
        </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?php echo $_base; ?>logout.php" class="nav-item nav-logout" onclick="return confirm('Logout?');">
            <i class="bi bi-box-arrow-left nav-icon"></i>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</aside>
