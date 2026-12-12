@extends('layouts.welcomelayouts.app')
@section('title')
<title>Refund Policy - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Refund Policy - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('refund_policy')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Refund Policy'])

<div class="domain-divs">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div>
                   <p><strong>Domain:</strong></p>
                   <p>No refound Option.</p>
                   <p><strong>Hosting:</strong></p>
                   <p>if you faced any ethical problems for our hosting, you can inform us within 7 days after purchase</p>
                </div>
            </div>

        </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush