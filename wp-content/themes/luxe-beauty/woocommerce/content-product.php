<?php
/**
 * Content Product – 3D Flip Card Template
 *
 * Renders a single product card with CSS 3D flip effect.
 * Front face: image, name, price, stars.
 * Back face:  quick add-to-cart + quick-view CTA.
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Bail early if no product.
if ( ! $product || ! $product->is_visible() ) {
    return;
}

// ── Gather product data ────────────────────────────────────────────────────
$product_id      = $product->get_id();
$product_link    = get_permalink( $product_id );
$product_name    = $product->get_name();
$product_price   = $product->get_price_html();
$rating          = (float) $product->get_average_rating();
$rating_count    = $product->get_rating_count();
$is_on_sale      = $product->is_on_sale();
$is_new          = ( time() - get_post_time( 'U', false, $product_id ) ) < ( 30 * DAY_IN_SECONDS );
$is_featured     = $product->is_featured();
$cart_url        = '';
$add_to_cart_url = $product->add_to_cart_url();

// Thumbnail
$thumbnail_id  = $product->get_image_id();
$thumb_src     = $thumbnail_id
    ? wp_get_attachment_image_url( $thumbnail_id, 'woocommerce_thumbnail' )
    : wc_placeholder_img_src( 'woocommerce_thumbnail' );
$thumb_src_lg  = $thumbnail_id
    ? wp_get_attachment_image_url( $thumbnail_id, 'woocommerce_single' )
    : $thumb_src;
$thumb_alt     = get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ) ?: $product_name;

// Badge label
$badge = '';
if ( $is_on_sale )     $badge = 'Sale';
elseif ( $is_new )     $badge = 'New';
elseif ( $is_featured ) $badge = 'Featured';

// ── Star rating helper ─────────────────────────────────────────────────────
function luxe_stars( $rating, $max = 5 ) {
    $stars = '';
    for ( $i = 1; $i <= $max; $i++ ) {
        $class  = $i <= $rating ? 'star' : 'star empty';
        $stars .= '<span class="' . $class . '">&#9733;</span>';
    }
    return $stars;
}
?>

<article class="product-card" data-product-id="<?php echo esc_attr( $product_id ); ?>">
  <div class="product-card__inner">

    <!-- ── FRONT FACE ─────────────────────────────────────────────────── -->
    <div class="product-card__front">

      <!-- Image -->
      <a href="<?php echo esc_url( $product_link ); ?>" class="product-card__image" tabindex="-1" aria-hidden="true">
        <img
          src="<?php echo esc_url( $thumb_src ); ?>"
          alt="<?php echo esc_attr( $thumb_alt ); ?>"
          loading="lazy"
          width="400"
          height="400">
        <?php if ( $badge ) : ?>
          <span class="product-card__badge"><?php echo esc_html( $badge ); ?></span>
        <?php endif; ?>
      </a>

      <!-- Info -->
      <div class="product-card__info">

        <a href="<?php echo esc_url( $product_link ); ?>" class="product-card__name-link" style="text-decoration:none">
          <h3 class="product-card__name"><?php echo esc_html( $product_name ); ?></h3>
        </a>

        <?php
        // Show English name if stored in a custom field (optional)
        $en_name = get_post_meta( $product_id, '_product_name_en', true );
        if ( $en_name ) :
        ?>
        <p class="product-card__name-en"><?php echo esc_html( $en_name ); ?></p>
        <?php endif; ?>

        <div class="product-card__price"><?php echo wp_kses_post( $product_price ); ?></div>

        <?php if ( $rating_count > 0 ) : ?>
        <div class="product-card__stars" aria-label="Rating: <?php echo esc_attr( number_format( $rating, 1 ) ); ?> out of 5">
          <?php echo luxe_stars( round( $rating ) ); ?>
        </div>
        <?php else : ?>
        <div class="product-card__stars" aria-label="No reviews yet">
          <?php echo luxe_stars( 0 ); ?>
        </div>
        <?php endif; ?>

      </div><!-- .product-card__info -->
    </div><!-- .product-card__front -->

    <!-- ── BACK FACE ──────────────────────────────────────────────────── -->
    <div class="product-card__back">

      <img
        class="product-card__back-img"
        src="<?php echo esc_url( $thumb_src_lg ); ?>"
        alt="<?php echo esc_attr( $thumb_alt ); ?>"
        loading="lazy">

      <h3 class="product-card__back-name"><?php echo esc_html( $product_name ); ?></h3>

      <div class="product-card__back-price"><?php echo wp_kses_post( $product_price ); ?></div>

      <?php if ( $rating_count > 0 ) : ?>
      <div class="product-card__back-rating">
        <?php echo luxe_stars( round( $rating ) ); ?>
      </div>
      <?php endif; ?>

      <div class="product-card__back-actions">

        <?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
          <?php
          // Simple product – direct add-to-cart with nonce
          $cart_nonce = wp_create_nonce( 'add-to-cart-nonce' );
          ?>
          <a href="<?php echo esc_url( $add_to_cart_url ); ?>"
             class="btn-add-cart add_to_cart_button ajax_add_to_cart"
             data-product_id="<?php echo esc_attr( $product_id ); ?>"
             data-quantity="1"
             data-nonce="<?php echo esc_attr( $cart_nonce ); ?>"
             aria-label="<?php esc_attr_e( 'Add to Cart', 'luxe-beauty' ); ?>"
             rel="nofollow">
            <?php esc_html_e( 'Add to Cart', 'luxe-beauty' ); ?>
          </a>
        <?php elseif ( $product->is_type( 'variable' ) ) : ?>
          <a href="<?php echo esc_url( $product_link ); ?>"
             class="btn-add-cart"
             aria-label="<?php esc_attr_e( 'Select options', 'luxe-beauty' ); ?>">
            <?php esc_html_e( 'Select Options', 'luxe-beauty' ); ?>
          </a>
        <?php elseif ( ! $product->is_in_stock() ) : ?>
          <span class="btn-add-cart" style="opacity:.5;cursor:default;">
            <?php esc_html_e( 'Out of Stock', 'luxe-beauty' ); ?>
          </span>
        <?php else : ?>
          <a href="<?php echo esc_url( $product_link ); ?>" class="btn-add-cart">
            <?php esc_html_e( 'View Product', 'luxe-beauty' ); ?>
          </a>
        <?php endif; ?>

        <a href="<?php echo esc_url( $product_link ); ?>"
           class="btn-quick-view"
           aria-label="<?php esc_attr_e( 'Quick View', 'luxe-beauty' ); ?>">
          <?php esc_html_e( 'Quick View', 'luxe-beauty' ); ?>
        </a>

      </div><!-- .product-card__back-actions -->

    </div><!-- .product-card__back -->

  </div><!-- .product-card__inner -->
</article><!-- .product-card -->
