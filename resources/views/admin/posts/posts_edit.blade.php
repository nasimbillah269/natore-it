@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Post | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style type="text/css">
  .catagorydiv{
    height: 300px;
    overflow: auto;
  }
  .catagorydiv ul{
    padding-left: 25px;
  }
  .catagorydiv ul li{
    list-style: none;
  }
</style>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
           <span class="pull-right"><a href="{{route('admin.posts')}}" class="btn btn-sm btn-primary">All Posts</a></span>
            <h5>Update Post</h5>
        </div>
        <div class="ibox-content">
           @include('alerts')
          <form action="{{route('admin.posts_update',$post->id)}}" method="post" enctype="multipart/form-data">
            @csrf
          <div class="row">
            <div class="col-md-8">
              <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Post Details</h2>
              <div class="form-group">
                <label>Post Name</label>
                @if ($errors->has('name'))
                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                          @endif
                <input type="text" name="name" value="{{$post->name}}" class="form-control" placeholder="Enter Post Name">
              </div>
              <div class="form-group">
                <label>Excerpt (300)</label>
                @if ($errors->has('excerpt'))
                              <p style="color: red;margin: 0;">{{ $errors->first('excerpt') }}</p>
                          @endif
                <textarea name="excerpt" class="form-control" placeholder="Enter Excerpt">{!!$post->excerpt!!}</textarea>
              </div>
              <div class="form-group">
                <label>Post Description</label>
                @if ($errors->has('description'))
                    <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                @endif
                <textarea name="description">{!!$post->description!!}</textarea>
              <script>
                      CKEDITOR.replace( 'description' );
              </script>
              </div>
            </div>
            <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">SEO Optimize</h2>
            <div class="form-group">
                  <label>SEO Title(Max: 60 L)</label>
                  @if ($errors->has('seo_title'))
                      <p style="color: red;margin: 0;">{{ $errors->first('seo_title') }}</p>
                  @endif
                  <input type="text" name="seo_title" value="{{$post->seo_title}}" placeholder="Enter SEO Title" class="form-control" >
                </div>
                <div class="form-group">
                  <label>SEO Description(Max: 160 L)</label>
                  @if ($errors->has('seo_desc'))
                      <p style="color: red;margin: 0;">{{ $errors->first('seo_desc') }}</p>
                  @endif
                  <input type="text" name="seo_desc" value="{{$post->seo_desc}}" placeholder="Enter SEO Description" class="form-control" >
                </div>
                <div class="form-group">
                  <label>SEO Keyword(Max: 300 L)</label>
                  @if ($errors->has('seo_keyword'))
                      <p style="color: red;margin: 0;">{{ $errors->first('seo_keyword') }}</p>
                  @endif
                  <input type="text" name="seo_keyword" value="{{$post->seo_keyword}}" placeholder="Enter SEO Keyword" class="form-control">
                </div>  
            </div>
            <div class="col-md-4">
              <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Post Publish</h2>
              <div class="form-group" style="position: relative;">
                @if($post->image==null)
                <span>No Image</span>
                @else
                <span style="position: absolute;right: 10px;top: 0px;"><a href="{{route('admin.posts_image_delete',$post->id)}}" style="font-size: 25px;color: red;"><i class="fa fa-times-circle"></i></a></span>
                <img src="{{asset('images/post/'.$post->image)}}" width="100%">
                @endif
                
              </div>
              <div class="form-group">
                  <label>Banner(700X400)</label>
                    @if ($errors->has('banner'))
                      <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                    @endif
                    <input type="file" name="image" class="form-control" >
                  </div>
                  <div class="form-group" style="position: relative;">
                @if($post->banner==null)
                <span>No Banner</span>
                @else
                <span style="position: absolute;right: 10px;top: 0px;"><a href="{{route('admin.posts_banner_delete',$post->id)}}" style="font-size: 25px;color: red;"><i class="fa fa-times-circle"></i></a></span>
                <img src="{{asset('images/post/'.$post->banner)}}" width="100%">
                @endif
                
              </div>
              <div class="form-group">
                  <label>Banner(700X400)</label>
                    @if ($errors->has('banner'))
                      <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                    @endif
                    <input type="file" name="banner" class="form-control" >
                  </div>
                  <div class="row">
                  <div class="form-group col-md-6">
                      <label>Publish Status</label>
                      <div class="i-checks"><label> <input name="status" type="checkbox" {{$post->status==true?'checked':''}}> <i></i> Active </label></div>
                    </div>
                  <div class="form-group col-md-6">
                      <label>Fetured Status</label>
                      <div class="i-checks"><label> <input name="fetured" type="checkbox" {{$post->fetured==true?'checked':''}}> <i></i> Active </label></div>
                    </div>
                  </div>
                  <div style="padding: 0px 0px 30px 0px;">
                        <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Publish</strong></button>
                  </div>
                </div>
                <hr>
                <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Post Catagory</h2>

                  <div class="form-group">
                    <div class="catagorydiv">
                    <ul>
                      @foreach($catagories as $ctgs)
                      <li><div class="i-checks"><label> <input name="catagoryid[]" type="checkbox" value="{{$ctgs->id}}" @foreach($postctgs as $postctg) {{$postctg->catagory_id==$ctgs->id?'checked':''}}  @endforeach > <i></i>{{$ctgs->name}} </label></div>
                        @if(App\catagory::where('parent_id',$ctgs->id)->where('status',true)->count() >0)
                        @include('admin.posts.posts_edit_subctg',['subcategories' => App\Catagory::where('parent_id',$ctgs->id)->where('status',true)->get(),'i'=>1])
                        @endif
                      </li>
                      @endforeach
                    </ul>
                    </div>
                    </div>

                </div>
            </div>
          </div>
        </form>
      </div>
    </div>
</div>
@endsection
@push('js')
@endpush