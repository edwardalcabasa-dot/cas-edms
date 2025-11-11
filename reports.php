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

// Get current semester
$current_semester = "2nd Semester 2024-2025";

// Fetch report data - Using sample data since documents table may not exist yet
// Total documents by status
$total_documents = 0;
$approved_docs = 0;
$pending_docs = 0;
$rejected_docs = 0;

// Check if documents table exists
$tables_result = $conn->query("SHOW TABLES LIKE 'documents'");
$documents_table_exists = $tables_result && $tables_result->num_rows > 0;

if ($documents_table_exists) {
    if ($user_role === 'dean' || $user_role === 'admin') {
        // Dean/Admin sees all approved documents only (pending/rejected shown in approve-documents.php)
        $result = $conn->query("SELECT COUNT(*) as total FROM documents WHERE status = 'Approved'");
        if ($result) {
            $total_documents = $result->fetch_assoc()['total'];
            $approved_docs = $total_documents; // All shown documents are approved
        }
    } else {
        // Faculty sees only their approved documents
        $result = $conn->query("SELECT COUNT(*) as total FROM documents WHERE faculty_id = '$user_id' AND status = 'Approved'");
        if ($result) {
            $total_documents = $result->fetch_assoc()['total'];
            $approved_docs = $total_documents; // All shown documents are approved
        }
    }

    // Pending and rejected are only shown in admin approval page, not in reports
    $pending_docs = 0;
    $rejected_docs = 0;
}

// Calculate compliance rate
$compliance_rate = $total_documents > 0 ? round(($approved_docs / $total_documents) * 100, 1) : 0;

// Get total faculty count (for Dean)
$total_faculty = 0;
if ($user_role === 'dean') {
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'faculty' AND status = 'active'");
    if ($result) {
        $total_faculty = $result->fetch_assoc()['count'];
    }
}

// Get document submission trends (last 7 days)
$submission_trends = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $day_name = date('D', strtotime("-$i days"));

    $count = 0;
    if ($documents_table_exists) {
        if ($user_role === 'dean' || $user_role === 'admin') {
            $result = $conn->query("SELECT COUNT(*) as count FROM documents WHERE DATE(upload_date) = '$date' AND status = 'Approved'");
        } else {
            $result = $conn->query("SELECT COUNT(*) as count FROM documents WHERE faculty_id = '$user_id' AND DATE(upload_date) = '$date' AND status = 'Approved'");
        }

        if ($result) {
            $count = $result->fetch_assoc()['count'];
        }
    }

    $submission_trends[] = [
        'day' => $day_name,
        'count' => $count
    ];
}

// Get compliance by document category
$compliance_by_category = [];
$doc_type_mapping = [
    'saln' => 'SALN',
    'pds' => 'PDS',
    'cedula' => 'Cedula',
    'idp' => 'IDP',
    'licenses' => 'Licenses',
    'teaching-load' => 'Teaching Load',
    'syllabus' => 'Syllabus',
    'tos-tqs' => 'TOS & TQs',
    'ipcr' => 'IPCR',
    'grade-sheet' => 'Grade Sheet',
    'ims' => 'IMS'
];

if ($documents_table_exists) {
    foreach ($doc_type_mapping as $doc_type => $display_name) {
        if ($user_role === 'dean' || $user_role === 'admin') {
            // Count unique faculty who submitted approved documents of this type
            $result = $conn->query("SELECT COUNT(DISTINCT faculty_id) as count FROM documents WHERE document_type = '$doc_type' AND status = 'Approved'");
            $submitted = $result ? $result->fetch_assoc()['count'] : 0;
            $total_required = $total_faculty > 0 ? $total_faculty : 1;
        } else {
            // For faculty, check if they have approved documents of this type
            $result = $conn->query("SELECT COUNT(*) as count FROM documents WHERE faculty_id = '$user_id' AND document_type = '$doc_type' AND status = 'Approved'");
            $submitted = $result ? $result->fetch_assoc()['count'] : 0;
            $submitted = $submitted > 0 ? 1 : 0; // Convert to 0 or 1
            $total_required = 1;
        }

        $percentage = $total_required > 0 ? round(($submitted / $total_required) * 100) : 0;

        $compliance_by_category[] = [
            'category' => $display_name,
            'submitted' => $submitted,
            'total' => $total_required,
            'percentage' => $percentage
        ];
    }
}

// Get recent document activities from database
$recent_activities = [];

if ($documents_table_exists) {
    if ($user_role === 'dean' || $user_role === 'admin') {
        // Dean sees all approved documents only
        $result = $conn->query("
            SELECT d.document_type as requirement_name,
                   d.status,
                   d.upload_date as created_at,
                   d.faculty_name,
                   d.original_filename
            FROM documents d
            WHERE d.status = 'Approved'
            ORDER BY d.upload_date DESC
            LIMIT 10
        ");
    } else {
        // Faculty sees only their approved documents
        $result = $conn->query("
            SELECT d.document_type as requirement_name,
                   d.status,
                   d.upload_date as created_at,
                   d.original_filename
            FROM documents d
            WHERE d.faculty_id = '$user_id' AND d.status = 'Approved'
            ORDER BY d.upload_date DESC
            LIMIT 10
        ");
    }

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            // Convert document_type to display name
            $display_name = $doc_type_mapping[$row['requirement_name']] ?? ucfirst(str_replace('-', ' ', $row['requirement_name']));

            $activity = [
                'requirement_name' => $display_name,
                'status' => strtolower($row['status']),
                'created_at' => $row['created_at'],
                'filename' => $row['original_filename']
            ];

            if ($user_role === 'dean' || $user_role === 'admin') {
                // Split faculty name
                $name_parts = explode(' ', $row['faculty_name']);
                $activity['first_name'] = $name_parts[0] ?? '';
                $activity['last_name'] = isset($name_parts[1]) ? implode(' ', array_slice($name_parts, 1)) : '';
            }

            $recent_activities[] = $activity;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - EDMS | College of Arts and Sciences</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/reports.css">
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
                        <h1 class="greeting-title">Reports & Analytics</h1>
                        <p class="greeting-subtitle">Comprehensive document compliance and performance tracking for College of Arts and Sciences</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-primary" onclick="showGenerateReportModal()">
                            <i class="fas fa-file-alt"></i>
                            Generate Report
                        </button>
                    </div>
                </div>
            </header>

            <!-- Reports Content -->
            <div class="dashboard-content">
                <!-- Filters Section -->
                <div class="report-filters-section glass">
                    <div class="filters-header">
                        <h3><i class="fas fa-filter"></i> Report Filters</h3>
                    </div>
                    <div class="filters-controls">
                        <div class="filter-item">
                            <label>Academic Year</label>
                            <select class="filter-select" id="academicYearFilter">
                                <option value="2024-2025" selected>2024-2025</option>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2022-2023">2022-2023</option>
                                <option value="2021-2022">2021-2022</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <label>Department</label>
                            <select class="filter-select" id="departmentFilterReport">
                                <option value="all" selected>All Departments</option>
                                <option value="CAS">College of Arts and Sciences</option>
                                <option value="BSIS">BS Information System</option>
                                <option value="BSIT">BS Information Technology</option>
                                <option value="Psychology">BS Psychology</option>
                                <option value="Statistics">BS Statistics</option>
                            </select>
                        </div>

                        <div class="filter-item">
                            <button class="btn-generate" id="generatePdfBtn">
                                <i class="fas fa-file-pdf"></i>
                                Generate PDF Report
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Statistics -->
                <div class="report-summary-section">
                    <h2 class="section-title">
                        <i class="fas fa-chart-pie"></i>
                        Document Submission Overview - <?php echo $current_semester; ?>
                    </h2>

                    <div class="summary-grid">
                        <div class="summary-card glass">
                            <div class="summary-icon" style="background: linear-gradient(135deg, #8b7355, #a08968);">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="summary-info">
                                <h3><?php echo $total_documents; ?></h3>
                                <p>Total Documents</p>
                                <span class="summary-trend positive">
                                    <i class="fas fa-arrow-up"></i> All submissions
                                </span>
                            </div>
                        </div>

                        <?php if ($user_role === 'dean'): ?>
                        <div class="summary-card glass">
                            <div class="summary-icon" style="background: linear-gradient(135deg, #6610f2, #6f42c1);">
                                <i class="fas fa-chart-pie"></i>
                            </div>
                            <div class="summary-info">
                                <h3><?php echo $compliance_rate; ?>%</h3>
                                <p>Overall Compliance</p>
                                <span class="summary-trend positive">
                                    <i class="fas fa-check-circle"></i> <?php echo $total_faculty; ?> Faculty Members
                                </span>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="summary-card glass">
                            <div class="summary-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="summary-info">
                                <h3>85.5%</h3>
                                <p>Annual Compliance</p>
                                <span class="summary-trend positive">
                                    <i class="fas fa-check"></i> 6 document types
                                </span>
                            </div>
                        </div>

                        <div class="summary-card glass">
                            <div class="summary-icon" style="background: linear-gradient(135deg, #17a2b8, #138496);">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="summary-info">
                                <h3>78.2%</h3>
                                <p>Semester Compliance</p>
                                <span class="summary-trend positive">
                                    <i class="fas fa-chart-line"></i> 15 document types
                                </span>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Report Features Grid -->
                <div class="report-features-section">
                    <h2 class="section-title">
                        <i class="fas fa-th-large"></i>
                        Detailed Reports & Analytics
                    </h2>

                    <div class="features-grid">
                        <!-- Compliance Report -->
                        <button class="feature-btn glass" onclick="window.location.href='compliance-report.php'">
                            <div class="feature-btn-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <h3>Compliance Report</h3>
                            <i class="fas fa-arrow-right"></i>
                        </button>

                        <!-- Faculty Submission -->
                        <button class="feature-btn glass" onclick="window.location.href='faculty-submission.php'">
                            <div class="feature-btn-icon" style="background: linear-gradient(135deg, #8b7355, #a08968);">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <h3>Faculty Submission</h3>
                            <i class="fas fa-arrow-right"></i>
                        </button>

                        <!-- Approved Documents Repository -->
                        <button class="feature-btn glass" onclick="window.location.href='document-inventory.php'">
                            <div class="feature-btn-icon" style="background: linear-gradient(135deg, #17a2b8, #138496);">
                                <i class="fas fa-archive"></i>
                            </div>
                            <h3>Approved Documents Repository</h3>
                            <i class="fas fa-arrow-right"></i>
                        </button>

                        <!-- Document Tracking -->
                        <button class="feature-btn glass" onclick="window.location.href='document-tracking.php'">
                            <div class="feature-btn-icon" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
                                <i class="fas fa-route"></i>
                            </div>
                            <h3>Document Tracking</h3>
                            <i class="fas fa-arrow-right"></i>
                        </button>

                        <!-- Trend and Analysis -->
                        <button class="feature-btn glass" onclick="window.location.href='trend-analysis.php'">
                            <div class="feature-btn-icon" style="background: linear-gradient(135deg, #6610f2, #6f42c1);">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h3>Trend and Analysis</h3>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        // Generate PDF Report Function
        document.getElementById('generatePdfBtn').addEventListener('click', function() {
            const academicYear = document.getElementById('academicYearFilter').value;
            const department = document.getElementById('departmentFilterReport').value;

            // Show loading
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
            this.disabled = true;

            // Simulate PDF generation (you can replace this with actual PDF library like jsPDF)
            setTimeout(() => {
                // Using window.print() as a simple PDF generation method
                // The browser's print dialog allows saving as PDF
                window.print();

                // Reset button
                this.innerHTML = '<i class="fas fa-file-pdf"></i> Generate PDF Report';
                this.disabled = false;

                // Show success message
                alert(`✅ PDF Report Generated!\n\nAcademic Year: ${academicYear}\nDepartment: ${department}\n\nPlease use your browser's print dialog to save as PDF.`);
            }, 1000);
        });

        // Generate Report Modal Functions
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
</body>
</html>
