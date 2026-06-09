<!DOCTYPE html>
<html <?php language_attributes(); ?> >
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0D0D0D">
  <meta name="color-scheme" content="dark">
  <meta property="og:type"      content="website">
  <meta property="og:site_name" content="<?php bloginfo( 'name' ); ?>">
  <meta property="og:locale"    content="en_US">
  <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
  <link rel="dns-prefetch" href="//fonts.googleapis.com">
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ============================================================
     ANNOUNCEMENT BAR
     ============================================================ -->
<div class="announcement-bar" role="marquee" aria-label="<?php esc_attr_e( 'Announcement Bar', 'luxe-beauty' ); ?>" id="announcementBar">
  <div class="announcement-bar__track" aria-hidden="true">
    <?php
    $announcement_text = get_theme_mod(
      'luxe_announcement_text',
      'Chanel ✦ Dior ✦ YSL ✦ Lancôme ✦ Givenchy ✦ Armani Beauty ✦ Creed ✦ Tom Ford ✦ Free Shipping on orders over $150 ✦ 100% Authentic ✦ Free Returns within 30 days'
    );
    $items = array_filter( array_map( 'trim', explode( '✦', $announcement_text ) ) );
    for ( $r = 0; $r < 2; $r++ ) :
      foreach ( $items as $item ) :
    ?>
      <span class="announcement-bar__item">
        <span class="dot" aria-hidden="true"></span>
        <?php echo esc_html( $item ); ?>
      </span>
    <?php
      endforeach;
    endfor;
    ?>
  </div>
</div>

<!-- ============================================================
     SITE HEADER
     ============================================================ -->
<header class="site-header" id="siteHeader" role="banner">
  <div class="navbar-inner container">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
       class="navbar-brand"
       aria-label="<?php bloginfo('name'); ?> — Home">
      <?php if ( has_custom_logo() ) :
        the_custom_logo();
      else : ?>
        <span class="brand-main">LUXE BEAUTY</span>
        <span class="brand-sub">Luxury Cosmetics &amp; Parfums</span>
      <?php endif; ?>
    </a>

    <!-- Primary Navigation -->
    <nav role="navigation" aria-label="Primary Navigation" class="nav-primary">
      <ul class="nav-links" role="list">
        <li>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
             class="nav-link <?php echo is_front_page() ? 'is-active' : ''; ?>">
            Home
          </a>
        </li>
        <li>
          <a href="<?php echo esc_url( luxe_is_woo() ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url('/shop/') ); ?>"
             class="nav-link <?php echo luxe_is_woo() && is_shop() ? 'is-active' : ''; ?>">
            Shop
          </a>
        </li>
        <li>
          <a href="<?php
            $link = luxe_is_woo() ? get_term_link( 'perfume', 'product_cat' ) : home_url('/shop/');
            echo esc_url( is_wp_error($link) ? home_url('/shop/') : $link );
          ?>" class="nav-link">
            Fragrances
          </a>
        </li>
        <li>
          <a href="<?php
            $link = luxe_is_woo() ? get_term_link( 'skincare', 'product_cat' ) : home_url('/shop/');
            echo esc_url( is_wp_error($link) ? home_url('/shop/') : $link );
          ?>" class="nav-link">
            Skin Care
          </a>
        </li>
        <li>
          <a href="<?php
            $link = luxe_is_woo() ? get_term_link( 'makeup', 'product_cat' ) : home_url('/shop/');
            echo esc_url( is_wp_error($link) ? home_url('/shop/') : $link );
          ?>" class="nav-link">
            Makeup
          </a>
        </li>
        <li>
          <a href="<?php echo esc_url( home_url( '/?on_sale=1' ) ); ?>"
             class="nav-link" style="color:var(--gold);">
            Offers
          </a>
        </li>
      </ul>
    </nav>

    <!-- Nav Actions -->
    <div class="nav-actions">

      <button class="nav-icon-btn" id="searchToggle" aria-label="Search" title="Search">
        <?php echo luxe_icon( 'search' ); // phpcs:ignore ?>
      </button>

      <a href="<?php echo esc_url( luxe_is_woo() ? get_permalink( get_option('woocommerce_myaccount_page_id') ) : home_url('/account/') ); ?>"
         class="nav-icon-btn" aria-label="My Account" title="My Account">
        <?php echo luxe_icon( 'user' ); // phpcs:ignore ?>
      </a>

      <a href="<?php echo esc_url( luxe_is_woo() ? wc_get_cart_url() : home_url('/cart/') ); ?>"
         class="nav-icon-btn cart-btn" aria-label="Shopping Cart" title="Cart">
        <?php echo luxe_icon( 'cart' ); // phpcs:ignore ?>
        <?php $count = luxe_cart_count(); ?>
        <span class="cart-count" <?php echo $count === 0 ? 'hidden' : ''; ?> aria-live="polite">
          <?php echo esc_html( $count ); ?>
        </span>
      </a>

      <button class="hamburger" id="hamburgerBtn"
              aria-label="Open menu"
              aria-expanded="false"
              aria-controls="mobileMenu">
        <span></span><span></span><span></span>
      </button>

    </div><!-- .nav-actions -->

  </div><!-- .navbar-inner -->
</header><!-- .site-header -->

<!-- ============================================================
     MOBILE MENU OVERLAY
     ============================================================ -->
<div class="mobile-menu__overlay" id="mobileOverlay" aria-hidden="true"></div>

<!-- ============================================================
     MOBILE SLIDE-OUT MENU
     ============================================================ -->
<nav class="mobile-menu" id="mobileMenu"
     role="navigation"
     aria-label="Mobile Navigation"
     aria-hidden="true">

  <div class="mobile-menu__header">
    <span class="mobile-menu__logo">LUXE BEAUTY</span>
    <button class="mobile-menu__close"
            id="mobileMenuClose"
            aria-label="Close menu">
      <?php echo luxe_icon( 'close' ); // phpcs:ignore ?>
    </button>
  </div>

  <div class="mobile-menu__links">
    <?php
    $nav_items = [
      [ home_url('/'), 'Home' ],
      [ luxe_is_woo() ? get_permalink( wc_get_page_id('shop') ) : home_url('/shop/'), 'Shop All' ],
      [ home_url('/shop/'), 'Fragrances' ],
      [ home_url('/shop/'), 'Skin Care' ],
      [ home_url('/shop/'), 'Makeup' ],
      [ home_url('/?on_sale=1'), 'Offers & Sales' ],
      [ luxe_is_woo() ? get_permalink( get_option('woocommerce_myaccount_page_id') ) : home_url('/account/'), 'My Account' ],
    ];
    foreach ( $nav_items as [$url, $label] ) :
      $url = is_wp_error($url) ? home_url('/') : $url;
    ?>
      <a href="<?php echo esc_url( $url ); ?>" class="mobile-menu__link">
        <?php echo esc_html( $label ); ?>
        <span class="arrow" aria-hidden="true">→</span>
      </a>
    <?php endforeach; ?>
  </div>

  <div style="padding:1.5rem 2rem;border-top:1px solid var(--border-subtle);margin-top:auto;">
    <div style="display:flex;gap:.75rem;margin-bottom:1.25rem;">
      <?php foreach ( luxe_get_social_links() as $platform => $data ) :
        if ( $data['url'] && $data['url'] !== '#' ) :
      ?>
        <a href="<?php echo esc_url( $data['url'] ); ?>"
           class="social-link"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="<?php echo esc_attr( $data['label'] ); ?>">
          <?php echo $data['icon']; // phpcs:ignore ?>
        </a>
      <?php
        endif;
      endforeach; ?>
    </div>
    <a href="<?php echo esc_url( luxe_is_woo() ? wc_get_cart_url() : home_url('/cart/') ); ?>"
       class="btn btn-gold" style="width:100%;justify-content:center;">
      <?php echo luxe_icon( 'cart' ); // phpcs:ignore ?>
      Cart<?php $count = luxe_cart_count(); if ($count > 0) echo ' (' . esc_html($count) . ')'; ?>
    </a>
  </div>
</nav>

<!-- ============================================================
     SEARCH OVERLAY
     ============================================================ -->
<div class="search-overlay" id="searchOverlay" role="dialog" aria-modal="true" aria-label="Search" aria-hidden="true">
  <button class="search-overlay__close"
          id="searchClose"
          aria-label="Close search">
    <?php echo luxe_icon( 'close' ); // phpcs:ignore ?>
  </button>
  <div class="search-overlay__inner">
    <p style="font-size:.75rem;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:.75rem;">
      Search Our Collection
    </p>
    <?php if ( luxe_is_woo() ) : ?>
      <form role="search" method="get" action="<?php echo esc_url( home_url('/') ); ?>">
        <input type="hidden" name="post_type" value="product">
        <input type="search"
               name="s"
               id="searchInput"
               class="search-overlay__input"
               placeholder="Search fragrances, skincare, makeup…"
               value="<?php echo esc_attr( get_search_query() ); ?>"
               autocomplete="off"
               aria-label="Search products">
      </form>
    <?php else : ?>
      <?php get_search_form(); ?>
    <?php endif; ?>
    <p style="font-size:.75rem;color:var(--grey-light);margin-top:1.25rem;">
      Press <kbd style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:4px;padding:2px 6px;font-size:.7rem;">ESC</kbd> to close
    </p>
  </div>
</div>

<!-- Back to top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
    <path d="M12 19V5M5 12l7-7 7 7"/>
  </svg>
</button>

<!-- ============================================================
     MAIN CONTENT WRAPPER
     ============================================================ -->
<main id="main-content" class="site-main">

<style>
/* ---- Header / Navbar LTR styles ---- */
.announcement-bar {
  overflow: hidden;
  background: linear-gradient(90deg, var(--gold-dark, #A07840), var(--gold, #C9A96E), var(--gold-dark, #A07840));
  color: var(--black, #0D0D0D);
  padding: 10px 0;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .12em;
  text-transform: uppercase;
  position: relative;
  z-index: 101;
}
.announcement-bar__track {
  display: flex;
  white-space: nowrap;
  animation: marquee 35s linear infinite;
}
.announcement-bar__item { padding: 0 1.5rem; }
.announcement-bar__dot  { margin: 0 .5rem; opacity:.6; }
@keyframes marquee { 0%{transform:translateX(0)} 100%{transform:translateX(-50%)} }

.site-header {
  position: fixed;
  top: 40px; /* announcement bar height */
  left: 0; right: 0;
  z-index: 300;
  transition: background .35s ease, box-shadow .35s ease, top .35s ease;
}
.site-header.scrolled {
  background: rgba(13,13,13,.96);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  box-shadow: 0 1px 0 rgba(201,169,110,.12);
}
.navbar-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 20px 2rem;
  transition: padding .3s ease;
}
.site-header.scrolled .navbar-inner { padding: 12px 2rem; }

.navbar-brand { display:flex; flex-direction:column; line-height:1; }
.brand-main   { font-family:var(--font-display,'Playfair Display',serif); font-size:1.55rem; font-weight:700; color:var(--gold,#C9A96E); letter-spacing:.08em; }
.brand-sub    { font-size:.52rem; font-weight:600; letter-spacing:.32em; text-transform:uppercase; color:var(--grey-light,#ADADAD); margin-top:2px; }

.nav-primary  { display:flex; }
.nav-links    { display:flex; align-items:center; gap:2rem; }
.nav-link     { font-size:.76rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.78); transition:color .3s; position:relative; }
.nav-link::after { content:''; position:absolute; bottom:-4px; left:0; width:0; height:1px; background:var(--gold,#C9A96E); transition:width .3s; }
.nav-link:hover, .nav-link.is-active { color:var(--gold,#C9A96E); }
.nav-link:hover::after, .nav-link.is-active::after { width:100%; }

.nav-actions  { display:flex; align-items:center; gap:1.25rem; }
.nav-icon-btn { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,.8); transition:color .3s; cursor:pointer; background:none; border:none; position:relative; }
.nav-icon-btn svg { width:18px; height:18px; }
.nav-icon-btn:hover { color:var(--gold,#C9A96E); }
.cart-count   { position:absolute; top:-3px; right:-3px; width:17px; height:17px; background:var(--gold,#C9A96E); color:#0D0D0D; border-radius:50%; font-size:.58rem; font-weight:700; display:flex; align-items:center; justify-content:center; }
.cart-count[hidden] { display:none; }

.hamburger    { display:none; flex-direction:column; gap:5px; background:none; border:none; cursor:pointer; padding:4px; }
.hamburger span { display:block; width:22px; height:2px; background:#fff; transition:.35s; }
.hamburger.is-active span:nth-child(1) { transform:translateY(7px) rotate(45deg); }
.hamburger.is-active span:nth-child(2) { opacity:0; }
.hamburger.is-active span:nth-child(3) { transform:translateY(-7px) rotate(-45deg); }

.mobile-menu__overlay { position:fixed; inset:0; background:rgba(0,0,0,.7); z-index:298; opacity:0; pointer-events:none; transition:opacity .35s; }
.mobile-menu__overlay.is-open { opacity:1; pointer-events:all; }
.mobile-menu { position:fixed; top:0; right:-100%; width:min(340px,90vw); height:100vh; background:var(--black-soft,#1A1A1A); border-left:1px solid rgba(201,169,110,.15); z-index:299; padding:0; display:flex; flex-direction:column; transition:right .4s cubic-bezier(.23,1,.32,1); overflow-y:auto; }
.mobile-menu.is-open { right:0; }
.mobile-menu__header { display:flex; align-items:center; justify-content:space-between; padding:1.5rem 2rem; border-bottom:1px solid rgba(255,255,255,.06); }
.mobile-menu__logo   { font-family:var(--font-display,'Playfair Display',serif); font-size:1.2rem; color:var(--gold,#C9A96E); }
.mobile-menu__close  { width:36px; height:36px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,.5); cursor:pointer; background:none; border:none; }
.mobile-menu__close svg { width:18px; height:18px; }
.mobile-menu__links  { display:flex; flex-direction:column; padding:1rem 0; }
.mobile-menu__link   { display:flex; align-items:center; justify-content:space-between; padding:.9rem 2rem; font-size:.9rem; font-weight:500; color:rgba(255,255,255,.75); border-bottom:1px solid rgba(255,255,255,.04); transition:color .2s; }
.mobile-menu__link:hover { color:var(--gold,#C9A96E); }

.search-overlay { position:fixed; inset:0; background:rgba(13,13,13,.97); z-index:400; display:flex; align-items:center; justify-content:center; opacity:0; pointer-events:none; transition:opacity .35s; }
.search-overlay.is-open { opacity:1; pointer-events:all; }
.search-overlay__close { position:absolute; top:2rem; right:2rem; width:44px; height:44px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:rgba(255,255,255,.5); cursor:pointer; background:rgba(255,255,255,.05); border:none; }
.search-overlay__close svg { width:20px; height:20px; }
.search-overlay__inner { width:100%; max-width:640px; padding:0 2rem; }
.search-overlay__input { width:100%; background:transparent; border:none; border-bottom:2px solid var(--gold,#C9A96E); color:#fff; font-family:var(--font-display,'Playfair Display',serif); font-size:2.2rem; padding:.75rem 0; outline:none; }
.search-overlay__input::placeholder { color:rgba(255,255,255,.25); }

.back-to-top { position:fixed; bottom:2rem; right:2rem; width:44px; height:44px; border-radius:50%; background:var(--gold,#C9A96E); color:#0D0D0D; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:200; opacity:0; transform:translateY(20px); transition:.35s; border:none; box-shadow:0 4px 20px rgba(201,169,110,.4); }
.back-to-top.is-visible { opacity:1; transform:translateY(0); }
.back-to-top:hover { background:var(--gold-light,#E2C99A); transform:translateY(-3px); }

@media (max-width:1024px) {
  .nav-primary { display:none; }
  .hamburger   { display:flex; }
}
</style>

<script>
(function() {
  var header     = document.getElementById('siteHeader');
  var bar        = document.getElementById('announcementBar');
  var hamburger  = document.getElementById('hamburgerBtn');
  var mobileMenu = document.getElementById('mobileMenu');
  var overlay    = document.getElementById('mobileOverlay');
  var closeBtn   = document.getElementById('mobileMenuClose');
  var searchBtn  = document.getElementById('searchToggle');
  var searchBox  = document.getElementById('searchOverlay');
  var searchClose= document.getElementById('searchClose');
  var backTop    = document.getElementById('backToTop');

  /* Sticky header */
  function updateHeader() {
    var barH = bar ? bar.offsetHeight : 40;
    header.style.top = barH + 'px';
    header.classList.toggle('scrolled', window.scrollY > 80);
    if (backTop) backTop.classList.toggle('is-visible', window.scrollY > 400);
  }
  window.addEventListener('scroll', updateHeader, {passive:true});
  window.addEventListener('resize', updateHeader, {passive:true});
  updateHeader();

  /* Back to top */
  if (backTop) backTop.addEventListener('click', function() { window.scrollTo({top:0,behavior:'smooth'}); });

  /* Mobile menu */
  function openMobile()  { hamburger.classList.add('is-active'); mobileMenu.classList.add('is-open'); overlay.classList.add('is-open'); hamburger.setAttribute('aria-expanded','true'); document.body.style.overflow='hidden'; }
  function closeMobile() { hamburger.classList.remove('is-active'); mobileMenu.classList.remove('is-open'); overlay.classList.remove('is-open'); hamburger.setAttribute('aria-expanded','false'); document.body.style.overflow=''; }

  if (hamburger) hamburger.addEventListener('click', function() { mobileMenu.classList.contains('is-open') ? closeMobile() : openMobile(); });
  if (closeBtn)  closeBtn.addEventListener('click', closeMobile);
  if (overlay)   overlay.addEventListener('click', closeMobile);

  /* Search overlay */
  function openSearch()  { searchBox.classList.add('is-open'); searchBox.setAttribute('aria-hidden','false'); document.getElementById('searchInput') && document.getElementById('searchInput').focus(); document.body.style.overflow='hidden'; }
  function closeSearch() { searchBox.classList.remove('is-open'); searchBox.setAttribute('aria-hidden','true'); document.body.style.overflow=''; }

  if (searchBtn)   searchBtn.addEventListener('click', openSearch);
  if (searchClose) searchClose.addEventListener('click', closeSearch);
  if (searchBox)   searchBox.addEventListener('click', function(e) { if (e.target===searchBox) closeSearch(); });

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeMobile(); closeSearch(); }
  });

  /* Scroll animations via Intersection Observer */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function(entries) {
      entries.forEach(function(en) {
        if (en.isIntersecting) { en.target.classList.add('visible'); io.unobserve(en.target); }
      });
    }, {threshold:.1, rootMargin:'0px 0px -40px 0px'});
    document.querySelectorAll('.fade-up,.fade-left,.fade-right,.reveal').forEach(function(el) { io.observe(el); });
  } else {
    document.querySelectorAll('.fade-up,.fade-left,.fade-right,.reveal').forEach(function(el) { el.classList.add('visible'); });
  }
})();
</script>
