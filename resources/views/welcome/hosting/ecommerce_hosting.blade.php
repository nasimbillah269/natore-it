@extends('layouts.welcomelayouts.app')
@section('title')
<title>Ecommerce Hosting In Dhaka - Best Ecommerce Hosting In Bangladesh</title>
<meta name="description" content="Natore-IT Ecommerce Hosting In Dhaka, The Best Shopping Cart Performance, Ecommerce hosting is a server for e-commerce website. Best ecommerce hosting for small business. In addition to supplying ecommerce functionality, they will also provide free ecommerce hosting.">
<meta name="keywords" content="Ecommerce Hosting In Dhaka,Best E-commerce Hosting In Bangladesh,ecommerce hosting in uttara,free ecommerce hosting in bd">
<meta property="og:site_name" content="{{App\General::site()->name}}"/>
<meta property="og:title" content="Ecommerce Hosting In Dhaka - Best Ecommerce Hosting In Bangladesh">
<meta property="og:description" content="Natore-IT Ecommerce Hosting In Dhaka, The Best Shopping Cart Performance, Ecommerce hosting is a server for e-commerce website. Best ecommerce hosting for small business. In addition to supplying ecommerce functionality, they will also provide free ecommerce hosting.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('ecommerce_hosting')}}">
@endsection
@push('css')
@endpush
@section('contents')

<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
  <h1>E-Commerce Hosting</h1>
  <p><a href="{{route('index')}}">Home </a>/ E-commerce Hosting</p>
</div>
<!--Page Head End-->

 <!--Hosting package table Part Start-->
<div class="hosting-price-package-div">
  <div class="container">
    <div class="hosting-price-package-div-title">
      <h2>Web Hosting Plan Perfect For You! </h2>
    </div>
    <div class="hosting-price-package">
        <table class="table">
          <tr>
            <td width="40%"></td>
            <td width="20%" style="background: #eee;border-bottom:0;">
              <div class="starter-price">
                <p>Starter</p>
                <h2>$36.00<span>/Y</span></h2>
              </div>
            </td>
            <td width="20%" style="background: #2a363f;border-bottom:0;position: relative;">
              <span class="best-value" >best value</span>
              <div class="business-price">
                <p>Business</p>
                <h2>$59.00<span style="padding:0">/Y</span></h2>
              </div>
            </td>
            <td width="20%" style="background: #eee;border-bottom:0;">
                <div class="premium-price">
                  <p>Premium</p>
                  <h2>$118.00<span style="padding:0">/Y</span></h2>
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
                  <p>Regularly $49.00</p>
                  <a href="https://billing.natoreit.com//cart.php?a=add&pid=11" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #2a363f;border-top: 0;">
                <div class="business-boynow">
                  <p>Regularly $75.00</p>
                  <a href="https://billing.natoreit.com//cart.php?a=add&pid=3" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #eee;border-top: 0;">
                <div class="premium-boynow">
                  <p>Regularly $150.00</p>
                  <a href="https://billing.natoreit.com//cart.php?a=add&pid=4" class="btn">BUY NOW</a>
                </div>
              </td>
            </tr>
            <tr>
              <td>
               <span class="dark" style="text-align:left;">Number of Websites</span>
            </td>
              <td><span class="dark">1 Website</span></td>
              <td><span class="dark">2 Website</span></td>
              <td><span class="dark">5 Website</span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Domain Registration</span></td>
              <td><span class="light">$11.50</span></td>
              <td><span class="light">$11.50</span></td>
              <td><span class="light">$11.50</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Web Space</span>
            </td>
              <td><span class="dark">1GB SSD</span></td>
              <td><span class="dark">5 GB SSD</span></td>
              <td><span class="dark">Unlimited SSD</span></td>
            </tr>
            
             <tr>
              <td><span class="light" style="text-align:left;">Email Accounts</span></td>
              <td><span class="light">Unlimited</span></td>
              <td><span class="light">Unlimited</span></td>
              <td><span class="light">Unlimited</span></td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">MySQL Databases</span>
            </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">cPanel Control Panel</span>
            </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">LiteSpeed Server</span>
            </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">Search Engine Optimization</span>
            </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">99.9% Uptime Guarantee</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Free Setup</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Free SSL</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Node.js</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Python</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Ruby App</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Softaculous Auto Installer</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">Free Migration</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">Auto Backup</span>
            </td>
              <td><span class="dark">last 3 days</span></td>
              <td><span class="dark">last 3 days</span></td>
              <td><span class="dark">last 3 days</span></td>
            </tr>
            
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Advanced Security Features</span>
            </td>
              <td><span class="dark">Free</span></td>
              <td><span class="dark">Free</span></td>
              <td><span class="dark">Free</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Operating System</span>
            </td>
              <td><span class="dark">CloudLinux</span></td>
              <td><span class="dark">CloudLinux</span></td>
              <td><span class="dark">CloudLinux</span></td>
            </tr>
            <tr>
              <td><span class="light" style="text-align:left;">24/7/365 Support</span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="light"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
            <tr>
              <td></td>
              <td style="background: #eee;">
                <div class="starter-price-footer">
                  <h2>$36.00<span>/Y</span></h2>
                  <p>Regularly $49.00</p>
                  <a href="https://billing.natoreit.com//cart.php?a=add&pid=11" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #2a363f;">
                <div class="business-price-footer">
                  <h2>$59.00<span>/Y</span></h2>
                  <p>Regularly $75.00</p>
                  <a href="https://billing.natoreit.com//cart.php?a=add&pid=3" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #eee;">
                <div class="premium-price-footer">
                  <h2>$118.00<span>/M</span></h2>
                  <p>Regularly $150.00</p>
                  <a href="https://billing.natoreit.com//cart.php?a=add&pid=4" class="btn">BUY NOW</a>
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
      <h1>All Our plans include </h1>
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