@extends('layouts.welcomelayouts.app')
@section('title')
<title>Natore-IT | Domain, Hosting, Web Design, ERP, CRM & POS Software</title>
<meta name="description" content="Natore-IT, Uttara Dhaka: domain, web hosting, web design, SEO and business software like garments ERP, CRM and POS software in Bangladesh.">
<meta name="keywords" content="Best Web Design company in Dhaka, ssl service provider in dhaka bangladesh, domain provider in Uttara, e-commerce hosting provider in uttara, reseller hosting company in dhaka, Master Reseller Hosting company in bd, Best Fastest WordPress Hosting in Uttara, Share hosting company in dhaka, Best Alpha Master Reseller Hosting In Dhaka, Best Seo Service Provider In Uttara, garments erp software, garments erp software in bangladesh, erp software in bangladesh, erp software bd, crm software in bangladesh, online crm software, pos software in bangladesh, pos software bd, billing and inventory software, inventory management software, multi vendor ecommerce website, software company in bangladesh, software company in uttara dhaka">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{App\General::site()->name}}"/>
<meta property="og:title" content="Natore-IT | Domain, Hosting, Web Design, ERP, CRM & POS Software">
<meta property="og:description" content="Natore-IT, Uttara Dhaka: domain, web hosting, web design, SEO and business software like garments ERP, CRM and POS software in Bangladesh.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('index')}}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="Natore-IT | Domain, Hosting, Web Design, ERP, CRM & POS Software">
<meta name="twitter:description" content="Natore-IT, Uttara Dhaka: domain, web hosting, web design, SEO and business software like garments ERP, CRM and POS software in Bangladesh.">

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "ItemList",
    "url": "https://www.natoreit.com/",
    "numberOfItems": "3",
    "itemListElement": [
        {
            "@type": "Service",
            "image": "{{asset('images/1598354670.5f44f4eece7ea.png')}}",
            "url": "http://billing.natoreit.com/cart.php?a=add&pid=5&carttpl=boxes",
            "name": "Web Design Package Basic",
            "offers": {
                "@type": "Offer",
                "price": "$62"
            }
        },
        {
            "@type": "Service",
            "image": "{{asset('images/1598354670.5f44f4eece7ea.png')}}",
            "url": "https://www.natoreit.com/contact-us",
            "name": "Web Design Package Business",
            "offers": {
                "@type": "Offer",
                "price": "$92"
            }
        }
        
    ]
}
</script>


@endsection
@push('css')
{{-- the hero picture is the largest thing on first screen: fetch it first --}}
<link rel="preload" as="image" href="{{asset('images/home/hero-servers.svg')}}?v={{ filemtime(public_path('images/home/hero-servers.svg')) }}" fetchpriority="high">
@endpush
@section('home_ui', 'modern')
@section('contents')

<!--Hero Part Start-->
<section class="nh-hero">
  {{-- animated wave background (pure SVG + CSS transforms, ~2KB) --}}
  <svg class="nh-waves" viewBox="0 0 1440 320" preserveAspectRatio="none" aria-hidden="true" focusable="false">
    <defs>
      <linearGradient id="nhWaveA" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#9cc2ff" stop-opacity=".45"/><stop offset="1" stop-color="#cfe0ff" stop-opacity=".15"/></linearGradient>
      <linearGradient id="nhWaveB" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#5b96ff" stop-opacity=".22"/><stop offset=".5" stop-color="#8fb8ff" stop-opacity=".32"/><stop offset="1" stop-color="#5b96ff" stop-opacity=".2"/></linearGradient>
      <linearGradient id="nhWaveC" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e6efff" stop-opacity=".9"/><stop offset="1" stop-color="#f7faff" stop-opacity="1"/></linearGradient>
      <linearGradient id="nhLine" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#ffffff" stop-opacity="0"/><stop offset=".25" stop-color="#ffffff" stop-opacity=".95"/><stop offset=".75" stop-color="#ffffff" stop-opacity=".95"/><stop offset="1" stop-color="#ffffff" stop-opacity="0"/></linearGradient>
      <linearGradient id="nhLine2" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#3d82ff" stop-opacity="0"/><stop offset=".5" stop-color="#3d82ff" stop-opacity=".45"/><stop offset="1" stop-color="#3d82ff" stop-opacity="0"/></linearGradient>
    </defs>
    <g class="nh-wave nh-wave-1"><path d="M0,150 Q360,60 720,150 T1440,150 T2160,150 T2880,150 V320 H0 Z" fill="url(#nhWaveA)"/></g>
    <g class="nh-wave nh-wave-2"><path d="M0,190 Q360,270 720,190 T1440,190 T2160,190 T2880,190 V320 H0 Z" fill="url(#nhWaveB)"/></g>
    <g class="nh-wave nh-wave-3"><path d="M0,120 Q360,200 720,120 T1440,120 T2160,120 T2880,120" fill="none" stroke="url(#nhLine)" stroke-width="5" opacity=".25"/><path d="M0,120 Q360,200 720,120 T1440,120 T2160,120 T2880,120" fill="none" stroke="url(#nhLine)" stroke-width="1.4"/></g>
    <g class="nh-wave nh-wave-4"><path d="M0,170 Q360,90 720,170 T1440,170 T2160,170 T2880,170" fill="none" stroke="url(#nhLine2)" stroke-width="1.2"/></g>
    <g class="nh-wave nh-wave-5"><path d="M0,262 Q360,190 720,262 T1440,262 T2160,262 T2880,262 V320 H0 Z" fill="url(#nhWaveC)"/></g>
  </svg>
  <div class="nh-wrap">
    <div class="nh-hero-text">
      <span class="nh-eyebrow">Your Trusted IT Partner</span>
      <h2 class="nh-hero-title">Domain &amp; Hosting<br>for <span id="nhTyped" class="nh-typed" data-words='["Your Success","Garments ERP Software","CRM Software","Multi Vendor E-commerce"]'>Your Success</span></h2>
      <p class="nh-lead">Get your domain and premium hosting with 99.9% uptime, lightning-fast speed and expert support.</p>
      <div class="nh-hero-actions">
        <a href="https://billing.natoreit.com/cart.php" class="nh-btn nh-btn-primary">Get Started <i class="fa fa-arrow-right"></i></a>
        <a href="#nh-services" class="nh-btn nh-btn-outline">Our Services</a>
      </div>
    </div>
    <div class="nh-hero-art">
      <img src="{{asset('images/home/hero-servers.svg')}}?v={{ filemtime(public_path('images/home/hero-servers.svg')) }}" alt="Natore-IT domain and web hosting servers" width="600" height="470" fetchpriority="high">
    </div>
  </div>
</section>
<!--Hero Part End-->

<!--Domain Search Part Start-->
<section class="nh-domain">
  <div class="nh-wrap">
    <div class="nh-domain-card">
      <form action="https://billing.natoreit.com/cart.php" class="nh-domain-form">
        <input type="hidden" name="a" value="add">
        <input type="hidden" name="domain" value="register">
        <label for="nhDomainQuery" title="Find your Perfect Domain Name"><i class="fa fa-globe"></i> Find Your Domain</label>
        <input type="text" id="nhDomainQuery" name="query" placeholder="Enter Your Domain Name here...">
        <button type="submit"><i class="fa fa-search"></i> Search</button>
      </form>
      <ul class="nh-tlds">
        <li><strong>.com</strong><span>$12.30</span></li>
        <li><strong>.net</strong><span>$11.50</span></li>
        <li><strong>.info</strong><span>$14.00</span></li>
        <li><strong>.edu.bd</strong><span>$28.99 (2 Year)</span></li>
        <li class="nh-note">* All prices per year</li>
      </ul>
    </div>
  </div>
</section>
<!--Domain Search Part End-->

<!--Software Solutions Tabs Start-->
@php $nhGen = App\General::site(); @endphp
@if(isset($softTabs) && $softTabs->count())
<section class="nh-section nh-soft" id="nh-services">
  <div class="nh-wrap">
    <div class="nh-pack-head">
      @if($nhGen->soft_kicker)<span class="nh-kicker">{{ $nhGen->soft_kicker }}</span>@endif
      @if($nhGen->soft_title)<h2>{{ $nhGen->soft_title }}</h2>@endif
      @if($nhGen->soft_subtitle)<p>{{ $nhGen->soft_subtitle }}</p>@endif
    </div>

    <div class="nh-soft-tabs" role="tablist" aria-label="Software demos">
      <span class="nh-soft-ind" aria-hidden="true"></span>
      @foreach($softTabs as $tab)
      <button type="button" class="nh-soft-tab {{ $loop->first ? 'is-active' : '' }}" role="tab" id="nhSoftTab{{ $tab->id }}" aria-controls="nhSoftPane{{ $tab->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" @unless($loop->first) tabindex="-1" @endunless><i class="fa {{ $tab->iconClass() }}"></i>{{ $tab->title }}</button>
      @endforeach
    </div>

    <div class="nh-soft-panes">
      @foreach($softTabs as $tab)
      <div class="nh-soft-pane {{ $loop->first ? 'is-active' : '' }}" role="tabpanel" id="nhSoftPane{{ $tab->id }}" aria-labelledby="nhSoftTab{{ $tab->id }}" @unless($loop->first) hidden @endunless>
        <div class="nh-soft-frame">
          <div class="nh-soft-bar"><i></i><i></i><i></i><span>{{ $tab->address_text ?: $tab->title }}</span></div>
          @php
            $slides = $tab->slides();
            $slidePaths = $tab->slidePaths();
            $imgSizes = '(max-width: 1280px) calc(100vw - 48px), 1232px';
          @endphp
          @if(count($slides) > 1)
          <div class="nh-soft-slider" aria-roledescription="carousel" aria-label="{{ $tab->title }} screenshots">
            <div class="nh-soft-track">
              @foreach($slidePaths as $p)
              <img src="{{ \App\Support\Img::url($p, 1200) }}" srcset="{{ \App\Support\Img::srcset($p, [640, 960, 1200, 1600]) }}" sizes="{{ $imgSizes }}" alt="{{ $tab->title }} screen {{ $loop->iteration }} of {{ count($slides) }}" loading="lazy" @unless($loop->first) aria-hidden="true" @endunless>
              @endforeach
            </div>
            <button type="button" class="nh-soft-nav is-prev" aria-label="Previous screen"><i class="fa fa-angle-left"></i></button>
            <button type="button" class="nh-soft-nav is-next" aria-label="Next screen"><i class="fa fa-angle-right"></i></button>
            <div class="nh-soft-dots">
              @foreach($slides as $src)
              <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="Show screen {{ $loop->iteration }}"></button>
              @endforeach
            </div>
          </div>
          @elseif(count($slides))
          @php $sz = @getimagesize(public_path($tab->image)); @endphp
          <img src="{{ \App\Support\Img::url($slidePaths[0], 1200) }}" srcset="{{ \App\Support\Img::srcset($slidePaths[0], [640, 960, 1200, 1600]) }}" sizes="{{ $imgSizes }}" alt="{{ $tab->title }} admin panel demo" loading="lazy" @if($sz && $sz[1] && $sz[0] / $sz[1] > 1.9) class="is-wide" style="aspect-ratio: {{ $sz[0] }} / {{ $sz[1] }}" @endif>
          @endif
        </div>
        @if($tab->description || $tab->link())
        <div class="nh-soft-foot">
          <div><strong>{{ $tab->title }}</strong>@if($tab->description)<span>{{ $tab->description }}</span>@endif</div>
          @if($tab->link())
          <a href="{{ $tab->link() }}" class="nh-btn nh-btn-primary nh-btn-sm" @if($tab->ask_phone) data-lead="{{ $tab->id }}" data-lead-title="{{ $tab->title }}" @endif>{{ $tab->button_text ?: 'View Details' }} <i class="fa fa-arrow-right"></i></a>
          @endif
        </div>
        @endif
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif<!--Software Solutions Tabs End-->

{{-- "View Details" popup: phone number first, then the details page --}}
<div class="nh-leadpop" id="nhLead" hidden>
  <div class="nh-lead-backdrop" data-lead-close></div>
  <div class="nh-lead-box" role="dialog" aria-modal="true" aria-labelledby="nhLeadTitle">
    <button type="button" class="nh-lead-x" data-lead-close aria-label="Close"><i class="fa fa-times"></i></button>
    <div class="nh-lead-form-wrap">
      <div class="nh-lead-icon"><i class="fa fa-unlock-alt"></i></div>
      <h3 id="nhLeadTitle">See full details of <span class="nh-lead-soft">Garments ERP Software</span></h3>
      <p>Enter your phone number to view the features and demo. Our team may call you to help with setup.</p>
      <form class="nh-lead-form" action="{{ route('software_lead') }}" method="post" novalidate>
        @csrf
        <input type="hidden" name="software" value="">
        <label class="nh-lead-field">
          <span>Your Name <em>(optional)</em></span>
          <span class="nh-lead-input"><i class="fa fa-user"></i><input type="text" name="name" maxlength="100" autocomplete="name" placeholder="e.g. Rahim Uddin"></span>
        </label>
        <label class="nh-lead-field">
          <span>Phone Number <b>*</b></span>
          <span class="nh-lead-input"><i class="fa fa-phone"></i><input type="tel" name="phone" maxlength="11" autocomplete="tel" inputmode="numeric" pattern="01[3-9][0-9]{8}" placeholder="01XXXXXXXXX" required></span>
        </label>
        <div class="nh-lead-err" role="alert"></div>
        <button type="submit" class="nh-lead-submit"><span>View Details</span><i class="fa fa-arrow-right"></i></button>
        <small class="nh-lead-note"><i class="fa fa-lock"></i> Your number is safe with us. No spam.</small>
      </form>
    </div>
    <div class="nh-lead-done" aria-live="polite">
      <div class="nh-lead-check"><i class="fa fa-check"></i></div>
      <h3>Thank you!</h3>
      <p>Opening the details page&hellip;</p>
    </div>
  </div>
</div>
{{-- Web design packages: hidden for now (kept here to bring back later)<!--Web Design Package Part Start-->
<section class="nh-section" >
  <div class="nh-wrap">
    <div class="nh-pack-head">
      <span class="nh-kicker">Web Design Package for you</span>
      <h1>Web Hosting <span class="nh-dim">||</span> Reseller Hosting <span class="nh-dim">||</span> Domain Reg <span class="nh-dim">||</span> SEO <span class="nh-dim">||</span> Web Design</h1>
      <p>Natore-IT Providing you with a hesitate free Web Design service we take words look the believable.</p>
    </div>

    <div class="nh-packs">
      <div class="nh-pack">
        <div class="nh-pack-icon"><i class="fa fa-globe"></i></div>
        <h3>Basic</h3>
        <div class="nh-price"><strong>$62</strong><span>/One Time</span></div>
        <span class="nh-regular">Regularly $100</span>
        <a href="http://billing.natoreit.com/cart.php?a=add&amp;pid=5&amp;carttpl=boxes" class="nh-btn nh-btn-primary nh-btn-sm">Order Now <i class="fa fa-arrow-right"></i></a>
        <ul class="nh-features">
          <li><span><b>1 .COM</b> domain</span></li>
          <li><span><b>1 GB</b> Hosting</span></li>
          <li><span><b>Unlimited</b> Monthly Bandwidth</span></li>
          <li><span><b>1-5</b> Pages</span></li>
          <li><span><b>Dynamic</b> Website</span></li>
          <li><span><b>Responsive</b> Web Design</span></li>
          <li><span><b>On Page</b> SEO</span></li>
          <li><span><b>10</b> Email</span></li>
          <li><span><strong>Life Time Support</strong></span></li>
          <li><span><b>$24</b> : Renewal Fee</span></li>
        </ul>
      </div>

      <div class="nh-pack is-popular">
        <span class="nh-pack-badge">Most Popular</span>
        <div class="nh-pack-icon"><i class="fa fa-briefcase"></i></div>
        <h3>Business</h3>
        <div class="nh-price"><strong>$93</strong><span>/One Time</span></div>
        <span class="nh-regular">Regularly $150</span>
        <a href="{{route('contact_us')}}" class="nh-btn nh-btn-primary nh-btn-sm">Order Now <i class="fa fa-arrow-right"></i></a>
        <ul class="nh-features">
          <li><span><b>1 .com</b> domain</span></li>
          <li><span><b>2 GB</b> Hosting</span></li>
          <li><span><b>Unlimited</b> Monthly Bandwidth</span></li>
          <li><span><b>5-10</b> Pages</span></li>
          <li><span><b>Dynamic</b> Website</span></li>
          <li><span><b>Responsive</b> Web Design</span></li>
          <li><span><b>On Page</b> SEO</span></li>
          <li><span><b>20</b> Email</span></li>
          <li><span><strong>Life Time Support</strong></span></li>
          <li><span><b>$30</b> : Renewal Fee</span></li>
        </ul>
      </div>

      <div class="nh-pack">
        <div class="nh-pack-icon"><i class="fa fa-shopping-cart"></i></div>
        <h3>E-Commerce</h3>
        <div class="nh-price"><strong>$150</strong><span>/One Time</span></div>
        <span class="nh-regular">Regularly $300</span>
        <a href="{{route('contact_us')}}" class="nh-btn nh-btn-primary nh-btn-sm">Order Now <i class="fa fa-arrow-right"></i></a>
        <ul class="nh-features">
          <li><span><b>1 .com</b> domain</span></li>
          <li><span><b>5 GB</b> Hosting</span></li>
          <li><span><b>Unlimited</b> Monthly Bandwidth</span></li>
          <li><span><b>Unlimited</b> Pages</span></li>
          <li><span><b>Dynamic</b> Website</span></li>
          <li><span><b>Responsive</b> Web Design</span></li>
          <li><span><b>On Page</b> SEO</span></li>
          <li><span><b>Unlimited</b> Email</span></li>
          <li><span><strong>Life Time Support</strong></span></li>
          <li><span><b>$37</b> : Renewal Fee</span></li>
        </ul>
      </div>

      <div class="nh-pack">
        <div class="nh-pack-icon"><i class="fa fa-newspaper-o"></i></div>
        <h3>Classified or Newspaper</h3>
        <div class="nh-price"><strong>$190</strong><span>/One Time</span></div>
        <span class="nh-regular">Regularly $450</span>
        <a href="{{route('contact_us')}}" class="nh-btn nh-btn-primary nh-btn-sm">Order Now <i class="fa fa-arrow-right"></i></a>
        <ul class="nh-features">
          <li><span><b>1 .com</b> domain</span></li>
          <li><span><b>Unlimited</b> Hosting</span></li>
          <li><span><b>Unlimited</b> Monthly Bandwidth</span></li>
          <li><span><b>Unlimited</b> Pages</span></li>
          <li><span><b>Dynamic</b> Website</span></li>
          <li><span><b>Responsive</b> Web Design</span></li>
          <li><span><b>On Page</b> SEO</span></li>
          <li><span><b>Unlimited</b> Email</span></li>
          <li><span><strong>Life Time Support</strong></span></li>
          <li><span><b>$75</b> : Renewal Fee</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>
<!--Web Design Package Part End-->
--}}

<!--Why Choose Part Start-->
<section class="nh-section nh-why">
  <div class="nh-wrap">
    <div class="nh-title-line"><h2>Why Choose Us</h2></div>
    <div class="nh-why-grid">
      <div class="nh-why-card">
        <div class="nh-ico"><i class="fa fa-download"></i></div>
        <h3>Backups Available</h3>
        <p>Email, Database, files backup is available. Also create full backup &amp; restore.</p>
      </div>
      <div class="nh-why-card">
        <div class="nh-ico"><i class="fa fa-envelope-o"></i></div>
        <h3>Unlimited Email Addresses</h3>
        <p>Create as many email addresses, and email forwards as you need!</p>
      </div>
      <div class="nh-why-card">
        <div class="nh-ico"><i class="fa fa-cloud"></i></div>
        <h3>Reliable Hardware</h3>
        <p>If a major vulnerability appears, we develop &amp; apply server-level fixes.</p>
      </div>
      <div class="nh-why-card">
        <div class="nh-ico"><i class="fa fa-headphones"></i></div>
        <h3>Free 24&times;7/365 Support</h3>
        <p>You can reach our team at any time, day or night.</p>
      </div>
      <div class="nh-why-card">
        <div class="nh-ico"><i class="fa fa-refresh"></i></div>
        <h3>Autoupdates</h3>
        <p>We update WordPress core and plugins to keep your site protected.</p>
      </div>
      <div class="nh-why-card">
        <div class="nh-ico"><i class="fa fa-cloud-upload"></i></div>
        <h3>CloudFlare Integration</h3>
        <p>Cache content and filter malicious traffic before it hits your server.</p>
      </div>
    </div>
  </div>
</section>
<!--Why Choose Part End-->

<!--Web Site Builder Part Start-->
<section class="nh-section nh-builder">
  <div class="nh-wrap">
    <div class="nh-builder-art">
      <img src="{{asset('images/home/site-builder.svg')}}?v={{ filemtime(public_path('images/home/site-builder.svg')) }}" alt="Create your own website with Natore-IT web site builder" width="560" height="400" loading="lazy">
    </div>
    <div>
      <span class="nh-eyebrow">Create your own website with our</span>
      <h2>Software &amp; Website Builder</h2>
      <p class="nh-sub">DOMAIN, HOSTING, WEB DESIGN &amp; SEO SERVICE</p>
      <ul class="nh-checks">
        <li><span><b>EASY TO USE</b> - build your professional site simply.</span></li>
        <li><span><b>HUNDREDS!</b> of customizable designs, media contents.</span></li>
        <li><span><b>FREE</b> domain, hosting, database, FTP account and business email.<span class="nh-starting">Starting at Just $62 only.</span></span></li>
      </ul>
      <ul class="nh-chips">
        <li><i class="fa fa-cogs"></i>ERP Software</li>
        <li><i class="fa fa-users"></i>CRM Software</li>
        <li><i class="fa fa-graduation-cap"></i>School Management Software</li>
        <li><i class="fa fa-shopping-cart"></i>E-commerce Website</li>
      </ul>
      <a href="{{route('web_design')}}" class="nh-btn nh-btn-primary">Explore Web Design <i class="fa fa-arrow-right"></i></a>
    </div>
  </div>
</section>
<!--Web Site Builder Part End-->

<!--What More We Offer Part Start-->
<section class="nh-section">
  <div class="nh-wrap">
    <div class="nh-title-line"><h2>What More We Offer</h2></div>

    <ul class="nh-offer-tabs nav" id="pills-tab" role="tablist">
      <li role="presentation"><a class="active" id="tab-hosting" data-toggle="pill" href="#HOSTINGTAB" role="tab" aria-controls="HOSTINGTAB" aria-selected="true"><i class="fa fa-database nh-ico"></i><strong>Hosting</strong><small>Shared &amp; Reseller</small></a></li>
      <li role="presentation"><a id="tab-websites" data-toggle="pill" href="#WEBSITESTAB" role="tab" aria-controls="WEBSITESTAB" aria-selected="false"><i class="fa fa-globe nh-ico"></i><strong>Websites</strong><small>Business &amp; Personal</small></a></li>
      <li role="presentation"><a id="tab-domains" data-toggle="pill" href="#DOMAINSTAB" role="tab" aria-controls="DOMAINSTAB" aria-selected="false"><i class="fa fa-at nh-ico"></i><strong>Domains</strong><small>Buy &amp; Transfer</small></a></li>
      <li role="presentation"><a id="tab-ecommerce" data-toggle="pill" href="#ECOMMERCE" role="tab" aria-controls="ECOMMERCE" aria-selected="false"><i class="fa fa-shopping-cart nh-ico"></i><strong>Ecommerce</strong><small>Online Store</small></a></li>
      <li role="presentation"><a id="tab-seo" data-toggle="pill" href="#MOBILE" role="tab" aria-controls="MOBILE" aria-selected="false"><i class="fa fa-search nh-ico"></i><strong>SEO</strong><small>Grow Your Business</small></a></li>
    </ul>

    <div class="tab-content nh-offer-pane">
      <div class="tab-pane fade show active" id="HOSTINGTAB" role="tabpanel" aria-labelledby="tab-hosting">
        <div class="nh-offer-row">
          <img src="{{asset('images/offer-hosting-tab.png')}}" alt="Web hosting packages provide quality web hosting with unlimited resources." loading="lazy">
          <div>
            <h3>Web hosting packages provide quality web hosting with unlimited resources.</h3>
            <p>All of our web hosting plans are carefully tailored. On top of the standard features like free domain names, 24/7 technical support, 99.9% uptime, etc., we add our own custom-made solutions to make your website faster, safer, and better supported than anywhere else.</p>
            <a href="{{route('shared_hosting')}}" class="nh-btn nh-btn-primary nh-btn-sm">Learn More <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="WEBSITESTAB" role="tabpanel" aria-labelledby="tab-websites">
        <div class="nh-offer-row">
          <img src="{{asset('images/offer-website-tab.png')}}" alt="Website Builder packages provide quality web hosting with unlimited resources" loading="lazy">
          <div>
            <h3>Website Builder packages provide quality web hosting with unlimited resources</h3>
            <p>With Natore-IT&rsquo;s website builder, it&rsquo;s easy to create a sleek and professional website for your business. Choose from 100 fully customizable, mobile-friendly templates, and then drag and drop your content wherever you please.</p>
            <a href="{{route('web_design')}}" class="nh-btn nh-btn-primary nh-btn-sm">Learn More <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="DOMAINSTAB" role="tabpanel" aria-labelledby="tab-domains">
        <div class="nh-offer-row">
          <img src="{{asset('images/offer-domain-tab.jpg')}}" alt="Domain packages provide quality web hosting with unlimited resources" loading="lazy">
          <div>
            <h3>Domain packages provide quality web hosting with unlimited resources.</h3>
            <p>Natore-IT is an ICANN-accredited domain name registrar. In addition to great pricing and a commitment to world-class customer service, we offer web hosting, email, website builder, premium and expired domain names, and SSL certificates.</p>
            <a href="{{route('domain')}}" class="nh-btn nh-btn-primary nh-btn-sm">Learn More <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="ECOMMERCE" role="tabpanel" aria-labelledby="tab-ecommerce">
        <div class="nh-offer-row">
          <img src="{{asset('images/offer-ecommerce-tab.jpg')}}" alt="eCommerce packages provide quality web hosting with unlimited resources." loading="lazy">
          <div>
            <h3>eCommerce packages provide quality web hosting with unlimited resources.</h3>
            <p>Customize your store&rsquo;s look and feel. Choose from 100s of designer made templates, and change anything you want to create your professional eCommerce website. Just drag n&rsquo; drop. No tech skills needed.</p>
            <a href="{{route('ecommerce_hosting')}}" class="nh-btn nh-btn-primary nh-btn-sm">Learn More <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="MOBILE" role="tabpanel" aria-labelledby="tab-seo">
        <div class="nh-offer-row">
          <img src="{{asset('images/seo-service.png')}}" alt="Mobile website packages provide quality web hosting with unlimited resources" loading="lazy">
          <div>
            <h3>SEO is a fundamental part of digital marketing.</h3>
            <p>SEO stands for &ldquo;search engine optimization.&rdquo; In simple terms, it means the process of improving your site to increase its visibility for relevant searches. The better visibility your pages have in search results, the more likely you are to garner attention and attract prospective and existing customers to your business.</p>
            <a href="{{route('seo')}}" class="nh-btn nh-btn-primary nh-btn-sm">Learn More <i class="fa fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!--Hosting features strip-->
    <div class="nh-host-strip">
      <div class="nh-host-strip-art">
        <img src="{{asset('images/home/server-strip.svg')}}" alt="shared, reseller and master reseller hosting servers" loading="lazy">
      </div>
      <div class="nh-host-card">
        <span class="nh-host-tag">Secure-Fast-Reliable</span>
        <h4>Shared Hosting</h4>
        <p>Shared Web Hosting With cPanel</p>
        <a href="{{route('shared_hosting')}}" class="nh-btn nh-btn-primary nh-btn-sm">Read More <i class="fa fa-arrow-right"></i></a>
      </div>
      <div class="nh-host-card is-best">
        <span class="nh-pack-badge">Best Value</span>
        <span class="nh-host-tag">Trust Partner your Choice</span>
        <h4>Reseller Hosting</h4>
        <p>Business Class Hosting Experience</p>
        <a href="{{route('reseller_hosting')}}" class="nh-btn nh-btn-primary nh-btn-sm">Read More <i class="fa fa-arrow-right"></i></a>
      </div>
      <div class="nh-host-card">
        <span class="nh-host-tag">Cheap Rate Hosting</span>
        <h4>Master Reseller Host</h4>
        <p>Better solution for your business</p>
        <a href="{{route('master_reseller_hosting')}}" class="nh-btn nh-btn-primary nh-btn-sm">Read More <i class="fa fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>
<!--What More We Offer Part End-->

<!--Clients + Newsletter Part Start-->
<section class="nh-social-proof">
  <div class="nh-wrap">
    <div class="nh-testi">
      <div class="nh-testi-head">
        <div>
          <span class="nh-eyebrow">Our Happy Clients</span>
          <h2>What Our Clients Say</h2>
          <p>Real words from businesses that host, build and grow with Natore-IT.</p>
        </div>
        @if(isset($reviews) && $reviews->count())
        <div class="nh-testi-score">
          <div class="nh-score-num">{{ number_format($reviews->avg(function ($r) { return (int) ($r->star ?: 5); }), 1) }}</div>
          <div>
            <span class="nh-stars"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
            <small>Rated by our verified clients</small>
          </div>
          <div class="nh-arrows">
            <button type="button" id="nhTestiPrev" aria-label="Previous review"><i class="fa fa-arrow-left"></i></button>
            <button type="button" id="nhTestiNext" aria-label="Next review"><i class="fa fa-arrow-right"></i></button>
          </div>
        </div>
        @endif
      </div>

      @if(isset($reviews) && $reviews->count())
        <div class="nh-testi-viewport">
          <div class="nh-testi-track" id="nhTesti">
            @foreach($reviews as $review)
            <article class="nh-testi-card">
              <div class="nh-testi-top">
                <span class="nh-stars">@for($s = 0; $s < (int) ($review->star ?: 5); $s++)<i class="fa fa-star"></i>@endfor</span>
                <i class="fa fa-quote-right nh-testi-q" aria-hidden="true"></i>
              </div>
              <blockquote class="nh-quote">
                @if($review->title)<span class="nh-quote-title">{{ $review->title }}</span>@endif
                &ldquo;{{ Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($review->content), ENT_QUOTES, 'UTF-8')), 230) }}&rdquo;
              </blockquote>
              <div class="nh-person">
                <div class="nh-avatar">{{ strtoupper(Illuminate\Support\Str::substr(trim($review->name), 0, 1)) }}</div>
                <div>
                  <strong>{{ $review->name }}</strong>
                  <small><i class="fa fa-check-circle"></i> Verified Client</small>
                </div>
              </div>
            </article>
            @endforeach
          </div>
        </div>
        <div class="nh-testi-nav">
          <div class="nh-dots" id="nhTestiDots"></div>
          <a href="{{route('customer_opinion')}}" class="nh-testi-more">Read all reviews <i class="fa fa-long-arrow-right"></i></a>
        </div>
      @else
        <div class="nh-testi-nav"><a href="{{route('customer_opinion')}}" class="nh-testi-more">Read all reviews <i class="fa fa-long-arrow-right"></i></a></div>
      @endif
    </div>
  </div>
</section>
<!--Clients + Newsletter Part End-->

@endsection
@push('js')
<script>
  (function ($) {
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    // hero typing animation: "Your Success" -> Garments ERP Software -> CRM Software -> Multi Vendor E-commerce
    (function () {
      var title = document.querySelector('.nh-hero-title'), el = document.getElementById('nhTyped');
      if (!title || !el) return;
      var words = JSON.parse(el.getAttribute('data-words'));
      // keep the title on 2 lines: shrink the font just enough that the longest phrase fits,
      // one size for all phrases so nothing jumps while typing
      function fit() {
        var cur = el.textContent, need = 0;
        title.style.fontSize = '';
        var base = parseFloat(window.getComputedStyle(title).fontSize), avail = title.clientWidth;
        words.forEach(function (w) { el.textContent = w; need = Math.max(need, title.scrollWidth + 14); });
        el.textContent = cur;
        title.classList.remove('is-wrap'); title.style.minHeight = '';
        if (need > avail) {
          var size = Math.floor(base * avail / need);
          if (size >= (window.innerWidth < 768 ? 20 : 34)) { title.style.fontSize = size + 'px'; }
          else {
            // small phones: 2 lines would make the text too small, so let it wrap
            // and reserve the tallest phrase's height so the content below never jumps
            title.classList.add('is-wrap');
            var h = 0;
            words.forEach(function (w) { el.textContent = w; h = Math.max(h, title.offsetHeight); });
            el.textContent = cur; title.style.minHeight = h + 'px';
          }
        }
      }
      fit();
      // refit only when the width really changes (mobile browsers fire resize while scrolling)
      var lastW = window.innerWidth;
      $(window).on('resize', function () { if (window.innerWidth !== lastW) { lastW = window.innerWidth; fit(); } });
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
      if (reduceMotion) return;

      var caret = document.createElement('span'); caret.className = 'nh-caret'; caret.setAttribute('aria-hidden', 'true');
      el.parentNode.insertBefore(caret, el.nextSibling);
      var wi = 0, ci = words[0].length, deleting = true;
      function tick() {
        var word = words[wi], delay;
        if (deleting) {
          ci--; el.textContent = word.slice(0, ci);
          if (ci <= 0) { deleting = false; wi = (wi + 1) % words.length; delay = 350; } else { delay = 45; }
        } else {
          ci++; el.textContent = words[wi].slice(0, ci);
          if (ci >= words[wi].length) { deleting = true; delay = 2200; } else { delay = 90; }
        }
        setTimeout(tick, delay);
      }
      setTimeout(tick, 2200);
    })();

    // smooth scroll for "Our Services"
    $('a[href="#nh-services"]').on('click', function (e) {
      e.preventDefault();
      window.nhScrollTo($('#nh-services').offset().top - 80);
    });

    // software tabs (ERP / CRM / POS)
    (function () {
      var tabs = $('.nh-soft-tab'), ind = $('.nh-soft-ind');
      if (!tabs.length) return;
      function place(t) { ind.css({ width: t.offsetWidth + 'px', transform: 'translateX(' + t.offsetLeft + 'px)' }); }
      function show(t, focus) {
        tabs.removeClass('is-active').attr({ 'aria-selected': 'false', tabindex: '-1' });
        $(t).addClass('is-active').attr({ 'aria-selected': 'true', tabindex: '0' });
        $('.nh-soft-pane').removeClass('is-active').attr('hidden', true);
        $('#' + t.getAttribute('aria-controls')).removeAttr('hidden').addClass('is-active');
        place(t); if (focus) t.focus();
        // phones: the tab row scrolls sideways, keep the chosen tab in view
        var bar = t.parentNode;
        if (bar.scrollWidth > bar.clientWidth) {
          var to = t.offsetLeft - (bar.clientWidth - t.offsetWidth) / 2;
          if (bar.scrollTo) bar.scrollTo({ left: to, behavior: 'smooth' }); else bar.scrollLeft = to;
        }
      }
      // fade the right edge while more tabs are hidden off screen
      var bar0 = tabs[0].parentNode;
      function edge() { bar0.classList.toggle('is-more', bar0.scrollLeft + bar0.clientWidth < bar0.scrollWidth - 4); }
      $(bar0).on('scroll', edge); $(window).on('resize', edge); edge();
      tabs.on('click', function () { show(this); });
      tabs.on('keydown', function (e) {
        var i = tabs.index(this), n = e.key === 'ArrowRight' ? i + 1 : e.key === 'ArrowLeft' ? i - 1 : null;
        if (n === null) return; e.preventDefault(); show(tabs[(n + tabs.length) % tabs.length], true);
      });
      place(tabs.filter('.is-active')[0]);
      $(window).on('resize', function () { place(tabs.filter('.is-active')[0]); });
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { place(tabs.filter('.is-active')[0]); });
      // re-measure once everything has loaded and whenever the tab row changes size
      $(window).on('load', function () { place(tabs.filter('.is-active')[0]); });
      if (window.ResizeObserver) new ResizeObserver(function () { place(tabs.filter('.is-active')[0]); edge(); }).observe(bar0);
    })();
    // screenshot slider inside a software tab (auto-plays, pauses on hover / hidden tab)
    $('.nh-soft-slider').each(function () {
      var box = this, track = box.querySelector('.nh-soft-track'), imgs = track.children,
          dots = box.querySelectorAll('.nh-soft-dots button'), n = imgs.length, cur = 0, timer = null, x0 = null,
          still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      function go(i) {
        cur = (i + n) % n;
        track.style.transform = 'translateX(' + (-cur * 100) + '%)';
        for (var k = 0; k < n; k++) {
          dots[k].classList.toggle('is-active', k === cur);
          if (k === cur) imgs[k].removeAttribute('aria-hidden'); else imgs[k].setAttribute('aria-hidden', 'true');
        }
      }
      function stop() { clearInterval(timer); timer = null; }
      function play() {
        stop();
        if (still) return;
        timer = setInterval(function () { if (box.offsetParent !== null) go(cur + 1); }, 4000);
      }
      box.querySelector('.is-prev').addEventListener('click', function () { go(cur - 1); play(); });
      box.querySelector('.is-next').addEventListener('click', function () { go(cur + 1); play(); });
      Array.prototype.forEach.call(dots, function (d, k) { d.addEventListener('click', function () { go(k); play(); }); });
      box.addEventListener('mouseenter', stop);
      box.addEventListener('mouseleave', play);
      box.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; stop(); }, { passive: true });
      box.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) go(cur + (dx < 0 ? 1 : -1));
        play();
      });
      play();
    });
    // "View Details" popup: ask for a phone number, save it, then open the details page
    (function () {
      var box = document.getElementById('nhLead');
      if (!box) return;
      var form = box.querySelector('form'), err = box.querySelector('.nh-lead-err'), btn = form.querySelector('.nh-lead-submit'),
          lastFocus = null, target = '';
      function open(a) {
        target = a.getAttribute('href');
        form.software.value = a.getAttribute('data-lead');
        box.querySelector('.nh-lead-soft').textContent = a.getAttribute('data-lead-title');
        err.textContent = ''; box.classList.remove('is-done');
        lastFocus = a; box.hidden = false;
        if (window.nhLenis) window.nhLenis.stop();
        void box.offsetWidth; // apply the closed state first so the open transition plays
        box.classList.add('is-open'); form.phone.focus();
      }
      function close() {
        box.classList.remove('is-open');
        if (window.nhLenis) window.nhLenis.start();
        setTimeout(function () { box.hidden = true; }, 250);
        if (lastFocus) lastFocus.focus();
      }
      $(document).on('click', '[data-lead]', function (e) {
        // a visitor who already left a number goes straight to the page
        var saved = null; try { saved = localStorage.getItem('nhLeadPhone'); } catch (x) {}
        if (saved) return;
        e.preventDefault(); open(this);
      });
      $(box).on('click', '[data-lead-close]', close);
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !box.hidden) close(); });
      // phone: digits only, a pasted +880 / 880 prefix becomes 0, max 11 digits
      form.phone.addEventListener('input', function () {
        var v = this.value.replace(/\D/g, '');
        if (/^880/.test(v)) v = v.slice(2);
        if (v.length > 11) v = v.slice(0, 11);
        if (this.value !== v) this.value = v;
        if (err.textContent) err.textContent = '';
      });
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var phone = form.phone.value.trim();
        if (!/^01[3-9][0-9]{8}$/.test(phone)) {
          err.textContent = phone.length !== 11 ? 'Phone number must be exactly 11 digits (e.g. 017XXXXXXXX).' : 'Please enter a valid Bangladeshi mobile number (013 to 019).';
          form.phone.focus(); return;
        }
        err.textContent = ''; btn.disabled = true; btn.classList.add('is-busy');
        function finish(url) {
          try { localStorage.setItem('nhLeadPhone', '1'); } catch (x) {}
          box.classList.add('is-done');
          setTimeout(function () { window.location.href = url || target; }, 1100);
        }
        // the number is saved before the notification mail goes out, so a slow mail server must never keep the visitor waiting
        $.ajax({ url: form.action, method: 'POST', data: $(form).serialize(), headers: { Accept: 'application/json' }, timeout: 6000 })
          .done(function (res) { finish(res.redirect); })
          .fail(function (xhr, status) {
            if (status === 'timeout') { finish(); return; }
            var j = xhr.responseJSON, m = 'Something went wrong. Please try again.';
            if (xhr.status === 422 && j && j.errors) { m = (j.errors.phone || j.errors.name || j.errors.software || [m])[0]; }
            else if (xhr.status === 429) { m = 'Too many tries. Please wait a minute.'; }
            else if (xhr.status === 419) { m = 'Session expired. Please refresh the page.'; }
            err.textContent = m;
          })
          .always(function () { btn.disabled = false; btn.classList.remove('is-busy'); });
      });
    })();
    // testimonial carousel: one wide review card at a time
    var track = document.getElementById('nhTesti');
    if (!track) return;
    var cards = track.children, dotsBox = document.getElementById('nhTestiDots'), idx = 0, timer, pages = 1;
    function perView() { return 1; }
    function build() {
      pages = Math.max(1, cards.length - perView() + 1);
      // one fixed height for every review (the longest one), so the section never jumps while sliding
      var h = 0;
      $(cards).css('min-height', '');
      for (var k = 0; k < cards.length; k++) h = Math.max(h, cards[k].offsetHeight);
      $(cards).css('min-height', h + 'px');
      dotsBox.innerHTML = '';
      for (var i = 0; i < pages; i++) {
        var b = document.createElement('button');
        b.type = 'button'; b.setAttribute('aria-label', 'Show review ' + (i + 1)); b.dataset.slide = i;
        dotsBox.appendChild(b);
      }
      $('.nh-testi .nh-arrows, #nhTestiDots').toggle(pages > 1);
      go(Math.min(idx, pages - 1));
    }
    function go(i) {
      idx = (i + pages) % pages;
      var step = cards[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
      track.style.transform = 'translate3d(' + (-idx * step) + 'px,0,0)';
      $(dotsBox).children().removeClass('is-active').eq(idx).addClass('is-active');
      $(cards).removeClass('is-on').slice(idx, idx + perView()).addClass('is-on');
    }
    function restart() { clearInterval(timer); if (pages > 1 && !reduceMotion) timer = setInterval(function () { go(idx + 1); }, 6000); }
    $('#nhTestiNext').on('click', function () { go(idx + 1); restart(); });
    $('#nhTestiPrev').on('click', function () { go(idx - 1); restart(); });
    $(dotsBox).on('click', 'button', function () { go(+this.dataset.slide); restart(); });
    $(track).on('mouseenter', function () { clearInterval(timer); }).on('mouseleave', restart);
    // swipe on touch screens
    var sx = null;
    track.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', function (e) {
      if (sx === null) return; var dx = e.changedTouches[0].clientX - sx; sx = null;
      if (Math.abs(dx) > 40) { go(idx + (dx < 0 ? 1 : -1)); restart(); }
    });
    var lastW = window.innerWidth;
    $(window).on('resize', function () { if (window.innerWidth !== lastW) { lastW = window.innerWidth; build(); } });
    build();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(build);
    restart();
  })(jQuery);
</script>
@endpush
