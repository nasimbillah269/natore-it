@extends('layouts.welcomelayouts.app')
@section('title')
<title>Not Found - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
@endsection
@section('SEO')
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="{{App\General::site()->name}}">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:url" content="{{route('index')}}">
@endsection
@push('css')
@endpush
@section('contents')

<section class="nh-404">
    <div class="nh-404-card">
        <img src="{{asset('images/'.App\General::site()->logo)}}" alt="{{App\General::site()->name}}">
        <div class="nh-404-code">404</div>
        <h3>Opps! NOT FUND PAGE</h3>
        <a href="{{route('index')}}" class="btn btn-success"><i class="fa fa-home"></i> Back Home</a>
    </div>
</section>

@endsection
@push('js')
@endpush