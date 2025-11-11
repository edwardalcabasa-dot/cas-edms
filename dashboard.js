/**
 * EDMS Dashboard JavaScript
 * Handles interactive features: calendar, sidebar toggle, dropdowns
 */

(function() {
    'use strict';

    // ============================================
    // Sidebar Toggle
    // ============================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }

    // Close sidebar on outside click (mobile)
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        }
    });

    // ============================================
    // Dropdown Navigation
    // ============================================
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            const navItem = toggle.closest('.nav-item');
            navItem.classList.toggle('active');
        });
    });

    // ============================================
    // Calendar Generator
    // ============================================
    class Calendar {
        constructor(containerId) {
            this.container = document.getElementById(containerId);
            this.currentDate = new Date();
            this.today = new Date();

            // Sample events (in production, fetch from server)
            this.events = [
                new Date(2024, 10, 15), // Nov 15, 2024
                new Date(2024, 10, 20), // Nov 20, 2024
                new Date(2024, 10, 25), // Nov 25, 2024
            ];

            this.init();
        }

        init() {
            this.attachEventListeners();
            this.render();
        }

        attachEventListeners() {
            const prevBtn = document.getElementById('prevMonth');
            const nextBtn = document.getElementById('nextMonth');

            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    this.currentDate.setMonth(this.currentDate.getMonth() - 1);
                    this.render();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    this.currentDate.setMonth(this.currentDate.getMonth() + 1);
                    this.render();
                });
            }
        }

        render() {
            this.updateMonthDisplay();
            this.renderDays();
        }

        updateMonthDisplay() {
            const monthDisplay = document.getElementById('currentMonth');
            if (monthDisplay) {
                const options = { month: 'long', year: 'numeric' };
                monthDisplay.textContent = this.currentDate.toLocaleDateString('en-US', options);
            }
        }

        renderDays() {
            const daysContainer = document.getElementById('calendarDays');
            if (!daysContainer) return;

            daysContainer.innerHTML = '';

            const year = this.currentDate.getFullYear();
            const month = this.currentDate.getMonth();

            // First day of the month
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);

            // Get the day of week for first day (0 = Sunday)
            const firstDayOfWeek = firstDay.getDay();

            // Days in current month
            const daysInMonth = lastDay.getDate();

            // Days in previous month
            const prevMonth = new Date(year, month, 0);
            const daysInPrevMonth = prevMonth.getDate();

            // Fill in previous month's days
            for (let i = firstDayOfWeek - 1; i >= 0; i--) {
                const day = daysInPrevMonth - i;
                const dayElement = this.createDayElement(day, true);
                daysContainer.appendChild(dayElement);
            }

            // Fill in current month's days
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = this.createDayElement(day, false);

                // Check if this day is today
                if (this.isToday(year, month, day)) {
                    dayElement.classList.add('today');
                }

                // Check if this day has events
                if (this.hasEvent(year, month, day)) {
                    dayElement.classList.add('has-event');
                }

                daysContainer.appendChild(dayElement);
            }

            // Fill in next month's days to complete the grid
            const totalCells = daysContainer.children.length;
            const remainingCells = 42 - totalCells; // 6 rows × 7 days

            for (let day = 1; day <= remainingCells; day++) {
                const dayElement = this.createDayElement(day, true);
                daysContainer.appendChild(dayElement);
            }
        }

        createDayElement(day, isOtherMonth) {
            const dayElement = document.createElement('div');
            dayElement.className = 'calendar-day';
            dayElement.textContent = day;

            if (isOtherMonth) {
                dayElement.classList.add('other-month');
            }

            return dayElement;
        }

        isToday(year, month, day) {
            return (
                year === this.today.getFullYear() &&
                month === this.today.getMonth() &&
                day === this.today.getDate()
            );
        }

        hasEvent(year, month, day) {
            return this.events.some(event =>
                event.getFullYear() === year &&
                event.getMonth() === month &&
                event.getDate() === day
            );
        }
    }

    // Initialize Calendar
    if (document.getElementById('calendarDays')) {
        new Calendar('miniCalendar');
    }

    // ============================================
    // Notification System
    // ============================================
    const notificationBtn = document.getElementById('notificationBtn');

    if (notificationBtn) {
        notificationBtn.addEventListener('click', () => {
            // In production, this would open a notification panel
            alert('Notifications feature coming soon!');
        });
    }

    // ============================================
    // Compliance Filter
    // ============================================
    const semesterFilter = document.getElementById('semesterFilter');

    if (semesterFilter) {
        semesterFilter.addEventListener('change', (e) => {
            const selectedSemester = e.target.value;
            console.log('Filtering by semester:', selectedSemester);
            // In production, fetch and update compliance data based on selected semester
        });
    }

    // ============================================
    // Smooth Scroll Animation for Activities
    // ============================================
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe activity items
    document.querySelectorAll('.activity-item').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(item);
    });

    // ============================================
    // Real-time Clock (Optional)
    // ============================================
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        const clockElement = document.getElementById('currentTime');
        if (clockElement) {
            clockElement.textContent = timeString;
        }
    }

    // Update clock every second if clock element exists
    if (document.getElementById('currentTime')) {
        updateClock();
        setInterval(updateClock, 1000);
    }

    // ============================================
    // Progress Bar Animation
    // ============================================
    function animateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill');

        progressBars.forEach(bar => {
            const targetWidth = bar.style.width;
            bar.style.width = '0%';

            // Trigger animation after a short delay
            setTimeout(() => {
                bar.style.width = targetWidth;
            }, 100);
        });
    }

    // Animate progress bars when page loads
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', animateProgressBars);
    } else {
        animateProgressBars();
    }

    // ============================================
    // Stat Cards Counter Animation
    // ============================================
    function animateCounter(element, target, duration = 1000) {
        const start = 0;
        const increment = target / (duration / 16); // 60fps
        let current = start;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }

            // Format number with commas if needed
            const displayValue = Math.floor(current).toLocaleString();
            element.textContent = displayValue;
        }, 16);
    }

    // Animate stat values on page load
    document.querySelectorAll('.stat-value').forEach(statElement => {
        const originalText = statElement.textContent.trim();
        const numberMatch = originalText.match(/[\d,]+/);

        if (numberMatch) {
            const targetNumber = parseInt(numberMatch[0].replace(/,/g, ''));
            if (!isNaN(targetNumber)) {
                statElement.textContent = '0';

                // Use IntersectionObserver to trigger animation when visible
                const statObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            // Check if it's a percentage
                            if (originalText.includes('%')) {
                                animateCounter(statElement, targetNumber, 1500);
                                // Re-add the % sign after animation
                                setTimeout(() => {
                                    statElement.textContent = statElement.textContent + '%';
                                }, 1500);
                            } else {
                                animateCounter(statElement, targetNumber, 1500);
                            }
                            statObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });

                statObserver.observe(statElement);
            }
        }
    });

    // ============================================
    // Deadline Badge Dynamic Coloring
    // ============================================
    function updateDeadlineBadges() {
        const deadlineItems = document.querySelectorAll('.deadline-item');

        deadlineItems.forEach(item => {
            const badge = item.querySelector('.deadline-badge');
            if (!badge) return;

            const text = badge.textContent.toLowerCase();

            // Dynamic classification based on urgency
            if (text.includes('today') || text.includes('1 day')) {
                item.classList.add('urgent');
            } else if (text.includes('week') || text.match(/\d+ days/)) {
                const days = parseInt(text.match(/\d+/));
                if (days <= 3) {
                    item.classList.add('urgent');
                } else if (days <= 7) {
                    item.classList.add('warning');
                } else {
                    item.classList.add('normal');
                }
            }
        });
    }

    updateDeadlineBadges();

    // ============================================
    // Auto-refresh Dashboard Data (Optional)
    // ============================================
    function refreshDashboardData() {
        // In production, fetch updated data from server
        console.log('Refreshing dashboard data...');

        // Example: Fetch new activities, deadlines, etc.
        // fetch('/api/dashboard/refresh')
        //     .then(response => response.json())
        //     .then(data => updateDashboard(data))
        //     .catch(error => console.error('Error refreshing data:', error));
    }

    // Auto-refresh every 5 minutes (optional)
    // setInterval(refreshDashboardData, 5 * 60 * 1000);

    // ============================================
    // Keyboard Shortcuts
    // ============================================
    document.addEventListener('keydown', (e) => {
        // Toggle sidebar with Ctrl/Cmd + B
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            sidebar.classList.toggle('active');
        }

        // Focus search with Ctrl/Cmd + K
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            // Focus search input if exists
            const searchInput = document.querySelector('.search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });

    // ============================================
    // Tooltip Initialization (if using tooltips)
    // ============================================
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', (e) => {
            const tooltipText = e.target.getAttribute('data-tooltip');
            // Create and show tooltip
            // Implementation depends on your tooltip library
        });
    });

    // ============================================
    // Console Log for Development
    // ============================================
    console.log('✅ EDMS Dashboard initialized successfully');
    console.log('📊 Version: 1.0.0');
    console.log('🎯 Environment:', window.location.hostname);

})();
