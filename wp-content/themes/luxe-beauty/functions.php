<?php
/**
 * Luxe Beauty Theme Functions
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'LUXE_VERSION', '1.0.0' );
define( 'LUXE_DIR', get_template_directory() );
define( 'LUXE_URI', get_template_directory_uri() );

/* -----------------------------------------------
   THEME SETUP
----------------------------------------------- */
add_action( 'after_setup_theme', 'luxe_setup' );
function luxe_setup() {
	load_theme_textdomain( 'luxe-beauty', LUXE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ] );
	add_theme_support( 'woocommerce', [
		'thumbnail_image_width'     => 560,
		'single_image_width'        => 900,
		'product_grid'              => [
			'default_rows'    => 4,
			'min_rows'        => 2,
			'max_rows'        => 8,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 5,
		],
	] );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 200,
		'flex-width'  => true,
		'flex-height' => true,
	] );

	register_nav_menus( [
		'primary'  => __( 'Primary Navigation', 'luxe-beauty' ),
		'footer'   => __( 'Footer Navigation', 'luxe-beauty' ),
		'top-bar'  => __( 'Top Bar Navigation', 'luxe-beauty' ),
	] );

	add_image_size( 'luxe-product-card', 560, 560, true );
	add_image_size( 'luxe-product-single', 900, 900, true );
	add_image_size( 'luxe-category-banner', 800, 1000, true );
	add_image_size( 'luxe-hero', 1920, 1080, true );
}

/* -----------------------------------------------
   ENQUEUE STYLES & SCRIPTS
----------------------------------------------- */
add_action( 'wp_enqueue_scripts', 'luxe_enqueue' );
function luxe_enqueue() {
	// Google Fonts
	wp_enqueue_style(
		'luxe-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Montserrat:wght@300;400;500;600;700&display=swap',
		[],
		null
	);

	// Theme stylesheet
	wp_enqueue_style( 'luxe-style', get_stylesheet_uri(), [ 'luxe-fonts' ], LUXE_VERSION );

	// Font Awesome (icons)
	wp_enqueue_style(
		'font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		[],
		'6.5.1'
	);

	// Three.js (3D effects)
	wp_enqueue_script(
		'threejs',
		'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js',
		[],
		'r128',
		true
	);

	// Swiper (carousels)
	wp_enqueue_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], '11' );
	wp_enqueue_script( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11', true );

	// Main JS
	wp_enqueue_script(
		'luxe-main',
		LUXE_URI . '/assets/js/main.js',
		[ 'threejs', 'swiper' ],
		LUXE_VERSION,
		true
	);

	// Pass data to JS
	wp_localize_script( 'luxe-main', 'luxeData', [
		'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
		'nonce'    => wp_create_nonce( 'luxe_nonce' ),
		'themeUrl' => LUXE_URI,
		'currency' => get_woocommerce_currency_symbol(),
	] );

	// WooCommerce cart fragments
	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}

/* -----------------------------------------------
   WIDGET AREAS
----------------------------------------------- */
add_action( 'widgets_init', 'luxe_widgets' );
function luxe_widgets() {
	$shared = [
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget-title footer-col-title">',
		'after_title'   => '</h3>',
	];

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Shop Sidebar', 'luxe-beauty' ),
		'id'   => 'shop-sidebar',
		'description' => __( 'Widgets in the WooCommerce shop sidebar.', 'luxe-beauty' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Footer Column 2', 'luxe-beauty' ),
		'id'   => 'footer-2',
	] ) );

	register_sidebar( array_merge( $shared, [
		'name' => __( 'Footer Column 3', 'luxe-beauty' ),
		'id'   => 'footer-3',
	] ) );
}

/* -----------------------------------------------
   WOOCOMMERCE CUSTOMISATIONS
----------------------------------------------- */

// Remove default WC styles we override
add_filter( 'woocommerce_enqueue_styles', 'luxe_wc_styles' );
function luxe_wc_styles( $styles ) {
	unset( $styles['woocommerce-general'] );
	unset( $styles['woocommerce-layout'] );
	unset( $styles['woocommerce-smallscreen'] );
	return $styles;
}

// Product columns
add_filter( 'loop_shop_columns', fn() => 4 );
add_filter( 'loop_shop_per_page', fn() => 12, 20 );

// Related products
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

// Breadcrumb defaults
add_filter( 'woocommerce_breadcrumb_defaults', function ( $defaults ) {
	$defaults['delimiter']   = ' <span class="text-gold">›</span> ';
	$defaults['wrap_before'] = '<nav class="woocommerce-breadcrumb" aria-label="breadcrumb">';
	$defaults['wrap_after']  = '</nav>';
	return $defaults;
} );

// Move sale badge to overlay position (handled in template)
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_sale_flash', 10 );
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );

// Add custom badges
add_action( 'woocommerce_before_shop_loop_item', 'luxe_product_badges', 5 );
function luxe_product_badges() {
	global $product;
	if ( ! $product ) return;

	if ( $product->is_on_sale() ) {
		$pct = round( ( (float) $product->get_regular_price() - (float) $product->get_sale_price() ) / (float) $product->get_regular_price() * 100 );
		echo '<span class="product-badge badge-sale">−' . esc_html( $pct ) . '%</span>';
	}

	$is_new = get_post_meta( $product->get_id(), '_luxe_is_new', true );
	if ( $is_new ) {
		echo '<span class="product-badge badge-new">New</span>';
	}

	$is_luxury = get_post_meta( $product->get_id(), '_luxe_luxury', true );
	if ( $is_luxury ) {
		echo '<span class="product-badge badge-luxury">Luxury</span>';
	}
}

// Cart count via AJAX
add_action( 'wp_ajax_luxe_cart_count', 'luxe_cart_count' );
add_action( 'wp_ajax_nopriv_luxe_cart_count', 'luxe_cart_count' );
function luxe_cart_count() {
	check_ajax_referer( 'luxe_nonce', 'nonce' );
	wp_send_json_success( [ 'count' => WC()->cart->get_cart_contents_count() ] );
}

// Quick view AJAX
add_action( 'wp_ajax_luxe_quick_view', 'luxe_quick_view' );
add_action( 'wp_ajax_nopriv_luxe_quick_view', 'luxe_quick_view' );
function luxe_quick_view() {
	check_ajax_referer( 'luxe_nonce', 'nonce' );
	$id = absint( $_POST['product_id'] ?? 0 );
	if ( ! $id ) wp_send_json_error( 'Invalid product' );

	$product = wc_get_product( $id );
	if ( ! $product ) wp_send_json_error( 'Product not found' );

	ob_start();
	wc_get_template( 'content-product-quickview.php', [ 'product' => $product ] );
	$html = ob_get_clean();

	wp_send_json_success( [ 'html' => $html ] );
}

/* -----------------------------------------------
   CUSTOM METABOXES (product extras)
----------------------------------------------- */
add_action( 'woocommerce_product_options_general_product_data', 'luxe_product_metaboxes' );
function luxe_product_metaboxes() {
	echo '<div class="options_group">';
	woocommerce_wp_checkbox( [
		'id'    => '_luxe_is_new',
		'label' => __( 'Mark as New Arrival', 'luxe-beauty' ),
	] );
	woocommerce_wp_checkbox( [
		'id'    => '_luxe_luxury',
		'label' => __( 'Mark as Luxury Item', 'luxe-beauty' ),
	] );
	woocommerce_wp_text_input( [
		'id'          => '_luxe_fragrance_notes',
		'label'       => __( 'Fragrance Notes', 'luxe-beauty' ),
		'placeholder' => __( 'e.g. Top: Bergamot · Heart: Rose · Base: Sandalwood', 'luxe-beauty' ),
		'desc_tip'    => true,
		'description' => __( 'Displayed on the single product page.', 'luxe-beauty' ),
	] );
	woocommerce_wp_text_input( [
		'id'          => '_luxe_brand',
		'label'       => __( 'Brand / House', 'luxe-beauty' ),
		'placeholder' => __( 'e.g. Maison Luxe', 'luxe-beauty' ),
	] );
	echo '</div>';
}

add_action( 'woocommerce_process_product_meta', 'luxe_save_product_meta' );
function luxe_save_product_meta( $post_id ) {
	$checkbox_keys = [ '_luxe_is_new', '_luxe_luxury' ];
	foreach ( $checkbox_keys as $key ) {
		update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? 'yes' : 'no' );
	}

	$text_keys = [ '_luxe_fragrance_notes', '_luxe_brand' ];
	foreach ( $text_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( $_POST[ $key ] ) );
		}
	}
}

/* -----------------------------------------------
   HELPER FUNCTIONS
----------------------------------------------- */

/**
 * Render star rating HTML.
 */
function luxe_stars( float $rating = 5.0, int $max = 5 ): string {
	$out = '';
	for ( $i = 1; $i <= $max; $i++ ) {
		if ( $rating >= $i ) {
			$out .= '<i class="fas fa-star"></i>';
		} elseif ( $rating >= $i - 0.5 ) {
			$out .= '<i class="fas fa-star-half-alt"></i>';
		} else {
			$out .= '<i class="far fa-star"></i>';
		}
	}
	return '<span class="stars" style="color:var(--gold);font-size:0.75rem;letter-spacing:2px;">' . $out . '</span>';
}

/**
 * Format price with gold styling.
 */
function luxe_price( $price_html ): string {
	return '<span class="luxe-price">' . $price_html . '</span>';
}

/**
 * Get product brand meta.
 */
function luxe_get_brand( int $product_id ): string {
	return get_post_meta( $product_id, '_luxe_brand', true ) ?: '';
}

/**
 * Placeholder image for categories without an assigned image.
 */
function luxe_category_placeholder_class( int $cat_id ): string {
	$classes = [
		'cat-img-perfume',
		'cat-img-lipstick',
		'cat-img-skincare',
		'cat-img-makeup',
	];
	return $classes[ $cat_id % 4 ];
}

/* -----------------------------------------------
   PAGE TITLE
----------------------------------------------- */
add_filter( 'wp_title', 'luxe_wp_title', 10, 2 );
function luxe_wp_title( $title, $sep ) {
	if ( is_feed() ) return $title;
	return $title . $sep . ' ' . get_bloginfo( 'name' );
}

/* -----------------------------------------------
   BODY CLASSES
----------------------------------------------- */
add_filter( 'body_class', 'luxe_body_class' );
function luxe_body_class( $classes ) {
	if ( is_woocommerce() || is_cart() || is_checkout() ) {
		$classes[] = 'luxe-shop';
	}
	if ( is_front_page() ) {
		$classes[] = 'luxe-homepage';
	}
	return $classes;
}

/* -----------------------------------------------
   EXCERPT LENGTH
----------------------------------------------- */
add_filter( 'excerpt_length', fn() => 20, 999 );
add_filter( 'excerpt_more', fn() => '…' );

/* -----------------------------------------------
   REMOVE EMOJI SCRIPTS (performance)
----------------------------------------------- */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
