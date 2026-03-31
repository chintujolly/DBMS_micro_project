<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'view_students';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: view_students.php'); exit(); }

// Fetch student using prepared statement
$stmt = $conn->prepare("
    SELECT student_id, reg_number, full_name, email, phone,
           dept_id, join_year, semester, gender
    FROM students WHERE student_id = ?
");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) { header('Location: view_students.php'); exit(); }

if (isset($_POST['update'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $dept_id   = (int)($_POST['dept_id']  ?? 0);
    $join_year = (int)($_POST['join_year']?? 0);
    $semester  = (int)($_POST['semester'] ?? 0);
    $gender    = trim($_POST['gender']    ?? '');

    // Prepared statement — prevents SQL injection
    $stmt = $conn->prepare("
        UPDATE students
        SET full_name=?, email=?, phone=?, dept_id=?, join_year=?, semester=?, gender=?
        WHERE student_id=?
    ");
    $stmt->bind_param('sssiiisi', $full_name, $email, $phone, $dept_id, $join_year, $semester, $gender, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: view_students.php?updated=success");
    exit();
}

$dept_result = $conn->query("SELECT dept_id, dept_name FROM departments ORDER BY dept_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student — AcadMS</title>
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
                <span class="topbar-title">Edit Student</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Students &rsaquo; Edit</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
                <a href="view_students.php" class="btn btn-ghost btn-sm">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>Edit Student</h1>
                <p>Editing record for: <strong><?php echo htmlspecialchars($row['full_name']); ?></strong></p>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <div class="card-header-title">
                        <i class="bi bi-pencil-fill"></i> Student Information
                    </div>
                    <span class="badge badge-blue">ID: <?php echo $row['student_id']; ?></span>
                </div>
                <div class="card-body">
                    <form method="POST" action="update_student.php?id=<?php echo $id; ?>">
                        <div class="form-grid">

                            <div class="form-group">
                                <label class="form-label">Registration Number</label>
                                <input type="text" class="form-control"
                                       value="<?php echo htmlspecialchars($row['reg_number']); ?>"
                                       disabled style="opacity:.6;cursor:not-allowed;">
                                <small style="font-size:0.70rem;color:var(--text-muted)">Reg. number cannot be changed.</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control"
                                       value="<?php echo htmlspecialchars($row['full_name']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control"
                                       value="<?php echo htmlspecialchars($row['email']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control"
                                       value="<?php echo htmlspecialchars($row['phone']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Department *</label>
                                <select name="dept_id" class="form-control" required>
                                    <?php while ($dept = $dept_result->fetch_assoc()): ?>
                                    <option value="<?php echo $dept['dept_id']; ?>"
                                        <?php echo ($dept['dept_id'] == $row['dept_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept['dept_name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Join Year *</label>
                                <input type="number" name="join_year" class="form-control"
                                       value="<?php echo htmlspecialchars($row['join_year']); ?>"
                                       min="2000" max="2099" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Semester *</label>
                                <select name="semester" class="form-control" required>
                                    <?php for ($s=1; $s<=8; $s++): ?>
                                    <option value="<?php echo $s; ?>"
                                        <?php echo ($s == $row['semester']) ? 'selected' : ''; ?>>
                                        Semester <?php echo $s; ?>
                                    </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender *</label>
                                <select name="gender" class="form-control" required>
                                    <?php foreach (['Male','Female','Other'] as $g): ?>
                                    <option value="<?php echo $g; ?>"
                                        <?php echo ($g == $row['gender']) ? 'selected' : ''; ?>>
                                        <?php echo $g; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>

                        <div style="margin-top:24px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                            <button type="submit" name="update" class="btn btn-success">
                                <i class="bi bi-save-fill"></i> Save Changes
                            </button>
                            <a href="view_students.php" class="btn btn-ghost">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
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
