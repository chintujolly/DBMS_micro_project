<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'add_student';

$success_message = "";
$error_message   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_number = trim($_POST['reg_number'] ?? '');
    $full_name  = trim($_POST['full_name']  ?? '');
    $email      = trim($_POST['email']      ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $dept_id    = (int)($_POST['dept_id']   ?? 0);
    $join_year  = (int)($_POST['join_year'] ?? 0);
    $semester   = (int)($_POST['semester']  ?? 0);
    $gender     = trim($_POST['gender']     ?? '');

    // Prepared statement — prevents SQL injection
    $stmt = $conn->prepare(
        "INSERT INTO students (reg_number, full_name, email, phone, dept_id, join_year, semester, gender)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param('ssssiiss', $reg_number, $full_name, $email, $phone, $dept_id, $join_year, $semester, $gender);

    try {
        $stmt->execute();
        $new_student_id = $conn->insert_id;
        // Auto-create login account for student
        $acc = $conn->prepare("INSERT IGNORE INTO student_accounts (student_id, password) VALUES (?, 'student123')");
        $acc->bind_param('i', $new_student_id);
        $acc->execute();
        $acc->close();
        $success_message = "Student registered successfully! Default password: student123";
    } catch (mysqli_sql_exception $e) {
        $error_message = "Registration number already exists or an error occurred.";
    }
    $stmt->close();
}

$dept_result = $conn->query("SELECT dept_id, dept_name FROM departments ORDER BY dept_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student — AcadMS</title>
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
                <span class="topbar-title">Add Student</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Students &rsaquo; Add New</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
                <a href="view_students.php" class="btn btn-ghost btn-sm">
                    <i class="bi bi-people"></i> View All
                </a>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>Register New Student</h1>
                <p>Fill in the form below to add a student to the system.</p>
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

            <div class="content-card">
                <div class="card-header">
                    <div class="card-header-title">
                        <i class="bi bi-person-plus-fill"></i> Student Details
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="add_student.php">
                        <div class="form-grid">

                            <div class="form-group">
                                <label class="form-label">Registration Number *</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-hash"></i>
                                    <input type="text" name="reg_number" class="form-control"
                                           placeholder="e.g. REG2024001" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-person"></i>
                                    <input type="text" name="full_name" class="form-control"
                                           placeholder="e.g. Arjun Sharma" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" name="email" class="form-control"
                                           placeholder="e.g. arjun@email.com" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone Number</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-telephone"></i>
                                    <input type="text" name="phone" class="form-control"
                                           placeholder="e.g. 9876543210">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Department *</label>
                                <select name="dept_id" class="form-control" required>
                                    <option value="">— Select Department —</option>
                                    <?php while ($dept = $dept_result->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['dept_id']; ?>">
                                        <?php echo htmlspecialchars($dept['dept_name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Join Year *</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-calendar3"></i>
                                    <input type="number" name="join_year" class="form-control"
                                           min="2000" max="2099"
                                           placeholder="e.g. 2024" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Semester *</label>
                                <select name="semester" class="form-control" required>
                                    <option value="">— Select Semester —</option>
                                    <?php for ($s=1; $s<=8; $s++): ?>
                                    <option value="<?php echo $s; ?>">Semester <?php echo $s; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender *</label>
                                <select name="gender" class="form-control" required>
                                    <option value="">— Select Gender —</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                        </div>

                        <div style="margin-top:24px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-person-check-fill"></i> Register Student
                            </button>
                            <button type="reset" class="btn btn-ghost">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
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
