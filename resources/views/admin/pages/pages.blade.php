@extends('layouts.adminlayouts.app')
@section('title','All Users')
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          @isset(json_decode(Auth::user()->permission->permission, true)['pages']['add'])
          <span class="pull-right"><a href="{{route('admin.pages_new')}}" class="btn btn-sm btn-primary">New Page</a></span>
          @endisset
            <h5>All Pages</h5>
        </div>
      <div class="ibox-content">
        @include('alerts')
        <div class="table-responsive">
                <table class="table table-bordered table-hover dataTables-example">
                            <thead>
                            <tr>
                                <th style="width: 10%">S:L</th>
                                <th>Name</th>
                                <th style="width: 20%">Author</th>
                                <th style="width: 20%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($pages as $key=>$page)
                            <tr>
                                <td><strong>ID: </strong> {{$key+1}} 
                          @if($page->status==true)
                          <i class="fa fa-check-circle" style="font-size: 18px;color: #1ab394;"></i>
                          @else
                          <i class="fa fa-times-circle" style="font-size: 18px;color: #ed5565;"></i>
                          @endif</td>
                                <td><a href="" target="_blank"> {{$page->name}} </a></td>
                                <td>Admin</td>
                                <td>
                                @isset(json_decode(Auth::user()->permission->permission, true)['pages']['edit'])
                                <a href="{{route('admin.pages_edit',$page->id)}}" class="btn btn-sm btn-info">Edit</a>
                                @endisset
                                @isset(json_decode(Auth::user()->permission->permission, true)['pages']['delete'])
                                @if($page->id==1 | $page->id==2) @else
                                <a  class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal{{$page->id}}">Delete</a>
                                <!-- Modal -->
                                <div class="modal fade" id="deleteModal{{$page->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                        <a href="{{route('admin.pages_delete',$page->id)}}" class="btn btn-primary">Yes</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                @endif
                                @endisset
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