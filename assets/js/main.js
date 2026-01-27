/**
 * Hills Pelvic Health - Main JavaScript
 *
 * @package Hills_Pelvic_Health
 * @since 1.0.0
 */

(function () {
    'use strict';

    /**
     * DOM Ready
     */
    document.addEventListener('DOMContentLoaded', function () {
        initStickyHeader();
        initStickyCTA();
        initSmoothScroll();
        initAccessibilityEnhancements();
        initFAQAccordion();
    });

    /**
     * Sticky Header on Scroll
     */
    function initStickyHeader() {
        const header = document.querySelector('.wp-block-template-part[data-slug="header"]');
        if (!header) return;

        let lastScroll = 0;
        const scrollThreshold = 100;

        window.addEventListener('scroll', function () {
            const currentScroll = window.pageYOffset;

            if (currentScroll > scrollThreshold) {
                header.classList.add('is-sticky');
            } else {
                header.classList.remove('is-sticky');
            }

            lastScroll = currentScroll;
        }, { passive: true });
    }

    /**
     * Sticky CTA Button (Mobile)
     */
    function initStickyCTA() {
        // Create sticky CTA for mobile
        if (window.innerWidth >= 768) return;

        const stickyCTA = document.createElement('div');
        stickyCTA.className = 'hph-sticky-cta';
        stickyCTA.innerHTML = `
            <a href="${hphData?.bookingUrl || '#book'}" class="hph-sticky-cta__button" aria-label="Book an appointment">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                Book Now
            </a>
        `;

        document.body.appendChild(stickyCTA);

        // Show/hide based on scroll
        let lastScroll = 0;
        const showThreshold = 300;

        window.addEventListener('scroll', function () {
            const currentScroll = window.pageYOffset;

            if (currentScroll > showThreshold) {
                stickyCTA.classList.add('is-visible');
            } else {
                stickyCTA.classList.remove('is-visible');
            }

            lastScroll = currentScroll;
        }, { passive: true });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');

                if (targetId === '#' || targetId === '#book') {
                    // Redirect to booking
                    if (targetId === '#book' && hphData?.bookingUrl) {
                        window.open(hphData.bookingUrl, '_blank', 'noopener,noreferrer');
                    }
                    return;
                }

                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    e.preventDefault();

                    const headerOffset = 100;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });

                    // Set focus for accessibility
                    targetElement.setAttribute('tabindex', '-1');
                    targetElement.focus({ preventScroll: true });
                }
            });
        });
    }

    /**
     * Accessibility Enhancements
     */
    function initAccessibilityEnhancements() {
        // Announce page changes for screen readers
        const mainContent = document.getElementById('main-content') || document.querySelector('main');
        if (mainContent) {
            mainContent.setAttribute('role', 'main');
            mainContent.setAttribute('aria-label', 'Main content');
        }

        // Ensure all external links have proper attributes
        document.querySelectorAll('a[target="_blank"]').forEach(function (link) {
            if (!link.getAttribute('rel')) {
                link.setAttribute('rel', 'noopener noreferrer');
            }

            // Add screen reader text for external links
            if (!link.querySelector('.screen-reader-text')) {
                const srText = document.createElement('span');
                srText.className = 'screen-reader-text';
                srText.textContent = ' (opens in new tab)';
                link.appendChild(srText);
            }
        });

        // Handle reduced motion preference
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.style.scrollBehavior = 'auto';
        }
    }

    /**
     * FAQ Accordion
     */
    function initFAQAccordion() {
        const faqItems = document.querySelectorAll('.hph-faq__item');

        faqItems.forEach(function (item) {
            const question = item.querySelector('.hph-faq__question');
            const answer = item.querySelector('.hph-faq__answer');

            if (!question || !answer) return;

            // Set initial ARIA states
            const answerId = 'faq-answer-' + Math.random().toString(36).substr(2, 9);
            answer.id = answerId;
            question.setAttribute('aria-expanded', 'false');
            question.setAttribute('aria-controls', answerId);
            answer.setAttribute('aria-hidden', 'true');
            answer.style.display = 'none';

            question.addEventListener('click', function () {
                const isExpanded = question.getAttribute('aria-expanded') === 'true';

                // Close all other items
                faqItems.forEach(function (otherItem) {
                    const otherQuestion = otherItem.querySelector('.hph-faq__question');
                    const otherAnswer = otherItem.querySelector('.hph-faq__answer');

                    if (otherQuestion && otherAnswer && otherQuestion !== question) {
                        otherQuestion.setAttribute('aria-expanded', 'false');
                        otherAnswer.setAttribute('aria-hidden', 'true');
                        otherAnswer.style.display = 'none';
                    }
                });

                // Toggle current item
                question.setAttribute('aria-expanded', !isExpanded);
                answer.setAttribute('aria-hidden', isExpanded);
                answer.style.display = isExpanded ? 'none' : 'block';
            });

            // Keyboard navigation
            question.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    question.click();
                }
            });
        });
    }

    /**
     * Track booking button clicks (for analytics)
     */
    window.hphTrackBooking = function (serviceName) {
        if (typeof gtag === 'function') {
            gtag('event', 'booking_click', {
                'event_category': 'engagement',
                'event_label': serviceName || 'General Booking',
                'value': 1
            });
        }
    };

})();
