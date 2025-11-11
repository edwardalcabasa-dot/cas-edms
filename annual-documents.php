<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get current semester
$current_semester = "2nd Semester 2024-2025";

// Define the 5 Annual Document Types
$annual_document_types = [
    [
        'id' => 'saln',
        'name' => 'SALN',
        'icon' => 'fa-file-invoice-dollar',
        'description' => 'Statement of Assets, Liabilities and Net Worth',
        'color' => 'linear-gradient(135deg, #667eea, #764ba2)'
    ],
    [
        'id' => 'pds',
        'name' => 'PDS',
        'icon' => 'fa-id-card',
        'description' => 'Personal Data Sheet - Complete personal information',
        'color' => 'linear-gradient(135deg, #f093fb, #f5576c)'
    ],
    [
        'id' => 'cedula',
        'name' => 'Cedula',
        'icon' => 'fa-address-card',
        'description' => 'Community Tax Certificate (Cedula)',
        'color' => 'linear-gradient(135deg, #4facfe, #00f2fe)'
    ],
    [
        'id' => 'idp',
        'name' => 'IDP',
        'icon' => 'fa-chart-line',
        'description' => 'Individual Development Plan (Short Term & Long Term)',
        'color' => 'linear-gradient(135deg, #43e97b, #38f9d7)'
    ],
    [
        'id' => 'licenses',
        'name' => 'Licenses',
        'icon' => 'fa-certificate',
        'description' => 'Professional licenses and certifications',
        'color' => 'linear-gradient(135deg, #30cfd0, #330867)'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annual Documents - EDMS | College of Arts and Sciences</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .document-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .document-type-card {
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

        .document-type-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--card-gradient);
        }

        .document-type-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            border-color: rgba(139, 115, 85, 0.5);
        }

        .doc-icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            background: var(--card-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .doc-icon-wrapper i {
            font-size: 2.5rem;
            color: white;
        }

        .doc-type-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
        }

        .doc-type-description {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .select-btn {
            width: 100%;
            padding: 0.875rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .select-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.02);
        }

        .page-header-info {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
        }

        .info-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .info-text {
            font-size: 1rem;
            color: var(--text-secondary);
            line-height: 1.8;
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
                            <li><a href="annual-documents.php" class="active"><i class="fas fa-calendar-check"></i> Annual Documents</a></li>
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
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-content">
                    <div class="greeting-section">
                        <h1 class="greeting-title">Annual Documents</h1>
                        <p class="greeting-subtitle">Select a document type to view faculty submissions and repository</p>
                    </div>
                    <div class="header-actions">
                        <div class="semester-badge">
                            <i class="fas fa-calendar"></i>
                            <?php echo $current_semester; ?>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                <!-- Info Section -->
                <div class="page-header-info">
                    <div class="info-title">
                        <i class="fas fa-info-circle" style="color: var(--primary-color);"></i>
                        About Annual Documents
                    </div>
                    <p class="info-text">
                        Annual documents are required yearly submissions that must be kept up-to-date by all faculty members.
                        Select a document type below to view, manage, and access the repository of submitted documents organized by department, faculty, and year.
                    </p>
                </div>

                <!-- Document Type Selection Grid -->
                <div class="document-type-grid">
                    <?php foreach ($annual_document_types as $doc): ?>
                    <div class="document-type-card" style="--card-gradient: <?php echo $doc['color']; ?>;">
                        <div class="doc-icon-wrapper">
                            <i class="fas <?php echo $doc['icon']; ?>"></i>
                        </div>
                        <h3 class="doc-type-title"><?php echo $doc['name']; ?></h3>
                        <p class="doc-type-description"><?php echo $doc['description']; ?></p>
                        <button class="select-btn" onclick="selectDocumentType('<?php echo $doc['id']; ?>', '<?php echo addslashes($doc['name']); ?>')">
                            <i class="fas fa-arrow-right"></i>
                            Select & Continue
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        function selectDocumentType(docId, docName) {
            // Redirect to department selection page with document type
            window.location.href = 'select-department.php?doc_type=' + docId + '&doc_name=' + encodeURIComponent(docName);
        }
    </script>
</body>
</html>
