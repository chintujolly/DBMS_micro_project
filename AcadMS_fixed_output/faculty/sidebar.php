<?php if (!isset($fac_active)) $fac_active = ''; ?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="brand-text">
            <span class="brand-name">AcadMS</span>
            <span class="brand-sub">Faculty Portal</span>
        </div>
    </div>

    <!-- Clickable user pill → faculty profile -->
    <a href="faculty_profile.php" class="sidebar-user" style="text-decoration:none; display:flex; align-items:center; gap:10px; cursor:pointer; transition:background 0.18s;" onmouseover="this.style.background='rgba(255,255,255,0.07)'" onmouseout="this.style.background=''">
        <div class="user-avatar" style="background:linear-gradient(135deg,#975a16,#d69e2e);"><i class="bi bi-person-badge-fill"></i></div>
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['faculty_name'] ?? 'Faculty'); ?></span>
            <span class="user-role">Faculty</span>
        </div>
        <i class="bi bi-chevron-right" style="margin-left:auto;font-size:0.65rem;color:rgba(255,255,255,0.25);"></i>
    </a>

    <div class="nav-section-label"><i class="bi bi-grid-3x3-gap"></i>&nbsp;FACULTY MENU</div>
    <nav class="sidebar-nav">
    <?php
    $nav = [
        ['id'=>'dashboard',  'href'=>'dashboard.php',         'icon'=>'grid-2',          'label'=>'Dashboard'],
        ['id'=>'courses',    'href'=>'my_courses.php',         'icon'=>'book',            'label'=>'My Courses'],
        ['id'=>'students',   'href'=>'student_list.php',       'icon'=>'people',          'label'=>'Student List'],
        ['id'=>'marks',      'href'=>'enter_marks.php',        'icon'=>'pencil-square',   'label'=>'Enter Marks'],
        ['id'=>'attendance', 'href'=>'mark_attendance.php',    'icon'=>'calendar-check',  'label'=>'Mark Attendance'],
        ['id'=>'att_report', 'href'=>'attendance_report.php',  'icon'=>'bar-chart-line',  'label'=>'Attendance Report'],
        ['id'=>'profile',    'href'=>'faculty_profile.php',    'icon'=>'person-circle',   'label'=>'My Profile'],
    ];
    foreach ($nav as $item):
    ?>
    <a href="<?php echo $item['href']; ?>" class="nav-item <?php echo ($fac_active === $item['id']) ? 'active' : ''; ?>">
        <i class="bi bi-<?php echo $item['icon']; ?> nav-icon"></i>
        <span class="nav-label"><?php echo $item['label']; ?></span>
        <?php if ($fac_active === $item['id']): ?><span class="nav-indicator"></span><?php endif; ?>
    </a>
    <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="nav-item nav-logout" onclick="return confirm('Logout?');">
            <i class="bi bi-box-arrow-left nav-icon"></i>
            <span class="nav-label">Logout</span>
        </a>
    </div>
</aside>
