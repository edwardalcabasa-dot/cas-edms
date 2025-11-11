<?php
// Update faculty_profiles table schema
require_once 'config.php';

echo "<h2>Faculty Schema Update</h2>";

// Check if faculty_profiles table exists
$result = $conn->query("SHOW TABLES LIKE 'faculty_profiles'");
if ($result->num_rows == 0) {
    echo "<p>Creating faculty_profiles table...</p>";
    $create_table = "CREATE TABLE faculty_profiles (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT UNIQUE NOT NULL,
        bio TEXT,
        specialization VARCHAR(255),
        education TEXT,
        research_interests TEXT,
        publications TEXT,
        awards TEXT,
        consultation_hours VARCHAR(255),
        office_location VARCHAR(255),
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    if ($conn->query($create_table)) {
        echo "<p style='color: green;'>✅ faculty_profiles table created</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// New columns to add
$new_columns = [
    'area_specialization' => "VARCHAR(255) NULL COMMENT 'Primary area of specialization'",
    'years_experience' => "INT NULL COMMENT 'Total years of teaching experience'",
    'teaching_experience_ssu' => "INT NULL COMMENT 'Years at SSU'",
    'bachelors_degree' => "VARCHAR(500) NULL COMMENT 'Bachelor degree details'",
    'masters_degree' => "VARCHAR(500) NULL COMMENT 'Masters degree details'",
    'doctoral_degree' => "VARCHAR(500) NULL COMMENT 'Doctoral degree details'",
    'license_type' => "VARCHAR(255) NULL COMMENT 'Type of professional license'",
    'license_expiration' => "DATE NULL COMMENT 'License expiration date'",
    'professional_license_file' => "VARCHAR(500) NULL COMMENT 'Path to license file'",
    'other_certifications_files' => "TEXT NULL COMMENT 'JSON array of certification file paths'",
    'professional_bio' => "TEXT NULL COMMENT 'Professional biography'",
    'profile_photo' => "VARCHAR(500) NULL COMMENT 'Path to profile photo'"
];

echo "<h3>Adding New Columns:</h3>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Column</th><th>Definition</th><th>Status</th></tr>";

foreach ($new_columns as $column_name => $definition) {
    // Check if column exists
    $check = $conn->query("SHOW COLUMNS FROM faculty_profiles LIKE '$column_name'");

    echo "<tr>";
    echo "<td><strong>$column_name</strong></td>";
    echo "<td><code>$definition</code></td>";

    if ($check->num_rows > 0) {
        echo "<td style='color: orange;'>⚠️ Already exists</td>";
    } else {
        $alter = "ALTER TABLE faculty_profiles ADD COLUMN $column_name $definition";
        if ($conn->query($alter)) {
            echo "<td style='color: green;'>✅ Added</td>";
        } else {
            echo "<td style='color: red;'>❌ Error: " . $conn->error . "</td>";
        }
    }
    echo "</tr>";
}

echo "</table>";

// Show updated structure
echo "<h3>Updated faculty_profiles Table Structure:</h3>";
$result = $conn->query("DESCRIBE faculty_profiles");
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();

echo "<hr>";
echo "<h3 style='color: green;'>✅ Schema Update Complete!</h3>";
echo "<p><a href='add-faculty.php'>→ Go to Add Faculty Page</a></p>";
?>
