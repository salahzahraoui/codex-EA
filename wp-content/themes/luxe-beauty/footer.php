</main><!-- #main-content -->

<!-- ========================================
     NEWSLETTER SECTION
======================================== -->
<section class="newsletter-section section-pad">
  <div class="container">
    <div class="newsletter-inner">
      <span class="section-label fade-up">Exclusive Access</span>
      <h2 class="section-title fade-up delay-1">Join the Luxe Circle</h2>
      <p class="section-sub fade-up delay-2" style="margin:0 auto 0.5rem;">
        Be first to discover new arrivals, private sales, and exclusive offers from the world's finest beauty houses.
      </p>
      <div class="divider-gold center fade-up delay-2"></div>
      <form class="newsletter-form fade-up delay-3"
            action="<?php echo esc_url( admin_url('admin-post.php') ); ?>"
            method="post">
        <input type="hidden" name="action" value="luxe_newsletter_subscribe">
        <?php wp_nonce_field( 'luxe_newsletter', 'newsletter_nonce' ); ?>
        <input type="email"
               name="email"
               class="newsletter-input"
               placeholder="Your email address"
               required
               autocomplete="email">
        <button type="submit" class="newsletter-submit">Subscribe</button>
      </form>
      <p style="margin-top:0.75rem;font-size:0.7rem;color:var(--gray-dark);">
        By subscribing you agree to our Privacy Policy. Unsubscribe at any time.
      </p>
    </div>
  </div>
</section>

<!-- ========================================
     SITE FOOTER
======================================== -->
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">

      <!-- Column 1: Brand -->
      <div class="footer-col">
        <div class="navbar-brand" style="margin-bottom:1.25rem;">
          <span class="brand-main">LUXE BEAUTY</span>
          <span class="brand-sub">Luxury Cosmetics &amp; Parfums</span>
        </div>
        <p class="footer-brand-desc">
          Curated luxury beauty for the discerning connoisseur. We bring together the world's finest fragrances, skincare, and cosmetics — delivered with white-glove service.
        </p>
        <div class="social-links" style="margin-top:1.5rem;">
          <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
          <a href="#" class="social-link" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
          <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Column 2: Shop -->
      <div class="footer-col">
        <h3 class="footer-col-title">Quick Links</h3>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url( home_url('/') ); ?>" class="footer-link">Home</a></li>
          <li><a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="footer-link">Shop All</a></li>
          <li><a href="#" class="footer-link">New Arrivals</a></li>
          <li><a href="#" class="footer-link">Bestsellers</a></li>
          <li><a href="#" class="footer-link">Sale &amp; Offers</a></li>
          <li><a href="#" class="footer-link">Gift Sets</a></li>
          <li><a href="#" class="footer-link">Loyalty Programme</a></li>
        </ul>
      </div>

      <!-- Column 3: Categories -->
      <div class="footer-col">
        <h3 class="footer-col-title">Categories</h3>
        <ul class="footer-links">
          <li><a href="#" class="footer-link">Eau de Parfum</a></li>
          <li><a href="#" class="footer-link">Eau de Toilette</a></li>
          <li><a href="#" class="footer-link">Skin Care</a></li>
          <li><a href="#" class="footer-link">Lip &amp; Colour</a></li>
          <li><a href="#" class="footer-link">Eye Makeup</a></li>
          <li><a href="#" class="footer-link">Body &amp; Bath</a></li>
          <li><a href="#" class="footer-link">Hair Care</a></li>
        </ul>
      </div>

      <!-- Column 4: Contact -->
      <div class="footer-col">
        <h3 class="footer-col-title">Customer Care</h3>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></span>
          <span class="footer-contact-text">25 Rue du Faubourg Saint-Honoré<br>Paris, 75008, France</span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-phone-alt"></i></span>
          <span class="footer-contact-text">+33 1 40 12 34 56</span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-envelope"></i></span>
          <span class="footer-contact-text">care@luxebeauty.com</span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-clock"></i></span>
          <span class="footer-contact-text">Mon – Fri: 9:00 – 18:00 CET<br>Sat: 10:00 – 15:00 CET</span>
        </div>
        <ul class="footer-links" style="margin-top:1.25rem;">
          <li><a href="#" class="footer-link">Shipping &amp; Delivery</a></li>
          <li><a href="#" class="footer-link">Returns &amp; Exchanges</a></li>
          <li><a href="#" class="footer-link">Authenticity Guarantee</a></li>
          <li><a href="#" class="footer-link">FAQ</a></li>
        </ul>
      </div>

    </div><!-- .footer-grid -->

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <p class="footer-copy">
        &copy; <?php echo esc_html( date('Y') ); ?>
        <strong style="color:var(--gold);">Luxe Beauty</strong>.
        All rights reserved.
        <a href="#" class="footer-link" style="display:inline;">Privacy Policy</a> ·
        <a href="#" class="footer-link" style="display:inline;">Terms of Service</a>
      </p>
      <div class="footer-payments">
        <span class="payment-badge">VISA</span>
        <span class="payment-badge">MC</span>
        <span class="payment-badge">AMEX</span>
        <span class="payment-badge">PAYPAL</span>
        <span class="payment-badge">APPLE PAY</span>
      </div>
    </div>

  </div><!-- .container -->
</footer><!-- .site-footer -->

<?php wp_footer(); ?>

<!-- ========================================
     INLINE SCRIPTS: UI Interactions
======================================== -->
<script>
(function() {
  'use strict';

  /* ---------- Announcement bar height for sticky header offset ---------- */
  function setHeaderTop() {
    const bar    = document.getElementById('announcementBar');
    const header = document.getElementById('siteHeader');
    if (!bar || !header) return;
    header.style.top = bar.offsetHeight + 'px';
  }
  setHeaderTop();
  window.addEventListener('resize', setHeaderTop);

  /* ---------- Sticky header on scroll ---------- */
  const header = document.getElementById('siteHeader');
  window.addEventListener('scroll', function() {
    header.classList.toggle('scrolled', window.scrollY > 80);
    document.getElementById('backToTop').classList.toggle('visible', window.scrollY > 400);
  }, { passive: true });

  /* ---------- Back to top ---------- */
  document.getElementById('backToTop')?.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* ---------- Mobile menu ---------- */
  const hamburger    = document.getElementById('hamburgerBtn');
  const mobileMenu   = document.getElementById('mobileMenu');
  const mobileOverlay = document.getElementById('mobileOverlay');

  function toggleMobile(open) {
    hamburger.classList.toggle('active', open);
    mobileMenu.classList.toggle('active', open);
    mobileOverlay.classList.toggle('active', open);
    hamburger.setAttribute('aria-expanded', open.toString());
    document.body.style.overflow = open ? 'hidden' : '';
  }

  hamburger?.addEventListener('click', () => toggleMobile(!mobileMenu.classList.contains('active')));
  mobileOverlay?.addEventListener('click', () => toggleMobile(false));

  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      toggleMobile(false);
      closeSearch();
    }
  });

  /* ---------- Search overlay ---------- */
  const searchOverlay = document.getElementById('searchOverlay');
  const searchToggle  = document.getElementById('searchToggle');
  const searchClose   = document.getElementById('searchClose');

  function openSearch() {
    searchOverlay.classList.add('active');
    searchOverlay.querySelector('input')?.focus();
    document.body.style.overflow = 'hidden';
  }
  function closeSearch() {
    searchOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  searchToggle?.addEventListener('click', openSearch);
  searchClose?.addEventListener('click', closeSearch);
  searchOverlay?.addEventListener('click', function(e) {
    if (e.target === searchOverlay) closeSearch();
  });

  /* ---------- Scroll animations (Intersection Observer) ---------- */
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-up, .fade-left, .fade-right').forEach(function(el) {
      observer.observe(el);
    });
  } else {
    // Fallback: show all
    document.querySelectorAll('.fade-up, .fade-left, .fade-right').forEach(function(el) {
      el.classList.add('visible');
    });
  }

  /* ---------- Product tabs ---------- */
  document.querySelectorAll('.product-tab-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const tabId = this.dataset.tab;
      document.querySelectorAll('.product-tab-btn').forEach(b => b.classList.remove('active'));
      document.querySelectorAll('.product-tab-content').forEach(c => c.classList.remove('active'));
      this.classList.add('active');
      document.getElementById(tabId)?.classList.add('active');
    });
  });

  /* ---------- WooCommerce cart count update ---------- */
  document.body.addEventListener('wc_fragments_refreshed', function() {
    if (typeof wc_cart_fragments_params !== 'undefined') {
      fetch(luxeData.ajaxUrl + '?action=luxe_cart_count&nonce=' + luxeData.nonce)
        .then(r => r.json())
        .then(function(data) {
          if (data.success) {
            const countEl = document.querySelector('.cart-count');
            if (countEl) {
              countEl.textContent = data.data.count;
              countEl.style.display = data.data.count > 0 ? 'flex' : 'none';
            }
          }
        });
    }
  });

})();
</script>

</body>
</html>
