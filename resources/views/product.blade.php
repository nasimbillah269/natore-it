@extends('layouts.welcomelayouts.app')
@section('title')
<title>{{App\general::latest()->first()->name}} | {{App\general::latest()->first()->subtitle}}</title>
@endsection
@section('SEO')
<meta name="description" content="{!!App\general::latest()->first()->meta_dsc!!}">
<meta name="keywords" content="{{App\general::latest()->first()->meta_key}}">
<meta property="og:title" content="{{App\general::latest()->first()->name}}">
<meta property="og:description" content="{!!App\general::latest()->first()->meta_dsc!!}">
<meta property="og:image" content="{!!App\general::latest()->first()->meta_dsc!!}">
<meta property="og:url" content="{{route('index')}}">
@endsection
@push('css')
<style type="text/css">
    .products-texts {
    text-align: left;
    }
</style>
@endpush
@section('contents')
@if(!$service->banner==null)
 <!-- Banner Start -->
 <section class="banner-area know-us-page achievement-banner-area" style="background-image: url({{asset('images/'.$service->banner)}});">
     <div class="container">
         <div class="row">
             <div class="col-sm-12">
                 
             </div>
         </div>
     </div>
 </section>
 <!-- Banner End -->
@endif
<!-- Achievement Area Start -->
 <section class="achievement-area text-center section-padding">
     <div class="container">
            <h2 class="section-title white-title text-center" style="color: #098843;">{{$service->name}}</h2>
         <div class="row">
             <div class="col-md-6">
                <div class="products-texts">
                    {!!$service->description!!}
                </div>
             </div>
             <div class="col-md-6">
                @if(!$service->image==null)
                <div class="productimg">
                    <img src="{{asset('images/'.$service->image)}}">
                </div>
                @endif
             </div>
         </div>
     </div>
 </section>
 <!-- Achievement Area End -->
 <div class="product-gallery">
     <div class="container">
        <h2 style="text-align: center;margin-bottom: 10px;">Gallery</h2>
        <div class="row">
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
               <img src="{{asset('images/CCI-Web-Product-6.png')}}">
            </div>
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
               <img src="{{asset('images/CCI-Web-Product-6.png')}}">
            </div>
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
               <img src="{{asset('images/CCI-Web-Product-6.png')}}">
            </div>
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
               <img src="{{asset('images/CCI-Web-Product-6.png')}}">
            </div>
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
               <img src="{{asset('images/CCI-Web-Product-6.png')}}">
            </div>
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
               <img src="{{asset('images/CCI-Web-Product-6.png')}}">
            </div>

        </div>
     </div>
 </div>

@include('fetured')

@endsection
@push('js')
@endpush