@extends('layouts.adminlayouts.app')
@section('title')
<title>New Post | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style type="text/css">
  .catagorydiv{
    height: 300px;
    overflow: auto;
  }
  .catagorydiv ul{
    padding-left: 20px;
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
          @isset(json_decode(Auth::user()->permission->permission, true)['posts']['list'])
           <span class="pull-right"><a href="{{route('admin.posts')}}" class="btn btn-sm btn-primary">All Posts</a></span>
           @endisset
            <h5>New Post</h5>
        </div>
        <div class="ibox-content">
           @include('alerts')
          <form action="{{route('admin.posts_add')}}" method="post" enctype="multipart/form-data">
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
                <input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Enter Post Name">
              </div>
              <div class="form-group">
                <label>Excerpt (300)</label>
                @if ($errors->has('excerpt'))
                              <p style="color: red;margin: 0;">{{ $errors->first('excerpt') }}</p>
                          @endif
                <textarea name="excerpt" class="form-control" placeholder="Enter Excerpt">{!!old('excerpt')!!}</textarea>
              </div>
              <div class="form-group">
                <label>Post Description</label>
                @if ($errors->has('description'))
                    <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                @endif
                <textarea name="description">{!!old('description')!!}</textarea>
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
                  <input type="text" name="seo_title" value="{{old('seo_title')}}" placeholder="Enter SEO Title" class="form-control" >
                </div>
                <div class="form-group">
                  <label>SEO Description(Max: 160 L)</label>
                  @if ($errors->has('seo_desc'))
                      <p style="color: red;margin: 0;">{{ $errors->first('seo_desc') }}</p>
                  @endif
                  <input type="text" name="seo_desc" value="{{old('seo_desc')}}" placeholder="Enter SEO Description" class="form-control" >
                </div>
                <div class="form-group">
                  <label>SEO Keyword(Max: 300 L)</label>
                  @if ($errors->has('seo_keyword'))
                      <p style="color: red;margin: 0;">{{ $errors->first('seo_keyword') }}</p>
                  @endif
                  <input type="text" value="{{old('seo_keyword')}}" name="seo_keyword" placeholder="Enter SEO Keyword" class="form-control">
                </div>  
            </div>
            <div class="col-md-4">
              <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Post Publish</h2>
                <div class="form-group">
                  <label>Post Image(700X400)</label>
                    @if ($errors->has('image'))
                      <p style="color: red;margin: 0;">{{ $errors->first('image') }}</p>
                    @endif
                    <input type="file" name="image" class="form-control" >
                  </div>
                  <div class="form-group">
                  <label>Post Banner(700X400)</label>
                    @if ($errors->has('banner'))
                      <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                    @endif
                    <input type="file" name="banner" class="form-control" >
                  </div>
                  <div class="row">
                  <div class="form-group col-md-6">
                      <label>Publish Status</label>
                      <div class="i-checks"><label> <input name="status" type="checkbox"> <i></i> Active </label></div>
                    </div>
                  <div class="form-group col-md-6">
                      <label>Fetured Status</label>
                      <div class="i-checks"><label> <input name="fetured" type="checkbox"> <i></i> Active </label></div>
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
                    <li><div class="i-checks"><label> <input name="catagoryid[]" type="checkbox" value="{{$ctgs->id}}"> <i></i>{{$ctgs->name}} </label></div>
                      @if(App\catagory::where('parent_id',$ctgs->id)->where('status',true)->count() >0)
                      @include('admin.posts.posts_new_subctg',['subcategories' => App\Catagory::where('parent_id',$ctgs->id)->where('status',true)->get(),'i'=>1])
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