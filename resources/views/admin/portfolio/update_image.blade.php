@extends('layouts.adminlayouts.app')
@section('title')
<title>Update Portfolio | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
            <h5>Update Portfolio</h5>
            <span class="pull-right"><a href="{{route('admin.portfolio')}}" class="btn btn-sm btn-success">Back</a></span>
        </div>
      <div class="ibox-content">
          
        
            <div class="row">
                <div class="col-md-5">
                    <div style="border:1px solid #f3f3f4;padding:10px;">
                    @include('alerts')
                    @if($image->image)
                    <img src="{{asset('images/media/'.$image->image)}}" width="150px"><br>
                    @endif
                    <form action="{{route('admin.portfolio_update',$image->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            @if ($errors->has('category'))
                                  <p style="color: red;margin: 0;">{{ $errors->first('category') }}</p>
                              @endif
                            <label>Category</label><br>
                            @foreach($categories as $ctg)
                            <label><input type="checkbox" name="catagoryid[]" value="{{$ctg->id}}"
                            
                            @foreach($image->portfolioCtgs as $pctg)
                            @if($pctg->catagory_id==$ctg->id)
                            checked
                            @endif
                            @endforeach
                            
                            >  {{$ctg->name}}</label>
                            @endforeach
                        </div>
                        <div class="form-group">
                              @if ($errors->has('images'))
                                  <p style="color: red;margin: 0;">{{ $errors->first('images') }}</p>
                              @endif
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="form-group">
                              @if ($errors->has('link'))
                                  <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
                              @endif
                            <input type="text" name="link" value="{{$image->link}}" class="form-control" Placeholder="Enter Link" required="">
                        </div>
                        <div class="form-group">
                              @if ($errors->has('title'))
                                  <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                              @endif
                            <input type="text" name="title" value="{{$image->title}}" class="form-control" Placeholder="Enter Title" required="">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <input type="date" value="{{$image->created_at->format('Y-m-d')}}" class="form-control" name="created_at" required="">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status" required="">
                                <option value="" >Select Status</option>
                                <option value="active" {{$image->status=='active'?'selected':''}} >Active</option>
                                <option vlaue="inactive" {{$image->status=='inactive'?'selected':''}}>Inactive</option>
                            </select>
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