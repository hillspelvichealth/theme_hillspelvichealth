<?php
/**
 * Analytics and Tracking Functions for Hills Pelvic Health
 *
 * @package Hills_Pelvic_Health
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add Google Analytics 4 tracking code
 * Replace G-XXXXXXXXXX with your actual GA4 measurement ID
 */
function hph_add_google_analytics() {
    // Only load on frontend, not admin
    if (is_admin()) {
        return;
    }

    // Get GA4 ID from theme customizer or use placeholder
    $ga4_id = get_theme_mod('hph_ga4_id', '');

    // If no ID set, don't output anything
    if (empty($ga4_id)) {
        echo '<!-- Google Analytics: Add your GA4 ID in Appearance > Customize > Analytics -->' . "\n";
        return;
    }
    ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr($ga4_id); ?>"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?php echo esc_attr($ga4_id); ?>', {
            'anonymize_ip': true,
            'cookie_flags': 'SameSite=None;Secure'
        });

        // Track booking button clicks
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('a[href*="healthengine"], a[href*="#book"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    gtag('event', 'booking_click', {
                        'event_category': 'engagement',
                        'event_label': this.textContent.trim(),
                        'transport_type': 'beacon'
                    });
                });
            });
        });
    </script>
    <?php
}
add_action('wp_head', 'hph_add_google_analytics', 0);

/**
 * Add customizer setting for GA4 ID
 */
function hph_analytics_customizer($wp_customize) {
    // Add Analytics section
    $wp_customize->add_section('hph_analytics', array(
        'title' => __('Analytics', 'hills-pelvic-health'),
        'priority' => 160,
    ));

    // GA4 Measurement ID
    $wp_customize->add_setting('hph_ga4_id', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('hph_ga4_id', array(
        'label' => __('Google Analytics 4 Measurement ID', 'hills-pelvic-health'),
        'description' => __('Enter your GA4 Measurement ID (e.g., G-XXXXXXXXXX)', 'hills-pelvic-health'),
        'section' => 'hph_analytics',
        'type' => 'text',
    ));
}
add_action('customize_register', 'hph_analytics_customizer');

/**
 * Conversion tracking for form submissions
 */
function hph_track_form_submission() {
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Track contact form submissions
            var contactForm = document.querySelector('.hph-contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', function() {
                    if (typeof gtag === 'function') {
                        gtag('event', 'form_submission', {
                            'event_category': 'engagement',
                            'event_label': 'Contact Form'
                        });
                    }
                });
            }
        });
    </script>
    <?php
}
add_action('wp_footer', 'hph_track_form_submission');
