<?php
// process_login.php
session_start();

// Database configuration
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $remember = isset($_POST['rememberMe']) ? true : false;
    
    // Validate email domain
    if (!str_ends_with($email, '@ssu.edu.ph')) {
        $_SESSION['error'] = 'Please use a valid @ssu.edu.ph email address';
        header('Location: index.php');
        exit();
    }
    
    // Prepare SQL statement to prevent SQL injection
    // Get all columns that exist in the users table
    $columns_result = $conn->query("SHOW COLUMNS FROM users");
    $existing_columns = [];
    while ($col = $columns_result->fetch_assoc()) {
        $existing_columns[] = $col['Field'];
    }

    // Build SELECT clause with only existing columns
    $required_fields = ['id', 'email', 'password', 'role'];
    $optional_fields = ['first_name', 'last_name', 'course', 'department', 'position', 'middle_name'];

    $select_fields = [];
    foreach ($required_fields as $field) {
        $select_fields[] = $field;
    }
    foreach ($optional_fields as $field) {
        if (in_array($field, $existing_columns)) {
            $select_fields[] = $field;
        }
    }

    $select_clause = implode(', ', $select_fields);
    $stmt = $conn->prepare("SELECT $select_clause FROM users WHERE email = ? AND status = 'active'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Handle optional name fields
            $first_name = $user['first_name'] ?? '';
            $last_name = $user['last_name'] ?? '';
            $_SESSION['full_name'] = trim($first_name . ' ' . $last_name) ?: $user['email'];
            $_SESSION['first_name'] = $first_name ?: 'User';
            $_SESSION['last_name'] = $last_name ?: '';
            $_SESSION['course'] = $user['course'] ?? null;
            $_SESSION['department'] = $user['department'] ?? null;
            $_SESSION['position'] = $user['position'] ?? null;
            $_SESSION['logged_in'] = true;
            $_SESSION['login_success'] = true; // Flag for showing success message
            
            // Handle remember me
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $expiry = time() + (30 * 24 * 60 * 60); // 30 days
                
                // Store token in database
                $stmt = $conn->prepare("INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, FROM_UNIXTIME(?))");
                $stmt->bind_param("isi", $user['id'], $token, $expiry);
                $stmt->execute();
                
                // Set cookie
                setcookie('remember_token', $token, $expiry, '/', '', true, true);
            }
            
            // Log login activity
            $stmt = $conn->prepare("INSERT INTO login_logs (user_id, ip_address, user_agent) VALUES (?, ?, ?)");
            $ip = $_SERVER['REMOTE_ADDR'];
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $stmt->bind_param("iss", $user['id'], $ip, $user_agent);
            $stmt->execute();
            
            // Redirect based on role (Dean and Faculty only)
            switch ($user['role']) {
                case 'dean':
                    header('Location: dashboard.php');
                    break;
                case 'faculty':
                default:
                    header('Location: dashboard.php');
            }
            exit();
        } else {
            $_SESSION['error'] = 'Invalid email or password';
            header('Location: index.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'Invalid email or password';
        header('Location: index.php');
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: index.php');
    exit();
}
?>