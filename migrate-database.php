<?php
require_once 'config.php';

echo "=== Database Migration Tool ===\n\n";

// Check if rejection_reason column exists
$result = $conn->query("SHOW COLUMNS FROM documents LIKE 'rejection_reason'");
if ($result->num_rows == 0) {
    echo "Adding rejection_reason column to documents table...\n";
    $conn->query("ALTER TABLE documents ADD COLUMN rejection_reason TEXT AFTER status");
    echo "✓ rejection_reason column added\n\n";
} else {
    echo "✓ rejection_reason column already exists\n\n";
}

// Check if reviewed_by column exists
$result = $conn->query("SHOW COLUMNS FROM documents LIKE 'reviewed_by'");
if ($result->num_rows == 0) {
    echo "Adding reviewed_by column to documents table...\n";
    $conn->query("ALTER TABLE documents ADD COLUMN reviewed_by INT AFTER rejection_reason");
    echo "✓ reviewed_by column added\n\n";
} else {
    echo "✓ reviewed_by column already exists\n\n";
}

// Check if reviewed_at column exists
$result = $conn->query("SHOW COLUMNS FROM documents LIKE 'reviewed_at'");
if ($result->num_rows == 0) {
    echo "Adding reviewed_at column to documents table...\n";
    $conn->query("ALTER TABLE documents ADD COLUMN reviewed_at DATETIME AFTER reviewed_by");
    echo "✓ reviewed_at column added\n\n";
} else {
    echo "✓ reviewed_at column already exists\n\n";
}

// Fix file_name column if it doesn't exist
$result = $conn->query("SHOW COLUMNS FROM documents LIKE 'file_name'");
if ($result->num_rows == 0) {
    echo "Adding file_name column to documents table...\n";
    $conn->query("ALTER TABLE documents ADD COLUMN file_name VARCHAR(255) AFTER original_filename");
    // Copy data from filename if it exists
    $conn->query("UPDATE documents SET file_name = filename WHERE file_name IS NULL OR file_name = ''");
    echo "✓ file_name column added\n\n";
} else {
    echo "✓ file_name column already exists\n\n";
}

// Check if activity_logs table exists
$result = $conn->query("SHOW TABLES LIKE 'activity_logs'");
if ($result->num_rows == 0) {
    echo "Creating activity_logs table...\n";
    $sql = "CREATE TABLE activity_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        action VARCHAR(100) NOT NULL,
        entity_type VARCHAR(50),
        entity_id INT,
        details TEXT,
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user (user_id),
        INDEX idx_action (action),
        INDEX idx_entity (entity_type, entity_id),
        INDEX idx_created (created_at),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

    if ($conn->query($sql) === TRUE) {
        echo "✓ activity_logs table created\n\n";
    } else {
        echo "✗ Error creating activity_logs table: " . $conn->error . "\n\n";
    }
} else {
    echo "✓ activity_logs table already exists\n\n";
}

echo "=== Migration Complete ===\n";
$conn->close();
?>
