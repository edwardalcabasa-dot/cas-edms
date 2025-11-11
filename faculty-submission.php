<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get filters
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';
$department = isset($_GET['dept']) ? $_GET['dept'] : 'all';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Sample faculty submission data
$faculty_submissions = [
    [
        'id' => 1,
        'name' => 'Dr. Maria Santos',
        'department' => 'BS Information System',
        'rank' => 'Professor',
        'total_required' => 21,
        'submitted' => 19,
        'pending' => 2,
        'compliance' => 90.5,
        'last_submission' => '2025-01-08',
        'status' => 'On Track'
    ],
    [
        'id' => 2,
        'name' => 'Prof. Juan Dela Cruz',
        'department' => 'BS Information Technology',
        'rank' => 'Associate Professor',
        'total_required' => 21,
        'submitted' => 21,
        'pending' => 0,
        'compliance' => 100,
        'last_submission' => '2025-01-10',
        'status' => 'Complete'
    ],
    [
        'id' => 3,
        'name' => 'Dr. Elena Rodriguez',
        'department' => 'BS Psychology',
        'rank' => 'Professor',
        'total_required' => 21,
        'submitted' => 18,
        'pending' => 3,
        'compliance' => 85.7,
        'last_submission' => '2025-01-05',
        'status' => 'On Track'
    ],
    [
        'id' => 4,
        'name' => 'Engr. Carlos Mendoza',
        'department' => 'BS Information Technology',
        'rank' => 'Instructor',
        'total_required' => 21,
        'submitted' => 15,
        'pending' => 6,
        'compliance' => 71.4,
        'last_submission' => '2024-12-20',
        'status' => 'At Risk'
    ],
    [
        'id' => 5,
        'name' => 'Prof. Ana Reyes',
        'department' => 'BS Statistics',
        'rank' => 'Associate Professor',
        'total_required' => 21,
        'submitted' => 20,
        'pending' => 1,
        'compliance' => 95.2,
        'last_submission' => '2025-01-09',
        'status' => 'On Track'
    ],
    [
        'id' => 6,
        'name' => 'Dr. Roberto Garcia',
        'department' => 'BS Psychology',
        'rank' => 'Professor',
        'total_required' => 21,
        'submitted' => 21,
        'pending' => 0,
        'compliance' => 100,
        'last_submission' => '2025-01-07',
        'status' => 'Complete'
    ],
    [
        'id' => 7,
        'name' => 'Ms. Sofia Fernandez',
        'department' => 'BS Information System',
        'rank' => 'Instructor',
        'total_required' => 21,
        'submitted' => 12,
        'pending' => 9,
        'compliance' => 57.1,
        'last_submission' => '2024-12-15',
        'status' => 'Behind'
    ],
    [
        'id' => 8,
        'name' => 'Prof. Miguel Torres',
        'department' => 'BS Statistics',
        'rank' => 'Associate Professor',
        'total_required' => 21,
        'submitted' => 19,
        'pending' => 2,
        'compliance' => 90.5,
        'last_submission' => '2025-01-06',
        'status' => 'On Track'
    ]
];

// Calculate statistics
$total_faculty = count($faculty_submissions);
$complete_count = count(array_filter($faculty_submissions, fn($f) => $f['status'] === 'Complete'));
$on_track_count = count(array_filter($faculty_submissions, fn($f) => $f['status'] === 'On Track'));
$at_risk_count = count(array_filter($faculty_submissions, fn($f) => $f['status'] === 'At Risk'));
$behind_count = count(array_filter($faculty_submissions, fn($f) => $f['status'] === 'Behind'));

$total_submitted = array_sum(array_column($faculty_submissions, 'submitted'));
$total_required = array_sum(array_column($faculty_submissions, 'total_required'));
$overall_compliance = ($total_submitted / $total_required) * 100;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Submission Report | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/faculty-submission.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                        <a href="reports.php" class="back-link">
                            <i class="fas fa-arrow-left"></i> Back to Reports
                        </a>
                        <h1 class="page-title">Faculty Submission Report</h1>
                        <p class="page-subtitle">Track individual faculty document submission progress and performance</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-notify" onclick="notifyFaculty()">
                            <i class="fas fa-bell"></i> Send Reminders
                        </button>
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
                    <div class="filter-row">
                        <div class="filter-item">
                            <label>Academic Year</label>
                            <select class="filter-select" id="yearFilter">
                                <option value="2024-2025" selected>2024-2025</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2022-2023">2022-2023</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Department</label>
                            <select class="filter-select" id="deptFilter">
                                <option value="all" selected>All Departments</option>
                                <option value="BSIS">BS Information System</option>
                                <option value="BSIT">BS Information Technology</option>
                                <option value="Psychology">BS Psychology</option>
                                <option value="Statistics">BS Statistics</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Submission Status</label>
                            <select class="filter-select" id="statusFilter">
                                <option value="all" selected>All Status</option>
                                <option value="complete">Complete</option>
                                <option value="on_track">On Track</option>
                                <option value="at_risk">At Risk</option>
                                <option value="behind">Behind</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Search Faculty</label>
                            <input type="text" class="filter-input" id="searchInput" placeholder="Search by name...">
                        </div>
                    </div>
                </div>

                <!-- Summary Statistics -->
                <div class="stats-grid">
                    <div class="stat-card glass">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $total_faculty; ?></h3>
                            <p>Total Faculty</p>
                            <span class="stat-detail">Active Members</span>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $complete_count; ?></h3>
                            <p>Complete</p>
                            <span class="stat-detail"><?php echo number_format(($complete_count / $total_faculty) * 100, 1); ?>% of faculty</span>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $on_track_count; ?></h3>
                            <p>On Track</p>
                            <span class="stat-detail"><?php echo number_format(($on_track_count / $total_faculty) * 100, 1); ?>% of faculty</span>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $at_risk_count; ?></h3>
                            <p>At Risk</p>
                            <span class="stat-detail">Requires attention</span>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #dc3545, #c82333);">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $behind_count; ?></h3>
                            <p>Behind Schedule</p>
                            <span class="stat-detail">Urgent follow-up needed</span>
                        </div>
                    </div>

                    <div class="stat-card glass">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b7355, #a08968);">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo number_format($overall_compliance, 1); ?>%</h3>
                            <p>Overall Compliance</p>
                            <span class="stat-detail"><?php echo $total_submitted; ?> / <?php echo $total_required; ?> documents</span>
                        </div>
                    </div>
                </div>

                <!-- Faculty Submission Table -->
                <div class="submission-table-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-list"></i>
                            <h2>Individual Faculty Submissions</h2>
                        </div>
                        <span class="faculty-count"><?php echo $total_faculty; ?> Faculty Members</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="submission-table">
                            <thead>
                                <tr>
                                    <th>Faculty Name</th>
                                    <th>Department</th>
                                    <th>Rank</th>
                                    <th>Required</th>
                                    <th>Submitted</th>
                                    <th>Pending</th>
                                    <th>Compliance</th>
                                    <th>Last Submission</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="facultyTableBody">
                                <?php foreach ($faculty_submissions as $faculty): ?>
                                <tr>
                                    <td class="faculty-name">
                                        <div class="faculty-avatar">
                                            <?php echo strtoupper(substr($faculty['name'], 0, 2)); ?>
                                        </div>
                                        <span><?php echo htmlspecialchars($faculty['name']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($faculty['department']); ?></td>
                                    <td><?php echo htmlspecialchars($faculty['rank']); ?></td>
                                    <td><?php echo $faculty['total_required']; ?></td>
                                    <td class="submitted"><?php echo $faculty['submitted']; ?></td>
                                    <td class="pending"><?php echo $faculty['pending']; ?></td>
                                    <td>
                                        <div class="compliance-cell">
                                            <span class="compliance-text"><?php echo number_format($faculty['compliance'], 1); ?>%</span>
                                            <div class="mini-progress">
                                                <div class="mini-progress-fill" style="width: <?php echo $faculty['compliance']; ?>%; background: <?php echo $faculty['compliance'] >= 90 ? '#28a745' : ($faculty['compliance'] >= 70 ? '#4facfe' : ($faculty['compliance'] >= 50 ? '#ffc107' : '#dc3545')); ?>;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($faculty['last_submission'])); ?></td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        $status_icon = '';
                                        switch($faculty['status']) {
                                            case 'Complete':
                                                $status_class = 'complete';
                                                $status_icon = 'fa-check-circle';
                                                break;
                                            case 'On Track':
                                                $status_class = 'on-track';
                                                $status_icon = 'fa-clock';
                                                break;
                                            case 'At Risk':
                                                $status_class = 'at-risk';
                                                $status_icon = 'fa-exclamation-triangle';
                                                break;
                                            case 'Behind':
                                                $status_class = 'behind';
                                                $status_icon = 'fa-times-circle';
                                                break;
                                        }
                                        ?>
                                        <span class="status-badge <?php echo $status_class; ?>">
                                            <i class="fas <?php echo $status_icon; ?>"></i>
                                            <?php echo htmlspecialchars($faculty['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action view" onclick="viewDetails(<?php echo $faculty['id']; ?>)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-action remind" onclick="sendReminder(<?php echo $faculty['id']; ?>, '<?php echo htmlspecialchars($faculty['name']); ?>')" title="Send Reminder">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
        function viewDetails(facultyId) {
            window.location.href = `view-faculty.php?id=${facultyId}`;
        }

        function sendReminder(facultyId, facultyName) {
            alert(`📧 Sending reminder to ${facultyName}...\n\nEmail notification will be sent with pending document requirements.`);
        }

        function notifyFaculty() {
            alert('📧 Sending reminders to all faculty with pending submissions...\n\nNotifications will be sent shortly.');
        }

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

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#facultyTableBody tr');

            rows.forEach(row => {
                const name = row.querySelector('.faculty-name span').textContent.toLowerCase();
                if (name.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter by status
        document.getElementById('statusFilter').addEventListener('change', function() {
            const filter = this.value;
            const rows = document.querySelectorAll('#facultyTableBody tr');

            rows.forEach(row => {
                if (filter === 'all') {
                    row.style.display = '';
                } else {
                    const statusBadge = row.querySelector('.status-badge');
                    const statusText = statusBadge.textContent.trim().toLowerCase().replace(' ', '_');
                    if (statusText === filter) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
        });
    </script>
</body>
</html>
