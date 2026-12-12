@extends('layouts.welcomelayouts.app')
@section('title')
<title>{{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Offers">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('offers')}}">
@endsection
@push('css')
<style>

.package ul {
    margin: 0;
    background: white;
}
.package ul li {
    list-style: none;
}
    p.package-btn {
    padding: 10px;
    margin: 0;
}

.offer-btn:hover {
    background: white;
    color: black !important;
}

.package:hover {
    cursor: pointer;
    box-shadow: 1px 1px 4px 1px #a19f9f;
}
.offer-img img{
    width:170px;
    padding:10px;
}
@media only screen and (max-width: 600px) {
  .offer-img img{
      width:150px;
  }
}
</style>
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Offers'])

<div class="portfolio-divs">
    <div class="container">
            <h1>Offers </h1>
            <div class="container" style="background: #f3f3f3;padding-bottom: 20px;">
    <h4 style=" text-align: center;padding: 10px;"><i class="fa fa-hand-o-right" aria-hidden="true"></i> Domain Offers</h4>
    <div class="offer-img" style=" text-align: center;background:#4aa4db;color: white; ">
            <img src="{{asset('images/offer.png')}}">
               <p style="background: white;color: black;padding-top: 30px;font-size: 25px;margin: 0;">.com domain</p>
             <p style="margin-bottom: 0;background: white;color: black;padding-bottom: 30px;">$9.99/ ৮০০ ৳ only</p>
          </div>
          <div style="padding:10px; text-align: center;background:#4aa4db;  ">
             <p class="package-btn"><a href="https://billing.natoreit.com/cart.php?a=add&domain=register" class="btn offer-btn" style="color: white; text-decoration: none; border: 1px solid white;" > <i class="fa fa-shopping-cart" aria-hidden="true "></i> Order Now</a></p>
          </div>
     
          </div>
 
 <br>
 <br>

   <div class="container" style="background: #f3f3f3;padding-bottom: 20px;">
    <h4 style=" text-align: center;padding: 10px;"><i class="fa fa-hand-o-right" aria-hidden="true"></i> Hosting Offers</h4>
    <div class="offer-img" style=" text-align: center;background:#4aa4db;color: white;  ">
            <img src="{{asset('images/offer.png')}}"   >
          </div>
          <br>
      <div class="row">
      <div class="col-md-4" style="padding: 10px;" >

        <div class="package"> 
          <div style=" text-align: center;background:#4aa4db;">
            <p style="color: white;font-size: 25px;margin: 0;text-transform: uppercase; ">1 GB hosting</p>
             <p style="margin-bottom: 0;color:white;">$0.83/ ৭০ ৳ monthly</p>
          </div>
           

          <ul> 
             
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> 1 GB Hosting</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size: 14px;"></i> Unlimited Monthly Bandwidth</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size: 14px;"></i> cPanel Control Panel</li>
                 <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> Unlimited Email Account</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> Free SSL Certificate</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> Unlimited Pages</li> 
             
          </ul>
          <div style="text-align: center;background:#4aa4db;  ">
             <p class="package-btn"><a href="https://billing.natoreit.com/cart.php?a=add&pid=1" class="btn offer-btn" style="color: white; text-decoration: none; border: 1px solid white;" > <i class="fa fa-shopping-cart" aria-hidden="true "></i> Order Now</a></p>
          </div>
           

      </div>
       
    </div>
    <div class="col-md-4"style="padding: 10px;" >
        <div class="package"> 
          <div style=" text-align: center;background:#4aa4db;color: white;  ">
            <p style="color: white;font-size: 25px;margin: 0;text-transform: uppercase; " >5 GB hosting</p>
             <p style="margin-bottom: 0;color: white;">$0.83/ ৭০ ৳ monthly</p>
          </div>
           <ul>
           <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> 2 GB Cloud Hosting</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> Free SSL Certificate</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i> 20 GB Monthly Bandwidth</li>
                 <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i> 20 Email account</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i> Unlimited Sub Domain</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i> cPanel Control Panel</li> 
            
              
          </ul>
        <div style=" text-align: center;background:#4aa4db;color: white;  ">
             <p class="package-btn"><a href="https://billing.natoreit.com/cart.php?a=add&pid=2" class="btn offer-btn" style="color: white; text-decoration: none;border: 1px solid white;"  ><i class="fa fa-shopping-cart" aria-hidden="true"></i> Order Now</a></p>
          </div>
          
      </div>
       
    </div>
    <div class="col-md-4"style="padding: 10px;" >
        <div class="package"> 
          <div style="text-align: center;background:#4aa4db;color: white;  ">
            <p style="color: white;font-size: 25px;margin: 0;text-transform: uppercase; "> Unlimited hosting</p>
             <p style="margin-bottom: 0;color: white;">$0.83/ ৭০ ৳ monthly</p>
          </div>
          <ul>
          <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  Unlimited Space</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  Free SSL Certificate</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> Unlimited Bandwidth</li>
                 <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> Unlimited Emails</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> cPanel Control Panel</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> Unlimited Sub Domain</li> 
            
            
          </ul>
           <div style=" text-align: center;background:#4aa4db;color: white;  ">
             <p class="package-btn"><a href="https://billing.natoreit.com/cart.php?a=add&pid=3"class="btn offer-btn"style="color: white; text-decoration: none;border: 1px solid white;" > <i class="fa fa-shopping-cart" aria-hidden="true"></i> Order Now</a></p>
          </div>
          
      </div>
       
    </div>
    
       
    </div>
    
    </div>
    <br>
    <br>
 
  <div class="container" style="background: #f3f3f3;padding-bottom: 20px;">
    <h4 style=" text-align: center;padding: 10px;"><i class="fa fa-hand-o-right" aria-hidden="true"></i> Reseller Hosting Offers</h4>
         <div class="offer-img"  style=" text-align: center;background:#4aa4db;color: white;  ">
            <img src="{{asset('images/offer.png')}}"  >
          </div>
          <br>

      <div class="row">
      <div class="col-md-4"style="padding: 10px;" >

        <div class="package"> 
          <div style=" text-align: center;background:#4aa4db;color: white;  ">
            <p style="color: white;font-size: 25px;margin: 0;text-transform: uppercase; " >25 GB Reseller Hosting</p>
             <p style="margin-bottom: 0;color: white;">$5.00/ ৪২২ ৳ monthly</p>
          </div>


          <ul> 
             
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> 20 cPanel Accounts</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size: 14px;"></i> 25 GB Disk Space</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size: 14px;"></i> Bandwidth: Unlimited</li>
                 <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> Processor: Intel® Core™ i7</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> CPU: 8 CORE</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba; font-size: 14px;"></i> SSL Certificate</li> 
             
          </ul>
           <div style=" text-align: center;background:#4aa4db;color: white;  ">
             <p class="package-btn"><a href="https://billing.natoreit.com/cart.php?a=add&pid=7" class="btn offer-btn" style="color: white; text-decoration: none;border: 1px solid white;"  ><i class="fa fa-shopping-cart" aria-hidden="true"></i> Order Now</a></p>
          </div>
      </div>
       
    </div>
    <div class="col-md-4"style="padding: 10px;" >
        <div class="package"> 
          <div style=" text-align: center;background:#4aa4db;color: white;  ">
            <p style="color: white;font-size: 25px;margin: 0;text-transform: uppercase; " >60 GB Reseller Hosting</p>
             <p style="margin-bottom: 0;color: white;">$6.00/ ৫০৭ ৳ monthly</p>
          </div>
           <ul>
           <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  100 cPanel Accounts</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  60 GB Disk Space</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i>  Bandwidth: Unlimited</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i>  Processor: Intel® Core™ i7</li>
                 <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i> CPU: 8 CORE</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true"style="color: #3979ba;font-size : 14px;"></i> SSL Certificate</li>
             
            
              
          </ul>
          <div style=" text-align: center;background:#4aa4db;color: white;  ">
             <p class="package-btn"><a href="https://billing.natoreit.com/cart.php?a=add&pid=9" class="btn offer-btn" style="color: white; text-decoration: none;border: 1px solid white;"  ><i class="fa fa-shopping-cart" aria-hidden="true"></i> Order Now</a></p>
          </div>
          
      </div>
       
    </div>
    <div class="col-md-4"style="padding: 10px;" >
        <div class="package"> 
          <div style=" text-align: center;background:#4aa4db; ">
            <p style="color: white;font-size: 23px;margin: 0;text-transform: uppercase; " >Unlimited Reseller Hosting</p>
             <p style="margin-bottom: 0;color: white;">$10/ ৮৪৫ ৳ monthly</p>
          </div>
          <ul>
          <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  Unlimited cPanel Accounts</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  Unlimited Disk Space</li>
               <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i> Bandwidth: Unlimited</li>
                 <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>Processor: Intel® Core™ i7</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  CPU: 8 CORE</li>
              <li><i class="fa fa-arrow-circle-right" aria-hidden="true" style="color: #3979ba;font-size : 14px;"></i>  SSL Certificate</li> 
          
            
          </ul>
          <div style=" text-align: center;background:#4aa4db;  ">
             <p class="package-btn" style="color: #fbfdff;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=6" class="btn offer-btn" style="color: white; text-decoration: none;border: 1px solid white;"  ><i class="fa fa-shopping-cart" aria-hidden="true"></i> Order Now</a></p>
          </div>
      </div>
       
    </div>
    
       
    </div>
    
    </div>
    
    </div>
</div>
 
@endsection
@push('js')
@endpush