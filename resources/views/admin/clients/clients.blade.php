@extends('layouts.adminlayouts.app')
@section('title')
<title>Clients | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')

@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
            <h5>All Clients</h5>
        </div>
      <div class="ibox-content">
        @include('alerts')
        <div class="row">
          <div class="col-md-6">
            <div class="" style="border: 1px solid #f5f5f6;padding: 5px;">
              <form action="{{route('admin.clients_post')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label>Client name</label>
                   @if ($errors->has('name'))
                      <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                    @endif
                  <input type="text" name="name" class="form-control" placeholder="Enter Your Client Name">
                </div>
                <div class="form-group">
                  <label>Client Logo (100X100)</label>
                    @if ($errors->has('logo'))
                      <p style="color: red;margin: 0;">{{ $errors->first('logo') }}</p>
                    @endif
                    <input type="file" name="logo" class="form-control" >
                  </div>
                <div class="form-group">
                  <label>Description</label>
                  @if ($errors->has('description'))
                      <p style="color: red;margin: 0;">{{ $errors->first('description') }}</p>
                    @endif
                 <textarea name="descriptiond" class="form-control">{!!old('description')!!}</textarea>
                </div>
                <div class="row">
                  <div class="form-group col-md-6">
                    <label>Fetured</label>
                    <div class="i-checks"><label> <input name="fetured" type="checkbox" > <i></i> Active </label></div>
                  </div>
                  <div class="form-group col-md-6">
                    <label>Status</label>
                    <div class="i-checks"><label> <input name="status" type="checkbox" > <i></i> Active </label></div>
                  </div>
                </div>
                <div class="form-group">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>
              </form>
            </div>
          </div>
          <div class="col-md-6">
              <div class="table-responsive">
                <table class="table table-bordered table-hover">
                            <thead>
                            <tr>
                                <th>Clients</th>
                                <th style="width: 30%">Logo</th>
                                <th style="width: 30%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($clients as $key=>$client)
                            <tr>
                                <td> {{$client->name}}</td>
                                <td>
                                  @if($client->logo==null)
                                  <p>No Logo</p>
                                  @else
                                  <img src="{{asset('images/'.$client->logo)}}" width="70px;">
                                  @endif
                                </td>
                                <td>

                                <a href="{{route('admin.clients_edit',$client->id)}}" class="btn btn-sm btn-info">Edit</a>


                                <a href="#deleteModal{{$client->id}}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>

                                    <!-- Modal -->
                              <div class="modal fade" id="deleteModal{{$client->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                      <a href="{{route('admin.clients_delete',$client->id)}}" class="btn btn-primary">Yes</a>
                                    </div>
                                  </div>
                                </div>
                              </div>

                                </td>
                            </tr>
                           @endforeach
                            </tbody>
                        </table>
                </div> 
          </div>
          
        </div>
   
      </div>
    </div>
</div>


@endsection
@push('js')

@endpush