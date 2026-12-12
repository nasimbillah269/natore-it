@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Tag | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.posts_tags')}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Edit Tag</h5>
        </div>
      <div class="ibox-content">
        <div class="row">
          <div class="col-lg-6">
             @include('alerts')
            <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <form action="{{route('admin.categories_update',$tag->id)}}" method="post" enctype="multipart/form-data">
                @csrf
              <div class="form-group">
                <label>Tag Name*</label>
                @if ($errors->has('name'))
                  <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                @endif
                <input type="text" name="name" value="{{$tag->name}}" class="form-control" placeholder="Enter Your Tag Name">
              </div>
              <div class="form-group">
                <label>Tag slug (Optinal)</label>
                @if ($errors->has('slug'))
                  <p style="color: red;margin: 0;">{{ $errors->first('slug') }}</p>
                @endif
                <input type="text" name="slug" value="{{$tag->slug}}" class="form-control" placeholder="Enter Your Tag Slug">
              </div>
              <div class="form-group">
                <label>Tag Description</label>
                @if ($errors->has('description'))
                  <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                @endif
                <textarea name="description" rows="3" class="form-control" placeholder="Write Description">{!!$tag->description!!}</textarea>
              </div>
              <div class="row">
              <div class="form-group col-md-6">
                <label>Tag image</label>
                @if ($errors->has('image'))
                  <p style="color: red;margin: 0;">{{ $errors->first('image') }}</p>
                @endif
                <input type="file" name="image" class="form-control" >
              </div>
              <div class="form-group col-md-6" style="position: relative;">
                @if($tag->image==null)
                <span>No Image</span>
                @else
                <img src="{{asset('images/catagory/'.$tag->image)}}" width="100%">
                <span style="position: absolute;right: 10px;top: 0px;"><a href="{{route('admin.categories_imagedelete',$tag->id)}}" style="font-size: 25px;color: red;"><i class="fa fa-times-circle"></i></a></span>
                @endif
              </div>
              </div>
              <div class="row">
              <div class="form-group col-md-6">
                <label>Tag Banner</label>
                @if ($errors->has('banner'))
                  <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                @endif
                <input type="file" name="banner" class="form-control">
              </div>
              <div class="form-group col-md-6" style="position: relative;">
                @if($tag->banner==null)
                <span>No Image</span>
                @else
                <img src="{{asset('images/catagory/'.$tag->banner)}}" width="100%">
                <span style="position: absolute;right: 10px;top: 0px;"><a href="{{route('admin.categories_bannerdelete',$tag->id)}}" style="font-size: 25px;color: red;"><i class="fa fa-times-circle"></i></a></span>
                @endif
              </div>
              </div>
              <div class="row">
                <div class="form-group col-md-6">
                  <label>Tag Status</label>
                <div class="i-checks"><label> <input name="status"  type="checkbox" {{$tag->status?'checked':''}}> <i></i> Active</label></div>
                </div>
                <div class="form-group col-md-6">
                  <label>Fetured Status</label>
                <div class="i-checks"><label> <input name="fetured"  type="checkbox" {{$tag->fetured?'checked':''}}> <i></i> Active</label></div>
                </div>
              </div>
              
              <div class="form-group">
                <button type="submit" class="btn btn-success">Update</button>
              </div>
              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
</div>


@endsection
@push('js')

@endpush