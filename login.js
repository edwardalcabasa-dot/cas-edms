/**
 * EDMS Login Page JavaScript
 * Handles carousel functionality and form validation
 */

// ============================================
// Carousel Functionality
// ============================================

class Carousel {
    constructor() {
        this.slides = document.querySelectorAll('.carousel-slide');
        this.dots = document.querySelectorAll('.dot');
        this.currentSlide = 0;
        this.autoPlayInterval = null;
        this.autoPlayDelay = 5000; // 5 seconds

        this.init();
    }

    init() {
        // Add click listeners to dots
        this.dots.forEach((dot, index) => {
            dot.addEventListener('click', () => this.goToSlide(index));
        });

        // Start autoplay
        this.startAutoPlay();

        // Pause on hover
        const leftPanel = document.querySelector('.left-panel');
        leftPanel.addEventListener('mouseenter', () => this.stopAutoPlay());
        leftPanel.addEventListener('mouseleave', () => this.startAutoPlay());
    }

    goToSlide(slideIndex) {
        // Remove active class from current slide and dot
        this.slides[this.currentSlide].classList.remove('active');
        this.dots[this.currentSlide].classList.remove('active');

        // Update current slide index
        this.currentSlide = slideIndex;

        // Add active class to new slide and dot
        this.slides[this.currentSlide].classList.add('active');
        this.dots[this.currentSlide].classList.add('active');
    }

    nextSlide() {
        const nextIndex = (this.currentSlide + 1) % this.slides.length;
        this.goToSlide(nextIndex);
    }

    startAutoPlay() {
        this.autoPlayInterval = setInterval(() => {
            this.nextSlide();
        }, this.autoPlayDelay);
    }

    stopAutoPlay() {
        if (this.autoPlayInterval) {
            clearInterval(this.autoPlayInterval);
            this.autoPlayInterval = null;
        }
    }
}

// ============================================
// Form Validation
// ============================================

class LoginFormValidator {
    constructor(formId) {
        this.form = document.getElementById(formId);
        this.emailInput = document.getElementById('email');
        this.passwordInput = document.getElementById('password');
        this.emailError = document.getElementById('emailError');
        this.passwordError = document.getElementById('passwordError');

        this.init();
    }

    init() {
        // Real-time validation on input
        this.emailInput.addEventListener('blur', () => this.validateEmail());
        this.passwordInput.addEventListener('blur', () => this.validatePassword());

        // Clear error on input
        this.emailInput.addEventListener('input', () => this.clearError('email'));
        this.passwordInput.addEventListener('input', () => this.clearError('password'));

        // Form submission
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }

    validateEmail() {
        const email = this.emailInput.value.trim();
        const emailPattern = /^[a-zA-Z0-9._%+-]+@ssu\.edu\.ph$/;

        if (email === '') {
            this.showError('email', 'Email address is required');
            return false;
        }

        if (!emailPattern.test(email)) {
            this.showError('email', 'Please use a valid SSU email (@ssu.edu.ph)');
            return false;
        }

        this.clearError('email');
        return true;
    }

    validatePassword() {
        const password = this.passwordInput.value;

        if (password === '') {
            this.showError('password', 'Password is required');
            return false;
        }

        if (password.length < 6) {
            this.showError('password', 'Password must be at least 6 characters');
            return false;
        }

        this.clearError('password');
        return true;
    }

    showError(field, message) {
        if (field === 'email') {
            this.emailError.textContent = message;
            this.emailInput.style.borderColor = '#dc3545';
        } else if (field === 'password') {
            this.passwordError.textContent = message;
            this.passwordInput.style.borderColor = '#dc3545';
        }
    }

    clearError(field) {
        if (field === 'email') {
            this.emailError.textContent = '';
            this.emailInput.style.borderColor = '#dee2e6';
        } else if (field === 'password') {
            this.passwordError.textContent = '';
            this.passwordInput.style.borderColor = '#dee2e6';
        }
    }

    handleSubmit(e) {
        e.preventDefault();

        const isEmailValid = this.validateEmail();
        const isPasswordValid = this.validatePassword();

        if (isEmailValid && isPasswordValid) {
            // Submit the form
            this.form.submit();
        }
    }
}

// ============================================
// Google Sign-In (Placeholder)
// ============================================

function initGoogleSignIn() {
    const googleBtn = document.querySelector('.btn-google');

    if (googleBtn) {
        googleBtn.addEventListener('click', () => {
            // Placeholder for Google Sign-In functionality
            // This would integrate with Google OAuth in production
            console.log('Google Sign-In clicked');
            alert('Google Sign-In will be configured with OAuth integration');
        });
    }
}

// ============================================
// Initialize on DOM Ready
// ============================================

document.addEventListener('DOMContentLoaded', () => {
    // Initialize carousel
    new Carousel();

    // Initialize form validation
    new LoginFormValidator('loginForm');

    // Initialize Google Sign-In
    initGoogleSignIn();

    // Add smooth transitions
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.3s ease-in-out';
        document.body.style.opacity = '1';
    }, 10);
});

// ============================================
// Utility Functions
// ============================================

// Prevent form resubmission on page refresh
if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
}