{{-- Page banner for inner pages that had none (same look as .page-title-div banners).
     Uses a div for the title so pages keep their own single <h1>. --}}
<div class="page-title-div nh-auto-banner">
  <div class="nh-banner-title">{{ $title }}</div>
  <p><a href="{{route('index')}}">Home </a>/ {{ $crumb ?? $title }}</p>
</div>