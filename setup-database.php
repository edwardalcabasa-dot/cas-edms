<?php
require_once 'config.php';

echo "<h2>Database Setup</h2>";
echo "<pre>";

// First, disable foreign key checks
echo "Disabling foreign key checks...\n";
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
echo "✓ Done\n\n";

// Drop tables if they exist to start fresh
echo "Dropping existing tables (if any)...\n";
$conn->query("DROP TABLE IF EXISTS documents");
$conn->query("DROP TABLE IF EXISTS users");
$conn->query("DROP TABLE IF EXISTS deadlines");
echo "✓ Done\n\n";

// Re-enable foreign key checks
echo "Re-enabling foreign key checks...\n";
$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "✓ Done\n\n";

// Create users table
echo "Creating users table...\n";
$sql_users = "CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    role ENUM('faculty', 'dean', 'admin') DEFAULT 'faculty',
    department VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_login DATETIME,
    status ENUM('active', 'inactive') DEFAULT 'active',
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_users) === TRUE) {
    echo "✓ Users table created successfully!\n\n";
} else {
    echo "✗ Error creating users table: " . $conn->error . "\n\n";
}

// Insert default users
echo "Creating default users...\n";
$default_password = password_hash('password123', PASSWORD_DEFAULT);

$default_users = [
    ['admin@cas.edu', $default_password, 'System Administrator', 'admin', 'All'],
    ['dean@cas.edu', $default_password, 'Dean Rodriguez', 'dean', 'All'],
    ['maria.santos@cas.edu', $default_password, 'Dr. Maria Santos', 'faculty', 'BSIS'],
    ['juan.delacruz@cas.edu', $default_password, 'Prof. Juan Dela Cruz', 'faculty', 'BSIS'],
    ['patricia.lee@cas.edu', $default_password, 'Dr. Patricia Lee', 'faculty', 'BSIT'],
    ['beatriz.morales@cas.edu', $default_password, 'Dr. Beatriz Morales', 'faculty', 'Psychology']
];

foreach ($default_users as $user) {
    $stmt = $conn->prepare("INSERT INTO users (email, password, full_name, role, department) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $user[0], $user[1], $user[2], $user[3], $user[4]);
    $stmt->execute();
    $stmt->close();
}
echo "✓ Default users created (password: password123)\n\n";

// Create documents table
echo "Creating documents table...\n";
$sql = "CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    faculty_name VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    document_category VARCHAR(50) NOT NULL,
    document_type VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    semester VARCHAR(50),
    term_type VARCHAR(50),
    exam_period VARCHAR(50),
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    approved_date DATETIME,
    approved_by INT,
    version INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_faculty (faculty_id),
    INDEX idx_department (department),
    INDEX idx_doc_type (document_type),
    INDEX idx_status (status),
    INDEX idx_academic_year (academic_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "✓ Documents table created successfully!\n\n";
} else {
    echo "✗ Error creating documents table: " . $conn->error . "\n\n";
}

// Create deadlines table
echo "Creating deadlines table...\n";
$sql_deadlines = "CREATE TABLE deadlines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_type VARCHAR(100) NOT NULL,
    deadline_date DATE NOT NULL,
    semester VARCHAR(50),
    academic_year VARCHAR(20) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_doc_type (document_type),
    INDEX idx_deadline (deadline_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql_deadlines) === TRUE) {
    echo "✓ Deadlines table created successfully!\n\n";
} else {
    echo "✗ Error creating deadlines table: " . $conn->error . "\n\n";
}

// Show summary
echo "=================================\n";
echo "DATABASE SETUP COMPLETE!\n";
echo "=================================\n\n";

// Check tables
$tables = ['users', 'documents', 'deadlines'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        $count = $conn->query("SELECT COUNT(*) as total FROM $table")->fetch_assoc();
        echo "✓ {$table} table exists ({$count['total']} records)\n";
    } else {
        echo "✗ {$table} table does not exist!\n";
    }
}

echo "\n\nDefault Login Credentials:\n";
echo "  Admin: admin@cas.edu / password123\n";
echo "  Dean: dean@cas.edu / password123\n";
echo "  Faculty: maria.santos@cas.edu / password123\n";

// Create uploads directory
$upload_dir = 'uploads/documents';
if (!file_exists($upload_dir)) {
    if (mkdir($upload_dir, 0777, true)) {
        echo "\n✓ Created uploads directory: $upload_dir\n";
    } else {
        echo "\n✗ Failed to create uploads directory\n";
    }
} else {
    echo "\n✓ Uploads directory already exists: $upload_dir\n";
}

echo "</pre>";

echo "<style>
body { font-family: Arial, sans-serif; padding: 2rem; background: #f5f5f5; }
h2 { color: #8b7355; }
pre { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.btn { display: inline-block; padding: 1rem 2rem; background: #8b7355; color: white; text-decoration: none; border-radius: 10px; margin: 0.5rem; font-weight: bold; }
.btn:hover { background: #6d5940; }
</style>";

echo "<p>";
echo "<a href='dashboard.php' class='btn'>Go to Dashboard</a>";
echo "<a href='upload-documents.php' class='btn'>Upload Documents</a>";
echo "<a href='annual-documents.php' class='btn'>View Repository</a>";
echo "</p>";

$conn->close();
?>
