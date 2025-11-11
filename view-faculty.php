<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Get faculty ID from URL
$faculty_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$faculty_id) {
    header('Location: faculty-profile.php');
    exit();
}

// Fetch faculty data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Faculty member not found.';
    header('Location: faculty-profile.php');
    exit();
}

$faculty = $result->fetch_assoc();
$full_name = $faculty['first_name'] . ' ' . $faculty['last_name'];

// Fetch additional faculty profile data if exists
$profile_stmt = $conn->prepare("SELECT * FROM faculty_profiles WHERE user_id = ?");
$profile_stmt->bind_param("i", $faculty_id);
$profile_stmt->execute();
$profile_result = $profile_stmt->get_result();
$profile = $profile_result->fetch_assoc();

// Default values if profile doesn't exist
$academic_rank = $profile['academic_rank'] ?? 'Instructor';
$specializations = $profile['specializations'] ?? 'Not specified';
$educational_background = $profile['educational_background'] ?? 'Not provided';
$professional_experience = $profile['professional_experience'] ?? 'Not provided';
$employment_status = $profile['employment_status'] ?? 'Active';
$about = $profile['about'] ?? 'No additional information provided.';
$phone = $profile['phone'] ?? 'Not provided';
$office_location = $profile['office_location'] ?? 'Not assigned';
$office_hours = $profile['office_hours'] ?? 'By appointment';
$research_interests = $profile['research_interests'] ?? 'Not specified';
$publications = $profile['publications'] ?? 'None listed';
$awards = $profile['awards'] ?? 'None listed';
$languages = $profile['languages'] ?? 'English';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($full_name); ?> - Faculty Profile | EDMS</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/view-faculty.css">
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

                    <li class="nav-item active">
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
                        <a href="faculty-profile.php" class="back-link">
                            <i class="fas fa-arrow-left"></i> Back to Faculty List
                        </a>
                    </div>
                    <div class="header-actions">
                        <?php if ($user_role === 'dean' || $user_id == $faculty_id): ?>
                            <button class="btn-primary" onclick="window.location.href='edit-faculty.php?id=<?php echo $faculty_id; ?>'">
                                <i class="fas fa-edit"></i>
                                Edit Profile
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </header>

            <!-- Faculty Profile Content -->
            <div class="dashboard-content">
                <!-- Profile Header Card -->
                <div class="profile-header-card glass">
                    <div class="profile-header-content">
                        <div class="profile-avatar-large">
                            <?php
                            if (!empty($faculty['profile_image'])) {
                                echo '<img src="' . htmlspecialchars($faculty['profile_image']) . '" alt="' . htmlspecialchars($full_name) . '">';
                            } else {
                                echo strtoupper(substr($faculty['first_name'], 0, 1) . substr($faculty['last_name'], 0, 1));
                            }
                            ?>
                        </div>
                        <div class="profile-header-info">
                            <h1 class="profile-name"><?php echo htmlspecialchars($full_name); ?></h1>
                            <p class="profile-rank"><?php echo htmlspecialchars($academic_rank); ?></p>
                            <p class="profile-department">
                                <?php echo htmlspecialchars($faculty['department'] ?: 'College of Arts and Sciences'); ?>
                            </p>
                            <div class="profile-badges">
                                <span class="badge badge-<?php echo $employment_status == 'Active' ? 'success' : 'warning'; ?>">
                                    <i class="fas fa-circle"></i> <?php echo htmlspecialchars($employment_status); ?>
                                </span>
                                <span class="badge badge-info">
                                    <i class="fas fa-graduation-cap"></i> <?php echo ucfirst($faculty['role']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Details Grid -->
                <div class="profile-details-grid">
                    <!-- Contact Information -->
                    <div class="detail-card glass">
                        <div class="detail-card-header">
                            <i class="fas fa-address-card"></i>
                            <h2>Contact Information</h2>
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-item">
                                <i class="fas fa-envelope"></i>
                                <div class="detail-content">
                                    <label>Email Address</label>
                                    <p><?php echo htmlspecialchars($faculty['email']); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-phone"></i>
                                <div class="detail-content">
                                    <label>Phone Number</label>
                                    <p><?php echo htmlspecialchars($phone); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="detail-content">
                                    <label>Office Location</label>
                                    <p><?php echo htmlspecialchars($office_location); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-clock"></i>
                                <div class="detail-content">
                                    <label>Office Hours</label>
                                    <p><?php echo htmlspecialchars($office_hours); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Specializations -->
                    <div class="detail-card glass">
                        <div class="detail-card-header">
                            <i class="fas fa-star"></i>
                            <h2>Specializations</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($specializations)); ?></p>
                        </div>
                    </div>

                    <!-- Research Interests -->
                    <div class="detail-card glass">
                        <div class="detail-card-header">
                            <i class="fas fa-microscope"></i>
                            <h2>Research Interests</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($research_interests)); ?></p>
                        </div>
                    </div>

                    <!-- Educational Background -->
                    <div class="detail-card glass full-width">
                        <div class="detail-card-header">
                            <i class="fas fa-graduation-cap"></i>
                            <h2>Educational Background</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($educational_background)); ?></p>
                        </div>
                    </div>

                    <!-- Professional Experience -->
                    <div class="detail-card glass full-width">
                        <div class="detail-card-header">
                            <i class="fas fa-briefcase"></i>
                            <h2>Professional Experience</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($professional_experience)); ?></p>
                        </div>
                    </div>

                    <!-- Publications -->
                    <div class="detail-card glass full-width">
                        <div class="detail-card-header">
                            <i class="fas fa-book"></i>
                            <h2>Publications & Research</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($publications)); ?></p>
                        </div>
                    </div>

                    <!-- Awards & Recognition -->
                    <div class="detail-card glass">
                        <div class="detail-card-header">
                            <i class="fas fa-trophy"></i>
                            <h2>Awards & Recognition</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($awards)); ?></p>
                        </div>
                    </div>

                    <!-- Languages -->
                    <div class="detail-card glass">
                        <div class="detail-card-header">
                            <i class="fas fa-language"></i>
                            <h2>Languages</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($languages)); ?></p>
                        </div>
                    </div>

                    <!-- About -->
                    <div class="detail-card glass full-width">
                        <div class="detail-card-header">
                            <i class="fas fa-user-circle"></i>
                            <h2>About</h2>
                        </div>
                        <div class="detail-card-body">
                            <p class="detail-text"><?php echo nl2br(htmlspecialchars($about)); ?></p>
                        </div>
                    </div>

                    <!-- Employment Status Details -->
                    <div class="detail-card glass full-width">
                        <div class="detail-card-header">
                            <i class="fas fa-id-card"></i>
                            <h2>Employment Information</h2>
                        </div>
                        <div class="detail-card-body">
                            <div class="detail-item">
                                <i class="fas fa-building"></i>
                                <div class="detail-content">
                                    <label>College/Department</label>
                                    <p><?php echo htmlspecialchars($faculty['department'] ?: 'College of Arts and Sciences'); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-user-tag"></i>
                                <div class="detail-content">
                                    <label>Academic Rank</label>
                                    <p><?php echo htmlspecialchars($academic_rank); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-briefcase"></i>
                                <div class="detail-content">
                                    <label>Employment Status</label>
                                    <p><?php echo htmlspecialchars($employment_status); ?></p>
                                </div>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <div class="detail-content">
                                    <label>Course Specialization</label>
                                    <p><?php echo htmlspecialchars($faculty['course'] ?: 'General'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
</body>
</html>
