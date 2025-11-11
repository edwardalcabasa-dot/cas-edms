<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Fetch dashboard data
$current_semester = "2nd Semester 2024-2025";
$total_documents = 0;
$pending_uploads = 0;
$compliance_rate = 0;
$total_faculty = 0;

// Get total documents (for all faculty or specific faculty based on role)
if ($user_role === 'dean' || $user_role === 'admin') {
    $result = $conn->query("SELECT COUNT(*) as count FROM documents");
} else {
    $result = $conn->query("SELECT COUNT(*) as count FROM documents WHERE faculty_id = '$user_id'");
}
if ($result && $row = $result->fetch_assoc()) {
    $total_documents = $row['count'];
}

// Get pending uploads
if ($user_role === 'dean' || $user_role === 'admin') {
    $result = $conn->query("SELECT COUNT(*) as count FROM documents WHERE status = 'Pending'");
} else {
    $result = $conn->query("SELECT COUNT(*) as count FROM documents WHERE faculty_id = '$user_id' AND status = 'Pending'");
}
if ($result && $row = $result->fetch_assoc()) {
    $pending_uploads = $row['count'];
}

// Calculate compliance rate (simplified - based on approved vs total)
if ($user_role === 'dean' || $user_role === 'admin') {
    $result = $conn->query("SELECT
        COUNT(CASE WHEN status = 'Approved' THEN 1 END) * 100.0 / NULLIF(COUNT(*), 0) as rate
        FROM documents");
} else {
    $result = $conn->query("SELECT
        COUNT(CASE WHEN status = 'Approved' THEN 1 END) * 100.0 / NULLIF(COUNT(*), 0) as rate
        FROM documents WHERE faculty_id = '$user_id'");
}
if ($result && $row = $result->fetch_assoc()) {
    $compliance_rate = round($row['rate'] ?? 0, 1);
}

// Get total faculty (Dean has admin access)
if ($user_role === 'dean') {
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'faculty' AND status = 'active'");
    if ($result && $row = $result->fetch_assoc()) {
        $total_faculty = $row['count'];
    }
}

// Get recent activities
$recent_activities = [];
$result = $conn->query("SELECT * FROM activity_logs WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT 10");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_activities[] = $row;
    }
}

// Get upcoming deadlines
$upcoming_deadlines = [];
$result = $conn->query("SELECT * FROM deadlines WHERE deadline_date >= CURDATE() ORDER BY deadline_date ASC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $upcoming_deadlines[] = $row;
    }
}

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - EDMS | College of Arts and Sciences</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
                    <li class="nav-item active">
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
                            <i class="fas fa-user-cog"></i>
                            <span>Account Settings</span>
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
                        <h1 class="greeting-title"><?php echo $greeting; ?>, <?php echo $user_title; ?>!</h1>
                        <p class="greeting-subtitle">Welcome to your EDMS dashboard. Here's what's happening today.</p>
                    </div>
                    <div class="header-actions">
                        <div class="semester-badge">
                            <i class="fas fa-calendar"></i>
                            <?php echo $current_semester; ?>
                        </div>
                        <button class="notification-btn" id="notificationBtn">
                            <i class="fas fa-bell"></i>
                            <span class="notification-badge">3</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Analytics Cards -->
                <div class="analytics-section">
                    <div class="analytics-grid">
                        <!-- Total Documents Card -->
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-value"><?php echo $total_documents; ?></h3>
                                <p class="stat-label">Total Documents</p>
                                <span class="stat-change positive">
                                    <i class="fas fa-arrow-up"></i> 12% from last month
                                </span>
                            </div>
                        </div>

                        <!-- Pending Uploads Card -->
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-value"><?php echo $pending_uploads; ?></h3>
                                <p class="stat-label">Pending Uploads</p>
                                <span class="stat-change negative">
                                    <i class="fas fa-arrow-down"></i> 5 due this week
                                </span>
                            </div>
                        </div>

                        <!-- Compliance Rate Card -->
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-value"><?php echo $compliance_rate; ?>%</h3>
                                <p class="stat-label">Compliance Rate</p>
                                <span class="stat-change positive">
                                    <i class="fas fa-arrow-up"></i> 8% improvement
                                </span>
                            </div>
                        </div>

                        <!-- Analytics Card -->
                        <div class="stat-card">
                            <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-details">
                                <h3 class="stat-value"><?php echo round($compliance_rate, 1); ?>%</h3>
                                <p class="stat-label">Overall Compliance</p>
                                <span class="stat-change <?php echo $compliance_rate >= 80 ? 'positive' : 'negative'; ?>">
                                    <i class="fas fa-chart-line"></i> <?php echo $compliance_rate >= 80 ? 'Good' : 'Needs Improvement'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Charts Section -->
                <div class="analytics-charts-section">
                    <div class="charts-grid">
                        <!-- Document Submission Trend Chart -->
                        <div class="chart-card glass">
                            <div class="chart-header">
                                <h3 class="chart-title">
                                    <i class="fas fa-chart-line"></i>
                                    Document Submission & Approval Trend
                                </h3>
                                <select class="chart-filter">
                                    <option>Last 7 Days</option>
                                    <option>Last 30 Days</option>
                                    <option>Last 3 Months</option>
                                </select>
                            </div>
                            <div class="chart-body">
                                <canvas id="submissionTrendChart"></canvas>
                            </div>
                            <p style="font-size: 0.875rem; color: #6c5f4d; margin-top: 12px; padding: 0 10px;">
                                Track daily document submission activity and approval rates to monitor faculty engagement and processing efficiency.
                            </p>
                        </div>

                        <!-- Document Status Distribution Chart -->
                        <div class="chart-card glass">
                            <div class="chart-header">
                                <h3 class="chart-title">
                                    <i class="fas fa-chart-pie"></i>
                                    Document Status Distribution
                                </h3>
                            </div>
                            <div class="chart-body">
                                <canvas id="statusDistributionChart"></canvas>
                            </div>
                            <p style="font-size: 0.875rem; color: #6c5f4d; margin-top: 12px; padding: 0 10px;">
                                Real-time overview of document processing status showing approval rates and pending items across all submissions.
                            </p>
                        </div>

                        <!-- Compliance by Category Chart -->
                        <div class="chart-card glass chart-card-wide">
                            <div class="chart-header">
                                <h3 class="chart-title">
                                    <i class="fas fa-chart-bar"></i>
                                    Compliance Rate by Document Category
                                </h3>
                                <div class="chart-stats">
                                    <div class="stat-mini">
                                        <span class="stat-mini-label">Overall</span>
                                        <span class="stat-mini-value"><?php echo $compliance_rate; ?>%</span>
                                    </div>
                                    <div class="stat-mini">
                                        <span class="stat-mini-label">Target</span>
                                        <span class="stat-mini-value" style="color: #28a745;">90%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="chart-body">
                                <canvas id="complianceByCategoryChart"></canvas>
                            </div>
                            <p style="font-size: 0.875rem; color: #6c5f4d; margin-top: 12px; padding: 0 10px;">
                                Detailed compliance tracking across all required document categories. <span style="color: #28a745; font-weight: 600;">Green</span> indicates excellent compliance (≥90%),
                                <span style="color: #ffc107; font-weight: 600;">Yellow</span> indicates good compliance (75-89%), and
                                <span style="color: #dc3545; font-weight: 600;">Red</span> indicates areas needing improvement (<75%).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Main Grid: Activities and Calendar -->
                <div class="main-grid">
                    <!-- Recent Activities -->
                    <div class="content-card activities-card">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-history"></i>
                                Recent Activities
                            </h2>
                            <a href="activities.php" class="view-all-link">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="activities-list">
                                <?php if (empty($recent_activities)): ?>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: #e3f2fd;">
                                            <i class="fas fa-info-circle" style="color: #2196f3;"></i>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-text">Uploaded "Syllabus_CS101.pdf"</p>
                                            <span class="activity-time">2 hours ago</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: #f3e5f5;">
                                            <i class="fas fa-check-circle" style="color: #9c27b0;"></i>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-text">Document "Grade Sheet" approved</p>
                                            <span class="activity-time">5 hours ago</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: #fff3e0;">
                                            <i class="fas fa-edit" style="color: #ff9800;"></i>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-text">Updated faculty profile</p>
                                            <span class="activity-time">1 day ago</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: #e8f5e9;">
                                            <i class="fas fa-file-upload" style="color: #4caf50;"></i>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-text">Uploaded 3 semester documents</p>
                                            <span class="activity-time">2 days ago</span>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon" style="background: #fce4ec;">
                                            <i class="fas fa-trash" style="color: #e91e63;"></i>
                                        </div>
                                        <div class="activity-details">
                                            <p class="activity-text">Deleted outdated document</p>
                                            <span class="activity-time">3 days ago</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($recent_activities as $activity): ?>
                                        <div class="activity-item">
                                            <div class="activity-icon">
                                                <i class="fas fa-circle"></i>
                                            </div>
                                            <div class="activity-details">
                                                <p class="activity-text"><?php echo htmlspecialchars($activity['description']); ?></p>
                                                <span class="activity-time"><?php echo date('M d, Y h:i A', strtotime($activity['created_at'])); ?></span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar and Deadlines -->
                    <div class="content-card calendar-card">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-calendar-alt"></i>
                                Calendar & Deadlines
                            </h2>
                        </div>
                        <div class="card-body">
                            <!-- Mini Calendar -->
                            <div class="mini-calendar" id="miniCalendar">
                                <div class="calendar-header">
                                    <button class="calendar-nav" id="prevMonth">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <h3 class="calendar-month" id="currentMonth">November 2024</h3>
                                    <button class="calendar-nav" id="nextMonth">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                                <div class="calendar-weekdays">
                                    <div class="weekday">Su</div>
                                    <div class="weekday">Mo</div>
                                    <div class="weekday">Tu</div>
                                    <div class="weekday">We</div>
                                    <div class="weekday">Th</div>
                                    <div class="weekday">Fr</div>
                                    <div class="weekday">Sa</div>
                                </div>
                                <div class="calendar-days" id="calendarDays">
                                    <!-- Generated by JavaScript -->
                                </div>
                            </div>

                            <!-- Upcoming Deadlines -->
                            <div class="deadlines-section">
                                <h3 class="section-title">Upcoming Deadlines</h3>
                                <div class="deadlines-list">
                                    <?php if (empty($upcoming_deadlines)): ?>
                                        <div class="deadline-item urgent">
                                            <div class="deadline-date">
                                                <div class="date-day">15</div>
                                                <div class="date-month">Nov</div>
                                            </div>
                                            <div class="deadline-details">
                                                <h4 class="deadline-title">Submit Grade Sheets</h4>
                                                <p class="deadline-desc">Final grades for all courses</p>
                                                <span class="deadline-badge urgent">Due in 3 days</span>
                                            </div>
                                        </div>
                                        <div class="deadline-item warning">
                                            <div class="deadline-date">
                                                <div class="date-day">20</div>
                                                <div class="date-month">Nov</div>
                                            </div>
                                            <div class="deadline-details">
                                                <h4 class="deadline-title">Course Syllabus Update</h4>
                                                <p class="deadline-desc">Update for next semester</p>
                                                <span class="deadline-badge warning">Due in 8 days</span>
                                            </div>
                                        </div>
                                        <div class="deadline-item normal">
                                            <div class="deadline-date">
                                                <div class="date-day">25</div>
                                                <div class="date-month">Nov</div>
                                            </div>
                                            <div class="deadline-details">
                                                <h4 class="deadline-title">Faculty Report</h4>
                                                <p class="deadline-desc">Semester activity report</p>
                                                <span class="deadline-badge normal">Due in 13 days</span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($upcoming_deadlines as $deadline): ?>
                                            <div class="deadline-item">
                                                <div class="deadline-date">
                                                    <div class="date-day"><?php echo date('d', strtotime($deadline['deadline_date'])); ?></div>
                                                    <div class="date-month"><?php echo date('M', strtotime($deadline['deadline_date'])); ?></div>
                                                </div>
                                                <div class="deadline-details">
                                                    <h4 class="deadline-title"><?php echo htmlspecialchars($deadline['title']); ?></h4>
                                                    <p class="deadline-desc"><?php echo htmlspecialchars($deadline['description']); ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compliance Dashboard -->
                <div class="compliance-section">
                    <div class="content-card">
                        <div class="card-header">
                            <h2 class="card-title">
                                <i class="fas fa-tasks"></i>
                                Compliance Dashboard
                            </h2>
                            <div class="compliance-filters">
                                <select class="filter-select" id="semesterFilter">
                                    <option value="current">Current Semester</option>
                                    <option value="1st-2024">1st Semester 2024-2025</option>
                                    <option value="2nd-2023">2nd Semester 2023-2024</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="compliance-grid">
                                <!-- SALN Compliance -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">SALN</h4>
                                        <span class="compliance-percentage">100%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 100%; background: linear-gradient(90deg, #4caf50, #8bc34a);"></div>
                                    </div>
                                    <p class="compliance-status">Submitted & Approved</p>
                                </div>

                                <!-- PDS Compliance -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">PDS</h4>
                                        <span class="compliance-percentage">100%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 100%; background: linear-gradient(90deg, #2196f3, #03a9f4);"></div>
                                    </div>
                                    <p class="compliance-status">Submitted & Approved</p>
                                </div>

                                <!-- Cedula -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">Cedula</h4>
                                        <span class="compliance-percentage">100%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 100%; background: linear-gradient(90deg, #ff9800, #ffc107);"></div>
                                    </div>
                                    <p class="compliance-status">Submitted & Approved</p>
                                </div>

                                <!-- IDP -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">IDP</h4>
                                        <span class="compliance-percentage">100%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 100%; background: linear-gradient(90deg, #9c27b0, #e91e63);"></div>
                                    </div>
                                    <p class="compliance-status">Submitted & Approved</p>
                                </div>

                                <!-- IMS -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">IMS</h4>
                                        <span class="compliance-percentage">85%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 85%; background: linear-gradient(90deg, #00bcd4, #26c6da);"></div>
                                    </div>
                                    <p class="compliance-status">Needs Update</p>
                                </div>

                                <!-- Licenses -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">Licenses</h4>
                                        <span class="compliance-percentage">100%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 100%; background: linear-gradient(90deg, #673ab7, #9c27b0);"></div>
                                    </div>
                                    <p class="compliance-status">Submitted & Approved</p>
                                </div>

                                <!-- Teaching Load -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">Teaching Load</h4>
                                        <span class="compliance-percentage">100%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 100%; background: linear-gradient(90deg, #4caf50, #66bb6a);"></div>
                                    </div>
                                    <p class="compliance-status">2nd Semester 2024-2025</p>
                                </div>

                                <!-- Syllabus -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">Syllabus</h4>
                                        <span class="compliance-percentage">90%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 90%; background: linear-gradient(90deg, #3f51b5, #5c6bc0);"></div>
                                    </div>
                                    <p class="compliance-status">18 of 20 courses</p>
                                </div>

                                <!-- TOS & TQs -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">TOS & TQs</h4>
                                        <span class="compliance-percentage">75%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 75%; background: linear-gradient(90deg, #ff5722, #ff7043);"></div>
                                    </div>
                                    <p class="compliance-status">Midterm & Finals</p>
                                </div>

                                <!-- IPCR -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">IPCR</h4>
                                        <span class="compliance-percentage">50%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 50%; background: linear-gradient(90deg, #f44336, #ef5350);"></div>
                                    </div>
                                    <p class="compliance-status">Target Submitted</p>
                                </div>

                                <!-- Grade Sheets -->
                                <div class="compliance-item">
                                    <div class="compliance-header">
                                        <h4 class="compliance-title">Grade Sheets</h4>
                                        <span class="compliance-percentage">0%</span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 0%; background: linear-gradient(90deg, #9e9e9e, #bdbdbd);"></div>
                                    </div>
                                    <p class="compliance-status">Not Yet Due</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>

    <!-- Analytics Charts Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Chart.js default configuration
        Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
        Chart.defaults.color = '#6c5f4d';

        // Document Submission Trend Chart (Line Chart)
        const submissionTrendCtx = document.getElementById('submissionTrendChart');
        if (submissionTrendCtx) {
            new Chart(submissionTrendCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Documents Submitted',
                        data: [12, 19, 15, 25, 22, 18, 28],
                        borderColor: '#8b7355',
                        backgroundColor: 'rgba(139, 115, 85, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#8b7355',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }, {
                        label: 'Approved Documents',
                        data: [10, 16, 13, 22, 19, 15, 24],
                        borderColor: '#28a745',
                        backgroundColor: 'rgba(40, 167, 69, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                padding: 15,
                                font: {
                                    size: 12,
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.parsed.y + ' documents';
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                padding: 10
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                padding: 10
                            }
                        }
                    }
                }
            });
        }

        // Document Status Distribution Chart (Doughnut Chart)
        const statusDistributionCtx = document.getElementById('statusDistributionChart');
        if (statusDistributionCtx) {
            const statusChart = new Chart(statusDistributionCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Approved', 'Pending', 'Rejected'],
                    datasets: [{
                        data: [65, 25, 10],
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.9)',
                            'rgba(255, 193, 7, 0.9)',
                            'rgba(220, 53, 69, 0.9)'
                        ],
                        borderColor: '#fff',
                        borderWidth: 4,
                        hoverOffset: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                boxWidth: 15,
                                boxHeight: 15,
                                padding: 12,
                                font: {
                                    size: 13,
                                    weight: '600'
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    return data.labels.map((label, i) => ({
                                        text: label + ' (' + data.datasets[0].data[i] + '%)',
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        hidden: false,
                                        index: i
                                    }));
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + '%';
                                }
                            }
                        }
                    },
                    cutout: '65%'
                }
            });

            // Add center text to show total
            const centerText = {
                id: 'centerText',
                beforeDraw: function(chart) {
                    const {ctx, chartArea: {left, top, width, height}} = chart;
                    ctx.save();
                    ctx.font = 'bold 24px sans-serif';
                    ctx.fillStyle = '#2c2416';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('100%', left + width / 2, top + height / 2 - 10);
                    ctx.font = '12px sans-serif';
                    ctx.fillStyle = '#6c5f4d';
                    ctx.fillText('Total Documents', left + width / 2, top + height / 2 + 12);
                    ctx.restore();
                }
            };
            statusChart.config.plugins.push(centerText);
        }

        // Compliance by Category Chart (Bar Chart)
        const complianceByCategoryCtx = document.getElementById('complianceByCategoryChart');
        if (complianceByCategoryCtx) {
            const complianceData = [100, 100, 85, 95, 90, 100, 80, 75, 70, 85, 90];
            new Chart(complianceByCategoryCtx, {
                type: 'bar',
                data: {
                    labels: ['SALN', 'PDS', 'Cedula', 'IDP', 'IMS', 'Licenses', 'Teaching Load', 'Syllabus', 'TOS & TQs', 'IPCR', 'Grade Sheets'],
                    datasets: [{
                        label: 'Compliance Rate',
                        data: complianceData,
                        backgroundColor: complianceData.map(val => {
                            if (val >= 90) return 'rgba(40, 167, 69, 0.85)';  // Green for excellent
                            if (val >= 75) return 'rgba(255, 193, 7, 0.85)';  // Yellow for good
                            return 'rgba(220, 53, 69, 0.85)';  // Red for needs improvement
                        }),
                        borderColor: complianceData.map(val => {
                            if (val >= 90) return '#28a745';
                            if (val >= 75) return '#ffc107';
                            return '#dc3545';
                        }),
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'end',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                padding: 15,
                                font: {
                                    size: 12,
                                    weight: '600'
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 14,
                            cornerRadius: 8,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    const value = context.parsed.y;
                                    let status = '';
                                    if (value >= 90) status = ' (Excellent)';
                                    else if (value >= 75) status = ' (Good)';
                                    else status = ' (Needs Improvement)';
                                    return 'Compliance: ' + value + '%' + status;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                padding: 10,
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                padding: 10,
                                maxRotation: 45,
                                minRotation: 45
                            }
                        }
                    }
                }
            });
        }
    });
    </script>
</body>
</html>
