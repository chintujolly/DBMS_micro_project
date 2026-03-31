<?php
// includes/audit.php — Helper to write audit log entries
// Requires $conn to be available

function log_action($conn, $user_id, $action, $table_name = null, $record_id = null) {
    try {
        $stmt = $conn->prepare(
            "INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('issi', $user_id, $action, $table_name, $record_id);
        $stmt->execute();
        $stmt->close();
    } catch (Exception $e) {
        // Silently fail — audit logging must never break main functionality
    }
}
