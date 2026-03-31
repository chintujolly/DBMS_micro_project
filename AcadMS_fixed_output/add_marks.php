<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'marks';

$success_message = "";
$error_message   = "";

function calculate_grade($marks) {
    if ($marks >= 90) return ['grade_letter' => 'O',  'grade_point' => 10.0];
    if ($marks >= 80) return ['grade_letter' => 'A+', 'grade_point' => 9.0];
    if ($marks >= 70) return ['grade_letter' => 'A',  'grade_point' => 8.0];
    if ($marks >= 60) return ['grade_letter' => 'B+', 'grade_point' => 7.0];
    if ($marks >= 50) return ['grade_letter' => 'B',  'grade_point' => 6.0];
    if ($marks >= 40) return ['grade_letter' => 'C',  'grade_point' => 5.0];
    return                   ['grade_letter' => 'F',  'grade_point' => 0.0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_id    = (int)($_POST['reg_id']    ?? 0);
    $marks     = (int)($_POST['marks']     ?? 0);
    $exam_date = trim($_POST['exam_date']  ?? '');
    $remarks   = trim($_POST['remarks']    ?? '');

    $grade        = calculate_grade($marks);
    $grade_letter = $grade['grade_letter'];
    $grade_point  = $grade['grade_point'];

    // Prepared statement — prevents SQL injection
    $stmt = $conn->prepare(
        "INSERT INTO grades (reg_id, marks, grade_letter, grade_point, exam_date, remarks)
         VALUES (?, ?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE marks=VALUES(marks), grade_letter=VALUES(grade_letter),
         grade_point=VALUES(grade_point), exam_date=VALUES(exam_date), remarks=VALUES(remarks)"
    );
    $stmt->bind_param('iisdss', $reg_id, $marks, $grade_letter, $grade_point, $exam_date, $remarks);

    try {
        $stmt->execute();
        $success_message = "Marks saved! Grade: <strong>" . htmlspecialchars($grade_letter) . "</strong> (GP: $grade_point)";
    } catch (mysqli_sql_exception $e) {
        $error_message = "Failed to save marks. Please try again.";
    }
    $stmt->close();
}

$reg_result = $conn->query("
    SELECT r.reg_id, s.full_name, c.course_name
    FROM registrations r
    JOIN students s ON r.student_id = s.student_id
    JOIN courses  c ON r.course_id  = c.course_id
    ORDER BY s.full_name, c.course_name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Marks — AcadMS</title>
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
                <span class="topbar-title">Add Marks</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Marks &rsaquo; Enter Marks</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>Enter Exam Marks</h1>
                <p>Select a registration and enter the student's marks. Grades are auto-calculated.</p>
            </div>

            <?php if ($success_message): ?>
            <div class="alert alert-success" data-autohide>
                <i class="bi bi-check-circle-fill"></i> <?php echo $success_message; ?>
            </div>
            <?php endif; ?>
            <?php if ($error_message): ?>
            <div class="alert alert-danger" data-autohide>
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>

            <!-- Grade reference card -->
            <div class="content-card" style="margin-bottom:18px;">
                <div class="card-header">
                    <div class="card-header-title">
                        <i class="bi bi-info-circle"></i> Grade Scale Reference
                    </div>
                </div>
                <div class="card-body" style="padding:14px 22px;">
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?php
                        $grades = [
                            ['O','90–100','#276749','#f0fff4'],
                            ['A+','80–89','#2b6cb0','#ebf4ff'],
                            ['A','70–79','#2c7a7b','#e6fffa'],
                            ['B+','60–69','#975a16','#fffff0'],
                            ['B','50–59','#5a67d8','#ebf4ff'],
                            ['C','40–49','#d97706','#fffbeb'],
                            ['F','< 40','#c53030','#fff5f5'],
                        ];
                        foreach ($grades as [$gl, $range, $c, $bg]):
                        ?>
                        <span style="background:<?php echo $bg; ?>;color:<?php echo $c; ?>;
                                     border:1px solid <?php echo $c; ?>22;
                                     border-radius:8px;padding:5px 10px;font-size:0.78rem;font-weight:700;">
                            <?php echo $gl; ?> <span style="font-weight:400;opacity:.7"><?php echo $range; ?></span>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="content-card" style="max-width:560px;">
                <div class="card-header">
                    <div class="card-header-title">
                        <i class="bi bi-pencil-square"></i> Marks Entry
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="add_marks.php">
                        <div class="form-grid cols-1">

                            <div class="form-group">
                                <label class="form-label">Student — Course Registration *</label>
                                <select name="reg_id" class="form-control" required>
                                    <option value="">— Select student &amp; course —</option>
                                    <?php while ($r = $reg_result->fetch_assoc()): ?>
                                    <option value="<?php echo $r['reg_id']; ?>">
                                        <?php echo htmlspecialchars($r['full_name'] . ' → ' . $r['course_name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Marks (0–100) *</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-123"></i>
                                    <input type="number" name="marks" class="form-control"
                                           min="0" max="100" placeholder="e.g. 75" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Exam Date *</label>
                                <input type="date" name="exam_date" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Remarks</label>
                                <input type="text" name="remarks" class="form-control"
                                       placeholder="Optional remarks…">
                            </div>

                        </div>
                        <div style="margin-top:24px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save-fill"></i> Save Marks
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <?php include 'includes/footer.php'; ?>
    </main>
</div>

<script src="js/app.js"></script>
</body>
</html>
