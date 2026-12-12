@extends('layouts.adminlayouts.app')
@section('title')
<title>Reviews | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          @isset(json_decode(Auth::user()->permission->permission, true)['services']['add'])
          <span class="pull-right"><a href="{{route('admin.services_new')}}" class="btn btn-sm btn-primary">New Review</a></span>
          @endisset
            <h5>All Reviews</h5>
        </div>
      <div class="ibox-content">
          
        @include('alerts')
         <form action="{{route('admin.services_alldelete')}}" method="post">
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
            
                <table class="table table-bordered table-hover dataTables-example">
                            <thead>
                            <tr>
                                <th style="width: 10%">S:L</th>
                                <th>Title</th>
                                <th style="width: 15%">name</th>
                                <th style="width: 15%">Star</th>
                                <th style="width: 20%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($services as $key=>$service)
                            <tr>
                                <td> 
                                <strong>{{$key+1}}</strong>
                                <label><input type="checkbox" name="checkid[]" value="{{$service->id}}" ></label>
                                </td>
                                <td> {{$service->title}}<br>
                                  @if($service->status==true)
                                  <i class="fa fa-check-circle" style="font-size: 15px;color: #1ab394;"></i>
                                  @else
                                  <i class="fa fa-times-circle" style="font-size: 15px;color: #ed5565;"></i>
                                  @endif
                                  
                                  @if($service->fetured==true)
                                  <i class="fa fa-star" style="font-size: 15px;color: #ff9800;"></i>
                                  @endif
                                  
                                </td>
                                <td>
                                 <span>{{$service->name}}</span>
                                </td>
                                <td>{{number_format($service->star,1)}} Rating</td>
                                <td>
                                @isset(json_decode(Auth::user()->permission->permission, true)['services']['edit'])
                                <a href="{{route('admin.services_edit',$service->id)}}" class="btn btn-info">Edit</a>
                                @endisset
                                @isset(json_decode(Auth::user()->permission->permission, true)['services']['delete'])
                                <a href="#deleteModal{{$service->id}}" class="btn btn-danger" data-toggle="modal">Delete</a>
                                <!-- Modal -->
                                <div class="modal fade" id="deleteModal{{$service->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                        <a href="{{route('admin.services_delete',$service->id)}}" class="btn btn-primary">Yes</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                
                                @endisset
                                </td>
                            </tr>
                           @endforeach
                            </tbody>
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