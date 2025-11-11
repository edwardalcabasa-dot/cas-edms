<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get current semester
$current_semester = "2nd Semester 2024-2025";

// Departments
$departments = [
    'bsis' => 'BS Information System',
    'bsit' => 'BS Information Technology',
    'psychology' => 'BS Psychology',
    'statistics' => 'BS Statistics'
];

// Faculty members by department (sample data)
$faculty_by_dept = [
    'bsis' => [
        ['id' => 1, 'name' => 'Dr. Maria Santos'],
        ['id' => 2, 'name' => 'Prof. Juan Dela Cruz'],
        ['id' => 3, 'name' => 'Dr. Elena Rodriguez'],
        ['id' => 4, 'name' => 'Engr. Carlos Mendoza']
    ],
    'bsit' => [
        ['id' => 5, 'name' => 'Dr. Patricia Lee'],
        ['id' => 6, 'name' => 'Engr. Ramon Cruz'],
        ['id' => 7, 'name' => 'Prof. Isabella Gomez']
    ],
    'psychology' => [
        ['id' => 8, 'name' => 'Dr. Beatriz Morales'],
        ['id' => 9, 'name' => 'Prof. Ricardo Sanchez'],
        ['id' => 10, 'name' => 'Dr. Luisa Martinez']
    ],
    'statistics' => [
        ['id' => 11, 'name' => 'Dr. Alberto Castro'],
        ['id' => 12, 'name' => 'Prof. Gabriela Ruiz'],
        ['id' => 13, 'name' => 'Dr. Francisco Jimenez']
    ]
];

// Annual Document Types
$annual_docs = [
    'saln' => 'SALN',
    'pds' => 'PDS',
    'cedula' => 'Cedula',
    'idp' => 'IDP',
    'licenses' => 'Licenses'
];

// Semester Document Types
$semester_docs = [
    'teaching-load' => 'Teaching Load',
    'syllabus' => 'Syllabus',
    'tos-tqs' => 'TOS & TQs',
    'ipcr' => 'IPCR',
    'grade-sheet' => 'Grade Sheet',
    'ims' => 'IMS'
];

// Academic Years
$academic_years = [];
$current_year = date('Y');
for ($i = 0; $i < 5; $i++) {
    $year = $current_year - $i;
    $academic_years[] = $year . '-' . ($year + 1);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Documents - EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .upload-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .upload-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(139, 115, 85, 0.2);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--primary-color);
        }

        .form-select,
        .form-input {
            padding: 0.875rem 1rem;
            border: 2px solid rgba(139, 115, 85, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            color: var(--text-primary);
            background: white;
            transition: all 0.3s ease;
        }

        .form-select:focus,
        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(139, 115, 85, 0.1);
        }

        .form-select:disabled {
            background: rgba(139, 115, 85, 0.05);
            cursor: not-allowed;
        }

        /* Drag and Drop Zone */
        .upload-zone {
            border: 3px dashed rgba(139, 115, 85, 0.3);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            background: rgba(139, 115, 85, 0.03);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .upload-zone:hover,
        .upload-zone.dragover {
            border-color: var(--primary-color);
            background: rgba(139, 115, 85, 0.08);
            transform: scale(1.01);
        }

        .upload-zone-icon {
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .upload-zone-text {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .upload-zone-subtext {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        .upload-zone-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.875rem 2rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-zone-button:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        #fileInput {
            display: none;
        }

        /* File List */
        .file-list {
            margin-top: 2rem;
        }

        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            background: white;
            border: 2px solid rgba(139, 115, 85, 0.2);
            border-radius: 12px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .file-item:hover {
            border-color: var(--primary-color);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex: 1;
        }

        .file-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: rgba(220, 53, 69, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc3545;
            font-size: 1.25rem;
        }

        .file-details {
            flex: 1;
        }

        .file-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .file-size {
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .file-remove {
            width: 35px;
            height: 35px;
            border: none;
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .file-remove:hover {
            background: #dc3545;
            color: white;
        }

        .submit-section {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid rgba(139, 115, 85, 0.2);
        }

        .btn-cancel {
            padding: 0.875rem 2rem;
            border: 2px solid var(--primary-color);
            background: white;
            color: var(--primary-color);
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: rgba(139, 115, 85, 0.1);
        }

        .btn-submit {
            padding: 0.875rem 2rem;
            border: none;
            background: var(--primary-color);
            color: white;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 115, 85, 0.3);
        }

        .btn-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .error-message {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: none;
            align-items: center;
            gap: 0.75rem;
        }

        .error-message.show {
            display: flex;
        }

        .success-message {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: none;
            align-items: center;
            gap: 0.75rem;
        }

        .success-message.show {
            display: flex;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.5rem;
        }

        .modal-icon.success {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }

        .modal-icon.error {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }

        .modal-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .modal-message {
            font-size: 1rem;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .modal-button {
            padding: 0.875rem 2.5rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-button.success {
            background: #28a745;
            color: white;
        }

        .modal-button.success:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .modal-button.error {
            background: #dc3545;
            color: white;
        }

        .modal-button.error:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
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
                            <li><a href="upload-documents.php" class="active"><i class="fas fa-upload"></i> Upload Documents</a></li>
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
                        <h1 class="greeting-title">Upload Documents</h1>
                        <p class="greeting-subtitle">Upload and manage faculty documents to the repository</p>
                    </div>
                    <div class="header-actions">
                        <div class="semester-badge">
                            <i class="fas fa-calendar"></i>
                            <?php echo $current_semester; ?>
                        </div>
                    </div>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="upload-container">
                    <!-- Messages -->
                    <div id="errorMessage" class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <span id="errorText"></span>
                    </div>
                    <div id="successMessage" class="success-message">
                        <i class="fas fa-check-circle"></i>
                        <span id="successText"></span>
                    </div>

                    <!-- Upload Form -->
                    <form id="uploadForm" enctype="multipart/form-data">
                        <!-- Document Information Card -->
                        <div class="upload-card">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <h2 class="card-title">Document Information</h2>
                            </div>

                            <div class="form-grid">
                                <!-- Department -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-building"></i>
                                        Select Department *
                                    </label>
                                    <select id="department" name="department" class="form-select" required>
                                        <option value="">Choose a department...</option>
                                        <?php foreach ($departments as $key => $dept): ?>
                                        <option value="<?php echo $key; ?>"><?php echo $dept; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Faculty Member -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user"></i>
                                        Faculty Member *
                                    </label>
                                    <select id="faculty" name="faculty" class="form-select" required disabled>
                                        <option value="">Select department first...</option>
                                    </select>
                                </div>

                                <!-- Document Category -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-folder"></i>
                                        Document Category *
                                    </label>
                                    <select id="category" name="category" class="form-select" required>
                                        <option value="">Choose a category...</option>
                                        <option value="annual">Annual Documents</option>
                                        <option value="semester">Semester-Based Documents</option>
                                    </select>
                                </div>

                                <!-- Document Type -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-file-alt"></i>
                                        Document Type *
                                    </label>
                                    <select id="docType" name="docType" class="form-select" required disabled>
                                        <option value="">Select category first...</option>
                                    </select>
                                </div>

                                <!-- Academic Year -->
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        Academic Year *
                                    </label>
                                    <select id="academicYear" name="academicYear" class="form-select" required>
                                        <option value="">Choose academic year...</option>
                                        <?php foreach ($academic_years as $year): ?>
                                        <option value="<?php echo $year; ?>" <?php echo $year === $academic_years[0] ? 'selected' : ''; ?>>
                                            <?php echo $year; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- IDP Term (shown only for IDP) -->
                                <div class="form-group" id="idpTermGroup" style="display: none;">
                                    <label class="form-label">
                                        <i class="fas fa-clock"></i>
                                        IDP Term Type
                                    </label>
                                    <select id="idpTerm" name="idpTerm" class="form-select">
                                        <option value="short-term">Short Term</option>
                                        <option value="long-term">Long Term</option>
                                    </select>
                                </div>

                                <!-- Exam Period (shown only for TOS & TQs and IPCR) -->
                                <div class="form-group" id="examPeriodGroup" style="display: none;">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-check"></i>
                                        Exam Period
                                    </label>
                                    <select id="examPeriod" name="examPeriod" class="form-select">
                                        <option value="midterm">Midterm</option>
                                        <option value="finals">Finals</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- File Upload Card -->
                        <div class="upload-card">
                            <div class="card-header">
                                <div class="card-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <h2 class="card-title">Upload Files</h2>
                            </div>

                            <!-- Drag and Drop Zone -->
                            <div class="upload-zone" id="uploadZone">
                                <div class="upload-zone-icon">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="upload-zone-text">Drag and drop PDF files here</div>
                                <div class="upload-zone-subtext">or click the button below to browse</div>
                                <button type="button" class="upload-zone-button" onclick="document.getElementById('fileInput').click()">
                                    <i class="fas fa-folder-open"></i>
                                    Browse Files
                                </button>
                                <input type="file" id="fileInput" name="files[]" multiple accept=".pdf,application/pdf">
                            </div>

                            <!-- File List -->
                            <div class="file-list" id="fileList"></div>
                        </div>

                        <!-- Submit Section -->
                        <div class="submit-section">
                            <button type="button" class="btn-cancel" onclick="resetForm()">
                                <i class="fas fa-times"></i>
                                Cancel
                            </button>
                            <button type="submit" class="btn-submit" id="submitBtn" disabled>
                                <i class="fas fa-upload"></i>
                                Upload Documents
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- Success Modal -->
    <div class="modal-overlay" id="successModal">
        <div class="modal-content">
            <div class="modal-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="modal-title">Upload Successful!</h3>
            <p class="modal-message" id="successModalMessage"></p>
            <button class="modal-button success" onclick="closeSuccessModal()">
                Done
            </button>
        </div>
    </div>

    <!-- Error Modal -->
    <div class="modal-overlay" id="errorModal">
        <div class="modal-content">
            <div class="modal-icon error">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h3 class="modal-title">Upload Failed</h3>
            <p class="modal-message" id="errorModalMessage"></p>
            <button class="modal-button error" onclick="closeErrorModal()">
                Try Again
            </button>
        </div>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        // Faculty data by department
        const facultyData = <?php echo json_encode($faculty_by_dept); ?>;

        // Document types
        const annualDocs = <?php echo json_encode($annual_docs); ?>;
        const semesterDocs = <?php echo json_encode($semester_docs); ?>;

        // Store selected files
        let selectedFiles = [];

        // Department change handler
        document.getElementById('department').addEventListener('change', function() {
            const deptId = this.value;
            const facultySelect = document.getElementById('faculty');

            if (deptId && facultyData[deptId]) {
                facultySelect.disabled = false;
                facultySelect.innerHTML = '<option value="">Choose a faculty member...</option>';

                facultyData[deptId].forEach(faculty => {
                    const option = document.createElement('option');
                    option.value = faculty.id;
                    option.textContent = faculty.name;
                    facultySelect.appendChild(option);
                });
            } else {
                facultySelect.disabled = true;
                facultySelect.innerHTML = '<option value="">Select department first...</option>';
            }
            checkFormValidity();
        });

        // Category change handler
        document.getElementById('category').addEventListener('change', function() {
            const category = this.value;
            const docTypeSelect = document.getElementById('docType');

            if (category) {
                docTypeSelect.disabled = false;
                docTypeSelect.innerHTML = '<option value="">Choose a document type...</option>';

                const docs = category === 'annual' ? annualDocs : semesterDocs;
                Object.entries(docs).forEach(([key, value]) => {
                    const option = document.createElement('option');
                    option.value = key;
                    option.textContent = value;
                    docTypeSelect.appendChild(option);
                });
            } else {
                docTypeSelect.disabled = true;
                docTypeSelect.innerHTML = '<option value="">Select category first...</option>';
            }
            checkFormValidity();
        });

        // Document type change handler (show IDP term if IDP selected, exam period for TOS & IPCR)
        document.getElementById('docType').addEventListener('change', function() {
            const docType = this.value;
            const idpTermGroup = document.getElementById('idpTermGroup');
            const examPeriodGroup = document.getElementById('examPeriodGroup');
            const examPeriodSelect = document.getElementById('examPeriod');
            const examPeriodLabel = examPeriodGroup.querySelector('.form-label');

            // Reset visibility
            idpTermGroup.style.display = 'none';
            examPeriodGroup.style.display = 'none';

            // Show relevant dropdown
            if (docType === 'idp') {
                idpTermGroup.style.display = 'block';
            } else if (docType === 'tos-tqs') {
                // TOS & TQs: Midterm/Finals
                examPeriodLabel.innerHTML = '<i class="fas fa-calendar-check"></i> Exam Period';
                examPeriodSelect.innerHTML = '<option value="midterm">Midterm</option><option value="finals">Finals</option>';
                examPeriodGroup.style.display = 'block';
            } else if (docType === 'ipcr') {
                // IPCR: Target/Accomplishment
                examPeriodLabel.innerHTML = '<i class="fas fa-bullseye"></i> IPCR Type';
                examPeriodSelect.innerHTML = '<option value="target">Target</option><option value="accomplishment">Accomplishment</option>';
                examPeriodGroup.style.display = 'block';
            }
            checkFormValidity();
        });

        // Add change listeners to all required fields
        ['department', 'faculty', 'category', 'docType', 'academicYear'].forEach(id => {
            document.getElementById(id).addEventListener('change', checkFormValidity);
        });

        // Drag and drop functionality
        const uploadZone = document.getElementById('uploadZone');
        const fileInput = document.getElementById('fileInput');

        uploadZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });

        uploadZone.addEventListener('dragleave', () => {
            uploadZone.classList.remove('dragover');
        });

        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');

            const files = Array.from(e.dataTransfer.files);
            handleFiles(files);
        });

        fileInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            handleFiles(files);
        });

        function handleFiles(files) {
            // Filter only PDF files
            const pdfFiles = files.filter(file => file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf'));

            if (pdfFiles.length !== files.length) {
                showError('Only PDF files are allowed!');
            }

            // Add valid files to selection
            pdfFiles.forEach(file => {
                if (!selectedFiles.find(f => f.name === file.name && f.size === file.size)) {
                    selectedFiles.push(file);
                }
            });

            renderFileList();
            checkFormValidity();
        }

        function renderFileList() {
            const fileList = document.getElementById('fileList');

            if (selectedFiles.length === 0) {
                fileList.innerHTML = '';
                return;
            }

            fileList.innerHTML = selectedFiles.map((file, index) => `
                <div class="file-item">
                    <div class="file-info">
                        <div class="file-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div class="file-details">
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${formatFileSize(file.size)}</div>
                        </div>
                    </div>
                    <button type="button" class="file-remove" onclick="removeFile(${index})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('');
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            renderFileList();
            checkFormValidity();
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        function checkFormValidity() {
            const department = document.getElementById('department').value;
            const faculty = document.getElementById('faculty').value;
            const category = document.getElementById('category').value;
            const docType = document.getElementById('docType').value;
            const academicYear = document.getElementById('academicYear').value;
            const hasFiles = selectedFiles.length > 0;

            const isValid = department && faculty && category && docType && academicYear && hasFiles;
            document.getElementById('submitBtn').disabled = !isValid;
        }

        function showError(message) {
            document.getElementById('errorModalMessage').textContent = message;
            document.getElementById('errorModal').classList.add('show');
        }

        function showSuccess(message) {
            document.getElementById('successModalMessage').textContent = message;
            document.getElementById('successModal').classList.add('show');
        }

        function closeSuccessModal() {
            document.getElementById('successModal').classList.remove('show');
            resetForm();
        }

        function closeErrorModal() {
            document.getElementById('errorModal').classList.remove('show');
        }

        function resetForm() {
            document.getElementById('uploadForm').reset();
            selectedFiles = [];
            renderFileList();
            document.getElementById('faculty').disabled = true;
            document.getElementById('docType').disabled = true;
            document.getElementById('idpTermGroup').style.display = 'none';
            checkFormValidity();
        }

        // Form submission
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData();
            formData.append('department', document.getElementById('department').value);
            formData.append('faculty', document.getElementById('faculty').value);
            formData.append('category', document.getElementById('category').value);
            formData.append('docType', document.getElementById('docType').value);
            formData.append('academicYear', document.getElementById('academicYear').value);

            const docType = document.getElementById('docType').value;
            if (docType === 'idp') {
                formData.append('idpTerm', document.getElementById('idpTerm').value);
            } else if (docType === 'tos-tqs' || docType === 'ipcr') {
                formData.append('examPeriod', document.getElementById('examPeriod').value);
            }

            selectedFiles.forEach((file, index) => {
                formData.append('files[]', file);
            });

            // Upload files via AJAX
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';

            fetch('process-upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Log the raw response for debugging
                return response.text().then(text => {
                    console.log('Raw response:', text);
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        throw new Error('Invalid JSON response. Check console for details.');
                    }
                });
            })
            .then(data => {
                submitBtn.innerHTML = '<i class="fas fa-upload"></i> Upload Documents';

                if (data.success) {
                    showSuccess(data.message);
                } else {
                    if (data.setup_url) {
                        // Database setup required
                        if (confirm(data.message + '\n\nWould you like to run the database setup now?')) {
                            window.location.href = data.setup_url;
                        }
                    } else {
                        showError(data.message || 'Failed to upload documents');
                    }
                }
            })
            .catch(error => {
                submitBtn.innerHTML = '<i class="fas fa-upload"></i> Upload Documents';
                showError('Upload Failed: ' + error.message);
            });
        });
    </script>
</body>
</html>
