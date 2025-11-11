<?php
/**
 * EDMS Login Authentication
 * Handles user login and session management
 */

// Start session
session_start();

// Database configuration (placeholder - will be configured later)
// require_once('../config/database.php');

// Initialize response
$response = [
    'success' => false,
    'message' => '',
    'redirect' => ''
];

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get and sanitize input
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email format';
        redirectWithError($response['message']);
        exit;
    }

    // Validate SSU email domain
    if (!preg_match('/@ssu\.edu\.ph$/', $email)) {
        $response['message'] = 'Please use a valid SSU email address';
        redirectWithError($response['message']);
        exit;
    }

    // Validate password
    if (empty($password)) {
        $response['message'] = 'Password is required';
        redirectWithError($response['message']);
        exit;
    }

    // TODO: Database authentication will be implemented here
    // For now, this is a placeholder

    /*
    Example authentication flow:

    1. Query database for user with given email
    2. Verify password using password_verify()
    3. Check user role and status
    4. Create session variables
    5. Redirect to appropriate dashboard

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        // Set remember me cookie if checked
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            // Store token in database and set cookie
            setcookie('remember_token', $token, time() + (86400 * 30), '/');
        }

        // Redirect based on role
        switch ($user['role']) {
            case 'admin':
                header('Location: ../admin/dashboard.php');
                break;
            case 'faculty':
                header('Location: ../faculty/dashboard.php');
                break;
            default:
                header('Location: ../dashboard.php');
        }
        exit;
    } else {
        redirectWithError('Invalid email or password');
    }
    */

    // Placeholder response
    $response['message'] = 'Authentication system will be implemented with database integration';
    redirectWithError($response['message']);

} else {
    // If accessed directly without POST, redirect to login page
    header('Location: ../login.html');
    exit;
}

/**
 * Redirect back to login with error message
 */
function redirectWithError($message) {
    $_SESSION['login_error'] = $message;
    header('Location: ../login.html?error=1');
    exit;
}

/**
 * Sanitize input data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>