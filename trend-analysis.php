<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get filters
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';
$timeframe = isset($_GET['timeframe']) ? $_GET['timeframe'] : '30';

// Get greeting based on time of day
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

// Get user title
$user_title = $user_role === 'dean' ? 'CAS Dean' : ucfirst($user_role);

// Generate trend data for the last 30 days
$trend_data = [];
for ($i = 29; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_name = date('M d', strtotime("-$i days"));

    // Generate realistic sample data with weekly patterns
    $day_of_week = date('N', strtotime("-$i days"));
    $base_submissions = ($day_of_week <= 5) ? rand(8, 25) : rand(2, 8); // More on weekdays
    $base_approvals = floor($base_submissions * (rand(70, 95) / 100)); // 70-95% approval rate

    $trend_data[] = [
        'date' => $date,
        'day' => $day_name,
        'submissions' => $base_submissions,
        'approvals' => $base_approvals,
        'rejections' => rand(0, 2),
        'pending' => $base_submissions - $base_approvals - rand(0, 2)
    ];
}

// Calculate statistics
$total_submissions = array_sum(array_column($trend_data, 'submissions'));
$total_approvals = array_sum(array_column($trend_data, 'approvals'));
$total_rejections = array_sum(array_column($trend_data, 'rejections'));
$total_pending = array_sum(array_column($trend_data, 'pending'));
$approval_rate = $total_submissions > 0 ? round(($total_approvals / $total_submissions) * 100, 1) : 0;

// Document type trends
$document_trends = [
    ['type' => 'Teaching Load', 'submissions' => 45, 'trend' => 'up', 'change' => 12],
    ['type' => 'Syllabus', 'submissions' => 42, 'trend' => 'up', 'change' => 8],
    ['type' => 'Grade Sheets', 'submissions' => 38, 'trend' => 'up', 'change' => 15],
    ['type' => 'Assessment Tools', 'submissions' => 35, 'trend' => 'down', 'change' => 5],
    ['type' => 'Service Record', 'submissions' => 28, 'trend' => 'up', 'change' => 3],
    ['type' => 'Research Outputs', 'submissions' => 22, 'trend' => 'up', 'change' => 18],
    ['type' => 'Extension Activities', 'submissions' => 18, 'trend' => 'stable', 'change' => 0],
    ['type' => 'IPCR', 'submissions' => 15, 'trend' => 'down', 'change' => 8],
];

// Peak submission days
$peak_days = [
    ['day' => 'Monday', 'submissions' => 45, 'percentage' => 22],
    ['day' => 'Tuesday', 'submissions' => 42, 'percentage' => 20],
    ['day' => 'Wednesday', 'submissions' => 38, 'percentage' => 18],
    ['day' => 'Thursday', 'submissions' => 35, 'percentage' => 17],
    ['day' => 'Friday', 'submissions' => 32, 'percentage' => 15],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trend and Analysis | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/trend-analysis.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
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

                    <li class="nav-item active">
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
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-content">
                    <div class="greeting-section">
                        <a href="reports.php" class="back-link" style="display: inline-flex; align-items: center; gap: 8px; color: var(--text-primary); text-decoration: none; margin-bottom: 10px; font-size: 0.95rem; font-weight: 600; transition: all 0.3s ease;">
                            <i class="fas fa-arrow-left"></i> Back to Reports
                        </a>
                        <h1 class="greeting-title">Trends & Analytics Dashboard</h1>
                        <p class="greeting-subtitle">Data-driven insights and predictive analytics for document management performance</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-primary" onclick="showGenerateReportModal()">
                            <i class="fas fa-file-alt"></i>
                            Generate Report
                        </button>
                    </div>
                </div>
            </header>

            <!-- Report Content -->
            <div class="dashboard-content">
                <!-- Filters -->
                <div class="filters-card glass">
                    <div class="filter-row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; align-items: end;">
                        <div class="filter-item">
                            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">Academic Year</label>
                            <select class="filter-select" id="yearFilter" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid rgba(139, 115, 85, 0.2); border-radius: 12px; background: rgba(255, 255, 255, 0.9); color: var(--text-primary); font-size: 0.95rem; cursor: pointer;">
                                <option value="2024-2025" selected>2024-2025</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2022-2023">2022-2023</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">Timeframe</label>
                            <select class="filter-select" id="timeframeFilter" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid rgba(139, 115, 85, 0.2); border-radius: 12px; background: rgba(255, 255, 255, 0.9); color: var(--text-primary); font-size: 0.95rem; cursor: pointer;">
                                <option value="7">Last 7 Days</option>
                                <option value="30" selected>Last 30 Days</option>
                                <option value="90">Last 3 Months</option>
                                <option value="365">Last Year</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label style="display: block; font-size: 0.875rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem;">Metric Type</label>
                            <select class="filter-select" id="metricFilter" style="width: 100%; padding: 0.875rem 1rem; border: 2px solid rgba(139, 115, 85, 0.2); border-radius: 12px; background: rgba(255, 255, 255, 0.9); color: var(--text-primary); font-size: 0.95rem; cursor: pointer;">
                                <option value="all" selected>All Metrics</option>
                                <option value="submissions">Submissions Only</option>
                                <option value="approvals">Approvals Only</option>
                                <option value="compliance">Compliance Only</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Key Metrics Summary -->
                <div class="metrics-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="metric-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);">
                        <div class="metric-icon" style="width: 60px; height: 60px; border-radius: 15px; background: linear-gradient(135deg, #667eea, #764ba2); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.75rem; margin-bottom: 1rem;">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;"><?php echo $total_submissions; ?></h3>
                        <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 0.5rem; font-weight: 600;">Total Submissions</p>
                        <span style="font-size: 0.875rem; color: #28a745; font-weight: 600;"><i class="fas fa-arrow-up"></i> 23% vs last month</span>
                    </div>

                    <div class="metric-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);">
                        <div class="metric-icon" style="width: 60px; height: 60px; border-radius: 15px; background: linear-gradient(135deg, #28a745, #20c997); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.75rem; margin-bottom: 1rem;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;"><?php echo $approval_rate; ?>%</h3>
                        <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 0.5rem; font-weight: 600;">Approval Rate</p>
                        <span style="font-size: 0.875rem; color: #28a745; font-weight: 600;"><i class="fas fa-arrow-up"></i> 5% improvement</span>
                    </div>

                    <div class="metric-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);">
                        <div class="metric-icon" style="width: 60px; height: 60px; border-radius: 15px; background: linear-gradient(135deg, #4facfe, #00f2fe); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.75rem; margin-bottom: 1rem;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">1.2 days</h3>
                        <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 0.5rem; font-weight: 600;">Avg Processing Time</p>
                        <span style="font-size: 0.875rem; color: #28a745; font-weight: 600;"><i class="fas fa-arrow-down"></i> 15% faster</span>
                    </div>

                    <div class="metric-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);">
                        <div class="metric-icon" style="width: 60px; height: 60px; border-radius: 15px; background: linear-gradient(135deg, #fa709a, #fee140); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.75rem; margin-bottom: 1rem;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">32</h3>
                        <p style="font-size: 0.95rem; color: var(--text-secondary); margin-bottom: 0.5rem; font-weight: 600;">Active Faculty</p>
                        <span style="font-size: 0.875rem; color: #17a2b8; font-weight: 600;"><i class="fas fa-equals"></i> Stable</span>
                    </div>
                </div>

                <!-- Trend Charts -->
                <div class="charts-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 2rem;">
                    <!-- Submission Trend Over Time -->
                    <div class="chart-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);">
                        <div class="chart-header" style="margin-bottom: 1.5rem;">
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-chart-area" style="color: var(--primary-color);"></i>
                                30-Day Submission Trend
                            </h3>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="trendChart"></canvas>
                        </div>
                    </div>

                    <!-- Document Type Distribution -->
                    <div class="chart-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);">
                        <div class="chart-header" style="margin-bottom: 1.5rem;">
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-chart-pie" style="color: var(--primary-color);"></i>
                                Top Document Types
                            </h3>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="documentTypeChart"></canvas>
                        </div>
                    </div>

                    <!-- Weekly Pattern -->
                    <div class="chart-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); grid-column: 1 / -1;">
                        <div class="chart-header" style="margin-bottom: 1.5rem;">
                            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-calendar-week" style="color: var(--primary-color);"></i>
                                Weekly Submission Pattern
                            </h3>
                        </div>
                        <div style="height: 300px; position: relative;">
                            <canvas id="weeklyPatternChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Document Type Trends Table -->
                <div class="trends-table glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); margin-bottom: 2rem;">
                    <div class="section-header" style="margin-bottom: 1.5rem;">
                        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--text-primary); display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-table" style="color: var(--primary-color);"></i>
                            Document Type Trends
                        </h3>
                    </div>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                            <thead>
                                <tr style="background: rgba(139, 115, 85, 0.1);">
                                    <th style="padding: 1rem; text-align: left; font-size: 0.875rem; font-weight: 700; color: var(--text-primary); border-bottom: 2px solid rgba(139, 115, 85, 0.2);">Document Type</th>
                                    <th style="padding: 1rem; text-align: center; font-size: 0.875rem; font-weight: 700; color: var(--text-primary); border-bottom: 2px solid rgba(139, 115, 85, 0.2);">Submissions</th>
                                    <th style="padding: 1rem; text-align: center; font-size: 0.875rem; font-weight: 700; color: var(--text-primary); border-bottom: 2px solid rgba(139, 115, 85, 0.2);">Trend</th>
                                    <th style="padding: 1rem; text-align: center; font-size: 0.875rem; font-weight: 700; color: var(--text-primary); border-bottom: 2px solid rgba(139, 115, 85, 0.2);">Change</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($document_trends as $trend): ?>
                                <tr style="transition: all 0.3s ease;">
                                    <td style="padding: 1rem; border-bottom: 1px solid rgba(139, 115, 85, 0.1); color: var(--text-primary); font-weight: 600;">
                                        <i class="fas fa-file-alt" style="color: var(--primary-color); margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($trend['type']); ?>
                                    </td>
                                    <td style="padding: 1rem; text-align: center; border-bottom: 1px solid rgba(139, 115, 85, 0.1); font-weight: 700; color: var(--text-primary);">
                                        <?php echo $trend['submissions']; ?>
                                    </td>
                                    <td style="padding: 1rem; text-align: center; border-bottom: 1px solid rgba(139, 115, 85, 0.1);">
                                        <?php
                                        $trend_color = '';
                                        $trend_icon = '';
                                        if ($trend['trend'] === 'up') {
                                            $trend_color = '#28a745';
                                            $trend_icon = 'fa-arrow-up';
                                        } elseif ($trend['trend'] === 'down') {
                                            $trend_color = '#dc3545';
                                            $trend_icon = 'fa-arrow-down';
                                        } else {
                                            $trend_color = '#6c757d';
                                            $trend_icon = 'fa-minus';
                                        }
                                        ?>
                                        <span style="color: <?php echo $trend_color; ?>; font-weight: 700;">
                                            <i class="fas <?php echo $trend_icon; ?>"></i>
                                        </span>
                                    </td>
                                    <td style="padding: 1rem; text-align: center; border-bottom: 1px solid rgba(139, 115, 85, 0.1); font-weight: 600; color: <?php echo $trend_color; ?>;">
                                        <?php echo $trend['change'] > 0 ? '+' : ''; ?><?php echo $trend['change']; ?>%
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Insights & Recommendations -->
                <div class="insights-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
                    <div class="insight-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); border-left: 4px solid #28a745;">
                        <div style="display: flex; align-items: start; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(40, 167, 69, 0.15); display: flex; align-items: center; justify-content: center; color: #28a745; font-size: 1.5rem; flex-shrink: 0;">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Peak Performance</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">Submission rates are highest on Mondays and Tuesdays. Consider scheduling deadline reminders on Fridays for optimal engagement.</p>
                            </div>
                        </div>
                    </div>

                    <div class="insight-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); border-left: 4px solid #17a2b8;">
                        <div style="display: flex; align-items: start; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(23, 162, 184, 0.15); display: flex; align-items: center; justify-content: center; color: #17a2b8; font-size: 1.5rem; flex-shrink: 0;">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Growing Trend</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">Research outputs have increased by 18% this month, indicating strong faculty research engagement and productivity.</p>
                            </div>
                        </div>
                    </div>

                    <div class="insight-card glass" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); border-radius: 20px; padding: 1.5rem; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); border-left: 4px solid #ffc107;">
                        <div style="display: flex; align-items: start; gap: 1rem;">
                            <div style="width: 50px; height: 50px; border-radius: 12px; background: rgba(255, 193, 7, 0.15); display: flex; align-items: center; justify-content: center; color: #ffc107; font-size: 1.5rem; flex-shrink: 0;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Attention Needed</h4>
                                <p style="font-size: 0.9rem; color: var(--text-secondary); line-height: 1.6;">IPCR submissions have decreased by 8%. Consider sending targeted reminders to faculty who haven't submitted yet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Generate Report Modal -->
    <div id="generateReportModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-file-alt"></i>
                <h3>Generate Report</h3>
                <span class="close" onclick="closeGenerateReportModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 1.5rem; color: #666;">Select the type of report you want to generate:</p>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-chart-bar"></i>
                        Report Type *
                    </label>
                    <select id="reportTypeSelect" class="form-select">
                        <option value="">Choose a report type...</option>
                        <option value="compliance">Compliance Report</option>
                        <option value="faculty-submission">Faculty Submission Report</option>
                        <option value="document-inventory">Document Inventory</option>
                        <option value="document-tracking">Document Tracking</option>
                        <option value="trend-analysis">Trends & Analysis</option>
                    </select>
                </div>

                <div class="info-box" style="margin-top: 1rem; padding: 1rem; background: rgba(23, 162, 184, 0.1); border: 2px solid rgba(23, 162, 184, 0.3); border-radius: 12px;">
                    <i class="fas fa-info-circle" style="color: #17a2b8; margin-right: 0.5rem;"></i>
                    <span style="color: #17a2b8;">Reports show only approved documents for accuracy and compliance tracking.</span>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" onclick="closeGenerateReportModal()">Cancel</button>
                <button class="modal-btn modal-btn-confirm" onclick="generateSelectedReport()">
                    <i class="fas fa-arrow-right"></i> Generate Report
                </button>
            </div>
        </div>
    </div>

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 0;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s ease;
            overflow: hidden;
        }

        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
        }

        .modal-header i {
            font-size: 2rem;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
            flex: 1;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            background: rgba(0, 0, 0, 0.02);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-btn-cancel {
            background: rgba(108, 117, 125, 0.15);
            color: #6c757d;
        }

        .modal-btn-cancel:hover {
            background: #6c757d;
            color: white;
        }

        .modal-btn-confirm {
            background: var(--primary-color);
            color: white;
        }

        .modal-btn-confirm:hover {
            background: var(--primary-dark);
        }

        .close {
            font-size: 2rem;
            color: white;
            cursor: pointer;
            line-height: 1;
        }

        .close:hover {
            opacity: 0.7;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .form-select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid rgba(139, 115, 85, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
        }
    </style>

    <script src="assets/js/dashboard.js"></script>
    <script>
        // Trend Chart
        const trendCtx = document.getElementById('trendChart');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column(array_slice($trend_data, -14), 'day')); ?>,
                datasets: [{
                    label: 'Submissions',
                    data: <?php echo json_encode(array_column(array_slice($trend_data, -14), 'submissions')); ?>,
                    borderColor: '#8b7355',
                    backgroundColor: 'rgba(139, 115, 85, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }, {
                    label: 'Approvals',
                    data: <?php echo json_encode(array_column(array_slice($trend_data, -14), 'approvals')); ?>,
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: { beginAtZero: true },
                    x: { grid: { display: false } }
                }
            }
        });

        // Document Type Chart
        const docTypeCtx = document.getElementById('documentTypeChart');
        new Chart(docTypeCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column(array_slice($document_trends, 0, 5), 'type')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column(array_slice($document_trends, 0, 5), 'submissions')); ?>,
                    backgroundColor: [
                        'rgba(139, 115, 85, 0.9)',
                        'rgba(40, 167, 69, 0.9)',
                        'rgba(23, 162, 184, 0.9)',
                        'rgba(255, 193, 7, 0.9)',
                        'rgba(108, 117, 125, 0.9)'
                    ],
                    borderWidth: 3,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Weekly Pattern Chart
        const weeklyCtx = document.getElementById('weeklyPatternChart');
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($peak_days, 'day')); ?>,
                datasets: [{
                    label: 'Submissions',
                    data: <?php echo json_encode(array_column($peak_days, 'submissions')); ?>,
                    backgroundColor: 'rgba(139, 115, 85, 0.8)',
                    borderColor: '#8b7355',
                    borderWidth: 2,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        function showGenerateReportModal() {
            document.getElementById('generateReportModal').style.display = 'block';
        }

        function closeGenerateReportModal() {
            document.getElementById('generateReportModal').style.display = 'none';
        }

        function generateSelectedReport() {
            const reportType = document.getElementById('reportTypeSelect').value;

            if (!reportType) {
                alert('Please select a report type');
                return;
            }

            // Redirect to specific report page based on selection
            const reportUrls = {
                'compliance': 'compliance-report.php',
                'faculty-submission': 'faculty-submission.php',
                'document-inventory': 'document-inventory.php',
                'document-tracking': 'document-tracking.php',
                'trend-analysis': 'trend-analysis.php'
            };

            if (reportUrls[reportType]) {
                window.location.href = reportUrls[reportType];
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('generateReportModal');
            if (event.target === modal) {
                closeGenerateReportModal();
            }
        }
    </script>
</body>
</html>
