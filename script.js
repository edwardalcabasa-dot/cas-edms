// script.js

let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-slide');
const indicators = document.querySelectorAll('.indicator');

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.remove('active');
        indicators[i].classList.remove('active');
    });
    
    slides[index].classList.add('active');
    indicators[index].classList.add('active');
    currentSlide = index;
}

function goToSlide(index) {
    showSlide(index);
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
}

// Auto-advance carousel every 5 seconds
setInterval(nextSlide, 5000);

// Form validation
const loginForm = document.getElementById('loginForm');
loginForm.addEventListener('submit', function(e) {
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    
    let isValid = true;

    // Reset errors
    email.classList.remove('error');
    password.classList.remove('error');
    emailError.style.display = 'none';
    passwordError.style.display = 'none';

    // Validate email domain
    if (!email.value.endsWith('@ssu.edu.ph')) {
        email.classList.add('error');
        emailError.style.display = 'block';
        isValid = false;
        e.preventDefault();
    }

    // Validate password
    if (password.value.length === 0) {
        password.classList.add('error');
        passwordError.style.display = 'block';
        isValid = false;
        e.preventDefault();
    }

    if (!isValid) {
        e.preventDefault();
    }
});

function handleGoogleLogin() {
    window.location.href = 'google_auth.php';
}