/**
 * Luxe Beauty — Main JavaScript
 * Handles: Three.js hero, scroll animations, tabs, cart
 *
 * @package LuxeBeauty
 * @version 1.0.0
 */

(function () {
  'use strict';

  /* ================================================
     UTILITY
  ================================================ */
  function qs(sel, ctx) { return (ctx || document).querySelector(sel); }
  function qsa(sel, ctx) { return (ctx || document).querySelectorAll(sel); }

  function onReady(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  /* ================================================
     SCROLL ANIMATIONS — Intersection Observer
  ================================================ */
  function initScrollAnimations() {
    if (!('IntersectionObserver' in window)) {
      qsa('.fade-up, .fade-left, .fade-right').forEach(function (el) {
        el.classList.add('visible');
      });
      return;
    }

    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
    );

    qsa('.fade-up, .fade-left, .fade-right').forEach(function (el) {
      io.observe(el);
    });
  }

  /* ================================================
     PRODUCT TABS (homepage filter)
  ================================================ */
  function initProductTabs() {
    var tabBtns = qsa('.tab-btn');
    if (!tabBtns.length) return;

    tabBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        tabBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');

        var filter = btn.dataset.filter;
        var cards  = qsa('.product-card-scene');

        cards.forEach(function (card) {
          if (filter === 'all') {
            card.style.display = 'block';
          } else {
            var cats = (card.dataset.categories || '').split(',');
            card.style.display = cats.indexOf(filter) !== -1 ? 'block' : 'none';
          }
        });
      });
    });
  }

  /* ================================================
     PRODUCT CARD 3D HOVER (touch fallback)
  ================================================ */
  function initProductCards() {
    if (window.matchMedia('(hover: none)').matches) {
      // Touch: tap to flip
      qsa('.product-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
          if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;
          card.classList.toggle('flipped');
        });
      });

      // Add CSS for touch flip
      var style = document.createElement('style');
      style.textContent = '.product-card.flipped { transform: rotateY(180deg); }';
      document.head.appendChild(style);

      // Remove :hover rule (can't easily, so override)
      style.textContent += '.product-card:hover { transform: none; } .product-card.flipped { transform: rotateY(180deg); }';
    }
  }

  /* ================================================
     WISHLIST TOGGLE
  ================================================ */
  function initWishlist() {
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.product-wishlist');
      if (!btn) return;

      e.preventDefault();
      e.stopPropagation();

      btn.classList.toggle('active');
      var icon = btn.querySelector('i');
      if (icon) {
        icon.className = btn.classList.contains('active')
          ? 'fas fa-heart'
          : 'far fa-heart';
        icon.style.color = btn.classList.contains('active') ? 'var(--rose)' : '';
      }

      // Simple localStorage wishlist (no server call for now)
      var productId = btn.dataset.productId || '';
      if (!productId) return;

      try {
        var wishlist = JSON.parse(localStorage.getItem('luxe_wishlist') || '[]');
        if (btn.classList.contains('active')) {
          if (!wishlist.includes(productId)) wishlist.push(productId);
        } else {
          wishlist = wishlist.filter(function (id) { return id !== productId; });
        }
        localStorage.setItem('luxe_wishlist', JSON.stringify(wishlist));
      } catch (err) {
        // localStorage unavailable
      }
    });
  }

  /* ================================================
     GALLERY — Single Product
  ================================================ */
  function initProductGallery() {
    var mainImg  = qs('.gallery-main img');
    var thumbs   = qsa('.gallery-thumb');
    if (!mainImg || !thumbs.length) return;

    thumbs.forEach(function (thumb) {
      thumb.addEventListener('click', function () {
        var src = thumb.querySelector('img')?.src;
        if (src) {
          mainImg.src = src;
          thumbs.forEach(function (t) { t.classList.remove('active'); });
          thumb.classList.add('active');
        }
      });
    });
  }

  /* ================================================
     QUANTITY CONTROLS — Single Product
  ================================================ */
  function initQuantityControls() {
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.qty-btn');
      if (!btn) return;

      var control = btn.closest('.qty-control');
      var input   = control?.querySelector('.qty-input');
      if (!input) return;

      var val = parseInt(input.value, 10) || 1;
      var min = parseInt(input.min, 10) || 1;
      var max = parseInt(input.max, 10) || 999;

      if (btn.dataset.action === 'plus')  val = Math.min(val + 1, max);
      if (btn.dataset.action === 'minus') val = Math.max(val - 1, min);

      input.value = val;
    });
  }

  /* ================================================
     SIZE SELECTOR
  ================================================ */
  function initSizeSelector() {
    qsa('.size-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var siblings = qsa('.size-btn');
        siblings.forEach(function (s) { s.classList.remove('active'); });
        btn.classList.add('active');
      });
    });
  }

  /* ================================================
     SMOOTH SCROLL for anchor links
  ================================================ */
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        var href = anchor.getAttribute('href');
        if (href === '#') return;
        var target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

  /* ================================================
     SWIPER — Related Products / Reviews
  ================================================ */
  function initSwipers() {
    if (typeof Swiper === 'undefined') return;

    // Related products swiper (if we ever use it)
    if (qs('.related-swiper')) {
      new Swiper('.related-swiper', {
        slidesPerView: 2,
        spaceBetween: 20,
        loop: true,
        breakpoints: {
          640:  { slidesPerView: 2 },
          1024: { slidesPerView: 4 },
        },
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev',
        },
      });
    }
  }

  /* ================================================
     THREE.JS — Floating 3D Perfume Bottle (Banner)
  ================================================ */
  function initBannerCanvas() {
    var container = qs('#perfumeCanvas3D');
    if (!container || typeof THREE === 'undefined') return;

    // Replace the static circle with a Three.js canvas
    var canvas   = document.createElement('canvas');
    canvas.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border-radius:inherit;';
    container.style.position = 'relative';
    container.innerHTML = '';
    container.appendChild(canvas);

    var w = container.offsetWidth  || 300;
    var h = container.offsetHeight || 300;

    var renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(w, h);

    var scene  = new THREE.Scene();
    var camera = new THREE.PerspectiveCamera(45, w / h, 0.1, 100);
    camera.position.z = 4;

    // Gold sphere with wireframe — represents a perfume bottle conceptually
    var group = new THREE.Group();

    var sphereGeo  = new THREE.SphereGeometry(1.2, 32, 32);
    var sphereMat  = new THREE.MeshPhongMaterial({
      color: 0xC9A96E,
      emissive: 0x3D2A00,
      shininess: 120,
      transparent: true,
      opacity: 0.15,
    });
    var sphere = new THREE.Mesh(sphereGeo, sphereMat);
    group.add(sphere);

    // Wireframe overlay
    var wireMat  = new THREE.MeshBasicMaterial({ color: 0xC9A96E, wireframe: true, transparent: true, opacity: 0.2 });
    var wireMesh = new THREE.Mesh(sphereGeo, wireMat);
    group.add(wireMesh);

    // Outer rings
    [1.5, 1.8, 2.1].forEach(function (r, i) {
      var geo  = new THREE.TorusGeometry(r, 0.012, 8, 80);
      var mat  = new THREE.MeshBasicMaterial({ color: 0xC9A96E, transparent: true, opacity: 0.25 - i * 0.06 });
      var ring = new THREE.Mesh(geo, mat);
      ring.rotation.x = Math.PI / 3 + i * 0.4;
      ring.rotation.y = i * 0.5;
      group.add(ring);
    });

    scene.add(group);

    // Lighting
    var ambient = new THREE.AmbientLight(0xffffff, 0.3);
    scene.add(ambient);

    var pointLight = new THREE.PointLight(0xC9A96E, 1.5, 8);
    pointLight.position.set(2, 2, 2);
    scene.add(pointLight);

    // Animate
    var t = 0;
    (function tick() {
      requestAnimationFrame(tick);
      t += 0.008;
      group.rotation.y = t;
      group.rotation.x = Math.sin(t * 0.4) * 0.3;
      group.position.y = Math.sin(t * 0.6) * 0.12;
      renderer.render(scene, camera);
    })();
  }

  /* ================================================
     CART FRAGMENT — update count badge
  ================================================ */
  function initCartUpdates() {
    document.body.addEventListener('added_to_cart', function () {
      if (typeof luxeData === 'undefined') return;
      fetch(luxeData.ajaxUrl + '?action=luxe_cart_count&nonce=' + luxeData.nonce)
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (!data.success) return;
          var badge = qs('.cart-count');
          if (badge) {
            badge.textContent = data.data.count;
            badge.style.display = data.data.count > 0 ? 'flex' : 'none';
          }
        })
        .catch(function () {});
    });
  }

  /* ================================================
     ANNOUNCEMENT BAR — close on click
  ================================================ */
  function initAnnouncement() {
    var bar = qs('#announcementBar');
    if (!bar) return;

    // Pause marquee on hover
    var marquee = bar.querySelector('.marquee-wrapper');
    if (marquee) {
      bar.addEventListener('mouseenter', function () {
        marquee.style.animationPlayState = 'paused';
      });
      bar.addEventListener('mouseleave', function () {
        marquee.style.animationPlayState = 'running';
      });
    }
  }

  /* ================================================
     PRICE FILTER — apply button
  ================================================ */
  function initPriceFilter() {
    var applyBtn = qs('#applyPriceFilter');
    var range    = qs('#priceRange');
    if (!applyBtn || !range) return;

    applyBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var max = range.value;
      var url = new URL(window.location.href);
      url.searchParams.set('max_price', max);
      url.searchParams.set('min_price', '0');
      window.location.href = url.toString();
    });
  }

  /* ================================================
     NEWSLETTER FORM — feedback
  ================================================ */
  function initNewsletter() {
    var form = qs('.newsletter-form');
    if (!form) return;

    form.addEventListener('submit', function (e) {
      var submit = form.querySelector('.newsletter-submit');
      if (submit) {
        submit.textContent = 'Subscribing…';
        submit.disabled = true;
      }
    });
  }

  /* ================================================
     BOOT
  ================================================ */
  onReady(function () {
    initScrollAnimations();
    initProductTabs();
    initProductCards();
    initWishlist();
    initProductGallery();
    initQuantityControls();
    initSizeSelector();
    initSmoothScroll();
    initSwipers();
    initBannerCanvas();
    initCartUpdates();
    initAnnouncement();
    initPriceFilter();
    initNewsletter();
  });

})();
