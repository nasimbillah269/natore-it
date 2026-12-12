@foreach($subcategories as $d)
@if($d->id==$catagory->id) @else
<option value="{{$d->id}}" {{$d->id==$catagory->parent_id?'selected':''}}>{{str_repeat('-',$i)}} {{$d->name}}</option>
@if(count(App\Catagory::where('parent_id',$d->id)->get()))
@include('admin.category.edit_subcategory',['subcategories' => App\Catagory::where('parent_id',$d->id)->get(),'i'=>$i+1])
@endif
@endif

@endforeach