<?php
// database/connect.php
// Central database connection — OOP mysqli (compatible with course_db)

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'course_db');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(503);
    die('<h2 style="font-family:sans-serif;color:#c53030;padding:40px">
         Database connection failed. Please check your MySQL server is running
         and that the database <strong>' . DB_NAME . '</strong> exists.<br><br>
         <small style="color:#718096">' . htmlspecialchars($e->getMessage()) . '</small>
         </h2>');
}
?>
