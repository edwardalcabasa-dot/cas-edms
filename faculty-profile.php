<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get greeting based on time of day in Philippines
date_default_timezone_set('Asia/Manila');
$hour = date('H');
$greeting = '';
if ($hour >= 5 && $hour < 12) {
    $greeting = 'Good Morning';
} elseif ($hour >= 12 && $hour < 18) {
    $greeting = 'Good Afternoon';
} else {
    $greeting = 'Good Evening';
}

// Get user title based on role
$user_title = '';
if ($user_role === 'dean') {
    $user_title = 'CAS Dean';
} else {
    $user_title = ucfirst($user_role);
}

// Fetch faculty data with filters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$department_filter = isset($_GET['department']) ? $_GET['department'] : '';
$role_filter = isset($_GET['role']) ? $_GET['role'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';

// Build query with parameterized statements
$query = "SELECT u.*,
          CONCAT(u.first_name, ' ', u.last_name) as full_name
          FROM users u
          WHERE u.role IN ('dean', 'faculty')";

$params = [];
$types = '';

// Apply filters
if ($search) {
    $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
    $search_param = "%{$search}%";
    $params[] = &$search_param;
    $params[] = &$search_param;
    $params[] = &$search_param;
    $types .= 'sss';
}

if ($department_filter) {
    $query .= " AND u.department = ?";
    $params[] = &$department_filter;
    $types .= 's';
}

if ($role_filter) {
    $query .= " AND u.role = ?";
    $params[] = &$role_filter;
    $types .= 's';
}

// Apply sorting - whitelist allowed values
$allowed_sorts = ['name_asc' => 'u.first_name ASC, u.last_name ASC',
                  'name_desc' => 'u.first_name DESC, u.last_name DESC',
                  'role' => 'u.role ASC'];
$sort_clause = $allowed_sorts[$sort] ?? $allowed_sorts['name_asc'];
$query .= " ORDER BY " . $sort_clause;

// Execute query
$faculty_members = [];
if (count($params) > 0) {
    $stmt = $conn->prepare($query);
    array_unshift($params, $types);
    call_user_func_array([$stmt, 'bind_param'], $params);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $faculty_members[] = $row;
        }
    }
    $stmt->close();
} else {
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $faculty_members[] = $row;
        }
    }
}

$total_faculty = count($faculty_members);

// Get all departments for filter
$departments_result = $conn->query("SELECT DISTINCT department FROM users WHERE department IS NOT NULL AND department != ''");
$departments = [];
if ($departments_result) {
    while ($row = $departments_result->fetch_assoc()) {
        $departments[] = $row['department'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Profile - EDMS | College of Arts and Sciences</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/faculty-profile.css">
    <link rel="stylesheet" href="assets/css/toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <script src="assets/js/toast.js"></script>
    <script>
    // Show toast notifications based on session messages
    document.addEventListener('DOMContentLoaded', function() {
        <?php
        if (isset($_SESSION['login_success'])) {
            echo "Toast.success('Welcome, " . htmlspecialchars($_SESSION['first_name']) . "!', 'Login Successful');";
            unset($_SESSION['login_success']);
        }
        if (isset($_SESSION['error'])) {
            echo "Toast.error('" . addslashes($_SESSION['error']) . "');";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "Toast.success('" . addslashes($_SESSION['success']) . "');";
            unset($_SESSION['success']);
        }
        ?>
    });
    </script>

    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <svg width="40" height="40" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="60" height="60" rx="8" fill="rgba(255, 255, 255, 0.15)"/>
                        <path d="M20 15h20v5H20v-5zm0 10h20v5H20v-5zm0 10h15v5H20v-5z" fill="white"/>
                    </svg>
                    <span class="logo-text">EDMS</span>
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

                    <li class="nav-item active">
                        <a href="faculty-profile.php" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>Faculty Profile</span>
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
                            <li><a href="annual-documents.php"><i class="fas fa-calendar-check"></i> Annual Documents</a></li>
                            <li class="dropdown-sub-item">
                                <span style="padding: 8px 20px 8px 55px; display: block; color: rgba(255,255,255,0.5); font-size: 12px; font-weight: 600;">SEMESTER-BASED</span>
                            </li>
                            <li><a href="semester-documents.php?sem=first"><i class="fas fa-calendar"></i> First Semester</a></li>
                            <li><a href="semester-documents.php?sem=second"><i class="fas fa-calendar-alt"></i> Second Semester</a></li>
                            <li><a href="semester-documents.php?sem=summer"><i class="fas fa-sun"></i> Summer</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="reports.php" class="nav-link">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>

                    <?php if ($user_role === 'dean'): ?>
                    <!-- ADMIN FEATURES FOR DEAN -->
                    <li class="nav-item has-dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-user-shield"></i>
                            <span>Admin Panel</span>
                            <i class="fas fa-chevron-down dropdown-icon"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="manage-faculty.php"><i class="fas fa-users"></i> Manage Faculty</a></li>
                            <li><a href="approve-documents.php"><i class="fas fa-check-circle"></i> Approve Documents</a></li>
                            <li><a href="manage-deadlines.php"><i class="fas fa-calendar-check"></i> Manage Deadlines</a></li>
                            <li><a href="system-settings.php"><i class="fas fa-cogs"></i> System Settings</a></li>
                            <li><a href="activity-logs.php"><i class="fas fa-clipboard-list"></i> Activity Logs</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a href="settings.php" class="nav-link">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($first_name, 0, 1)); ?>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($first_name); ?></div>
                        <div class="user-role"><?php echo ucfirst($user_role); ?></div>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Header with Personalized Greeting -->
            <header class="top-header">
                <div class="header-content">
                    <div class="greeting-section">
                        <h1 class="greeting-title">Faculty Profile</h1>
                        <p class="greeting-subtitle">Manage professional information and documents</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-primary" id="addFacultyBtn">
                            <i class="fas fa-user-plus"></i>
                            Add New Faculty
                        </button>
                    </div>
                </div>
            </header>

            <!-- Faculty Content -->
            <div class="dashboard-content">
                <!-- Search and Filters Section -->
                <div class="filters-section glass">
                    <div class="filters-row">
                        <!-- Search Bar -->
                        <div class="search-wrapper">
                            <i class="fas fa-search search-icon"></i>
                            <input
                                type="text"
                                class="search-input"
                                placeholder="Search by name or email..."
                                value="<?php echo htmlspecialchars($search); ?>"
                                id="searchInput"
                            >
                        </div>

                        <!-- Filters -->
                        <div class="filter-group">
                            <select class="filter-select" id="departmentFilter">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?php echo htmlspecialchars($dept); ?>" <?php echo $department_filter == $dept ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($dept); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select class="filter-select" id="roleFilter">
                                <option value="">All Positions</option>
                                <option value="dean" <?php echo $role_filter == 'dean' ? 'selected' : ''; ?>>Dean</option>
                                <option value="professor" <?php echo $role_filter == 'professor' ? 'selected' : ''; ?>>Professor</option>
                                <option value="associate_professor" <?php echo $role_filter == 'associate_professor' ? 'selected' : ''; ?>>Associate Professor</option>
                                <option value="instructor" <?php echo $role_filter == 'instructor' ? 'selected' : ''; ?>>Instructor</option>
                            </select>

                            <select class="filter-select" id="sortFilter">
                                <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Sort by Name (A-Z)</option>
                                <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Sort by Name (Z-A)</option>
                                <option value="role" <?php echo $sort == 'role' ? 'selected' : ''; ?>>Sort by Role</option>
                            </select>

                            <button class="btn-filter" id="applyFilters">
                                <i class="fas fa-filter"></i>
                                Apply Filters
                            </button>
                        </div>
                    </div>

                    <!-- Faculty Count -->
                    <div class="faculty-count">
                        <i class="fas fa-users"></i>
                        <span>Total Faculty Members: <strong><?php echo $total_faculty; ?></strong></span>
                    </div>
                </div>

                <!-- Faculty Cards Grid -->
                <div class="faculty-grid">
                    <?php foreach ($faculty_members as $faculty): ?>
                        <div class="faculty-card glass" onclick="viewFaculty(<?php echo $faculty['id']; ?>)" style="cursor: pointer;">
                            <div class="faculty-card-header">
                                <div class="faculty-avatar">
                                    <?php
                                    // If there's a profile image, show it, otherwise show initials
                                    if (!empty($faculty['profile_image'])) {
                                        echo '<img src="' . htmlspecialchars($faculty['profile_image']) . '" alt="' . htmlspecialchars($faculty['full_name']) . '">';
                                    } else {
                                        echo strtoupper(substr($faculty['first_name'], 0, 1) . substr($faculty['last_name'], 0, 1));
                                    }
                                    ?>
                                </div>
                                <div class="faculty-status-badge <?php echo $faculty['status']; ?>">
                                    <?php echo ucfirst($faculty['status']); ?>
                                </div>
                            </div>

                            <div class="faculty-card-body">
                                <h3 class="faculty-name"><?php echo htmlspecialchars($faculty['full_name']); ?></h3>

                                <div class="faculty-info">
                                    <div class="info-item">
                                        <i class="fas fa-briefcase"></i>
                                        <span><?php echo ucfirst($faculty['role']); ?></span>
                                    </div>

                                    <div class="info-item">
                                        <i class="fas fa-building"></i>
                                        <span><?php echo htmlspecialchars($faculty['department'] ?: 'Not Assigned'); ?></span>
                                    </div>

                                    <div class="info-item">
                                        <i class="fas fa-graduation-cap"></i>
                                        <span><?php echo htmlspecialchars($faculty['course'] ?: 'General'); ?></span>
                                    </div>

                                    <div class="info-item">
                                        <i class="fas fa-envelope"></i>
                                        <span class="email-text"><?php echo htmlspecialchars($faculty['email']); ?></span>
                                    </div>
                                </div>

                                <div class="faculty-description">
                                    <p>
                                        <?php
                                        // Sample description - you can add a description field to the database
                                        if ($faculty['role'] === 'dean') {
                                            echo "College of Arts and Sciences Dean. Responsible for academic leadership, faculty management, and strategic planning.";
                                        } else {
                                            echo "Faculty member specializing in " . htmlspecialchars($faculty['course'] ?: 'various subjects') . ". Committed to excellence in teaching and research.";
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>

                            <div class="faculty-card-footer">
                                <button class="btn-action btn-view" onclick="event.stopPropagation(); viewFaculty(<?php echo $faculty['id']; ?>)">
                                    <i class="fas fa-eye"></i>
                                    View Profile
                                </button>

                                <?php if ($user_role === 'dean'): ?>
                                    <button class="btn-action btn-edit" onclick="event.stopPropagation(); editFaculty(<?php echo $faculty['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </button>

                                    <?php if ($faculty['id'] != $user_id): ?>
                                        <button class="btn-action btn-delete" onclick="event.stopPropagation(); deleteFaculty(<?php echo $faculty['id']; ?>, '<?php echo htmlspecialchars($faculty['full_name']); ?>')">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </button>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (empty($faculty_members)): ?>
                        <div class="no-results glass">
                            <i class="fas fa-user-slash"></i>
                            <h3>No Faculty Members Found</h3>
                            <p>Try adjusting your search or filter criteria.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        // Apply filters
        document.getElementById('applyFilters').addEventListener('click', function() {
            const search = document.getElementById('searchInput').value;
            const department = document.getElementById('departmentFilter').value;
            const role = document.getElementById('roleFilter').value;
            const sort = document.getElementById('sortFilter').value;

            let url = 'faculty-profile.php?';
            if (search) url += 'search=' + encodeURIComponent(search) + '&';
            if (department) url += 'department=' + encodeURIComponent(department) + '&';
            if (role) url += 'role=' + encodeURIComponent(role) + '&';
            if (sort) url += 'sort=' + encodeURIComponent(sort);

            window.location.href = url;
        });

        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('applyFilters').click();
            }
        });

        // Faculty action functions
        function viewFaculty(id) {
            window.location.href = 'view-faculty.php?id=' + id;
        }

        function editFaculty(id) {
            window.location.href = 'edit-faculty.php?id=' + id;
        }

        function deleteFaculty(id, name) {
            if (confirm('Are you sure you want to delete ' + name + '? This action cannot be undone.')) {
                window.location.href = 'delete-faculty.php?id=' + id;
            }
        }

        // Add new faculty
        document.getElementById('addFacultyBtn').addEventListener('click', function() {
            window.location.href = 'add-faculty.php';
        });
    </script>
</body>
</html>
