<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'reports';

$selected_course = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

// All OOP fetch — no mixing with procedural mysqli_*
$courses_result = $conn->query("SELECT course_id, course_name FROM courses ORDER BY course_name");

// Main grade results — use prepared statement when filter is active
if ($selected_course > 0) {
    $stmt = $conn->prepare("
        SELECT s.full_name, c.course_name, g.marks, g.grade_letter, g.grade_point, g.exam_date
        FROM students s
        JOIN registrations r ON s.student_id = r.student_id
        JOIN courses c ON r.course_id = c.course_id
        LEFT JOIN grades g ON r.reg_id = g.reg_id
        WHERE r.course_id = ?
        ORDER BY s.full_name
    ");
    $stmt->bind_param('i', $selected_course);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query("
        SELECT s.full_name, c.course_name, g.marks, g.grade_letter, g.grade_point, g.exam_date
        FROM students s
        JOIN registrations r ON s.student_id = r.student_id
        JOIN courses c ON r.course_id = c.course_id
        LEFT JOIN grades g ON r.reg_id = g.reg_id
        ORDER BY s.full_name
    ");
}

// Stats — use prepared statement when filter is active
if ($selected_course > 0) {
    $stmt = $conn->prepare("
        SELECT COUNT(*) AS total_records,
               AVG(marks) AS avg_marks,
               MAX(marks) AS highest_marks,
               MIN(marks) AS lowest_marks,
               (SUM(CASE WHEN marks >= 40 THEN 1 ELSE 0 END) / COUNT(*) * 100) AS pass_percentage
        FROM grades
        WHERE reg_id IN (SELECT reg_id FROM registrations WHERE course_id = ?)
    ");
    $stmt->bind_param('i', $selected_course);
    $stmt->execute();
    $stats = $stmt->get_result()->fetch_assoc();
    $stmt->close();
} else {
    $stats = $conn->query("
        SELECT COUNT(*) AS total_records,
               AVG(marks) AS avg_marks,
               MAX(marks) AS highest_marks,
               MIN(marks) AS lowest_marks,
               (SUM(CASE WHEN marks >= 40 THEN 1 ELSE 0 END) / COUNT(*) * 100) AS pass_percentage
        FROM grades
    ")->fetch_assoc();
}

// Grade distribution — use prepared statement when filter is active
if ($selected_course > 0) {
    $stmt = $conn->prepare("
        SELECT grade_letter, COUNT(*) AS grade_count FROM grades
        WHERE reg_id IN (SELECT reg_id FROM registrations WHERE course_id = ?)
        GROUP BY grade_letter ORDER BY grade_letter
    ");
    $stmt->bind_param('i', $selected_course);
    $stmt->execute();
    $grade_dist_result = $stmt->get_result();
    $stmt->close();
} else {
    $grade_dist_result = $conn->query(
        "SELECT grade_letter, COUNT(*) AS grade_count FROM grades GROUP BY grade_letter ORDER BY grade_letter"
    );
}

$grade_labels = []; $grade_counts = [];
while ($gd_row = $grade_dist_result->fetch_assoc()) {
    $grade_labels[] = $gd_row['grade_letter'];
    $grade_counts[] = (int)$gd_row['grade_count'];
}
$chart_labels = json_encode($grade_labels);
$chart_data   = json_encode($grade_counts);

function grade_color($gl) {
    $map = ['O'=>'badge-green','A+'=>'badge-blue','A'=>'badge-teal',
            'B+'=>'badge-blue','B'=>'badge-blue','C'=>'badge-amber','F'=>'badge-red'];
    return $map[$gl] ?? 'badge-blue';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Report — AcadMS</title>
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
                <span class="topbar-title">Academic Report</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Reports &rsaquo; Academic</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>Academic Report</h1>
                <p>Grade-wise performance report with statistics and distribution chart.</p>
            </div>

            <!-- Filter -->
            <div class="content-card" style="margin-bottom:16px;">
                <div class="card-body" style="padding:14px 22px;">
                    <form method="GET" action="academic_report.php">
                        <div class="search-row">
                            <label class="form-label" style="white-space:nowrap;margin-bottom:0;">Filter by Course:</label>
                            <select name="course_id" class="form-control" style="max-width:260px;">
                                <option value="0">— All Courses —</option>
                                <?php while ($c = $courses_result->fetch_assoc()):
                                    $sel = ($selected_course == $c['course_id']) ? 'selected' : ''; ?>
                                <option value="<?php echo $c['course_id']; ?>" <?php echo $sel; ?>>
                                    <?php echo htmlspecialchars($c['course_name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-funnel"></i> Apply
                            </button>
                            <a href="academic_report.php" class="btn btn-ghost btn-sm">
                                <i class="bi bi-x-circle"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stats row -->
            <div class="stats-grid" style="margin-bottom:18px;">
                <div class="stat-card blue delay-1">
                    <div class="stat-icon"><i class="bi bi-journal-text"></i></div>
                    <div class="stat-label">Total Records</div>
                    <div class="stat-value"><?php echo (int)($stats['total_records'] ?? 0); ?></div>
                </div>
                <div class="stat-card teal delay-2">
                    <div class="stat-icon"><i class="bi bi-calculator"></i></div>
                    <div class="stat-label">Avg Marks</div>
                    <div class="stat-value"><?php echo number_format($stats['avg_marks'] ?? 0, 1); ?></div>
                </div>
                <div class="stat-card green delay-3">
                    <div class="stat-icon"><i class="bi bi-graph-up"></i></div>
                    <div class="stat-label">Highest</div>
                    <div class="stat-value"><?php echo (int)($stats['highest_marks'] ?? 0); ?></div>
                </div>
                <div class="stat-card rose delay-4">
                    <div class="stat-icon"><i class="bi bi-graph-down"></i></div>
                    <div class="stat-label">Lowest</div>
                    <div class="stat-value"><?php echo (int)($stats['lowest_marks'] ?? 0); ?></div>
                </div>
                <div class="stat-card amber delay-5">
                    <div class="stat-icon"><i class="bi bi-patch-check"></i></div>
                    <div class="stat-label">Pass %</div>
                    <div class="stat-value"><?php echo number_format($stats['pass_percentage'] ?? 0, 1); ?>%</div>
                </div>
            </div>

            <div class="charts-grid" style="margin-bottom:18px;">

                <!-- Grade results table -->
                <div class="content-card">
                    <div class="card-header">
                        <div class="card-header-title">
                            <i class="bi bi-table"></i> Grade Results
                        </div>
                        <span class="badge badge-blue"><?php echo $result->num_rows; ?> records</span>
                    </div>
                    <div class="table-wrap" style="max-height:380px;overflow-y:auto;">
                        <?php if ($result->num_rows > 0): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Marks</th>
                                    <th>Grade</th>
                                    <th>GP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; while ($r = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($r['full_name']); ?></strong></td>
                                    <td style="color:var(--text-muted);font-size:0.82rem"><?php echo htmlspecialchars($r['course_name']); ?></td>
                                    <td><strong><?php echo (int)$r['marks']; ?></strong></td>
                                    <td><span class="badge <?php echo grade_color($r['grade_letter']); ?>"><?php echo htmlspecialchars($r['grade_letter']); ?></span></td>
                                    <td><?php echo htmlspecialchars($r['grade_point']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-journal-x"></i>
                            <p>No grade records found.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Grade distribution chart -->
                <div class="content-card">
                    <div class="card-header">
                        <div class="card-header-title">
                            <i class="bi bi-bar-chart-fill"></i> Grade Distribution
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($grade_labels)): ?>
                        <div class="chart-container" style="height:300px;">
                            <canvas id="gradeChart"></canvas>
                        </div>
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="bi bi-bar-chart"></i>
                            <p>No data to display chart.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
        <?php include 'includes/footer.php'; ?>
    </main>
</div>

<?php if (!empty($grade_labels)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'DM Sans', system-ui, sans-serif";
Chart.defaults.color = '#718096';
const COLORS = ['#38a169','#2b6cb0','#38b2ac','#d69e2e','#5a67d8','#dd6b20','#e53e3e'];
new Chart(document.getElementById('gradeChart'), {
    type: 'bar',
    data: {
        labels: <?php echo $chart_labels; ?>,
        datasets: [{
            label: 'Students',
            data: <?php echo $chart_data; ?>,
            backgroundColor: COLORS,
            borderRadius: 8, borderSkipped: false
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
</script>
<?php endif; ?>

<script src="js/app.js"></script>
</body>
</html>
