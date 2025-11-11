<?php
// Clean any output buffers
if (ob_get_level()) ob_end_clean();

require_once 'config.php';

header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

// Test database connection
$response = [
    'database_connected' => $conn->connect_errno === 0,
    'database_error' => $conn->connect_error
];

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'documents'");
$response['table_exists'] = ($table_check && $table_check->num_rows > 0);

// Check if we can query the table
if ($response['table_exists']) {
    $count = $conn->query("SELECT COUNT(*) as total FROM documents");
    if ($count) {
        $result = $count->fetch_assoc();
        $response['documents_count'] = $result['total'];
    } else {
        $response['query_error'] = $conn->error;
    }
}

// Check POST data
$response['post_data'] = [
    'department' => $_POST['department'] ?? 'not set',
    'faculty' => $_POST['faculty'] ?? 'not set',
    'category' => $_POST['category'] ?? 'not set',
    'docType' => $_POST['docType'] ?? 'not set',
    'academicYear' => $_POST['academicYear'] ?? 'not set'
];

// Check FILES
$response['files_received'] = isset($_FILES['files']);
if (isset($_FILES['files'])) {
    $response['file_count'] = count($_FILES['files']['name']);
    $response['file_names'] = $_FILES['files']['name'];
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
