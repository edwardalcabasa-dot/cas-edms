<?php
/**
 * Database Installation Script
 * Run this file once to set up the EDMS database
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connect to MySQL (without selecting a database)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>EDMS Database Installation</h2>";
echo "<p>Starting database setup...</p>";

// Read SQL file (FINAL VERSION for phpMyAdmin)
$sql_file = __DIR__ . '/database_schema_final.sql';

if (!file_exists($sql_file)) {
    die("<p style='color: red;'>Error: database_schema_final.sql file not found!</p>");
}

$sql = file_get_contents($sql_file);

if ($sql === false) {
    die("<p style='color: red;'>Error: Could not read database_schema.sql file!</p>");
}

// Split SQL into individual queries
$queries = array_filter(array_map('trim', explode(';', $sql)));

$success_count = 0;
$error_count = 0;
$errors = [];

// Execute each query
foreach ($queries as $query) {
    if (empty($query) || substr(trim($query), 0, 2) === '--' || substr(trim($query), 0, 2) === '/*') {
        continue;
    }

    if ($conn->multi_query($query . ';')) {
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->next_result());
        $success_count++;
    } else {
        if ($conn->errno !== 1050) { // Ignore "table already exists" errors
            $error_count++;
            $errors[] = "Error in query: " . substr($query, 0, 100) . "...<br>MySQL Error: " . $conn->error;
        }
    }
}

// Close connection
$conn->close();

// Display results
echo "<div style='margin: 20px; padding: 20px; border: 2px solid #4caf50; background: #e8f5e9; border-radius: 8px;'>";
echo "<h3 style='color: #2e7d32;'>✅ Installation Complete!</h3>";
echo "<p><strong>Successful operations:</strong> $success_count</p>";

if ($error_count > 0) {
    echo "<p style='color: #d32f2f;'><strong>Errors encountered:</strong> $error_count</p>";
    echo "<div style='background: #ffebee; padding: 10px; border-radius: 4px; margin-top: 10px;'>";
    foreach ($errors as $error) {
        echo "<p style='color: #c62828; font-size: 14px;'>$error</p>";
    }
    echo "</div>";
}

echo "</div>";

echo "<div style='margin: 20px; padding: 20px; border: 2px solid #2196f3; background: #e3f2fd; border-radius: 8px;'>";
echo "<h3 style='color: #1565c0;'>📋 Test Credentials</h3>";
echo "<table style='width: 100%; border-collapse: collapse;'>";
echo "<tr style='background: #bbdefb;'>";
echo "<th style='padding: 10px; text-align: left;'>Role</th>";
echo "<th style='padding: 10px; text-align: left;'>Email</th>";
echo "<th style='padding: 10px; text-align: left;'>Password</th>";
echo "</tr>";
echo "<tr><td style='padding: 10px;'>Admin</td><td style='padding: 10px;'>admin@ssu.edu.ph</td><td style='padding: 10px;'>admin123</td></tr>";
echo "<tr style='background: #e3f2fd;'><td style='padding: 10px;'>Faculty</td><td style='padding: 10px;'>faculty@ssu.edu.ph</td><td style='padding: 10px;'>faculty123</td></tr>";
echo "<tr><td style='padding: 10px;'>Dean</td><td style='padding: 10px;'>dean@ssu.edu.ph</td><td style='padding: 10px;'>dean123</td></tr>";
echo "</table>";
echo "</div>";

echo "<div style='margin: 20px; padding: 20px; border: 2px solid #ff9800; background: #fff3e0; border-radius: 8px;'>";
echo "<h3 style='color: #e65100;'>⚠️ Security Warning</h3>";
echo "<p>Delete this file (<code>install_database.php</code>) after installation for security!</p>";
echo "</div>";

echo "<div style='margin: 20px; text-align: center;'>";
echo "<a href='index.php' style='display: inline-block; padding: 15px 30px; background: #1a4d2e; color: white; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 20px;'>Go to Login Page</a>";
echo "</div>";
?>
