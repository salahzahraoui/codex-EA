<?php
/**
 * Template Name: Home Page — Luxe Beauty
 *
 * Custom homepage: Three.js 3D particle hero, featured categories,
 * New Arrivals with 3D flip cards, brands marquee, Bestsellers, Testimonials.
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>

<!-- =============================================
     HERO — Three.js 3D Particle Field
============================================= -->
<section class="hero" id="heroSection">
  <canvas id="hero-canvas" aria-hidden="true"></canvas>
  <div class="hero-orbs" aria-hidden="true">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>
  <div class="hero-content">
    <div class="hero-eyebrow"><span></span>Luxury Beauty Collection 2025<span></span></div>
    <h1 class="hero-title">
      Where Elegance<br>Meets <span class="highlight">Technology</span>
    </h1>
    <p class="hero-description">
      Discover an exclusive world of premium fragrances, luxury skincare, and haute couture cosmetics — curated for those who define their own standard of beauty.
    </p>
    <div class="hero-actions">
      <a href="<?php echo esc_url( luxe_is_woo() ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/') ); ?>" class="btn btn-gold">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        Explore Collection
      </a>
      <a href="#categories-section" class="btn btn-outline">Discover More</a>
    </div>
  </div>
  <div class="hero-scroll" aria-hidden="true">
    <div class="hero-scroll-line"></div>
    <span>Scroll</span>
  </div>
</section>

<!-- =============================================
     FEATURE STRIP
============================================= -->
<div class="feature-strip">
  <div class="container">
    <div class="feature-strip-inner">
      <?php
      $features = [
        ['truck',  'Free Shipping',       'On orders over $150'],
        ['shield', '100% Authentic',      'Certified genuine products'],
        ['arrow-right', 'Easy Returns',   '30-day hassle-free policy'],
        ['gift',   'Gift Wrapping',       'Complimentary luxury packaging'],
        ['phone',  'Concierge Support',   'Mon – Sat, 9am – 6pm'],
      ];
      foreach ($features as [$icon, $title, $sub]) : ?>
        <div class="feature-item">
          <span style="color:var(--gold,#C9A96E);flex-shrink:0;"><?php echo luxe_icon($icon); // phpcs:ignore ?></span>
          <div class="feature-item-text">
            <strong><?php echo esc_html($title); ?></strong>
            <span><?php echo esc_html($sub); ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- =============================================
     CATEGORIES
============================================= -->
<section class="categories-section section-pad" id="categories-section">
  <div class="container">
    <div class="text-center fade-up">
      <span class="section-label">Explore Our World</span>
      <h2 class="section-title" style="text-align:center;">Shop by Category</h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="category-grid">
      <?php
      $static_cats = [
        ['Fragrances', 'Eau de Parfum & Toilette', '120+ products', 'cat-img-perfume'],
        ['Lip Colour',  'Lipstick & Lip Care',      '85+ products',  'cat-img-lipstick'],
        ['Skin Care',   'Serums & Moisturisers',    '200+ products', 'cat-img-skincare'],
        ['Makeup',      'Foundation, Eyes & More',  '160+ products', 'cat-img-makeup'],
      ];
      $cats = luxe_is_woo() ? get_terms(['taxonomy'=>'product_cat','hide_empty'=>false,'number'=>4,'exclude'=>[get_option('default_product_cat')]]) : [];
      $display = (!is_wp_error($cats) && !empty($cats)) ? $cats : null;
      foreach ($static_cats as $idx => $s) :
        $link = $display ? get_term_link($display[$idx] ?? $display[0]) : home_url('/shop/');
        $link = is_wp_error($link) ? home_url('/shop/') : $link;
        $name = $display ? ($display[$idx]->name ?? $s[0]) : $s[0];
        $count = $display ? (($display[$idx]->count ?? 0).'  products') : $s[2];
      ?>
        <a href="<?php echo esc_url($link); ?>" class="category-card fade-up delay-<?php echo $idx+1; ?>">
          <div class="category-card-img <?php echo esc_attr($s[3]); ?>" style="width:100%;height:100%;"></div>
          <div class="category-card-overlay"></div>
          <div class="category-card-body">
            <div class="category-card-label"><?php echo esc_html($s[1]); ?></div>
            <div class="category-card-name"><?php echo esc_html($name); ?></div>
            <div class="category-card-count"><?php echo esc_html($count); ?></div>
          </div>
          <div class="category-card-arrow">→</div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =============================================
     NEW ARRIVALS — 3D Flip Cards
============================================= -->
<section class="products-section section-pad">
  <div class="container">
    <div class="products-header">
      <div>
        <span class="section-label fade-up">Just Arrived</span>
        <h2 class="section-title fade-up delay-1">New Arrivals</h2>
        <div class="divider-gold fade-up delay-2"></div>
      </div>
      <a href="<?php echo esc_url( luxe_is_woo() ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/') ); ?>" class="btn btn-outline fade-up delay-2">View All</a>
    </div>

    <div class="products-grid">
      <?php
      $placeholder_products = [
        ['Oud Royale Eau de Parfum', '$345', 'Maison Luxe', 5],
        ['Rose Eternelle', '$210', 'Chanel', 4.5],
        ['Black Diamond Serum', '$290', 'La Mer', 5],
        ['Velvet Lip Colour No.12', '$85', 'Dior', 4.8],
        ['Gold Radiance Cream', '$420', 'La Prairie', 5],
        ['Midnight Oud', '$380', 'Tom Ford', 4.9],
        ['Silk Foundation SPF 30', '$95', 'Armani Beauty', 4.7],
        ['Gardenia Bloom Perfume', '$175', 'Jo Malone', 4.6],
      ];

      if ( luxe_is_woo() ) :
        $prods = wc_get_products(['limit'=>8,'status'=>'publish','orderby'=>'date','order'=>'DESC']);
      else :
        $prods = [];
      endif;

      if ( !empty($prods) ) :
        foreach ($prods as $product) :
          $iid  = $product->get_image_id();
          $iurl = $iid ? wp_get_attachment_image_url($iid,'woocommerce_thumbnail') : wc_placeholder_img_src();
          $brand = luxe_get_brand($product->get_id());
      ?>
        <div class="product-card-scene">
          <div class="product-card">
            <div class="product-card-face">
              <div class="product-card-img-wrap">
                <img src="<?php echo esc_url($iurl); ?>" alt="<?php echo esc_attr($product->get_name()); ?>" loading="lazy">
                <span class="product-badge badge-new">New</span>
              </div>
              <div class="product-card-info">
                <?php if ($brand) : ?><div class="product-brand"><?php echo esc_html($brand); ?></div><?php endif; ?>
                <h3 class="product-name"><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a></h3>
                <div class="product-rating"><?php echo luxe_stars((float)$product->get_average_rating()); ?></div>
                <div class="product-price"><span class="price-current"><?php echo wp_kses_post($product->get_price_html()); ?></span></div>
              </div>
            </div>
            <div class="product-card-face product-card-back">
              <div class="product-back-name"><?php echo esc_html($product->get_name()); ?></div>
              <div class="product-back-desc"><?php echo wp_kses_post(wp_trim_words($product->get_short_description(),16,'…')); ?></div>
              <a href="<?php echo esc_url($product->get_permalink()); ?>" class="btn btn-gold" style="font-size:.72rem;padding:10px 24px;">View Product</a>
            </div>
          </div>
        </div>
      <?php endforeach;
      else :
        foreach ($placeholder_products as $idx => $pp) :
      ?>
        <div class="product-card-scene">
          <div class="product-card">
            <div class="product-card-face">
              <div class="product-card-img-wrap" style="background:linear-gradient(135deg,#1a1a1a,#2a1a08);height:280px;display:flex;align-items:center;justify-content:center;">
                <span style="font-size:4rem;opacity:.3;"><?php echo ['🌸','💄','✨','🎨','🌹','🖤','💫','🌺'][$idx % 8]; ?></span>
                <span class="product-badge badge-new">New</span>
              </div>
              <div class="product-card-info">
                <div class="product-brand"><?php echo esc_html($pp[2]); ?></div>
                <h3 class="product-name"><?php echo esc_html($pp[0]); ?></h3>
                <div class="product-rating"><?php echo luxe_stars($pp[3]); ?></div>
                <div class="product-price"><span class="price-current"><?php echo esc_html($pp[1]); ?></span></div>
              </div>
            </div>
            <div class="product-card-face product-card-back">
              <div class="product-back-name"><?php echo esc_html($pp[0]); ?></div>
              <div class="product-back-desc">An exquisite luxury product crafted with the finest ingredients for an unparalleled sensory experience.</div>
              <a href="<?php echo esc_url(luxe_is_woo() ? get_permalink(wc_get_page_id('shop')) : '#'); ?>" class="btn btn-gold" style="font-size:.72rem;padding:10px 24px;">View Product</a>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<!-- =============================================
     BRANDS MARQUEE
============================================= -->
<div class="brands-section">
  <div class="brands-marquee" aria-label="Our luxury brand partners">
    <?php
    $brands = ['Chanel','Dior','YSL','Givenchy','Hermès','Lancôme','La Mer','Sisley','Guerlain','Byredo','Maison Margiela','Tom Ford','Jo Malone','Creed','Amouage'];
    $brands = array_merge($brands, $brands);
    foreach ($brands as $b) : ?>
      <span class="brand-logo"><?php echo esc_html($b); ?></span>
    <?php endforeach; ?>
  </div>
</div>

<!-- =============================================
     BANNER — Prestige Collection
============================================= -->
<section class="banner-section">
  <div class="container">
    <div class="banner-inner">
      <div class="banner-content fade-left">
        <span class="banner-tag">✦ Collection Prestige</span>
        <h2 class="section-title" style="margin-bottom:1rem;">The Art of<br>Perfumery</h2>
        <div class="divider-gold"></div>
        <p class="section-sub" style="margin:1rem 0 2rem;">
          Our Prestige Collection brings together the most coveted fragrances from master perfumers around the world. Each bottle is a masterpiece — a story told through scent.
        </p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
          <a href="<?php echo esc_url( luxe_is_woo() ? get_permalink(wc_get_page_id('shop')) : home_url('/shop/') ); ?>" class="btn btn-gold">Explore Fragrances</a>
          <a href="#" class="btn btn-outline">Learn More</a>
        </div>
        <div style="display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;">
          <?php foreach (['500+'=>'Fragrances','40+'=>'Luxury Brands','120K+'=>'Happy Clients'] as $num => $label) : ?>
            <div>
              <div style="font-family:var(--font-display,'Playfair Display',serif);font-size:2rem;font-weight:700;color:var(--gold,#C9A96E);"><?php echo esc_html($num); ?></div>
              <div style="font-size:.7rem;letter-spacing:.1em;color:var(--grey-light,#ADADAD);text-transform:uppercase;"><?php echo esc_html($label); ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="banner-img-container fade-right" id="perfumeCanvas3D">
        <div class="banner-img-circle"><div class="banner-product-icon">🌸</div></div>
      </div>
    </div>
  </div>
</section>

<!-- =============================================
     TESTIMONIALS
============================================= -->
<section class="testimonials-section section-pad">
  <div class="container">
    <div class="text-center fade-up" style="margin-bottom:3rem;">
      <span class="section-label">Client Stories</span>
      <h2 class="section-title" style="text-align:center;">What Our Clients Say</h2>
      <div class="divider-gold center"></div>
    </div>
    <div class="testimonials-grid">
      <?php foreach ([
        ['S', 'Sophia W.',    'London, UK',    'The Oud Royale is absolutely magnificent. I have never experienced such a long-lasting, complex fragrance. The packaging alone is a work of art.'],
        ['A', 'Amelia R.',    'New York, USA',  'The Gold Elixir Serum transformed my skin in weeks. My order arrived beautifully wrapped — every detail felt genuinely luxurious.'],
        ['I', 'Isabella M.', 'Milan, Italy',   'Discovering Luxe Beauty was a revelation. The curation is extraordinary — every product is genuinely premium. I trust them completely.'],
      ] as [$init, $name, $loc, $text]) : ?>
        <div class="testimonial-card fade-up">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"<?php echo esc_html($text); ?>"</p>
          <div class="testimonial-author">
            <div class="testimonial-avatar"><?php echo esc_html($init); ?></div>
            <div>
              <div class="testimonial-name"><?php echo esc_html($name); ?></div>
              <div class="testimonial-location"><?php echo esc_html($loc); ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
.hero-orbs{position:absolute;inset:0;pointer-events:none;z-index:1;}
.orb{position:absolute;border-radius:50%;filter:blur(60px);opacity:.12;}
.orb-1{width:500px;height:500px;background:var(--gold,#C9A96E);top:-100px;right:-100px;animation:float-orb 8s ease-in-out infinite;}
.orb-2{width:300px;height:300px;background:var(--rose,#E8B4B8);bottom:0;left:10%;animation:float-orb 10s ease-in-out infinite reverse;}
.orb-3{width:200px;height:200px;background:var(--gold-light,#E2C99A);top:40%;left:40%;animation:float-orb 12s ease-in-out infinite 2s;}
@keyframes float-orb{0%,100%{transform:translateY(0) scale(1);}50%{transform:translateY(-40px) scale(1.08);}}
.banner-tag{display:inline-flex;align-items:center;gap:.5rem;background:rgba(201,169,110,.12);border:1px solid rgba(201,169,110,.3);border-radius:50px;padding:6px 16px;font-size:.65rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--gold,#C9A96E);margin-bottom:1.5rem;}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof THREE === 'undefined') return;
  var canvas = document.getElementById('hero-canvas');
  if (!canvas) return;
  var renderer = new THREE.WebGLRenderer({canvas, alpha:true, antialias:true});
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  renderer.setSize(innerWidth, innerHeight);
  var scene = new THREE.Scene();
  var camera = new THREE.PerspectiveCamera(60, innerWidth/innerHeight, .1, 100);
  camera.position.z = 5;
  var geo = new THREE.BufferGeometry();
  var N = 3000;
  var pos = new Float32Array(N * 3);
  for (var i = 0; i < N; i++) {
    pos[i*3]   = (Math.random()-.5)*20;
    pos[i*3+1] = (Math.random()-.5)*20;
    pos[i*3+2] = (Math.random()-.5)*10;
  }
  geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
  var mat = new THREE.PointsMaterial({color:0xC9A96E, size:.04, transparent:true, opacity:.6, blending:THREE.AdditiveBlending, depthWrite:false});
  var pts = new THREE.Points(geo, mat);
  scene.add(pts);
  [1.8,2.6,3.4].forEach(function(r, idx) {
    var ring = new THREE.Mesh(
      new THREE.TorusGeometry(r, .008, 8, 100),
      new THREE.MeshBasicMaterial({color:0xC9A96E, wireframe:true, transparent:true, opacity:.08})
    );
    ring.rotation.x = Math.PI/4 + idx*.3;
    scene.add(ring);
  });
  var mx=0, my=0;
  window.addEventListener('mousemove', function(e) { mx=(e.clientX/innerWidth-.5)*.6; my=(e.clientY/innerHeight-.5)*.4; });
  window.addEventListener('resize', function() { renderer.setSize(innerWidth, innerHeight); camera.aspect=innerWidth/innerHeight; camera.updateProjectionMatrix(); });
  var t=0;
  (function tick() {
    requestAnimationFrame(tick);
    t += .003;
    pts.rotation.y = t*.06 + mx*.3;
    pts.rotation.x = t*.02 + my*.2;
    camera.position.x += (mx*.5 - camera.position.x)*.04;
    camera.position.y += (-my*.3 - camera.position.y)*.04;
    renderer.render(scene, camera);
  })();
});
</script>

<?php get_footer(); ?>
