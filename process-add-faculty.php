<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is dean
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'dean') {
    $_SESSION['error'] = 'Access denied. Only the Dean can add faculty members.';
    header('Location: faculty-profile.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-faculty.php');
    exit();
}

// Sanitize and validate input
$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);
$middle_name = trim($_POST['middle_name'] ?? '');
$employee_id = trim($_POST['employee_id'] ?? '');
$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'];
$department = trim($_POST['department']);
$course = trim($_POST['course'] ?? '');
$position = trim($_POST['position']);
$status = $_POST['status'];

// Validation
$errors = [];

// Required fields
if (empty($first_name)) {
    $errors[] = 'First name is required';
}
if (empty($last_name)) {
    $errors[] = 'Last name is required';
}
if (empty($email)) {
    $errors[] = 'Email is required';
}
if (empty($password)) {
    $errors[] = 'Password is required';
}
if (empty($department)) {
    $errors[] = 'Department is required';
}
if (empty($position)) {
    $errors[] = 'Position is required';
}

// Validate email format and domain
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid email format';
} elseif (!str_ends_with($email, '@ssu.edu.ph')) {
    $errors[] = 'Email must be a valid @ssu.edu.ph address';
}

// Validate password length
if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters long';
}

// Validate phone number if provided
if (!empty($phone) && !preg_match('/^[0-9]{10,11}$/', $phone)) {
    $errors[] = 'Phone number must be 10 or 11 digits';
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $errors[] = 'Email address is already registered';
}
$stmt->close();

// Check if employee ID already exists (if provided)
if (!empty($employee_id)) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE employee_id = ?");
    $stmt->bind_param("s", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $errors[] = 'Employee ID is already in use';
    }
    $stmt->close();
}

// If there are validation errors, return to form
if (!empty($errors)) {
    $_SESSION['error'] = implode('. ', $errors);
    header('Location: add-faculty.php');
    exit();
}

// Hash the password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert new faculty member
$stmt = $conn->prepare("INSERT INTO users (email, password, role, first_name, last_name, middle_name, department, course, position, employee_id, phone, status, created_at) VALUES (?, ?, 'faculty', ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

$stmt->bind_param(
    "sssssssssss",
    $email,
    $password_hash,
    $first_name,
    $last_name,
    $middle_name,
    $department,
    $course,
    $position,
    $employee_id,
    $phone,
    $status
);

try {
    if ($stmt->execute()) {
        $new_faculty_id = $conn->insert_id;

        // Log the activity
        $activity_stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, description, entity_type, entity_id, ip_address, user_agent, created_at) VALUES (?, 'create_faculty', ?, 'user', ?, ?, ?, NOW())");

        $description = "Added new faculty member: {$first_name} {$last_name} ({$email})";
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_agent = $_SERVER['HTTP_USER_AGENT'];

        $activity_stmt->bind_param(
            "isiss",
            $_SESSION['user_id'],
            $description,
            $new_faculty_id,
            $ip_address,
            $user_agent
        );
        $activity_stmt->execute();
        $activity_stmt->close();

        $_SESSION['success'] = "Faculty member {$first_name} {$last_name} has been successfully added!";
        header('Location: faculty-profile.php');
        exit();
    } else {
        throw new Exception($stmt->error);
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Failed to add faculty member: ' . $e->getMessage();
    header('Location: add-faculty.php');
    exit();
} finally {
    $stmt->close();
    $conn->close();
}
?>
