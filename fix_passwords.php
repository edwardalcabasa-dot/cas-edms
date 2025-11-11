<?php
// Fix passwords for all users
require_once 'config.php';

echo "<h2>Fixing User Passwords</h2>";

// The correct password we want to set
$correct_password = 'password123';
$hashed_password = password_hash($correct_password, PASSWORD_BCRYPT);

echo "New password hash: " . $hashed_password . "<br><br>";

// Get all users
$result = $conn->query("SELECT id, email, first_name, last_name FROM users");

if ($result->num_rows > 0) {
    echo "<h3>Updating passwords for all users:</h3>";

    while ($row = $result->fetch_assoc()) {
        // Update password for each user
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $row['id']);

        if ($stmt->execute()) {
            echo "✅ Updated password for: " . $row['email'] . " (" . $row['first_name'] . " " . $row['last_name'] . ")<br>";
        } else {
            echo "❌ Failed to update: " . $row['email'] . "<br>";
        }
        $stmt->close();
    }

    echo "<br><h3>Testing dean login after update:</h3>";

    // Test the dean login
    $stmt = $conn->prepare("SELECT id, email, password, role, first_name FROM users WHERE email = ?");
    $email = 'dean@ssu.edu.ph';
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $test_result = $stmt->get_result();

    if ($test_result->num_rows === 1) {
        $user = $test_result->fetch_assoc();
        if (password_verify($correct_password, $user['password'])) {
            echo "✅ Password verification SUCCESS! Login should work now.<br>";
            echo "<br><strong>You can now login with:</strong><br>";
            echo "Email: dean@ssu.edu.ph<br>";
            echo "Password: password123<br>";
        } else {
            echo "❌ Password verification FAILED!<br>";
        }
    }
    $stmt->close();

} else {
    echo "❌ No users found in database<br>";
}

$conn->close();

echo "<br><br><a href='index.php'>← Go to Login Page</a>";
?>
