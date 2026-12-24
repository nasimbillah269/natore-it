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
/* ---------- portfolio card: a small browser window ---------- */
.pf-card{position:relative;display:flex;flex-direction:column;height:100%;border-radius:18px;background:#fff;border:1px solid #e3ebf7;
    box-shadow:0 10px 28px rgba(16,42,100,.07);overflow:hidden;color:inherit;text-decoration:none!important;
    transition:transform .35s cubic-bezier(.2,.8,.2,1),box-shadow .35s}
/* logo-coloured border that lights up on hover */
.pf-card::before{content:"";position:absolute;z-index:3;inset:0;border-radius:inherit;padding:1.5px;pointer-events:none;
    background:linear-gradient(135deg,#38c6f4,#1e6fe0 50%,#6b8cff);opacity:0;transition:opacity .35s;
    -webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude}
.pf-card:hover{transform:translateY(-6px);box-shadow:0 28px 55px rgba(16,42,100,.16),0 8px 20px rgba(30,111,224,.12)}
.pf-card:hover::before{opacity:1}
.pf-card:focus-visible{outline:3px solid #1e6fe0;outline-offset:3px}

.pf-bar{display:flex;align-items:center;gap:10px;padding:9px 12px;background:linear-gradient(180deg,#f7f9fd,#eef3fa);border-bottom:1px solid #e3ebf7}
.pf-dots{display:flex;gap:5px;flex:none}
.pf-dots i{width:9px;height:9px;border-radius:50%;background:#ff5f57}
.pf-dots i:nth-child(2){background:#febc2e}
.pf-dots i:nth-child(3){background:#28c840}
.pf-url{flex:1;min-width:0;display:flex;align-items:center;justify-content:center;gap:5px;padding:3px 10px;border-radius:999px;background:#fff;
    border:1px solid #e3ebf7;font-size:11px;line-height:1.5;color:#6b7a99;white-space:nowrap;overflow:hidden}
.pf-url span{overflow:hidden;text-overflow:ellipsis}
.pf-url svg{flex:none;width:10px;height:10px;fill:#28a745}

/* hover preview: a full-page screenshot scrolls from top to bottom inside a fixed frame */
.pf-shot{position:relative;aspect-ratio:4/3;overflow:hidden;background:#f1f5fb}
body.nh-page .gallery_product .pf-shot img{position:absolute;top:0;left:0;width:100%;height:auto;transform:translateY(0);
    transition:transform 1.1s cubic-bezier(.45,.05,.35,1);will-change:transform}
body.nh-page .gallery_product .pf-card:hover .pf-shot.can-scroll img{transform:translateY(var(--y,0));transition-duration:var(--d,4s)}
/* short images: keep the gentle zoom */
body.nh-page .gallery_product .pf-card:hover .pf-shot:not(.can-scroll) img{transform:scale(1.04)}
.pf-shot.can-scroll::after{content:"\2195  Hover to scroll";position:absolute;right:10px;bottom:10px;padding:4px 10px;border-radius:999px;
    background:rgba(11,29,79,.75);-webkit-backdrop-filter:blur(6px);backdrop-filter:blur(6px);color:#fff;font-size:10.5px;font-weight:600;
    letter-spacing:.02em;transition:opacity .3s;pointer-events:none}
.pf-card:hover .pf-shot.can-scroll::after{opacity:0}

.pf-info{display:flex;align-items:center;gap:12px;margin-top:auto;padding:14px 16px;border-top:1px solid #eef2f9;background:#fff}
.pf-info > div{flex:1;min-width:0;text-align:left}
.pf-info h3{margin:0;font-size:15px;font-weight:700;line-height:1.3;color:#0b1d4f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;transition:color .25s}
.pf-tags{display:block;margin-top:4px;font-size:10.5px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#1e7be6;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pf-go{flex:none;display:grid;place-items:center;width:36px;height:36px;border-radius:12px;background:#eef4ff;color:#1e6fe0;
    transition:background .3s,color .3s,transform .3s}
.pf-go svg{width:15px;height:15px;transition:transform .3s}
.pf-card:hover .pf-info h3{color:#1e6fe0}
.pf-card:hover .pf-go{background:linear-gradient(135deg,#38c6f4,#1e6fe0);color:#fff;box-shadow:0 8px 18px rgba(30,111,224,.35)}
.pf-card:hover .pf-go svg{transform:translate(2px,-2px)}

@media (max-width:575px){
  .pf-bar{padding:7px 9px;gap:7px}
  .pf-dots i{width:7px;height:7px}
  .pf-url{font-size:9.5px;padding:2px 7px}
  .pf-url svg{display:none}
  .pf-info{padding:10px 11px;gap:8px}
  .pf-info h3{font-size:13px}
  .pf-go{width:30px;height:30px;border-radius:10px}
  .pf-shot.can-scroll::after{content:"\2195";padding:3px 8px}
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

         @php $ctgNames = $ctgs->pluck('name', 'id'); @endphp
         <div class="row">
            @foreach($images as $image)
            @php
                $host = preg_replace('/^www\./', '', (string) parse_url($image->link, PHP_URL_HOST));
                $tags = $image->portfolioCtgs->map(function ($c) use ($ctgNames) { return $ctgNames[$c->catagory_id] ?? null; })->filter()->unique()->take(2)->implode(' · ');
            @endphp
            <div class="gallery_product col-6 col-md-3 filter @foreach($image->portfolioCtgs as $pctg) ctg{{$pctg->catagory_id}} @endforeach">
                <a class="pf-card" href="{{$image->link ?: '#'}}" @if($image->link) target="_blank" rel="noopener" @endif>
                    <div class="pf-bar">
                        <span class="pf-dots"><i></i><i></i><i></i></span>
                        <span class="pf-url">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17 9V7A5 5 0 0 0 7 7v2a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2zM9 7a3 3 0 0 1 6 0v2H9z"/></svg>
                            <span>{{ $host ?: $image->title }}</span>
                        </span>
                    </div>
                    <div class="pf-shot"><img src="{{asset('images/media/'.$image->image)}}" alt="{{$image->title}}" loading="lazy"></div>
                    <div class="pf-info">
                        <div>
                            <h3>{{$image->title}}</h3>
                            @if($tags)<span class="pf-tags">{{$tags}}</span>@endif
                        </div>
                        <span class="pf-go" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></span>
                    </div>
                </a>
            </div>
            @endforeach

              </div>
          </div>
    </div>
</div>
 
@endsection
@push('js')
<script>
    // full-page screenshots: work out how far each one can scroll inside its frame
    (function () {
        function fit(img) {
            var frame = img.parentNode, extra = img.offsetHeight - frame.clientHeight;
            if (extra > 4) {
                frame.style.setProperty('--y', -extra + 'px');
                // steady reading speed (~350px a second), between 2 and 12 seconds
                frame.style.setProperty('--d', Math.min(12, Math.max(2, extra / 350)).toFixed(2) + 's');
                frame.classList.add('can-scroll');
            } else {
                frame.classList.remove('can-scroll');
            }
        }
        var imgs = document.querySelectorAll('.pf-shot img');
        imgs.forEach(function (img) {
            img.addEventListener('load', function () { fit(img); }); // also when the image changes later
            if (img.complete) fit(img);
        });
        var t; window.addEventListener('resize', function () { clearTimeout(t); t = setTimeout(function () { imgs.forEach(fit); }, 150); });
        // filters show hidden cards later, when their size is known
        $(document).on('click', '.filter-button', function () { setTimeout(function () { imgs.forEach(fit); }, 400); });
    })();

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