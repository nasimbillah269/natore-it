/* =========================================================
   Natore-IT — shared front-end behaviour (all pages)
   smooth scrolling, sticky header, back-to-top, scroll reveal,
   pausing decorative animations that are off screen.
   Needs jQuery; Lenis (js/vendor/lenis.min.js) is optional.
   ========================================================= */
(function ($) {
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // smooth (inertia) scrolling for mouse wheel / trackpad; touch keeps native scrolling
  var lenis = null;
  if (window.Lenis && !reduceMotion) {
    $('#fbboxdiv3, .nh-mega, .nh-drop, .modal').attr('data-lenis-prevent', '');
    lenis = new Lenis({ lerp: 0.1, smoothWheel: true, wheelMultiplier: 1 }); window.nhLenis = lenis;
    (function raf(t) { lenis.raf(t); requestAnimationFrame(raf); })(performance.now());
    // Bootstrap modals must not scroll the page behind them
    $(document).on('show.bs.modal', function () { lenis.stop(); }).on('hidden.bs.modal', function () { lenis.start(); });
  }
  window.nhScrollTo = function (y) {
    if (lenis) { lenis.scrollTo(y, { duration: 1.2 }); }
    else { window.scrollTo({ top: y, behavior: reduceMotion ? 'auto' : 'smooth' }); }
  };

  // sticky header shadow + back-to-top (at most once per frame)
  var $header = $('#nhHeader'), $top = $('#nhToTop'), ticking = false;
  function onScroll() {
    ticking = false;
    var y = window.pageYOffset, docH = document.documentElement.scrollHeight;
    $header.toggleClass('is-stuck', y > 10);
    $top.toggleClass('is-visible', y > 500 && y + window.innerHeight < docH - 140);
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();
  $top.add('.nh-ft-top').on('click', function () { window.nhScrollTo(0); });

  // filter buttons (portfolio): highlight the chosen one
  $(document).on('click', '.filter-button', function () { $(this).addClass('is-active').siblings('.filter-button').removeClass('is-active'); });
  $('.filter-button[data-filter="all"]').addClass('is-active');

  if (!('IntersectionObserver' in window)) return;

  // fade blocks up as they scroll into view (siblings are staggered)
  var groups = [
    // home page
    '.nh-domain-card', '.nh-pack-head', '.nh-packs > *', '.nh-title-line', '.nh-why-grid > *',
    '.nh-builder .nh-wrap > *', '.nh-offer-tabs > *', '.nh-host-strip > *', '.nh-social-proof .nh-wrap > *',
    // inner pages
    '.hosting-price-package', '.inslude-section-div > *', '.nh-page-main .container > .row > [class*="col-"]',
    // footer
    '.nh-ft-strip .nh-wrap > *', '.nh-footer-main > *'
  ];
  if (!reduceMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target; io.unobserve(el);
        el.classList.add('nh-in');
        // hand the element back to its own styles once the animation has finished
        setTimeout(function () { el.classList.remove('nh-reveal', 'nh-in'); el.style.removeProperty('--nh-d'); },
                   900 + (parseInt(el.style.getPropertyValue('--nh-d'), 10) || 0));
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    document.documentElement.classList.add('nh-anim');
    groups.forEach(function (sel) {
      $(sel).each(function () {
        if (this.classList.contains('nh-reveal')) return;
        if (this.getBoundingClientRect().top < window.innerHeight) return; // already visible: no flash
        var i = $(this).index();
        this.style.setProperty('--nh-d', Math.min(i, 5) * 90 + 'ms');
        this.classList.add('nh-reveal');
        io.observe(this);
      });
    });
  }

  // pause decorative animations (waves, shimmer, hero art, popular border) while their section is off screen
  var pauseIo = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) { en.target.classList.toggle('nh-offscreen', !en.isIntersecting); });
  });
  $('.nh-hero, .nh-footer, #nh-services, .nh-page-hero').each(function () { pauseIo.observe(this); });
})(jQuery);

/* floating WhatsApp chat card */
(function () {
  var wa = document.getElementById('nhWa');
  if (!wa) return;
  var btn = wa.querySelector('.nh-wa-btn');
  function setOpen(open) {
    wa.classList.toggle('is-open', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { wa.classList.add('is-seen'); try { sessionStorage.setItem('nhWaSeen', '1'); } catch (e) {} }
  }
  try { if (sessionStorage.getItem('nhWaSeen')) wa.classList.add('is-seen'); } catch (e) {}
  btn.addEventListener('click', function () { setOpen(!wa.classList.contains('is-open')); });
  wa.querySelector('.nh-wa-x').addEventListener('click', function () { setOpen(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
  document.addEventListener('click', function (e) { if (!wa.contains(e.target)) setOpen(false); });
})();
/* image skeletons: every image that is still downloading (lazy images until the visitor
   scrolls near them) shows a shimmer in its space, then fades in once loaded */
(function () {
  var imgs = document.querySelectorAll('img');
  for (var i = 0; i < imgs.length; i++) {
    (function (img) {
      if (img.complete && img.naturalWidth) return;                          // already there
      if (img.closest('#nhHeader, .nh-topbar, #nhWa, .nh-lead-box, #fbboxdiv3')) return; // small UI images
      img.classList.add('nh-skel');
      img.addEventListener('load', function () { img.classList.remove('nh-skel'); img.classList.add('nh-img-in'); }, { once: true });
      img.addEventListener('error', function () { img.classList.remove('nh-skel'); }, { once: true });
    })(imgs[i]);
  }
})();