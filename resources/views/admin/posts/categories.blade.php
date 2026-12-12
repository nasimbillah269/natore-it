@extends('layouts.adminlayouts.app')
@section('title')
<title>Category | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.posts_categories_add')}}" class="btn btn-sm btn-primary">Add Catagories</a></span>
            <h5>Post Catagories</h5>
        </div>
      <div class="ibox-content">
         @include('alerts')
        <form action="{{route('admin.categories_alldelete')}}" method="post">
          @csrf
        <div class="table-responsive">
                    <div class="row" style="margin: 0;">
                      <div class="col-md-4">
                        <div class="row">
                            <div class="col-md-8" style="padding: 5px;">
                              <div style="display: inline-block;">
                              <label>
                              <input class="checkbox" type="checkbox" name="checkall" id="checkall" style="display: inline-block;"> All
                              </label>
                              </div>
                              <select class="form-control" name="action" style="display: inline-block;width: 80%;" required="">
                                  <option value="">Select Option</option>
                                  <option value="1">Status Active</option>
                                  <option value="2">Status Inactive</option>
                                  <option value="3">Delete</option>
                              </select>
                              
                          </div>
                          <div class="col-md-4" style="padding: 5px;">
                            <button class="btn btn-danger" type="submit">Action</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <table class="table table-striped table-bordered table-hover dataTables-example" >
                    <thead>
                    <tr>
                        <th width="10%">SL</th>
                        <th>Catagory Name</th>
                        <th width="25%">Parent ID</th>
                        <th width="10%">Image</th>
                        <th width="10%">Status</th>
                        <th width="15%">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($catagoies as $i=>$catagory)
                    <tr>
                        <td>
                           <strong>{{$i+1}}</strong> <input class="checkbox" type="checkbox" name="checkid[]" value="{{$catagory->id}}">
                        </td>
                        <td>
                          <span>{{$catagory->name}}</span>
                          <span style="color: #cacaca;"><br><strong>Slug:</strong> {{$catagory->slug}}</span>
                        </td>
                        <td>
                          @if($parentid =App\catagory::find($catagory->parent_id))
                          <span>{{$parentid->name}}</span>
                          @else
                          <span>Parent ID</span>
                          @endif
                        </td>
                        <td style="padding: 1px;">
                          @if($catagory->image==null)
                          <span>No Image</span>
                          @else
                          <img src="{{asset('images/catagory/'.$catagory->image)}}" width="80px">
                          @endif
                        </td>
                        <td>
                           @if($catagory->status==true)
                           <span><i class="fa fa-check"></i></span>
                           @else
                           <span><i class="fa fa-times"></i></span>
                           @endif
                           @if($catagory->fetured==true)
                           <span><i class="fa fa-star"></i></span>
                           @endif
                           @if($user =App\User::find($catagory->author_id))
                          <br><span>{{$user->name}}</span>
                          @endif
                        </td>
                        <td class="center">
                          <a href="{{route('admin.posts_categories_edit',$catagory->id)}}" class="btn btn-sm btn-info">Edit</a>
                          <a  class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{$catagory->id}}">Delete</a>
                          <!-- Modal -->
                          <div class="modal fade" id="deleteModal{{$catagory->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                  <a href="{{route('admin.categories_delete',$catagory->id)}}" class="btn btn-primary">Yes</a>
                                </div>
                              </div>
                            </div>
                          </div>
                      </td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <th width="10%">SL</th>
                        <th>Catagory Name</th>
                        <th width="25%">Parent ID</th>
                        <th width="10%">Image</th>
                        <th width="10%">Status</th>
                        <th width="15%">Action</th>
                    </tr>
                    </tfoot>
                    </table>
                </div>
          </form>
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
    $('.clicksub').click(function(){
      var id = $(this).data('id');
      var url ='{{url('admin/attribute/catagory/sub')}}' + '/'+id;
          $.get(url, function (data) {
            $('#subctgsuccess').empty();
            $('#subctgsuccess').append(data);
          });
    });
    $('#catagory').on('change',function(e){
      var id = $(this).val();
      if($(this).val()==''){
        $('#subcatagory').empty();
      }
      var url ='{{url('admin/products/catagory/more/')}}' + '/'+id;
      $.get(url,function(data){
        $('#subcatagory').empty();
        $('#subcatagory').append(data);   
      });
    });


  });
</script>
@endpush