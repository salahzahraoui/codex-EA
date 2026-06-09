<?php
/**
 * Single Product Template – Luxe Beauty
 *
 * Full luxury single product page with:
 * - 3D zoom image gallery
 * - Custom quantity selector
 * - Animated shimmer add-to-cart
 * - Wishlist button
 * - Product tabs (Description, Ingredients, Reviews)
 * - Related products carousel (Swiper.js)
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product ) {
    $product = wc_get_product( get_the_ID() );
}
if ( ! $product ) return;

// ── Product data ───────────────────────────────────────────────────────────
$product_id     = $product->get_id();
$product_name   = $product->get_name();
$en_name        = get_post_meta( $product_id, '_product_name_en', true );
$product_price  = $product->get_price_html();
$short_desc     = $product->get_short_description();
$description    = $product->get_description();
$ingredients    = get_post_meta( $product_id, '_ingredients', true );
$sku            = $product->get_sku();
$rating         = (float) $product->get_average_rating();
$rating_count   = $product->get_rating_count();
$in_stock       = $product->is_in_stock();
$is_on_sale     = $product->is_on_sale();
$categories     = get_the_terms( $product_id, 'product_cat' );
$tags           = get_the_terms( $product_id, 'product_tag' );

// Gallery images
$gallery_ids   = $product->get_gallery_image_ids();
$main_image_id = $product->get_image_id();
if ( $main_image_id ) array_unshift( $gallery_ids, $main_image_id );
if ( empty( $gallery_ids ) ) $gallery_ids = array( 0 ); // placeholder fallback

// ── Helper: star rendering ─────────────────────────────────────────────────
function luxe_stars_single( $rating, $max = 5 ) {
    $out = '';
    for ( $i = 1; $i <= $max; $i++ ) {
        $class = $i <= $rating ? 'star' : 'star empty';
        $out  .= '<span class="' . $class . '">&#9733;</span>';
    }
    return $out;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php the_title(); ?> – <?php bloginfo('name'); ?></title>

<!-- ── CDN Libraries ───────────────────────────────────────────────────────── -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════════════════════════════════════
   LUXE BEAUTY – SINGLE PRODUCT STYLES
   ═══════════════════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --gold-light:  #C9A96E;
  --gold-dark:   #B8973E;
  --black-deep:  #0D0D0D;
  --black-soft:  #1A1A1A;
  --white:       #FAFAFA;
  --rose:        #E8B4B8;
  --grey-light:  #F0EDE8;
  --grey-mid:    #C4B99A;
  --font-arabic: 'Noto Naskh Arabic', serif;
  --font-latin:  'Cormorant Garamond', serif;
  --tr:          0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

body {
  background: var(--white);
  color: var(--black-deep);
  font-family: var(--font-arabic);
  direction: rtl;
}

/* ── BREADCRUMB ──────────────────────────────────────────────────────────── */
.luxe-breadcrumb {
  background: var(--grey-light);
  padding: 0.75rem 5vw;
  border-bottom: 1px solid rgba(201,169,110,0.2);
  font-size: 0.8rem;
  color: var(--grey-mid);
}
.luxe-breadcrumb a { color: var(--gold-dark); text-decoration: none; }
.luxe-breadcrumb a:hover { color: var(--black-soft); }

/* ── PRODUCT LAYOUT ──────────────────────────────────────────────────────── */
.product-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 5vw;
  max-width: 1300px;
  margin: 0 auto;
  padding: 4rem 5vw;
}

@media (max-width: 900px) {
  .product-layout { grid-template-columns: 1fr; padding: 2rem 1.25rem; }
}

/* ═══════════════════════════════════════════════════════════════════════════
   GALLERY
   ═══════════════════════════════════════════════════════════════════════════ */
.gallery-column { position: relative; }

.gallery-main {
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(201,169,110,0.2);
  background: var(--grey-light);
  aspect-ratio: 1;
  cursor: zoom-in;
}

.gallery-main__img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
  transform-origin: center center;
}

/* 3-D zoom on hover */
.gallery-main:hover .gallery-main__img { transform: scale(1.08); }

/* Zoom lens overlay */
.gallery-zoom-lens {
  position: absolute;
  inset: 0;
  pointer-events: none;
  background: radial-gradient(circle at var(--mx,50%) var(--my,50%),
    rgba(201,169,110,0.08) 0%, transparent 60%);
  mix-blend-mode: screen;
  opacity: 0;
  transition: opacity 0.2s;
}
.gallery-main:hover .gallery-zoom-lens { opacity: 1; }

/* Badge on main image */
.gallery-sale-badge {
  position: absolute;
  top: 1.25rem;
  right: 1.25rem;
  background: linear-gradient(135deg, var(--gold-light), var(--gold-dark));
  color: var(--black-deep);
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.12em;
  padding: 0.3rem 0.75rem;
  z-index: 2;
}

/* Thumbnails */
.gallery-thumbs {
  display: flex;
  gap: 0.75rem;
  margin-top: 1rem;
  flex-wrap: wrap;
}

.gallery-thumb {
  width: 72px;
  height: 72px;
  border: 2px solid transparent;
  overflow: hidden;
  cursor: pointer;
  background: var(--grey-light);
  flex-shrink: 0;
  transition: border-color var(--tr);
}
.gallery-thumb:hover,
.gallery-thumb.active { border-color: var(--gold-light); }

.gallery-thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

/* ═══════════════════════════════════════════════════════════════════════════
   PRODUCT DETAILS
   ═══════════════════════════════════════════════════════════════════════════ */
.details-column { display: flex; flex-direction: column; gap: 1.5rem; }

/* Eyebrow / category */
.product-eyebrow {
  font-family: var(--font-latin);
  font-size: 0.72rem;
  letter-spacing: 0.35em;
  color: var(--gold-light);
  text-transform: uppercase;
}

/* Title */
.product-title {
  font-size: clamp(1.8rem, 3.5vw, 2.8rem);
  font-weight: 300;
  line-height: 1.2;
  color: var(--black-deep);
}

.product-title-en {
  font-family: var(--font-latin);
  font-size: 1rem;
  color: var(--grey-mid);
  font-style: italic;
  margin-top: 0.25rem;
}

/* Rating row */
.product-rating-row {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.stars-row { display: flex; gap: 3px; direction: ltr; }
.star       { color: var(--gold-light); font-size: 0.9rem; }
.star.empty { color: var(--grey-light); }

.rating-count {
  font-size: 0.8rem;
  color: var(--grey-mid);
}

.rating-count a { color: var(--gold-dark); text-decoration: none; }

/* Divider */
.product-divider {
  width: 100%;
  height: 1px;
  background: linear-gradient(90deg, var(--gold-light), transparent);
  opacity: 0.4;
}

/* Price */
.product-price {
  font-size: 2rem;
  font-weight: 600;
  color: var(--gold-dark);
  letter-spacing: 0.03em;
}

.product-price del {
  font-size: 1.2rem;
  color: var(--grey-mid);
  font-weight: 400;
  margin-inline-start: 0.5rem;
}

/* Short description */
.product-short-desc {
  font-size: 0.95rem;
  line-height: 1.85;
  color: var(--black-soft);
  opacity: 0.85;
}

/* ── QUANTITY SELECTOR ───────────────────────────────────────────────────── */
.product-form { }

.quantity-row {
  display: flex;
  align-items: center;
  gap: 1.25rem;
  flex-wrap: wrap;
}

.qty-label {
  font-size: 0.8rem;
  letter-spacing: 0.15em;
  color: var(--grey-mid);
  text-transform: uppercase;
}

.qty-selector {
  display: flex;
  align-items: center;
  border: 1px solid rgba(201,169,110,0.5);
  overflow: hidden;
}

.qty-btn {
  width: 40px;
  height: 48px;
  background: var(--grey-light);
  border: none;
  font-size: 1.2rem;
  color: var(--gold-dark);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background var(--tr), color var(--tr);
  user-select: none;
}
.qty-btn:hover { background: var(--gold-light); color: var(--black-deep); }

.qty-input {
  width: 56px;
  height: 48px;
  border: none;
  border-right: 1px solid rgba(201,169,110,0.5);
  border-left: 1px solid rgba(201,169,110,0.5);
  text-align: center;
  font-family: var(--font-arabic);
  font-size: 1rem;
  color: var(--black-deep);
  background: var(--white);
  outline: none;
  -moz-appearance: textfield;
}
.qty-input::-webkit-inner-spin-button,
.qty-input::-webkit-outer-spin-button { -webkit-appearance: none; }

/* ── ADD TO CART BUTTON (shimmer) ────────────────────────────────────────── */
.btn-add-to-cart-main {
  position: relative;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  padding: 1rem 2.5rem;
  background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold-dark) 50%, var(--gold-light) 100%);
  background-size: 200% 100%;
  color: var(--black-deep);
  border: none;
  font-family: var(--font-arabic);
  font-size: 0.95rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  cursor: pointer;
  transition: background-position 0.6s ease, transform 0.2s;
  text-decoration: none;
  white-space: nowrap;
}

.btn-add-to-cart-main::after {
  content: '';
  position: absolute;
  top: -50%;
  left: -75%;
  width: 50%;
  height: 200%;
  background: linear-gradient(105deg, transparent, rgba(255,255,255,0.4), transparent);
  transform: skewX(-15deg);
  transition: left 0.7s ease;
}

.btn-add-to-cart-main:hover { background-position: right center; transform: translateY(-2px); }
.btn-add-to-cart-main:hover::after { left: 130%; }
.btn-add-to-cart-main:active { transform: translateY(0); }

.btn-add-to-cart-main .cart-icon { font-size: 1rem; }

/* ── WISHLIST BUTTON ─────────────────────────────────────────────────────── */
.btn-wishlist {
  width: 52px;
  height: 52px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(201,169,110,0.5);
  background: transparent;
  color: var(--gold-light);
  font-size: 1.3rem;
  cursor: pointer;
  transition: background var(--tr), color var(--tr), border-color var(--tr);
  flex-shrink: 0;
}
.btn-wishlist:hover,
.btn-wishlist.is-wished {
  background: var(--rose);
  border-color: var(--rose);
  color: #fff;
}

/* ── CTA ROW ─────────────────────────────────────────────────────────────── */
.cta-row {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex-wrap: wrap;
}

/* ── PRODUCT META ────────────────────────────────────────────────────────── */
.product-meta {
  border-top: 1px solid rgba(201,169,110,0.2);
  padding-top: 1.25rem;
  font-size: 0.82rem;
  color: var(--grey-mid);
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}
.product-meta span { color: var(--black-soft); }
.product-meta a     { color: var(--gold-dark); text-decoration: none; }

/* ── STOCK BADGE ─────────────────────────────────────────────────────────── */
.stock-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.78rem;
  font-weight: 600;
  letter-spacing: 0.08em;
}
.stock-badge::before {
  content: '';
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: currentColor;
}
.stock-badge.in-stock  { color: #4caf50; }
.stock-badge.out-stock { color: #f44336; }

/* ═══════════════════════════════════════════════════════════════════════════
   PRODUCT TABS
   ═══════════════════════════════════════════════════════════════════════════ */
.product-tabs-section {
  max-width: 1300px;
  margin: 0 auto;
  padding: 0 5vw 5rem;
}

.tabs-nav {
  display: flex;
  gap: 0;
  border-bottom: 2px solid rgba(201,169,110,0.2);
  margin-bottom: 2.5rem;
  overflow-x: auto;
}

.tab-btn {
  padding: 1rem 2rem;
  background: none;
  border: none;
  border-bottom: 2px solid transparent;
  margin-bottom: -2px;
  font-family: var(--font-arabic);
  font-size: 0.9rem;
  letter-spacing: 0.1em;
  color: var(--grey-mid);
  cursor: pointer;
  white-space: nowrap;
  transition: color var(--tr), border-color var(--tr);
}
.tab-btn.active,
.tab-btn:hover { color: var(--gold-dark); border-bottom-color: var(--gold-light); }

.tab-pane { display: none; animation: fadeTab 0.4s ease; }
.tab-pane.active { display: block; }

@keyframes fadeTab { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

.tab-content-inner {
  font-size: 0.95rem;
  line-height: 2;
  color: var(--black-soft);
  max-width: 800px;
}

.tab-content-inner h3 {
  font-size: 1.2rem;
  font-weight: 500;
  color: var(--black-deep);
  margin-bottom: 1rem;
}

.tab-content-inner ul {
  list-style: none;
  padding: 0;
}

.tab-content-inner ul li {
  padding: 0.4rem 0;
  border-bottom: 1px solid rgba(201,169,110,0.15);
  display: flex;
  align-items: flex-start;
  gap: 0.6rem;
}

.tab-content-inner ul li::before {
  content: '◆';
  color: var(--gold-light);
  font-size: 0.5rem;
  margin-top: 0.6rem;
  flex-shrink: 0;
}

/* ── REVIEWS TAB ─────────────────────────────────────────────────────────── */
.reviews-list { display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 2rem; }

.review-card {
  border: 1px solid rgba(201,169,110,0.2);
  padding: 1.5rem;
  background: var(--white);
}

.review-card__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 0.75rem;
}

.review-card__author { font-weight: 600; color: var(--black-deep); font-size: 0.9rem; }
.review-card__date   { font-size: 0.75rem; color: var(--grey-mid); }

.review-card__stars { display: flex; gap: 2px; direction: ltr; margin-bottom: 0.75rem; }

.review-card__text { font-size: 0.9rem; line-height: 1.8; color: var(--black-soft); }

/* ═══════════════════════════════════════════════════════════════════════════
   RELATED PRODUCTS CAROUSEL
   ═══════════════════════════════════════════════════════════════════════════ */
.related-section {
  background: var(--grey-light);
  padding: 5rem 5vw;
}

.section-header {
  text-align: center;
  margin-bottom: 3rem;
}

.section-eyebrow {
  font-family: var(--font-latin);
  font-size: 0.72rem;
  letter-spacing: 0.4em;
  color: var(--gold-light);
  text-transform: uppercase;
  display: block;
  margin-bottom: 0.75rem;
}

.section-title {
  font-size: clamp(1.6rem, 3vw, 2.5rem);
  font-weight: 300;
  color: var(--black-deep);
  margin-bottom: 1rem;
}

.section-divider {
  width: 60px;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold-light), transparent);
  margin: 0 auto;
}

/* Swiper overrides */
.related-swiper { padding-bottom: 3rem !important; overflow: visible; }

.related-swiper .swiper-slide { height: auto; }

.related-swiper .swiper-pagination-bullet {
  background: var(--gold-light);
  opacity: 0.4;
}
.related-swiper .swiper-pagination-bullet-active { opacity: 1; }

.swiper-btn {
  width: 44px;
  height: 44px;
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.4);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gold-dark);
  font-size: 1rem;
  cursor: pointer;
  transition: background var(--tr), border-color var(--tr);
  flex-shrink: 0;
}
.swiper-btn:hover { background: var(--gold-light); border-color: var(--gold-light); color: var(--black-deep); }

.related-nav {
  display: flex;
  justify-content: center;
  gap: 1rem;
  margin-top: 1.5rem;
}

/* ── Related card (mini) ─────────────────────────────────────────────────── */
.rel-card {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.18);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  height: 100%;
  transition: box-shadow var(--tr), transform var(--tr);
}
.rel-card:hover { box-shadow: 0 12px 40px rgba(0,0,0,0.1); transform: translateY(-4px); }

.rel-card__img-wrap { overflow: hidden; aspect-ratio: 1; background: var(--grey-light); }
.rel-card__img-wrap img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
}
.rel-card:hover .rel-card__img-wrap img { transform: scale(1.06); }

.rel-card__info { padding: 1rem; flex: 1; display: flex; flex-direction: column; gap: 0.4rem; }

.rel-card__name {
  font-size: 0.9rem;
  font-weight: 500;
  color: var(--black-deep);
  line-height: 1.3;
  text-decoration: none;
  display: block;
}
.rel-card__name:hover { color: var(--gold-dark); }

.rel-card__price { font-size: 0.95rem; color: var(--gold-dark); font-weight: 600; }

.rel-card__stars { display: flex; gap: 2px; direction: ltr; }

.rel-card__btn {
  display: block;
  width: 100%;
  padding: 0.65rem;
  background: var(--black-deep);
  color: var(--gold-light);
  border: none;
  font-family: var(--font-arabic);
  font-size: 0.8rem;
  text-align: center;
  cursor: pointer;
  text-decoration: none;
  letter-spacing: 0.08em;
  transition: background var(--tr);
}
.rel-card__btn:hover { background: var(--gold-light); color: var(--black-deep); }

/* ── Responsive ──────────────────────────────────────────────────────────── */
@media (max-width: 600px) {
  .product-price { font-size: 1.5rem; }
  .btn-add-to-cart-main { padding: 0.85rem 1.5rem; font-size: 0.88rem; }
  .tabs-nav { gap: 0; }
  .tab-btn { padding: 0.75rem 1.25rem; font-size: 0.82rem; }
}
</style>
</head>

<body <?php body_class('single-product-page'); ?>>

<?php
// Breadcrumb
$breadcrumb_args = array(
    'delimiter' => ' &rsaquo; ',
    'home'      => __( 'Home', 'luxe-beauty' ),
);
?>
<div class="luxe-breadcrumb">
  <?php if ( function_exists('woocommerce_breadcrumb') ) woocommerce_breadcrumb( $breadcrumb_args ); ?>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════════
     PRODUCT MAIN
     ═══════════════════════════════════════════════════════════════════════════ -->
<div class="product-layout" itemscope itemtype="https://schema.org/Product">

  <!-- ── GALLERY COLUMN ──────────────────────────────────────────────────── -->
  <div class="gallery-column" id="galleryColumn">

    <!-- Main image -->
    <div class="gallery-main" id="galleryMain">
      <?php
      $first_id = reset( $gallery_ids );
      $first_src = $first_id
          ? wp_get_attachment_image_url( $first_id, 'woocommerce_single' )
          : wc_placeholder_img_src();
      $first_alt = $first_id
          ? ( get_post_meta( $first_id, '_wp_attachment_image_alt', true ) ?: $product_name )
          : $product_name;
      ?>
      <img class="gallery-main__img" id="mainImage"
           src="<?php echo esc_url( $first_src ); ?>"
           alt="<?php echo esc_attr( $first_alt ); ?>"
           itemprop="image">
      <div class="gallery-zoom-lens" id="zoomLens"></div>
      <?php if ( $is_on_sale ) : ?>
        <div class="gallery-sale-badge">Sale</div>
      <?php endif; ?>
    </div>

    <!-- Thumbnails -->
    <?php if ( count( $gallery_ids ) > 1 ) : ?>
    <div class="gallery-thumbs" id="galleryThumbs">
      <?php foreach ( $gallery_ids as $idx => $img_id ) :
        $tsrc = $img_id
            ? wp_get_attachment_image_url( $img_id, 'thumbnail' )
            : wc_placeholder_img_src('thumbnail');
        $fsrc = $img_id
            ? wp_get_attachment_image_url( $img_id, 'woocommerce_single' )
            : wc_placeholder_img_src();
        $talt = $img_id
            ? ( get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: $product_name )
            : $product_name;
      ?>
      <div class="gallery-thumb <?php echo $idx === 0 ? 'active' : ''; ?>"
           data-full="<?php echo esc_url( $fsrc ); ?>"
           data-alt="<?php echo esc_attr( $talt ); ?>"
           onclick="switchImage(this)"
           role="button"
           tabindex="0"
           aria-label="<?php printf( esc_attr__( 'Product image %d', 'luxe-beauty' ), $idx + 1 ); ?>">
        <img src="<?php echo esc_url( $tsrc ); ?>" alt="<?php echo esc_attr( $talt ); ?>" loading="lazy">
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div><!-- .gallery-column -->

  <!-- ── DETAILS COLUMN ──────────────────────────────────────────────────── -->
  <div class="details-column">

    <!-- Eyebrow category -->
    <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
    <p class="product-eyebrow">
      <?php
      $cat_links = array_map(
          fn( $cat ) => '<a href="' . esc_url( get_term_link( $cat ) ) . '" style="color:inherit;text-decoration:none">' . esc_html( $cat->name ) . '</a>',
          $categories
      );
      echo implode( ' &bull; ', $cat_links );
      ?>
    </p>
    <?php endif; ?>

    <!-- Title -->
    <div>
      <h1 class="product-title" itemprop="name"><?php echo esc_html( $product_name ); ?></h1>
      <?php if ( $en_name ) : ?>
        <p class="product-title-en"><?php echo esc_html( $en_name ); ?></p>
      <?php endif; ?>
    </div>

    <!-- Rating row -->
    <div class="product-rating-row"
         itemprop="aggregateRating"
         itemscope
         itemtype="https://schema.org/AggregateRating">
      <div class="stars-row" aria-label="Rating: <?php echo esc_attr( number_format( $rating, 1 ) ); ?> out of 5">
        <?php echo luxe_stars_single( round( $rating ) ); ?>
        <meta itemprop="ratingValue" content="<?php echo esc_attr( $rating ); ?>">
        <meta itemprop="reviewCount" content="<?php echo esc_attr( $rating_count ); ?>">
      </div>
      <span class="rating-count">
        (<a href="#tab-reviews"><?php printf( _n( '%d review', '%d reviews', $rating_count, 'luxe-beauty' ), $rating_count ); ?></a>)
      </span>
      <?php if ( $sku ) : ?>
        <span class="rating-count">| SKU: <span itemprop="sku"><?php echo esc_html( $sku ); ?></span></span>
      <?php endif; ?>
    </div>

    <div class="product-divider"></div>

    <!-- Price -->
    <div class="product-price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
      <?php echo wp_kses_post( $product_price ); ?>
      <meta itemprop="priceCurrency" content="SAR">
      <meta itemprop="availability" content="https://schema.org/<?php echo $in_stock ? 'InStock' : 'OutOfStock'; ?>">
      <link itemprop="url" href="<?php the_permalink(); ?>">
    </div>

    <!-- Stock badge -->
    <div>
      <?php if ( $in_stock ) : ?>
        <span class="stock-badge in-stock">In Stock</span>
      <?php else : ?>
        <span class="stock-badge out-stock">Out of Stock</span>
      <?php endif; ?>
    </div>

    <!-- Short description -->
    <?php if ( $short_desc ) : ?>
    <div class="product-short-desc" itemprop="description">
      <?php echo wp_kses_post( $short_desc ); ?>
    </div>
    <?php endif; ?>

    <!-- ── PRODUCT FORM ──────────────────────────────────────────────────── -->
    <form class="product-form" method="post" id="addToCartForm"
          action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', get_permalink() ) ); ?>">

      <?php if ( $in_stock ) : ?>

      <!-- Quantity selector -->
      <div class="quantity-row">
        <span class="qty-label">Quantity</span>
        <div class="qty-selector">
          <button type="button" class="qty-btn" id="qtyMinus" aria-label="Decrease quantity">−</button>
          <input type="number" class="qty-input" id="qtyInput"
                 name="quantity" value="1" min="1"
                 max="<?php echo esc_attr( $product->get_max_purchase_quantity() ?: 99 ); ?>"
                 aria-label="Quantity">
          <button type="button" class="qty-btn" id="qtyPlus" aria-label="Increase quantity">+</button>
        </div>
      </div>

      <?php endif; ?>

      <!-- CTA row: Add to cart + Wishlist -->
      <div class="cta-row">
        <?php if ( $product->is_type( 'simple' ) && $in_stock ) : ?>
          <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>">
          <button type="submit" class="btn-add-to-cart-main">
            <span class="cart-icon">🛒</span>
            <span>Add to Cart</span>
          </button>
        <?php elseif ( $product->is_type( 'variable' ) ) : ?>
          <a href="<?php the_permalink(); ?>#variations" class="btn-add-to-cart-main">
            <span>Select Options</span>
          </a>
        <?php elseif ( ! $in_stock ) : ?>
          <button class="btn-add-to-cart-main" disabled style="opacity:0.5;cursor:not-allowed">Out of Stock</button>
        <?php else : ?>
          <a href="<?php the_permalink(); ?>" class="btn-add-to-cart-main">View Product</a>
        <?php endif; ?>

        <button type="button"
                class="btn-wishlist"
                id="wishlistBtn"
                aria-label="Add to Wishlist"
                data-product-id="<?php echo esc_attr( $product_id ); ?>">
          ♡
        </button>
      </div>

      <?php wp_nonce_field( 'woocommerce-add-to-cart', '_wpnonce' ); ?>
    </form>

    <!-- Product meta -->
    <div class="product-meta">
      <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
      <div>
        Categories:
        <?php
        $cat_links = array_map(
            fn( $cat ) => '<a href="' . esc_url( get_term_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>',
            $categories
        );
        echo implode( ', ', $cat_links );
        ?>
      </div>
      <?php endif; ?>
      <?php if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) : ?>
      <div>
        Tags:
        <?php
        $tag_links = array_map(
            fn( $tag ) => '<a href="' . esc_url( get_term_link( $tag ) ) . '">' . esc_html( $tag->name ) . '</a>',
            $tags
        );
        echo implode( ', ', $tag_links );
        ?>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- .details-column -->

</div><!-- .product-layout -->

<!-- ═══════════════════════════════════════════════════════════════════════════
     PRODUCT TABS
     ═══════════════════════════════════════════════════════════════════════════ -->
<section class="product-tabs-section" id="productTabs">
  <div class="tabs-nav" role="tablist">
    <button class="tab-btn active" role="tab" aria-selected="true"
            data-tab="tab-description" onclick="switchTab(this)">
      Description
    </button>
    <button class="tab-btn" role="tab" aria-selected="false"
            data-tab="tab-ingredients" onclick="switchTab(this)">
      Ingredients
    </button>
    <button class="tab-btn" role="tab" aria-selected="false"
            data-tab="tab-reviews" onclick="switchTab(this)">
      <?php printf( __( 'Reviews (%d)', 'luxe-beauty' ), $rating_count ); ?>
    </button>
  </div>

  <!-- Description tab -->
  <div class="tab-pane active" id="tab-description" role="tabpanel">
    <div class="tab-content-inner">
      <?php if ( $description ) : ?>
        <?php echo wp_kses_post( $description ); ?>
      <?php else : ?>
        <p>No detailed description available for this product.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Ingredients tab -->
  <div class="tab-pane" id="tab-ingredients" role="tabpanel">
    <div class="tab-content-inner">
      <?php if ( $ingredients ) : ?>
        <?php echo wp_kses_post( nl2br( $ingredients ) ); ?>
      <?php else : ?>
        <h3>Ingredients Home</h3>
        <ul>
          <?php
          $default_ingredients = array(
              'Argan Oil – moisturising, rich in antioxidants',
              'Hyaluronic Acid – deep skin hydration',
              'Vitamin E – protection and nourishment',
              'Rose Extract – soothing and skin-tone evening',
              'Retinol – anti-ageing and skin renewal',
          );
          foreach ( $default_ingredients as $ing ) :
          ?>
          <li><?php echo esc_html( $ing ); ?></li>
          <?php endforeach; ?>
        </ul>
        <p style="margin-top:1.5rem;font-size:0.82rem;color:var(--grey-mid)">
          * Actual ingredients may vary by batch. Please refer to the product label.
        </p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Reviews tab -->
  <div class="tab-pane" id="tab-reviews" role="tabpanel">
    <div class="tab-content-inner" style="max-width:100%">

      <?php
      // Try to load WooCommerce reviews
      $comments_args = array(
          'post_id' => $product_id,
          'status'  => 'approve',
          'type'    => 'review',
          'number'  => 5,
      );
      $reviews = get_comments( $comments_args );
      ?>

      <?php if ( ! empty( $reviews ) ) : ?>
      <div class="reviews-list">
        <?php foreach ( $reviews as $review ) :
          $rev_rating = (int) get_comment_meta( $review->comment_ID, 'rating', true );
        ?>
        <div class="review-card">
          <div class="review-card__header">
            <span class="review-card__author"><?php echo esc_html( $review->comment_author ); ?></span>
            <span class="review-card__date"><?php echo esc_html( date_i18n( 'j F Y', strtotime( $review->comment_date ) ) ); ?></span>
          </div>
          <div class="review-card__stars">
            <?php echo luxe_stars_single( $rev_rating ); ?>
          </div>
          <p class="review-card__text"><?php echo wp_kses_post( $review->comment_content ); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
      <?php else : ?>
      <!-- Sample reviews for demonstration -->
      <div class="reviews-list">
        <div class="review-card">
          <div class="review-card__header">
            <span class="review-card__author">Sophia Williams</span>
            <span class="review-card__date">15 March 2025</span>
          </div>
          <div class="review-card__stars"><?php echo luxe_stars_single(5); ?></div>
          <p class="review-card__text">Absolutely exceptional — the scent is luxurious and the texture feels so light on the skin. Will definitely reorder!</p>
        </div>
        <div class="review-card">
          <div class="review-card__header">
            <span class="review-card__author">Amelia Rose</span>
            <span class="review-card__date">2 February 2025</span>
          </div>
          <div class="review-card__stars"><?php echo luxe_stars_single(4); ?></div>
          <p class="review-card__text">Exceptional quality, the packaging is beautifully elegant — perfect as a gift. Highly recommend for anyone who appreciates true luxury.</p>
        </div>
      </div>
      <?php endif; ?>

      <!-- Review form placeholder (WooCommerce will handle the actual form) -->
      <?php if ( comments_open( $product_id ) ) : ?>
        <?php comment_form( array(
            'title_reply'         => __( 'Leave a Review', 'luxe-beauty' ),
            'label_submit'        => __( 'Submit Review', 'luxe-beauty' ),
            'comment_notes_after' => '',
        ), $product_id ); ?>
      <?php endif; ?>

    </div>
  </div>

</section><!-- .product-tabs-section -->

<!-- ═══════════════════════════════════════════════════════════════════════════
     RELATED PRODUCTS
     ═══════════════════════════════════════════════════════════════════════════ -->
<?php
// Get related products
$related_ids = wc_get_related_products( $product_id, 8 );
if ( ! empty( $related_ids ) ) :
    $related_products = array_map( 'wc_get_product', $related_ids );
    $related_products = array_filter( $related_products, fn($p) => $p && $p->is_visible() );
?>
<section class="related-section">
  <div class="section-header">
    <span class="section-eyebrow">You May Also Like</span>
    <h2 class="section-title">You May Also Like</h2>
    <div class="section-divider"></div>
  </div>

  <div class="swiper related-swiper" id="relatedSwiper">
    <div class="swiper-wrapper">
      <?php foreach ( $related_products as $rel_product ) :
        $rid      = $rel_product->get_id();
        $rlink    = get_permalink( $rid );
        $rname    = $rel_product->get_name();
        $rprice   = $rel_product->get_price_html();
        $rrating  = round( (float) $rel_product->get_average_rating() );
        $rimgid   = $rel_product->get_image_id();
        $rimgsrc  = $rimgid ? wp_get_attachment_image_url($rimgid, 'woocommerce_thumbnail') : wc_placeholder_img_src();
        $rimgalt  = $rimgid ? ( get_post_meta($rimgid,'_wp_attachment_image_alt',true) ?: $rname ) : $rname;
        $rin_stock= $rel_product->is_in_stock();
        $rcarturl = $rel_product->add_to_cart_url();
      ?>
      <div class="swiper-slide">
        <div class="rel-card">
          <div class="rel-card__img-wrap">
            <a href="<?php echo esc_url($rlink); ?>">
              <img src="<?php echo esc_url($rimgsrc); ?>"
                   alt="<?php echo esc_attr($rimgalt); ?>"
                   loading="lazy">
            </a>
          </div>
          <div class="rel-card__info">
            <a href="<?php echo esc_url($rlink); ?>" class="rel-card__name"><?php echo esc_html($rname); ?></a>
            <div class="rel-card__price"><?php echo wp_kses_post($rprice); ?></div>
            <div class="rel-card__stars"><?php echo luxe_stars_single($rrating); ?></div>
          </div>
          <?php if ($rin_stock && $rel_product->is_type('simple')) : ?>
          <a href="<?php echo esc_url($rcarturl); ?>"
             class="rel-card__btn add_to_cart_button ajax_add_to_cart"
             data-product_id="<?php echo esc_attr($rid); ?>"
             data-quantity="1"
             rel="nofollow">
            Add to Cart
          </a>
          <?php else : ?>
          <a href="<?php echo esc_url($rlink); ?>" class="rel-card__btn">View Product</a>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
  </div>

  <div class="related-nav">
    <button class="swiper-btn" id="relPrev" aria-label="Previous">&#8250;</button>
    <button class="swiper-btn" id="relNext" aria-label="Next">&#8249;</button>
  </div>
</section>
<?php endif; ?>

<!-- ── CDN Scripts ──────────────────────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
// ── Gallery: thumbnail switcher ──────────────────────────────────────────────
function switchImage(thumb) {
  document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
  const main = document.getElementById('mainImage');
  main.style.opacity = '0';
  main.style.transform = 'scale(0.96)';
  setTimeout(() => {
    main.src = thumb.dataset.full;
    main.alt = thumb.dataset.alt;
    main.style.opacity   = '';
    main.style.transform = '';
    main.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
  }, 220);
}

// Keyboard support for thumbnails
document.querySelectorAll('.gallery-thumb').forEach(thumb => {
  thumb.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); switchImage(thumb); }
  });
});

// ── Gallery: 3D zoom lens parallax ──────────────────────────────────────────
const galleryMain = document.getElementById('galleryMain');
const zoomLens    = document.getElementById('zoomLens');
if (galleryMain && zoomLens) {
  galleryMain.addEventListener('mousemove', e => {
    const rect = galleryMain.getBoundingClientRect();
    const mx = ((e.clientX - rect.left) / rect.width  * 100).toFixed(1) + '%';
    const my = ((e.clientY - rect.top)  / rect.height * 100).toFixed(1) + '%';
    zoomLens.style.setProperty('--mx', mx);
    zoomLens.style.setProperty('--my', my);
  });
}

// ── Quantity selector ────────────────────────────────────────────────────────
const qtyInput = document.getElementById('qtyInput');
const qtyMinus = document.getElementById('qtyMinus');
const qtyPlus  = document.getElementById('qtyPlus');

if (qtyInput && qtyMinus && qtyPlus) {
  const min = parseInt(qtyInput.min) || 1;
  const max = parseInt(qtyInput.max) || 99;

  qtyMinus.addEventListener('click', () => {
    let v = parseInt(qtyInput.value) || 1;
    if (v > min) { qtyInput.value = v - 1; qtyInput.dispatchEvent(new Event('change')); }
  });
  qtyPlus.addEventListener('click', () => {
    let v = parseInt(qtyInput.value) || 1;
    if (v < max) { qtyInput.value = v + 1; qtyInput.dispatchEvent(new Event('change')); }
  });
  qtyInput.addEventListener('change', () => {
    let v = parseInt(qtyInput.value) || 1;
    qtyInput.value = Math.min(max, Math.max(min, v));
  });
}

// ── Wishlist toggle ──────────────────────────────────────────────────────────
const wishBtn = document.getElementById('wishlistBtn');
if (wishBtn) {
  const key    = 'luxe_wishlist';
  const pid    = wishBtn.dataset.productId;
  const stored = JSON.parse(localStorage.getItem(key) || '[]');

  // Init state
  if (stored.includes(pid)) {
    wishBtn.classList.add('is-wished');
    wishBtn.textContent = '♥';
    wishBtn.setAttribute('aria-label', 'In Wishlist');
  }

  wishBtn.addEventListener('click', () => {
    const list = JSON.parse(localStorage.getItem(key) || '[]');
    const idx  = list.indexOf(pid);
    if (idx === -1) {
      list.push(pid);
      wishBtn.classList.add('is-wished');
      wishBtn.textContent = '♥';
      wishBtn.setAttribute('aria-label', 'In Wishlist');
    } else {
      list.splice(idx, 1);
      wishBtn.classList.remove('is-wished');
      wishBtn.textContent = '♡';
      wishBtn.setAttribute('aria-label', 'Add to Wishlist');
    }
    localStorage.setItem(key, JSON.stringify(list));
    // Animate
    wishBtn.style.transform = 'scale(1.3)';
    setTimeout(() => (wishBtn.style.transform = ''), 200);
  });
}

// ── Tab switcher ─────────────────────────────────────────────────────────────
function switchTab(btn) {
  const target = btn.dataset.tab;
  document.querySelectorAll('.tab-btn').forEach(b => {
    b.classList.remove('active');
    b.setAttribute('aria-selected', 'false');
  });
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  btn.setAttribute('aria-selected', 'true');
  const pane = document.getElementById(target);
  if (pane) pane.classList.add('active');
}

// Handle anchor deep-link to reviews
if (window.location.hash === '#tab-reviews') {
  const btn = document.querySelector('[data-tab="tab-reviews"]');
  if (btn) switchTab(btn);
}

// ── Related products Swiper ──────────────────────────────────────────────────
if (document.getElementById('relatedSwiper')) {
  const relSwiper = new Swiper('#relatedSwiper', {
    slidesPerView: 2,
    spaceBetween: 20,
    direction: 'horizontal',
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { prevEl: '#relPrev', nextEl: '#relNext' },
    breakpoints: {
      640:  { slidesPerView: 2, spaceBetween: 20 },
      900:  { slidesPerView: 3, spaceBetween: 24 },
      1200: { slidesPerView: 4, spaceBetween: 28 },
    },
    a11y: { prevSlideMessage: 'Previous product', nextSlideMessage: 'Next product' },
  });

  document.getElementById('relPrev').addEventListener('click', () => relSwiper.slidePrev());
  document.getElementById('relNext').addEventListener('click', () => relSwiper.slideNext());
}

// ── Shimmer button entrance animation ────────────────────────────────────────
(function () {
  const cartBtn = document.querySelector('.btn-add-to-cart-main');
  if (!cartBtn) return;
  cartBtn.style.opacity = '0';
  cartBtn.style.transform = 'translateY(20px)';
  setTimeout(() => {
    cartBtn.style.transition = 'opacity 0.6s ease, transform 0.6s ease, background-position 0.6s ease';
    cartBtn.style.opacity   = '1';
    cartBtn.style.transform = '';
  }, 300);
})();
</script>

</body>
</html>
