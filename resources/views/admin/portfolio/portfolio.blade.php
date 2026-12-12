@extends('layouts.adminlayouts.app')
@section('title')
<title>Portfolio | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
            <h5>All Portfolio</h5>
            <span class="pull-right">
                <a href="{{route('admin.portfolio_add')}}" class="btn btn-sm btn-success">Add Portfolio</a>
                <button type="button" data-toggle="modal" data-target="#ctgModal" class="btn btn-sm btn-primary">Category</button>
            </span>
        </div>
      <div class="ibox-content">
        @include('alerts')
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tr>
                            <th>Image</th>
                            <th width="30%">Update</th>
                            <th width="20%">Category</th>
                            <th width="30%">Action</th>
                        </tr>
                        @foreach($portfolios as $portfolio)
                        <tr>
                            <td>
                                <img src="{{asset('images/media/'.$portfolio->image)}}" width="100px">
                            </td>
                            <td>
                                <span><strong>Name: </strong>{{$portfolio->title}}</span><br>
                                <span><strong>Link: </strong>{{$portfolio->link}}</span><br>
                                <span><strong>Status: </strong>{{$portfolio->status}}</span><br>
                                <span><strong>Date: </strong>{{$portfolio->created_at->format('d-m-Y')}}</span><br>
                            </td>
                            <td>
                                @foreach($portfolio->portfolioCtgs as $pctg)
                                @if($ctg =App\Catagory::find($pctg->catagory_id))
                                <span class="badge badge-success">{{$ctg->name}}</span>
                                @endif
                                @endforeach
                            </td>
                            <td>
                                <a href="{{route('admin.portfolio_image_edit',$portfolio->id)}}" class="btn btn-sm btn-info">Edit</a>
                                <a href="#deleteModal{{$portfolio->id}}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>
                                <!-- Modal -->
                                <div class="modal fade" id="deleteModal{{$portfolio->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                        <a href="{{route('admin.portfolio_image_delete',$portfolio->id)}}" class="btn btn-primary">Yes</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>  
                            </td>
                        </tr>
                        @endforeach
                    </table>
                    {{$portfolios->links()}}
                </div>
            </div>
        </div>
    </div>
</div>




<!-- Modal -->
<div class="modal fade" id="ctgModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Categories</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          
        <h4>Add Category</h4>
        <form action="{{route('admin.categoryPortfolioAction','create')}}" method="post">
            @csrf
        <div class="row">
            <div class="col-md-8">
                <input type="text" name="name" value="" placeholder="Enter name" class="form-control form-control-sm" required="">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-success">Add</button>
            </div>
        </div>
        </form>
        <hr>
        <h4>Category List</h4>
        <form action="{{route('admin.categoryPortfolioAction','update')}}" method="post">
            @csrf
        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <td>SL</td>
                    <td>Title</td>
                    <td>Date</td>
                    <td>Status</td>
                    <td>Delete</td>
                </tr>
                @foreach($categories as $ii=>$ctg)
                <tr>
                    <td>{{$ii+1}}
                    <input type="hidden" name="dataIds[]" value="{{$ctg->id}}">
                    </td>
                    <td style="padding:3px;">
                        <input type="text" name="name[]" value="{{$ctg->name}}" class="form-control form-control-sm" placeholder="Enter Title">
                    </td>
                    <td style="padding:3px;">
                        <input type="date" name="created_at[]" value="{{$ctg->created_at->format('Y-m-d')}}" class="form-control form-control-sm" >
                    </td>
                    <td style="padding:3px;">
                        <select name="status[]" class="form-control form-control-sm">
                            <option value="1" {{$ctg->status==true?'selected':''}} >Active</option>
                            <option value="0" {{$ctg->status==false?'selected':''}}>Inactive</option>
                        </select>
                    </td>
                    <td>
                        <input type="checkbox" name="deleted[]" value="{{$ctg->id}}">
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>



@endsection
@push('js')
<script type="text/javascript">
  $(document).ready(function(){
    $('#checkall').click(function() {
        var checked = $(this).prop('checked');
        $('input:checkbox').prop('checked', checked);
      });
  });
</script>
@endpush