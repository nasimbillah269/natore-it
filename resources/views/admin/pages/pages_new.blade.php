@extends('layouts.adminlayouts.app')
@section('title','New User')
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
           <span class="pull-right"><a href="{{route('admin.pages')}}" class="btn btn-sm btn-primary">All Pages</a></span>
            <h5>New Page</h5>
        </div>
        <div class="ibox-content">
          @include('alerts')
          <form action="{{route('admin.pages_add')}}" method="post" enctype="multipart/form-data">
            @csrf
          <div class="row">
            <div class="col-md-8">
              <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Page Details</h2>
              <div class="form-group">
                <label>Page Name</label>
                @if ($errors->has('name'))
                      <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                  @endif
                <input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Enter Page Name">
              </div>
              <div class="form-group">
                <label>Excerpt (300)</label>
                @if ($errors->has('excerpt'))
                              <p style="color: red;margin: 0;">{{ $errors->first('excerpt') }}</p>
                          @endif
                <textarea name="excerpt" class="form-control" placeholder="Enter Excerpt">{!!old('excerpt')!!}</textarea>
              </div>
              <div class="form-group">
              <label>Page Description</label>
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
                <input type="text" name="seo_keyword" value="{{old('seo_keyword')}}" placeholder="Enter SEO Keyword" class="form-control">
              </div>  
            </div>
            <div class="col-md-4">
              <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Page Publish</h2>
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
              <div class="form-group">
                  <label>Page Image (1400X300)</label>
                    @if ($errors->has('image'))
                      <p style="color: red;margin: 0;">{{ $errors->first('image') }}</p>
                    @endif
                    <input type="file" name="image" class="form-control" >
                  </div>
                  <div class="form-group">
                  <label>Page Banner (1400X300)</label>
                    @if ($errors->has('banner'))
                      <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                    @endif
                    <input type="file" name="banner" class="form-control" >
                  </div>
              <div style="padding: 0px 0px 30px 0px;">
                            <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Publish</strong></button>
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
<script type="text/javascript">
  $(document).ready(function(){
    initSample();
  });
</script>
@endpush