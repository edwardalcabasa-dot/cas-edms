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
$document_type = isset($data['document_type']) ? $data['document_type'] : '';
$category = isset($data['category']) ? $data['category'] : '';
$deadline_date = isset($data['deadline_date']) ? $data['deadline_date'] : '';
$description = isset($data['description']) ? $data['description'] : '';
$academic_year = isset($data['academic_year']) ? $data['academic_year'] : '';

// Validate inputs
if (!$deadline_date || !$academic_year) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

if ($deadline_id > 0) {
    // Update existing deadline
    $stmt = $conn->prepare("UPDATE deadlines SET deadline_date = ?, description = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("ssi", $deadline_date, $description, $deadline_id);
    $action = 'updated';
} else {
    // Insert new deadline
    if (!$document_type || !$category) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Document type and category are required for new deadlines']);
        exit();
    }

    // Check if deadline already exists
    $check = $conn->prepare("SELECT id FROM deadlines WHERE document_type = ? AND category = ? AND academic_year = ?");
    $check->bind_param("sss", $document_type, $category, $academic_year);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'A deadline already exists for this document type. Please edit it instead.']);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO deadlines (document_type, category, deadline_date, description, academic_year, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssi", $document_type, $category, $deadline_date, $description, $academic_year, $user_id);
    $action = 'created';
}

if ($stmt->execute()) {
    // Log activity
    $log_stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, entity_type, entity_id, details, created_at) VALUES (?, ?, 'deadline', ?, ?, NOW())");
    $entity_id = $deadline_id > 0 ? $deadline_id : $conn->insert_id;
    $details = "Deadline $action for $document_type ($category) - $deadline_date";
    $log_action = $action === 'created' ? 'create_deadline' : 'update_deadline';
    $log_stmt->bind_param("isis", $user_id, $log_action, $entity_id, $details);
    $log_stmt->execute();

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "Deadline $action successfully!"
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save deadline: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
?>
