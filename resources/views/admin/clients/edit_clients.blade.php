@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Brand | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.clients')}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Edit Brands</h5>
        </div>
      <div class="ibox-content">
        @include('alerts')
        <div class="row">
          <div class="col-md-6">
            <div  style="border: 1px solid #f5f5f6;padding: 5px;">
              <form action="{{route('admin.clients_update',$client->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label>Client name</label>
                   @if ($errors->has('name'))
                      <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                    @endif
                  <input type="text" name="name" value="{{$client->name}}" class="form-control" placeholder="Enter Your Client Name">
                </div>
                <div class="form-group">
                @if($client->logo==null)
                <p>No Logo</p>
                @else
                <img src="{{asset('images/'.$client->logo)}}" width="100px;">
                @endif
              </div>
                <div class="form-group">
                  <label>Client Logo (100X100)</label>
                    @if ($errors->has('logo'))
                      <p style="color: red;margin: 0;">{{ $errors->first('logo') }}</p>
                    @endif
                    <input type="file" name="logo" class="form-control" >
                  </div>
                <div class="form-group">
                  <label>Description</label>
                  @if ($errors->has('description'))
                      <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                    @endif
                 <textarea name="description" class="form-control">{!!$client->description!!}</textarea>
                </div>
                <div class="row">
                  <div class="form-group col-md-6">
                    <label>Fetured</label>
                    <div class="i-checks"><label> <input name="fetured" type="checkbox" {{$client->fetured==true?'checked':''}}> <i></i> Active </label></div>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Status</label>
                    <div class="i-checks"><label> <input name="status" type="checkbox" {{$client->status==true?'checked':''}}> <i></i> Active </label></div>
                  </div>
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-success">Update </button>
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