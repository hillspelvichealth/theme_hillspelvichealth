<?php
/**
 * SEO Functions for Hills Pelvic Health
 *
 * @package Hills_Pelvic_Health
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add page-specific meta descriptions
 */
function hph_page_meta_descriptions() {
    if (is_admin()) {
        return;
    }

    $descriptions = array(
        'home' => 'Hills Pelvic Health offers expert pelvic health physiotherapy in Perth Hills. Specialising in bladder, bowel, pelvic floor, pregnancy and postnatal care. Medicare rebates available. Book online today.',
        'about' => 'Meet Emma Bolton, Senior Pelvic Health Physiotherapist at Hills Pelvic Health. Over a decade of experience in women\'s health physiotherapy. AHPRA registered with postgraduate qualifications.',
        'services' => 'Pelvic health physiotherapy services in Perth: pelvic floor assessment, incontinence treatment, pregnancy and postnatal care, prolapse management, pelvic pain treatment. Medicare rebates available.',
        'contact' => 'Book your pelvic health physiotherapy appointment at Hills Pelvic Health, Perth Hills. Easy online booking, Medicare rebates available, private health insurance accepted.',
        'faq' => 'Frequently asked questions about pelvic health physiotherapy at Hills Pelvic Health. Learn about Medicare rebates, what to expect, appointments, and more.',
    );

    $page_slug = '';
    if (is_front_page()) {
        $page_slug = 'home';
    } elseif (is_page()) {
        $page_slug = get_post_field('post_name', get_post());
    }

    if (isset($descriptions[$page_slug])) {
        echo '<meta name="description" content="' . esc_attr($descriptions[$page_slug]) . '">' . "\n";
    }
}
add_action('wp_head', 'hph_page_meta_descriptions', 1);

/**
 * Add canonical URLs
 */
function hph_add_canonical() {
    if (is_singular()) {
        echo '<link rel="canonical" href="' . esc_url(get_permalink()) . '">' . "\n";
    } elseif (is_front_page()) {
        echo '<link rel="canonical" href="' . esc_url(home_url('/')) . '">' . "\n";
    }
}
add_action('wp_head', 'hph_add_canonical', 2);

/**
 * Modify document title
 */
function hph_document_title_parts($title) {
    // Add location to homepage title
    if (is_front_page()) {
        $title['title'] = 'Pelvic Health Physiotherapy Perth Hills';
        $title['tagline'] = 'Hills Pelvic Health';
    }

    return $title;
}
add_filter('document_title_parts', 'hph_document_title_parts');

/**
 * Add service-specific schema for service pages
 */
function hph_service_schema() {
    if (!is_page()) {
        return;
    }

    $page_slug = get_post_field('post_name', get_post());

    $services_schema = array(
        'pelvic-floor-assessment' => array(
            'name' => 'Pelvic Floor Assessment',
            'description' => 'Comprehensive 60-minute initial pelvic floor physiotherapy assessment including medical history, physical examination, and personalised treatment planning.',
            'serviceType' => 'Pelvic Floor Physiotherapy'
        ),
        'incontinence' => array(
            'name' => 'Incontinence Treatment',
            'description' => 'Evidence-based physiotherapy treatment for urinary incontinence, faecal incontinence, and overactive bladder.',
            'serviceType' => 'Continence Physiotherapy'
        ),
        'pregnancy-postnatal' => array(
            'name' => 'Pregnancy and Postnatal Care',
            'description' => 'Pelvic floor physiotherapy during pregnancy and postpartum recovery including diastasis recti assessment and treatment.',
            'serviceType' => 'Womens Health Physiotherapy'
        ),
        'pelvic-organ-prolapse' => array(
            'name' => 'Pelvic Organ Prolapse Management',
            'description' => 'Conservative physiotherapy management of pelvic organ prolapse including pelvic floor strengthening and lifestyle modifications.',
            'serviceType' => 'Pelvic Floor Physiotherapy'
        ),
    );

    if (isset($services_schema[$page_slug])) {
        $service = $services_schema[$page_slug];
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'MedicalProcedure',
            'name' => $service['name'],
            'description' => $service['description'],
            'procedureType' => 'http://schema.org/TherapeuticProcedure',
            'howPerformed' => 'Hands-on physiotherapy assessment and treatment by AHPRA registered physiotherapist',
            'preparation' => 'No special preparation required. Wear comfortable clothing.',
            'followup' => 'Follow-up appointments typically scheduled 1-2 weeks after initial assessment',
            'status' => 'http://schema.org/ActiveActionStatus',
            'availableService' => array(
                '@type' => 'MedicalTherapy',
                'name' => $service['serviceType']
            ),
            'provider' => array(
                '@type' => 'MedicalBusiness',
                'name' => 'Hills Pelvic Health',
                'url' => 'https://hillspelvichealth.com.au'
            )
        );

        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
    }
}
add_action('wp_head', 'hph_service_schema');

/**
 * Add FAQ schema for FAQ page
 */
function hph_faq_schema() {
    if (!is_page('faq')) {
        return;
    }

    $faqs = array(
        array(
            'question' => 'Do I need a referral to see a pelvic health physiotherapist?',
            'answer' => 'No referral is required to see a physiotherapist in Australia. You can book directly with us. However, if you want to claim Medicare rebates, you\'ll need a referral from your GP as part of a Chronic Disease Management Plan (CDM/EPC).'
        ),
        array(
            'question' => 'Can I claim my appointments through Medicare?',
            'answer' => 'Yes! If your GP provides a referral under a Chronic Disease Management Plan (CDM, formerly known as EPC), you\'re entitled to Medicare rebates for up to 5 allied health visits per calendar year.'
        ),
        array(
            'question' => 'What happens during my first appointment?',
            'answer' => 'Your initial appointment is a comprehensive 60-minute consultation. We\'ll discuss your concerns, medical history, and goals in detail. An internal pelvic floor examination may be offered (with your full consent) to assess muscle function, but this is always optional.'
        ),
        array(
            'question' => 'Is pelvic health physiotherapy just for women who\'ve had babies?',
            'answer' => 'Not at all. While pregnancy and childbirth are common reasons women seek pelvic health care, these conditions can affect women of all ages and life stages due to menopause, surgery, chronic conditions, or other factors.'
        ),
        array(
            'question' => 'Can I see a pelvic health physio while pregnant?',
            'answer' => 'Absolutely! Pelvic floor physiotherapy is safe and beneficial during pregnancy. We can help you prepare for birth, address any bladder or pelvic concerns, and provide exercises tailored to each trimester.'
        ),
    );

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array()
    );

    foreach ($faqs as $faq) {
        $schema['mainEntity'][] = array(
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text' => $faq['answer']
            )
        );
    }

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
add_action('wp_head', 'hph_faq_schema');

/**
 * Add BreadcrumbList schema
 */
function hph_breadcrumb_schema() {
    if (is_front_page()) {
        return;
    }

    $breadcrumbs = array(
        array(
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => home_url('/')
        )
    );

    $position = 2;

    if (is_page()) {
        $page_title = get_the_title();
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $page_title,
            'item' => get_permalink()
        );
    } elseif (is_single()) {
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => 'Blog',
            'item' => get_post_type_archive_link('post')
        );
        $position++;
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => get_the_title(),
            'item' => get_permalink()
        );
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' . "\n";
}
add_action('wp_head', 'hph_breadcrumb_schema');
