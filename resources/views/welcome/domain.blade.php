@extends('layouts.welcomelayouts.app')
@section('title')
<title>Domain Registration In Dhaka - Cheap Domain Registration In BD</title>
<meta name="description" content="Domain Registration In Dhaka, we provide cheap price domain registration in dhaka aslo provide web design,seo,all type hosting,Grapics,Apps development service in bangladesh.">
<meta name="keywords" content="Domain Registration In Dhaka,Cheap Domain Registration In BD,Domain Registration Company in uttara,domain provider in Uttara, domain registration service provider Dhaka, domain registration service provider Dhaka">
<meta property="og:title" content="Domain Registration In Dhaka - Cheap Domain Registration In BD">
<meta property="og:description" content="Domain Registration In Dhaka, we provide cheap price domain registration in dhaka aslo provide web design,seo,all type hosting,Grapics,Apps development service in bangladesh.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('domain')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Domain Registration'])

<div class="domain-divs">
    <div class="container">
        <div class="row">
            <div class="col-md-3">
                <div class="domain-btns">
                    <a href="http://nitbd.supersite2.myorderbox.com/login.php" class="btn">Domain Registration Sign-Up</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="domain-btns">
                    <a href="http://nitbd.myorderbox.com/customer" class="btn">Customer Control Panel Login</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="domain-btns">
                    <a href="https://nitbd.partnersite.myorderbox.com/reseller.php?action=show_signupform" class="btn">Domain Reseller Sign-up</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="domain-btns">
                    <a href="https://nitbd.myorderbox.com/reseller" class="btn">Domain Reseller login</a>
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4">
                <img src="{{asset('images/media/1607402693.5fcf04c5702aa.png')}}" width="100%" alt="Domain registration & and Domain Reseller signup / login">
            </div>
            <div class="col-md-8">
                <h1 style="color: #2391d1;font-size: 30px;font-weight: bold;">Domain registration:</h1>
                <p>Choose Your Domain Name As Per Your Business Requirements & Take Your Business Online.  The perfect domain name attracts visitors. Find popular top-level domains at undecided price. Start Your Website with Natore-IT Today!</p>
                <h1 style="color: #2391d1;font-size: 30px;font-weight: bold;">Domain Reseller:</h1>
                <p>A Domain Reseller is a company or person  that purchases domains from a domain registrar or another domain reseller for the benefit of their clients.</p>
            </div>
        </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush