<?php
// Test database connection and check users table
require_once 'config.php';

echo "<h2>Database Connection Test</h2>";

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "✅ Database connected successfully<br><br>";

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "✅ Users table exists<br><br>";

    // Check users in the table
    $result = $conn->query("SELECT id, email, role, first_name, last_name, status FROM users");
    if ($result->num_rows > 0) {
        echo "<h3>Users in database:</h3>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Email</th><th>Role</th><th>Name</th><th>Status</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
    } else {
        echo "❌ No users found in the database<br>";
    }

    // Test login with dean account
    echo "<h3>Testing dean@ssu.edu.ph password:</h3>";
    $stmt = $conn->prepare("SELECT id, email, password, role, first_name FROM users WHERE email = ?");
    $email = 'dean@ssu.edu.ph';
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        echo "✅ User found: " . $user['first_name'] . " (" . $user['role'] . ")<br>";
        echo "Password hash in DB: " . substr($user['password'], 0, 30) . "...<br>";

        // Test password verification
        $test_password = 'password123';
        if (password_verify($test_password, $user['password'])) {
            echo "✅ Password 'password123' verified successfully!<br>";
        } else {
            echo "❌ Password 'password123' does NOT match!<br>";
        }
    } else {
        echo "❌ Dean user not found<br>";
    }
} else {
    echo "❌ Users table does not exist. Please import the database schema.<br>";
}

$conn->close();
?>
