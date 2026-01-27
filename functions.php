<?php
/**
 * Hills Pelvic Health Theme Functions
 *
 * @package Hills_Pelvic_Health
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

define('HPH_THEME_VERSION', '1.0.0');
define('HPH_THEME_DIR', get_stylesheet_directory());
define('HPH_THEME_URI', get_stylesheet_directory_uri());

/**
 * Enqueue Google Fonts
 */
function hph_enqueue_fonts() {
    $fonts_url = 'https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&family=Noto+Serif+Display:wght@400;500;600;700&display=swap';

    wp_enqueue_style(
        'hph-google-fonts',
        $fonts_url,
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'hph_enqueue_fonts');

/**
 * Enqueue theme scripts
 */
function hph_enqueue_scripts() {
    // Main theme script
    wp_enqueue_script(
        'hph-main',
        HPH_THEME_URI . '/assets/js/main.js',
        array(),
        HPH_THEME_VERSION,
        true
    );

    // Localize script with data
    wp_localize_script('hph-main', 'hphData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('hph_nonce'),
        'bookingUrl' => 'https://healthengine.com.au/book/hills-pelvic-health'
    ));
}
add_action('wp_enqueue_scripts', 'hph_enqueue_scripts');

/**
 * Add skip link for accessibility
 */
function hph_skip_link() {
    echo '<a class="skip-link screen-reader-text" href="#main-content">' . esc_html__('Skip to main content', 'hills-pelvic-health') . '</a>';
}
add_action('wp_body_open', 'hph_skip_link');

/**
 * Register block patterns
 */
function hph_register_block_patterns() {
    // Register pattern category
    register_block_pattern_category('hills-pelvic-health', array(
        'label' => __('Hills Pelvic Health', 'hills-pelvic-health')
    ));
}
add_action('init', 'hph_register_block_patterns');

/**
 * Add custom image sizes
 */
function hph_add_image_sizes() {
    add_image_size('hph-team-portrait', 400, 500, true);
    add_image_size('hph-hero', 1920, 800, true);
    add_image_size('hph-card', 600, 400, true);
}
add_action('after_setup_theme', 'hph_add_image_sizes');

/**
 * Add LocalBusiness schema markup
 */
function hph_add_schema_markup() {
    if (is_front_page()) {
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'MedicalBusiness',
            '@id' => 'https://hillspelvichealth.com.au/#organization',
            'name' => 'Hills Pelvic Health',
            'alternateName' => 'Hills Pelvic Health Physiotherapy',
            'description' => 'Specialist pelvic health physiotherapy services in Perth Hills. Expert care for bladder, bowel, pelvic floor, and postnatal concerns.',
            'url' => 'https://hillspelvichealth.com.au',
            'telephone' => '+61-8-XXXX-XXXX',
            'email' => 'info@hillspelvichealth.com.au',
            'address' => array(
                '@type' => 'PostalAddress',
                'addressLocality' => 'Perth',
                'addressRegion' => 'WA',
                'addressCountry' => 'AU'
            ),
            'geo' => array(
                '@type' => 'GeoCoordinates',
                'latitude' => '-31.9505',
                'longitude' => '115.8605'
            ),
            'priceRange' => '$$',
            'openingHoursSpecification' => array(
                array(
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
                    'opens' => '08:00',
                    'closes' => '18:00'
                )
            ),
            'medicalSpecialty' => array(
                'Physical Therapy',
                'Women\'s Health',
                'Pelvic Floor Rehabilitation'
            ),
            'availableService' => array(
                array(
                    '@type' => 'MedicalProcedure',
                    'name' => 'Pelvic Floor Assessment',
                    'procedureType' => 'http://schema.org/PhysicalExam'
                ),
                array(
                    '@type' => 'MedicalProcedure',
                    'name' => 'Postnatal Physiotherapy',
                    'procedureType' => 'http://schema.org/TherapeuticProcedure'
                ),
                array(
                    '@type' => 'MedicalProcedure',
                    'name' => 'Incontinence Treatment',
                    'procedureType' => 'http://schema.org/TherapeuticProcedure'
                )
            ),
            'parentOrganization' => array(
                '@type' => 'MedicalOrganization',
                'name' => 'Barnes & Co Physiotherapy & Wellness Clinic',
                'url' => 'https://www.barnesphysiotherapy.com.au'
            ),
            'sameAs' => array(
                'https://www.facebook.com/hillspelvichealth',
                'https://www.instagram.com/hillspelvichealth'
            ),
            'hasCredential' => array(
                array(
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'AHPRA Registration'
                )
            )
        );

        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}
add_action('wp_head', 'hph_add_schema_markup');

/**
 * Add meta tags for SEO
 */
function hph_add_meta_tags() {
    // Only add on front-end
    if (is_admin()) {
        return;
    }

    $description = 'Hills Pelvic Health offers expert pelvic health physiotherapy in Perth. Specialising in bladder, bowel, pelvic floor, pregnancy and postnatal care. Medicare rebates available.';

    if (is_front_page()) {
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
        echo '<meta name="keywords" content="pelvic health physio Perth, pelvic floor physiotherapy, postnatal physiotherapy Perth, incontinence treatment, women\'s health physio">' . "\n";
    }

    // Open Graph
    echo '<meta property="og:locale" content="en_AU">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="Hills Pelvic Health">' . "\n";

    // Twitter Card
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action('wp_head', 'hph_add_meta_tags', 1);

/**
 * Custom excerpt length
 */
function hph_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'hph_excerpt_length');

/**
 * Remove WordPress version for security
 */
remove_action('wp_head', 'wp_generator');

/**
 * Add theme support
 */
function hph_theme_setup() {
    // Add support for block styles
    add_theme_support('wp-block-styles');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true
    ));

    // Add support for title tag
    add_theme_support('title-tag');

    // Add support for post thumbnails
    add_theme_support('post-thumbnails');

    // Add HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
}
add_action('after_setup_theme', 'hph_theme_setup');

/**
 * Register navigation menus
 */
function hph_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'hills-pelvic-health'),
        'footer' => __('Footer Menu', 'hills-pelvic-health'),
        'services' => __('Services Menu', 'hills-pelvic-health')
    ));
}
add_action('init', 'hph_register_menus');

/**
 * Shortcode for HealthEngine booking button
 */
function hph_booking_button_shortcode($atts) {
    $atts = shortcode_atts(array(
        'text' => 'Book Now',
        'class' => 'hph-button--primary',
        'service' => ''
    ), $atts);

    $booking_url = 'https://healthengine.com.au/book/hills-pelvic-health';

    if (!empty($atts['service'])) {
        $booking_url .= '?service=' . esc_attr($atts['service']);
    }

    return sprintf(
        '<a href="%s" class="hph-button %s" target="_blank" rel="noopener noreferrer">%s</a>',
        esc_url($booking_url),
        esc_attr($atts['class']),
        esc_html($atts['text'])
    );
}
add_shortcode('hph_booking', 'hph_booking_button_shortcode');

/**
 * Add accessibility improvements
 */
function hph_accessibility_improvements() {
    // Ensure all images have alt text warning in admin
    add_filter('attachment_fields_to_edit', function($form_fields, $post) {
        if (empty($post->post_excerpt)) {
            $form_fields['post_excerpt']['label'] .= ' <span style="color: red;">(Required for accessibility)</span>';
        }
        return $form_fields;
    }, 10, 2);
}
add_action('admin_init', 'hph_accessibility_improvements');

/**
 * Custom body classes
 */
function hph_body_classes($classes) {
    $classes[] = 'hph-theme';

    if (is_front_page()) {
        $classes[] = 'hph-home';
    }

    return $classes;
}
add_filter('body_class', 'hph_body_classes');

/**
 * Defer non-critical JavaScript
 */
function hph_defer_scripts($tag, $handle, $src) {
    $defer_scripts = array('hph-main');

    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }

    return $tag;
}
add_filter('script_loader_tag', 'hph_defer_scripts', 10, 3);

/**
 * Include additional theme files
 */
require_once HPH_THEME_DIR . '/inc/seo.php';
require_once HPH_THEME_DIR . '/inc/analytics.php';
