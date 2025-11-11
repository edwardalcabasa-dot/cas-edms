<?php
// Clean any output buffers
if (ob_get_level()) ob_end_clean();

// Suppress any errors that might output HTML
error_reporting(0);
ini_set('display_errors', 0);

require_once 'config.php';
require_once 'includes/api_auth_check.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$doc_id = $input['doc_id'] ?? 0;

if (empty($doc_id)) {
    echo json_encode(['success' => false, 'message' => 'Document ID is required']);
    exit();
}

// Get document info
$stmt = $conn->prepare("SELECT * FROM documents WHERE id = ?");
$stmt->bind_param("i", $doc_id);
$stmt->execute();
$result = $stmt->get_result();
$document = $result->fetch_assoc();
$stmt->close();

if (!$document) {
    echo json_encode(['success' => false, 'message' => 'Document not found']);
    exit();
}

// Check if user has permission to delete (faculty can only delete their own documents, dean can delete any)
if ($user_role !== 'dean' && $document['faculty_id'] != $user_id) {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to delete this document']);
    exit();
}

// Delete the physical file
if (file_exists($document['file_path'])) {
    unlink($document['file_path']);
}

// Delete from database
$stmt = $conn->prepare("DELETE FROM documents WHERE id = ?");
$stmt->bind_param("i", $doc_id);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Document deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
