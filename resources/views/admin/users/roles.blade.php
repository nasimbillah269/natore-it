@extends('layouts.adminlayouts.app')
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a class="btn btn-sm btn-primary" href="{{route('admin.users_roles_new')}}" >New Roles</a></span>
            <h5>Users Roles</h5>
        </div>
      <div class="ibox-content">
           <table class="table table-bordered table-hover">
               <tr>
                   <th width="15%">S:L</th>
                   <th>Role Name</th>
                   <th width="35%">
                       Action
                   </th>
               </tr>
               @foreach($permissions as $i=>$permission)
               <tr>
                   <td>{{$i+1}}</td>
                   <td>{{$permission->name}}</td>
                   <td>
                    <a href="{{route('admin.users_roles_edit',$permission->id)}}" class="btn btn-info btn-sm">edit</a>
                    @if($permission->id==1)
                    @else
            <a href="#deleteModal" class="btn btn-danger btn-sm" data-toggle="modal">Delete</a>

            <!-- Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <div class="modal-header" style="padding: 6px 15px;">
                    <a class="modal-title" id="exampleModalLabel">Confirmation</a>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body" style="padding: 6px 15px;">
                    <p>Are you sure want to Delete?</p>
                  </div>
                  <div class="modal-footer" style="padding: 6px 15px;">
                    <a href="#" style="padding: 2px 15px;" class="btn btn-info">Yes</a>
                  </div>
                </div>
              </div>
            </div>
            @endif
                   </td>
               </tr>
            @endforeach
           </table>
        </div>
    </div>
</div>


@endsection
@push('js')

@endpush