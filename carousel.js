/**
 * EDMS Carousel Functionality
 * Auto-rotating carousel with manual controls
 */

(function() {
    'use strict';

    let currentSlide = 0;
    let autoPlayTimer;
    const autoPlayInterval = 5000; // 5 seconds

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        initCarousel();
    });

    function initCarousel() {
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');

        if (!slides.length || !dots.length) return;

        // Add click event to dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                goToSlide(index);
                resetAutoPlay();
            });
        });

        // Start auto-play
        startAutoPlay();

        // Pause on hover
        const carouselSection = document.querySelector('.carousel-section');
        if (carouselSection) {
            carouselSection.addEventListener('mouseenter', stopAutoPlay);
            carouselSection.addEventListener('mouseleave', startAutoPlay);
        }
    }

    function goToSlide(slideIndex) {
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');

        // Remove active class from all
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Add active class to target
        slides[slideIndex].classList.add('active');
        dots[slideIndex].classList.add('active');

        currentSlide = slideIndex;
    }

    function nextSlide() {
        const slides = document.querySelectorAll('.carousel-slide');
        const nextIndex = (currentSlide + 1) % slides.length;
        goToSlide(nextIndex);
    }

    function startAutoPlay() {
        stopAutoPlay(); // Clear any existing timer
        autoPlayTimer = setInterval(nextSlide, autoPlayInterval);
    }

    function stopAutoPlay() {
        if (autoPlayTimer) {
            clearInterval(autoPlayTimer);
            autoPlayTimer = null;
        }
    }

    function resetAutoPlay() {
        stopAutoPlay();
        startAutoPlay();
    }

})();