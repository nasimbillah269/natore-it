@php
    $nhSite = App\General::site();
    $nhLogo = App\General::site();
@endphp
<!--Home Header Start-->
<div class="nh-topbar">
  <div class="nh-wrap">
    <div class="nh-topbar-left">
      <span class="nh-badge nh-hide-sm"><i class="fa fa-headphones"></i>24/7 Support</span>
      <span class="nh-badge nh-hide-sm"><i class="fa fa-bolt"></i>Fast &amp; Secure</span>
      <span class="nh-badge nh-hide-sm"><i class="fa fa-signal"></i>99.9% Uptime</span>
      <span class="nh-sep nh-hide-sm"></span>
      <a href="tel:+8801628092045"><i class="fa fa-phone"></i>01628 092045</a>
      <span class="nh-sep nh-hide-sm"></span>
      <a href="mailto:info@natoreit.com" class="nh-hide-sm"><i class="fa fa-envelope"></i>SendMail</a>
    </div>
    <div class="nh-topbar-right">
      <a href="{{route('coupon')}}" class="nh-coupon nh-hide-sm"><i class="fa fa-gift"></i>Coupon</a>
      <a href="https://billing.natoreit.com/register.php" class="nh-hide-sm"><i class="fa fa-user-plus"></i>SignUp</a>
      <span class="nh-sep nh-hide-sm"></span>
      <ul class="nh-social">
        @if(!$nhSite->facebook_link==null)
        <li><a href="{{$nhSite->facebook_link}}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a></li>
        @endif
        @if(!$nhSite->twitter_link==null)
        <li><a href="{{$nhSite->twitter_link}}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa fa-twitter"></i></a></li>
        @endif
        @if(!$nhSite->linkdin_link==null)
        <li><a href="{{$nhSite->linkdin_link}}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a></li>
        @endif
        @if(!$nhSite->youtube_link==null)
        <li><a href="{{$nhSite->youtube_link}}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa fa-youtube-play"></i></a></li>
        @endif
      </ul>
    </div>
  </div>
</div>

<header class="nh-header" id="nhHeader">
  <div class="nh-wrap">
    <a href="{{route('index')}}" class="nh-logo">
      <img src="{{ \App\Support\Img::url('images/'.$nhLogo->logo, 480) }}" alt="Natore-IT Webhosting and Domain Register Service" loading="eager" fetchpriority="high">
    </a>

    <nav class="nh-nav" aria-label="Main menu">
      <ul>
        @php
          $nhR = Route::currentRouteName();
          $nhOn = function (...$names) use ($nhR) { return in_array($nhR, $names, true) ? 'is-active' : ''; };
        @endphp
        <li class="{{ $nhOn('index') }}"><a href="{{route('index')}}">Home</a></li>
        <li class="{{ $nhOn('shared_hosting','wordpress_hosting','ecommerce_hosting','reseller_hosting','master_reseller_hosting','alpha_master_reseller_hosting','newspaper_hosting','demo_hosting') }}">
          <a href="#">Hosting <i class="fa fa-angle-down"></i></a>
          <div class="nh-mega">
            <div>
              <a href="{{route('shared_hosting')}}" class="nh-mega-item">
                <span class="nh-ico"><i class="fa fa-users"></i></span>
                <span><h4>Shared Hosting</h4><p>Shared Web Hosting With cPanel</p></span>
              </a>
              <a href="{{route('wordpress_hosting')}}" class="nh-mega-item">
                <span class="nh-ico"><i class="fa fa-wordpress"></i></span>
                <span><h4>WordPress Hosting</h4><p>Security &amp; Speed Managed by WP</p></span>
              </a>
              <a href="{{route('ecommerce_hosting')}}" class="nh-mega-item">
                <span class="nh-ico"><i class="fa fa-cart-plus"></i></span>
                <span><h4>E-commerce Hosting</h4><p>The Best Shopping Cart Performance</p></span>
              </a>
            </div>
            <div>
              <a href="{{route('reseller_hosting')}}" class="nh-mega-item">
                <span class="nh-ico"><i class="fa fa-thumbs-o-up"></i></span>
                <span><h4>Reseller Hosting</h4><p>Business Class Hosting Experience</p></span>
              </a>
              {{-- hidden for now: Master Reseller & Alpha Master Reseller
              <a href="{{route('master_reseller_hosting')}}" class="nh-mega-item">
                <span class="nh-ico"><i class="fa fa-server"></i></span>
                <span><h4>Master Reseller Hosting</h4><p>Cheap Master Reseller Hosting</p></span>
              </a>
              <a href="{{route('alpha_master_reseller_hosting')}}" class="nh-mega-item">
                <span class="nh-ico"><i class="fa fa-server"></i></span>
                <span><h4>Alpha Master Reseller</h4><p>Cheap Alpha Reseller Hosting</p></span>
              </a>
              --}}
            </div>
            <a href="https://billing.natoreit.com/cart.php" class="nh-mega-promo">
              <h3>Our All Package</h3>
              <img src="{{asset('images/Best-SSD-Web-Hosting-Companies.jpg')}}" alt="best hosting service in natore it all packages" loading="lazy" decoding="async">
            </a>
          </div>
        </li>
        <li class="{{ $nhOn('web_design','erpSoftware','multiVendorEcommerce','posSoftware','crmSoftware','softwareSolution') }}">
          <a href="{{route('web_design')}}">Software <i class="fa fa-angle-down"></i></a>
          <ul class="nh-drop">
            <li><a href="{{route('erpSoftware')}}"><i class="fa fa-cogs"></i> Garments ERP Software</a></li>
            <li><a href="{{route('posSoftware')}}"><i class="fa fa-desktop"></i> Pos Software</a></li>
            <li><a href="{{route('crmSoftware')}}"><i class="fa fa-desktop"></i> CRM Software</a></li>
            <li><a href="{{route('softwareSolution')}}"><i class="fa fa-code"></i> Software Solution</a></li>
            <li><a href="{{route('multiVendorEcommerce')}}"><i class="fa fa-cart-plus"></i> Multi Vendor Ecommerce</a></li>
          </ul>
        </li>
        <li class="{{ $nhOn('vps') }}"><a href="{{route('vps')}}">VPS</a></li>
        <li class="{{ $nhOn('ssl') }}"><a href="{{route('ssl')}}">SSL</a></li>
        <li class="{{ $nhOn('domain') }}"><a href="{{route('domain')}}">Domain</a></li>
        <li class="{{ $nhOn('seo') }}"><a href="{{route('seo')}}">SEO</a></li>
        <li class="{{ $nhOn('about_us','our_team') }}"><a href="{{route('about_us')}}">About</a></li>
        <li class="{{ $nhOn('portfolio') }}"><a href="{{route('portfolio')}}">Portfolio</a></li>
        <li class="{{ $nhOn('blog','blogSearch','category_blog','blog_view') }}"><a href="https://blog.natoreit.com">Blog</a></li>
        <li class="{{ $nhOn('customer_opinion') }}"><a href="{{route('customer_opinion')}}">Review</a></li>
        <li class="{{ $nhOn('contact_us') }}"><a href="{{route('contact_us')}}">Contact</a></li>
      </ul>
    </nav>

    <div class="nh-header-cta">
      <a href="https://billing.natoreit.com/clientarea.php" class="nh-btn nh-btn-primary nh-btn-sm"><i class="fa fa-user"></i> Client Login</a>
      <button type="button" class="nh-burger" id="nhDrawerOpen" aria-label="Open menu" aria-controls="nhDrawer" aria-expanded="false"><i class="fa fa-bars"></i></button>
    </div>
  </div>
</header>

{{-- Mobile drawer menu --}}
@php
  $nhSoftOn = $nhOn('web_design','erpSoftware','multiVendorEcommerce','posSoftware','crmSoftware','softwareSolution');
  $nhHostOn = $nhOn('shared_hosting','wordpress_hosting','ecommerce_hosting','reseller_hosting','master_reseller_hosting','alpha_master_reseller_hosting');
@endphp
<div class="nh-drawer" id="nhDrawer" aria-hidden="true">
  <div class="nh-drawer-backdrop" data-drawer-close></div>
  <aside class="nh-drawer-panel" role="dialog" aria-modal="true" aria-label="Main menu">
    <div class="nh-drawer-head">
      <a href="{{route('index')}}" class="nh-drawer-logo"><img src="{{ \App\Support\Img::url('images/'.$nhSite->logo, 480) }}" alt="Natore-IT Webhosting and Domain Register Service" loading="lazy" decoding="async"></a>
      <button type="button" class="nh-drawer-x" data-drawer-close aria-label="Close menu"><i class="fa fa-times"></i></button>
    </div>

    <div class="nh-drawer-body">
      <div class="nh-drawer-cta">
        <a href="https://billing.natoreit.com/clientarea.php" class="is-primary"><i class="fa fa-user"></i> Client Login</a>
        <a href="https://billing.natoreit.com/register.php"><i class="fa fa-user-plus"></i> Sign Up</a>
      </div>

      <nav class="nh-drawer-nav" aria-label="Mobile">
        <ul>
          <li class="{{ $nhOn('index') }}"><a href="{{route('index')}}"><span class="nh-dn-ic"><i class="fa fa-home"></i></span>Home</a></li>
          <li class="has-sub {{ $nhHostOn }}">
            <button type="button" class="nh-dn-toggle" aria-expanded="false"><span class="nh-dn-ic"><i class="fa fa-server"></i></span>Hosting<i class="fa fa-angle-down nh-dn-caret"></i></button>
            <div class="nh-dn-sub"><ul>
              <li><a href="{{route('shared_hosting')}}"><i class="fa fa-users"></i> Shared Hosting</a></li>
              <li><a href="{{route('wordpress_hosting')}}"><i class="fa fa-wordpress"></i> WordPress Hosting</a></li>
              <li><a href="{{route('ecommerce_hosting')}}"><i class="fa fa-cart-plus"></i> E-commerce Hosting</a></li>
              <li><a href="{{route('reseller_hosting')}}"><i class="fa fa-thumbs-o-up"></i> Reseller Hosting</a></li>
{{-- hidden for now:
              <li><a href="{{route('master_reseller_hosting')}}"><i class="fa fa-sitemap"></i> Master Reseller Hosting</a></li>
              <li><a href="{{route('alpha_master_reseller_hosting')}}"><i class="fa fa-rocket"></i> Alpha Master Reseller</a></li>
--}}
            </ul></div>
          </li>
          <li class="has-sub {{ $nhSoftOn }}">
            <button type="button" class="nh-dn-toggle" aria-expanded="false"><span class="nh-dn-ic"><i class="fa fa-code"></i></span>Software<i class="fa fa-angle-down nh-dn-caret"></i></button>
            <div class="nh-dn-sub"><ul>
              <li><a href="{{route('erpSoftware')}}"><i class="fa fa-cogs"></i> Garments ERP Software</a></li>
              <li><a href="{{route('posSoftware')}}"><i class="fa fa-shopping-basket"></i> POS Software</a></li>
              <li><a href="{{route('crmSoftware')}}"><i class="fa fa-users"></i> CRM Software</a></li>
              <li><a href="{{route('softwareSolution')}}"><i class="fa fa-laptop"></i> Software Solution</a></li>
              <li><a href="{{route('multiVendorEcommerce')}}"><i class="fa fa-cart-plus"></i> Multi Vendor Ecommerce</a></li>
              <li><a href="{{route('web_design')}}"><i class="fa fa-paint-brush"></i> Web Design</a></li>
            </ul></div>
          </li>
          <li class="{{ $nhOn('vps') }}"><a href="{{route('vps')}}"><span class="nh-dn-ic"><i class="fa fa-cloud"></i></span>VPS</a></li>
          <li class="{{ $nhOn('ssl') }}"><a href="{{route('ssl')}}"><span class="nh-dn-ic"><i class="fa fa-lock"></i></span>SSL</a></li>
          <li class="{{ $nhOn('domain') }}"><a href="{{route('domain')}}"><span class="nh-dn-ic"><i class="fa fa-globe"></i></span>Domain</a></li>
          <li class="{{ $nhOn('seo') }}"><a href="{{route('seo')}}"><span class="nh-dn-ic"><i class="fa fa-line-chart"></i></span>SEO</a></li>
          <li class="{{ $nhOn('about_us','our_team') }}"><a href="{{route('about_us')}}"><span class="nh-dn-ic"><i class="fa fa-info-circle"></i></span>About</a></li>
          <li class="{{ $nhOn('portfolio') }}"><a href="{{route('portfolio')}}"><span class="nh-dn-ic"><i class="fa fa-briefcase"></i></span>Portfolio</a></li>
          <li><a href="https://blog.natoreit.com"><span class="nh-dn-ic"><i class="fa fa-rss"></i></span>Blog</a></li>
          <li class="{{ $nhOn('customer_opinion') }}"><a href="{{route('customer_opinion')}}"><span class="nh-dn-ic"><i class="fa fa-star"></i></span>Review</a></li>
          <li class="{{ $nhOn('contact_us') }}"><a href="{{route('contact_us')}}"><span class="nh-dn-ic"><i class="fa fa-envelope"></i></span>Contact</a></li>
          <li class="{{ $nhOn('coupon') }}"><a href="{{route('coupon')}}"><span class="nh-dn-ic is-hot"><i class="fa fa-ticket"></i></span>Coupon<span class="nh-dn-badge">Offer</span></a></li>
        </ul>
      </nav>
    </div>

    <div class="nh-drawer-foot">
      <div class="nh-drawer-help">
        <span class="nh-live-dot"></span>
        <div><small>24/7 Support</small><strong>01628 092045</strong></div>
        <ul class="nh-drawer-social">
          @if($nhSite->facebook_link)<li><a href="{{$nhSite->facebook_link}}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a></li>@endif
          @if($nhSite->twitter_link)<li><a href="{{$nhSite->twitter_link}}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa fa-twitter"></i></a></li>@endif
          @if($nhSite->linkdin_link)<li><a href="{{$nhSite->linkdin_link}}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a></li>@endif
          @if($nhSite->youtube_link)<li><a href="{{$nhSite->youtube_link}}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa fa-youtube-play"></i></a></li>@endif
        </ul>
      </div>
      <div class="nh-drawer-actions">
        <a href="tel:01628092045" class="is-call"><i class="fa fa-phone"></i> Call</a>
        <a href="https://wa.me/8801738611938" target="_blank" rel="noopener" class="is-wa"><i class="fa fa-whatsapp"></i> WhatsApp</a>
      </div>

    </div>
  </aside>
</div>
<script>
  // mobile drawer: open / close, accordion submenus, Esc key, body scroll lock
  (function () {
    var d = document.getElementById('nhDrawer'), openBtn = document.getElementById('nhDrawerOpen');
    if (!d || !openBtn) return;
    var panel = d.querySelector('.nh-drawer-panel'), last = null;
    function open() {
      last = document.activeElement;
      d.classList.add('is-open'); d.setAttribute('aria-hidden', 'false'); openBtn.setAttribute('aria-expanded', 'true');
      document.documentElement.classList.add('nh-drawer-lock');
      if (window.nhLenis) window.nhLenis.stop();
      setTimeout(function () { d.querySelector('.nh-drawer-x').focus(); }, 350);
    }
    function close() {
      d.classList.remove('is-open'); d.setAttribute('aria-hidden', 'true'); openBtn.setAttribute('aria-expanded', 'false');
      document.documentElement.classList.remove('nh-drawer-lock');
      if (window.nhLenis) window.nhLenis.start();
      if (last && last.focus) last.focus();
    }
    openBtn.addEventListener('click', open);
    Array.prototype.forEach.call(d.querySelectorAll('[data-drawer-close]'), function (b) { b.addEventListener('click', close); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && d.classList.contains('is-open')) close(); });
    // accordion: one submenu open at a time, smooth height
    var toggles = d.querySelectorAll('.nh-dn-toggle');
    function setSub(btn, on) {
      var li = btn.parentNode, sub = li.querySelector('.nh-dn-sub');
      li.classList.toggle('is-expanded', on); btn.setAttribute('aria-expanded', on ? 'true' : 'false');
      sub.style.maxHeight = on ? sub.scrollHeight + 'px' : '0px';
    }
    Array.prototype.forEach.call(toggles, function (btn) {
      btn.addEventListener('click', function () {
        var on = btn.getAttribute('aria-expanded') !== 'true';
        Array.prototype.forEach.call(toggles, function (b) { if (b !== btn) setSub(b, false); });
        setSub(btn, on);
      });
      // the section you are in starts open
      if (btn.parentNode.classList.contains('is-active')) setSub(btn, true);
    });
    // close after choosing a link (same-page anchors included)
    Array.prototype.forEach.call(panel.querySelectorAll('a[href]'), function (a) { a.addEventListener('click', function () { setTimeout(close, 60); }); });
    window.addEventListener('resize', function () { if (window.innerWidth > 991 && d.classList.contains('is-open')) close(); });
  })();
</script>
<!--Home Header End-->
