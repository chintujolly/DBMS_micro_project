<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'reports';

// ── Summary stats ──────────────────────────────────────────
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM students"))['c'] ?? 0;
$total_courses  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM courses"))['c'] ?? 0;
$total_regs     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM registrations"))['c'] ?? 0;
$total_grades   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM grades"))['c'] ?? 0;

$avg_row  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(marks) a, MAX(marks) mx, MIN(marks) mn FROM grades"));
$avg_marks = round($avg_row['a'] ?? 0, 1);
$max_marks = $avg_row['mx'] ?? 0;
$min_marks = $avg_row['mn'] ?? 0;

$pass_row = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT (SUM(CASE WHEN marks>=40 THEN 1 ELSE 0 END)*100.0/NULLIF(COUNT(*),0)) p FROM grades"));
$pass_pct = round($pass_row['p'] ?? 0, 1);
$fail_pct = round(100 - $pass_pct, 1);

// ── Students per department ────────────────────────────────
$dept_rows  = mysqli_query($conn,
    "SELECT d.dept_name, COUNT(s.student_id) cnt
     FROM departments d LEFT JOIN students s ON d.dept_id=s.dept_id
     GROUP BY d.dept_id, d.dept_name ORDER BY cnt DESC");
$dept_labels = []; $dept_counts = [];
while ($r = mysqli_fetch_assoc($dept_rows)) {
    $dept_labels[] = $r['dept_name'];
    $dept_counts[] = (int)$r['cnt'];
}

// ── Students per course ────────────────────────────────────
$course_rows = mysqli_query($conn,
    "SELECT c.course_name, COUNT(r.reg_id) cnt
     FROM courses c LEFT JOIN registrations r ON c.course_id=r.course_id
     GROUP BY c.course_id, c.course_name ORDER BY cnt DESC LIMIT 8");
$course_labels = []; $course_counts = [];
while ($r = mysqli_fetch_assoc($course_rows)) {
    $course_labels[] = $r['course_name'];
    $course_counts[] = (int)$r['cnt'];
}

// ── Grade distribution ─────────────────────────────────────
$grade_rows = mysqli_query($conn,
    "SELECT grade_letter, COUNT(*) cnt FROM grades GROUP BY grade_letter ORDER BY grade_letter");
$grade_labels = []; $grade_counts = [];
while ($r = mysqli_fetch_assoc($grade_rows)) {
    $grade_labels[] = $r['grade_letter'];
    $grade_counts[] = (int)$r['cnt'];
}

// ── Semester distribution ──────────────────────────────────
$sem_rows = mysqli_query($conn,
    "SELECT semester, COUNT(*) cnt FROM students GROUP BY semester ORDER BY semester");
$sem_labels = []; $sem_counts = [];
while ($r = mysqli_fetch_assoc($sem_rows)) {
    $sem_labels[] = 'Sem ' . $r['semester'];
    $sem_counts[] = (int)$r['cnt'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports — AcadMS</title>
    <link rel="stylesheet" href="css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">

    <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <span class="topbar-title">Reports</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Analytics &rsaquo; Reports</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>Academic Analytics</h1>
                <p>Charts and statistics for student performance and course enrolments.</p>
            </div>

            <!-- Export CSV bar -->
            <div class="export-bar">
                <div class="export-bar-label">
                    <i class="bi bi-download"></i> Export Report (CSV):
                </div>
                <a href="export_csv.php?type=students" class="btn-export btn-export-green">
                    <i class="bi bi-filetype-csv"></i> Students List
                </a>
                <a href="export_csv.php?type=grades" class="btn-export btn-export-blue">
                    <i class="bi bi-filetype-csv"></i> Grades Report
                </a>
                <a href="export_csv.php?type=registrations" class="btn-export btn-export-amber">
                    <i class="bi bi-filetype-csv"></i> Registrations
                </a>
            </div>

            <!-- Summary stats -->
            <div class="stats-grid" style="margin-bottom:24px;">
                <div class="stat-card blue delay-1">
                    <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                    <div class="stat-label">Total Students</div>
                    <div class="stat-value" data-count="<?php echo (int)$total_students; ?>">0</div>
                </div>
                <div class="stat-card teal delay-2">
                    <div class="stat-icon"><i class="bi bi-book-fill"></i></div>
                    <div class="stat-label">Total Courses</div>
                    <div class="stat-value" data-count="<?php echo (int)$total_courses; ?>">0</div>
                </div>
                <div class="stat-card green delay-3">
                    <div class="stat-icon"><i class="bi bi-patch-check-fill"></i></div>
                    <div class="stat-label">Pass Rate</div>
                    <div class="stat-value"><?php echo $pass_pct; ?>%</div>
                </div>
                <div class="stat-card indigo delay-4">
                    <div class="stat-icon"><i class="bi bi-calculator-fill"></i></div>
                    <div class="stat-label">Avg Marks</div>
                    <div class="stat-value"><?php echo $avg_marks; ?></div>
                </div>
                <div class="stat-card amber delay-5">
                    <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
                    <div class="stat-label">Highest Marks</div>
                    <div class="stat-value"><?php echo (int)$max_marks; ?></div>
                </div>
                <div class="stat-card rose delay-6">
                    <div class="stat-icon"><i class="bi bi-graph-down"></i></div>
                    <div class="stat-label">Lowest Marks</div>
                    <div class="stat-value"><?php echo (int)$min_marks; ?></div>
                </div>
            </div>

            <!-- Charts row 1 -->
            <div class="charts-grid" style="margin-bottom:20px;">

                <!-- Pass / Fail donut -->
                <div class="content-card">
                    <div class="card-header">
                        <div class="card-header-title"><i class="bi bi-pie-chart-fill"></i> Pass vs Fail</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height:260px;">
                            <canvas id="passFailChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Grade distribution bar -->
                <div class="content-card">
                    <div class="card-header">
                        <div class="card-header-title"><i class="bi bi-bar-chart-fill"></i> Grade Distribution</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height:260px;">
                            <canvas id="gradeChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Charts row 2 -->
            <div class="charts-grid" style="margin-bottom:20px;">

                <!-- Students per department -->
                <div class="content-card">
                    <div class="card-header">
                        <div class="card-header-title"><i class="bi bi-building"></i> Students per Department</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height:260px;">
                            <canvas id="deptChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Students per course -->
                <div class="content-card">
                    <div class="card-header">
                        <div class="card-header-title"><i class="bi bi-book"></i> Registrations per Course</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height:260px;">
                            <canvas id="courseChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Semester distribution -->
            <?php if (!empty($sem_labels)): ?>
            <div class="content-card">
                <div class="card-header">
                    <div class="card-header-title"><i class="bi bi-layers"></i> Students by Semester</div>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height:200px;">
                        <canvas id="semChart"></canvas>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
        <?php include 'includes/footer.php'; ?>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="js/app.js"></script>
<script>
// ── Chart defaults ──────────────────────────────────────────
Chart.defaults.font.family = "'DM Sans', system-ui, sans-serif";
Chart.defaults.font.size   = 12;
Chart.defaults.color       = '#718096';

const COLORS = [
    '#3182ce','#38b2ac','#d69e2e','#e53e3e','#805ad5',
    '#dd6b20','#38a169','#e2628a','#4299e1','#667eea'
];

// Pass / Fail donut
new Chart(document.getElementById('passFailChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pass', 'Fail'],
        datasets: [{
            data: [<?php echo $pass_pct; ?>, <?php echo $fail_pct; ?>],
            backgroundColor: ['#38a169','#e53e3e'],
            borderWidth: 0, hoverOffset: 8
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 16, boxWidth: 12 } },
            tooltip: { callbacks: { label: ctx => ` ${ctx.parsed}%` } }
        }
    }
});

// Grade distribution
new Chart(document.getElementById('gradeChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($grade_labels); ?>,
        datasets: [{
            label: 'Students',
            data: <?php echo json_encode($grade_counts); ?>,
            backgroundColor: COLORS,
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#edf2f7' }, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        }
    }
});

// Department chart
new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($dept_labels); ?>,
        datasets: [{
            label: 'Students',
            data: <?php echo json_encode($dept_counts); ?>,
            backgroundColor: '#3182ce',
            hoverBackgroundColor: '#2b6cb0',
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color: '#edf2f7' }, ticks: { stepSize: 1 } },
            y: { grid: { display: false } }
        }
    }
});

// Course chart
new Chart(document.getElementById('courseChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($course_labels); ?>,
        datasets: [{
            label: 'Registrations',
            data: <?php echo json_encode($course_counts); ?>,
            backgroundColor: '#38b2ac',
            hoverBackgroundColor: '#2c7a7b',
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, grid: { color: '#edf2f7' }, ticks: { stepSize: 1 } },
            y: { grid: { display: false } }
        }
    }
});

// Semester chart
<?php if (!empty($sem_labels)): ?>
new Chart(document.getElementById('semChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($sem_labels); ?>,
        datasets: [{
            label: 'Students',
            data: <?php echo json_encode($sem_counts); ?>,
            backgroundColor: COLORS,
            borderRadius: 6, borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#edf2f7' }, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        }
    }
});
<?php endif; ?>
</script>
</body>
</html>
