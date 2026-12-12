@extends('layouts.adminlayouts.app')
@section('title')
<title>Brands | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
            <h5>All Brands</h5>
        </div>
      <div class="ibox-content">
        @include('alerts')
        <div class="row">
          <div class="col-md-6">
            <div class="" style="border: 1px solid #f5f5f6;padding: 5px;">
              <form action="{{route('admin.brands_post')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                  <label>Brand name</label>
                   @if ($errors->has('name'))
                      <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                    @endif
                  <input type="text" name="name" class="form-control" placeholder="Enter Your Brand Name">
                </div>
                <div class="form-group">
                  <label>Brand Link</label>
                   @if ($errors->has('link'))
                      <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
                    @endif
                  <input type="text" name="link" class="form-control" placeholder="Enter Brand Link">
                </div>
                <div class="form-group">
                  <label>Brand Logo (100X70)</label>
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
                 <textarea name="description">{!!old('description')!!}</textarea>
                <script>
                        CKEDITOR.replace( 'description' );
                </script>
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
                                <th>Brands</th>
                                <th style="width: 30%">Logo</th>
                                <th style="width: 30%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($brands as $key=>$brand)
                            <tr>
                                <td> {{$brand->name}}</td>
                                <td>
                                  @if($brand->logo==null)
                                  <p>No Logo</p>
                                  @else
                                  <img src="{{asset('images/'.$brand->logo)}}" width="70px;">
                                  @endif
                                </td>
                                <td>

                                <a href="{{route('admin.brands_edit',$brand->id)}}" class="btn btn-sm btn-info">Edit</a>


                                <a href="#deleteModal{{$brand->id}}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>

                                    <!-- Modal -->
                              <div class="modal fade" id="deleteModal{{$brand->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                      <a href="{{route('admin.brands_delete',$brand->id)}}" class="btn btn-primary">Yes</a>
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