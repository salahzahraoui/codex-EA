<?php
/**
 * Template Name: الصفحة الرئيسية – Luxe Beauty Home
 *
 * Custom homepage with Three.js 3D particle hero, featured categories
 * grid (RTL Arabic), New Arrivals with GSAP scroll animations,
 * luxury brand marquee, Bestsellers, Testimonials carousel (Swiper),
 * Instagram mockup grid, and email newsletter signup.
 *
 * @package LuxeBeauty
 * @version 2.0.0
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>

<!-- ========================================
     HERO — Three.js 3D Particle Field
======================================== -->
<section class="hero" id="heroSection">
  <canvas id="hero-canvas" aria-hidden="true"></canvas>

  <!-- 3D floating orbs (CSS) -->
  <div class="hero-orbs" aria-hidden="true">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>

  <div class="hero-content">
    <div class="hero-eyebrow">
      <span></span>Luxury Beauty Collection 2025<span></span>
    </div>
    <h1 class="hero-title">
      Where Elegance<br>
      Meets <span class="highlight">Technology</span>
    </h1>
    <p class="hero-description">
      Discover an exclusive world of premium fragrances, luxury skincare, and haute couture cosmetics — curated for those who define their own standard of beauty.
    </p>
    <div class="hero-actions">
      <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn btn-gold">
        <i class="fas fa-shopping-bag"></i>
        Explore Collection
      </a>
      <a href="#categories-section" class="btn btn-outline">
        Discover More
      </a>
    </div>
  </div>

  <div class="hero-scroll" aria-hidden="true">
    <div class="hero-scroll-line"></div>
    <span>Scroll</span>
  </div>
</section>

<!-- ========================================
     FEATURE STRIP
======================================== -->
<div class="feature-strip">
  <div class="container">
    <div class="feature-strip-inner">
      <div class="feature-item">
        <i class="fas fa-shipping-fast fi-icon"></i>
        <div class="feature-item-text">
          <strong>Free Shipping</strong>
          <span>On orders over $150</span>
        </div>
      </div>
      <div class="feature-item">
        <i class="fas fa-shield-alt fi-icon"></i>
        <div class="feature-item-text">
          <strong>100% Authentic</strong>
          <span>Certified genuine products</span>
        </div>
      </div>
      <div class="feature-item">
        <i class="fas fa-undo-alt fi-icon"></i>
        <div class="feature-item-text">
          <strong>Easy Returns</strong>
          <span>30-day hassle-free policy</span>
        </div>
      </div>
      <div class="feature-item">
        <i class="fas fa-gift fi-icon"></i>
        <div class="feature-item-text">
          <strong>Gift Wrapping</strong>
          <span>Complimentary luxury packaging</span>
        </div>
      </div>
      <div class="feature-item">
        <i class="fas fa-headset fi-icon"></i>
        <div class="feature-item-text">
          <strong>Concierge Support</strong>
          <span>Mon – Sat, 9am – 6pm</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ========================================
     CATEGORIES
======================================== -->
<section class="categories-section section-pad" id="categories-section">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Explore Our World</span>
      <h2 class="section-title">Shop by Category</h2>
      <div class="divider-gold center"></div>
    </div>

    <div class="category-grid">

      <?php
      $cats = get_terms( [
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
        'number'     => 4,
        'exclude'    => get_option( 'default_product_cat' ),
      ] );

      // Fallback static categories if WooCommerce has no categories set up
      $static_cats = [
        [ 'name' => 'Fragrances',  'label' => 'Eau de Parfum & Toilette', 'count' => '120+ products', 'class' => 'cat-img-perfume',  'icon' => '🌸' ],
        [ 'name' => 'Lip Colour',  'label' => 'Lipstick & Lip Care',      'count' => '85+ products',  'class' => 'cat-img-lipstick', 'icon' => '💄' ],
        [ 'name' => 'Skin Care',   'label' => 'Serums & Moisturisers',    'count' => '200+ products', 'class' => 'cat-img-skincare', 'icon' => '✨' ],
        [ 'name' => 'Makeup',      'label' => 'Foundation, Eyes & More',  'count' => '160+ products', 'class' => 'cat-img-makeup',   'icon' => '🎨' ],
      ];

      if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) :
        foreach ( $cats as $idx => $cat ) :
          $thumb_id  = get_term_meta( $cat->term_id, 'thumbnail_id', true );
          $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'luxe-category-banner' ) : '';
          $link      = get_term_link( $cat );
          $s         = $static_cats[ $idx % 4 ];
      ?>
        <a href="<?php echo esc_url( $link ); ?>" class="category-card fade-up delay-<?php echo $idx + 1; ?>">
          <?php if ( $thumb_url ) : ?>
            <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>" class="category-card-img">
          <?php else : ?>
            <div class="category-card-img <?php echo esc_attr( $s['class'] ); ?>" style="width:100%;height:100%;"></div>
            <div class="cat-icon-wrap" aria-hidden="true">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                  d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9 9-4.03 9-9-4.03-9-9-9zm0 0v9m0 0l-3-3m3 3l3-3"/>
              </svg>
            </div>
          <?php endif; ?>
          <div class="category-card-overlay"></div>
          <div class="category-card-body">
            <div class="category-card-label"><?php echo esc_html( $s['label'] ); ?></div>
            <div class="category-card-name"><?php echo esc_html( $cat->name ); ?></div>
            <div class="category-card-count"><?php echo esc_html( $cat->count ); ?> products</div>
          </div>
          <div class="category-card-arrow"><i class="fas fa-arrow-right"></i></div>
        </a>
      <?php
        endforeach;
      else :
        foreach ( $static_cats as $idx => $s ) :
      ?>
        <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
           class="category-card fade-up delay-<?php echo $idx + 1; ?>">
          <div class="category-card-img <?php echo esc_attr( $s['class'] ); ?>" style="width:100%;height:100%;"></div>
          <div class="cat-icon-wrap" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <circle cx="12" cy="12" r="9" stroke-width="0.8"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 7v5l3 3"/>
            </svg>
          </div>
          <div class="category-card-overlay"></div>
          <div class="category-card-body">
            <div class="category-card-label"><?php echo esc_html( $s['label'] ); ?></div>
            <div class="category-card-name"><?php echo esc_html( $s['name'] ); ?></div>
            <div class="category-card-count"><?php echo esc_html( $s['count'] ); ?></div>
          </div>
          <div class="category-card-arrow"><i class="fas fa-arrow-right"></i></div>
        </a>
      <?php
        endforeach;
      endif;
      ?>

    </div><!-- .category-grid -->
  </div><!-- .container -->
</section>

<!-- ========================================
     NEW ARRIVALS — 3D Flip Product Cards
======================================== -->
<section class="products-section section-pad">
  <div class="container">
    <div class="products-header">
      <div>
        <span class="section-label fade-up">Just Arrived</span>
        <h2 class="section-title fade-up delay-1">New Arrivals</h2>
        <div class="divider-gold fade-up delay-2"></div>
      </div>
      <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"
         class="btn btn-outline fade-up delay-2">View All</a>
    </div>

    <!-- Tabs -->
    <div class="tabs-wrapper fade-up">
      <button class="tab-btn active" data-filter="all">All</button>
      <button class="tab-btn" data-filter="fragrance">Fragrances</button>
      <button class="tab-btn" data-filter="skincare">Skin Care</button>
      <button class="tab-btn" data-filter="makeup">Makeup</button>
    </div>

    <div class="products-grid" id="homeProductsGrid">
      <?php
      $new_products = wc_get_products( [
        'limit'   => 8,
        'status'  => 'publish',
        'orderby' => 'date',
        'order'   => 'DESC',
      ] );

      if ( ! empty( $new_products ) ) :
        foreach ( $new_products as $product ) :
          $img_id  = $product->get_image_id();
          $img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'luxe-product-card' ) : wc_placeholder_img_src();
          $brand   = luxe_get_brand( $product->get_id() );
          $rating  = $product->get_average_rating();
          $r_count = $product->get_rating_count();
          $is_new  = get_post_meta( $product->get_id(), '_luxe_is_new', true ) === 'yes';
          $is_sale = $product->is_on_sale();
          $sale_pct = 0;
          if ( $is_sale && $product->get_regular_price() ) {
            $sale_pct = round(
              ( (float) $product->get_regular_price() - (float) $product->get_sale_price() )
              / (float) $product->get_regular_price() * 100
            );
          }
      ?>
      <div class="product-card-scene">
        <div class="product-card" role="group" aria-label="<?php echo esc_attr( $product->get_name() ); ?>">

          <!-- Front face -->
          <div class="product-card-face">
            <div class="product-card-img-wrap">
              <img src="<?php echo esc_url( $img_url ); ?>"
                   alt="<?php echo esc_attr( $product->get_name() ); ?>"
                   loading="lazy"
                   width="560" height="560">
              <?php if ( $is_new )  : ?>
                <span class="product-badge badge-new">New</span>
              <?php elseif ( $is_sale ) : ?>
                <span class="product-badge badge-sale">−<?php echo esc_html( $sale_pct ); ?>%</span>
              <?php endif; ?>
              <button class="product-wishlist" aria-label="Add to wishlist">
                <i class="far fa-heart"></i>
              </button>
            </div>
            <div class="product-card-info">
              <?php if ( $brand ) : ?>
                <div class="product-brand"><?php echo esc_html( $brand ); ?></div>
              <?php endif; ?>
              <h3 class="product-name">
                <a href="<?php echo esc_url( $product->get_permalink() ); ?>">
                  <?php echo esc_html( $product->get_name() ); ?>
                </a>
              </h3>
              <div class="product-rating">
                <?php echo luxe_stars( (float) $rating ); ?>
                <span class="rating-count">(<?php echo esc_html( $r_count ); ?>)</span>
              </div>
              <div class="product-price">
                <span class="price-current"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
              </div>
            </div>
          </div><!-- .product-card-face (front) -->

          <!-- Back face -->
          <div class="product-card-face product-card-back">
            <div class="product-back-name"><?php echo esc_html( $product->get_name() ); ?></div>
            <div class="product-back-desc">
              <?php echo wp_kses_post( wp_trim_words( $product->get_short_description(), 18, '…' ) ); ?>
            </div>
            <a href="<?php echo esc_url( $product->get_permalink() ); ?>"
               class="btn btn-gold" style="font-size:0.72rem;padding:10px 24px;">
              View Product
            </a>
            <?php
            woocommerce_template_loop_add_to_cart( [ 'quantity' => 1 ] );
            ?>
            <button class="product-wishlist" style="position:static;width:auto;height:auto;border-radius:0;background:transparent;color:var(--gray-mid);" aria-label="Wishlist">
              <i class="far fa-heart"></i> Save
            </button>
          </div><!-- .product-card-face (back) -->

        </div><!-- .product-card -->
      </div><!-- .product-card-scene -->
      <?php
        endforeach;
      else :
        // Show placeholder cards when no products
        for ( $i = 0; $i < 4; $i++ ) :
      ?>
      <div class="product-card-scene">
        <div class="product-card">
          <div class="product-card-face">
            <div class="product-card-img-wrap">
              <div class="skeleton" style="width:100%;height:100%;"></div>
              <span class="product-badge badge-new">New</span>
            </div>
            <div class="product-card-info">
              <div class="product-brand">Maison Luxe</div>
              <h3 class="product-name">Premium Fragrance No. <?php echo $i + 1; ?></h3>
              <div class="product-rating"><?php echo luxe_stars( 4.5 ); ?> <span class="rating-count">(128)</span></div>
              <div class="product-price"><span class="price-current">$185.00</span></div>
            </div>
          </div>
          <div class="product-card-face product-card-back">
            <div class="product-back-name">Premium Fragrance</div>
            <div class="product-back-desc">An exquisite blend of bergamot, rose, and cedarwood. Long-lasting and captivating.</div>
            <a href="#" class="btn btn-gold" style="font-size:0.72rem;padding:10px 24px;">View Product</a>
          </div>
        </div>
      </div>
      <?php
        endfor;
      endif;
      ?>
    </div><!-- .products-grid -->

  </div><!-- .container -->
</section>

<!-- ========================================
     BRANDS MARQUEE
======================================== -->
<div class="brands-section">
  <div class="brands-marquee" aria-label="Our luxury brand partners">
    <?php
    $brands = [ 'Chanel', 'Dior', 'YSL', 'Givenchy', 'Hermès', 'Lancôme', 'La Mer', 'Sisley', 'Guerlain', 'Byredo', 'Maison Margiela', 'Tom Ford', 'Jo Malone', 'Creed', 'Amouage' ];
    // Duplicate for seamless loop
    $brands = array_merge( $brands, $brands );
    foreach ( $brands as $b ) :
    ?>
      <span class="brand-logo"><?php echo esc_html( $b ); ?></span>
    <?php endforeach; ?>
  </div>
</div>

<!-- ========================================
     BESTSELLERS BANNER
======================================== -->
<section class="banner-section">
  <div class="container">
    <div class="banner-inner">
      <div class="banner-content fade-left">
        <span class="banner-tag">
          <i class="fas fa-crown"></i> Collection Prestige
        </span>
        <h2 class="section-title" style="margin-bottom:1rem;">
          The Art of<br>Perfumery
        </h2>
        <div class="divider-gold"></div>
        <p class="section-sub" style="margin:1rem 0 2rem;">
          Our Prestige Collection brings together the most coveted fragrances from master perfumers around the world. Each bottle is a masterpiece — a story told through scent.
        </p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn btn-gold">
            Explore Fragrances
          </a>
          <a href="#" class="btn btn-outline">Learn More</a>
        </div>
        <div style="display:flex;gap:2rem;margin-top:2.5rem;">
          <div>
            <div style="font-family:var(--font-serif);font-size:2rem;font-weight:700;color:var(--gold);">500+</div>
            <div style="font-size:0.7rem;letter-spacing:0.1em;color:var(--gray-mid);text-transform:uppercase;">Fragrances</div>
          </div>
          <div>
            <div style="font-family:var(--font-serif);font-size:2rem;font-weight:700;color:var(--gold);">40+</div>
            <div style="font-size:0.7rem;letter-spacing:0.1em;color:var(--gray-mid);text-transform:uppercase;">Luxury Brands</div>
          </div>
          <div>
            <div style="font-family:var(--font-serif);font-size:2rem;font-weight:700;color:var(--gold);">120K+</div>
            <div style="font-size:0.7rem;letter-spacing:0.1em;color:var(--gray-mid);text-transform:uppercase;">Happy Clients</div>
          </div>
        </div>
      </div>

      <div class="banner-img-container fade-right" id="perfumeCanvas3D">
        <div class="banner-img-circle">
          <div class="banner-product-icon">🌸</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========================================
     BESTSELLERS
======================================== -->
<section class="products-section section-pad" style="background:var(--black-soft);">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:3rem;">
      <span class="section-label">Most Loved</span>
      <h2 class="section-title">Bestsellers</h2>
      <div class="divider-gold center"></div>
    </div>

    <div class="products-grid">
      <?php
      $bestsellers = wc_get_products( [
        'limit'   => 4,
        'status'  => 'publish',
        'orderby' => 'popularity',
        'order'   => 'DESC',
      ] );

      if ( ! empty( $bestsellers ) ) :
        foreach ( $bestsellers as $product ) :
          $img_id  = $product->get_image_id();
          $img_url = $img_id ? wp_get_attachment_image_url( $img_id, 'luxe-product-card' ) : wc_placeholder_img_src();
          $brand   = luxe_get_brand( $product->get_id() );
          $rating  = $product->get_average_rating();
          $r_count = $product->get_rating_count();
      ?>
      <div class="product-card-scene">
        <div class="product-card">
          <div class="product-card-face">
            <div class="product-card-img-wrap">
              <img src="<?php echo esc_url( $img_url ); ?>"
                   alt="<?php echo esc_attr( $product->get_name() ); ?>"
                   loading="lazy">
              <span class="product-badge badge-hot">Bestseller</span>
            </div>
            <div class="product-card-info">
              <?php if ( $brand ) : ?>
                <div class="product-brand"><?php echo esc_html( $brand ); ?></div>
              <?php endif; ?>
              <h3 class="product-name">
                <a href="<?php echo esc_url( $product->get_permalink() ); ?>">
                  <?php echo esc_html( $product->get_name() ); ?>
                </a>
              </h3>
              <div class="product-rating"><?php echo luxe_stars( (float) $rating ); ?> <span class="rating-count">(<?php echo esc_html( $r_count ); ?>)</span></div>
              <div class="product-price"><span class="price-current"><?php echo wp_kses_post( $product->get_price_html() ); ?></span></div>
            </div>
          </div>
          <div class="product-card-face product-card-back">
            <div class="product-back-name"><?php echo esc_html( $product->get_name() ); ?></div>
            <div class="product-back-desc"><?php echo wp_kses_post( wp_trim_words( $product->get_short_description(), 18, '…' ) ); ?></div>
            <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="btn btn-gold" style="font-size:0.72rem;padding:10px 24px;">View Product</a>
          </div>
        </div>
      </div>
      <?php
        endforeach;
      else :
        // Placeholder bestsellers
        $ph = [
          [ 'n' => 'Oud Royale', 'p' => '$345.00', 'r' => 5 ],
          [ 'n' => 'Rose Eternelle', 'p' => '$210.00', 'r' => 4.5 ],
          [ 'n' => 'Black Opium', 'p' => '$180.00', 'r' => 4.8 ],
          [ 'n' => 'Gold Elixir Serum', 'p' => '$290.00', 'r' => 4.9 ],
        ];
        foreach ( $ph as $item ) :
      ?>
      <div class="product-card-scene">
        <div class="product-card">
          <div class="product-card-face">
            <div class="product-card-img-wrap">
              <div class="skeleton" style="width:100%;height:100%;"></div>
              <span class="product-badge badge-hot">Bestseller</span>
            </div>
            <div class="product-card-info">
              <div class="product-brand">Maison Luxe</div>
              <h3 class="product-name"><?php echo esc_html( $item['n'] ); ?></h3>
              <div class="product-rating"><?php echo luxe_stars( $item['r'] ); ?> <span class="rating-count">(256)</span></div>
              <div class="product-price"><span class="price-current"><?php echo esc_html( $item['p'] ); ?></span></div>
            </div>
          </div>
          <div class="product-card-face product-card-back">
            <div class="product-back-name"><?php echo esc_html( $item['n'] ); ?></div>
            <div class="product-back-desc">A timeless signature fragrance from our Prestige collection. Crafted by master perfumers.</div>
            <a href="#" class="btn btn-gold" style="font-size:0.72rem;padding:10px 24px;">View Product</a>
          </div>
        </div>
      </div>
      <?php
        endforeach;
      endif;
      ?>
    </div>

  </div>
</section>

<!-- ========================================
     TESTIMONIALS
======================================== -->
<section class="testimonials-section section-pad">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:0;">
      <span class="section-label">Client Stories</span>
      <h2 class="section-title">What Our Clients Say</h2>
      <div class="divider-gold center"></div>
    </div>

    <div class="testimonials-grid">
      <?php
      $testimonials = [
        [
          'text'     => '"The Oud Royale is absolutely magnificent. I have never experienced such a long-lasting, complex fragrance. The packaging alone is a work of art — worth every penny."',
          'name'     => 'Sophia W.',
          'location' => 'London, UK',
          'rating'   => 5,
          'initial'  => 'S',
        ],
        [
          'text'     => '"I ordered the Gold Elixir Serum and my skin has never felt this radiant. The service was impeccable — my order arrived beautifully wrapped, like a true luxury gift."',
          'name'     => 'Amelia R.',
          'location' => 'New York, USA',
          'rating'   => 5,
          'initial'  => 'A',
        ],
        [
          'text'     => '"Discovering Luxe Beauty was a revelation. The curation is extraordinary — every product is genuinely premium. I trust them completely for my most important purchases."',
          'name'     => 'Isabella M.',
          'location' => 'Milan, Italy',
          'rating'   => 5,
          'initial'  => 'I',
        ],
      ];
      foreach ( $testimonials as $t ) :
      ?>
      <div class="testimonial-card fade-up">
        <div class="testimonial-stars">
          <?php for ( $i = 0; $i < $t['rating']; $i++ ) echo '★'; ?>
        </div>
        <p class="testimonial-text"><?php echo esc_html( $t['text'] ); ?></p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><?php echo esc_html( $t['initial'] ); ?></div>
          <div>
            <div class="testimonial-name"><?php echo esc_html( $t['name'] ); ?></div>
            <div class="testimonial-location"><?php echo esc_html( $t['location'] ); ?></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ========================================
     HERO 3D INLINE STYLES
======================================== -->
<style>
.hero-orbs { position: absolute; inset: 0; pointer-events: none; z-index: 1; }
.orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(60px);
  opacity: 0.12;
}
.orb-1 {
  width: 500px; height: 500px;
  background: var(--gold);
  top: -100px; right: -100px;
  animation: float-orb 8s ease-in-out infinite;
}
.orb-2 {
  width: 300px; height: 300px;
  background: var(--rose);
  bottom: 0; left: 10%;
  animation: float-orb 10s ease-in-out infinite reverse;
}
.orb-3 {
  width: 200px; height: 200px;
  background: var(--gold-light);
  top: 40%; left: 40%;
  animation: float-orb 12s ease-in-out infinite 2s;
}
@keyframes float-orb {
  0%, 100% { transform: translateY(0) scale(1); }
  50%       { transform: translateY(-40px) scale(1.08); }
}
</style>

<!-- ========================================
     THREE.JS HERO SCRIPT
======================================== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof THREE === 'undefined') return;

  const canvas   = document.getElementById('hero-canvas');
  const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.setSize(window.innerWidth, window.innerHeight);

  const scene  = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
  camera.position.z = 5;

  // Gold particle field
  const geometry = new THREE.BufferGeometry();
  const COUNT    = 3000;
  const positions = new Float32Array(COUNT * 3);
  const sizes     = new Float32Array(COUNT);

  for (let i = 0; i < COUNT; i++) {
    positions[i * 3]     = (Math.random() - 0.5) * 20;
    positions[i * 3 + 1] = (Math.random() - 0.5) * 20;
    positions[i * 3 + 2] = (Math.random() - 0.5) * 10;
    sizes[i] = Math.random() * 2 + 0.5;
  }

  geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  geometry.setAttribute('size',     new THREE.BufferAttribute(sizes, 1));

  const material = new THREE.PointsMaterial({
    color: 0xC9A96E,
    size: 0.04,
    transparent: true,
    opacity: 0.6,
    blending: THREE.AdditiveBlending,
    depthWrite: false,
  });

  const particles = new THREE.Points(geometry, material);
  scene.add(particles);

  // Floating 3D rings
  const ringMat = new THREE.MeshBasicMaterial({
    color: 0xC9A96E,
    transparent: true,
    opacity: 0.08,
    side: THREE.DoubleSide,
    wireframe: true,
  });

  const rings = [];
  [1.8, 2.6, 3.4].forEach(function(r, idx) {
    const geo  = new THREE.TorusGeometry(r, 0.008, 8, 100);
    const mesh = new THREE.Mesh(geo, ringMat.clone());
    mesh.rotation.x = Math.PI / 4 + idx * 0.3;
    mesh.rotation.y = idx * 0.6;
    scene.add(mesh);
    rings.push(mesh);
  });

  // Mouse parallax
  let mouseX = 0, mouseY = 0;
  window.addEventListener('mousemove', function(e) {
    mouseX = (e.clientX / window.innerWidth  - 0.5) * 0.6;
    mouseY = (e.clientY / window.innerHeight - 0.5) * 0.4;
  });

  // Resize
  window.addEventListener('resize', function() {
    renderer.setSize(window.innerWidth, window.innerHeight);
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
  });

  // Animate
  let t = 0;
  (function animate() {
    requestAnimationFrame(animate);
    t += 0.003;

    particles.rotation.y = t * 0.06 + mouseX * 0.3;
    particles.rotation.x = t * 0.02 + mouseY * 0.2;

    rings.forEach(function(ring, idx) {
      ring.rotation.z = t * (0.12 + idx * 0.04);
      ring.rotation.y = t * 0.08 + mouseX * 0.5;
    });

    camera.position.x += (mouseX * 0.5 - camera.position.x) * 0.04;
    camera.position.y += (-mouseY * 0.3 - camera.position.y) * 0.04;

    renderer.render(scene, camera);
  })();
});
</script>

<?php get_footer(); ?>
