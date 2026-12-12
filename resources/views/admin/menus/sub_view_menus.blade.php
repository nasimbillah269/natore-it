<ul id="itemtlists2">
	@foreach($submenus as $item)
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
	@include('admin.menus.sub_view_menus',['submenus' => App\MenuItem::where('menu_lavel_id',$item->id)->orderBy('serialized', 'asc')->get(),'i'=>$i+1])
	@endif
	@endforeach
</ul>
