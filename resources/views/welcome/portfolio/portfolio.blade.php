@extends('layouts.welcomelayouts.app')
@section('title')
<title>Portfolio - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Portfolio - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('portfolio')}}">
@endsection
@push('css')
<style>
    
.gallery-title
{
    font-size: 36px;
    color: #42B32F;
    text-align: center;
    font-weight: 500;
    margin-bottom: 70px;
}
.gallery-title:after {
    content: "";
    position: absolute;
    width: 7.5%;
    left: 46.5%;
    height: 45px;
    border-bottom: 1px solid #5e5e5e;
}
.filter-button
{
    font-size: 18px;
    border: 1px solid #2690d1;
    border-radius: 5px;
    text-align: center;
    color: #2690d1;
    margin-bottom: 15px;

}
.filter-button:hover
{
    font-size: 18px;
    border: 1px solid #2690d1;
    border-radius: 5px;
    text-align: center;
    color: #ffffff;
    background-color: #2690d1;

}
.btn-default:active .filter-button:active
{
    background-color: #2690d1;
    color: white;
}

.port-image
{
    width: 100%;
}

.gallery_product
{
    margin-bottom: 30px;
    position: relative;
}
.gallery_product img {
    width: 100%;
}
.gallery_product_text {
    background: #2791d6;
    padding: 5px 10px;
}

.gallery_product_text a {
    color: white;
    display: block;
    text-decoration: none;
    text-align: center;
}

</style>
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Portfolio'])

<div class="portfolio-divs">
    <div class="container">
            <h1>Portfolio Natore-IT</h1>
          <div class="portfolio-lists">
           
        <div align="center">
            
            <button class="btn btn-default filter-button" data-filter="all">All</button>
            @foreach($ctgs as $ctg)
            <button class="btn btn-default filter-button" data-filter="ctg{{$ctg->id}}">{{$ctg->name}}</button>
            @endforeach
        </div>
        <br/>

         <div class="row">  
            @foreach($images as $image)
            <div class="gallery_product col-6 col-md-3 filter 
            @foreach($image->portfolioCtgs as $pctg)
            ctg{{$pctg->catagory_id}}
            @endforeach
            ">
                <div class="" style="border: 1px solid #2591d2;padding: 10px;">
                <div style="position: relative;">
                <img src="{{asset('images/media/'.$image->image)}}" class="img-responsive">
                <div class="gallery_product_text">
                    <a href="{{$image->link}}" target="_blank">{{$image->title}}</a>
                </div>
                </div>
                </div>

            </div>
            @endforeach

              </div>
          </div>
    </div>
</div>
 
@endsection
@push('js')
<script>
    $(document).ready(function(){

    $(".filter-button").click(function(){
        var value = $(this).attr('data-filter');
        
        if(value == "all")
        {
            //$('.filter').removeClass('hidden');
            $('.filter').show('1000');
        }
        else
        {
//            $('.filter[filter-item="'+value+'"]').removeClass('hidden');
//            $(".filter").not('.filter[filter-item="'+value+'"]').addClass('hidden');
            $(".filter").not('.'+value).hide('3000');
            $('.filter').filter('.'+value).show('3000');
            
        }
    });
    
    if ($(".filter-button").removeClass("active")) {
$(this).removeClass("active");
}
$(this).addClass("active");

});
</script>
@endpush