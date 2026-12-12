@extends('layouts.adminlayouts.app')
@section('title')
<title>Menu Items | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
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
	ul#itemtlists2 {
    padding-left: 10px;
	}
	ul#itemtlists3 {
    padding-left: 10px;
	}
	.itemsall{
		border: 1px solid #e5e6e7;
    	padding: 10px;
    	height: 300px;
    	overflow: auto;
	}
	.itemsall ul {
    padding: 0;
    margin: 0;
	}
	.itemsall ul li {
    list-style: none;
	}
	.menumanage{
		float: right;
	}
	@media only screen and (max-width: 600px) {
	  .menumanage{
		float: none;
		margin-top:5px;
		display: block; 
		}
	}
</style>
@endpush
@section('contents')
<div class="row">
    <div class="ibox">
        <div class="ibox-title">
        	<span class="pull-right"><a href="{{route('admin.menus')}}" class="btn btn-sm btn-primary">Back</a></span>
            <h5>Menu Items</h5>
        </div>
      	<div class="ibox-content">
	        <div class="row">
	        	<div class="col-md-4">
	        		<form action="{{route('admin.menus_items_post')}}" method="post" enctype="multipart/form-data">
	        			@csrf
	        		<input type="hidden" name="menu_id" value="{{$menu->id}}">
	        		<input type="hidden" name="menu_lavel" value="First Lavel">
	        		<div style="border: 1px solid #e3e3f4;padding: 5px;">
	        			<h3 style="padding: 5px;border-bottom: 1px solid #e3e3f4;">Custom Link</h3>
	        			<div class="form-group">
	        				<label>Menu Name</label>
	        				@if ($errors->has('name'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
	                         @endif
	        				<input type="text" name="name" value="{{old('name')}}" class="form-control" placeholder="Enter Name">
	        			</div>
	        			<div class="form-group">
	        				<label>Menu Link</label>
	        				@if ($errors->has('link'))
	                              <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
	                         @endif
	        				<input type="text" name="link" value="{{old('link')}}" class="form-control" placeholder="Enter Link">
	        			</div>
	        			<hr>
	        			<h3 style="padding: 5px;border-bottom: 1px solid #e3e3f4;">Page Link</h3>
	        			<div class="form-group">
			                <div>
				                <select name="page[]" data-placeholder="Choose a Pages..." class="chosen-select" multiple style="width:350px;" tabindex="4">
				               	@foreach(App\Page::where('status',true)->get() as $page)
				                <option value="{{$page->id}}">{{$page->name}}</option>
				                @endforeach
				            	</select>
			            	</div>
		            	</div>
		            	<hr>
		            	<h3 style="padding: 5px;border-bottom: 1px solid #e3e3f4;">Category Link</h3>
		            	 <div class="form-group">
			                <div>
				                <select name="catagory[]" data-placeholder="Choose a Catagories..." class="chosen-select" multiple style="width:350px;" tabindex="4">
				               	@foreach(App\Catagory::get() as $ctg)
				                <option value="{{$ctg->id}}">{{$ctg->name}}</option>
				                @endforeach
				            	</select>
			            	</div>
		            	</div>
	        			<div style="padding: 0px 0px 30px 0px;">
                            <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Submit</strong></button>
                      </div>
	        		</div>	
	        	</form>
	        	</div>
	        	<div class="col-md-8">
	        		<div>
	        			<h4><strong>{{$menu->name}} </strong>Lavel</h4>
	        		</div>
	        		@if(count($items))
	        		<form action="{{route('admin.menus_items_serialized')}}" method="post">
	        			@csrf
	        		<div class="listmenu">
	        			<ul id="sortable">
	        				@foreach($items as $key=>$item)
	        				<li><div>
	        					<input type="hidden" name="id[]" value="{{$item->id}}">
	        						@if(!$item->icon_image==null)
		        					<span><img src="{{asset('images/catagory/'.$item->icon_image)}}" width="25px"></span>
		        					@else
		        					<span><i class="{{$item->icon}}"></i></span>
		        					@endif
	        						{{$item->name}}
	        						@if($item->item_type==1)
	        						<span style="color: #d8d8d8;">(Page)</span>
	        						@elseif($item->item_type==2)
	        						<span style="color: #d8d8d8;">(Catagory)</span>
	        						@else
	        						<span style="color: #d8d8d8;">(Custom)</span>
	        						@endif
	        					<strong>Sub: {{App\MenuItem::where('menu_lavel_id',$item->id)->count()}}</strong>
	        					<span class="menumanage"><a href="{{route('admin.menus_items_edit',$item->id)}}" style="margin: 0 10px;color: #7bdc00;"><i class="fa fa-edit"></i></a> <a href="{{route('admin.menus_items_subitems',$item->id)}}" style="margin: 0 10px;" ><i class="fa fa-plus"></i></a> 

	        					<a href="" style="margin: 0 10px;color: red;" data-toggle="modal" data-target="#exampleModal{{$item->id}}"><i class="fa fa-trash"></i></a>


			                      <!-- Modal -->
			                      <div class="modal fade" id="exampleModal{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
			                              <a href="{{route('admin.menus_items_delete',$item->id)}}" class="btn btn-primary">Yes</a>
			                            </div>
			                          </div>
			                        </div>
			                      </div>

	        					<span>
	        					</div>
	        				</li>
	        				@endforeach
	        			</ul>
	        			<hr>
		        		<div class="form-group"> 
		        			<button type="submit" class="btn btn-success">Update</button>
		        		</div>
	        		</div>
	        		</form>
	        		@else
	        		<p>No Menu Items</p>
	        		@endif
	        		<a href="{{route('admin.menus_view',$menu->id)}}" target="_blank" class="btn btn-primary"> {{$menu->name}} View</a>
	        	</div>
	        </div>
    	</div>
	</div>
</div>

@endsection
@push('js')

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script>
  $( function() {
    $( "#sortable" ).sortable();
    $( "#sortable" ).disableSelection();
  } );
  </script>
  <script>
  $( function() {
    $( "#sortable1" ).sortable();
    $( "#sortable1" ).disableSelection();
  } );
  </script>
  <script>
  $( function() {
    $( "#sortable2" ).sortable();
    $( "#sortable2" ).disableSelection();
  } );
  </script>
    <script>
  $( function() {
    $( "#sortable3" ).sortable();
    $( "#sortable3" ).disableSelection();
  } );
  </script>
    <script>
  $( function() {
    $( "#sortable4" ).sortable();
    $( "#sortable4" ).disableSelection();
  } );
  </script>
    <script>
  $( function() {
    $( "#sortable5" ).sortable();
    $( "#sortable5" ).disableSelection();
  } );
  </script>
   <script>
  $( function() {
    $( "#draggable" ).draggable();
    $( "#droppable" ).droppable({
      drop: function( event, ui ) {
        $( this )
          .addClass( "ui-state-highlight" )
          .find( "li" )
            .html( "Dropped!" );
      }
    });
  } );
  </script>
@endpush