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

$document_id = isset($data['document_id']) ? intval($data['document_id']) : 0;
$status = isset($data['status']) ? $data['status'] : '';
$reason = isset($data['reason']) ? $data['reason'] : '';

// Validate inputs
if (!$document_id || !in_array($status, ['Approved', 'Rejected', 'Pending'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid document ID or status']);
    exit();
}

// Update document status
$stmt = $conn->prepare("UPDATE documents SET status = ?, rejection_reason = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?");
$stmt->bind_param("ssii", $status, $reason, $user_id, $document_id);

if ($stmt->execute()) {
    // Log activity
    $action = $status === 'Approved' ? 'approved' : ($status === 'Rejected' ? 'rejected' : 'updated');
    $log_stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, created_at) VALUES (?, ?, 'document', ?, ?, NOW())");
    $details = $status === 'Rejected' ? "Reason: $reason" : "Document $action";
    $log_stmt->bind_param("isis", $user_id, $action, $document_id, $details);
    $log_stmt->execute();

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "Document $action successfully"
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update document status: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
?>
