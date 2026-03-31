<?php
define('BASE_URL','../');
$required_role = 'faculty';
require_once '../includes/auth.php';
require_once '../database/connect.php';
$fac_active = 'students';
$fac_id = (int)$_SESSION['faculty_id'];
$filter_course = (int)($_GET['course_id'] ?? 0);

// Get faculty courses for filter
$fac_courses = $conn->query("SELECT c.course_id,c.course_name FROM faculty_courses fc JOIN courses c ON fc.course_id=c.course_id WHERE fc.faculty_id=$fac_id");
$fc_arr = [];
while ($r=$fac_courses->fetch_assoc()) $fc_arr[] = $r;
$ci_list = implode(',', array_map(fn($x)=>$x['course_id'], $fc_arr ?: [['course_id'=>0]]));

$where = $filter_course ? "AND r.course_id=$filter_course" : "AND r.course_id IN ($ci_list)";
$students = $conn->query("SELECT s.student_id,s.reg_number,s.full_name,s.email,c.course_name,
    d.dept_name, g.marks, g.grade_letter
    FROM registrations r
    JOIN students s ON r.student_id=s.student_id
    JOIN courses c ON r.course_id=c.course_id
    LEFT JOIN departments d ON s.dept_id=d.dept_id
    LEFT JOIN grades g ON r.reg_id=g.reg_id
    WHERE 1=1 $where ORDER BY s.full_name");
?><!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Student List — AcadMS</title>
<link rel="stylesheet" href="../css/main.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>:root{--nav-active-txt:#d69e2e;--nav-active-bg:rgba(214,158,46,0.12);}.sidebar .brand-logo{background:linear-gradient(135deg,#975a16,#d69e2e);}</style>
</head><body>
<div class="app-shell">
<button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<?php include 'sidebar.php'; ?>
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left"><span class="topbar-title">Student List</span><span class="topbar-breadcrumb">Faculty &rsaquo; Students</span></div>
        <div class="topbar-right"><span class="topbar-date" id="topbarDate"></span></div>
    </div>
    <div class="page-body">
        <div class="page-header"><h1>Students in My Courses</h1><p>View students registered across your assigned courses.</p></div>
        <!-- Filter -->
        <div class="content-card" style="margin-bottom:16px;">
            <div class="card-body" style="padding:14px 20px;">
                <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                    <select name="course_id" class="form-control" style="max-width:260px;">
                        <option value="">All My Courses</option>
                        <?php foreach ($fc_arr as $fc): ?>
                        <option value="<?php echo $fc['course_id'];?>" <?php if($filter_course==$fc['course_id']) echo 'selected';?>>
                            <?php echo htmlspecialchars($fc['course_name']);?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="student_list.php" class="btn btn-ghost btn-sm">Clear</a>
                </form>
            </div>
        </div>
        <div class="content-card">
            <div class="card-header"><div class="card-header-title"><i class="bi bi-people-fill"></i> Students</div></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>#</th><th>Reg No</th><th>Name</th><th>Course</th><th>Department</th><th>Marks</th><th>Grade</th></tr></thead>
                    <tbody>
                    <?php if($students->num_rows===0): ?>
                    <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:30px;">No students found in your courses.</td></tr>
                    <?php endif; ?>
                    <?php $i=1; while ($row=$students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++;?></td>
                        <td><code style="font-size:0.8rem;color:var(--accent)"><?php echo htmlspecialchars($row['reg_number']);?></code></td>
                        <td><strong><?php echo htmlspecialchars($row['full_name']);?></strong></td>
                        <td><?php echo htmlspecialchars($row['course_name']);?></td>
                        <td><span class="badge badge-teal"><?php echo htmlspecialchars($row['dept_name']??'—');?></span></td>
                        <td><?php echo $row['marks']??'<span style="color:var(--text-muted)">—</span>';?></td>
                        <td><?php echo $row['grade_letter'] ? '<span class="badge badge-blue">'.$row['grade_letter'].'</span>' : '—';?></td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php include '../includes/footer.php'; ?>
</main>
</div>
<script src="../js/app.js"></script>
</body></html>
