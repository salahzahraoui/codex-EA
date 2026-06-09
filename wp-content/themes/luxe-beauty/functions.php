<?php
/**
 * Luxe Beauty Theme Functions
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/* ============================================================
   CONSTANTS
   ============================================================ */
define( 'LUXE_VERSION', '1.0.0' );
define( 'LUXE_DIR',     get_template_directory() );
define( 'LUXE_URI',     get_template_directory_uri() );

/* ============================================================
   1. THEME SETUP
   ============================================================ */
if ( ! function_exists( 'luxe_setup' ) ) :
function luxe_setup() {

    // Make theme available for translation
    load_theme_textdomain( 'luxe-beauty', LUXE_DIR . '/languages' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable featured images
    add_theme_support( 'post-thumbnails' );

    // WooCommerce core support
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => array(
            'default_rows'    => 4,
            'min_rows'        => 2,
            'max_rows'        => 10,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 6,
        ),
    ) );

    // WooCommerce gallery features
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // HTML5 support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Other theme supports
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'custom-background', array( 'default-color' => '0D0D0D' ) );

    // Navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Navigation', 'luxe-beauty' ),
        'footer'  => esc_html__( 'Footer Navigation', 'luxe-beauty' ),
        'mobile'  => esc_html__( 'Mobile Navigation', 'luxe-beauty' ),
    ) );

    // Custom image sizes
    add_image_size( 'luxe-product-thumb',  600,  750, true );
    add_image_size( 'luxe-product-hero',   900, 1125, true );
    add_image_size( 'luxe-category-card',  500,  667, true );
    add_image_size( 'luxe-banner',        1440,  600, true );
    add_image_size( 'luxe-hero-full',     1920, 1080, true );
    add_image_size( 'luxe-square',         400,  400, true );
}
endif;
add_action( 'after_setup_theme', 'luxe_setup' );

/* ============================================================
   2. ENQUEUE SCRIPTS & STYLES
   ============================================================ */
function luxe_scripts() {

    // Google Fonts: Playfair Display + Montserrat + Cairo (Arabic)
    $fonts_url = add_query_arg( array(
        'family'  => implode( '|', array(
            'Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600',
            'Montserrat:wght@300;400;500;600;700;800',
            'Cairo:wght@300;400;500;600;700;800',
        ) ),
        'display' => 'swap',
    ), 'https://fonts.googleapis.com/css2' );

    wp_enqueue_style( 'luxe-google-fonts', esc_url_raw( $fonts_url ), array(), null );

    // Main theme stylesheet
    wp_enqueue_style( 'luxe-style', get_stylesheet_uri(), array( 'luxe-google-fonts' ), LUXE_VERSION );

    // Three.js for 3D hero visualization
    wp_enqueue_script( 'threejs',
        'https://cdn.jsdelivr.net/npm/three@0.164.1/build/three.min.js',
        array(), '0.164.1', false );

    // GSAP animation library
    wp_enqueue_script( 'gsap',
        'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js',
        array(), '3.12.5', true );

    wp_enqueue_script( 'gsap-scrolltrigger',
        'https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js',
        array( 'gsap' ), '3.12.5', true );

    // Theme main script (expects assets/js/main.js — gracefully skip if absent)
    if ( file_exists( LUXE_DIR . '/assets/js/main.js' ) ) {
        wp_enqueue_script( 'luxe-main',
            LUXE_URI . '/assets/js/main.js',
            array( 'gsap', 'gsap-scrolltrigger' ),
            LUXE_VERSION, true );
    }

    // Localise data for JS
    wp_localize_script( 'gsap', 'luxeData', array(
        'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'luxe_nonce' ),
        'cartUrl'  => class_exists( 'WooCommerce' ) ? wc_get_cart_url() : home_url( '/cart/' ),
        'shopUrl'  => class_exists( 'WooCommerce' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/shop/' ),
        'currency' => class_exists( 'WooCommerce' ) ? get_woocommerce_currency_symbol() : 'SAR',
        'isRtl'    => is_rtl() ? 'true' : 'false',
        'siteUrl'  => home_url(),
        'themeUri' => LUXE_URI,
        'i18n'     => array(
            'addToCart'   => esc_html__( 'Add to Cart', 'luxe-beauty' ),
            'viewProduct' => esc_html__( 'View Product', 'luxe-beauty' ),
            'addedToCart' => esc_html__( 'Added!', 'luxe-beauty' ),
            'outOfStock'  => esc_html__( 'Out of Stock', 'luxe-beauty' ),
            'searchLabel' => esc_html__( 'Search…', 'luxe-beauty' ),
        ),
    ) );

    // Comment reply
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'luxe_scripts' );

/* ============================================================
   3. AJAX — LIVE CART COUNT
   ============================================================ */
function luxe_cart_count_callback() {
    echo class_exists( 'WooCommerce' ) && WC()->cart
        ? intval( WC()->cart->get_cart_contents_count() )
        : 0;
    wp_die();
}
add_action( 'wp_ajax_luxe_cart_count',        'luxe_cart_count_callback' );
add_action( 'wp_ajax_nopriv_luxe_cart_count', 'luxe_cart_count_callback' );

/* ============================================================
   4. WIDGET AREAS
   ============================================================ */
function luxe_widgets_init() {

    $args = array(
        array(
            'name'          => esc_html__( 'Shop Sidebar', 'luxe-beauty' ),
            'id'            => 'shop-sidebar',
            'before_widget' => '<div id="%1$s" class="widget filter-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="filter-title">',
            'after_title'   => '</h3>',
        ),
        array(
            'name'          => esc_html__( 'Footer — Column 1', 'luxe-beauty' ),
            'id'            => 'footer-1',
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="footer-col__title">',
            'after_title'   => '</h4>',
        ),
        array(
            'name'          => esc_html__( 'Footer — Column 2', 'luxe-beauty' ),
            'id'            => 'footer-2',
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="footer-col__title">',
            'after_title'   => '</h4>',
        ),
        array(
            'name'          => esc_html__( 'Footer — Column 3', 'luxe-beauty' ),
            'id'            => 'footer-3',
            'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="footer-col__title">',
            'after_title'   => '</h4>',
        ),
        array(
            'name'          => esc_html__( 'Blog Sidebar', 'luxe-beauty' ),
            'id'            => 'blog-sidebar',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ),
    );

    foreach ( $args as $sidebar ) {
        register_sidebar( $sidebar );
    }
}
add_action( 'widgets_init', 'luxe_widgets_init' );

/* ============================================================
   5. WOOCOMMERCE CUSTOMISATIONS
   ============================================================ */

// Selectively remove WooCommerce default styles
function luxe_dequeue_woo_styles( $enqueue_styles ) {
    unset( $enqueue_styles['woocommerce-smallscreen'] );
    return $enqueue_styles;
}
add_filter( 'woocommerce_enqueue_styles', 'luxe_dequeue_woo_styles' );

// Products per row
function luxe_loop_columns() { return 4; }
add_filter( 'loop_shop_columns', 'luxe_loop_columns' );

// Products per page
function luxe_products_per_page() { return 16; }
add_filter( 'loop_shop_per_page', 'luxe_products_per_page', 20 );

// Related products: 4 columns, 4 items
function luxe_related_products_args( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'luxe_related_products_args' );

// Upsells: 4 columns, 4 items
function luxe_upsell_products_args( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
}
add_filter( 'woocommerce_upsell_display_args', 'luxe_upsell_products_args' );

// Move breadcrumbs out of WooCommerce default position
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
add_action( 'luxe_before_shop_content', 'woocommerce_breadcrumb', 10 );

// Custom WooCommerce content wrappers
function luxe_woo_wrapper_start() {
    echo '<div class="woo-content-wrap container">';
}
function luxe_woo_wrapper_end() {
    echo '</div>';
}
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', 'luxe_woo_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content',  'luxe_woo_wrapper_end',   10 );

// Disable default WooCommerce sidebar
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/* ============================================================
   6. CUSTOM PRODUCT BADGES
   ============================================================ */

/**
 * Output a product badge based on status, age, sales, category, or manual meta.
 */
function luxe_product_badge() {
    global $product;
    if ( ! $product ) return;

    // Sale badge (with discount %)
    if ( $product->is_on_sale() ) {
        $percentage = '';
        $regular    = (float) $product->get_regular_price();
        $sale       = (float) $product->get_sale_price();
        if ( $regular && $sale ) {
            $percentage = ' -' . round( ( ( $regular - $sale ) / $regular ) * 100 ) . '%';
        }
        echo '<span class="product-badge product-badge--sale">'
            . esc_html__( 'Sale', 'luxe-beauty' )
            . esc_html( $percentage )
            . '</span>';
        return;
    }

    // New badge — within last 30 days
    $created = get_the_date( 'U', $product->get_id() );
    if ( ( time() - (int) $created ) < ( 30 * DAY_IN_SECONDS ) ) {
        echo '<span class="product-badge product-badge--new">'
            . esc_html__( 'New', 'luxe-beauty' )
            . '</span>';
        return;
    }

    // Bestseller badge — 50+ total sales
    if ( (int) $product->get_total_sales() >= 50 ) {
        echo '<span class="product-badge product-badge--bestseller">'
            . esc_html__( 'Bestseller', 'luxe-beauty' )
            . '</span>';
        return;
    }

    // Luxury badge — product in luxury category/tag
    if ( has_term( 'luxury', 'product_cat', $product->get_id() )
        || has_term( 'luxury', 'product_tag', $product->get_id() ) ) {
        echo '<span class="product-badge product-badge--luxury">LUXE</span>';
        return;
    }

    // Manual badge via custom meta
    $manual = get_post_meta( $product->get_id(), '_luxe_badge', true );
    if ( $manual ) {
        $map = array(
            'new'        => 'product-badge--new',
            'bestseller' => 'product-badge--bestseller',
            'luxury'     => 'product-badge--luxury',
            'sale'       => 'product-badge--sale',
        );
        $cls = isset( $map[ strtolower( $manual ) ] ) ? $map[ strtolower( $manual ) ] : 'product-badge--new';
        echo '<span class="product-badge ' . esc_attr( $cls ) . '">' . esc_html( $manual ) . '</span>';
    }
}
add_action( 'woocommerce_before_shop_loop_item_title', 'luxe_product_badge', 5 );

/* ============================================================
   7. ADMIN META BOX — MANUAL BADGE
   ============================================================ */
function luxe_add_badge_meta_box() {
    add_meta_box(
        'luxe_badge_meta',
        esc_html__( 'Luxe — Product Badge', 'luxe-beauty' ),
        'luxe_badge_meta_box_html',
        'product', 'side', 'default'
    );
}
add_action( 'add_meta_boxes', 'luxe_add_badge_meta_box' );

function luxe_badge_meta_box_html( $post ) {
    $badge = get_post_meta( $post->ID, '_luxe_badge', true );
    wp_nonce_field( 'luxe_save_badge', 'luxe_badge_nonce' );
    ?>
    <p>
        <label for="luxe_badge"><?php esc_html_e( 'Badge text (leave blank to hide):', 'luxe-beauty' ); ?></label>
        <input type="text" id="luxe_badge" name="luxe_badge"
               value="<?php echo esc_attr( $badge ); ?>"
               style="width:100%;margin-top:6px;"
               placeholder="NEW | BESTSELLER | LUXURY | SALE" />
    </p>
    <?php
}

function luxe_save_badge_meta( $post_id ) {
    if ( ! isset( $_POST['luxe_badge_nonce'] ) ) return;
    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['luxe_badge_nonce'] ) ), 'luxe_save_badge' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    if ( isset( $_POST['luxe_badge'] ) ) {
        $badge = sanitize_text_field( wp_unslash( $_POST['luxe_badge'] ) );
        $badge ? update_post_meta( $post_id, '_luxe_badge', $badge )
               : delete_post_meta( $post_id, '_luxe_badge' );
    }
}
add_action( 'save_post', 'luxe_save_badge_meta' );

/* ============================================================
   8. CUSTOMIZER
   ============================================================ */
function luxe_customizer( $wp_customize ) {

    $wp_customize->add_panel( 'luxe_panel', array(
        'title'    => esc_html__( 'Luxe Beauty', 'luxe-beauty' ),
        'priority' => 10,
    ) );

    /* — Announcement Bar — */
    $wp_customize->add_section( 'luxe_announcement', array(
        'title' => esc_html__( 'Announcement Bar', 'luxe-beauty' ),
        'panel' => 'luxe_panel',
    ) );
    $wp_customize->add_setting( 'luxe_announcement_text', array(
        'default'           => 'Chanel ✦ Dior ✦ YSL ✦ Lancôme ✦ Givenchy ✦ Free Shipping on orders over $150',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'luxe_announcement_text', array(
        'label'   => esc_html__( 'Announcement Bar Text', 'luxe-beauty' ),
        'section' => 'luxe_announcement',
        'type'    => 'textarea',
    ) );

    /* — Hero Section — */
    $wp_customize->add_section( 'luxe_hero', array(
        'title' => esc_html__( 'Hero Section', 'luxe-beauty' ),
        'panel' => 'luxe_panel',
    ) );
    $hero_fields = array(
        'luxe_hero_kicker'   => array( 'Elegance in Every Detail',     'Eyebrow Text' ),
        'luxe_hero_title'    => array( 'Discover the World of',               'Headline Line 1' ),
        'luxe_hero_title_hl' => array( 'Luxury Beauty',            'Headline Line 2 (gold)' ),
        'luxe_hero_subtitle' => array( 'Discover the world\'s finest fragrances & skincare from the most prestigious beauty houses — a unique sensory journey curated with exceptional care.', 'Description Text' ),
        'luxe_hero_btn_1'    => array( 'Shop Now',              'Button 1 Text' ),
        'luxe_hero_btn_2'    => array( 'Explore the Collection',         'Button 2 Text' ),
    );
    foreach ( $hero_fields as $key => $data ) {
        $wp_customize->add_setting( $key, array(
            'default'           => $data[0],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( $key, array(
            'label'   => esc_html__( $data[1], 'luxe-beauty' ),
            'section' => 'luxe_hero',
            'type'    => 'text',
        ) );
    }

    /* — Brand Colours — */
    $wp_customize->add_section( 'luxe_colors', array(
        'title' => esc_html__( 'Brand Colours', 'luxe-beauty' ),
        'panel' => 'luxe_panel',
    ) );
    $colors = array(
        'luxe_color_gold'  => array( '#C9A96E', 'Gold Colour' ),
        'luxe_color_rose'  => array( '#E8B4B8', 'Rose Colour' ),
        'luxe_color_black' => array( '#0D0D0D', 'Background Colour' ),
    );
    foreach ( $colors as $key => $data ) {
        $wp_customize->add_setting( $key, array(
            'default'           => $data[0],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control(
            new WP_Customize_Color_Control( $wp_customize, $key, array(
                'label'   => esc_html__( $data[1], 'luxe-beauty' ),
                'section' => 'luxe_colors',
            ) )
        );
    }

    /* — Social Media — */
    $wp_customize->add_section( 'luxe_social', array(
        'title' => esc_html__( 'Social Media Links', 'luxe-beauty' ),
        'panel' => 'luxe_panel',
    ) );
    $socials = array(
        'luxe_social_instagram' => 'Instagram URL',
        'luxe_social_tiktok'    => 'TikTok URL',
        'luxe_social_twitter'   => 'Twitter / X URL',
        'luxe_social_facebook'  => 'Facebook URL',
        'luxe_social_snapchat'  => 'Snapchat URL',
        'luxe_social_youtube'   => 'YouTube URL',
    );
    foreach ( $socials as $key => $label ) {
        $wp_customize->add_setting( $key, array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( $key, array(
            'label'   => esc_html__( $label, 'luxe-beauty' ),
            'section' => 'luxe_social',
            'type'    => 'url',
        ) );
    }

    /* — Contact Info — */
    $wp_customize->add_section( 'luxe_contact', array(
        'title' => esc_html__( 'Contact Information', 'luxe-beauty' ),
        'panel' => 'luxe_panel',
    ) );
    $contacts = array(
        'luxe_phone'    => array( '+33 1 40 00 00 00', 'Phone Number' ),
        'luxe_email'    => array( 'care@luxebeauty.com', 'Email Address' ),
        'luxe_address'  => array( 'Paris, France', 'Address' ),
        'luxe_whatsapp' => array( '33140000000', 'WhatsApp (digits only)' ),
    );
    foreach ( $contacts as $key => $data ) {
        $wp_customize->add_setting( $key, array(
            'default'           => $data[0],
            'sanitize_callback' => 'sanitize_text_field',
        ) );
        $wp_customize->add_control( $key, array(
            'label'   => esc_html__( $data[1], 'luxe-beauty' ),
            'section' => 'luxe_contact',
            'type'    => 'text',
        ) );
    }

    /* — Footer — */
    $wp_customize->add_section( 'luxe_footer', array(
        'title' => esc_html__( 'Footer Settings', 'luxe-beauty' ),
        'panel' => 'luxe_panel',
    ) );
    $wp_customize->add_setting( 'luxe_footer_about', array(
        'default'           => 'The house of luxury beauty — curating the world's finest fragrances and skincare from the most prestigious fashion houses.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'luxe_footer_about', array(
        'label'   => esc_html__( 'About Us Text', 'luxe-beauty' ),
        'section' => 'luxe_footer',
        'type'    => 'textarea',
    ) );
    $wp_customize->add_setting( 'luxe_copyright', array(
        'default'           => '© ' . gmdate( 'Y' ) . ' Luxe Beauty — All rights reserved',
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'luxe_copyright', array(
        'label'   => esc_html__( 'Copyright Text', 'luxe-beauty' ),
        'section' => 'luxe_footer',
        'type'    => 'text',
    ) );
}
add_action( 'customize_register', 'luxe_customizer' );

/* ============================================================
   9. CUSTOMIZER LIVE CSS
   ============================================================ */
function luxe_customizer_css() {
    $gold  = get_theme_mod( 'luxe_color_gold',  '#C9A96E' );
    $rose  = get_theme_mod( 'luxe_color_rose',  '#E8B4B8' );
    $black = get_theme_mod( 'luxe_color_black', '#0D0D0D' );

    wp_add_inline_style( 'luxe-style', sprintf(
        ':root { --gold: %s; --rose: %s; --black: %s; }',
        sanitize_hex_color( $gold ),
        sanitize_hex_color( $rose ),
        sanitize_hex_color( $black )
    ) );
}
add_action( 'wp_enqueue_scripts', 'luxe_customizer_css', 20 );

/* ============================================================
   10. TEMPLATE HELPERS
   ============================================================ */

/** Return array of social links from Customizer. */
function luxe_get_social_links() {
    return array(
        'instagram' => array( 'url' => get_theme_mod( 'luxe_social_instagram', '#' ), 'label' => 'Instagram',  'icon' => luxe_icon( 'instagram' ) ),
        'tiktok'    => array( 'url' => get_theme_mod( 'luxe_social_tiktok',    '#' ), 'label' => 'TikTok',   'icon' => luxe_icon( 'tiktok' ) ),
        'twitter'   => array( 'url' => get_theme_mod( 'luxe_social_twitter',   '#' ), 'label' => 'Twitter',     'icon' => luxe_icon( 'twitter' ) ),
        'facebook'  => array( 'url' => get_theme_mod( 'luxe_social_facebook',  '#' ), 'label' => 'Facebook',    'icon' => luxe_icon( 'facebook' ) ),
        'snapchat'  => array( 'url' => get_theme_mod( 'luxe_social_snapchat',  '#' ), 'label' => 'Snapchat',  'icon' => luxe_icon( 'snapchat' ) ),
        'youtube'   => array( 'url' => get_theme_mod( 'luxe_social_youtube',   '#' ), 'label' => 'YouTube',    'icon' => luxe_icon( 'youtube' ) ),
    );
}

/** Cart item count. */
function luxe_cart_count() {
    if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) return 0;
    return WC()->cart->get_cart_contents_count();
}

/** Cart URL helper. */
function luxe_cart_url() {
    return class_exists( 'WooCommerce' ) ? wc_get_cart_url() : home_url( '/cart/' );
}

/** Is WooCommerce active? */
function luxe_is_woo() {
    return class_exists( 'WooCommerce' );
}

/* ============================================================
   11. SVG ICON LIBRARY
   ============================================================ */
function luxe_icon( $name, $extra_class = '' ) {
    $icons = array(
        'cart'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>',
        'search'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>',
        'user'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'heart'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>',
        'close'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
        'arrow-right'=> '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
        'arrow-left' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>',
        'mail'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'phone'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.18 12a19.79 19.79 0 0 1-3.11-8.6A2 2 0 0 1 3.05 1.21H6a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21 16.9z"/></svg>',
        'location'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'star'       => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>',
        'eye'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>',
        'truck'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
        'shield'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'gift'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"/><rect width="20" height="5" x="2" y="7" rx="1"/><path d="M12 22V7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>',
        'check'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'whatsapp'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>',
        'instagram'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>',
        'tiktok'     => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.32 6.32 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34v-7.1a8.16 8.16 0 0 0 4.77 1.52V6.29a4.85 4.85 0 0 1-1-.4z"/></svg>',
        'twitter'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
        'facebook'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
        'snapchat'   => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.206.793c.99 0 4.347.276 5.93 3.821.529 1.193.403 3.219.299 4.847l-.003.06c-.012.18-.022.345-.03.51.075.045.203.09.401.09.3-.016.659-.12 1.033-.301.165-.088.344-.104.464-.104.182 0 .359.029.509.09.45.149.734.479.734.838.015.449-.39.839-1.213 1.168-.089.029-.209.075-.344.119-.45.135-1.139.36-1.333.81-.09.224-.061.524.12.868l.015.015c.06.136 1.526 3.475 4.791 4.014.255.044.435.27.42.509 0 .075-.015.149-.045.225-.24.569-1.273.988-3.146 1.271-.059.091-.12.375-.164.57-.029.179-.074.36-.134.553-.076.271-.27.405-.555.405h-.03a2.086 2.086 0 0 1-.504-.061 6.957 6.957 0 0 0-1.58-.242c-.62 0-1.09.18-1.573.42-.526.27-1.06.54-1.994.54-.34 0-.644-.045-.928-.124-.479-.145-.85-.42-1.214-.695-.478-.36-.913-.675-1.693-.675-.435 0-.93.12-1.634.285a6.91 6.91 0 0 1-1.319.195h-.075c-.3 0-.509-.134-.6-.405a6.772 6.772 0 0 1-.134-.583c-.049-.195-.105-.45-.165-.54-1.873-.284-2.906-.703-3.146-1.271a.477.477 0 0 1-.045-.226c.015-.24.165-.465.42-.509 3.264-.54 4.73-3.879 4.791-4.02l.016-.029c.18-.345.224-.645.12-.869-.195-.45-.884-.675-1.333-.81a4.832 4.832 0 0 1-.376-.12C2.09 10.848 1.67 10.458 1.7 10.01c0-.36.27-.674.705-.839.165-.058.34-.088.51-.088.12 0 .3.016.465.104.373.181.733.285 1.034.301.207 0 .35-.049.405-.09-.008-.165-.019-.33-.03-.51v-.06c-.105-1.628-.23-3.654.3-4.847C6.006 1.07 9.362.793 10.352.793c.061 0 .137.015.195.015.057-.015.12-.015.18-.015z"/></svg>',
        'youtube'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
    );

    $svg = isset( $icons[ $name ] ) ? $icons[ $name ] : '';
    if ( $extra_class ) {
        $svg = str_replace( '<svg', '<svg class="' . esc_attr( $extra_class ) . '"', $svg );
    }
    return $svg;
}

/* ============================================================
   12. BODY CLASSES
   ============================================================ */
function luxe_body_classes( $classes ) {
    if ( luxe_is_woo() && is_woocommerce() ) $classes[] = 'is-woo-page';
    if ( is_rtl() ) $classes[] = 'rtl-layout';
    return $classes;
}
add_filter( 'body_class', 'luxe_body_classes' );

/* ============================================================
   13. TITLE & EXCERPT
   ============================================================ */
add_filter( 'document_title_separator', function() { return '|'; } );
add_filter( 'excerpt_length', function() { return 20; } );
add_filter( 'excerpt_more',   function() { return '…'; } );

/* ============================================================
   14. PERFORMANCE — CLEAN <head>
   ============================================================ */
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10 );
remove_action( 'wp_head',          'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles',  'print_emoji_styles' );

/* ============================================================
   15. PRECONNECT FOR GOOGLE FONTS
   ============================================================ */
add_action( 'wp_head', function () {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );

/* ============================================================
   16. WHATSAPP FLOATING BUTTON
   ============================================================ */
function luxe_whatsapp_button() {
    $number = get_theme_mod( 'luxe_whatsapp', '' );
    if ( ! $number ) return;

    $msg = rawurlencode( __( 'Hello, I would like to inquire about your products', 'luxe-beauty' ) );
    $url = 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $number ) . '?text=' . $msg;
    ?>
    <a href="<?php echo esc_url( $url ); ?>"
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'luxe-beauty' ); ?>"
       style="position:fixed;bottom:2rem;right:2rem;width:54px;height:54px;background:#25D366;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;z-index:500;box-shadow:0 4px 20px rgba(37,211,102,0.4);transition:transform .3s ease;">
        <?php echo luxe_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </a>
    <?php
}
add_action( 'wp_footer', 'luxe_whatsapp_button', 20 );

/* ============================================================
   17. PRODUCT SCHEMA MARKUP
   ============================================================ */
function luxe_product_schema() {
    if ( ! luxe_is_woo() || ! is_product() ) return;

    global $product;
    if ( ! $product ) return;

    $schema = array(
        '@context'    => 'https://schema.org/',
        '@type'       => 'Product',
        'name'        => $product->get_name(),
        'description' => wp_strip_all_tags( $product->get_short_description() ),
        'sku'         => $product->get_sku(),
        'offers'      => array(
            '@type'         => 'Offer',
            'price'         => $product->get_price(),
            'priceCurrency' => get_woocommerce_currency(),
            'availability'  => $product->is_in_stock()
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'url'           => get_permalink(),
        ),
    );

    $img_url = wp_get_attachment_image_url( $product->get_image_id(), 'full' );
    if ( $img_url ) $schema['image'] = $img_url;

    echo '<script type="application/ld+json">' . wp_json_encode( $schema ) . "</script>\n"; // phpcs:ignore
}
add_action( 'wp_head', 'luxe_product_schema' );
