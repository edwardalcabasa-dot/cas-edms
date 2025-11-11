<?php
/**
 * Logout Handler
 * Destroys user session and redirects to login page
 */

// Start session
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Clear remember me token if exists
if (isset($_COOKIE['remember_token'])) {
    // In production, also delete from database
    setcookie('remember_token', '', time() - 3600, '/');
}

// Redirect to login page with logout message
header('Location: index.php?message=logged_out');
exit();
?>
