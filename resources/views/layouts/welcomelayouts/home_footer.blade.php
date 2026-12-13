@php
    $nhSite = App\General::site();
@endphp
<!--Home Footer Start-->
<footer class="nh-footer">
  <span class="nh-ft-glow" aria-hidden="true"></span>
  

  {{-- help number + newsletter strip (from the original footer) --}}
  <div class="nh-ft-strip">
    <div class="nh-wrap">
      <div class="nh-ft-help">
        <p><span>NEED HELP?</span> <a href="tel:+8801648471607">01648471607</a></p>
        <a class="nh-ft-hotline" href="tel:+8801628092045">01628 092045</a>
      </div>
      <div class="nh-ft-news">
        <p>Sign up to Newsletter for get special offers</p>
        <form action="{{route('subscribe')}}" class="form-subcribers" method="post">
          @csrf
          <input type="email" name="email" class="form-control" placeholder="Please Enter Your E-mail" aria-label="Your e-mail address">
          <button type="submit" class="btn subscribe">SUBSCRIBE</button>
        </form>
        <div class="subscribemsg"></div>
      </div>
    </div>
  </div>

  <div class="nh-wrap">
    <div class="nh-footer-main">
      {{-- column 1 --}}
      <div class="nh-ft-col">
        <h2>Hosting Packages</h2>
        <ul class="nh-ft-links">
          <li><a href="{{route('shared_hosting')}}"><i class="fa fa-server"></i><span>Shared Hosting</span></a></li>
          <li><a href="{{route('reseller_hosting')}}"><i class="fa fa-users"></i><span>Reseller Hosting</span></a></li>
          <li><a href="{{route('ecommerce_hosting')}}"><i class="fa fa-shopping-cart"></i><span>E-commerce Hosting</span></a></li>
          <li><a href="{{route('newspaper_hosting')}}"><i class="fa fa-newspaper-o"></i><span>Newspaper Web Hosting</span></a></li>
          <li><a href="{{route('wordpress_hosting')}}"><i class="fa fa-wordpress"></i><span>Wordpress Hosting</span></a></li>
          <li><a href="{{route('master_reseller_hosting')}}"><i class="fa fa-sitemap"></i><span>Master Reseller Hosting</span></a></li>
          <li><a href="{{route('demo_hosting')}}"><i class="fa fa-desktop"></i><span>Demo cPanel</span></a></li>
        </ul>
        <h2>Follow Us</h2>
        <ul class="nh-social nh-ft-social">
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
          <li><a href="https://wa.me/8801738611938" target="_blank" rel="noopener" aria-label="Whatsapp"><i class="fa fa-whatsapp"></i></a></li>
        </ul>
      </div>

      {{-- column 2 --}}
      <div class="nh-ft-col">
        <h2>Our Services</h2>
        <ul class="nh-ft-links">
          <li><a href="{{route('web_design')}}"><i class="fa fa-paint-brush"></i><span>Web Design</span></a></li>
          <li><a href="{{route('seo')}}"><i class="fa fa-line-chart"></i><span>SEO</span></a></li>
          <li><a href="{{route('domain')}}"><i class="fa fa-globe"></i><span>Domain Registration</span></a></li>
        </ul>
        <h2>Resources</h2>
        <ul class="nh-ft-links">
          <li><a href="https://blog.natoreit.com/outlook-configuration-step-by-step-webmail/"><i class="fa fa-file-text-o"></i><span>Outlook configuration step by step</span></a></li>
          <li><a href="https://blog.natoreit.com/3-reasons-websites-are-vital-for-small-businesses/"><i class="fa fa-lightbulb-o"></i><span>3 Reasons Websites Are Vital for Small Businesses</span></a></li>
        </ul>
      </div>

      {{-- column 3 --}}
      <div class="nh-ft-col">
        <h2>Company</h2>
        <ul class="nh-ft-links">
          <li><a href="{{route('about_us')}}"><i class="fa fa-building-o"></i><span>About Us</span></a></li>
          <li><a href="{{route('blog')}}"><i class="fa fa-rss"></i><span>News / Blogs</span></a></li>
          <li><a href="{{route('refund_policy')}}"><i class="fa fa-undo"></i><span>Refund Policy</span></a></li>
        </ul>
        <h2>Support</h2>
        <ul class="nh-ft-links">
          <li><a href="{{route('contact_us')}}"><i class="fa fa-life-ring"></i><span>Product Support</span></a></li>
          <li><a href="tel:+8801648471607"><i class="fa fa-phone"></i><span>Support Team No :+8801648471607</span></a></li>
          <li><a href="{{route('contact_us')}}"><i class="fa fa-envelope-o"></i><span>Contact Us</span></a></li>
          <li><a href="{{route('blog')}}"><i class="fa fa-book"></i><span>Knowledge Base</span></a></li>
          <li><a href="{{route('payment_method')}}"><i class="fa fa-credit-card"></i><span>Payment Method</span></a></li>
        </ul>
      </div>

      {{-- column 4 --}}
      <div class="nh-ft-col nh-footer-contact">
        {{-- dotted world map behind the contact details, with a live pin on Dhaka --}}
        <div class="nh-ft-geo">
          <img class="nh-ft-world" src="{{asset('images/home/world-dots.svg')}}" alt="" aria-hidden="true" loading="lazy" width="720" height="260">
          <a class="nh-ft-pin" href="https://www.google.com/maps/place/Natore-IT/@23.866139,90.40105,14z/data=!4m5!3m4!1s0x0:0xdce189c32e361a0a!8m2!3d23.866139!4d90.40105" target="_blank" rel="noopener" aria-label="Natore-IT, Uttara, Dhaka - open in Google Maps">
            <span class="nh-ft-pin-wave"></span><span class="nh-ft-pin-wave"></span><span class="nh-ft-pin-wave"></span>
            <span class="nh-ft-pin-head"><i class="fa fa-map-marker"></i></span>
            <span class="nh-ft-pin-tip"><b>Natore-IT</b> Uttara, Dhaka</span>
          </a>
        </div>
        <h2>Contact Us</h2>
        <ul class="nh-contact-list">
          <li><span class="nh-ft-ico"><i class="fa fa-map-marker"></i></span><span>House:7, Road 14/C, Sector: 4,<br>Uttara, Dhaka-1230. Bangladesh.</span></li>
          <li><span class="nh-ft-ico"><i class="fa fa-phone"></i></span><span><a href="tel:+8801628092045">+8801628092045</a><br><a href="tel:+8801738611938">+8801738611938</a></span></li>
          <li><span class="nh-ft-ico"><i class="fa fa-life-ring"></i></span><span>NEED HELP? <a href="tel:+8801648471607">01648471607</a><br>Support Team No: <a href="tel:+8801648471607">+8801648471607</a></span></li>
          <li><span class="nh-ft-ico"><i class="fa fa-whatsapp"></i></span><span>Whatsapp: <a href="https://wa.me/8801738611938" target="_blank" rel="noopener">+8801738611938</a></span></li>
          <li><span class="nh-ft-ico"><i class="fa fa-envelope"></i></span><span><a href="mailto:info@natoreit.com">info@natoreit.com</a><br><a href="https://www.natoreit.com/">www.natoreit.com</a></span></li>
        </ul>
        <h2>We Accept</h2>
        <img src="{{asset('images/paymentimg.png')}}" class="nh-pay" alt="Natore-IT Payment Method" loading="lazy" decoding="async">
      </div>
    </div>
  </div>

  {{-- wave band (CSS transforms only) --}}
  <svg class="nh-ft-waves" viewBox="0 0 1440 160" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <defs>
      <linearGradient id="nhFtW1" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2f7bff" stop-opacity=".32"/><stop offset="1" stop-color="#2f7bff" stop-opacity=".04"/></linearGradient>
      <linearGradient id="nhFtW2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3fb6ff" stop-opacity=".22"/><stop offset="1" stop-color="#3fb6ff" stop-opacity=".02"/></linearGradient>
    </defs>
    <g class="nh-wave nh-wave-1"><path d="M0,70 Q360,0 720,70 T1440,70 T2160,70 T2880,70 V160 H0 Z" fill="url(#nhFtW1)"/></g>
    <g class="nh-wave nh-wave-2"><path d="M0,95 Q360,160 720,95 T1440,95 T2160,95 T2880,95 V160 H0 Z" fill="url(#nhFtW2)"/></g>
  </svg>

  {{-- bottom bar --}}
  <div class="nh-footer-bottom">
    <div class="nh-wrap">
      <p>Copyright &copy; 2015-{{ date('y') }} <a href="{{route('index')}}">Natore-IT</a> - All rights reserved.</p>
      <div class="nh-ft-bottom-right">
        <nav>
          <a href="{{route('terms_service')}}">Terms &amp; Service</a><span>|</span><a href="{{route('privacy_policy')}}">Privacy Policy</a>
        </nav>
        <button type="button" class="nh-ft-top" aria-label="Back to top"><i class="fa fa-angle-up"></i></button>
      </div>
    </div>
  </div>
</footer>
<button type="button" class="nh-totop" id="nhToTop" aria-label="Back to top"><i class="fa fa-angle-up"></i></button>

{{-- floating WhatsApp chat button (replaces the Tawk.to widget) --}}
<div class="nh-wa" id="nhWa">
    <div class="nh-wa-card" role="dialog" aria-label="Chat on WhatsApp">
        <button type="button" class="nh-wa-x" aria-label="Close"><i class="fa fa-times"></i></button>
        <div class="nh-wa-head">
            <span class="nh-wa-ava"><img src="{{ asset('images/'.$nhSite->logo) }}" alt="{{ $nhSite->name }}" loading="lazy" decoding="async"><i></i></span>
            <div><strong>Natore-IT Support</strong><small>Typically replies within minutes</small></div>
        </div>
        <div class="nh-wa-body">
            <p class="nh-wa-msg">Hi there 👋<br>How can we help you today?</p>
        </div>
        <a class="nh-wa-start" href="https://wa.me/8801738611938?text={{ rawurlencode('Hello Natore-IT, I need help with') }}" target="_blank" rel="noopener">
            <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.4 3 4 8.38 4 15c0 2.12.56 4.18 1.62 6L4 28l7.2-1.6A12.05 12.05 0 0 0 16.04 27C22.66 27 28 21.62 28 15S22.66 3 16.04 3Zm0 21.8c-1.8 0-3.56-.48-5.1-1.4l-.36-.22-4.27.95.97-4.15-.24-.38A9.75 9.75 0 0 1 6.2 15c0-5.42 4.42-9.8 9.84-9.8 5.4 0 9.78 4.38 9.78 9.8s-4.38 9.8-9.78 9.8Zm5.38-7.33c-.3-.15-1.76-.86-2.03-.96-.27-.1-.47-.15-.67.15-.2.3-.77.96-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.04-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.6-.92-2.2-.24-.57-.48-.5-.67-.5h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.01-1.04 2.47 0 1.45 1.06 2.86 1.21 3.06.15.2 2.09 3.18 5.06 4.46.7.3 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.27-.2-.57-.35Z"/></svg>
            Start Chat on WhatsApp
        </a>
    </div>
    <button type="button" class="nh-wa-btn" aria-label="Chat with us on WhatsApp" aria-expanded="false">
        <span class="nh-wa-ring"></span><span class="nh-wa-ring"></span>
        <svg class="nh-wa-ico" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M16.04 3C9.4 3 4 8.38 4 15c0 2.12.56 4.18 1.62 6L4 28l7.2-1.6A12.05 12.05 0 0 0 16.04 27C22.66 27 28 21.62 28 15S22.66 3 16.04 3Zm0 21.8c-1.8 0-3.560-.48-5.1-1.4l-.36-.22-4.27.95.97-4.15-.24-.38A9.75 9.75 0 0 1 6.2 15c0-5.42 4.42-9.8 9.84-9.8 5.4 0 9.78 4.38 9.78 9.8s-4.38 9.8-9.78 9.8Zm5.38-7.33c-.3-.15-1.76-.86-2.03-.96-.27-.1-.47-.15-.67.15-.2.3-.77.960-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.04-.17-.3-.02-.46.13-.6.13-.14.3-.35.44-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.6-.92-2.2-.24-.57-.48-.5-.67-.5h-.57c-.2 0-.52.08-.79.37-.27.3-1.04 1.01-1.04 2.47 0 1.45 1.06 2.86 1.21 3.06.15.2 2.09 3.180 5.06 4.46.7.3 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.27-.2-.57-.35Z"/></svg>
        <i class="fa fa-times nh-wa-close-ico" aria-hidden="true"></i>
        <span class="nh-wa-badge" data-count="1" aria-hidden="true"></span>
    </button>
    <span class="nh-wa-tip"><i></i>Chat with us</span>
</div>
<!--Home Footer End-->
