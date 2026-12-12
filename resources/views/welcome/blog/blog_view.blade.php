@extends('layouts.welcomelayouts.app')
@section('title')
<title>{{$post->name}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{$post->name}}, {{App\General::site()->meta_key}}">
<meta property="og:title" content="{{$post->name}}">
<meta property="og:description" content="{!!$post->excerpt!!}">
<meta property="og:image" content="{{asset('images/post/'.$post->banner)}}">
<meta property="og:url" content="{{route('blog_view',$post->slug)}}">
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
                    @if(!$post->banner==null)
                    <img src="{{asset('images/post/'.$post->banner)}}" width="100%">
                    @endif
                    <h2>{{$post->name}}</h2>
                    <div class="post-details">
                        {!!$post->description!!}
                    </div>
                </div>
                <div class="post-comment">
                    <p>Leave a Reply</p>
                    @if(session()->has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                          <strong>Note:</strong> {{ session()->get('success') }}
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                    @endif
                    <form action="{{route('blog_comment',$post->id)}}" method="post">
                        @csrf
                        <div class="form-group">
                            @if ($errors->has('comment'))
                              <p style="color: red;margin: 0;">{{ $errors->first('comment') }}</p>
                          @endif
                            <textarea name="comment" class="form-control" placeholder="Write Your comments" rows="5" required="">{!!old('comment')!!}</textarea>
                        </div>
                        <div class="form-group">
                            @if ($errors->has('name'))
                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                          @endif
                            <input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Enter Your Name" required="">
                        </div>
                        <div class="form-group">
                             @if ($errors->has('email'))
                              <p style="color: red;margin: 0;">{{ $errors->first('email') }}</p>
                          @endif
                            <input type="email" name="email" value="{{old('email')}}" class="form-control" placeholder="Enter Your Email" required="">
                        </div>
                        <div class="form-group">
                            @if ($errors->has('website'))
                              <p style="color: red;margin: 0;">{{ $errors->first('website') }}</p>
                          @endif
                            <input type="text" name="website" value="{{old('website')}}" class="form-control" placeholder="Enter Your Website" required="">
                        </div>
                        <div class="form-group">
                           <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </form>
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