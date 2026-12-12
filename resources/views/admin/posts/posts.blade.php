@extends('layouts.adminlayouts.app')
@section('title')
<title>All Posts | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.posts_new')}}" class="btn btn-sm btn-primary">New Post</a></span>
            <h5>All Posts</h5>
        </div>
      <div class="ibox-content">
        @include('alerts')
         <form action="{{route('admin.posts_alldelete')}}" method="post">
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
                        <th>Post Name</th>
                        <th width="15%">Catagory</th>
                        <th width="15%">Author & Date</th>
                        <th width="20%">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($posts as $i=>$post)
                    <tr>
                        <td> {{$i+1}} <label><input type="checkbox" name="checkid[]" value="{{$post->id}}" > <strong>ID: </strong></label>
                        </td>
                        <td><a href="#" target="_blank">{{$post->name}}</a><br>@if($post->status==true)
                          <i class="fa fa-check-circle" style="font-size: 18px;color: #1ab394;"></i>
                          @else
                          <i class="fa fa-times-circle" style="font-size: 18px;color: #ed5565;"></i>
                          @endif <i class="fa fa-eye" style="font-size: 18px;color: #1ab394;"></i> {{$post->view}}</td>
                        <td>
                          @foreach(App\post_catagory::where('post_id',$post->id)->get() as $ctg)
                          @if($ctgh =App\Catagory::find($ctg->catagory_id))
                          <a href="">{{$ctgh->name}}, </a>
                          @endif
                          @endforeach
                          

                        </td>
                        <td>
                          @if($user =App\User::find($post->author_id))
                          <span>{{$user->permission->name}}</span>
                          @endif
                          <br>
                          <span>{{$post->created_at->format('d-d-Y')}}</span>
                        </td>
                        <td class="center">
                          
                            <a href="{{route('admin.posts_edit',$post->id)}}" class="btn btn-sm btn-info">Edit</a>

                          <a  class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{$post->id}}">Delete</a>
                                <!-- Modal -->
                                <div class="modal fade" id="deleteModal{{$post->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                        <a href="{{route('admin.posts_delete',$post->id)}}" class="btn btn-primary">Yes</a>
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
                        <th width="10%">ID</th>
                        <th>Post Name</th>
                        <th width="15%">Catagory</th>
                        <th width="15%">Author & Date</th>
                        <th width="20%">Action</th>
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
  });
</script>
@endpush