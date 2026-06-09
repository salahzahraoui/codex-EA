<?php defined( 'ABSPATH' ) || exit; ?>

<!-- ================================================
     NEWSLETTER
================================================ -->
<section class="newsletter-section section-pad">
  <div class="container">
    <div class="newsletter-inner">
      <span class="section-label">Exclusive Access</span>
      <h2 class="section-title">Join the Luxe Circle</h2>
      <div class="divider-gold center"></div>
      <p style="color:var(--grey-light,#ADADAD);font-size:.9rem;margin-bottom:2rem;max-width:480px;margin-left:auto;margin-right:auto;">
        Be first to discover new arrivals, private sales, and exclusive offers from the world's finest beauty houses.
      </p>
      <form class="newsletter-form" method="post"
            action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" novalidate>
        <?php wp_nonce_field('luxe_newsletter_subscribe','luxe_nl_nonce'); ?>
        <input type="hidden" name="action" value="luxe_newsletter_subscribe">
        <label for="nlEmail" class="sr-only">Your email address</label>
        <input type="email" id="nlEmail" name="email" class="newsletter-input"
               placeholder="Your email address…" required autocomplete="email">
        <button type="submit" class="newsletter-submit">Subscribe</button>
      </form>
      <div style="display:flex;gap:2rem;justify-content:center;margin-top:1.25rem;flex-wrap:wrap;">
        <?php foreach (['No spam','Exclusive offers','Unsubscribe anytime'] as $perk) : ?>
          <span style="display:flex;align-items:center;gap:.4rem;font-size:.78rem;color:var(--grey-light,#ADADAD);">
            <span style="color:var(--gold,#C9A96E);">✓</span> <?php echo esc_html($perk); ?>
          </span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ================================================
     MAIN FOOTER
================================================ -->
<footer class="site-footer" role="contentinfo">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand -->
      <div class="footer-col">
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="navbar-brand" rel="home" style="margin-bottom:1.25rem;display:inline-flex;">
          <span class="brand-main">LUXE BEAUTY</span>
        </a>
        <p class="footer-brand-desc">
          The house of luxury beauty — curating the world's finest fragrances and skincare from the most prestigious fashion houses.
        </p>
        <nav class="social-links" aria-label="Social Media">
          <?php foreach ( luxe_get_social_links() as $data ) :
            if ( $data['url'] && $data['url'] !== '#' ) : ?>
              <a href="<?php echo esc_url($data['url']); ?>"
                 class="social-link" target="_blank" rel="noopener noreferrer"
                 aria-label="<?php echo esc_attr($data['label']); ?>">
                <?php echo $data['icon']; // phpcs:ignore ?>
              </a>
          <?php endif; endforeach; ?>
        </nav>
      </div>

      <!-- Quick Links -->
      <div class="footer-col">
        <h3 class="footer-col-title">Quick Links</h3>
        <ul class="footer-links">
          <?php
          $shop_url = luxe_is_woo() ? get_permalink( wc_get_page_id('shop') ) : home_url('/shop/');
          foreach ([
            [ home_url('/'),           'Home' ],
            [ $shop_url,               'Shop All' ],
            [ $shop_url,               'New Arrivals' ],
            [ $shop_url,               'Bestsellers' ],
            [ home_url('/?on_sale=1'), 'Sale & Offers' ],
            [ home_url('/about/'),     'Our Story' ],
            [ home_url('/blog/'),      'Beauty Journal' ],
          ] as [$url, $label]) : ?>
            <li><a href="<?php echo esc_url($url); ?>" class="footer-link"><?php echo esc_html($label); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Categories -->
      <div class="footer-col">
        <h3 class="footer-col-title">Categories</h3>
        <ul class="footer-links">
          <?php foreach (['Eau de Parfum','Eau de Toilette','Skin Care','Lip Colour','Eye Makeup','Foundation','Body & Bath','Gift Sets'] as $cat) : ?>
            <li><a href="<?php echo esc_url($shop_url); ?>" class="footer-link"><?php echo esc_html($cat); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Contact -->
      <div class="footer-col">
        <h3 class="footer-col-title">Customer Care</h3>
        <?php
        $phone   = get_theme_mod('luxe_phone',   '+33 1 40 00 00 00');
        $email   = get_theme_mod('luxe_email',   'care@luxebeauty.com');
        $address = get_theme_mod('luxe_address',  '25 Rue du Faubourg Saint-Honoré, Paris');
        foreach ([
          ['phone',    $phone],
          ['mail',     $email],
          ['location', $address],
        ] as [$icon, $val]) : ?>
          <div class="footer-contact-item">
            <span class="footer-contact-icon"><?php echo luxe_icon($icon); // phpcs:ignore ?></span>
            <span class="footer-contact-text"><?php echo esc_html($val); ?></span>
          </div>
        <?php endforeach; ?>
        <div class="footer-contact-item" style="margin-top:.5rem;">
          <span class="footer-contact-icon" style="font-size:.8rem;">⏱</span>
          <span class="footer-contact-text">Mon – Fri: 9:00 – 18:00 CET<br>Sat: 10:00 – 15:00 CET</span>
        </div>
        <ul class="footer-links" style="margin-top:1.25rem;">
          <?php foreach (['Shipping & Delivery','Returns & Exchanges','Authenticity Guarantee','FAQ'] as $lk) : ?>
            <li><a href="#" class="footer-link"><?php echo esc_html($lk); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

    </div><!-- .footer-grid -->

    <div class="footer-bottom">
      <p class="footer-copy">
        &copy; <?php echo date('Y'); ?>
        <strong style="color:var(--gold,#C9A96E);">Luxe Beauty</strong>.
        All rights reserved. &nbsp;·&nbsp;
        <a href="#" class="footer-link" style="display:inline;">Privacy Policy</a> &nbsp;·&nbsp;
        <a href="#" class="footer-link" style="display:inline;">Terms of Service</a>
      </p>
      <div class="footer-payments" aria-label="Accepted payment methods">
        <?php foreach (['VISA','MC','AMEX','PAYPAL','APPLE PAY'] as $p) : ?>
          <span class="payment-badge"><?php echo esc_html($p); ?></span>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</footer>

<style>
.newsletter-section{background:linear-gradient(135deg,#1A0E00,var(--black,#0D0D0D) 50%,#0A0A14);border-top:1px solid rgba(201,169,110,.12);}
.newsletter-inner{max-width:600px;margin:0 auto;text-align:center;}
.newsletter-form{display:flex;border-radius:50px;border:1px solid rgba(201,169,110,.3);overflow:hidden;background:rgba(26,26,26,.6);margin-top:1.5rem;}
.newsletter-input{flex:1;background:transparent;border:none;padding:14px 22px;color:#fff;font-size:.88rem;outline:none;}
.newsletter-input::placeholder{color:rgba(255,255,255,.3);}
.newsletter-submit{background:var(--gold,#C9A96E);color:#0D0D0D;font-weight:700;font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;padding:14px 26px;border:none;cursor:pointer;transition:.3s;}
.newsletter-submit:hover{background:var(--gold-light,#E2C99A);}
.site-footer{background:var(--black-soft,#1A1A1A);border-top:1px solid rgba(201,169,110,.1);padding-top:80px;}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1.5fr;gap:3rem;padding-bottom:60px;border-bottom:1px solid rgba(255,255,255,.06);}
.footer-brand-desc{color:var(--grey-light,#ADADAD);font-size:.87rem;line-height:1.8;margin:1.25rem 0;max-width:280px;}
.footer-contact-item{display:flex;align-items:flex-start;gap:.65rem;margin-bottom:.65rem;}
.footer-contact-icon{color:var(--gold,#C9A96E);flex-shrink:0;margin-top:2px;}
.footer-contact-icon svg{width:15px;height:15px;}
.footer-contact-text{font-size:.83rem;color:var(--grey-light,#ADADAD);line-height:1.6;}
.footer-col-title{font-size:.7rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--gold,#C9A96E);margin-bottom:1.4rem;}
.footer-links{display:flex;flex-direction:column;gap:.7rem;}
.footer-link{font-size:.83rem;color:var(--grey-light,#ADADAD);transition:color .25s,padding .25s;}
.footer-link:hover{color:var(--gold,#C9A96E);padding-left:4px;}
.footer-bottom{padding:1.5rem 0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;}
.footer-copy{font-size:.76rem;color:var(--grey,#6B6B6B);}
.footer-payments{display:flex;gap:.5rem;flex-wrap:wrap;}
.payment-badge{padding:3px 9px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:3px;font-size:.62rem;font-weight:700;color:var(--grey,#6B6B6B);}
@media(max-width:1024px){.footer-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:640px){.footer-grid{grid-template-columns:1fr;}.newsletter-form{flex-direction:column;border-radius:12px;}.newsletter-submit{border-radius:0;}}
.sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;}
</style>

<?php wp_footer(); ?>
</body>
</html>
