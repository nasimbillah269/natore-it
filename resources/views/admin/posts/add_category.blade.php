@extends('layouts.adminlayouts.app')
@section('title')
<title>Add Category | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.posts_categories')}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Add Catagory</h5>
        </div>
      <div class="ibox-content">
        <div class="row">
          <div class="col-lg-6">
             @include('alerts')
            <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <form action="{{route('admin.categories_post')}}" method="post" enctype="multipart/form-data">
                @csrf
              <input type="hidden" name="type" value="2" required="">
              <div class="form-group">
                <label>Catagory Name*</label>
                @if ($errors->has('name'))
                  <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                @endif
                <input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Enter Your Catagory Name" required="">
              </div>
              <div class="form-group">
                <label>Catagory slug (Optinal)</label>
                @if ($errors->has('slug'))
                  <p style="color: red;margin: 0;">{{ $errors->first('slug') }}</p>
                @endif
                <input type="text" name="slug" value="{{old('slug')}}" class="form-control" placeholder="Enter Your Catagory Slug">
              </div>
              <div class="form-group">
                <label>Parent Catagory</label>
                @if ($errors->has('parent_id'))
                  <p style="color: red;margin: 0;">{{ $errors->first('parent_id') }}</p>
                @endif
                <select name="parent_id" class="form-control">
                  <option value="">Select Option</option>
                 @foreach(App\Catagory::where('type',2)->where('parent_id',null)->get() as $parent)
                    <option value="{{$parent->id}}" >{{$parent->name}}</option>
                    @if(count(App\Catagory::where('type',2)->where('parent_id',$parent->id)->get()))
                    @include('admin.category.subcategory',['subcategories' => App\Catagory::where('type',2)->where('parent_id',$parent->id)->get(),'i'=>1])
                    @endif
                  @endforeach
                </select>
              </div>
              <div class="form-group">
                <label>Catagory Description</label>
                @if ($errors->has('description'))
                  <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                @endif
                <textarea name="description" rows="3" class="form-control" placeholder="Write Description">{!!old('description')!!}</textarea>
              </div>
              <div class="form-group">
                <label>Catagory Image</label>
                @if ($errors->has('image'))
                  <p style="color: red;margin: 0;">{{ $errors->first('image') }}</p>
                @endif
                <input type="file" name="image" class="form-control" >
              </div>
              <div class="form-group">
                <label>Catagory Banner</label>
                @if ($errors->has('banner'))
                  <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                @endif
                <input type="file" name="banner" class="form-control" >
              </div>
            <div class="row">
                <div class="form-group col-md-6">
                  <label>Catagory Status</label>
                  <div class="i-checks"><label> <input name="status"  type="checkbox" > <i></i> Active</label>
                  </div>
                </div>
                <div class="form-group col-md-6">
                  <label>Fetured Status</label>
                  <div class="i-checks"><label> <input name="fetured"  type="checkbox"> <i></i> Active</label></div>
                </div>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-success">Submit</button>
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