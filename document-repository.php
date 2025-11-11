<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get parameters
$doc_type = isset($_GET['doc_type']) ? $_GET['doc_type'] : '';
$doc_name = isset($_GET['doc_name']) ? $_GET['doc_name'] : '';
$dept_id = isset($_GET['dept_id']) ? $_GET['dept_id'] : '';
$dept_name = isset($_GET['dept_name']) ? $_GET['dept_name'] : '';
$faculty_id = isset($_GET['faculty_id']) ? $_GET['faculty_id'] : '';
$faculty_name = isset($_GET['faculty_name']) ? $_GET['faculty_name'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y') . '-' . (date('Y') + 1);
$selected_term = isset($_GET['term']) ? $_GET['term'] : 'short-term';

// Default exam period based on document type
if ($doc_type === 'ipcr') {
    $selected_exam_period = isset($_GET['exam_period']) ? $_GET['exam_period'] : 'target';
} else {
    $selected_exam_period = isset($_GET['exam_period']) ? $_GET['exam_period'] : 'midterm';
}

// Check if this is an IDP document or documents with exam periods
$is_idp = ($doc_type === 'idp');
$has_exam_period = ($doc_type === 'tos-tqs' || $doc_type === 'ipcr');

if (empty($doc_type) || empty($faculty_id)) {
    header('Location: annual-documents.php');
    exit();
}

// Generate academic years (2024-2025, 2023-2024, etc.)
$years = [];
$current_year = date('Y');
for ($i = 0; $i < 5; $i++) {
    $year = $current_year - $i;
    $years[] = $year . '-' . ($year + 1);
}

// Fetch documents from database
$documents = [];

// Check if documents table exists
$table_check = $conn->query("SHOW TABLES LIKE 'documents'");

if ($table_check && $table_check->num_rows > 0) {
    // Build query based on document type
    $query = "SELECT * FROM documents
              WHERE faculty_id = ?
              AND document_type = ?
              AND academic_year = ?";

    // Add term filter for IDP
    if ($is_idp) {
        $query .= " AND term_type = ?";
    }

    // Add exam period filter for TOS & TQs and IPCR
    if ($has_exam_period) {
        $query .= " AND exam_period = ?";
    }

    $query .= " ORDER BY upload_date DESC";

    $stmt = $conn->prepare($query);

    if ($is_idp) {
        $stmt->bind_param("isss", $faculty_id, $doc_type, $selected_year, $selected_term);
    } elseif ($has_exam_period) {
        $stmt->bind_param("isss", $faculty_id, $doc_type, $selected_year, $selected_exam_period);
    } else {
        $stmt->bind_param("iss", $faculty_id, $doc_type, $selected_year);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $documents[] = [
            'id' => $row['id'],
            'year' => $row['academic_year'],
            'term' => $row['term_type'],
            'exam_period' => $row['exam_period'],
            'filename' => $row['original_filename'],
            'stored_filename' => $row['filename'],
            'file_path' => $row['file_path'],
            'upload_date' => $row['upload_date'],
            'file_size' => round($row['file_size'] / 1024) . ' KB',
            'status' => $row['status'],
            'version' => $row['version']
        ];
    }

    $stmt->close();
}

$filtered_docs = $documents;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Repository - EDMS</title>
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
            font-size: 0.85rem;
            flex-wrap: wrap;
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

        .repository-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
        }

        .repo-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .repo-subtitle {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .filter-section {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .year-filter {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .year-filter label {
            font-weight: 600;
            color: var(--text-primary);
        }

        .year-select {
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--primary-color);
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            background: white;
            cursor: pointer;
        }

        .year-select:focus {
            outline: none;
            border-color: var(--primary-dark);
        }

        .upload-btn {
            padding: 0.75rem 1.5rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .upload-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }

        .document-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-color);
        }

        .doc-header {
            display: flex;
            align-items: start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .doc-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .doc-info {
            flex: 1;
        }

        .doc-filename {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            word-break: break-word;
        }

        .doc-meta {
            font-size: 0.85rem;
            color: var(--text-secondary);
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .doc-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 1rem;
        }

        .doc-status.approved {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }

        .doc-status.pending {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }

        .doc-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .action-btn {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-view {
            background: rgba(23, 162, 184, 0.15);
            color: #17a2b8;
        }

        .btn-view:hover {
            background: #17a2b8;
            color: white;
        }

        .btn-download {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }

        .btn-download:hover {
            background: #28a745;
            color: white;
        }

        .btn-delete {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
        }

        /* Modal Styles */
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
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .modal-header i {
            font-size: 2rem;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.5rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-body p {
            margin: 0;
            color: var(--text-secondary);
            line-height: 1.6;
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

        .modal-btn-delete {
            background: #dc3545;
            color: white;
        }

        .modal-btn-delete:hover {
            background: #c82333;
        }

        .close {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 2rem;
            color: white;
            cursor: pointer;
            line-height: 1;
        }

        .close:hover {
            opacity: 0.7;
        }

        /* PDF Viewer Modal */
        .pdf-viewer-modal .modal-content {
            max-width: 90%;
            height: 90vh;
        }

        .pdf-viewer-modal .modal-body {
            padding: 0;
            height: calc(90vh - 80px);
        }

        .pdf-viewer-modal iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .no-documents {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 4rem 2rem;
            text-align: center;
        }

        .no-documents i {
            font-size: 4rem;
            color: rgba(139, 115, 85, 0.3);
            margin-bottom: 1.5rem;
        }

        .no-documents h3 {
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .no-documents p {
            color: var(--text-secondary);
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
                        <h1 class="greeting-title">Document Repository</h1>
                        <p class="greeting-subtitle">View and manage submitted documents organized by year</p>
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
                    <div class="breadcrumb-item">
                        <i class="fas fa-building"></i>
                        <?php echo htmlspecialchars($dept_name); ?>
                    </div>
                    <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
                    <div class="breadcrumb-item">
                        <i class="fas fa-user"></i>
                        <?php echo htmlspecialchars($faculty_name); ?>
                    </div>
                    <span class="breadcrumb-separator"><i class="fas fa-chevron-right"></i></span>
                    <div class="breadcrumb-item active">
                        <i class="fas fa-folder-open"></i>
                        Repository
                    </div>
                </div>

                <!-- Back Button -->
                <a href="select-faculty.php?doc_type=<?php echo urlencode($doc_type); ?>&doc_name=<?php echo urlencode($doc_name); ?>&dept_id=<?php echo urlencode($dept_id); ?>&dept_name=<?php echo urlencode($dept_name); ?><?php echo !empty($semester) ? '&semester=' . urlencode($semester) : ''; ?>" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Faculty Selection
                </a>

                <!-- Repository Header -->
                <div class="repository-header">
                    <h2 class="repo-title"><?php echo htmlspecialchars($doc_name); ?> - <?php echo htmlspecialchars($faculty_name); ?></h2>
                    <p class="repo-subtitle"><?php echo htmlspecialchars($dept_name); ?> • Document archive organized by year</p>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <div style="display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap;">
                        <div class="year-filter">
                            <label><i class="fas fa-calendar-alt"></i> Filter by Year:</label>
                            <select class="year-select" id="yearSelect" onchange="filterByYear()">
                                <?php foreach ($years as $year): ?>
                                <option value="<?php echo $year; ?>" <?php echo $year == $selected_year ? 'selected' : ''; ?>>
                                    <?php echo $year; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php if ($is_idp): ?>
                        <div class="year-filter">
                            <label><i class="fas fa-clock"></i> Term Type:</label>
                            <select class="year-select" id="termSelect" onchange="filterByTerm()">
                                <option value="short-term" <?php echo $selected_term === 'short-term' ? 'selected' : ''; ?>>Short Term</option>
                                <option value="long-term" <?php echo $selected_term === 'long-term' ? 'selected' : ''; ?>>Long Term</option>
                            </select>
                        </div>
                        <?php endif; ?>

                        <?php if ($doc_type === 'tos-tqs'): ?>
                        <div class="year-filter">
                            <label><i class="fas fa-calendar-check"></i> Exam Period:</label>
                            <select class="year-select" id="examPeriodSelect" onchange="filterByExamPeriod()">
                                <option value="midterm" <?php echo $selected_exam_period === 'midterm' ? 'selected' : ''; ?>>Midterm</option>
                                <option value="finals" <?php echo $selected_exam_period === 'finals' ? 'selected' : ''; ?>>Finals</option>
                            </select>
                        </div>
                        <?php elseif ($doc_type === 'ipcr'): ?>
                        <div class="year-filter">
                            <label><i class="fas fa-bullseye"></i> IPCR Type:</label>
                            <select class="year-select" id="examPeriodSelect" onchange="filterByExamPeriod()">
                                <option value="target" <?php echo $selected_exam_period === 'target' ? 'selected' : ''; ?>>Target</option>
                                <option value="accomplishment" <?php echo $selected_exam_period === 'accomplishment' ? 'selected' : ''; ?>>Accomplishment</option>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <button class="upload-btn" onclick="uploadDocument()">
                        <i class="fas fa-upload"></i>
                        Upload New Document
                    </button>
                </div>

                <!-- Setup Required Message -->
                <?php if ($table_check && $table_check->num_rows == 0): ?>
                <div class="no-documents">
                    <i class="fas fa-database"></i>
                    <h3>Database Setup Required</h3>
                    <p>The documents table has not been created yet.</p>
                    <p style="margin-top: 1.5rem;">
                        <a href="setup-database.php" style="display: inline-block; padding: 0.75rem 1.5rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-cog"></i> Run Database Setup
                        </a>
                    </p>
                </div>
                <?php elseif (count($filtered_docs) > 0): ?>
                <!-- Documents Grid -->
                <div class="documents-grid">
                    <?php foreach ($filtered_docs as $doc): ?>
                    <div class="document-card">
                        <div class="doc-header">
                            <div class="doc-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="doc-info">
                                <div class="doc-filename"><?php echo htmlspecialchars($doc['filename']); ?></div>
                                <div class="doc-meta">
                                    <span><i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($doc['upload_date'])); ?></span>
                                    <span><i class="fas fa-hdd"></i> <?php echo $doc['file_size']; ?></span>
                                    <span><i class="fas fa-code-branch"></i> Version <?php echo $doc['version']; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="doc-status <?php echo strtolower($doc['status']); ?>">
                            <i class="fas fa-<?php echo $doc['status'] === 'Approved' ? 'check-circle' : 'clock'; ?>"></i>
                            <?php echo $doc['status']; ?>
                        </div>

                        <div class="doc-actions">
                            <button class="action-btn btn-view" onclick="viewDocument(<?php echo $doc['id']; ?>, '<?php echo addslashes($doc['filename']); ?>', '<?php echo addslashes($doc['file_path']); ?>')">
                                <i class="fas fa-eye"></i>
                                View
                            </button>
                            <button class="action-btn btn-download" onclick="downloadDocument(<?php echo $doc['id']; ?>, '<?php echo addslashes($doc['filename']); ?>', '<?php echo addslashes($doc['file_path']); ?>')">
                                <i class="fas fa-download"></i>
                                Download
                            </button>
                            <button class="action-btn btn-delete" onclick="deleteDocument(<?php echo $doc['id']; ?>, '<?php echo addslashes($doc['filename']); ?>')">
                                <i class="fas fa-trash"></i>
                                Delete
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="no-documents">
                    <i class="fas fa-folder-open"></i>
                    <h3>No Documents Found</h3>
                    <p>No documents have been uploaded for year <?php echo $selected_year; ?>.</p>
                </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- PDF Viewer Modal -->
    <div id="pdfViewerModal" class="modal pdf-viewer-modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-file-pdf"></i>
                <h3 id="viewerTitle">Document Viewer</h3>
                <span class="close" onclick="closePdfViewer()">&times;</span>
            </div>
            <div class="modal-body">
                <iframe id="pdfFrame" src=""></iframe>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545, #c82333);">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Confirm Deletion</h3>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this document?</p>
                <p style="margin-top: 1rem; font-weight: 600; color: var(--text-primary);" id="deleteFileName"></p>
                <p style="margin-top: 1rem; color: #dc3545; font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" onclick="closeDeleteModal()">Cancel</button>
                <button class="modal-btn modal-btn-delete" onclick="confirmDelete()">
                    <i class="fas fa-trash"></i> Delete Document
                </button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #28a745, #20893a);">
                <i class="fas fa-check-circle"></i>
                <h3>Success</h3>
            </div>
            <div class="modal-body">
                <p id="successMessage"></p>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-confirm" onclick="closeSuccessModal()">OK</button>
            </div>
        </div>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        let currentDocId = null;

        function filterByYear() {
            const year = document.getElementById('yearSelect').value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('year', year);
            window.location.search = urlParams.toString();
        }

        function filterByTerm() {
            const term = document.getElementById('termSelect').value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('term', term);
            window.location.search = urlParams.toString();
        }

        function filterByExamPeriod() {
            const examPeriod = document.getElementById('examPeriodSelect').value;
            const urlParams = new URLSearchParams(window.location.search);
            urlParams.set('exam_period', examPeriod);
            window.location.search = urlParams.toString();
        }

        function viewDocument(docId, filename, filePath) {
            const modal = document.getElementById('pdfViewerModal');
            const title = document.getElementById('viewerTitle');
            const frame = document.getElementById('pdfFrame');

            title.textContent = filename;
            // Load the actual PDF file
            frame.src = filePath;
            modal.style.display = 'block';
        }

        function closePdfViewer() {
            const modal = document.getElementById('pdfViewerModal');
            modal.style.display = 'none';
            document.getElementById('pdfFrame').src = '';
        }

        function downloadDocument(docId, filename, filePath) {
            // Create a temporary link to trigger download
            const link = document.createElement('a');
            link.href = filePath;
            link.download = filename;
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            showSuccess(`Document "${filename}" download started.`);
        }

        function deleteDocument(docId, filename) {
            currentDocId = docId;
            document.getElementById('deleteFileName').textContent = filename;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
            currentDocId = null;
        }

        function confirmDelete() {
            if (currentDocId) {
                // Make AJAX call to delete document
                fetch('delete-document.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ doc_id: currentDocId })
                })
                .then(response => response.json())
                .then(data => {
                    closeDeleteModal();
                    if (data.success) {
                        showSuccess('Document deleted successfully. The page will reload to reflect changes.');
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        showSuccess('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    closeDeleteModal();
                    showSuccess('Error deleting document: ' + error.message);
                });
            }
        }

        function showSuccess(message) {
            document.getElementById('successMessage').textContent = message;
            document.getElementById('successModal').style.display = 'block';
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        function uploadDocument() {
            // Redirect to upload page with current context
            window.location.href = 'upload-documents.php';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const pdfModal = document.getElementById('pdfViewerModal');
            const deleteModal = document.getElementById('deleteModal');
            const successModal = document.getElementById('successModal');

            if (event.target === pdfModal) {
                closePdfViewer();
            }
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
            if (event.target === successModal) {
                closeSuccessModal();
            }
        }
    </script>
</body>
</html>
