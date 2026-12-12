@extends('layouts.welcomelayouts.app')
@section('title')
<title>Contact Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Contact Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('contact_us')}}">
@endsection
@push('css')
<style>
    .our-teams-image {
    text-align: center;
    }
    .our-teams-image img {
    border: 2px dotted #2691d3;
    padding: 5px;
        display: block;
    width: 100%;
    }
    
    .our-teams-details h2 {
    border-bottom: 2px dotted #2591d2;
    }
    
</style>
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Our Team'])


<div class="contact-divs">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="our-teams-image">
                    @if(!$user->image ==NULL)
                    <img src="{{asset('images/users/'.$user->image)}}" alt="{{$user->name}}">
                    @else
                    <img src="{{asset('images/users/profile.jpg')}}" alt="{{$user->name}}">
                    @endif

                </div>
            </div>
            <div class="col-md-8">
                <div class="our-teams-details">
                    <h2>{{$user->name}}</h2>
                    <h6>{!! $user->designation !!}</h6>
                    <p>{!!$user->about!!}</p>
                </div>
            </div>
            
        </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush