/**
 * Football Agent Sierra Leone Website by Moore - Scroll Animations
 * Enhanced user experience with smooth scroll animations
 */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize scroll animations
    initScrollAnimations();
    
    // Initialize smooth scrolling for navigation links
    initSmoothScrolling();
    
    // Initialize form interactions
    initFormInteractions();
    
    // Initialize mobile menu (if needed)
    initMobileMenu();

    // Initialize auth handlers
    initAuthHandlers();

    // Initialize users table
    initUsersTable();

    // Auth modal removed; using dedicated pages now
});

/**
 * Initialize scroll-triggered animations
 */
function initScrollAnimations() {
    // Create intersection observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
                
                // Add staggered animation for grid items
                if (entry.target.classList.contains('news-grid') || 
                    entry.target.classList.contains('match-grid') || 
                    entry.target.classList.contains('player-grid') ||
                    entry.target.classList.contains('achievements-grid') ||
                    entry.target.classList.contains('values-grid') ||
                    entry.target.classList.contains('contact-grid') ||
                    entry.target.classList.contains('hours-grid')) {
                    
                    const children = entry.target.children;
                    Array.from(children).forEach((child, index) => {
                        setTimeout(() => {
                            child.classList.add('animate');
                        }, index * 100);
                    });
                }
            }
        });
    }, observerOptions);

    // Observe elements for scroll animations
    const animatedElements = document.querySelectorAll(`
        .news-card,
        .match-card,
        .player-card,
        .achievement-card,
        .value-card,
        .contact-card,
        .hours-card,
        .timeline-item,
        .section-title,
        .section-subtitle,
        .hero-text,
        .stadium-content,
        .form-info,
        .contact-form
    `);

    animatedElements.forEach(el => {
        // Add initial animation classes
        if (el.classList.contains('news-card') || 
            el.classList.contains('match-card') || 
            el.classList.contains('player-card') ||
            el.classList.contains('achievement-card') ||
            el.classList.contains('value-card') ||
            el.classList.contains('contact-card') ||
            el.classList.contains('hours-card')) {
            el.classList.add('scroll-animate');
        } else if (el.classList.contains('timeline-item')) {
            el.classList.add('scroll-animate');
        } else if (el.classList.contains('stadium-content')) {
            el.classList.add('fade-in-left');
        } else if (el.classList.contains('form-info')) {
            el.classList.add('fade-in-right');
        } else if (el.classList.contains('contact-form')) {
            el.classList.add('scale-in');
        } else {
            el.classList.add('scroll-animate');
        }
        
        observer.observe(el);
    });
}

/**
 * Initialize smooth scrolling for navigation links
 */
function initSmoothScrolling() {
    const navLinks = document.querySelectorAll('a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Only handle internal page links
            if (href.startsWith('#') && href.length > 1) {
                e.preventDefault();
                
                const targetId = href.substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
}

/**
 * Initialize form interactions
 */
function initFormInteractions() {
    const contactForm = document.querySelector('.contact-form');
    
    if (contactForm && contactForm.action && contactForm.action.includes('send.php')) {
        // Only add visual feedback, let the form submit naturally to PHP
        contactForm.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                const originalText = submitButton.textContent;
                submitButton.textContent = 'Sending...';
                submitButton.disabled = true;
                // Form will submit normally to send.php
            }
        });
        
        // Add real-time validation
        const formInputs = contactForm.querySelectorAll('input, textarea, select');
        formInputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    }
}

/**
 * Show form submission feedback
 */
function showFormSubmission() {
    const submitButton = document.querySelector('.contact-form button[type="submit"]');
    const originalText = submitButton.textContent;
    
    // Show loading state
    submitButton.textContent = 'Sending...';
    submitButton.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        submitButton.textContent = 'Message Sent!';
        submitButton.style.backgroundColor = '#10b981';
        
        // Reset form
        document.querySelector('.contact-form').reset();
        
        // Reset button after 3 seconds
        setTimeout(() => {
            submitButton.textContent = originalText;
            submitButton.disabled = false;
            submitButton.style.backgroundColor = '';
        }, 3000);
    }, 1500);
}

/**
 * Validate form field
 */
function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.name;
    let isValid = true;
    let errorMessage = '';
    
    // Required field validation
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = `${fieldName} is required`;
    }
    
    // Email validation
    if (fieldName === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    }
    
    // Phone validation
    if (fieldName === 'phone' && value) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        if (!phoneRegex.test(value.replace(/\s/g, ''))) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number';
        }
    }
    
    // Show/hide error
    if (!isValid) {
        showFieldError(field, errorMessage);
    } else {
        clearFieldError(field);
    }
    
    return isValid;
}

/**
 * Show field error
 */
function showFieldError(field, message) {
    clearFieldError(field);
    
    field.style.borderColor = '#ef4444';
    
    const errorElement = document.createElement('div');
    errorElement.className = 'field-error';
    errorElement.textContent = message;
    errorElement.style.color = '#ef4444';
    errorElement.style.fontSize = '0.75rem';
    errorElement.style.marginTop = '0.25rem';
    
    field.parentNode.appendChild(errorElement);
}

/**
 * Clear field error
 */
function clearFieldError(field) {
    field.style.borderColor = '';
    
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

/**
 * Initialize mobile menu (placeholder for future enhancement)
 */
function initMobileMenu() {
    // This can be expanded for mobile menu functionality
    console.log('Mobile menu initialized');
}

/**
 * Add parallax effect to hero sections
 */
function initParallaxEffect() {
    const heroSections = document.querySelectorAll('.hero-section');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        
        heroSections.forEach(hero => {
            const rate = scrolled * -0.5;
            hero.style.transform = `translateY(${rate}px)`;
        });
    });
}

/**
 * Add typing animation to hero titles
 */
function initTypingAnimation() {
    const heroTitles = document.querySelectorAll('.hero-title');
    
    heroTitles.forEach(title => {
        const text = title.textContent;
        title.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < text.length) {
                title.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        };
        
        // Start typing animation after a short delay
        setTimeout(typeWriter, 500);
    });
}

/**
 * Add hover effects to cards
 */
function initCardHoverEffects() {
    const cards = document.querySelectorAll('.news-card, .match-card, .player-card, .achievement-card, .value-card, .contact-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
}

/**
 * Add loading animation for images
 */
function initImageLoading() {
    const images = document.querySelectorAll('img');
    
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.style.opacity = '1';
            this.style.transform = 'scale(1)';
        });
        
        // Set initial state
        img.style.opacity = '0';
        img.style.transform = 'scale(0.95)';
        img.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    });
}

// Initialize additional effects
document.addEventListener('DOMContentLoaded', function() {
    initParallaxEffect();
    initTypingAnimation();
    initCardHoverEffects();
    initImageLoading();
});

/**
 * Utility function to debounce scroll events
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Add scroll progress indicator
 */
function initScrollProgress() {
    const progressBar = document.createElement('div');
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(90deg, var(--color-accent, #2EBB4E), var(--color-primary, #1D7ED8));
        z-index: 9999;
        transition: width 0.1s ease;
    `;
    document.body.appendChild(progressBar);
    
    const updateProgress = debounce(() => {
        const scrollTop = window.pageYOffset;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        progressBar.style.width = scrollPercent + '%';
    }, 10);
    
    window.addEventListener('scroll', updateProgress);
}

// Initialize scroll progress
document.addEventListener('DOMContentLoaded', initScrollProgress);

/**
 * API endpoints (to be served by PHP/XAMPP later)
 */
const API_ENDPOINTS = {
    register: 'register.php',
    login: 'login.php',
    users: 'users.php'
};

/**
 * Bind Register/Login forms for future PHP backend
 */
function initAuthHandlers() {
    const registerForms = document.querySelectorAll('#register-form');
    const loginForms = document.querySelectorAll('#login-form');

    registerForms.forEach((registerForm) => {
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const payload = Object.fromEntries(new FormData(registerForm));
            try {
                const res = await fetch(API_ENDPOINTS.register, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams(payload)
                });
                if (res.ok) {
                    window.location.href = 'login.php?registered=1';
                } else {
                    alert('Registration failed.');
                }
            } catch (err) {
                alert('Registration failed.');
            }
        });
    });

    loginForms.forEach((loginForm) => {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const payload = Object.fromEntries(new FormData(loginForm));
            try {
                const res = await fetch(API_ENDPOINTS.login, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams(payload)
                });
                if (res.redirected) {
                    window.location = res.url;
                    return;
                }
                if (!res.ok) throw new Error('Invalid');
            } catch (err) {
                alert('Login failed.');
            }
        });
    });
}

/**
 * Populate Users table (uses placeholder data now; PHP later)
 */
async function initUsersTable() {
    const table = document.getElementById('users-table');
    if (!table) return;

    try {
        const res = await fetch(API_ENDPOINTS.users);
        const data = await res.json();
        const tbody = table.querySelector('tbody');
        tbody.innerHTML = '';
        data.forEach((u) => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${u.userID || u.id}</td><td>${u.userName || u.name}</td><td>${u.email}</td><td>${u.role}</td>`;
            tbody.appendChild(tr);
        });
    } catch (err) {
        console.error('Failed to load users', err);
    }
}

