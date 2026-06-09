<?php
/**
 * Archive Product Template – Luxe Beauty Shop Page
 *
 * Renders the full shop / category archive with luxury hero banner,
 * filter sidebar, animated product grid and pagination.
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

// ── Gather page meta ──────────────────────────────────────────────────────────
$current_term        = is_product_category() ? get_queried_object() : null;
$page_title          = $current_term ? $current_term->name : __( 'Our Shop', 'luxe-beauty' );
$page_description    = $current_term ? $current_term->description : get_option( 'woocommerce_shop_page_description', '' );
$banner_image        = $current_term ? get_term_meta( $current_term->term_id, 'thumbnail_id', true ) : '';
$banner_url          = $banner_image ? wp_get_attachment_image_url( $banner_image, 'full' ) : '';

// ── WooCommerce query ─────────────────────────────────────────────────────────
global $wp_query;
$total_products = $wp_query->found_posts;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- ── CDN Libraries ───────────────────────────────────────────────────────── -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Noto+Naskh+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════════════════════════════════════
   LUXE BEAUTY – ARCHIVE PRODUCT STYLES
   Palette: Gold #C9A96E / #B8973E  |  Black #0D0D0D / #1A1A1A
            White #FAFAFA  |  Rose Gold #E8B4B8
   ═══════════════════════════════════════════════════════════════════════════ */

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --gold-light:   #C9A96E;
  --gold-dark:    #B8973E;
  --black-deep:   #0D0D0D;
  --black-soft:   #1A1A1A;
  --white:        #FAFAFA;
  --rose:         #E8B4B8;
  --grey-light:   #F0EDE8;
  --grey-mid:     #C4B99A;
  --font-arabic:  'Noto Naskh Arabic', serif;
  --font-latin:   'Cormorant Garamond', serif;
  --transition:   0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

body { background: var(--white); color: var(--black-deep); font-family: var(--font-arabic); direction: rtl; }

/* ── HERO BANNER ─────────────────────────────────────────────────────────── */
.archive-hero {
  position: relative;
  height: 55vh;
  min-height: 380px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  background: var(--black-deep);
}

.archive-hero__bg {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  filter: brightness(0.45);
  transform: scale(1.05);
  transition: transform 8s ease;
}

.archive-hero:hover .archive-hero__bg { transform: scale(1); }

.archive-hero__overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg,
    rgba(13,13,13,0.7) 0%,
    rgba(201,169,110,0.15) 50%,
    rgba(13,13,13,0.8) 100%);
}

.archive-hero__content {
  position: relative;
  z-index: 2;
  text-align: center;
  padding: 2rem;
}

.archive-hero__eyebrow {
  font-family: var(--font-latin);
  font-size: 0.75rem;
  letter-spacing: 0.4em;
  color: var(--gold-light);
  text-transform: uppercase;
  margin-bottom: 1rem;
  opacity: 0;
  transform: translateY(20px);
  animation: heroFadeUp 0.8s 0.2s forwards;
}

.archive-hero__title {
  font-size: clamp(2.5rem, 6vw, 5rem);
  font-weight: 300;
  color: var(--white);
  line-height: 1.1;
  margin-bottom: 1rem;
  opacity: 0;
  transform: translateY(30px);
  animation: heroFadeUp 0.8s 0.4s forwards;
}

.archive-hero__title span { color: var(--gold-light); }

.archive-hero__desc {
  font-size: 1rem;
  color: rgba(250,250,250,0.7);
  max-width: 500px;
  margin: 0 auto 1.5rem;
  line-height: 1.8;
  opacity: 0;
  transform: translateY(20px);
  animation: heroFadeUp 0.8s 0.6s forwards;
}

.archive-hero__line {
  width: 60px;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--gold-light), transparent);
  margin: 0 auto;
  opacity: 0;
  animation: heroFadeUp 0.8s 0.8s forwards;
}

@keyframes heroFadeUp {
  to { opacity: 1; transform: translateY(0); }
}

/* ── BREADCRUMB ──────────────────────────────────────────────────────────── */
.luxe-breadcrumb {
  background: var(--black-soft);
  padding: 0.75rem 2rem;
  border-bottom: 1px solid rgba(201,169,110,0.2);
}

.luxe-breadcrumb nav { font-size: 0.8rem; color: var(--grey-mid); }
.luxe-breadcrumb a   { color: var(--gold-light); text-decoration: none; }
.luxe-breadcrumb a:hover { color: var(--white); }

/* ── SHOP LAYOUT ─────────────────────────────────────────────────────────── */
.shop-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 3rem 2rem;
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 3rem;
}

@media (max-width: 1024px) {
  .shop-container { grid-template-columns: 1fr; }
}

/* ── FILTER SIDEBAR ──────────────────────────────────────────────────────── */
.filter-sidebar {
  position: sticky;
  top: 2rem;
  height: fit-content;
}

.filter-panel {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.25);
  border-radius: 2px;
  overflow: hidden;
  margin-bottom: 1.5rem;
}

.filter-panel__header {
  background: var(--black-soft);
  padding: 1rem 1.25rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  user-select: none;
}

.filter-panel__title {
  font-size: 0.8rem;
  letter-spacing: 0.15em;
  color: var(--gold-light);
  text-transform: uppercase;
}

.filter-panel__icon {
  width: 16px;
  height: 16px;
  border: 1px solid var(--gold-light);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gold-light);
  font-size: 0.65rem;
  transition: transform var(--transition);
}

.filter-panel.is-open .filter-panel__icon { transform: rotate(45deg); }

.filter-panel__body {
  padding: 1.25rem;
  display: none;
}

.filter-panel.is-open .filter-panel__body { display: block; }

/* Category list */
.filter-cats { list-style: none; }
.filter-cats li { margin-bottom: 0.6rem; }
.filter-cats a {
  font-size: 0.9rem;
  color: var(--black-soft);
  text-decoration: none;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.3rem 0;
  border-bottom: 1px solid transparent;
  transition: color var(--transition), border-color var(--transition);
}
.filter-cats a:hover,
.filter-cats .current-cat > a { color: var(--gold-dark); border-color: var(--gold-light); }
.filter-cats .count {
  font-size: 0.75rem;
  color: var(--grey-mid);
  background: var(--grey-light);
  padding: 0.1rem 0.5rem;
  border-radius: 20px;
}

/* Price range */
.price-range-wrap { padding-top: 0.25rem; }
.price-range-slider {
  -webkit-appearance: none;
  width: 100%;
  height: 2px;
  background: linear-gradient(90deg, var(--gold-light) var(--val, 60%), var(--grey-light) var(--val, 60%));
  outline: none;
  border-radius: 2px;
  margin: 1.25rem 0 0.75rem;
}
.price-range-slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  width: 18px;
  height: 18px;
  background: var(--gold-light);
  border-radius: 50%;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(201,169,110,0.4);
}
.price-range-labels {
  display: flex;
  justify-content: space-between;
  font-size: 0.8rem;
  color: var(--grey-mid);
}
.price-range-labels strong { color: var(--gold-dark); }

.filter-apply-btn {
  width: 100%;
  padding: 0.75rem;
  background: var(--black-deep);
  color: var(--gold-light);
  border: 1px solid var(--gold-light);
  font-family: var(--font-arabic);
  font-size: 0.85rem;
  letter-spacing: 0.1em;
  cursor: pointer;
  transition: background var(--transition), color var(--transition);
  margin-top: 1rem;
}
.filter-apply-btn:hover { background: var(--gold-light); color: var(--black-deep); }

/* Brand checkboxes */
.brand-list { list-style: none; }
.brand-list li { margin-bottom: 0.6rem; }
.brand-check {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  cursor: pointer;
  font-size: 0.88rem;
  color: var(--black-soft);
}
.brand-check input[type="checkbox"] { display: none; }
.brand-check__box {
  width: 16px;
  height: 16px;
  border: 1px solid var(--gold-light);
  flex-shrink: 0;
  position: relative;
  transition: background var(--transition);
}
.brand-check input:checked ~ .brand-check__box { background: var(--gold-light); }
.brand-check input:checked ~ .brand-check__box::after {
  content: '✓';
  position: absolute;
  inset: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.65rem;
  color: var(--white);
}

/* ── SHOP MAIN ───────────────────────────────────────────────────────────── */
.shop-main {}

.shop-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 2rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid rgba(201,169,110,0.2);
  flex-wrap: wrap;
  gap: 1rem;
}

.shop-count {
  font-size: 0.85rem;
  color: var(--grey-mid);
}
.shop-count strong { color: var(--gold-dark); }

.shop-sort {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 0.85rem;
  color: var(--grey-mid);
}
.shop-sort select {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.4);
  padding: 0.4rem 0.75rem;
  font-family: var(--font-arabic);
  font-size: 0.85rem;
  color: var(--black-soft);
  cursor: pointer;
  outline: none;
  direction: rtl;
}
.shop-sort select:focus { border-color: var(--gold-light); }

/* ── PRODUCT GRID ────────────────────────────────────────────────────────── */
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 2rem;
}

/* ── 3D FLIP CARD ────────────────────────────────────────────────────────── */
.product-card {
  perspective: 1000px;
  height: 420px;
  cursor: pointer;
}

.product-card__inner {
  position: relative;
  width: 100%;
  height: 100%;
  transform-style: preserve-3d;
  transition: transform 0.65s cubic-bezier(0.4, 0.2, 0.2, 1);
}

.product-card:hover .product-card__inner { transform: rotateY(180deg); }

.product-card__front,
.product-card__back {
  position: absolute;
  inset: 0;
  backface-visibility: hidden;
  -webkit-backface-visibility: hidden;
}

/* Front face */
.product-card__front {
  background: var(--white);
  border: 1px solid rgba(201,169,110,0.2);
  display: flex;
  flex-direction: column;
  overflow: hidden;
  transition: box-shadow var(--transition);
}
.product-card:hover .product-card__front { box-shadow: 0 20px 60px rgba(0,0,0,0.12); }

.product-card__image {
  flex: 1;
  overflow: hidden;
  position: relative;
  background: var(--grey-light);
}
.product-card__image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.6s ease;
  display: block;
}

.product-card__badge {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: var(--gold-light);
  color: var(--black-deep);
  font-size: 0.65rem;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  padding: 0.25rem 0.6rem;
}

.product-card__info {
  padding: 1.25rem;
  border-top: 1px solid rgba(201,169,110,0.15);
}

.product-card__name {
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--black-deep);
  margin-bottom: 0.25rem;
  line-height: 1.4;
}

.product-card__name-en {
  font-family: var(--font-latin);
  font-size: 0.75rem;
  color: var(--grey-mid);
  font-style: italic;
  margin-bottom: 0.6rem;
}

.product-card__price {
  display: flex;
  align-items: baseline;
  gap: 0.5rem;
  margin-bottom: 0.5rem;
}
.product-card__price .amount { font-size: 1.05rem; font-weight: 600; color: var(--gold-dark); }
.product-card__price del .amount { font-size: 0.8rem; color: var(--grey-mid); font-weight: 400; }

.product-card__stars {
  display: flex;
  gap: 2px;
  margin-bottom: 0;
  direction: ltr;
  justify-content: flex-end;
}
.star { color: var(--gold-light); font-size: 0.75rem; }
.star.empty { color: var(--grey-light); }

/* Back face */
.product-card__back {
  background: var(--black-deep);
  transform: rotateY(180deg);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 2rem;
  text-align: center;
  border: 1px solid rgba(201,169,110,0.3);
}

.product-card__back-img {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid var(--gold-light);
  margin-bottom: 1.25rem;
}

.product-card__back-name {
  font-size: 1rem;
  color: var(--white);
  margin-bottom: 0.4rem;
}

.product-card__back-price {
  font-size: 1.15rem;
  color: var(--gold-light);
  margin-bottom: 1.25rem;
}

.product-card__back-actions {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  width: 100%;
}

.btn-add-cart {
  width: 100%;
  padding: 0.85rem 1.5rem;
  background: linear-gradient(135deg, var(--gold-light), var(--gold-dark));
  color: var(--black-deep);
  border: none;
  font-family: var(--font-arabic);
  font-size: 0.88rem;
  font-weight: 600;
  cursor: pointer;
  letter-spacing: 0.08em;
  transition: opacity var(--transition), transform 0.2s;
  text-decoration: none;
  display: block;
  text-align: center;
}
.btn-add-cart:hover { opacity: 0.9; transform: translateY(-1px); color: var(--black-deep); }

.btn-quick-view {
  width: 100%;
  padding: 0.7rem 1.5rem;
  background: transparent;
  color: var(--gold-light);
  border: 1px solid var(--gold-light);
  font-family: var(--font-arabic);
  font-size: 0.85rem;
  cursor: pointer;
  letter-spacing: 0.08em;
  transition: background var(--transition), color var(--transition);
  text-decoration: none;
  display: block;
  text-align: center;
}
.btn-quick-view:hover { background: var(--gold-light); color: var(--black-deep); }

.product-card__back-rating {
  display: flex;
  gap: 3px;
  margin-bottom: 1rem;
  direction: ltr;
}

/* Card reveal animation */
.product-card {
  opacity: 0;
  transform: translateY(40px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}
.product-card.revealed {
  opacity: 1;
  transform: translateY(0);
}

/* ── PAGINATION ──────────────────────────────────────────────────────────── */
.luxe-pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
  margin-top: 4rem;
  padding-top: 2rem;
  border-top: 1px solid rgba(201,169,110,0.2);
}
.luxe-pagination .page-numbers {
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(201,169,110,0.4);
  color: var(--black-soft);
  text-decoration: none;
  font-size: 0.9rem;
  transition: background var(--transition), color var(--transition), border-color var(--transition);
}
.luxe-pagination .page-numbers:hover,
.luxe-pagination .page-numbers.current {
  background: var(--gold-light);
  color: var(--black-deep);
  border-color: var(--gold-light);
}
.luxe-pagination .page-numbers.dots { border: none; color: var(--grey-mid); }

/* ── MOBILE FILTER TOGGLE ────────────────────────────────────────────────── */
.mobile-filter-toggle {
  display: none;
  padding: 0.75rem 1.5rem;
  background: var(--black-soft);
  color: var(--gold-light);
  border: 1px solid var(--gold-light);
  font-family: var(--font-arabic);
  font-size: 0.88rem;
  cursor: pointer;
  margin-bottom: 1.5rem;
  width: 100%;
}

@media (max-width: 1024px) {
  .mobile-filter-toggle { display: block; }
  .filter-sidebar {
    position: fixed;
    top: 0;
    right: -100%;
    width: 300px;
    height: 100vh;
    overflow-y: auto;
    background: var(--white);
    z-index: 1000;
    padding: 2rem 1.5rem;
    transition: right var(--transition);
    box-shadow: -4px 0 30px rgba(0,0,0,0.15);
  }
  .filter-sidebar.is-open { right: 0; }
  .sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 999;
  }
  .sidebar-overlay.is-open { display: block; }
  .products-grid { grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.25rem; }
  .product-card { height: 380px; }
}

@media (max-width: 480px) {
  .products-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
  .product-card { height: 340px; }
  .product-card__info { padding: 0.9rem; }
}

/* ── NO PRODUCTS ─────────────────────────────────────────────────────────── */
.no-products {
  grid-column: 1 / -1;
  text-align: center;
  padding: 5rem 2rem;
  color: var(--grey-mid);
}
.no-products h3 { font-size: 1.5rem; color: var(--black-soft); margin-bottom: 1rem; }
</style>
</head>

<body <?php body_class( 'archive-product-page' ); ?>>

<!-- ── HERO BANNER ─────────────────────────────────────────────────────────── -->
<section class="archive-hero" <?php if ( $banner_url ) : ?>style="background-image:url('<?php echo esc_url( $banner_url ); ?>')"<?php endif; ?>>
  <div class="archive-hero__bg" <?php if ( $banner_url ) : ?>style="background-image:url('<?php echo esc_url( $banner_url ); ?>')"<?php endif; ?>></div>
  <div class="archive-hero__overlay"></div>
  <div class="archive-hero__content">
    <p class="archive-hero__eyebrow">Luxe Beauty – Luxury Beauty Store</p>
    <h1 class="archive-hero__title">
      <?php if ( $current_term ) : ?>
        <span><?php echo esc_html( $page_title ); ?></span>
      <?php else : ?>
        Our <span>Luxury Shop</span>
      <?php endif; ?>
    </h1>
    <?php if ( $page_description ) : ?>
      <p class="archive-hero__desc"><?php echo wp_kses_post( $page_description ); ?></p>
    <?php else : ?>
      <p class="archive-hero__desc">Discover our exclusive collection of luxury beauty products, curated with exceptional care.</p>
    <?php endif; ?>
    <div class="archive-hero__line"></div>
  </div>
</section>

<!-- ── BREADCRUMB ──────────────────────────────────────────────────────────── -->
<div class="luxe-breadcrumb">
  <nav>
    <?php
    if ( function_exists( 'woocommerce_breadcrumb' ) ) {
        woocommerce_breadcrumb( array(
            'delimiter'   => ' &rsaquo; ',
            'wrap_before' => '<nav>',
            'wrap_after'  => '</nav>',
            'before'      => '',
            'after'       => '',
            'home'        => __( 'Home', 'luxe-beauty' ),
        ) );
    }
    ?>
  </nav>
</div>

<!-- ── SIDEBAR OVERLAY (mobile) ───────────────────────────────────────────── -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ── SHOP CONTAINER ─────────────────────────────────────────────────────── -->
<div class="shop-container">

  <!-- ── FILTER SIDEBAR ─────────────────────────────────────────────────── -->
  <aside class="filter-sidebar" id="filterSidebar">

    <!-- CATEGORIES ─────────────────────────────────────────────────────── -->
    <div class="filter-panel is-open">
      <div class="filter-panel__header" onclick="togglePanel(this)">
        <span class="filter-panel__title">Categories</span>
        <span class="filter-panel__icon">+</span>
      </div>
      <div class="filter-panel__body">
        <?php
        $product_cats = get_terms( array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'parent'     => 0,
        ) );
        if ( ! empty( $product_cats ) && ! is_wp_error( $product_cats ) ) :
        ?>
        <ul class="filter-cats">
          <li>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
               class="<?php echo ! is_product_category() ? 'active' : ''; ?>">
              <span>All Products</span>
              <span class="count"><?php echo esc_html( wp_count_posts( 'product' )->publish ?? 0 ); ?></span>
            </a>
          </li>
          <?php foreach ( $product_cats as $cat ) :
            $active = $current_term && $current_term->term_id === $cat->term_id;
          ?>
          <li class="<?php echo $active ? 'current-cat' : ''; ?>">
            <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
              <span><?php echo esc_html( $cat->name ); ?></span>
              <span class="count"><?php echo esc_html( $cat->count ); ?></span>
            </a>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php else : ?>
        <ul class="filter-cats">
          <?php
          $default_cats = array(
            'Fragrances'           => '#',
            'Lip Colour'     => '#',
            'Skin Care' => '#',
            'Makeup'         => '#',
            'Hair Care'  => '#',
          );
          foreach ( $default_cats as $name => $link ) :
          ?>
          <li><a href="<?php echo esc_url($link); ?>"><span><?php echo esc_html($name); ?></span><span class="count">—</span></a></li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>

    <!-- PRICE RANGE ────────────────────────────────────────────────────── -->
    <div class="filter-panel is-open">
      <div class="filter-panel__header" onclick="togglePanel(this)">
        <span class="filter-panel__title">Price Range</span>
        <span class="filter-panel__icon">+</span>
      </div>
      <div class="filter-panel__body">
        <form method="get" class="price-range-wrap">
          <input type="range" class="price-range-slider" id="priceSlider"
                 min="0" max="1000"
                 value="<?php echo esc_attr( isset( $_GET['max_price'] ) ? (int) $_GET['max_price'] : 600 ); ?>"
                 oninput="updatePrice(this)">
          <div class="price-range-labels">
            <span>$0</span>
            <span>Up to <strong id="priceVal"><?php echo isset($_GET['max_price']) ? (int)$_GET['max_price'] : 600; ?></strong></span>
          </div>
          <input type="hidden" name="min_price" value="0">
          <input type="hidden" name="max_price" id="maxPriceInput"
                 value="<?php echo esc_attr( isset($_GET['max_price']) ? (int)$_GET['max_price'] : 600 ); ?>">
          <?php
          // Preserve current query parameters
          foreach ( $_GET as $key => $val ) :
            if ( ! in_array( $key, array( 'min_price', 'max_price' ), true ) ) :
          ?>
          <input type="hidden" name="<?php echo esc_attr($key); ?>"
                 value="<?php echo esc_attr( is_array($val) ? implode(',', $val) : $val ); ?>">
          <?php endif; endforeach; ?>
          <button type="submit" class="filter-apply-btn">Apply Filter</button>
        </form>
      </div>
    </div>

    <!-- BRAND FILTER ───────────────────────────────────────────────────── -->
    <div class="filter-panel is-open">
      <div class="filter-panel__header" onclick="togglePanel(this)">
        <span class="filter-panel__title">Brand</span>
        <span class="filter-panel__icon">+</span>
      </div>
      <div class="filter-panel__body">
        <?php
        // Try custom brand taxonomy first
        $brands = get_terms( array( 'taxonomy' => 'product_brand', 'hide_empty' => true ) );
        if ( is_wp_error( $brands ) || empty( $brands ) ) {
            // Fallback: static luxury brand list
            $brands = array(
                (object)array( 'slug' => 'chanel',   'name' => 'Chanel',   'count' => '' ),
                (object)array( 'slug' => 'dior',     'name' => 'Dior',    'count' => '' ),
                (object)array( 'slug' => 'lancome',  'name' => 'Lancôme',  'count' => '' ),
                (object)array( 'slug' => 'loreal',   'name' => "L'Oréal",  'count' => '' ),
                (object)array( 'slug' => 'mac',      'name' => 'MAC',     'count' => '' ),
                (object)array( 'slug' => 'fenty',    'name' => 'Fenty Beauty',   'count' => '' ),
            );
        }
        ?>
        <ul class="brand-list">
          <?php foreach ( $brands as $brand ) : ?>
          <li>
            <label class="brand-check">
              <input type="checkbox"
                     name="brand[]"
                     value="<?php echo esc_attr( is_object($brand) ? $brand->slug : $brand ); ?>"
                     <?php if ( isset($_GET['brand']) && in_array( is_object($brand) ? $brand->slug : $brand, (array)$_GET['brand'], true ) ) echo 'checked'; ?>>
              <span class="brand-check__box"></span>
              <span><?php echo esc_html( is_object($brand) ? $brand->name : $brand ); ?></span>
              <?php if ( is_object($brand) && ! empty( $brand->count ) ) : ?>
                <span class="count"><?php echo esc_html( $brand->count ); ?></span>
              <?php endif; ?>
            </label>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

  </aside><!-- .filter-sidebar -->

  <!-- ── SHOP MAIN ──────────────────────────────────────────────────────── -->
  <main class="shop-main">

    <!-- Mobile filter toggle -->
    <button class="mobile-filter-toggle" id="mobileFilterToggle">
      &#9776; Filter Products
    </button>

    <!-- Toolbar -->
    <div class="shop-toolbar">
      <span class="shop-count">
        Showing <strong><?php echo esc_html( $total_products ); ?></strong> products
      </span>
      <div class="shop-sort">
        <span>Sort by:</span>
        <?php woocommerce_catalog_ordering(); ?>
      </div>
    </div>

    <!-- ── PRODUCTS GRID ──────────────────────────────────────────────── -->
    <div class="products-grid" id="productsGrid">

      <?php if ( have_posts() ) : ?>

        <?php while ( have_posts() ) : the_post(); global $product; ?>
          <?php wc_get_template_part( 'content', 'product' ); ?>
        <?php endwhile; ?>

      <?php else : ?>
        <div class="no-products">
          <h3>No products found</h3>
          <p>We couldn't find products matching your selection. Please adjust your search criteria.</p>
        </div>
      <?php endif; ?>

    </div><!-- .products-grid -->

    <!-- ── PAGINATION ─────────────────────────────────────────────────── -->
    <?php if ( function_exists( 'woocommerce_pagination' ) ) : ?>
    <nav class="luxe-pagination">
      <?php
      echo paginate_links( array(
          'base'      => esc_url_raw( str_replace( 999999999, '%#%', get_pagenum_link( 999999999, false ) ) ),
          'format'    => '?paged=%#%',
          'add_args'  => false,
          'current'   => max( 1, get_query_var( 'paged' ) ),
          'total'     => $wp_query->max_num_pages,
          'prev_text' => '&rsaquo;',
          'next_text' => '&lsaquo;',
          'type'      => 'list',
          'end_size'  => 2,
          'mid_size'  => 2,
      ) );
      ?>
    </nav>
    <?php endif; ?>

  </main><!-- .shop-main -->

</div><!-- .shop-container -->

<script>
// ── Panel toggle ─────────────────────────────────────────────────────────────
function togglePanel(header) {
  const panel = header.closest('.filter-panel');
  panel.classList.toggle('is-open');
}

// ── Price slider ─────────────────────────────────────────────────────────────
function updatePrice(slider) {
  const pct = (slider.value - slider.min) / (slider.max - slider.min) * 100;
  slider.style.setProperty('--val', pct + '%');
  document.getElementById('priceVal').textContent = slider.value;
  document.getElementById('maxPriceInput').value  = slider.value;
}
// Init slider gradient
(function() {
  const s = document.getElementById('priceSlider');
  if (s) updatePrice(s);
})();

// ── Mobile filter sidebar ────────────────────────────────────────────────────
const toggleBtn  = document.getElementById('mobileFilterToggle');
const sidebar    = document.getElementById('filterSidebar');
const overlay    = document.getElementById('sidebarOverlay');

if (toggleBtn) {
  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('is-open');
    overlay.classList.toggle('is-open');
  });
  overlay.addEventListener('click', () => {
    sidebar.classList.remove('is-open');
    overlay.classList.remove('is-open');
  });
}

// ── Scroll-reveal for product cards ──────────────────────────────────────────
const revealObserver = new IntersectionObserver(
  (entries) => entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('revealed');
      revealObserver.unobserve(entry.target);
    }
  }),
  { threshold: 0.1, rootMargin: '0px 0px -60px 0px' }
);

document.querySelectorAll('.product-card').forEach((card, i) => {
  card.style.transitionDelay = (i % 4) * 0.08 + 's';
  revealObserver.observe(card);
});

// ── Prevent flip when clicking add-to-cart ───────────────────────────────────
document.querySelectorAll('.btn-add-cart, .btn-quick-view').forEach(btn => {
  btn.addEventListener('click', e => e.stopPropagation());
});
</script>

</body>
</html>
