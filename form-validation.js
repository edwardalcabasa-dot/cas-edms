/**
 * EDMS Form Validation
 * Client-side validation for login form
 */

(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        initFormValidation();
        initPasswordToggle();
        initGoogleSignIn();
    });

    function initFormValidation() {
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');

        if (!form) return;

        // Real-time validation
        emailInput.addEventListener('blur', function() {
            validateEmail(emailInput, emailError);
        });

        emailInput.addEventListener('input', function() {
            clearError(emailInput, emailError);
        });

        passwordInput.addEventListener('blur', function() {
            validatePassword(passwordInput, passwordError);
        });

        passwordInput.addEventListener('input', function() {
            clearError(passwordInput, passwordError);
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const isEmailValid = validateEmail(emailInput, emailError);
            const isPasswordValid = validatePassword(passwordInput, passwordError);

            if (isEmailValid && isPasswordValid) {
                // Submit the form
                form.submit();
            }
        });
    }

    function validateEmail(input, errorElement) {
        const email = input.value.trim();
        const ssuEmailPattern = /^[a-zA-Z0-9._%+-]+@ssu\.edu\.ph$/;

        if (email === '') {
            showError(input, errorElement, 'Email address is required');
            return false;
        }

        if (!ssuEmailPattern.test(email)) {
            showError(input, errorElement, 'Please use a valid SSU email address (@ssu.edu.ph)');
            return false;
        }

        clearError(input, errorElement);
        return true;
    }

    function validatePassword(input, errorElement) {
        const password = input.value;

        if (password === '') {
            showError(input, errorElement, 'Password is required');
            return false;
        }

        if (password.length < 6) {
            showError(input, errorElement, 'Password must be at least 6 characters');
            return false;
        }

        clearError(input, errorElement);
        return true;
    }

    function showError(input, errorElement, message) {
        if (errorElement) {
            errorElement.textContent = message;
        }
        input.style.borderColor = '#EF4444';
    }

    function clearError(input, errorElement) {
        if (errorElement) {
            errorElement.textContent = '';
        }
        input.style.borderColor = '#E5E7EB';
    }

    function initPasswordToggle() {
        const toggleButton = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (!toggleButton || !passwordInput) return;

        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle icon (you can update the SVG if needed)
            if (type === 'text') {
                toggleButton.innerHTML = `
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <line x1="1" y1="1" x2="23" y2="23" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                `;
            } else {
                toggleButton.innerHTML = `
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                `;
            }
        });
    }

    function initGoogleSignIn() {
        const googleButton = document.getElementById('googleSignIn');

        if (!googleButton) return;

        googleButton.addEventListener('click', function() {
            // Placeholder for Google OAuth integration
            console.log('Google Sign-In clicked');
            showMessage('Google Sign-In will be configured with OAuth 2.0', 'info');
        });
    }

    function showMessage(message, type) {
        const messageDiv = document.getElementById('formMessage');
        if (!messageDiv) return;

        messageDiv.textContent = message;
        messageDiv.className = 'form-message ' + type;
        messageDiv.classList.remove('hidden');

        setTimeout(function() {
            messageDiv.classList.add('hidden');
        }, 4000);
    }

    // Check for URL parameters (error messages from server)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('error')) {
        showMessage('Invalid credentials. Please try again.', 'error');
    }

})();