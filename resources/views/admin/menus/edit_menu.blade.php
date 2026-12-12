@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Menu | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')
<div class="row">
    <div class="ibox">
        <div class="ibox-title">
        	<span class="pull-right"><a href="{{route('admin.menus')}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Menu Edit</h5>
        </div>
      	<div class="ibox-content">
	        <div class="row">
	        	<div class="col-md-4">
	        		@include('alerts')
	        		<form action="{{route('admin.menus_update',$menu->id)}}" method="post">
	        			@csrf

	        		<div style="border: 1px solid #e3e3f4;padding: 5px;">
	        			<div class="form-group">
	        				<label>Menu Name</label>
	        				@if ($errors->has('name'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
	                         @endif
	        				<input type="text" name="name" value="{{$menu->name}}" class="form-control" placeholder="Enter Name">
	        			</div>
	        			<div class="form-group">
	        				<label>Menu Location</label>
	        				@if ($errors->has('name'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
	                         @endif
	        				<select name="location" class="form-control">
	        					<option value="">Select Location</option>
	        					<option value="Header Top Menu" {{$menu->location=='Header Top Menu'?'selected':''}}>Header Top Menu</option>
	        					<option value="Header Menu" {{$menu->location=='Header Menu'?'selected':''}}>Header Menu</option>
	        					<option value="Footer Menu" {{$menu->location=='Footer Menu'?'selected':''}}>Footer Menu</option>
	        				</select>
	        			</div>
	        			<div class="form-group">
                          <label>Publish Status</label>
                          <div class="i-checks"><label> <input name="status" type="checkbox" {{$menu->status==true?'checked':''}}> <i></i> Active </label></div>
                        </div>
	        		<div style="padding: 0px 0px 30px 0px;">
                            <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Update</strong></button>
                      </div>
	        		</div> 			
	        	</form>
	        	</div>

	        </div>
    	</div>
	</div>
</div>

@endsection
@push('js')

@endpush