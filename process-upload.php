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

// Get form data
$department = $_POST['department'] ?? '';
$faculty_id = $_POST['faculty'] ?? '';
$category = $_POST['category'] ?? '';
$doc_type = $_POST['docType'] ?? '';
$academic_year = $_POST['academicYear'] ?? '';
$semester = $_POST['semester'] ?? '';
$idp_term = $_POST['idpTerm'] ?? '';
$exam_period = $_POST['examPeriod'] ?? '';

// Get faculty name from the faculty list
$faculty_by_dept = [
    'bsis' => [
        ['id' => 1, 'name' => 'Dr. Maria Santos'],
        ['id' => 2, 'name' => 'Prof. Juan Dela Cruz'],
        ['id' => 3, 'name' => 'Dr. Elena Rodriguez'],
        ['id' => 4, 'name' => 'Engr. Carlos Mendoza']
    ],
    'bsit' => [
        ['id' => 5, 'name' => 'Dr. Patricia Lee'],
        ['id' => 6, 'name' => 'Engr. Ramon Cruz'],
        ['id' => 7, 'name' => 'Prof. Isabella Gomez']
    ],
    'psychology' => [
        ['id' => 8, 'name' => 'Dr. Beatriz Morales'],
        ['id' => 9, 'name' => 'Prof. Ricardo Sanchez'],
        ['id' => 10, 'name' => 'Dr. Luisa Martinez']
    ],
    'statistics' => [
        ['id' => 11, 'name' => 'Dr. Alberto Castro'],
        ['id' => 12, 'name' => 'Prof. Gabriela Ruiz'],
        ['id' => 13, 'name' => 'Dr. Francisco Jimenez']
    ]
];

$faculty_name = '';
if (isset($faculty_by_dept[$department])) {
    foreach ($faculty_by_dept[$department] as $faculty) {
        if ($faculty['id'] == $faculty_id) {
            $faculty_name = $faculty['name'];
            break;
        }
    }
}

// Validate required fields
if (empty($department) || empty($faculty_id) || empty($category) || empty($doc_type) || empty($academic_year)) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

// Check if documents table exists
$table_check = $conn->query("SHOW TABLES LIKE 'documents'");
if (!$table_check || $table_check->num_rows == 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Database not set up. Please run setup-database.php first.',
        'setup_url' => 'setup-database.php'
    ]);
    exit();
}

// Check if files were uploaded
if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
    echo json_encode(['success' => false, 'message' => 'No files uploaded']);
    exit();
}

// Create upload directory if it doesn't exist
$upload_base_dir = 'uploads/documents';
if (!file_exists($upload_base_dir)) {
    mkdir($upload_base_dir, 0777, true);
}

// Create subdirectory structure: department/faculty_id/doc_type/year
$upload_dir = $upload_base_dir . '/' . $department . '/' . $faculty_id . '/' . $doc_type . '/' . $academic_year;
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$uploaded_files = [];
$errors = [];

// Process each uploaded file
foreach ($_FILES['files']['name'] as $key => $filename) {
    $file_tmp = $_FILES['files']['tmp_name'][$key];
    $file_size = $_FILES['files']['size'][$key];
    $file_error = $_FILES['files']['error'][$key];
    $file_type = $_FILES['files']['type'][$key];

    // Check for upload errors
    if ($file_error !== UPLOAD_ERR_OK) {
        $errors[] = "Error uploading $filename";
        continue;
    }

    // Validate PDF file
    $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if ($file_ext !== 'pdf') {
        $errors[] = "$filename is not a PDF file";
        continue;
    }

    // Generate unique filename
    $unique_filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
    $file_path = $upload_dir . '/' . $unique_filename;

    // Move uploaded file
    if (move_uploaded_file($file_tmp, $file_path)) {
        // Get version number (count existing documents of same type)
        $stmt = $conn->prepare("
            SELECT COUNT(*) as version_count
            FROM documents
            WHERE faculty_id = ?
            AND document_type = ?
            AND academic_year = ?
            AND (term_type = ? OR term_type IS NULL)
            AND (exam_period = ? OR exam_period IS NULL)
        ");
        $stmt->bind_param("issss", $faculty_id, $doc_type, $academic_year, $idp_term, $exam_period);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $version = ($result['version_count'] ?? 0) + 1;
        $stmt->close();

        // Insert into database
        $stmt = $conn->prepare("
            INSERT INTO documents (
                faculty_id, faculty_name, department, document_category,
                document_type, academic_year, semester, term_type, exam_period,
                filename, original_filename, file_path, file_size, mime_type,
                status, version
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', ?)
        ");

        $stmt->bind_param("isssssssssssssi",
            $faculty_id,
            $faculty_name,
            $department,
            $category,
            $doc_type,
            $academic_year,
            $semester,
            $idp_term,
            $exam_period,
            $unique_filename,
            $filename,
            $file_path,
            $file_size,
            $file_type,
            $version
        );

        if ($stmt->execute()) {
            $uploaded_files[] = $filename;
        } else {
            $errors[] = "Database error for $filename: " . $stmt->error;
            // Delete the uploaded file if database insert fails
            unlink($file_path);
        }
        $stmt->close();
    } else {
        $errors[] = "Failed to move uploaded file: $filename";
    }
}

// Prepare response
if (count($uploaded_files) > 0) {
    $message = count($uploaded_files) . ' document(s) uploaded successfully';
    if (count($errors) > 0) {
        $message .= ' (with ' . count($errors) . ' error(s))';
    }
    echo json_encode([
        'success' => true,
        'message' => $message,
        'uploaded' => $uploaded_files,
        'errors' => $errors
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to upload any files',
        'errors' => $errors
    ]);
}
?>
