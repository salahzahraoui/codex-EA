<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0D0D0D">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ========================================
     ANNOUNCEMENT BAR
======================================== -->
<div class="announcement-bar" id="announcementBar">
  <div class="marquee-wrapper">
    <?php for ( $i = 0; $i < 2; $i++ ) : ?>
      <span>Free Worldwide Shipping on Orders Over $150</span>
      <span>New Arrivals: Exclusive Fragrance Collection</span>
      <span>Complimentary Gift Wrapping Available</span>
      <span>Authentic Luxury Brands · 100% Genuine Products</span>
      <span>Earn Rewards Points on Every Purchase</span>
      <span>Free Worldwide Shipping on Orders Over $150</span>
      <span>New Arrivals: Exclusive Fragrance Collection</span>
      <span>Complimentary Gift Wrapping Available</span>
      <span>Authentic Luxury Brands · 100% Genuine Products</span>
      <span>Earn Rewards Points on Every Purchase</span>
    <?php endfor; ?>
  </div>
</div>

<!-- ========================================
     SITE HEADER / NAVBAR
======================================== -->
<header class="site-header has-announcement" id="siteHeader">
  <nav class="navbar" id="mainNav" role="navigation" aria-label="Main Navigation">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="navbar-brand" aria-label="<?php bloginfo('name'); ?>">
      <?php if ( has_custom_logo() ) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <span class="brand-main">LUXE BEAUTY</span>
        <span class="brand-sub">Luxury Cosmetics &amp; Parfums</span>
      <?php endif; ?>
    </a>

    <!-- Desktop Nav Links -->
    <ul class="nav-links" role="list">
      <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"
             class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>">Home</a></li>
      <li><a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
             class="nav-link <?php echo is_shop() ? 'active' : ''; ?>">Shop</a></li>
      <li class="has-dropdown">
        <a href="<?php echo esc_url( get_term_link( 'perfumes', 'product_cat' ) ); ?>"
           class="nav-link">Fragrances</a>
      </li>
      <li>
        <a href="<?php echo esc_url( get_term_link( 'skincare', 'product_cat' ) ); ?>"
           class="nav-link">Skin Care</a>
      </li>
      <li>
        <a href="<?php echo esc_url( get_term_link( 'makeup', 'product_cat' ) ); ?>"
           class="nav-link">Makeup</a>
      </li>
      <li>
        <a href="<?php echo esc_url( home_url( '/offers' ) ); ?>"
           class="nav-link text-gold">Offers</a>
      </li>
    </ul>

    <!-- Nav Actions -->
    <div class="nav-actions">
      <!-- Search -->
      <button class="nav-icon-btn" id="searchToggle" aria-label="Search" title="Search">
        <i class="fas fa-search"></i>
      </button>

      <!-- Wishlist -->
      <a href="<?php echo esc_url( home_url( '/wishlist' ) ); ?>"
         class="nav-icon-btn" aria-label="Wishlist" title="Wishlist">
        <i class="far fa-heart"></i>
      </a>

      <!-- Account -->
      <a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>"
         class="nav-icon-btn" aria-label="My Account" title="My Account">
        <i class="far fa-user"></i>
      </a>

      <!-- Cart -->
      <a href="<?php echo esc_url( wc_get_cart_url() ); ?>"
         class="nav-icon-btn" aria-label="Shopping Cart" title="Cart">
        <i class="fas fa-shopping-bag"></i>
        <?php if ( function_exists( 'WC' ) && WC()->cart->get_cart_contents_count() > 0 ) : ?>
          <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
        <?php else : ?>
          <span class="cart-count" style="display:none;">0</span>
        <?php endif; ?>
      </a>

      <!-- Mobile hamburger -->
      <button class="hamburger" id="hamburgerBtn" aria-label="Menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>

  </nav><!-- .navbar -->
</header><!-- .site-header -->

<!-- ========================================
     MOBILE MENU
======================================== -->
<div class="mobile-overlay" id="mobileOverlay"></div>
<nav class="mobile-menu" id="mobileMenu" aria-label="Mobile Navigation">
  <ul role="list">
    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link">Home</a></li>
    <li><a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="nav-link">Shop All</a></li>
    <li><a href="#" class="nav-link">Fragrances</a></li>
    <li><a href="#" class="nav-link">Skin Care</a></li>
    <li><a href="#" class="nav-link">Makeup</a></li>
    <li><a href="#" class="nav-link text-gold">Offers &amp; Sales</a></li>
    <li><a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>" class="nav-link">My Account</a></li>
    <li><a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="nav-link">Cart</a></li>
  </ul>

  <div style="padding-top:2rem; border-top:1px solid rgba(255,255,255,0.06); margin-top:1rem;">
    <p style="font-size:0.7rem;color:var(--gray-mid);letter-spacing:0.15em;text-transform:uppercase;margin-bottom:1rem;">Follow Us</p>
    <div class="social-links">
      <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
      <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
      <a href="#" class="social-link"><i class="fab fa-pinterest-p"></i></a>
      <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
    </div>
  </div>
</nav>

<!-- ========================================
     SEARCH OVERLAY
======================================== -->
<div class="search-overlay" id="searchOverlay" role="dialog" aria-modal="true" aria-label="Search">
  <button class="search-close" id="searchClose" aria-label="Close Search">
    <i class="fas fa-times"></i>
  </button>
  <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <input type="search"
           name="s"
           placeholder="Search fragrances, skincare, makeup…"
           value="<?php echo get_search_query(); ?>"
           autocomplete="off"
           autofocus>
    <input type="hidden" name="post_type" value="product">
  </form>
</div>

<!-- ========================================
     BACK TO TOP
======================================== -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
  <i class="fas fa-arrow-up"></i>
</button>

<!-- ========================================
     MAIN CONTENT WRAPPER
======================================== -->
<main id="main-content" class="site-main">
