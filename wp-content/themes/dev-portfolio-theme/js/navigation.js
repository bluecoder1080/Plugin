/**
 * Navigation handling for mobile menu toggle.
 *
 * @package Dev_Portfolio_Theme
 * @since 1.0.0
 */
(function() {
    'use strict';

    /**
     * Initialize mobile navigation toggle.
     */
    function initNavigation() {
        const toggle = document.querySelector('.menu-toggle');
        const nav = document.querySelector('.main-navigation');

        if (!toggle || !nav) {
            return;
        }

        toggle.addEventListener('click', function() {
            nav.classList.toggle('toggled');
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', !expanded);
        });

        // Close menu when clicking outside.
        document.addEventListener('click', function(event) {
            if (!nav.contains(event.target) && !toggle.contains(event.target)) {
                nav.classList.remove('toggled');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close menu on escape key.
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && nav.classList.contains('toggled')) {
                nav.classList.remove('toggled');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });
    }

    /**
     * Initialize smooth scrolling for anchor links.
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') {
                    return;
                }

                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    /**
     * Initialize fade-in animations on scroll.
     */
    function initScrollAnimations() {
        const cards = document.querySelectorAll('.project-card');
        
        if (!cards.length || !('IntersectionObserver' in window)) {
            return;
        }

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        cards.forEach(function(card) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    }

    // Initialize on DOM ready.
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initNavigation();
            initSmoothScroll();
            initScrollAnimations();
        });
    } else {
        initNavigation();
        initSmoothScroll();
        initScrollAnimations();
    }
})();
