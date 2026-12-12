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
    @media only screen and (max-width: 767px) {
     .productname {
    padding: 1px;
    bottom: 38%;
    margin: 0;
    width: 86%;
    left: 10px;
    }

    .productdiv span {
    font-size: 15px;
    padding: 0;
    line-height: 18px;
    }

}

</style>
@endpush
@section('contents')
<div class="page-details" style="margin-bottom: 50px;">
    <div class="container">
        <div>
            
            <div class="our-products">
    <h2>{{$ctg->name}}</h2>
    <div class="container">
        <div class="row">
            @foreach($products as $product)
            <div class="col-xs-6 col-md-4" style="padding: 10px;">
                <div class="productdiv">
                    <a href="{{route('service',$product->slug)}}">
                    <img src="{{asset('images/'.$product->image)}}" style="padding: 10px;">
                    <div class="productname">
                        <span>{{$product->name}}</span> 
                    </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        {{$products->links()}}
    </div>
</div>
        </div>
    </div>
</div>

 
@endsection
@push('js')
@endpush