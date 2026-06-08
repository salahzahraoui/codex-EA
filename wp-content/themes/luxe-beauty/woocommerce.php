<?php
/**
 * WooCommerce Archive Wrapper
 *
 * This template wraps all WooCommerce archive/shop pages.
 * It loads the correct WooCommerce template based on context.
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

get_header();

/**
 * woocommerce_before_main_content hook.
 *
 * @hooked woocommerce_output_content_wrapper     - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb                 - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );

?>

<div class="luxe-woocommerce-wrapper">
    <?php
    if ( is_singular( 'product' ) ) {
        // Load our custom single product template
        wc_get_template( 'single-product.php' );
    } elseif ( is_product_category() || is_product_tag() || is_shop() ) {
        // Load our custom archive template
        wc_get_template( 'archive-product.php' );
    } else {
        // Fallback: let WooCommerce decide
        woocommerce_content();
    }
    ?>
</div><!-- .luxe-woocommerce-wrapper -->

<?php

/**
 * woocommerce_after_main_content hook.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );

/**
 * woocommerce_sidebar hook.
 *
 * @hooked woocommerce_get_sidebar - 10
 */
// do_action( 'woocommerce_sidebar' ); // Disabled: sidebar handled inside templates

get_footer();
