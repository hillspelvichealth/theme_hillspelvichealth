<?php
/**
 * Title: About Preview (Homepage)
 * Slug: hills-pelvic-health/about-preview
 * Categories: hills-pelvic-health
 * Keywords: about, team, preview
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|3xl","bottom":"var:preset|spacing|3xl","left":"var:preset|spacing|md","right":"var:preset|spacing|md"}}},"backgroundColor":"cream","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--3xl);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--3xl);padding-left:var(--wp--preset--spacing--md)">

    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|2xl"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center">

        <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
            <!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"16px"}},"className":"hph-about-image"} -->
            <figure class="wp-block-image size-large has-custom-border hph-about-image"><img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/emma-bolton.jpg" alt="Emma Bolton, Senior Pelvic Health Physiotherapist" style="border-radius:16px"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">

            <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontStyle":"normal","fontWeight":"500","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"sage-dark"} -->
            <p class="has-sage-dark-color has-text-color" style="font-size:0.875rem;font-style:normal;font-weight:500;letter-spacing:0.1em;text-transform:uppercase">Meet Your Physiotherapist</p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"fontSize":"xx-large","fontFamily":"heading"} -->
            <h2 class="wp-block-heading has-heading-font-family has-xx-large-font-size">Emma Bolton</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"sage-dark","fontSize":"large"} -->
            <p class="has-sage-dark-color has-text-color has-large-font-size" style="font-style:normal;font-weight:500">Senior Pelvic Health Physiotherapist</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"textColor":"dark-gray","fontSize":"medium"} -->
            <p class="has-dark-gray-color has-text-color has-medium-font-size">With over a decade of experience and specialised postgraduate qualifications in Continence and Women's Health, Emma brings both clinical expertise and genuine understanding to every consultation. Her journey into pelvic health began in the obstetric and gynaecology wards and deepened after becoming a mother herself.</p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"textColor":"dark-gray","fontSize":"medium"} -->
            <p class="has-dark-gray-color has-text-color has-medium-font-size">Emma is passionate about creating a safe, supportive space where women feel heard and empowered in their rehabilitation journey.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|md"}}}} -->
            <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--md)">
                <!-- wp:button {"backgroundColor":"sage-green","textColor":"white","style":{"border":{"radius":"8px"}},"className":"is-style-fill"} -->
                <div class="wp-block-button is-style-fill">
                    <a class="wp-block-button__link has-white-color has-sage-green-background-color has-text-color has-background wp-element-button" href="/index.php/about/" style="border-radius:8px">Learn More About Emma</a>
                </div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
