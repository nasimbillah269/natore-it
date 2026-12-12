@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Items | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<style type="text/css">
	.listmenu ul {
    padding: 0;
    margin: 0;
	}
	.listmenu ul li {
    list-style: none;
    margin: 5px;
    padding: 10px;
    border: 1px solid gray;
	}
	.itemsall{
		border: 1px solid #e5e6e7;
    	padding: 10px;
	}
	.itemsall ul {
    padding: 0;
    margin: 0;
	}
	.itemsall ul li {
    list-style: none;
	}
</style>
@endpush
@section('contents')
<div class="row">
    <div class="ibox">
        <div class="ibox-title">
        	<span class="pull-right"><a href="{{route('admin.menus_items',$item->menu_id)}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Item Edit</h5>
        </div>
      	<div class="ibox-content">
	        <div class="row">
	        	<div class="col-md-4">
	        		@include('alerts')
	        		<form action="{{route('admin.menus_items_update',$item->id)}}" method="post" enctype="multipart/form-data">
	        			@csrf
	        		<input type="hidden" name="menu_id" value="{{$item->menu_id}}">
	        		<input type="hidden" name="menu_lavel" value="{{$item->menu_lavel}}">
	        		<div style="border: 1px solid #e3e3f4;padding: 5px;">
	        			<div class="form-group">
	        				<label>Menu Name</label>
	        				@if ($errors->has('name'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
	                         @endif
	        				<input type="text" name="name" value="{{$item->name}}" class="form-control" placeholder="Enter Name">
	        			</div>
	        			<div class="form-group">
	        				<label>Menu Link</label>
	        				@if ($errors->has('link'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
	                         @endif
	        				<input type="text" name="link" value="{{$item->link}}" class="form-control" placeholder="Enter Link">
	        			</div>
	        			<div class="form-group">
	        				<label>Icon Code (Font Awasome class)</label>
	        				@if ($errors->has('icon'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('icon') }}</p>
	                         @endif
	        				<input type="text" name="icon" class="form-control" placeholder="fa fa-facebook" value="{{$item->icon}}">
	        			</div>
	        			<div class="row">
	        			<div class="form-group col-md-8">
	        				<label>Icon Image </label>
	        				@if ($errors->has('icon_image'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('icon_image') }}</p>
	                         @endif
	        				<input type="file" name="icon_image" class="form-control">
	        			</div>
	        			<div class="form-group col-md-4">
	        					@if($item->icon_image==null)
	        					<span>No Image</span>
	        					@else
	        					<img src="{{asset('images/catagory/'.$item->icon_image)}}" style="width: 25px;border:1px solid gray;"><br>
	        					<a href="{{route('admin.menus_iconimg_delete',$item->id)}}"><i class="fa fa-trash"></i></a>
	        					@endif
	        			</div>
	        			</div>
	        			<div class="form-group">
	        				<label>Target New Window</label>
                    		<div class="i-checks"><label> <input name="target" type="checkbox" {{$item->target==true?'checked':''}}> <i></i> Active </label></div>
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
<script type="text/javascript">
	$(document).ready(function(){
		$('.item_type').on('change',function(e){
	      var id = $(this).val();
	      if($(this).val()==0){
	        $('.itemslist').empty();
	      }
	      var url ='{{url('admin/menus/items/list/')}}' + '/'+id;
	      $.get(url,function(data){
	        $('.itemslist').empty();
	        $('.itemslist').append(data);   
	      });
	    });
	});
</script>
@endpush