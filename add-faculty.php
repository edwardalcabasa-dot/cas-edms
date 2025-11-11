<?php
require_once 'config.php';
require_once 'includes/auth_check.php';

// Only dean can add faculty
if ($user_role !== 'dean') {
    $_SESSION['error'] = 'Access denied. Only the Dean can add faculty members.';
    header('Location: faculty-profile.php');
    exit();
}

// Get all departments for dropdown
$departments_result = $conn->query("SELECT DISTINCT department FROM users WHERE department IS NOT NULL AND department != ''");
$departments = [];
if ($departments_result) {
    while ($row = $departments_result->fetch_assoc()) {
        $departments[] = $row['department'];
    }
}

// Add default if none exists
if (empty($departments)) {
    $departments = ['College of Arts and Sciences'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Faculty - EDMS | College of Arts and Sciences</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="assets/css/toast.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .form-header h2 {
            font-size: 24px;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #666;
            font-size: 14px;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section-title {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title i {
            color: #8b7355;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-row.single {
            grid-template-columns: 1fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 500;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-group label .required {
            color: #e74c3c;
            margin-left: 4px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8b7355;
            box-shadow: 0 0 0 3px rgba(139, 115, 85, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group small {
            color: #666;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b7355, #a08968);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6d5a43, #8b7355);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 115, 85, 0.3);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        .btn-secondary:hover {
            background: #d0d0d0;
        }

        .password-hint {
            background: #f8f9fa;
            border-left: 4px solid #8b7355;
            padding: 15px;
            border-radius: 6px;
            margin-top: 10px;
        }

        .password-hint h4 {
            font-size: 14px;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .password-hint ul {
            margin: 0;
            padding-left: 20px;
            font-size: 13px;
            color: #666;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <script src="assets/js/toast.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        <?php
        if (isset($_SESSION['error'])) {
            echo "Toast.error('" . addslashes($_SESSION['error']) . "');";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "Toast.success('" . addslashes($_SESSION['success']) . "');";
            unset($_SESSION['success']);
        }
        ?>
    });
    </script>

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
                        <h1><i class="fas fa-user-plus"></i> Add New Faculty Member</h1>
                        <p>Create a new faculty account for the College of Arts and Sciences</p>
                    </div>
                    <div class="header-actions">
                        <a href="faculty-profile.php" class="btn-secondary" style="text-decoration: none; padding: 10px 20px; border-radius: 6px; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-arrow-left"></i>
                            Back to Faculty List
                        </a>
                    </div>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="form-container">
                    <form class="form-card" method="POST" action="process-add-faculty.php" id="addFacultyForm" enctype="multipart/form-data">
                        <div class="form-header">
                            <h2>Faculty Profile Information</h2>
                            <p>Please fill in all required fields marked with <span style="color: #e74c3c;">*</span>. Account creation will be handled separately in System Settings.</p>
                        </div>

                        <!-- Personal Information -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-user"></i>
                                Personal Information
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">First Name <span class="required">*</span></label>
                                    <input type="text" id="first_name" name="first_name" required>
                                </div>

                                <div class="form-group">
                                    <label for="last_name">Last Name <span class="required">*</span></label>
                                    <input type="text" id="last_name" name="last_name" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="middle_name">Middle Name</label>
                                    <input type="text" id="middle_name" name="middle_name">
                                    <small>Optional</small>
                                </div>

                                <div class="form-group">
                                    <label for="employee_id">Employee ID</label>
                                    <input type="text" id="employee_id" name="employee_id">
                                    <small>Optional - Unique identifier</small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">SSU Email Address <span class="required">*</span></label>
                                    <input type="email" id="email" name="email" pattern=".*@ssu\.edu\.ph$" required>
                                    <small>Must be a valid @ssu.edu.ph email address</small>
                                </div>

                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" pattern="[0-9]{10,11}">
                                    <small>Optional - 10 or 11 digits</small>
                                </div>
                            </div>

                            <div class="form-row single">
                                <div class="form-group">
                                    <label for="profile_photo">Profile Photo</label>
                                    <input type="file" id="profile_photo" name="profile_photo" accept="image/*">
                                    <small>Upload a professional profile picture (JPG, PNG)</small>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-graduation-cap"></i>
                                Academic Information
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="department">Department <span class="required">*</span></label>
                                    <select id="department" name="department" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?php echo htmlspecialchars($dept); ?>"><?php echo htmlspecialchars($dept); ?></option>
                                        <?php endforeach; ?>
                                        <option value="other">Other (Specify below)</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="position">Position/Rank <span class="required">*</span></label>
                                    <select id="position" name="position" required>
                                        <option value="">Select Position</option>
                                        <option value="Professor">Professor</option>
                                        <option value="Associate Professor">Associate Professor</option>
                                        <option value="Assistant Professor">Assistant Professor</option>
                                        <option value="Instructor">Instructor</option>
                                        <option value="Lecturer">Lecturer</option>
                                        <option value="Part-time Faculty">Part-time Faculty</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="area_specialization">Area of Specialization <span class="required">*</span></label>
                                    <input type="text" id="area_specialization" name="area_specialization" placeholder="e.g., Computer Science, Psychology" required>
                                    <small>Primary teaching or research area</small>
                                </div>

                                <div class="form-group">
                                    <label for="course">Course Assignment</label>
                                    <select id="course" name="course">
                                        <option value="">Select Course</option>
                                        <option value="BS in Information System">BS in Information System</option>
                                        <option value="BS in Information Technology">BS in Information Technology</option>
                                        <option value="BS in Psychology">BS in Psychology</option>
                                        <option value="BS in Statistics">BS in Statistics</option>
                                        <option value="General Education">General Education</option>
                                        <option value="Multiple Courses">Multiple Courses</option>
                                    </select>
                                    <small>Primary course assignment</small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="years_experience">Years of Experience <span class="required">*</span></label>
                                    <input type="number" id="years_experience" name="years_experience" min="0" max="50" required>
                                    <small>Total years in teaching</small>
                                </div>

                                <div class="form-group">
                                    <label for="teaching_experience_ssu">Teaching Experience (SSU) <span class="required">*</span></label>
                                    <input type="number" id="teaching_experience_ssu" name="teaching_experience_ssu" min="0" max="50" required>
                                    <small>Years at Samar State University</small>
                                </div>
                            </div>
                        </div>

                        <!-- Educational Attainment -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-university"></i>
                                Educational Attainment
                            </div>

                            <div class="form-row single">
                                <div class="form-group">
                                    <label for="bachelors_degree">Bachelor's Degree (BS) <span class="required">*</span></label>
                                    <input type="text" id="bachelors_degree" name="bachelors_degree" placeholder="e.g., BS Computer Science, University of the Philippines" required>
                                    <small>Degree and institution</small>
                                </div>
                            </div>

                            <div class="form-row single">
                                <div class="form-group">
                                    <label for="masters_degree">Master's Degree (MS)</label>
                                    <input type="text" id="masters_degree" name="masters_degree" placeholder="e.g., MS Information Technology, Ateneo de Manila University">
                                    <small>Optional - Degree and institution</small>
                                </div>
                            </div>

                            <div class="form-row single">
                                <div class="form-group">
                                    <label for="doctoral_degree">Doctoral Degree (DR)</label>
                                    <input type="text" id="doctoral_degree" name="doctoral_degree" placeholder="e.g., PhD Computer Science, De La Salle University">
                                    <small>Optional - Degree and institution</small>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Licenses & Certifications -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-certificate"></i>
                                Professional Licenses & Certifications
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="license_type">License Type</label>
                                    <select id="license_type" name="license_type">
                                        <option value="">Select License Type</option>
                                        <option value="Professional Teacher (LPT)">Professional Teacher (LPT)</option>
                                        <option value="Professional Engineer">Professional Engineer</option>
                                        <option value="Registered Psychologist">Registered Psychologist</option>
                                        <option value="Registered Guidance Counselor">Registered Guidance Counselor</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <small>Professional license held</small>
                                </div>

                                <div class="form-group">
                                    <label for="license_expiration">License Expiration Date</label>
                                    <input type="date" id="license_expiration" name="license_expiration">
                                    <small>When the license expires</small>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="professional_license">Professional License (Upload File)</label>
                                    <input type="file" id="professional_license" name="professional_license" accept=".pdf,.jpg,.png">
                                    <small>Upload license document (PDF, JPG, PNG)</small>
                                </div>

                                <div class="form-group">
                                    <label for="other_certifications">Other Certifications (Upload Files)</label>
                                    <input type="file" id="other_certifications" name="other_certifications[]" accept=".pdf,.jpg,.png" multiple>
                                    <small>Upload multiple certification files</small>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Description -->
                        <div class="form-section">
                            <div class="form-section-title">
                                <i class="fas fa-pen"></i>
                                Professional Description
                            </div>

                            <div class="form-row single">
                                <div class="form-group">
                                    <label for="professional_bio">Professional Bio</label>
                                    <textarea id="professional_bio" name="professional_bio" rows="5" placeholder="Brief professional biography, research interests, achievements, etc."></textarea>
                                    <small>Optional - Brief description of professional background and interests</small>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='faculty-profile.php'">
                                <i class="fas fa-times"></i>
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-user-plus"></i>
                                Add Faculty Member
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/dashboard.js"></script>
    <script>
        // Form validation
        document.getElementById('addFacultyForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;

            // Validate SSU email
            if (!email.endsWith('@ssu.edu.ph')) {
                e.preventDefault();
                Toast.error('Email must be a valid @ssu.edu.ph address', 'Invalid Email');
                return false;
            }

            // Validate SSU teaching experience doesn't exceed total experience
            const totalExp = parseInt(document.getElementById('years_experience').value);
            const ssuExp = parseInt(document.getElementById('teaching_experience_ssu').value);

            if (ssuExp > totalExp) {
                e.preventDefault();
                Toast.error('SSU teaching experience cannot exceed total years of experience', 'Invalid Experience');
                return false;
            }
        });
    </script>
</body>
</html>
