<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get parameters
$doc_type = isset($_GET['doc_type']) ? $_GET['doc_type'] : '';
$doc_name = isset($_GET['doc_name']) ? $_GET['doc_name'] : '';
$dept_id = isset($_GET['dept_id']) ? $_GET['dept_id'] : '';
$dept_name = isset($_GET['dept_name']) ? $_GET['dept_name'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';

if (empty($doc_type) || empty($dept_id)) {
    header('Location: annual-documents.php');
    exit();
}

// Sample faculty members by department
$all_faculty = [
    'bsis' => [
        ['id' => 1, 'name' => 'Dr. Maria Santos', 'position' => 'Associate Professor', 'documents' => 15],
        ['id' => 2, 'name' => 'Prof. Juan Dela Cruz', 'position' => 'Assistant Professor', 'documents' => 12],
        ['id' => 3, 'name' => 'Dr. Elena Rodriguez', 'position' => 'Professor', 'documents' => 18],
        ['id' => 4, 'name' => 'Engr. Carlos Mendoza', 'position' => 'Instructor', 'documents' => 10],
        ['id' => 5, 'name' => 'Prof. Ana Reyes', 'position' => 'Assistant Professor', 'documents' => 14],
        ['id' => 6, 'name' => 'Dr. Roberto Garcia', 'position' => 'Associate Professor', 'documents' => 16],
        ['id' => 7, 'name' => 'Ms. Sofia Fernandez', 'position' => 'Instructor', 'documents' => 11],
        ['id' => 8, 'name' => 'Prof. Miguel Torres', 'position' => 'Assistant Professor', 'documents' => 13],
    ],
    'bsit' => [
        ['id' => 9, 'name' => 'Dr. Patricia Lee', 'position' => 'Professor', 'documents' => 17],
        ['id' => 10, 'name' => 'Engr. Ramon Cruz', 'position' => 'Assistant Professor', 'documents' => 12],
        ['id' => 11, 'name' => 'Prof. Isabella Gomez', 'position' => 'Instructor', 'documents' => 10],
        ['id' => 12, 'name' => 'Dr. Fernando Ramos', 'position' => 'Associate Professor', 'documents' => 15],
        ['id' => 13, 'name' => 'Ms. Carmen Silva', 'position' => 'Instructor', 'documents' => 11],
        ['id' => 14, 'name' => 'Prof. Antonio Flores', 'position' => 'Assistant Professor', 'documents' => 13],
        ['id' => 15, 'name' => 'Dr. Veronica Perez', 'position' => 'Professor', 'documents' => 16],
    ],
    'psychology' => [
        ['id' => 16, 'name' => 'Dr. Beatriz Morales', 'position' => 'Professor', 'documents' => 18],
        ['id' => 17, 'name' => 'Prof. Ricardo Sanchez', 'position' => 'Associate Professor', 'documents' => 14],
        ['id' => 18, 'name' => 'Dr. Luisa Martinez', 'position' => 'Professor', 'documents' => 17],
        ['id' => 19, 'name' => 'Ms. Teresa Ortiz', 'position' => 'Instructor', 'documents' => 10],
        ['id' => 20, 'name' => 'Prof. Diego Herrera', 'position' => 'Assistant Professor', 'documents' => 12],
        ['id' => 21, 'name' => 'Dr. Claudia Navarro', 'position' => 'Associate Professor', 'documents' => 15],
    ],
    'statistics' => [
        ['id' => 22, 'name' => 'Dr. Alberto Castro', 'position' => 'Professor', 'documents' => 19],
        ['id' => 23, 'name' => 'Prof. Gabriela Ruiz', 'position' => 'Assistant Professor', 'documents' => 13],
        ['id' => 24, 'name' => 'Dr. Francisco Jimenez', 'position' => 'Associate Professor', 'documents' => 16],
        ['id' => 25, 'name' => 'Ms. Daniela Vargas', 'position' => 'Instructor', 'documents' => 11],
        ['id' => 26, 'name' => 'Prof. Eduardo Romero', 'position' => 'Assistant Professor', 'documents' => 14],
    ],
];

// Get all faculty if "All Departments" is selected
if ($dept_id === 'all') {
    $faculty_list = [];
    foreach ($all_faculty as $dept_faculty) {
        $faculty_list = array_merge($faculty_list, $dept_faculty);
    }
} else {
    $faculty_list = isset($all_faculty[$dept_id]) ? $all_faculty[$dept_id] : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Faculty - EDMS</title>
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
            font-size: 0.95rem;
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

        .search-box {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid rgba(139, 115, 85, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            background: white;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%238b7355' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 1rem center;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .faculty-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .faculty-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            padding: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border-left: 5px solid var(--primary-color);
        }

        .faculty-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-color);
        }

        .faculty-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .faculty-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }

        .faculty-info h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .faculty-position {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .faculty-stats {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem;
            background: rgba(139, 115, 85, 0.1);
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .view-repo-btn {
            width: 100%;
            padding: 0.875rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .view-repo-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.02);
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
        <!-- Sidebar (same structure) -->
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
                        <h1 class="greeting-title">Select Faculty Member</h1>
                        <p class="greeting-subtitle">Choose a faculty member to view their document repository</p>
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
                    <div class="breadcrumb-item active">
                        <i class="fas fa-user"></i>
                        Select Faculty
                    </div>
                </div>

                <!-- Back Button -->
                <a href="select-department.php?doc_type=<?php echo urlencode($doc_type); ?>&doc_name=<?php echo urlencode($doc_name); ?><?php echo !empty($semester) ? '&semester=' . urlencode($semester) : ''; ?>" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                    Back to Departments
                </a>

                <!-- Search Box -->
                <div class="search-box">
                    <input type="text" id="searchFaculty" class="search-input" placeholder="Search faculty by name or position...">
                </div>

                <!-- Faculty Grid -->
                <div class="faculty-grid" id="facultyGrid">
                    <?php foreach ($faculty_list as $faculty): ?>
                    <div class="faculty-card" data-name="<?php echo strtolower($faculty['name']); ?>" data-position="<?php echo strtolower($faculty['position']); ?>">
                        <div class="faculty-header">
                            <div class="faculty-avatar">
                                <?php echo strtoupper(substr($faculty['name'], 0, 2)); ?>
                            </div>
                            <div class="faculty-info">
                                <h3><?php echo htmlspecialchars($faculty['name']); ?></h3>
                                <div class="faculty-position"><?php echo htmlspecialchars($faculty['position']); ?></div>
                            </div>
                        </div>
                        <div class="faculty-stats">
                            <div class="stat-item">
                                <i class="fas fa-file-alt"></i>
                                <span><?php echo $faculty['documents']; ?> Documents</span>
                            </div>
                        </div>
                        <button class="view-repo-btn" onclick="viewRepository(<?php echo $faculty['id']; ?>, '<?php echo addslashes($faculty['name']); ?>')">
                            <i class="fas fa-folder-open"></i>
                            View Repository
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchFaculty').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const cards = document.querySelectorAll('.faculty-card');

            cards.forEach(card => {
                const name = card.getAttribute('data-name');
                const position = card.getAttribute('data-position');

                if (name.includes(searchTerm) || position.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        function viewRepository(facultyId, facultyName) {
            const urlParams = new URLSearchParams(window.location.search);
            const docType = urlParams.get('doc_type');
            const docName = urlParams.get('doc_name');
            const deptId = urlParams.get('dept_id');
            const deptName = urlParams.get('dept_name');
            const semester = urlParams.get('semester');

            let url = 'document-repository.php?doc_type=' + docType + '&doc_name=' + encodeURIComponent(docName) + '&dept_id=' + deptId + '&dept_name=' + encodeURIComponent(deptName) + '&faculty_id=' + facultyId + '&faculty_name=' + encodeURIComponent(facultyName);

            if (semester) {
                url += '&semester=' + encodeURIComponent(semester);
            }

            window.location.href = url;
        }
    </script>
</body>
</html>
