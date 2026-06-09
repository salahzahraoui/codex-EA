<?php
/**
 * WooCommerce Archive Wrapper – Luxe Beauty
 *
 * Entry point for all WooCommerce pages. Routes to:
 *   - Single product  → woocommerce/single-product.php
 *   - Shop / archive  → woocommerce/archive-product.php
 *   - Card loop item  → woocommerce/content-product.php (3D flip)
 *   - Fallback        → WooCommerce default
 *
 * @package LuxeBeauty
 * @version 1.1.0
 */

defined( 'ABSPATH' ) || exit;

/*
 * For single products and shop archives our custom templates are fully
 * self-contained (they include their own <html>/<head>/<body> output).
 * We therefore skip get_header()/get_footer() for those contexts and
 * let the template handle everything.
 *
 * For other WooCommerce pages (cart, checkout, my-account) we fall
 * through to the standard wrapper with the theme header & footer.
 */

if ( is_singular( 'product' ) ) {
    // Fully self-contained template
    wc_get_template( 'single-product.php' );
    return;
}

if ( is_product_category() || is_product_tag() || is_shop() ) {
    // Fully self-contained template
    wc_get_template( 'archive-product.php' );
    return;
}

// ── Standard WooCommerce pages (cart, checkout, account …) ───────────────
get_header();

/** @hooked woocommerce_output_content_wrapper – 10 */
do_action( 'woocommerce_before_main_content' );
?>

<div class="luxe-woocommerce-wrapper">
    <?php woocommerce_content(); ?>
</div><!-- .luxe-woocommerce-wrapper -->

<?php

/** @hooked woocommerce_output_content_wrapper_end – 10 */
do_action( 'woocommerce_after_main_content' );

get_footer();
