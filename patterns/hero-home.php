<?php
/**
 * Title: Homepage Hero
 * Slug: hills-pelvic-health/hero-home
 * Categories: hills-pelvic-health
 * Keywords: hero, home, booking
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|3xl","bottom":"var:preset|spacing|3xl","left":"var:preset|spacing|md","right":"var:preset|spacing|md"}}},"gradient":"soft-background","className":"hph-hero","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull hph-hero has-soft-background-gradient-background has-background" style="padding-top:var(--wp--preset--spacing--3xl);padding-right:var(--wp--preset--spacing--md);padding-bottom:var(--wp--preset--spacing--3xl);padding-left:var(--wp--preset--spacing--md)">

    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|xl","left":"var:preset|spacing|xl"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center">

        <!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">

            <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","fontStyle":"normal","fontWeight":"500","letterSpacing":"0.1em","textTransform":"uppercase"}},"textColor":"sage-dark"} -->
            <p class="has-sage-dark-color has-text-color" style="font-size:0.875rem;font-style:normal;font-weight:500;letter-spacing:0.1em;text-transform:uppercase">Pelvic Health Physiotherapy in Perth Hills</p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"level":1,"style":{"typography":{"lineHeight":"1.15"}},"fontSize":"hero","fontFamily":"heading"} -->
            <h1 class="wp-block-heading has-heading-font-family has-hero-font-size" style="line-height:1.15">Compassionate Care for Your Pelvic Health Journey</h1>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"dark-gray","fontSize":"large"} -->
            <p class="has-dark-gray-color has-text-color has-large-font-size" style="line-height:1.8">Expert pelvic floor physiotherapy in a supportive, understanding environment. We help women regain confidence and comfort through evidence-based treatment for bladder, bowel, and pelvic floor concerns.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}} -->
            <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--lg)">
                <!-- wp:button {"backgroundColor":"sage-green","textColor":"white","style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontSize":"1.0625rem","fontStyle":"normal","fontWeight":"600"}},"className":"is-style-fill"} -->
                <div class="wp-block-button is-style-fill" style="font-size:1.0625rem;font-style:normal;font-weight:600">
                    <a class="wp-block-button__link has-white-color has-sage-green-background-color has-text-color has-background wp-element-button" href="/index.php/contact/#book" style="border-radius:8px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem">Book Your Assessment</a>
                </div>
                <!-- /wp:button -->

                <!-- wp:button {"backgroundColor":"white","textColor":"sage-dark","style":{"border":{"radius":"8px","width":"2px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontSize":"1.0625rem"}},"borderColor":"sage-dark","className":"is-style-outline"} -->
                <div class="wp-block-button is-style-outline" style="font-size:1.0625rem">
                    <a class="wp-block-button__link has-sage-dark-color has-white-background-color has-text-color has-background has-border-color has-sage-dark-border-color wp-element-button" href="/index.php/services/" style="border-width:2px;border-radius:8px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem">View Our Services</a>
                </div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left"}} -->
            <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--lg)">
                <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"dark-gray"} -->
                <p class="has-dark-gray-color has-text-color" style="font-size:0.875rem">&#10003; Medicare Rebates Available</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"dark-gray"} -->
                <p class="has-dark-gray-color has-text-color" style="font-size:0.875rem">&#10003; AHPRA Registered</p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"dark-gray"} -->
                <p class="has-dark-gray-color has-text-color" style="font-size:0.875rem">&#10003; Private &amp; Confidential</p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
            <!-- wp:image {"sizeSlug":"large","linkDestination":"none","style":{"border":{"radius":"16px"}},"className":"hph-hero-image"} -->
            <figure class="wp-block-image size-large has-custom-border hph-hero-image"><img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/images/hero-calm.jpg" alt="A calming, welcoming physiotherapy environment" style="border-radius:16px"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->

    </div>
    <!-- /wp:columns -->

</div>
<!-- /wp:group -->
