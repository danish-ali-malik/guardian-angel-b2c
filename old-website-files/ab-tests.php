<?php
/**
 * Adds a custom HTML tag `A/B testing code to the end of all WooCommerce product pages.
 */

 // **  MAKE SURE to add the FEATURE_FLAG to the FOOTER.php as far as what to do (add class, etc)
function add_new_ab_testing_to_woocommerce_products() {
    if (is_product()) { // Check if it's a single product page
        ?>
        <script>jQuery(document).ready(function($){ posthog.featureFlags.overrideFeatureFlags({ flags: {'product-page-upsells': 'upsells-hidden'} }) });</script>
        <?php
    }
}

add_action('wp_footer', 'add_new_ab_testing_to_woocommerce_products', 999); // Hook into the footer
