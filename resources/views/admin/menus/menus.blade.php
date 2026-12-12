@extends('layouts.adminlayouts.app')
@section('title')
<title>Menus | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')
<div class="row">
    <div class="ibox">
        <div class="ibox-title">
        	
            <h5>Menu List</h5>
        </div>
      	<div class="ibox-content">
	        <div class="row">
	        	<div class="col-md-4">
	        		@include('alerts')
	        		<form action="{{route('admin.menus_post')}}" method="post">
	        			@csrf
	        		<div style="border: 1px solid #e3e3f4;padding: 5px;">
	        			<div class="form-group">
	        				<label>Menu Name</label>
	        				@if ($errors->has('name'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
	                         @endif
	        				<input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Enter Name">
	        			</div>
	        			<div class="form-group">
	        				<label>Menu Location</label>
	        				@if ($errors->has('name'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
	                         @endif
	        				<select name="location" class="form-control">
	        					<option value="">Select Location</option>
	        					<option value="Header Top Menu">Header Top Menu</option>
	        					<option value="Header Menu">Header Menu</option>
	        					<option value="Footer Menu">Footer Menu</option>
	        				</select>
	        			</div>
	        			<div class="form-group">
                          <label>Publish Status</label>
                          <div class="i-checks"><label> <input name="status" type="checkbox"> <i></i> Active </label></div>
                        </div>
	        		<div style="padding: 0px 0px 30px 0px;">
                            <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Submit</strong></button>
                      </div>
	        		</div> 			
	        	</form>
	        	</div>
	        	<div class="col-md-8">
	        		<table class="table table-bordered">
		        		<tr>
		        			<th>Menu Name</th>
		        			<th width="30%">Location</th>
		        			<th width="30%">Action</th>
		        		</tr>
		        		@foreach($menus as $menu)
		        		<tr>
		        			<td><a href="{{route('admin.menus_view',$menu->id)}}" target="_blank"> {{$menu->name}} <strong>: {{App\MenuItem::where('menu_id',$menu->id)->count()}} </strong></a></td>
		        			<td>{{$menu->location}}@if($menu->status==true)
	                           <span><i class="fa fa-check"></i></span>
	                           @else
	                           <span><i class="fa fa-times"></i></span>
	                           @endif</td>
		        			<td>
		        			<a href="{{route('admin.menus_edit',$menu->id)}}" class="btn btn-sm btn-info">Edit</a>
		        			<a href="{{route('admin.menus_items',$menu->id)}}" class="btn btn-sm btn-success">Menus</a>
	                        <a  class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{$menu->id}}">Delete</a>
		                      <!-- Modal -->
		                      <div class="modal fade" id="deleteModal{{$menu->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		                        <div class="modal-dialog" role="document">
		                          <div class="modal-content">
		                            <div class="modal-header">
		                              <h5 class="modal-title" id="exampleModalLabel">Confermation</h5>
		                            </div>
		                            <div class="modal-body">
		                              Are Your Want To Delete
		                            </div>
		                            <div class="modal-footer">
		                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
		                              <a href="{{route('admin.menus_delete',$menu->id)}}" class="btn btn-primary">Yes</a>
		                            </div>
		                          </div>
		                        </div>
		                      </div>
		        			</td>
		        		</tr>
		        		@endforeach
		        	</table>
	        	</div>
	        </div>
    	</div>
	</div>
</div>

@endsection
@push('js')

@endpush