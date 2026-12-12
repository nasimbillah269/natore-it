@extends('layouts.welcomelayouts.app')
@section('title')
<title>Blog - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Blog - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('blog')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Our Blog', 'crumb' => 'Blog'])

<div class="blog-divs">
    <div class="container">
        <h1>Our Blog</h1>
        <div class="row">
            
            <div class="col-md-9" style="padding:0;">
                <div class="blog-post-div">
                    @foreach($fposts as $fpost)
                    <div class="blog-post">
                        <h2>{{$fpost->name}}</h2>
                        <div>{!!$fpost->excerpt!!}</div>
                        <a href="{{route('blog_view',$fpost->slug)}}" class="btn">READ MORE</a>
                    </div>
                    @endforeach
                    @foreach($posts as $post)
                    <div class="blog-post">
                        <h2>{{$post->name}}</h2>
                        <div class="postexcerttext">{!!$post->excerpt!!}</div>
                        <a href="{{route('blog_view',$post->slug)}}" class="btn">READ MORE</a>
                    </div>
                    @endforeach
                    <div style="padding:10px 0">
                        {{$posts->links()}}
                    </div>
                    
                </div>
            </div>
            
            <div class="col-md-3" style="padding:0;">
                @include('welcome.blog.blogSidebar')
            </div>

        </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush