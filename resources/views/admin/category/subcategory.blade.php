@foreach($subcategories as $d)
<option value="{{$d->id}}">{{str_repeat('-',$i)}} {{$d->name}}</option>
@if(count(App\Catagory::where('parent_id',$d->id)->get()))
@include('admin.category.subcategory',['subcategories' => App\Catagory::where('parent_id',$d->id)->get(),'i'=>$i+1])
@endif
@endforeach