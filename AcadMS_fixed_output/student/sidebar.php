<?php if (!isset($stu_active)) $stu_active = ''; ?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="brand-text">
            <span class="brand-name">AcadMS</span>
            <span class="brand-sub">Student Portal</span>
        </div>
    </div>

    <!-- Clickable user pill → student profile -->
    <a href="profile.php" class="sidebar-user" style="text-decoration:none; display:flex; align-items:center; gap:10px; cursor:pointer; transition:background 0.18s;" onmouseover="this.style.background='rgba(255,255,255,0.07)'" onmouseout="this.style.background=''">
        <div class="user-avatar" style="background:linear-gradient(135deg,#285e61,#38b2ac);"><i class="bi bi-mortarboard-fill"></i></div>
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['student_name'] ?? 'Student'); ?></span>
            <span class="user-role"><?php echo htmlspecialchars($_SESSION['student_regnum'] ?? ''); ?></span>
        </div>
        <i class="bi bi-chevron-right" style="margin-left:auto;font-size:0.65rem;color:rgba(255,255,255,0.25);"></i>
    </a>

    <div class="nav-section-label"><i class="bi bi-grid-3x3-gap"></i>&nbsp;STUDENT MENU</div>
    <nav class="sidebar-nav">
    <?php
    $nav = [
        ['id'=>'dashboard',  'href'=>'dashboard.php',  'icon'=>'grid-2',         'label'=>'Dashboard'],
        ['id'=>'courses',    'href'=>'my_courses.php',  'icon'=>'book',           'label'=>'My Courses'],
        ['id'=>'grades',     'href'=>'my_grades.php',   'icon'=>'award',          'label'=>'My Grades'],
        ['id'=>'attendance', 'href'=>'attendance.php',  'icon'=>'calendar-check', 'label'=>'Attendance'],
        ['id'=>'transcript', 'href'=>'transcript.php',  'icon'=>'file-text',      'label'=>'Transcript'],
        ['id'=>'profile',    'href'=>'profile.php',     'icon'=>'person-circle',  'label'=>'My Profile'],
    ];
    foreach ($nav as $item):
    ?>
    <a href="<?php echo $item['href']; ?>" class="nav-item <?php echo ($stu_active === $item['id']) ? 'active' : ''; ?>">
        <i class="bi bi-<?php echo $item['icon']; ?> nav-icon"></i>
        <span class="nav-label"><?php echo $item['label']; ?></span>
        <?php if ($stu_active === $item['id']): ?><span class="nav-indicator"></span><?php endif; ?>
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
