<?php
/**
 * SEO and AI-visibility functions for Hills Pelvic Health
 *
 * Page titles, meta descriptions, Open Graph tags, structured data,
 * clean URL redirects, robots.txt sitemap line and llms.txt.
 *
 * Wording follows Ahpra advertising guidance: no "expert", "specialist"
 * or outcome claims, and no fees.
 *
 * @package Hills_Pelvic_Health
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Title and description for each page, keyed by page slug.
 */
function hph_seo_pages() {
    return array(
        'home' => array(
            'title' => 'Pelvic Health Physio Kalamunda | Hills Pelvic Health',
            'description' => 'Pelvic health physiotherapy in Kalamunda for women and men: bladder and bowel problems, prolapse and pessaries, pregnancy, postnatal and pelvic pain. Book online.',
        ),
        'about' => array(
            'title' => 'About Emma Bolton | Hills Pelvic Health Kalamunda',
            'description' => 'Meet Emma Bolton, pelvic health physiotherapist at Hills Pelvic Health in Kalamunda. Curtin University graduate with postgraduate continence and women\'s health training.',
        ),
        'services' => array(
            'title' => 'Pelvic Floor Physio Services Kalamunda | Hills Pelvic Health',
            'description' => 'Pelvic health physiotherapy in Kalamunda for bladder and bowel problems, prolapse and pessary fitting, pregnancy, postnatal recovery, pelvic pain and menopause.',
        ),
        'faq' => array(
            'title' => 'Pelvic Health Physio FAQ | Hills Pelvic Health Kalamunda',
            'description' => 'Answers about pelvic health physiotherapy at Hills Pelvic Health in Kalamunda: referrals, Medicare and private health rebates, first appointments and internal exams.',
        ),
        'contact' => array(
            'title' => 'Book a Pelvic Health Physio in Kalamunda | Hills Pelvic Health',
            'description' => 'Book pelvic health physiotherapy at Shop 6, 10 Central Mall, Kalamunda, inside Barnes & Co Physiotherapy. Call 08 9293 4422 or book online.',
        ),
        'pelvic-floor-assessment' => array(
            'title' => 'Pelvic Floor Assessment Kalamunda | Hills Pelvic Health',
            'description' => 'What happens at a 60-minute pelvic floor assessment at Hills Pelvic Health in Kalamunda: your history, real-time ultrasound and optional internal examination with consent.',
        ),
        'bladder' => array(
            'title' => 'Bladder Leakage & Overactive Bladder Physio | Hills Pelvic Health',
            'description' => 'Physiotherapy in Kalamunda for bladder leakage, urgency, frequency, overactive bladder and difficulty emptying, for women and men. No referral needed.',
        ),
        'bowel' => array(
            'title' => 'Constipation & Bowel Control Physio | Hills Pelvic Health',
            'description' => 'Pelvic floor physiotherapy in Kalamunda for constipation, difficulty emptying, bowel urgency and faecal incontinence, for women and men.',
        ),
        'prolapse-pessaries' => array(
            'title' => 'Prolapse & Pessary Fitting Kalamunda | Hills Pelvic Health',
            'description' => 'Pelvic organ prolapse assessment, management and pessary fitting in Kalamunda with pelvic health physiotherapist Emma Bolton.',
        ),
        'pregnancy' => array(
            'title' => 'Pregnancy Physiotherapy Kalamunda | Hills Pelvic Health',
            'description' => 'Pregnancy physiotherapy in Kalamunda: pelvic girdle pain, pelvic floor care, bladder leakage, birth preparation and obstetric TENS for labour.',
        ),
        'postnatal' => array(
            'title' => 'Postnatal Physio & Pelvic Floor Checks | Hills Pelvic Health',
            'description' => 'Postnatal physiotherapy in Kalamunda: six-week pelvic floor checks, abdominal separation, return to exercise, perineal recovery and breastfeeding support.',
        ),
        'pelvic-pain' => array(
            'title' => 'Pelvic Pain & Endometriosis Physio | Hills Pelvic Health',
            'description' => 'Physiotherapy in Kalamunda for persistent pelvic pain, painful sex, vulvodynia and pelvic floor dysfunction linked to endometriosis or adenomyosis.',
        ),
        'menopause' => array(
            'title' => 'Menopause Pelvic Floor Physio | Hills Pelvic Health',
            'description' => 'Menopause pelvic floor physiotherapy in Kalamunda: genitourinary syndrome of menopause, vaginal dryness, bladder symptoms, painful sex and prolapse.',
        ),
        'mens-pelvic-health' => array(
            'title' => 'Men\'s Pelvic Health Physio Kalamunda | Hills Pelvic Health',
            'description' => 'Men\'s pelvic health physiotherapy in Kalamunda: bladder and bowel problems, and pelvic floor training before and after prostate surgery.',
        ),
        'privacy-policy' => array(
            'title' => 'Privacy Policy | Hills Pelvic Health',
            'description' => 'How Hills Pelvic Health collects, uses and protects your personal and health information.',
        ),
    );
}

/**
 * Work out which entry in hph_seo_pages() applies to the current request.
 */
function hph_seo_current() {
    if (is_admin()) {
        return null;
    }

    $pages = hph_seo_pages();

    if (is_front_page()) {
        return $pages['home'];
    }

    if (is_page()) {
        $slug = get_post_field('post_name', get_post());
        if ('privacy-policy-2' === $slug) {
            $slug = 'privacy-policy';
        }
        if (isset($pages[$slug])) {
            return $pages[$slug];
        }
    }

    return null;
}

/**
 * Page title.
 */
function hph_pre_get_document_title($title) {
    $seo = hph_seo_current();
    return $seo ? $seo['title'] : $title;
}
add_filter('pre_get_document_title', 'hph_pre_get_document_title', 20);

/**
 * Meta description and Open Graph tags.
 */
function hph_meta_tags() {
    if (is_admin()) {
        return;
    }

    $seo = hph_seo_current();
    $title = $seo ? $seo['title'] : wp_get_document_title();
    $url = is_front_page() ? home_url('/') : (is_singular() ? get_permalink() : home_url(add_query_arg(array())));

    if ($seo) {
        echo '<meta name="description" content="' . esc_attr($seo['description']) . '">' . "\n";
    }

    echo '<meta property="og:locale" content="en_AU">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="Hills Pelvic Health">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    if ($seo) {
        echo '<meta property="og:description" content="' . esc_attr($seo['description']) . '">' . "\n";
    }

    $logo_id = get_theme_mod('custom_logo');
    if ($logo_id) {
        $logo = wp_get_attachment_image_url($logo_id, 'full');
        if ($logo) {
            echo '<meta property="og:image" content="' . esc_url($logo) . '">' . "\n";
        }
    }

    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action('wp_head', 'hph_meta_tags', 1);

/**
 * Canonical link for the homepage (WordPress adds one for other pages).
 */
function hph_front_canonical() {
    if (is_front_page() && !is_singular()) {
        echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">' . "\n";
    }
}
add_action('wp_head', 'hph_front_canonical', 2);

/**
 * Structured data for the first appointment page.
 */
function hph_service_schema() {
    if (!is_page('pelvic-floor-assessment')) {
        return;
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'MedicalWebPage',
        'name' => 'Pelvic floor assessment at Hills Pelvic Health',
        'url' => get_permalink(),
        'about' => array(
            '@type' => 'MedicalProcedure',
            'name' => 'Pelvic floor assessment',
            'description' => 'A 60-minute initial pelvic health physiotherapy appointment covering your symptoms, history and goals, an assessment that may include real-time ultrasound and, only where clinically useful and with consent, an internal examination, and a plan to get started.',
            'procedureType' => 'https://schema.org/NoninvasiveProcedure',
        ),
        'publisher' => array('@id' => 'https://hillspelvichealth.com.au/#clinic'),
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'hph_service_schema');

/* FAQ structured data lives in the FAQ page template so it always matches the visible answers. */

/**
 * Breadcrumb structured data.
 */
function hph_breadcrumb_schema() {
    if (is_front_page() || !is_page()) {
        return;
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array(
            array(
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => home_url('/'),
            ),
            array(
                '@type' => 'ListItem',
                'position' => 2,
                'name' => get_the_title(),
                'item' => get_permalink(),
            ),
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}
add_action('wp_head', 'hph_breadcrumb_schema');

/**
 * Redirect old /index.php/page/ addresses to clean addresses.
 * Only runs once pretty permalinks are switched on, so it can't loop.
 */
function hph_redirect_index_php_urls() {
    $structure = get_option('permalink_structure');
    if (empty($structure) || 0 === strpos($structure, '/index.php')) {
        return;
    }

    $uri = isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '';
    if (0 === strpos($uri, '/index.php/')) {
        $target = substr($uri, strlen('/index.php'));
        $target = str_replace('/services/pelvic-floor-assessment/', '/pelvic-floor-assessment/', $target);
        wp_safe_redirect(home_url($target), 301);
        exit;
    }
}
add_action('init', 'hph_redirect_index_php_urls', 1);

/**
 * Add the sitemap to robots.txt.
 */
function hph_robots_txt($output, $public) {
    if ($public && false === strpos($output, 'Sitemap:')) {
        $output .= "\nSitemap: " . get_sitemap_url('index') . "\n";
    }
    return $output;
}
add_filter('robots_txt', 'hph_robots_txt', 10, 2);

/**
 * Only list pages in the sitemap: no author or category sitemaps.
 */
function hph_sitemap_providers($provider, $name) {
    return in_array($name, array('users', 'taxonomies'), true) ? false : $provider;
}
add_filter('wp_sitemaps_add_provider', 'hph_sitemap_providers', 10, 2);

/**
 * Keep the sample page out of the sitemap if it still exists.
 */
function hph_sitemap_exclude($args, $post_type) {
    if ('page' === $post_type) {
        $sample = get_page_by_path('sample-page');
        if ($sample) {
            $args['post__not_in'] = array_merge(isset($args['post__not_in']) ? (array) $args['post__not_in'] : array(), array($sample->ID));
        }
    }
    return $args;
}
add_filter('wp_sitemaps_posts_query_args', 'hph_sitemap_exclude', 10, 2);

/**
 * Serve /llms.txt: a plain-text summary of the practice for AI tools.
 */
function hph_llms_txt() {
    $uri = isset($_SERVER['REQUEST_URI']) ? strtok(wp_unslash($_SERVER['REQUEST_URI']), '?') : '';
    if (!in_array($uri, array('/llms.txt', '/index.php/llms.txt'), true)) {
        return;
    }

    $link = function ($slug) {
        $page = get_page_by_path($slug);
        return $page ? get_permalink($page) : home_url('/');
    };

    $lines = array(
        '# Hills Pelvic Health',
        '',
        '> Pelvic health physiotherapy for women and men from across the Perth Hills, Perth and Western Australia, based in Kalamunda. A service of Barnes & Co Physiotherapy & Wellness Clinic, run by physiotherapist Emma Bolton.',
        '',
        '- Address: Shop 6, 10 Central Mall, Kalamunda WA 6076 (inside Barnes & Co Physiotherapy & Wellness Clinic)',
        '- Phone: 08 9293 4422',
        '- Email: info@hillspelvichealth.com.au',
        '- Online booking: ' . HPH_BOOKING_URL,
        '- No referral needed. Private health claims on the spot with HICAPS. Medicare rebates with a GP Chronic Condition Management Plan. DVA and workers compensation considered case by case. NDIS not currently offered.',
        '- Conditions treated: bladder leakage, urgency and overactive bladder; constipation, bowel urgency and faecal incontinence; pelvic organ prolapse and pessary fitting; pregnancy pelvic girdle pain and birth preparation; postnatal recovery and abdominal separation; pelvic pain, painful intercourse and vulvodynia; endometriosis-related pelvic floor dysfunction; breastfeeding concerns (blocked ducts, mastitis); menopause and genitourinary syndrome of menopause; rehabilitation before and after gynaecological surgery; men\'s bladder and bowel health and prostate surgery rehabilitation.',
        '- Not currently treated: children and adolescents, male pelvic pain, male sexual dysfunction.',
        '',
        '## Pages',
        '',
        '- [Home](' . home_url('/') . '): overview of the service',
        '- [About Emma Bolton](' . $link('about') . '): qualifications, experience and approach',
        '- [Services](' . $link('services') . '): conditions treated and treatment options',
        '- [Pelvic floor assessment](' . $link('pelvic-floor-assessment') . '): what happens at the first appointment',
        '- [FAQ](' . $link('faq') . '): referrals, rebates, internal examinations and more',
        '- [Contact and booking](' . $link('contact') . '): location, parking and booking',
        '',
        '## Conditions',
        '',
    );

    $services = get_page_by_path('services');
    if ($services) {
        foreach (get_pages(array('parent' => $services->ID, 'sort_column' => 'menu_order,post_title')) as $child) {
            $excerpt = html_entity_decode(trim(wp_strip_all_tags(get_the_excerpt($child))), ENT_QUOTES, 'UTF-8');
            $title   = html_entity_decode(get_the_title($child), ENT_QUOTES, 'UTF-8');
            $lines[] = '- [' . $title . '](' . get_permalink($child) . ')' . ($excerpt ? ': ' . $excerpt : '');
        }
    }

    $lines = array_merge($lines, array(
        '',
        '## Related',
        '',
        '- [Barnes & Co Physiotherapy & Wellness Clinic](https://www.barnesphysiotherapy.com.au/): the physiotherapy clinic Hills Pelvic Health operates within',
        '- [Pelvic health at Barnes & Co](https://www.barnesphysiotherapy.com.au/pelvic-health/)',
    ));

    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    echo implode("\n", $lines) . "\n";
    exit;
}
add_action('init', 'hph_llms_txt', 0);

/**
 * Replace %%YEAR%% in rendered blocks with the current year (used in the footer).
 */
function hph_render_year($content) {
    if (false !== strpos($content, '%%YEAR%%')) {
        $content = str_replace('%%YEAR%%', gmdate('Y'), $content);
    }
    return $content;
}
add_filter('render_block', 'hph_render_year');
