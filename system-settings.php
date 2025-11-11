<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Check if user is dean or admin
if ($user_role !== 'dean' && $user_role !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Get system settings from database or defaults
$settings = [
    'system_name' => 'Electronic Document Management System',
    'institution_name' => 'College of Arts and Sciences',
    'institution_acronym' => 'CAS',
    'academic_year' => '2024-2025',
    'current_semester' => '2nd Semester',
    'max_file_size' => '10',
    'allowed_extensions' => 'pdf',
    'email_notifications' => '1',
    'auto_approve' => '0',
    'deadline_reminders' => '1',
    'reminder_days' => '7'
];

// Check if settings table exists and load settings
$table_check = $conn->query("SHOW TABLES LIKE 'system_settings'");
if ($table_check && $table_check->num_rows > 0) {
    $result = $conn->query("SELECT setting_key, setting_value FROM system_settings");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
}

// Get statistics
$total_users = 0;
$total_documents = 0;
$storage_used = 0;

$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
if ($result) {
    $total_users = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count, SUM(file_size) as size FROM documents");
if ($result) {
    $row = $result->fetch_assoc();
    $total_documents = $row['count'];
    $storage_used = round($row['size'] / (1024 * 1024), 2); // Convert to MB
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/system-settings.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-folder-open"></i>
                    <span>EDMS</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="dashboard.php" class="nav-link">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="faculty-profile.php" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>Profile</span>
                        </a>
                    </li>

                    <li class="nav-item has-dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-folder"></i>
                            <span>Document Management</span>
                            <i class="fas fa-chevron-down dropdown-icon"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="upload-documents.php"><i class="fas fa-upload"></i> Upload Documents</a></li>
                            <li><a href="document-repository.php"><i class="fas fa-archive"></i> Document Repository</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="reports.php" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>

                    <!-- ADMIN FEATURES FOR DEAN -->
                    <li class="nav-item has-dropdown active">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-user-shield"></i>
                            <span>Admin Panel</span>
                            <i class="fas fa-chevron-down dropdown-icon"></i>
                        </a>
                        <ul class="dropdown-menu" style="display: block;">
                            <li><a href="approve-documents.php"><i class="fas fa-check-circle"></i> Approve Documents</a></li>
                            <li><a href="manage-deadlines.php"><i class="fas fa-calendar-check"></i> Manage Deadlines</a></li>
                            <li class="active"><a href="system-settings.php"><i class="fas fa-cogs"></i> System Settings</a></li>
                            <li><a href="activity-logs.php"><i class="fas fa-clipboard-list"></i> Activity Logs</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="settings.php" class="nav-link">
                            <i class="fas fa-user-cog"></i>
                            <span>Account Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-info">
                        <h4><?php echo htmlspecialchars($first_name); ?></h4>
                        <p><?php echo ucfirst($user_role); ?></p>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-content">
                    <div class="greeting-section">
                        <h1 class="page-title">System Settings</h1>
                        <p class="page-subtitle">Configure system-wide settings and preferences</p>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <!-- System Statistics -->
                <div class="stats-grid">
                    <div class="stat-card glass">
                        <div class="stat-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $total_users; ?></h3>
                            <p>Active Users</p>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon documents">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $total_documents; ?></h3>
                            <p>Total Documents</p>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon storage">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="stat-details">
                            <h3><?php echo $storage_used; ?> MB</h3>
                            <p>Storage Used</p>
                        </div>
                    </div>
                </div>

                <!-- Settings Form -->
                <form id="settingsForm" class="settings-form">
                    <!-- General Settings -->
                    <div class="settings-section glass">
                        <div class="section-header">
                            <h2><i class="fas fa-building"></i> General Settings</h2>
                        </div>
                        <div class="settings-grid">
                            <div class="form-group">
                                <label class="form-label">System Name</label>
                                <input type="text" name="system_name" class="form-input" value="<?php echo htmlspecialchars($settings['system_name']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Institution Name</label>
                                <input type="text" name="institution_name" class="form-input" value="<?php echo htmlspecialchars($settings['institution_name']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Institution Acronym</label>
                                <input type="text" name="institution_acronym" class="form-input" value="<?php echo htmlspecialchars($settings['institution_acronym']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Current Academic Year</label>
                                <select name="academic_year" class="form-select">
                                    <option value="2024-2025" <?php echo $settings['academic_year'] === '2024-2025' ? 'selected' : ''; ?>>2024-2025</option>
                                    <option value="2025-2026" <?php echo $settings['academic_year'] === '2025-2026' ? 'selected' : ''; ?>>2025-2026</option>
                                    <option value="2023-2024" <?php echo $settings['academic_year'] === '2023-2024' ? 'selected' : ''; ?>>2023-2024</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Current Semester</label>
                                <select name="current_semester" class="form-select">
                                    <option value="1st Semester" <?php echo $settings['current_semester'] === '1st Semester' ? 'selected' : ''; ?>>1st Semester</option>
                                    <option value="2nd Semester" <?php echo $settings['current_semester'] === '2nd Semester' ? 'selected' : ''; ?>>2nd Semester</option>
                                    <option value="Summer" <?php echo $settings['current_semester'] === 'Summer' ? 'selected' : ''; ?>>Summer</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Settings -->
                    <div class="settings-section glass">
                        <div class="section-header">
                            <h2><i class="fas fa-upload"></i> Upload Settings</h2>
                        </div>
                        <div class="settings-grid">
                            <div class="form-group">
                                <label class="form-label">Maximum File Size (MB)</label>
                                <input type="number" name="max_file_size" class="form-input" value="<?php echo htmlspecialchars($settings['max_file_size']); ?>" min="1" max="50">
                                <small class="form-hint">Maximum file size allowed for uploads</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Allowed File Extensions</label>
                                <input type="text" name="allowed_extensions" class="form-input" value="<?php echo htmlspecialchars($settings['allowed_extensions']); ?>">
                                <small class="form-hint">Comma-separated list (e.g., pdf,doc,docx)</small>
                            </div>
                        </div>
                    </div>

                    <!-- Notification Settings -->
                    <div class="settings-section glass">
                        <div class="section-header">
                            <h2><i class="fas fa-bell"></i> Notification Settings</h2>
                        </div>
                        <div class="settings-grid">
                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="email_notifications" value="1" <?php echo $settings['email_notifications'] == '1' ? 'checked' : ''; ?>>
                                    <span>Enable Email Notifications</span>
                                </label>
                                <small class="form-hint">Send email notifications for document submissions and approvals</small>
                            </div>

                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="deadline_reminders" value="1" <?php echo $settings['deadline_reminders'] == '1' ? 'checked' : ''; ?>>
                                    <span>Enable Deadline Reminders</span>
                                </label>
                                <small class="form-hint">Send reminders before deadlines</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Reminder Days Before Deadline</label>
                                <input type="number" name="reminder_days" class="form-input" value="<?php echo htmlspecialchars($settings['reminder_days']); ?>" min="1" max="30">
                                <small class="form-hint">Number of days before deadline to send reminders</small>
                            </div>
                        </div>
                    </div>

                    <!-- Document Processing -->
                    <div class="settings-section glass">
                        <div class="section-header">
                            <h2><i class="fas fa-cog"></i> Document Processing</h2>
                        </div>
                        <div class="settings-grid">
                            <div class="form-group checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="auto_approve" value="1" <?php echo $settings['auto_approve'] == '1' ? 'checked' : ''; ?>>
                                    <span>Auto-approve Documents</span>
                                </label>
                                <small class="form-hint">Automatically approve documents upon upload (not recommended)</small>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="location.reload()">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        document.getElementById('settingsForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const settings = {};

            // Convert FormData to object
            for (let [key, value] of formData.entries()) {
                settings[key] = value;
            }

            // Handle checkboxes that aren't checked
            const checkboxes = ['email_notifications', 'auto_approve', 'deadline_reminders'];
            checkboxes.forEach(checkbox => {
                if (!settings[checkbox]) {
                    settings[checkbox] = '0';
                }
            });

            fetch('api/save-settings.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(settings)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Settings saved successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving settings.');
            });
        });
    </script>
</body>
</html>
