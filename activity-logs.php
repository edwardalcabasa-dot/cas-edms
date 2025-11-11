<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Check if user is dean or admin
if ($user_role !== 'dean' && $user_role !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Get filter parameters
$action_filter = isset($_GET['action']) ? $_GET['action'] : 'all';
$user_filter = isset($_GET['user']) ? intval($_GET['user']) : 0;
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-d', strtotime('-30 days'));
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d');

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 50;
$offset = ($page - 1) * $per_page;

// Build query
$query = "SELECT l.*, u.full_name, u.email, u.role
          FROM activity_logs l
          LEFT JOIN users u ON l.user_id = u.id
          WHERE DATE(l.created_at) BETWEEN '$date_from' AND '$date_to'";

if ($action_filter !== 'all') {
    $query .= " AND l.action = '" . $conn->real_escape_string($action_filter) . "'";
}

if ($user_filter > 0) {
    $query .= " AND l.user_id = $user_filter";
}

$query .= " ORDER BY l.created_at DESC LIMIT $per_page OFFSET $offset";

$logs = [];
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
}

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM activity_logs l WHERE DATE(l.created_at) BETWEEN '$date_from' AND '$date_to'";
if ($action_filter !== 'all') {
    $count_query .= " AND l.action = '" . $conn->real_escape_string($action_filter) . "'";
}
if ($user_filter > 0) {
    $count_query .= " AND l.user_id = $user_filter";
}
$total_result = $conn->query($count_query);
$total_logs = $total_result ? $total_result->fetch_assoc()['total'] : 0;
$total_pages = ceil($total_logs / $per_page);

// Get all users for filter
$users = [];
$users_result = $conn->query("SELECT id, full_name, role FROM users ORDER BY full_name");
if ($users_result) {
    while ($row = $users_result->fetch_assoc()) {
        $users[] = $row;
    }
}

// Action types
$action_types = [
    'approved' => 'Document Approved',
    'rejected' => 'Document Rejected',
    'upload' => 'Document Uploaded',
    'create_deadline' => 'Deadline Created',
    'update_deadline' => 'Deadline Updated',
    'delete_deadline' => 'Deadline Deleted',
    'update_settings' => 'Settings Updated',
    'login' => 'User Login',
    'logout' => 'User Logout'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/activity-logs.css">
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
                            <li><a href="system-settings.php"><i class="fas fa-cogs"></i> System Settings</a></li>
                            <li class="active"><a href="activity-logs.php"><i class="fas fa-clipboard-list"></i> Activity Logs</a></li>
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
                        <h1 class="page-title">Activity Logs</h1>
                        <p class="page-subtitle">Monitor all system activities and user actions</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-refresh" onclick="location.reload()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button class="btn-export" onclick="exportLogs()">
                            <i class="fas fa-file-export"></i> Export Logs
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="dashboard-content">
                <!-- Filters -->
                <div class="filters-card glass">
                    <form method="GET" action="activity-logs.php" class="filters-form">
                        <div class="filter-row">
                            <div class="filter-item">
                                <label>Action Type</label>
                                <select name="action" class="filter-select">
                                    <option value="all" <?php echo $action_filter === 'all' ? 'selected' : ''; ?>>All Actions</option>
                                    <?php foreach ($action_types as $key => $label): ?>
                                    <option value="<?php echo $key; ?>" <?php echo $action_filter === $key ? 'selected' : ''; ?>><?php echo $label; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label>User</label>
                                <select name="user" class="filter-select">
                                    <option value="0" <?php echo $user_filter == 0 ? 'selected' : ''; ?>>All Users</option>
                                    <?php foreach ($users as $u): ?>
                                    <option value="<?php echo $u['id']; ?>" <?php echo $user_filter == $u['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($u['full_name']); ?> (<?php echo ucfirst($u['role']); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-item">
                                <label>Date From</label>
                                <input type="date" name="date_from" class="filter-input" value="<?php echo $date_from; ?>">
                            </div>

                            <div class="filter-item">
                                <label>Date To</label>
                                <input type="date" name="date_to" class="filter-input" value="<?php echo $date_to; ?>">
                            </div>

                            <div class="filter-item">
                                <button type="submit" class="btn-filter">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Logs Table -->
                <div class="logs-table-card glass">
                    <div class="table-header">
                        <h3><i class="fas fa-list"></i> Activity Logs</h3>
                        <span class="record-count"><?php echo $total_logs; ?> total records</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="logs-table">
                            <thead>
                                <tr>
                                    <th>Timestamp</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Details</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="5" class="no-data">
                                        <i class="fas fa-inbox"></i>
                                        <p>No activity logs found for the selected filters</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td class="timestamp">
                                        <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                                    </td>
                                    <td>
                                        <div class="user-info">
                                            <strong><?php echo htmlspecialchars($log['full_name'] ?? 'Unknown User'); ?></strong>
                                            <span class="role-badge <?php echo strtolower($log['role'] ?? 'faculty'); ?>">
                                                <?php echo ucfirst($log['role'] ?? 'Faculty'); ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="action-badge <?php echo $log['action']; ?>">
                                            <?php
                                            $action_icon = match($log['action']) {
                                                'approved' => 'fa-check-circle',
                                                'rejected' => 'fa-times-circle',
                                                'upload' => 'fa-upload',
                                                'create_deadline', 'update_deadline' => 'fa-calendar',
                                                'delete_deadline' => 'fa-trash',
                                                'update_settings' => 'fa-cog',
                                                'login' => 'fa-sign-in-alt',
                                                'logout' => 'fa-sign-out-alt',
                                                default => 'fa-info-circle'
                                            };
                                            ?>
                                            <i class="fas <?php echo $action_icon; ?>"></i>
                                            <?php echo $action_types[$log['action']] ?? ucfirst(str_replace('_', ' ', $log['action'])); ?>
                                        </span>
                                    </td>
                                    <td class="details">
                                        <?php echo htmlspecialchars($log['details'] ?? 'No details available'); ?>
                                    </td>
                                    <td class="ip-address">
                                        <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&action=<?php echo $action_filter; ?>&user=<?php echo $user_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>" class="page-btn">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                        <?php endif; ?>

                        <span class="page-info">Page <?php echo $page; ?> of <?php echo $total_pages; ?></span>

                        <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>&action=<?php echo $action_filter; ?>&user=<?php echo $user_filter; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>" class="page-btn">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        function exportLogs() {
            const params = new URLSearchParams(window.location.search);
            alert('📊 Exporting Activity Logs...\n\nThis feature will download a CSV file with all filtered logs.');
            // In production, this would call an export API endpoint
        }
    </script>
</body>
</html>
