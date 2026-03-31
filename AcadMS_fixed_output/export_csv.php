<?php
define('BASE_URL','');
$required_role = 'admin';
require_once 'includes/auth.php';
require_once 'database/connect.php';
$type = $_GET['type'] ?? 'students';
header('Content-Type: text/csv; charset=utf-8');

switch ($type) {
    case 'grades':
        header('Content-Disposition: attachment; filename="grades_report_'.date('Y-m-d').'.csv"');
        // grades has NO student_id/course_id — join via registrations
        $result = $conn->query("SELECT s.reg_number,s.full_name,c.course_name,c.course_code,g.marks,g.grade_letter,g.grade_point FROM grades g JOIN registrations r ON g.reg_id=r.reg_id JOIN students s ON r.student_id=s.student_id JOIN courses c ON r.course_id=c.course_id ORDER BY s.full_name,c.course_name");
        $out = fopen('php://output','w');
        fputcsv($out,['Reg Number','Full Name','Course','Course Code','Marks','Grade','Grade Point']);
        while($row=$result->fetch_assoc()) fputcsv($out,[$row['reg_number'],$row['full_name'],$row['course_name'],$row['course_code'],$row['marks'],$row['grade_letter'],$row['grade_point']]);
        fclose($out); break;

    case 'registrations':
        header('Content-Disposition: attachment; filename="registrations_report_'.date('Y-m-d').'.csv"');
        $result = $conn->query("SELECT s.reg_number,s.full_name,d.dept_name,c.course_code,c.course_name,c.credits,r.reg_date FROM registrations r JOIN students s ON r.student_id=s.student_id JOIN courses c ON r.course_id=c.course_id LEFT JOIN departments d ON s.dept_id=d.dept_id ORDER BY r.reg_date DESC");
        $out = fopen('php://output','w');
        fputcsv($out,['Reg Number','Student Name','Department','Course Code','Course Name','Credits','Registration Date']);
        while($row=$result->fetch_assoc()) fputcsv($out,[$row['reg_number'],$row['full_name'],$row['dept_name'],$row['course_code'],$row['course_name'],$row['credits'],$row['reg_date']]);
        fclose($out); break;

    default: // students
        header('Content-Disposition: attachment; filename="students_report_'.date('Y-m-d').'.csv"');
        $result = $conn->query("SELECT s.reg_number,s.full_name,s.email,s.phone,d.dept_name,s.join_year,s.semester,s.gender FROM students s LEFT JOIN departments d ON s.dept_id=d.dept_id ORDER BY s.full_name");
        $out = fopen('php://output','w');
        fputcsv($out,['Reg Number','Full Name','Email','Phone','Department','Join Year','Semester','Gender']);
        while($row=$result->fetch_assoc()) fputcsv($out,[$row['reg_number'],$row['full_name'],$row['email'],$row['phone'],$row['dept_name'],$row['join_year'],$row['semester'],$row['gender']]);
        fclose($out); break;
}
exit();
