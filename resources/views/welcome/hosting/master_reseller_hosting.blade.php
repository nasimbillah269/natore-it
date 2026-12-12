@extends('layouts.welcomelayouts.app')
@section('title')
<title>Master reseller hosting in Dhaka - Natore-IT Master Reseller</title>
<meta name="description" content="Master reseller hosting in Dhaka, Natore-IT is a best master reseller Hosting provider company in dhaka bangladesh. We provide unlimited master reseller hosting. Natore-IT provide cheap master reseller hosting with whm.">
<meta name="keywords" content="Master reseller hosting in Dhaka,cheap master reseller hosting with whm,Master Reseller Hosting,Master reseller hosting in uttara,Master reseller hosting in bd">
<meta property="og:title" content="Master reseller hosting in Dhaka - Natore-IT Master Reseller">
<meta property="og:description" content="Master reseller hosting in Dhaka, Natore-IT is a best master reseller Hosting provider company in dhaka bangladesh. We provide unlimited master reseller hosting. Natore-IT provide cheap master reseller hosting with whm.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('master_reseller_hosting')}}">
@endsection
@push('css')
@endpush
@section('contents')

<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
  <h1>Master Reseller Hosting</h1>
  <p><a href="{{route('index')}}">Home </a>/ Master Reseller Hosting</p>
</div>
<!--Page Head End-->

 <!--Hosting package table Part Start-->
<div class="hosting-price-package-div">
  <div class="container">
    <div class="hosting-price-package-div-title">
      <h2>Master Reseller Hosting Plan Perfect For You! </h2>
    </div>
    <div class="hosting-price-package">
        <table class="table">
          <tr>
            <td width="40%"></td>
            <td width="20%" style="background: #eee;border-bottom:0;">
              <div class="starter-price">
                <p>Starter</p>
                <h2>$15.00<span>/M</span></h2>
              </div>
            </td>
            <td width="20%" style="background: #2a363f;border-bottom:0;position: relative;">
              <span class="best-value" >best value</span>
              <div class="business-price">
                <p>Business</p>
                <h2>$22.00<span style="padding:0">/M</span></h2>
              </div>
            </td>
            <td width="20%" style="background: #eee;border-bottom:0;">
                <div class="premium-price">
                  <p>Premium</p>
                  <h2>$26.00<span style="padding:0">/M</span></h2>
                </div>
            </td>
          </tr>
            <tr>
              <td>
                <div class="fetured-text">
                  <p>All Shared Hosting Features</p>
                  <h4>Choose Perfect Plan</h4>
                </div>
              </td>
              <td style="background: #eee;border-top: 0;">
                <div class="starter-boynow">
                  <p>Regularly $25.00</p>
                  <a href="https://billing.natoreit.com/cart.php?a=add&pid=30" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #2a363f;border-top: 0;">
                <div class="business-boynow">
                  <p>Regularly $35.00</p>
                  <a href="https://billing.natoreit.com/cart.php?a=add&pid=29" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #eee;border-top: 0;">
                <div class="premium-boynow">
                  <p>Regularly $50.00</p>
                  <a href="https://billing.natoreit.com/cart.php?a=add&pid=28" class="btn">BUY NOW</a>
                </div>
              </td>
            </tr>
            <tr>
              <td>
               <span class="dark" style="text-align:left;">WHM/Reseller Accounts</span>
            </td>
              <td><span class="dark">5</span></td>
              <td><span class="dark">15</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
             <tr>
              <td>
               <span class="dark" style="text-align:left;">cPanel Accounts Supported</span>
            </td>
              <td><span class="dark">100</span></td>
              <td><span class="dark">150</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
            <tr>
              <td>
               <span class="dark" style="text-align:left;">Disk Space</span>
            </td>
              <td><span class="dark">50 GB SSD</span></td>
              <td><span class="dark">100 GB SSD</span></td>
              <td><span class="dark">Unlimited SSD</span></td>
            </tr>
            <tr>
              <td>
               <span class="dark" style="text-align:left;">Bandwidth</span>
            </td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Free SSL</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">MySQL Databases</span>
            </td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">Processor</span>
            </td>
              <td><span class="dark">INTEL ® CORE™ I9™</span></td>
              <td><span class="dark">INTEL ® CORE™ I9™</span></td>
              <td><span class="dark">INTEL ® CORE™ I9™</span></td>
            </tr>
            
             <tr>
              <td><span class="light" style="text-align:left;">CPU</span></td>
              <td><span class="light">32 CORE</span></td>
              <td><span class="light">32 CORE</span></td>
              <td><span class="light">32 CORE</span></td>
            </tr>
              <tr>
              <td><span class="light" style="text-align:left;">99.9% Uptime Guarantee</span></td>
                <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
                <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
                 <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">Addon / Parked / Sub Domains</span>
            </td>
               <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
             <tr>
              <td>
              <span class="light" style="text-align:left;">Spam Assassin</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
             <tr>
              <td>
              <span class="light" style="text-align:left;">Mailing Lists</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Auto Responder</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">E-mail Alias</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            
            <tr>
              <td><span class="light" style="text-align:left;">Webmail</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
           <tr>
              <td>
              <span class="light" style="text-align:left;">POP3 Accounts</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Attracta SEO Tools Ready</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Cloudflare Ready</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Mod_Security Protection</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">SSL Certificate</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Ruby On Rails</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">FFMPEG</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Softaculous</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">DNS Zone Editor</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Free Setup</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">SMTP and IMAP Support</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Addon / Parked / Sub Domains</span>
            </td>
               <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Private Nameserver</span>
            </td>
             <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Domain Reseller Account</span>
            </td>
              <td><span class="dark">INCLUDED</span></td>
              <td><span class="dark">INCLUDED</span></td>
              <td><span class="dark">INCLUDED</span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Firewall</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">imunify360</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="light" style="text-align:left;">Network Uptime</span>
            </td>
              <td><span class="light">99.9%</span></td>
              <td><span class="light">99.9%</span></td>
              <td><span class="light">99.9%</span></td>
            </tr>
             <tr>
              <td>
              <span class="light" style="text-align:left;">24/7/365 Support</span>
            </td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
            <tr>
              <td></td>
              <td style="background: #eee;">
                <div class="starter-price-footer">
                  <h2>$15.00<span>/M</span></h2>
                  <p>Regularly $24.00</p>
                  <a href="https://billing.natoreit.com/cart.php?a=add&pid=30" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #2a363f;">
                <div class="business-price-footer">
                  <h2>$22.00<span>/M</span></h2>
                  <p>Regularly $35.00</p>
                  <a href="https://billing.natoreit.com/cart.php?a=add&pid=29" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #eee;">
                <div class="premium-price-footer">
                  <h2>$26.00<span>/M</span></h2>
                  <p>Regularly $50.00</p>
                  <a href="https://billing.natoreit.com/cart.php?a=add&pid=28" class="btn">BUY NOW</a>
                </div>
              </td>
            </tr>
        </table>
    </div>
  </div>
</div>

 <!--Hosting package table Part End-->

 <!--Hosting include Part End-->

<div class="include-section">
    <div class="container">
      <h1>Our Master Reseller Hosting Plans All Include </h1>
      <p>The two main items you look for when buy hosting is web space and bandwidth. Website is the amount of space on your hosting server to host your website. Bandwidth is the amount of bytes obtainable to transfer web pages from your site to visitors when they come to your site on a monthly base. Text and images on a website consume power or bandwidth on the web. Both web space and bandwidth price money.</p>
      <p>The data that is carried almost the web is by network lines and these have a limited capacity. The quantity of data that can be removed at any given point in time is limited. Similarly, the physical size of the hard drive of a web server is what fix the amount of space of the hard drive. This space is also justly limited <a href="https://natoreit.com/master-reseller-hosting-in-bangladesh" target="_blank">master reseller hosting in Bangladesh.</a></p>
      <div class="row inslude-section-div">
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-user-secret"></i>Firewall & DDoS Protection</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-database"></i>Unlimited Database</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-wordpress"></i>1-click install apps</h4>
          </div>
          </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-rocket"></i>99.9% Uptime Guarantee</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-coffee"></i>easy-to-use control panel</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-search-plus"></i>Attracta SEO Tools</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-envelope"></i> Email Accounts</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-paper-plane-o"></i>Transfer Website & Domain</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-envelope"></i> Lifetime Support</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-headphones"></i>24/7/365 Support</h4>
          </div>
        </div>

      </div>
    </div>
</div>

 <!--Hosting include Part End-->
 
@endsection
@push('js')
@endpush