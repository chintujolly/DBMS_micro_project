<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'register';

$success_message = "";
$error_message   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)($_POST['student_id'] ?? 0);
    $course_id  = (int)($_POST['course_id']  ?? 0);

    // Prepared statement — prevents SQL injection
    $stmt = $conn->prepare("INSERT IGNORE INTO registrations (student_id, course_id) VALUES (?, ?)");
    $stmt->bind_param('ii', $student_id, $course_id);

    try {
        $stmt->execute();
        $success_message = "Student registered to course successfully!";
    } catch (mysqli_sql_exception $e) {
        $error_message = "Registration failed. This student may already be registered for this course.";
    }
    $stmt->close();
}

$students_result = $conn->query("SELECT student_id, full_name, reg_number FROM students ORDER BY full_name");
$courses_result  = $conn->query("SELECT course_id, course_name FROM courses ORDER BY course_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Course — AcadMS</title>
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
                <span class="topbar-title">Register Course</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Course Registration</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>Course Registration</h1>
                <p>Enrol a student into an available course.</p>
            </div>

            <?php if ($success_message): ?>
            <div class="alert alert-success" data-autohide>
                <i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
            <?php endif; ?>
            <?php if ($error_message): ?>
            <div class="alert alert-danger" data-autohide>
                <i class="bi bi-exclamation-circle-fill"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
            <?php endif; ?>

            <div class="content-card" style="max-width:560px;">
                <div class="card-header">
                    <div class="card-header-title">
                        <i class="bi bi-journal-plus"></i> Enrol Student
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="register_course.php">
                        <div class="form-grid cols-1">

                            <div class="form-group">
                                <label class="form-label">Select Student *</label>
                                <select name="student_id" class="form-control" required>
                                    <option value="">— Choose a student —</option>
                                    <?php while ($s = $students_result->fetch_assoc()): ?>
                                    <option value="<?php echo $s['student_id']; ?>">
                                        <?php echo htmlspecialchars($s['full_name'] . ' (' . $s['reg_number'] . ')'); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Select Course *</label>
                                <select name="course_id" class="form-control" required>
                                    <option value="">— Choose a course —</option>
                                    <?php while ($c = $courses_result->fetch_assoc()): ?>
                                    <option value="<?php echo $c['course_id']; ?>">
                                        <?php echo htmlspecialchars($c['course_name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                        </div>
                        <div style="margin-top:24px;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-journal-check"></i> Register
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
