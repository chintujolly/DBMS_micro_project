<?php
define('BASE_URL', '');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';

$active_page = 'view_students';

// Search & filter (GET)
$search_name = isset($_GET['search_name']) ? trim($_GET['search_name']) : '';
$filter_dept = isset($_GET['dept_id'])     ? trim($_GET['dept_id'])     : '';

$where_clauses = [];
if ($search_name !== '') {
    $search_escaped  = mysqli_real_escape_string($conn, $search_name);
    $where_clauses[] = "s.full_name LIKE '%$search_escaped%'";
}
if ($filter_dept !== '') {
    $dept_escaped    = mysqli_real_escape_string($conn, $filter_dept);
    $where_clauses[] = "s.dept_id = '$dept_escaped'";
}
$where_sql = count($where_clauses) > 0 ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

$result = mysqli_query($conn, "
    SELECT s.student_id, s.reg_number, s.full_name, s.email, s.phone,
           s.join_year, s.semester, s.gender,
           d.dept_name
    FROM students s
    LEFT JOIN departments d ON s.dept_id = d.dept_id
    $where_sql
    ORDER BY s.student_id DESC
");

$dept_list  = mysqli_query($conn, "SELECT dept_id, dept_name FROM departments ORDER BY dept_name");
$total_rows = mysqli_num_rows($result);

$flash = '';
if (isset($_GET['deleted'])) $flash = 'deleted';
if (isset($_GET['updated'])) $flash = 'updated';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students — AcadMS</title>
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
                <span class="topbar-title">View Students</span>
                <span class="topbar-breadcrumb">Home &rsaquo; Students &rsaquo; All Students</span>
            </div>
            <div class="topbar-right">
                <span class="topbar-date" id="topbarDate"></span>
                <a href="add_student.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-plus"></i> Add Student
                </a>
            </div>
        </div>

        <div class="page-body">

            <div class="page-header">
                <h1>All Students</h1>
                <p>Browse, search, edit, and delete student records.</p>
            </div>

            <?php if ($flash === 'deleted'): ?>
            <div class="alert alert-success" data-autohide>
                <i class="bi bi-trash-fill"></i> Student deleted successfully.
            </div>
            <?php elseif ($flash === 'updated'): ?>
            <div class="alert alert-success" data-autohide>
                <i class="bi bi-check-circle-fill"></i> Student updated successfully.
            </div>
            <?php endif; ?>

            <!-- Search & Filter -->
            <div class="content-card" style="margin-bottom:16px;">
                <div class="card-body" style="padding:16px 22px;">
                    <form method="GET" action="view_students.php">
                        <div class="search-row">
                            <div class="input-with-icon" style="flex:1; min-width:200px;">
                                <i class="bi bi-search"></i>
                                <input type="text" name="search_name" class="form-control"
                                       placeholder="Search by student name…"
                                       value="<?php echo htmlspecialchars($search_name); ?>">
                            </div>
                            <select name="dept_id" class="form-control" style="max-width:200px;">
                                <option value="">All Departments</option>
                                <?php
                                $saved_dept = $filter_dept;
                                while ($dept = mysqli_fetch_assoc($dept_list)):
                                    $sel = ($saved_dept == $dept['dept_id']) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $dept['dept_id']; ?>" <?php echo $sel; ?>>
                                    <?php echo htmlspecialchars($dept['dept_name']); ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            <a href="view_students.php" class="btn btn-ghost btn-sm">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Table -->
            <div class="content-card">
                <div class="card-header">
                    <div class="card-header-title">
                        <i class="bi bi-people-fill"></i> Student Records
                    </div>
                    <span class="badge badge-blue">
                        <span id="rowCount"><?php echo $total_rows; ?></span> students
                    </span>
                </div>
                <div class="table-wrap">
                    <?php if ($total_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Reg. No</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Year</th>
                                <th>Sem</th>
                                <th>Gender</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="searchableBody">
                            <?php $i=1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><span class="badge badge-blue"><?php echo $i++; ?></span></td>
                                <td><code style="font-size:0.78rem;color:var(--accent)"><?php echo htmlspecialchars($row['reg_number']); ?></code></td>
                                <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                                <td style="color:var(--text-muted)"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td style="color:var(--text-muted)"><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td><span class="badge badge-teal"><?php echo htmlspecialchars($row['dept_name'] ?? '—'); ?></span></td>
                                <td><?php echo htmlspecialchars($row['join_year']); ?></td>
                                <td><?php echo htmlspecialchars($row['semester']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['gender']==='Female' ? 'badge-red' : 'badge-blue'; ?>">
                                        <?php echo htmlspecialchars($row['gender']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <a href="update_student.php?id=<?php echo $row['student_id']; ?>"
                                           class="btn btn-outline btn-sm btn-icon" title="Edit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="delete_student.php?id=<?php echo $row['student_id']; ?>"
                                           class="btn btn-danger btn-sm btn-icon"
                                           title="Delete"
                                           data-confirm="Delete '<?php echo htmlspecialchars(addslashes($row['full_name'])); ?>'? This cannot be undone.">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>No students found. <a href="add_student.php">Add the first student.</a></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
        <?php include 'includes/footer.php'; ?>
    </main>
</div>

<script src="js/app.js"></script>
</body>
</html>
