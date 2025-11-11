<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDMS - Electronic Document Management System | College of Arts and Sciences</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="assets/css/toast.css">
</head>
<body>
    <script src="assets/js/toast.js"></script>
    <script>
    // Show toast notifications for login errors
    document.addEventListener('DOMContentLoaded', function() {
        <?php
        if (isset($_SESSION['error'])) {
            echo "Toast.error('" . addslashes($_SESSION['error']) . "', 'Login Failed');";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "Toast.success('" . addslashes($_SESSION['success']) . "');";
            unset($_SESSION['success']);
        }
        ?>
    });
    </script>
    <div class="login-container">
        <!-- Left Section: Carousel -->
        <div class="carousel-section">
            <div class="carousel-wrapper">
                <div class="carousel">
                    <!-- Slide 1: Introduction -->
                    <div class="carousel-slide active">
                        <div class="slide-content">
                            <div class="slide-icon">
                                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="15" y="10" width="50" height="60" rx="4" fill="#2C3E50" opacity="0.1"/>
                                    <rect x="20" y="20" width="40" height="4" rx="2" fill="#2C3E50" opacity="0.3"/>
                                    <rect x="20" y="30" width="35" height="3" rx="1.5" fill="#2C3E50" opacity="0.3"/>
                                    <rect x="20" y="38" width="30" height="3" rx="1.5" fill="#2C3E50" opacity="0.3"/>
                                    <rect x="20" y="46" width="38" height="3" rx="1.5" fill="#2C3E50" opacity="0.3"/>
                                    <rect x="20" y="54" width="32" height="3" rx="1.5" fill="#2C3E50" opacity="0.3"/>
                                </svg>
                            </div>
                            <h2>Centralized Document Management</h2>
                            <p>Organize and secure all faculty documents in one unified system with semester-based repository organization.</p>
                        </div>
                    </div>

                    <!-- Slide 2: Features -->
                    <div class="carousel-slide">
                        <div class="slide-content">
                            <div class="slide-icon">
                                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="40" cy="40" r="28" stroke="#2C3E50" stroke-width="4" opacity="0.2"/>
                                    <path d="M40 20V40L50 50" stroke="#2C3E50" stroke-width="4" stroke-linecap="round" opacity="0.3"/>
                                    <rect x="48" y="15" width="12" height="8" rx="2" fill="#2C3E50" opacity="0.2"/>
                                </svg>
                            </div>
                            <h2>Role-Based Security</h2>
                            <p>Advanced access control ensures only authorized personnel can view and manage sensitive faculty records with complete audit trails.</p>
                        </div>
                    </div>

                    <!-- Slide 3: Compliance -->
                    <div class="carousel-slide">
                        <div class="slide-content">
                            <div class="slide-icon">
                                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="20" y="15" width="40" height="50" rx="4" stroke="#2C3E50" stroke-width="3" opacity="0.2"/>
                                    <path d="M30 35L36 41L50 27" stroke="#2C3E50" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" opacity="0.3"/>
                                    <rect x="28" y="48" width="24" height="3" rx="1.5" fill="#2C3E50" opacity="0.2"/>
                                    <rect x="28" y="55" width="18" height="3" rx="1.5" fill="#2C3E50" opacity="0.2"/>
                                </svg>
                            </div>
                            <h2>Compliance Dashboard</h2>
                            <p>Monitor requirements and track compliance status in real-time with comprehensive reporting and analytics.</p>
                        </div>
                    </div>
                </div>

                <!-- Carousel Controls -->
                <div class="carousel-controls">
                    <button class="carousel-dot active" data-slide="0"></button>
                    <button class="carousel-dot" data-slide="1"></button>
                    <button class="carousel-dot" data-slide="2"></button>
                </div>
            </div>
        </div>

        <!-- Right Section: Login Form -->
        <div class="form-section">
            <div class="form-wrapper">
                <div class="form-header">
                    <h1>EDMS Login</h1>
                    <p>College of Arts and Sciences</p>
                </div>

                <form id="loginForm" method="POST" action="process_login.php">
                    <!-- Email Input -->
                    <div class="form-group">
                        <label for="email">SSU Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <polyline points="22,6 12,13 2,6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="name@ssu.edu.ph"
                                required
                            >
                        </div>
                        <span class="error-message" id="emailError"></span>
                    </div>

                    <!-- Password Input -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper password-wrapper">
                            <span class="input-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                required
                            >
                            <button type="button" class="toggle-password" id="togglePassword">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                        <span class="error-message" id="passwordError"></span>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-actions">
                        <label class="checkbox-label">
                            <input type="checkbox" id="rememberMe" name="rememberMe">
                            <span>Remember me</span>
                        </label>
                        <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="btn-login">Continue to EDMS</button>

                    <!-- Divider -->
                    <div class="divider">
                        <span>Or continue with</span>
                    </div>

                    <!-- Google OAuth -->
                    <button type="button" class="btn-google" id="googleSignIn">
                        <svg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.6 10.23c0-.82-.1-1.42-.25-2.05H10v3.72h5.5c-.15.96-.74 2.31-2.04 3.22v2.45h3.16c1.89-1.73 2.98-4.3 2.98-7.34z" fill="#4285F4"/>
                            <path d="M13.46 15.13c-.83.59-1.96 1-3.46 1-2.64 0-4.88-1.74-5.68-4.15H1.07v2.52C2.72 17.75 6.09 20 10 20c2.7 0 4.96-.89 6.62-2.42l-3.16-2.45z" fill="#34A853"/>
                            <path d="M3.99 10c0-.69.12-1.35.32-1.97V5.51H1.07A9.973 9.973 0 000 10c0 1.61.39 3.14 1.07 4.49l3.24-2.52c-.2-.62-.32-1.28-.32-1.97z" fill="#FBBC05"/>
                            <path d="M10 3.88c1.88 0 3.13.81 3.85 1.48l2.84-2.76C14.96.99 12.7 0 10 0 6.09 0 2.72 2.25 1.07 5.51l3.24 2.52C5.12 5.62 7.36 3.88 10 3.88z" fill="#EA4335"/>
                        </svg>
                        Continue with Google
                    </button>

                    <!-- Sign Up Link -->
                    <p class="signup-link">
                        Don't have an account? <a href="#">Contact your administrator</a>
                    </p>
                </form>

                <!-- Error/Success Messages -->
                <div id="formMessage" class="form-message hidden"></div>
            </div>
        </div>
    </div>

    <script src="js/carousel.js"></script>
    <script src="js/form-validation.js"></script>

    <script>
    // Show error/success messages
    <?php
    session_start();
    if (isset($_SESSION['error'])) {
        echo "alert('❌ Error: " . addslashes($_SESSION['error']) . "');";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo "alert('✅ Success: " . addslashes($_SESSION['success']) . "');";
        unset($_SESSION['success']);
    }
    if (isset($_GET['error'])) {
        $errors = [
            'unauthorized' => 'Please login to access the dashboard',
            'session_expired' => 'Your session has expired. Please login again.',
            'invalid_credentials' => 'Invalid email or password'
        ];
        $errorMsg = isset($errors[$_GET['error']]) ? $errors[$_GET['error']] : 'An error occurred';
        echo "alert('❌ " . addslashes($errorMsg) . "');";
    }
    ?>
    </script>
</body>
</html>
