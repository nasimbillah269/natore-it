@extends('layouts.welcomelayouts.app')
@section('title')
<title>Demo Hosting - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="Demo Hosting {!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="Demo Hosting {{App\General::site()->meta_key}}">
<meta property="og:title" content="Demo Hosting - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="Demo Hosting {!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('demo_hosting')}}">
@endsection
@push('css')
<style>

</style>
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Demo Hosting'])

<div class="domain-divs">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 style="background: #2a363f;padding: 5px 10px;text-transform: uppercase;font-weight: bold;color: #fff !important;font-size: 30px;">Our Demo Hosting</h2>
                
                <div style="background: #f5f5f5;color: #666;font-size: 14px;margin: 20px 0;overflow: auto;padding: 20px;font-family: monospace;border: 1px solid #dfdada;">
                
                   <a href="https://ssdcloud.hostarchives.com:2083/" target="_blank">
                       https://ssdcloud.hostarchives.com:2083/
                    </a>
                   <span><br>UserName: demo<br>PassWord: h0U{0qfejCHh</span>
                </div>
                
                <h3 style="color: #2a363f;">Trust your site to the world’s #1 web host.</h3>
                
                <ul>
                    <li>Expert hosting support available 24/7/365</li>
                    <li>Superior performance and load times</li>
                    <li>Guaranteed 99.9% up-time</li>
                </ul>
            </div>
        </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush