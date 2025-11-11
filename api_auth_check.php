<?php
// API Auth Check - For AJAX/JSON endpoints
// Returns JSON error instead of redirecting

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
    exit();
}

// Check if session has expired (optional - 2 hours timeout)
$timeout_duration = 7200; // 2 hours in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // Session expired
    session_unset();
    session_destroy();
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Session expired. Please log in again.']);
    exit();
}

// Update last activity time
$_SESSION['last_activity'] = time();

// Make user data easily accessible
$user_id = $_SESSION['user_id'] ?? null;
$user_email = $_SESSION['email'] ?? '';
$user_role = $_SESSION['role'] ?? 'faculty';
$user_name = $_SESSION['full_name'] ?? 'User';
$first_name = explode(' ', $user_name)[0];
?>
