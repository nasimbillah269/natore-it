@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Review | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<style type="text/css">
  ul.category li{
    list-style: none;
  }
</style>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
           <span class="pull-right"><a href="{{route('admin.services')}}" class="btn btn-sm btn-primary">All Review</a></span>
            <h5>Update Product</h5>
        </div>
        <div class="ibox-content">
          @include('alerts')
          <form action="{{route('admin.services_udpate',$service->id)}}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="0">
                  <div class="row">
                    <div class="col-md-8">
                      <div style="border: 1px solid #e3e3f4;padding: 5px;">
                      <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Proview Details</h2>
                      <div class="form-group">
                        <label>Review Title</label>
                        @if ($errors->has('title'))
                              <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                          @endif
                        <input type="text" name="title" value="{{$service->title}}" class="form-control" placeholder="Enter Review Title" required="">
                      </div>
                       <div class="form-group">
                        <label>Reviewer Name</label>
                        @if ($errors->has('name'))
                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                          @endif
                        <input type="text" name="name" value="{{$service->name}}" class="form-control" placeholder="Enter Reviewer Name" required="">
                      </div>
                      <div class="form-group">
                      <label>Reviews</label>
                      @if ($errors->has('description'))
                          <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                      @endif
                      <textarea name="description">{!!$service->content!!}</textarea>
                      <script>
                              CKEDITOR.replace( 'description' );
                      </script>
                    </div>
                  </div>
            </div>
            <div class="col-md-4">
              <div style="border: 1px solid #e3e3f4;padding: 5px;">
              <h2 style="background: #1ab394;color: white;font-weight: bold;padding: 5px;">Review Publish</h2>
              <div class="row">
                <div class="form-group col-md-6">
                    <label>Publish Status</label>
                    <div class="i-checks"><label> <input name="status" type="checkbox" {{$service->status==true?'checked':''}}> <i></i> Active </label></div>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Fetured Status</label>
                    <div class="i-checks"><label> <input name="fetured" type="checkbox" {{$service->fetured==true?'checked':''}}> <i></i> Active </label></div>
                  </div>
              </div>
              <div class="form-group">
                <label>Review Star</label>
                  @if ($errors->has('star'))
                    <p style="color: red;margin: 0;">{{ $errors->first('star') }}</p>
                  @endif
                  <select name="star" class="form-control" required="">
                      <option value="5" {{$service->star==5?'selected':''}}>5 Star</option>
                      <option value="4" {{$service->star==4?'selected':''}}>4 Star</option>
                      <option value="3" {{$service->star==3?'selected':''}}>3 Star</option>
                      <option value="2" {{$service->star==2?'selected':''}}>2 Star</option>
                      <option value="1" {{$service->star==1?'selected':''}}>1 Star</option>
                  </select>
                </div>
                <div class="form-group">
                <label>Review Date</label>
                @if ($errors->has('review_date'))
                      <p style="color: red;margin: 0;">{{ $errors->first('review_date') }}</p>
                  @endif
                <input type="text" name="review_date" value="{{$service->review_date}}" class="form-control" placeholder="Enter Review Date" required="">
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