<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get filters
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Sample document tracking data - recent submissions and their workflow status
$recent_documents = [
    ['id' => 1, 'faculty_name' => 'Dr. Maria Santos', 'document_type' => 'Updated Resume', 'category' => 'Annual', 'submitted_date' => '2025-01-11', 'reviewed_date' => '2025-01-11', 'approved_date' => '2025-01-11', 'status' => 'Approved', 'reviewer' => 'Dean Rodriguez', 'file_size' => '2.4 MB', 'version' => '1.0'],
    ['id' => 2, 'faculty_name' => 'Prof. Juan Dela Cruz', 'document_type' => 'Grade Sheets', 'category' => 'Semester', 'submitted_date' => '2025-01-10', 'reviewed_date' => '2025-01-10', 'approved_date' => '2025-01-10', 'status' => 'Approved', 'reviewer' => 'Dean Rodriguez', 'file_size' => '1.8 MB', 'version' => '1.0'],
    ['id' => 3, 'faculty_name' => 'Dr. Elena Rodriguez', 'document_type' => 'Research Outputs', 'category' => 'Semester', 'submitted_date' => '2025-01-10', 'reviewed_date' => '2025-01-10', 'approved_date' => null, 'status' => 'Under Review', 'reviewer' => 'Dean Rodriguez', 'file_size' => '5.2 MB', 'version' => '1.0'],
    ['id' => 4, 'faculty_name' => 'Engr. Carlos Mendoza', 'document_type' => 'Certificate of Trainings', 'category' => 'Annual', 'submitted_date' => '2025-01-09', 'reviewed_date' => '2025-01-10', 'approved_date' => null, 'status' => 'Revision Required', 'reviewer' => 'Dean Rodriguez', 'file_size' => '3.1 MB', 'version' => '1.0'],
    ['id' => 5, 'faculty_name' => 'Prof. Ana Reyes', 'document_type' => 'Attendance Monitoring', 'category' => 'Semester', 'submitted_date' => '2025-01-09', 'reviewed_date' => '2025-01-09', 'approved_date' => '2025-01-09', 'status' => 'Approved', 'reviewer' => 'Dean Rodriguez', 'file_size' => '890 KB', 'version' => '1.0'],
    ['id' => 6, 'faculty_name' => 'Dr. Roberto Garcia', 'document_type' => 'Class Syllabus', 'category' => 'Semester', 'submitted_date' => '2025-01-08', 'reviewed_date' => '2025-01-08', 'approved_date' => '2025-01-08', 'status' => 'Approved', 'reviewer' => 'Dean Rodriguez', 'file_size' => '1.5 MB', 'version' => '1.0'],
    ['id' => 7, 'faculty_name' => 'Ms. Sofia Fernandez', 'document_type' => 'Updated TOR', 'category' => 'Annual', 'submitted_date' => '2025-01-08', 'reviewed_date' => null, 'approved_date' => null, 'status' => 'Pending Review', 'reviewer' => 'Not assigned', 'file_size' => '1.2 MB', 'version' => '1.0'],
    ['id' => 8, 'faculty_name' => 'Prof. Miguel Torres', 'document_type' => 'Assessment Tools', 'category' => 'Semester', 'submitted_date' => '2025-01-07', 'reviewed_date' => '2025-01-07', 'approved_date' => '2025-01-07', 'status' => 'Approved', 'reviewer' => 'Dean Rodriguez', 'file_size' => '4.3 MB', 'version' => '1.0'],
    ['id' => 9, 'faculty_name' => 'Dr. Patricia Lee', 'document_type' => 'Service Record', 'category' => 'Annual', 'submitted_date' => '2025-01-06', 'reviewed_date' => '2025-01-07', 'approved_date' => null, 'status' => 'Under Review', 'reviewer' => 'Dean Rodriguez', 'file_size' => '2.8 MB', 'version' => '1.0'],
    ['id' => 10, 'faculty_name' => 'Engr. Ramon Cruz', 'document_type' => 'Extension Activities', 'category' => 'Semester', 'submitted_date' => '2025-01-05', 'reviewed_date' => '2025-01-05', 'approved_date' => '2025-01-06', 'status' => 'Approved', 'reviewer' => 'Dean Rodriguez', 'file_size' => '3.7 MB', 'version' => '1.0'],
];

// Calculate statistics
$total_tracked = count($recent_documents);
$approved_count = count(array_filter($recent_documents, fn($d) => $d['status'] === 'Approved'));
$under_review_count = count(array_filter($recent_documents, fn($d) => $d['status'] === 'Under Review'));
$pending_count = count(array_filter($recent_documents, fn($d) => $d['status'] === 'Pending Review'));
$revision_count = count(array_filter($recent_documents, fn($d) => $d['status'] === 'Revision Required'));

// Calculate average processing time (for approved documents)
$processing_times = [];
foreach ($recent_documents as $doc) {
    if ($doc['status'] === 'Approved' && $doc['approved_date']) {
        $submitted = new DateTime($doc['submitted_date']);
        $approved = new DateTime($doc['approved_date']);
        $diff = $submitted->diff($approved);
        $processing_times[] = $diff->days;
    }
}
$avg_processing_time = count($processing_times) > 0 ? round(array_sum($processing_times) / count($processing_times), 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Tracking | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/document-tracking.css">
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
                        <h1 class="page-title">Document Tracking</h1>
                        <p class="page-subtitle">Real-time workflow monitoring and document lifecycle management</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-refresh" onclick="refreshTracking()">
                            <i class="fas fa-sync-alt"></i> Refresh Status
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
                            <label>Workflow Status</label>
                            <select class="filter-select" id="statusFilter">
                                <option value="all" selected>All Status</option>
                                <option value="pending">Pending Review</option>
                                <option value="under_review">Under Review</option>
                                <option value="revision">Revision Required</option>
                                <option value="approved">Approved</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Time Period</label>
                            <select class="filter-select" id="periodFilter">
                                <option value="7" selected>Last 7 Days</option>
                                <option value="14">Last 14 Days</option>
                                <option value="30">Last 30 Days</option>
                                <option value="90">Last 3 Months</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Search Documents</label>
                            <input type="text" class="filter-input" id="searchInput" placeholder="Search faculty or document...">
                        </div>
                    </div>
                </div>

                <!-- Workflow Statistics -->
                <div class="workflow-stats">
                    <div class="workflow-card glass">
                        <div class="workflow-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="workflow-info">
                            <h3><?php echo $total_tracked; ?></h3>
                            <p>Total Tracked</p>
                            <span class="workflow-detail">Recent submissions</span>
                        </div>
                    </div>

                    <div class="workflow-card glass">
                        <div class="workflow-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="workflow-info">
                            <h3><?php echo $approved_count; ?></h3>
                            <p>Approved</p>
                            <span class="workflow-detail"><?php echo number_format(($approved_count / $total_tracked) * 100, 1); ?>% completion rate</span>
                        </div>
                    </div>

                    <div class="workflow-card glass">
                        <div class="workflow-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="workflow-info">
                            <h3><?php echo $under_review_count; ?></h3>
                            <p>Under Review</p>
                            <span class="workflow-detail">Being processed</span>
                        </div>
                    </div>

                    <div class="workflow-card glass">
                        <div class="workflow-icon" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="workflow-info">
                            <h3><?php echo $pending_count; ?></h3>
                            <p>Pending Review</p>
                            <span class="workflow-detail">Awaiting assignment</span>
                        </div>
                    </div>

                    <div class="workflow-card glass">
                        <div class="workflow-icon" style="background: linear-gradient(135deg, #dc3545, #c82333);">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="workflow-info">
                            <h3><?php echo $revision_count; ?></h3>
                            <p>Needs Revision</p>
                            <span class="workflow-detail">Requires updates</span>
                        </div>
                    </div>

                    <div class="workflow-card glass">
                        <div class="workflow-icon" style="background: linear-gradient(135deg, #8b7355, #a08968);">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <div class="workflow-info">
                            <h3><?php echo $avg_processing_time; ?> days</h3>
                            <p>Avg Processing Time</p>
                            <span class="workflow-detail">From submission to approval</span>
                        </div>
                    </div>
                </div>

                <!-- Document Tracking Table -->
                <div class="tracking-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-route"></i>
                            <h2>Document Workflow Tracking</h2>
                        </div>
                        <span class="tracking-count">Showing <?php echo $total_tracked; ?> documents</span>
                    </div>

                    <div class="table-wrapper">
                        <table class="tracking-table">
                            <thead>
                                <tr>
                                    <th>Document ID</th>
                                    <th>Faculty Name</th>
                                    <th>Document Type</th>
                                    <th>Category</th>
                                    <th>Submitted</th>
                                    <th>Reviewed</th>
                                    <th>Approved</th>
                                    <th>Processing Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="trackingTableBody">
                                <?php foreach ($recent_documents as $doc):
                                    // Calculate processing time
                                    $processing_time = 'N/A';
                                    if ($doc['approved_date']) {
                                        $submitted = new DateTime($doc['submitted_date']);
                                        $approved = new DateTime($doc['approved_date']);
                                        $diff = $submitted->diff($approved);
                                        $processing_time = $diff->days . ' days';
                                        if ($diff->days == 0) $processing_time = 'Same day';
                                    } else if ($doc['status'] === 'Under Review') {
                                        $submitted = new DateTime($doc['submitted_date']);
                                        $now = new DateTime();
                                        $diff = $submitted->diff($now);
                                        $processing_time = $diff->days . ' days (ongoing)';
                                    }
                                ?>
                                <tr data-status="<?php echo strtolower(str_replace(' ', '_', $doc['status'])); ?>">
                                    <td class="doc-id">#DOC-<?php echo str_pad($doc['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td class="faculty-name-cell">
                                        <div class="faculty-mini-avatar">
                                            <?php echo strtoupper(substr($doc['faculty_name'], 0, 2)); ?>
                                        </div>
                                        <span><?php echo htmlspecialchars($doc['faculty_name']); ?></span>
                                    </td>
                                    <td class="doc-type">
                                        <i class="fas fa-file-alt"></i>
                                        <?php echo htmlspecialchars($doc['document_type']); ?>
                                    </td>
                                    <td>
                                        <span class="category-badge <?php echo strtolower($doc['category']); ?>">
                                            <?php echo htmlspecialchars($doc['category']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($doc['submitted_date'])); ?></td>
                                    <td><?php echo $doc['reviewed_date'] ? date('M d, Y', strtotime($doc['reviewed_date'])) : 'N/A'; ?></td>
                                    <td><?php echo $doc['approved_date'] ? date('M d, Y', strtotime($doc['approved_date'])) : 'N/A'; ?></td>
                                    <td class="processing-time"><?php echo $processing_time; ?></td>
                                    <td>
                                        <?php
                                        $status_class = '';
                                        $status_icon = '';
                                        switch($doc['status']) {
                                            case 'Approved':
                                                $status_class = 'approved';
                                                $status_icon = 'fa-check-circle';
                                                break;
                                            case 'Under Review':
                                                $status_class = 'under-review';
                                                $status_icon = 'fa-hourglass-half';
                                                break;
                                            case 'Pending Review':
                                                $status_class = 'pending';
                                                $status_icon = 'fa-clock';
                                                break;
                                            case 'Revision Required':
                                                $status_class = 'revision';
                                                $status_icon = 'fa-exclamation-circle';
                                                break;
                                        }
                                        ?>
                                        <span class="workflow-status <?php echo $status_class; ?>">
                                            <i class="fas <?php echo $status_icon; ?>"></i>
                                            <?php echo htmlspecialchars($doc['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action view" onclick="viewTimeline(<?php echo $doc['id']; ?>)" title="View Timeline">
                                                <i class="fas fa-history"></i>
                                            </button>
                                            <button class="btn-action download" onclick="downloadDoc(<?php echo $doc['id']; ?>)" title="Download">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Workflow Process Flow -->
                <div class="workflow-process glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-project-diagram"></i>
                            <h2>Document Workflow Process</h2>
                        </div>
                    </div>
                    <div class="process-flow">
                        <div class="process-step">
                            <div class="step-icon submitted">
                                <i class="fas fa-upload"></i>
                            </div>
                            <h4>Submitted</h4>
                            <p>Faculty uploads document</p>
                        </div>
                        <div class="process-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="process-step">
                            <div class="step-icon pending">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h4>Pending</h4>
                            <p>Awaiting dean's review</p>
                        </div>
                        <div class="process-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="process-step">
                            <div class="step-icon review">
                                <i class="fas fa-search"></i>
                            </div>
                            <h4>Under Review</h4>
                            <p>Dean is reviewing</p>
                        </div>
                        <div class="process-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="process-step">
                            <div class="step-icon approved">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4>Approved</h4>
                            <p>Document accepted</p>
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
        function viewTimeline(docId) {
            alert(`📋 Viewing workflow timeline for Document #DOC-${String(docId).padStart(4, '0')}\n\nOpening detailed timeline view...`);
        }

        function downloadDoc(docId) {
            alert(`⬇️ Downloading Document #DOC-${String(docId).padStart(4, '0')}\n\nPreparing download...`);
        }

        function refreshTracking() {
            alert('🔄 Refreshing document tracking status...\n\nUpdating all workflow information.');
            location.reload();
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
            const rows = document.querySelectorAll('#trackingTableBody tr');

            rows.forEach(row => {
                const facultyName = row.querySelector('.faculty-name-cell span').textContent.toLowerCase();
                const docType = row.querySelector('.doc-type').textContent.toLowerCase();
                if (facultyName.includes(searchTerm) || docType.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Filter by status
        document.getElementById('statusFilter').addEventListener('change', function() {
            const filter = this.value;
            const rows = document.querySelectorAll('#trackingTableBody tr');

            rows.forEach(row => {
                if (filter === 'all') {
                    row.style.display = '';
                } else {
                    const status = row.getAttribute('data-status');
                    if (status === filter) {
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
