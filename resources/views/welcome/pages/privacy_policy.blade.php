@extends('layouts.welcomelayouts.app')
@section('title')
<title>Privacy Policy - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="Privacy Policy, {!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="Privacy Policy, {{App\General::site()->meta_key}}">
<meta property="og:title" content="Privacy Policy - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="Privacy Policy, {!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('privacy_policy')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Privacy Policy'])

<div class="domain-divs">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div>
                   <p><strong>Privacy Policy:</strong></p>
                   <p>No refound Option.</p>
                   <p><strong>Domain:</strong></p>
                   <p>if you faced any ethical problems for our hosting.you can inform us within 7 days after purchase</p>
                </div>
            </div>

        </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush