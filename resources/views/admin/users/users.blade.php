@extends('layouts.adminlayouts.app')
@section('title')
<title>Users | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          <span class="pull-right"><a href="{{route('admin.users_admin_new')}}" class="btn btn-sm btn-primary">New User</a></span>
            <h5>All Users</h5>
        </div>
      <div class="ibox-content">
        @include('alerts')
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th style="width: 10%">S:L</th>
                        <th>Name</th>
                        <th style="width: 25%">Email & Mobile</th>
                        <th style="width: 20%">Author</th>
                        <th style="width: 20%">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $i=>$user)
                    <tr>
                        <td>{{$user->serial}}</td>
                        <td>
                            <span>{{$user->name}}</span>
                            @if($user->status==true)
                            <br><span class="badge badge-success">Active</span>
                            @else
                            <br><span class="badge btn-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <span>
                            <i class="fa fa-envelope"></i> 
                            {{$user->email}}
                            </span>
                            @if(!$user->mobile==null)
                            <br>
                            <span>
                            <i class="fa fa-phone"></i>
                            {{$user->mobile}}
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($author =App\Permission::find($user->permission_id))
                            <span>{{$author->name}}</span><br>
                            @else
                            <span>Un-Authrized</span><br>
                            @endif
                            <span style="color: #cfcfcf;"><strong>Created</strong> {{$user->created_at->format('Y-m-d')}}</span>
                        </td>
                        <td>
                        
                        <a href="{{route('admin.users_admin_view',$user->id)}}" class="btn btn-sm btn-info">Profile</a>
                        @if(Auth::id() == $user->id)
                        
                        @else
                        <a href="#deleteModal{{$user->id}}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>

                         <!-- Modal -->
                          <div class="modal fade" id="deleteModal{{$user->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                  <a href="{{route('admin.users_delete',$user->id)}}" class="btn btn-primary">Yes</a>
                                </div>
                              </div>
                            </div>
                          </div>
                        @endif
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
                </div>
            </div>
    </div>
</div>


@endsection
@push('js')

@endpush