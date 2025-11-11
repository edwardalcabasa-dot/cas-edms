<?php
// Auth Check - Session Verification
// Protects dashboard pages from unauthorized access

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // User is not logged in, redirect to login page
    header('Location: ../index.php?error=unauthorized');
    exit();
}

// Check if session has expired (optional - 2 hours timeout)
$timeout_duration = 7200; // 2 hours in seconds
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    // Session expired
    session_unset();
    session_destroy();
    header('Location: ../index.php?error=session_expired');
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
