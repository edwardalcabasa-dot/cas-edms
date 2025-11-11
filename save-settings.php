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
$settings = json_decode($json, true);

if (!$settings) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit();
}

// Check if system_settings table exists, create if not
$table_check = $conn->query("SHOW TABLES LIKE 'system_settings'");
if (!$table_check || $table_check->num_rows == 0) {
    $create_table = "CREATE TABLE system_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        updated_by INT,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_key (setting_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->query($create_table);
}

// Save each setting
$success_count = 0;
$error_count = 0;

foreach ($settings as $key => $value) {
    // Check if setting exists
    $check = $conn->prepare("SELECT id FROM system_settings WHERE setting_key = ?");
    $check->bind_param("s", $key);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update existing setting
        $stmt = $conn->prepare("UPDATE system_settings SET setting_value = ?, updated_by = ? WHERE setting_key = ?");
        $stmt->bind_param("sis", $value, $user_id, $key);
    } else {
        // Insert new setting
        $stmt = $conn->prepare("INSERT INTO system_settings (setting_key, setting_value, updated_by) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $key, $value, $user_id);
    }

    if ($stmt->execute()) {
        $success_count++;
    } else {
        $error_count++;
    }
}

// Log activity
$log_stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, entity_type, details, created_at) VALUES (?, 'update_settings', 'system', ?, NOW())");
$details = "Updated system settings: $success_count settings saved";
$log_stmt->bind_param("is", $user_id, $details);
$log_stmt->execute();

if ($error_count == 0) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "All settings saved successfully! ($success_count settings updated)"
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "$success_count settings saved, $error_count failed"
    ]);
}

$conn->close();
?>
