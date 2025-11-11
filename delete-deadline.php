<?php
// Clean any output buffers
if (ob_get_level()) ob_end_clean();

// Suppress errors
error_reporting(0);
ini_set('display_errors', 0);

require_once '../config.php';
require_once '../includes/api_auth_check.php';

// Check if user is dean or admin
if ($user_role !== 'dean' && $user_role !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get JSON input
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit();
}

$deadline_id = isset($data['deadline_id']) ? intval($data['deadline_id']) : 0;

// Validate input
if (!$deadline_id) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid deadline ID']);
    exit();
}

// Get deadline info before deleting for logging
$info = $conn->query("SELECT document_type, category FROM deadlines WHERE id = $deadline_id");
$deadline_info = $info ? $info->fetch_assoc() : null;

// Delete deadline
$stmt = $conn->prepare("DELETE FROM deadlines WHERE id = ?");
$stmt->bind_param("i", $deadline_id);

if ($stmt->execute()) {
    // Log activity
    if ($deadline_info) {
        $log_stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, created_at) VALUES (?, 'delete_deadline', 'deadline', ?, ?, NOW())");
        $details = "Deleted deadline for {$deadline_info['document_type']} ({$deadline_info['category']})";
        $log_stmt->bind_param("iis", $user_id, $deadline_id, $details);
        $log_stmt->execute();
    }

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Deadline deleted successfully!'
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete deadline: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
?>
