@extends('layouts.welcomelayouts.app')
@section('title')
<title>Natore-IT Is Best VPS Service Provider In BD - VPS Service In Dhaka</title>
<meta name="description" content="VPS Service In Dhaka. Natore-IT Is Best VPS Service Provider In BD. we have local vps services & affordable vps optimisation services.Natore-IT was founded on 2015.">
<meta name="keywords" content="Best VPS Service Provider In BD,VPS Service In Dhaka,vps service in uttara,top vps service company in bd">
<meta property="og:title" content="Natore-IT Is Best VPS Service Provider In BD - VPS Service In Dhaka">
<meta property="og:description" content="VPS Service In Dhaka. Natore-IT Is Best VPS Service Provider In BD. we have local vps services & affordable vps optimisation services.Natore-IT was founded on 2015.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('vps')}}">
@endsection
@push('css')
@endpush
@section('contents')
<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
  <h1>VPS - NATORE-IT</h1>
  <p><a href="{{route('index')}}">Home </a>/ vps Natore-IT</p>
</div>
<!--Page Head End-->


  <!--SEO package part start-->

<div class="hosting-price-package-div">
  <div class="container">
    <div class="hosting-price-package-div-title">
      <h2>VPS HOSTING PLAN PERFECT FOR YOU! </h2>
    </div>
    <div class="hosting-price-package">
        <table class="table">
          <tr>
            <td width="28%"></td>
            <td width="18%" style="background: #eee;border-bottom:0;">
              <div class="starter-price">
                <p>Starter</p>
                <h2>$60.00<span>/M</span></h2>
              </div>
            </td>
            <td width="18%" style="background: #2a363f;border-bottom:0;position: relative;">
              <span class="best-value" >best value</span>
              <div class="business-price">
                <p>Business</p>
                <h2>$76.00<span style="padding: 0;">/M</span></h2>
              </div>
            </td>
            <td width="18%" style="background: #eee;border-bottom:0;">
                <div class="premium-price">
                  <p>Premium</p>
                  <h2>$95.00<span style="padding: 0;">/M</span></h2>
                </div>
            </td>
             <td width="18%" style="background: #eee;border-bottom:0;">
                <div class="premium-price">
                  <p>Premium</p>
                  <h2>$117.00<span style="padding: 0;">/M</span></h2>
                </div>
            </td>
          </tr>
            <tr>
              <td>
                <div class="fetured-text">
                  <p>VPS All Features</p>
                  <h4>Choose Your Plan</h4>
                </div>
              </td>
              <td style="background: #eee;border-top: 0;">
                <div class="starter-boynow">
                  <p>Regularly $100.00</p>
                  <a href="#" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #2a363f;border-top: 0;">
                <div class="business-boynow">
                  <p>Regularly $125.00</p>
                  <a href="#" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #eee;border-top: 0;">
                <div class="premium-boynow">
                  <p>Regularly $150.00</p>
                  <a href="#" class="btn">BUY NOW</a>
                </div>
              </td>
              <td style="background: #eee;border-top: 0;">
                <div class="premium-boynow">
                  <p>Regularly $200.00</p>
                  <a href="#" class="btn">BUY NOW</a>
                </div>
              </td>
            </tr>
             <tr>
              <td>
              <span class="dark" style="text-align:left;">CPU</span>
            </td>
              <td><span class="dark">4 Cores</span></td>
              <td><span class="dark">6 Cores</span></td>
              <td><span class="dark">8 Cores</span></td>
              <td><span class="dark">10 Cores</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">RAM</span>
            </td>
              <td><span class="dark">8 GB</span></td>
              <td><span class="dark">16 GB</span></td>
              <td><span class="dark">30 GB</span></td>
              <td><span class="dark">60 GB</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">SSD</span>
            </td>
              <td><span class="dark">200 GB</span></td>
              <td><span class="dark">400 GB</span></td>
              <td><span class="dark">800 GB</span></td>
              <td><span class="dark">1.6 TB</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Port</span>
            </td>
              <td><span class="dark">200 Mbit/s</span></td>
              <td><span class="dark">400 Mbit/s</span></td>
              <td><span class="dark">600 Mbit/s</span></td>
              <td><span class="dark">1 Gbit/s</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Snapshot</span>
            </td>
              <td><span class="dark">1</span></td>
              <td><span class="dark">2</span></td>
              <td><span class="dark">3</span></td>
              <td><span class="dark">4</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Traffic (100 Mbit/s)</span>
            </td>
              <td><span class="dark">32 TB</span></td>
              <td><span class="dark">32 TB</span></td>
              <td><span class="dark">32 TB</span></td>
              <td><span class="dark">32 TB</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Incoming Traffic</span>
              </td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
              <td><span class="dark">Unlimited</span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">cPanel/WHM</span>
              </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">liteSpeed</span>
              </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">Imunify360</span>
              </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">jetpack backup</span>
              </td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
              <td><span class="dark"><i class="fa fa-check" aria-hidden="true"></i></span></td>
            </tr>
            <tr>
              <td>
              <span class="dark" style="text-align:left;">backup storage</span>
              </td>
              <td><span class="dark">1 TB</span></td>
              <td><span class="dark">1 TB</span></td>
              <td><span class="dark">1 TB</span></td>
              <td><span class="dark">1 TB</span></td>
            </tr>
            
            
        </table>
    </div>
  </div>
</div>

<!--SEO package part End-->

 <!--SEO include Part End-->

<div class="include-section">
    <div class="container">
      <h1>All Our plans include </h1>
      <div class="row inslude-section-div">
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-google"></i>Google</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-facebook"></i>Facebook page</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-twitter"></i>Twitter</h4>
          </div>
          </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-youtube"></i>Youtube Channel</h4>
          </div>
        </div>
        <div class="colm5">
          <div class="inslude-section-text">
          <h4><i class="fa fa-yahoo"></i>yahoo</h4>
          </div>
        </div>


      </div>
    </div>
</div>

 <!--SEO include Part End-->

 
@endsection
@push('js')
@endpush