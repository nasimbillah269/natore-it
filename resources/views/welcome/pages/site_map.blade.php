@extends('layouts.welcomelayouts.app')
@section('title')
<title>Site Map - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Site Map">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('site_map')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Site Map'])

<div class="term-of-service" style="padding: 100px 0px;text-align: justify;">
  	<div class="container">
  		<div>
  		    <h2>Site Map</h2>
  		    <ul>
  		        <li><a href="">HOME</a>    </li>
  		          <li><a href="#">HOSTING</a>
  		          <ul>
  		              <li> <a href="{{route('shared_hosting')}}">Share Hosting</a></li>
  		              <li><a href="{{route('wordpress_hosting')}}">WordPress Hosting</a></li>
  		              <li><a href="{{route('ecommerce_hosting')}}">E-commerce Hosting</a></li>
  		              <li> <a href="{{route('reseller_hosting')}}">Reseller Hosting</a></li>
  		              <li><a href="{{route('master_reseller_hosting')}}">Master Reseller Hosting</a></li>
  		              <li><a href="{{route('alpha_master_reseller_hosting')}}">Alpha Master Reseller</a></li>
  		          </ul>
  		          </li>
  		        <li><a href="{{route('web_design')}}">WEB DESIGN</a></li>
              <li><a href="{{route('ssl')}}">SSL</a></li>
              <li><a href="{{route('domain')}}">DOMAIN</a></li>
              <li><a href="{{route('seo')}}">SEO</a></li>
              <li><a href="{{route('about_us')}}">ABOUT</a></li>
              <li><a href="{{route('portfolio')}}">PORTFOLIO</a></li>
              <li><a href="{{route('blog')}}">BLOG</a></li>
              <li><a href="{{route('customer_opinion')}}">REVIEW</a></li>
              <li><a href="{{route('contact_us')}}">CONTACT</a></li>
  		    </ul>

  		</div>
  		
  	</div>
  </div>
 
@endsection
@push('js')
@endpush