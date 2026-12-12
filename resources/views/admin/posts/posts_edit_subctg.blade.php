<ul>
  @foreach($subcategories as $subctg)
  <li><li><div class="i-checks"><label> <input name="catagoryid[]" value="{{$subctg->id}}" type="checkbox" @foreach($postctgs as $postctg) {{$postctg->catagory_id==$subctg->id?'checked':''}}  @endforeach > <i></i> {{$subctg->name}}</label></div></li></li>
  @include('admin.posts.posts_edit_subctg',['subcategories' => App\Catagory::where('parent_id',$subctg->id)->get(),'i'=>$i+1])
  @endforeach
</ul>