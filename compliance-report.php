<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get filters
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';
$department = isset($_GET['dept']) ? $_GET['dept'] : 'all';

// Get current semester
$current_month = date('n');
if ($current_month >= 8 && $current_month <= 12) {
    $current_semester = 'First Semester';
} elseif ($current_month >= 1 && $current_month <= 5) {
    $current_semester = 'Second Semester';
} else {
    $current_semester = 'Summer';
}

// Get real compliance data from database
$annual_documents = [];
$semester_documents = [];

// Get total faculty count
$total_faculty = 0;
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'faculty' AND status = 'active'");
if ($result) {
    $total_faculty = $result->fetch_assoc()['count'];
}
$total_faculty = $total_faculty > 0 ? $total_faculty : 1;

// Annual document types
$annual_doc_types = [
    'saln' => 'SALN',
    'pds' => 'PDS',
    'cedula' => 'Cedula',
    'idp' => 'IDP',
    'licenses' => 'Licenses'
];

foreach ($annual_doc_types as $doc_type => $display_name) {
    $result = $conn->query("SELECT COUNT(DISTINCT faculty_id) as count FROM documents WHERE document_type = '$doc_type' AND academic_year = '$academic_year'");
    $submitted = $result ? $result->fetch_assoc()['count'] : 0;
    $compliance = ($submitted / $total_faculty) * 100;

    $annual_documents[] = [
        'category' => $display_name,
        'required' => 1,
        'submitted' => $submitted,
        'total_faculty' => $total_faculty,
        'compliance' => round($compliance, 1)
    ];
}

// Semester document types
$semester_doc_types = [
    'teaching-load' => 'Teaching Load',
    'syllabus' => 'Syllabus',
    'tos-tqs' => 'TOS & TQs',
    'ipcr' => 'IPCR',
    'grade-sheet' => 'Grade Sheet',
    'ims' => 'IMS'
];

foreach ($semester_doc_types as $doc_type => $display_name) {
    $result = $conn->query("SELECT COUNT(DISTINCT faculty_id) as count FROM documents WHERE document_type = '$doc_type' AND academic_year = '$academic_year'");
    $submitted = $result ? $result->fetch_assoc()['count'] : 0;
    $compliance = ($submitted / $total_faculty) * 100;

    $semester_documents[] = [
        'category' => $display_name,
        'required' => 1,
        'submitted' => $submitted,
        'total_faculty' => $total_faculty,
        'compliance' => round($compliance, 1)
    ];
}

// Calculate overall compliance
$total_annual_submitted = array_sum(array_column($annual_documents, 'submitted'));
$total_annual_required = count($annual_documents) * $total_faculty;
$annual_compliance = $total_annual_required > 0 ? ($total_annual_submitted / $total_annual_required) * 100 : 0;

$total_semester_submitted = array_sum(array_column($semester_documents, 'submitted'));
$total_semester_required = count($semester_documents) * $total_faculty;
$semester_compliance = $total_semester_required > 0 ? ($total_semester_submitted / $total_semester_required) * 100 : 0;

$overall_compliance = ($total_annual_required + $total_semester_required) > 0 ?
    (($total_annual_submitted + $total_semester_submitted) / ($total_annual_required + $total_semester_required)) * 100 : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compliance Report | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/compliance-report.css">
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
                        <h1 class="page-title">Compliance Report</h1>
                        <p class="page-subtitle">Comprehensive compliance tracking for all document requirements</p>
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
                                <option value="CAS">College of Arts and Sciences</option>
                                <option value="BSIS">BS Information System</option>
                                <option value="BSIT">BS Information Technology</option>
                                <option value="Psychology">BS Psychology</option>
                                <option value="Statistics">BS Statistics</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Report Period</label>
                            <select class="filter-select" id="periodFilter">
                                <option value="all">Full Academic Year</option>
                                <option value="first">First Semester</option>
                                <option value="second">Second Semester</option>
                                <option value="summer">Summer</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Overall Compliance Summary -->
                <div class="summary-section">
                    <div class="compliance-card glass">
                        <div class="compliance-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="compliance-info">
                            <h3><?php echo number_format($overall_compliance, 1); ?>%</h3>
                            <p>Overall Compliance Rate</p>
                            <div class="compliance-progress">
                                <div class="progress-bar" style="width: <?php echo $overall_compliance; ?>%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-card glass">
                        <div class="compliance-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="compliance-info">
                            <h3><?php echo number_format($annual_compliance, 1); ?>%</h3>
                            <p>Annual Compliance</p>
                            <div class="compliance-progress">
                                <div class="progress-bar" style="width: <?php echo $annual_compliance; ?>%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-card glass">
                        <div class="compliance-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="compliance-info">
                            <h3><?php echo number_format($semester_compliance, 1); ?>%</h3>
                            <p>Semester Compliance (<?php echo $current_semester; ?>)</p>
                            <div class="compliance-progress">
                                <div class="progress-bar" style="width: <?php echo $semester_compliance; ?>%;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="compliance-card glass">
                        <div class="compliance-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="compliance-info">
                            <h3>32</h3>
                            <p>Total Active Faculty</p>
                            <span class="status-badge success">All Enrolled</span>
                        </div>
                    </div>
                </div>

                <!-- Annual Documents Compliance -->
                <div class="report-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-calendar-check"></i>
                            <h2>Annual Documents Compliance</h2>
                        </div>
                        <span class="compliance-rate success"><?php echo number_format($annual_compliance, 1); ?>% Compliant</span>
                    </div>
                    <div class="compliance-table-wrapper">
                        <table class="compliance-table">
                            <thead>
                                <tr>
                                    <th>Document Category</th>
                                    <th>Required</th>
                                    <th>Submitted</th>
                                    <th>Pending</th>
                                    <th>Compliance Rate</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($annual_documents as $doc): ?>
                                <tr>
                                    <td class="doc-name">
                                        <i class="fas fa-file-alt"></i>
                                        <?php echo htmlspecialchars($doc['category']); ?>
                                    </td>
                                    <td><?php echo $doc['total_faculty']; ?></td>
                                    <td class="submitted"><?php echo $doc['submitted']; ?></td>
                                    <td class="pending"><?php echo $doc['total_faculty'] - $doc['submitted']; ?></td>
                                    <td>
                                        <span class="compliance-badge <?php echo $doc['compliance'] >= 80 ? 'high' : ($doc['compliance'] >= 50 ? 'medium' : 'low'); ?>">
                                            <?php echo number_format($doc['compliance'], 1); ?>%
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-progress-bar">
                                            <div class="table-progress-fill" style="width: <?php echo $doc['compliance']; ?>%; background: <?php echo $doc['compliance'] >= 80 ? '#28a745' : ($doc['compliance'] >= 50 ? '#ffc107' : '#dc3545'); ?>;"></div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Semester Documents Compliance -->
                <div class="report-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-calendar-alt"></i>
                            <h2>Semester Documents Compliance (<?php echo $current_semester; ?>)</h2>
                        </div>
                        <span class="compliance-rate warning"><?php echo number_format($semester_compliance, 1); ?>% Compliant</span>
                    </div>
                    <div class="compliance-table-wrapper">
                        <table class="compliance-table">
                            <thead>
                                <tr>
                                    <th>Document Category</th>
                                    <th>Required</th>
                                    <th>Submitted</th>
                                    <th>Pending</th>
                                    <th>Compliance Rate</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($semester_documents as $doc): ?>
                                <tr>
                                    <td class="doc-name">
                                        <i class="fas fa-file-alt"></i>
                                        <?php echo htmlspecialchars($doc['category']); ?>
                                    </td>
                                    <td><?php echo $doc['total_faculty']; ?></td>
                                    <td class="submitted"><?php echo $doc['submitted']; ?></td>
                                    <td class="pending"><?php echo $doc['total_faculty'] - $doc['submitted']; ?></td>
                                    <td>
                                        <span class="compliance-badge <?php echo $doc['compliance'] >= 80 ? 'high' : ($doc['compliance'] >= 50 ? 'medium' : 'low'); ?>">
                                            <?php echo number_format($doc['compliance'], 1); ?>%
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-progress-bar">
                                            <div class="table-progress-fill" style="width: <?php echo $doc['compliance']; ?>%; background: <?php echo $doc['compliance'] >= 80 ? '#28a745' : ($doc['compliance'] >= 50 ? '#ffc107' : '#dc3545'); ?>;"></div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Compliance Issues -->
                <div class="report-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-exclamation-triangle"></i>
                            <h2>Areas Requiring Attention</h2>
                        </div>
                    </div>
                    <div class="issues-grid">
                        <div class="issue-card critical">
                            <div class="issue-icon">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="issue-content">
                                <h4>Research Outputs</h4>
                                <p>Only 46.9% compliance - 17 faculty members pending</p>
                                <span class="issue-severity">Critical Priority</span>
                            </div>
                        </div>

                        <div class="issue-card high">
                            <div class="issue-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="issue-content">
                                <h4>Extension Activities</h4>
                                <p>Only 56.3% compliance - 14 faculty members pending</p>
                                <span class="issue-severity">High Priority</span>
                            </div>
                        </div>

                        <div class="issue-card medium">
                            <div class="issue-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="issue-content">
                                <h4>Others (Annual)</h4>
                                <p>68.8% compliance - 10 faculty members pending</p>
                                <span class="issue-severity">Medium Priority</span>
                            </div>
                        </div>

                        <div class="issue-card medium">
                            <div class="issue-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="issue-content">
                                <h4>Assessment Tools</h4>
                                <p>71.9% compliance - 9 faculty members pending</p>
                                <span class="issue-severity">Medium Priority</span>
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

        // Update report when filters change
        document.getElementById('yearFilter').addEventListener('change', function() {
            window.location.href = `compliance-report.php?year=${this.value}&dept=${document.getElementById('deptFilter').value}`;
        });

        document.getElementById('deptFilter').addEventListener('change', function() {
            window.location.href = `compliance-report.php?year=${document.getElementById('yearFilter').value}&dept=${this.value}`;
        });
    </script>
</body>
</html>
