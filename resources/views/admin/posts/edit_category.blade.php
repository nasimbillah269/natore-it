@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Category | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.posts_categories')}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Edit Catagory</h5>
        </div>
      <div class="ibox-content">
        <div class="row">
          <div class="col-lg-6">
             @include('alerts')
            <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <form action="{{route('admin.categories_update',$catagory->id)}}" method="post" enctype="multipart/form-data">
                @csrf
              <div class="form-group">
                <label>Catagory Name*</label>
                @if ($errors->has('name'))
                  <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                @endif
                <input type="text" name="name" value="{{$catagory->name}}" class="form-control" placeholder="Enter Your Catagory Name">
              </div>
              <div class="form-group">
                <label>Catagory slug (Optinal)</label>
                @if ($errors->has('slug'))
                  <p style="color: red;margin: 0;">{{ $errors->first('slug') }}</p>
                @endif
                <input type="text" name="slug" value="{{$catagory->slug}}" class="form-control" placeholder="Enter Your Catagory Slug">
              </div>
              <div class="form-group">
                <label>Parent Catagory</label>
                @if ($errors->has('parent_id'))
                  <p style="color: red;margin: 0;">{{ $errors->first('parent_id') }}</p>
                @endif
                <select name="parent_id" class="form-control">
                  <option value="">Select Option</option>
                  @foreach(App\Catagory::where('type',2)->where('parent_id',null)->get() as $parent)
                    @if($parent->id==$catagory->id) @else
                    <option value="{{$parent->id}}" {{$parent->id==$catagory->parent_id?'selected':''}}>{{$parent->name}}</option>
                    @if(count(App\Catagory::where('type',2)->where('parent_id',$parent->id)->get()))
                    @include('admin.category.edit_subcategory',['subcategories' => App\Catagory::where('type',2)->where('parent_id',$parent->id)->get(),'i'=>1])
                    @endif
                    @endif

                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label>Catagory Description</label>
                @if ($errors->has('description'))
                  <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                @endif
                <textarea name="description" rows="3" class="form-control" placeholder="Write Description">{!!$catagory->description!!}</textarea>
              </div>
              <div class="row">
              <div class="form-group col-md-6">
                <label>Catagory image</label>
                @if ($errors->has('image'))
                  <p style="color: red;margin: 0;">{{ $errors->first('image') }}</p>
                @endif
                <input type="file" name="image" class="form-control" >
              </div>
              <div class="form-group col-md-6" style="position: relative;">
                @if($catagory->image==null)
                <span>No Image</span>
                @else
                <img src="{{asset('images/catagory/'.$catagory->image)}}" width="100%">
                <span style="position: absolute;right: 10px;top: 0px;"><a href="{{route('admin.categories_imagedelete',$catagory->id)}}" style="font-size: 25px;color: red;"><i class="fa fa-times-circle"></i></a></span>
                @endif
              </div>
              </div>
              <div class="row">
              <div class="form-group col-md-6">
                <label>Catagory Banner</label>
                @if ($errors->has('banner'))
                  <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                @endif
                <input type="file" name="banner" class="form-control">
              </div>
              <div class="form-group col-md-6" style="position: relative;">
                @if($catagory->banner==null)
                <span>No Image</span>
                @else
                <img src="{{asset('images/catagory/'.$catagory->banner)}}" width="100%">
                <span style="position: absolute;right: 10px;top: 0px;"><a href="{{route('admin.categories_bannerdelete',$catagory->id)}}" style="font-size: 25px;color: red;"><i class="fa fa-times-circle"></i></a></span>
                @endif
              </div>
              </div>
              <div class="row">
                <div class="form-group col-md-6">
                  <label>Catagory Status</label>
                <div class="i-checks"><label> <input name="status"  type="checkbox" {{$catagory->status?'checked':''}}> <i></i> Active</label></div>
                </div>
                <div class="form-group col-md-6">
                  <label>Fetured Status</label>
                <div class="i-checks"><label> <input name="fetured"  type="checkbox" {{$catagory->fetured?'checked':''}}> <i></i> Active</label></div>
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