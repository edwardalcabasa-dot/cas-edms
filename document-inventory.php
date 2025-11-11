<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get filters
$academic_year = isset($_GET['year']) ? $_GET['year'] : '2024-2025';
$category_filter = isset($_GET['category']) ? $_GET['category'] : 'all';
$semester_filter = isset($_GET['semester']) ? $_GET['semester'] : 'all';

// Get real document inventory data from database
$document_inventory = [];

$doc_type_mapping = [
    // Annual Documents
    'saln' => ['name' => 'SALN', 'category' => 'Annual'],
    'pds' => ['name' => 'PDS', 'category' => 'Annual'],
    'cedula' => ['name' => 'Cedula', 'category' => 'Annual'],
    'idp' => ['name' => 'IDP', 'category' => 'Annual'],
    'licenses' => ['name' => 'Licenses', 'category' => 'Annual'],
    // Semester Documents
    'teaching-load' => ['name' => 'Teaching Load', 'category' => 'Semester'],
    'syllabus' => ['name' => 'Syllabus', 'category' => 'Semester'],
    'tos-tqs' => ['name' => 'TOS & TQs', 'category' => 'Semester'],
    'ipcr' => ['name' => 'IPCR', 'category' => 'Semester'],
    'grade-sheet' => ['name' => 'Grade Sheet', 'category' => 'Semester'],
    'ims' => ['name' => 'IMS', 'category' => 'Semester']
];

foreach ($doc_type_mapping as $doc_type => $info) {
    $result = $conn->query("
        SELECT
            COUNT(*) as total_files,
            SUM(file_size) as total_bytes,
            MAX(upload_date) as last_updated
        FROM documents
        WHERE document_type = '$doc_type'
        AND academic_year = '$academic_year'
    ");

    if ($result && $row = $result->fetch_assoc()) {
        $total_files = $row['total_files'];
        if ($total_files > 0) {
            $total_mb = round($row['total_bytes'] / (1024 * 1024), 2);
            $document_inventory[] = [
                'id' => count($document_inventory) + 1,
                'category' => $info['category'],
                'document_type' => $info['name'],
                'total_files' => $total_files,
                'total_size' => $total_mb . ' MB',
                'last_updated' => $row['last_updated'] ? date('Y-m-d', strtotime($row['last_updated'])) : 'N/A',
                'status' => 'Active',
                'file_format' => 'PDF',
                'semester' => $info['category'] === 'Semester' ? 'Various' : 'N/A'
            ];
        }
    }
}

// Calculate statistics
$total_documents = array_sum(array_column($document_inventory, 'total_files'));
$total_size_mb = array_sum(array_map(function($doc) {
    return (float) str_replace(' MB', '', $doc['total_size']);
}, $document_inventory));
$total_size_gb = number_format($total_size_mb / 1024, 2);

$annual_docs = array_filter($document_inventory, fn($d) => $d['category'] === 'Annual');
$annual_count = array_sum(array_column($annual_docs, 'total_files'));

$semester_docs = array_filter($document_inventory, fn($d) => $d['category'] === 'Semester');
$semester_count = array_sum(array_column($semester_docs, 'total_files'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Inventory | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/document-inventory.css">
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
                        <h1 class="page-title">Document Inventory</h1>
                        <p class="page-subtitle">Centralized repository of all approved and verified faculty documents</p>
                    </div>
                    <div class="header-actions">
                        <button class="btn-manage" onclick="manageStorage()">
                            <i class="fas fa-database"></i> Manage Storage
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
                            <label>Document Category</label>
                            <select class="filter-select" id="categoryFilter">
                                <option value="all" selected>All Categories</option>
                                <option value="annual">Annual Documents</option>
                                <option value="semester">Semester Documents</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Semester Period</label>
                            <select class="filter-select" id="semesterFilter">
                                <option value="all" selected>All Semesters</option>
                                <option value="first">First Semester</option>
                                <option value="second">Second Semester</option>
                                <option value="summer">Summer</option>
                            </select>
                        </div>
                        <div class="filter-item">
                            <label>Search Documents</label>
                            <input type="text" class="filter-input" id="searchInput" placeholder="Search by document type...">
                        </div>
                    </div>
                </div>

                <!-- Storage Overview -->
                <div class="storage-grid">
                    <div class="storage-card glass primary">
                        <div class="storage-icon">
                            <i class="fas fa-hdd"></i>
                        </div>
                        <div class="storage-info">
                            <h3><?php echo $total_size_gb; ?> GB</h3>
                            <p>Total Storage Used</p>
                            <div class="storage-bar">
                                <div class="storage-fill" style="width: 45%;"></div>
                            </div>
                            <span class="storage-detail">45% of 3.5 GB capacity</span>
                        </div>
                    </div>

                    <div class="storage-card glass">
                        <div class="storage-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div class="storage-info">
                            <h3><?php echo $total_documents; ?></h3>
                            <p>Total Documents</p>
                            <span class="storage-detail">Across all categories</span>
                        </div>
                    </div>

                    <div class="storage-card glass">
                        <div class="storage-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="storage-info">
                            <h3><?php echo $annual_count; ?></h3>
                            <p>Annual Documents</p>
                            <span class="storage-detail">6 document types</span>
                        </div>
                    </div>

                    <div class="storage-card glass">
                        <div class="storage-icon" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="storage-info">
                            <h3><?php echo $semester_count; ?></h3>
                            <p>Semester Documents</p>
                            <span class="storage-detail">7 document types</span>
                        </div>
                    </div>

                    <div class="storage-card glass">
                        <div class="storage-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="storage-info">
                            <h3><?php echo $active_categories; ?></h3>
                            <p>Active Categories</p>
                            <span class="storage-detail">Currently in use</span>
                        </div>
                    </div>

                    <div class="storage-card glass">
                        <div class="storage-icon" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="storage-info">
                            <h3><?php echo $pending_categories; ?></h3>
                            <p>Pending Categories</p>
                            <span class="storage-detail">Awaiting documents</span>
                        </div>
                    </div>
                </div>

                <!-- Document Inventory Table -->
                <div class="inventory-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-folder-open"></i>
                            <h2>Document Categories Inventory</h2>
                        </div>
                    </div>

                    <div class="table-wrapper">
                        <table class="inventory-table">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Document Type</th>
                                    <th>Semester</th>
                                    <th>Total Files</th>
                                    <th>Storage Size</th>
                                    <th>File Format</th>
                                    <th>Last Updated</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="inventoryTableBody">
                                <?php foreach ($document_inventory as $doc): ?>
                                <tr data-category="<?php echo strtolower($doc['category']); ?>" data-semester="<?php echo strtolower($doc['semester']); ?>">
                                    <td>
                                        <span class="category-badge <?php echo strtolower($doc['category']); ?>">
                                            <i class="fas <?php echo $doc['category'] === 'Annual' ? 'fa-calendar-check' : 'fa-calendar-alt'; ?>"></i>
                                            <?php echo htmlspecialchars($doc['category']); ?>
                                        </span>
                                    </td>
                                    <td class="doc-type">
                                        <i class="fas fa-file-alt"></i>
                                        <?php echo htmlspecialchars($doc['document_type']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($doc['semester']); ?></td>
                                    <td class="file-count"><?php echo $doc['total_files']; ?></td>
                                    <td class="storage-size"><?php echo htmlspecialchars($doc['total_size']); ?></td>
                                    <td><span class="format-badge"><?php echo htmlspecialchars($doc['file_format']); ?></span></td>
                                    <td><?php echo $doc['last_updated'] !== 'N/A' ? date('M d, Y', strtotime($doc['last_updated'])) : 'N/A'; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo strtolower($doc['status']); ?>">
                                            <i class="fas <?php echo $doc['status'] === 'Active' ? 'fa-check-circle' : 'fa-clock'; ?>"></i>
                                            <?php echo htmlspecialchars($doc['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action view" onclick="viewFiles(<?php echo $doc['id']; ?>, '<?php echo htmlspecialchars($doc['document_type']); ?>')" title="View Files">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-action download" onclick="downloadAll(<?php echo $doc['id']; ?>, '<?php echo htmlspecialchars($doc['document_type']); ?>')" title="Download All">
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

                <!-- Storage Distribution -->
                <div class="distribution-section glass">
                    <div class="section-header">
                        <div class="section-title">
                            <i class="fas fa-chart-pie"></i>
                            <h2>Storage Distribution by File Type</h2>
                        </div>
                    </div>
                    <div class="distribution-content">
                        <div class="distribution-item">
                            <div class="dist-label">
                                <i class="fas fa-file-pdf" style="color: #dc3545;"></i>
                                <span>PDF Files</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: 65%; background: #dc3545;"></div>
                            </div>
                            <span class="dist-value">1.02 GB (65%)</span>
                        </div>

                        <div class="distribution-item">
                            <div class="dist-label">
                                <i class="fas fa-file-excel" style="color: #28a745;"></i>
                                <span>Excel Files</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: 20%; background: #28a745;"></div>
                            </div>
                            <span class="dist-value">314 MB (20%)</span>
                        </div>

                        <div class="distribution-item">
                            <div class="dist-label">
                                <i class="fas fa-file-word" style="color: #4facfe;"></i>
                                <span>Word Documents</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: 12%; background: #4facfe;"></div>
                            </div>
                            <span class="dist-value">188 MB (12%)</span>
                        </div>

                        <div class="distribution-item">
                            <div class="dist-label">
                                <i class="fas fa-file" style="color: #8b7355;"></i>
                                <span>Other Files</span>
                            </div>
                            <div class="dist-bar">
                                <div class="dist-fill" style="width: 3%; background: #8b7355;"></div>
                            </div>
                            <span class="dist-value">47 MB (3%)</span>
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
        function viewFiles(docId, docType) {
            alert(`📂 Viewing files for:\n${docType}\n\nOpening file browser...`);
        }

        function downloadAll(docId, docType) {
            alert(`⬇️ Downloading all files for:\n${docType}\n\nPreparing download...`);
        }

        function manageStorage() {
            alert('💾 Storage Management\n\nTotal Used: <?php echo $total_size_gb; ?> GB / 3.5 GB\nAvailable: <?php echo number_format(3.5 - $total_size_gb, 2); ?> GB\n\nOpening storage settings...');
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
            const rows = document.querySelectorAll('#inventoryTableBody tr');

            rows.forEach(row => {
                const docType = row.querySelector('.doc-type').textContent.toLowerCase();
                if (docType.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Category filter
        document.getElementById('categoryFilter').addEventListener('change', function() {
            const filter = this.value;
            const rows = document.querySelectorAll('#inventoryTableBody tr');

            rows.forEach(row => {
                const category = row.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Semester filter
        document.getElementById('semesterFilter').addEventListener('change', function() {
            const filter = this.value;
            const rows = document.querySelectorAll('#inventoryTableBody tr');

            rows.forEach(row => {
                const semester = row.getAttribute('data-semester');
                if (filter === 'all' || semester === filter || semester === 'n/a') {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
