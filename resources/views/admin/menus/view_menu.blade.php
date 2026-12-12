@extends('layouts.adminlayouts.app')
@section('title')
<title>View Menu | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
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
            <h5>{{$menu->name}} View</h5>
        </div>
      	<div class="ibox-content">
	        <div class="row">
	        	<div class="col-md-8">
	        		<div class="listmenu">
	        			<ul id="itemtlists">
	        				@foreach($items as $key=>$item)
	        				<li>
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
	        				</li>
	        				@if(count(App\MenuItem::where('menu_lavel_id',$item->id)->get()))
							@include('admin.menus.sub_view_menus',['submenus' => App\MenuItem::where('menu_lavel_id',$item->id)->orderBy('serialized', 'asc')->get(),'i'=>1])
							@endif
	        				@endforeach
	        			</ul>
	        		</div>
	        	</div>
	        </div>
    	</div>
	</div>
</div>

@endsection
@push('js')

@endpush