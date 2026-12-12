<ul>
  @foreach($subcategories as $subctg)
  <li><li><div class="i-checks"><label> <input name="catagoryid[]" value="{{$subctg->id}}" type="checkbox"> <i></i> {{$subctg->name}}</label></div></li></li>
  	@if(count(App\Catagory::where('parent_id',$subctg->id)->get()))
	@include('admin.posts.posts_new_subctg',['subcategories' => App\Catagory::where('parent_id',$subctg->id)->get(),'i'=>$i+1])
	@endif
  @endforeach
</ul>