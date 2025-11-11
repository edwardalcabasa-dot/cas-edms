<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get parameters
$doc_type = isset($_GET['doc_type']) ? $_GET['doc_type'] : '';
$doc_name = isset($_GET['doc_name']) ? $_GET['doc_name'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';

if (empty($doc_type)) {
    header('Location: annual-documents.php');
    exit();
}

// Departments in CAS
$departments = [
    ['id' => 'bsis', 'name' => 'BS Information System', 'icon' => 'fa-laptop-code', 'faculty_count' => 8, 'color' => '#667eea'],
    ['id' => 'bsit', 'name' => 'BS Information Technology', 'icon' => 'fa-network-wired', 'faculty_count' => 7, 'color' => '#f093fb'],
    ['id' => 'psychology', 'name' => 'BS Psychology', 'icon' => 'fa-brain', 'faculty_count' => 6, 'color' => '#4facfe'],
    ['id' => 'statistics', 'name' => 'BS Statistics', 'icon' => 'fa-chart-line', 'faculty_count' => 5, 'color' => '#43e97b'],
    ['id' => 'all', 'name' => 'All Departments', 'icon' => 'fa-building', 'faculty_count' => 32, 'color' => '#8b7355'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Department - EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .breadcrumb {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.95rem;
        }

        .breadcrumb-item {
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
            font-weight: 600;
        }

        .breadcrumb-separator {
            color: var(--text-secondary);
        }

        .department-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .department-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .department-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--dept-color);
        }

        .department-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
            border-color: rgba(139, 115, 85, 0.5);
        }

        .dept-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            background: var(--dept-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .dept-icon i {
            font-size: 2rem;
            color: white;
        }

        .dept-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .dept-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        .select-dept-btn {
            width: 100%;
            padding: 0.875rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .select-dept-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.02);
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .back-button:hover {
            background: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <div class="dashboard-layout">
        <!-- Sidebar (same as before) -->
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
                    <li class="nav-item">
                        <a href="faculty-profile.php" class="nav-link">
                            <i class="fas fa-user"></i>
                            <span>Faculty Profile</span>
                        </a>
                    </li>
                    <li class="nav-item has-dropdown active">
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
            <header class="top-header">
                <div class="header-content">
                    <div class="greeting-section">
                        <h1 class="greeting-title">Select Department</h1>
                        <p class="greeting-subtitle">Choose a department to view faculty members</p>
                    </div>
                </div>
            </header>

            <div class="dashboard-content">
                <!-- Breadcrumb -->
                <div class="breadcrumb">
                    <div class="breadcrumb-item">
                        <i class="fas fa-file-alt"></i>
                        <?php echo htmlspecialchars($doc_name); ?>
                    </div>
                    <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
                    <div class="breadcrumb-item active">
                        <i class="fas fa-building"></i>
                        Select Department
                    </div>
                </div>

                <!-- Back Button -->
                <?php if (!empty($semester)): ?>
                <a href="semester-documents.php?sem=<?php echo urlencode($semester); ?>" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Document Types
                </a>
                <?php else: ?>
                <a href="annual-documents.php" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Document Types
                </a>
                <?php endif; ?>

                <!-- Department Grid -->
                <div class="department-grid">
                    <?php foreach ($departments as $dept): ?>
                    <div class="department-card" style="--dept-color: <?php echo $dept['color']; ?>;">
                        <div class="dept-icon">
                            <i class="fas <?php echo $dept['icon']; ?>"></i>
                        </div>
                        <h3 class="dept-name"><?php echo $dept['name']; ?></h3>
                        <div class="dept-info">
                            <i class="fas fa-users"></i>
                            <span><?php echo $dept['faculty_count']; ?> Faculty Members</span>
                        </div>
                        <button class="select-dept-btn" onclick="selectDepartment('<?php echo $dept['id']; ?>', '<?php echo addslashes($dept['name']); ?>')">
                            <i class="fas fa-arrow-right"></i>
                            View Faculty
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        function selectDepartment(deptId, deptName) {
            const urlParams = new URLSearchParams(window.location.search);
            const docType = urlParams.get('doc_type');
            const docName = urlParams.get('doc_name');
            const semester = urlParams.get('semester');

            let url = 'select-faculty.php?doc_type=' + docType + '&doc_name=' + encodeURIComponent(docName) + '&dept_id=' + deptId + '&dept_name=' + encodeURIComponent(deptName);

            if (semester) {
                url += '&semester=' + encodeURIComponent(semester);
            }

            window.location.href = url;
        }
    </script>
</body>
</html>
