<!DOCTYPE html>
 <html lang="en-US">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- open connections to the CDNs early, so CSS / fonts / jQuery start downloading sooner --}}
    <link rel="preconnect" href="https://maxcdn.bootstrapcdn.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://ajax.googleapis.com" crossorigin>
    <link rel="dns-prefetch" href="https://www.googletagmanager.com">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    {{-- each page points to itself (query strings like ?page= dropped); before, every page pointed to the home page --}}
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="Developer" content="MD Rabiul Karim" />
    <meta name="Developed By" content="Natore-IT"/>
    <meta name="author" content="Natore-IT">
    <meta name="robots" content="all" />
    <meta name="googlebot" content="all" />
    <meta name="googlebot-host" content="all" />
    <meta property="fb:pages" content="791086550958005" />
    <meta name="msvalidate.01" content="2E2F8A771B5042706B58DC814E6D7952" />
    <!-- FAVICONS -->
    <link rel="icon" href="{{asset('images/'.App\General::site()->favicon)}}" type="image/png" sizes="16x16" />
    <link rel="shortcut icon" href="{{asset('images/'.App\General::site()->favicon)}}" type="image/x-icon" />
    <link rel="shortcut icon" href="{{asset('images/'.App\General::site()->favicon)}}" />
    @yield('title')
    {{-- Google Analytics + Tag Manager: queued now, but the scripts download only after the page
         has finished loading, so they never slow down the first view. All three IDs are kept. --}}
    <script>
      window.addEventListener('load', function () {
        setTimeout(function () {
          ['https://www.googletagmanager.com/gtag/js?id=G-HK2BLSJ331', 'https://www.googletagmanager.com/gtm.js?id=GTM-W747LFLB'].forEach(function (src) {
            var s = document.createElement('script'); s.async = true; s.src = src; document.head.appendChild(s);
          });
        }, 1500);
      });
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-HK2BLSJ331');
      gtag('config', 'G-YPMPD1MMSG');
      gtag('config', 'UA-113200057-1');
    </script>

        
          <script type="application/ld+json" >
{
    "@@context": "http://schema.org",
    "@type": "WebSite",
    "url": "https://natoreit.com",
    "potentialAction": [{
        "@type": "SearchAction",
        "target": "https://natoreit.com/search?s={search_term_string}",
        "query-input": "required name=search_term_string"
        }]
}
</script>



<!-- Google Tag Manager (GTM-W747LFLB) is loaded after page load, see the analytics block above -->









<script type="application/ld+json">
{
 "@@context": "https://schema.org",
 "@type": "BreadcrumbList",
 "itemListElement":
 [
  {
   "@type": "ListItem",
   "position": 1,
   "item":
   {
    "@id": "{{route('index')}}",
    "name": "{{App\General::site()->name}} | {{App\General::site()->subtitle}}"
    }
  }
 ]
}


</script>


<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "ProfessionalService",
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Uttara",
    "addressRegion": "Dhaka",
    "postalCode": "1230",
    "streetAddress": "House# 7 , Road# 14/C , Sector 4"
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "5",
    "reviewCount": "250"
  },
  "name": "{{App\General::site()->name}} | {{App\General::site()->subtitle}}",
  "openingHours": [
    "Saturday 10.00AM â€“ 10.00PM",
    "Sunday 10.00AM â€“ 10.00PM",
    "Monday 10.00AM â€“ 10.00PM",
    "Tuesday 10.00AM â€“ 10.00PM",
    "Wednesday 10.00AM â€“ 10.00PM",
    "Thursday 10.00AM â€“ 10.00PM",
    "Friday Close"
  ],
  "priceRange": "$0-$1000",
  "telephone": "+8801648471608",
  "logo": "{{asset('images/'.App\General::site()->logo)}}",
  "url": "{{route('index')}}",
  "founder": "Raihan Ali",
  "employee": "20",
  "image": "{{asset('images/'.App\General::site()->logo)}}",
  "knowsAbout": ["Web Hosting", "Domain Registration", "Web Design", "SEO", "Garments ERP Software", "ERP Software", "CRM Software", "POS Software", "Inventory Software", "Multi Vendor Ecommerce"],
  "hasOfferCatalog": {
    "@@type": "OfferCatalog",
    "name": "Business Software",
    "itemListElement": [
      {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "Garments ERP Software", "url": "{{route('erpSoftware')}}"}},
      {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "CRM Software", "url": "{{route('crmSoftware')}}"}},
      {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "POS Software", "url": "{{route('posSoftware')}}"}},
      {"@@type": "Offer", "itemOffered": {"@@type": "Service", "name": "Multi Vendor Ecommerce", "url": "{{route('multiVendorEcommerce')}}"}}
    ]
  }
}
</script>

    <link rel="stylesheet" href="{{asset('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css')}}">
    {{-- icons + web font load without blocking the first paint (media="print" trick) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"></noscript>
    {{-- old theme CSS: only inner pages still use it, the home page does not --}}
    @unless(View::hasSection('home_ui'))
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    @endunless
    <!--<link rel="stylesheet" href="{{asset('css/animate.css')}}">-->
    {{-- new theme (header, footer, home page) + inner page theme --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"></noscript>
    <link rel="stylesheet" href="{{asset('css/home.css')}}?v={{ filemtime(public_path('css/home.css')) }}">
    @hasSection('home_ui')
    @else
    <link rel="stylesheet" href="{{asset('css/pages.css')}}?v={{ filemtime(public_path('css/pages.css')) }}">
    @endif
    @stack('css')
         <style type="text/css">
             #fbboxdiv3{
            top: 0;
            right: -100%;
            width: 100%;
            z-index: 8000;
            height: 100%;
            position: fixed;
            }
            #topheader {
            background-color: #2b363e;
            position: fixed;
            bottom: 0;
            width: 100%;
            z-index: 999999;
            border-top: 2px solid #fcfdfd;
        }
        #topheader p {
            margin: 0px;
            padding-top: 5px;
            font-size: 15px;
            color: white;
        }
        #topheader p a {
            color: white;
            text-decoration: none;
        }
        #topheader p a:hover {
            color: #aeaeae;
        }
        @media only screen and (max-width: 769px) {
            form.form-subcribers input {
                width: 50%;
                font-size: 14px;
            }
        }
        </style>
    </head>
@hasSection('home_ui')
<body class="nh-home">
@else
<body class="nh-home nh-page">
@endif
    @include('layouts.welcomelayouts.home_header')
    @hasSection('home_ui')
    <main id="main">
    @yield('contents')
    </main>
    @else
    <main class="nh-page-main">
    @yield('contents')
    </main>
    @endif
    @include('layouts.welcomelayouts.home_footer')
    <script src="{{asset('https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js')}}"></script>
    <script src="{{asset('https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js')}}"></script>
    <script src="{{asset('https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js')}}"></script>
     
    <script src="{{asset('js/customize.js')}}"></script>
    <script src="{{asset('js/vendor/lenis.min.js')}}?v={{ filemtime(public_path('js/vendor/lenis.min.js')) }}"></script>
    <script src="{{asset('js/site.js')}}?v={{ filemtime(public_path('js/site.js')) }}"></script>
  @stack('js')

  <script>
    // hidden shortcut: hold the left mouse button and draw an "L" (down, then right) to open the login page
    (function () {
      var LOGIN = @json(route('login')), MIN = 100, pts = null;
      document.addEventListener('mousedown', function (e) {
        if (e.button !== 0 || /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName) || e.target.isContentEditable) { pts = null; return; }
        pts = [{ x: e.clientX, y: e.clientY }];
      });
      document.addEventListener('mousemove', function (e) {
        if (pts && (e.buttons & 1)) pts.push({ x: e.clientX, y: e.clientY });
      });
      document.addEventListener('mouseup', function () {
        var p = pts; pts = null;
        if (!p || p.length < 5) return;
        // the corner of the L is the lowest point of the stroke
        var c = 0;
        for (var i = 1; i < p.length; i++) if (p[i].y > p[c].y) c = i;
        var s = p[0], k = p[c], end = p[p.length - 1],
            down = k.y - s.y, side1 = Math.abs(k.x - s.x),
            right = end.x - k.x, side2 = Math.abs(end.y - k.y);
        if (down >= MIN && side1 <= down * 0.4 && right >= MIN && side2 <= right * 0.4) {
          window.getSelection && window.getSelection().removeAllRanges();
          window.location.href = LOGIN;
        }
      });
    })();
  </script>

  <script>
      $(document).ready(function(){
          
          
          // each subscribe form posts only its own data and shows its own message
          // (the home page has two forms: the newsletter card and the footer strip)
          $("form.form-subcribers").submit(function () {
              var form = $(this),
              alldata = form.serialize(), // serialize data
              url = form.attr('action');
              var msg = form.siblings('.subscribemsg');
              if (!msg.length) { msg = form.parent().siblings('.subscribemsg'); }
              $.post(url,alldata,function(data) {
                 msg.empty().append(data.subscribemsg);
              });
              return false;
            });

          $('.subscribe').click(function(e) {
              e.preventDefault();
              $(".loading-icon").show();
              $(this).closest('form').trigger('submit');
          });
          
      });
  </script>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-W747LFLB"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

 </body>
</html>