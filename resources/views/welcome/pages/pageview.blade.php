@extends('layouts.welcomelayouts.app')
@section('title')
<title>{{$page->name}} - {{App\general::latest()->first()->name}} | {{App\general::latest()->first()->subtitle}}</title>
@endsection
@section('SEO')
<meta name="description" content="{!!App\general::latest()->first()->meta_dsc!!}">
<meta name="keywords" content="{{App\general::latest()->first()->meta_key}}">
<meta property="og:title" content="{{$page->name}} - {{App\general::latest()->first()->name}}">
<meta property="og:description" content="{!!App\general::latest()->first()->meta_dsc!!}">
<meta property="og:image" content="{!!App\general::latest()->first()->meta_dsc!!}">
<meta property="og:url" content="{{route('index')}}">
@endsection
@push('css')
<style>
    .iconmarsk i{
    color: #000000;
    border: 1px solid #000000;
    height: 47px;
    width: 50px;
    text-align: center;
    line-height: 46px;
    border-radius: 4px;
    font-size: 25px;
    }
</style>
@endpush
@section('contents')
 @if(!$page->banner==null)
 <!-- Banner Start -->
 <section class="banner-area know-us-page about-us-page" style="background-image: url({{asset('images/'.$page->banner)}})">
     <div class="container">
         <div class="row">
             <div class="col-sm-12">
                 
             </div>
         </div>
     </div>
 </section>
 <!-- Banner End -->
 @endif
 @if($page->id==2)
  <!-- Contact Us Area Start -->
 <section class="contact-us-area text-center section-padding">
     <div class="container">
         <div class="row">
             <div class="col-sm-6">
                 <h3>For query</h3>
                 @if (Session::has('mailsend'))
                    <div class="alert alert-success">
                       <p>{{Session::get('mailsend') }}</p>
                    </div>
                @endif
                 <div class="col-sm-12 text-center">
                     <span class="text-success" id="after_success_send_mail" style="padding-bottom: 20px;display: block;"></span>
                 </div>
                 <form action="{{route('notifymail')}}" method="post" id="contact_mail_frm">
                    @csrf
                    <div class="form-group col-sm-6" style="padding: 0;">
                         <input type="text" name="name" class="form-control" id="contact_name" placeholder="Name" />
                         <span class="text-danger error-contact_name"></span>
                     </div>
                     <div class="form-group col-sm-6">
                         <input type="text" name="phone" class="form-control" id="contact_phone" placeholder="Phone" />
                         <span class="text-danger error-contact_phone"></span>
                     </div>
                     <div class="form-group col-sm-6" style="padding: 0;">
                         <input type="email" name="email" class="form-control" id="contact_email" placeholder="Email" />
                         <span class="text-danger error-contact_email"></span>
                     </div>
                     <div class="form-group col-sm-6">
                         <input type="text" name="subject" class="form-control" id="contact_subject" placeholder="Subject" />
                         <span class="text-danger error-contact_subject"></span>
                     </div>
                     <div class="form-group col-sm-12" style="padding: 0;">
                         <textarea name="msg" placeholder="Type your Message" id="contact_msg"></textarea>
                         <span class="text-danger error-contact_msg"></span>
                     </div>
                     <span class="text-danger" id="google_recaptcha_error" style="padding-bottom: 20px;display: block;"></span>
                     <div class="col-sm-12 text-center">
                         <div class="g-recaptcha" data-sitekey="6LcgaVgUAAAAAONIksQOrtTfWjgbRmuWHtEvbhHB"></div>
                     </div>
                     <div class="form-group col-sm-12" style="padding: 0;">
                         <div class="know-more-button" style="text-align: left;">
                             <button class="button" type="submit" name="submit"><span>Send  </span></button>
                         </div>
                     </div>
                 </form>
                 <!--Contact Form End-->
             </div>
             <div class="col-sm-6 padding-zero">
                 
                 <div class="address-part-area">
                      <h3 style="text-align:left;">Our Contact</h3>
                     <div class="row" style="padding: 10px;margin: 0;">
                         <div class="col-xs-2 iconmarsk" style="text-align: left;">
                             
                             <i class="fa fa-map-marker" style></i>
                         </div>
                         <div class="col-xs-10" style="text-align: left;">
                            {!!App\general::first()->footer_address!!}
                         </div>
                     </div>
                     <div class="row" style="padding: 10px;margin: 0;">
                         <div class="col-xs-2 iconmarsk" style="text-align: left;">
                             <i class="fa fa-phone"></i>
                             
                         </div>
                         <div class="col-xs-10" style="text-align: left;">
                            <a href="tel:{{App\general::first()->mobile}}">{{App\general::first()->mobile}}</a>
                         </div>
                     </div>
                     <div class="row" style="padding: 10px;margin: 0;">
                         <div class="col-xs-2 iconmarsk" style="text-align: left;">
                             <i class="fa fa-envelope-o"></i>
                         </div>
                         <div class="col-xs-10" style="text-align: left;">
                            <a href="mailto:{{App\general::first()->email}}">{{App\general::first()->email}}</a>
                         </div>
                     </div>
                 </div>
             </div>
             <div class="col-sm-12">
                 <!--Google Map Start-->
                 <div class="map-area">
                     <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d233668.38703692693!2d90.27923991057244!3d23.780573258035957!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2sDhaka!5e0!3m2!1sen!2sbd!4v1596007464125!5m2!1sen!2sbd" width="100%" height="500" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                 </div>
             </div>
         </div>
     </div>
 </section>
 <!-- Contact Us Area End -->
 @else
<div class="page-details" style="margin-bottom: 50px;">
    <div class="container">
        <div>
            <h2 class="section-title white-title text-center">{{$page->name}}</h2>
                 <div class="company-overview-content">
                 	{!!$page->description!!}
                 </div>
        </div>
    </div>
</div>
@endif


 
@endsection
@push('js')
@endpush