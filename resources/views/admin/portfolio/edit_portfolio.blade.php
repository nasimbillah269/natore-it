@extends('layouts.adminlayouts.app')
@section('title')
<title>Update Portfolio | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
            <h5>Update Portfolio</h5>
            <span class="pull-right"><a href="{{route('admin.portfolio')}}" class="btn btn-sm btn-success">Back</a></span>
        </div>
      <div class="ibox-content">
          
        @include('alerts')
            <div class="row">
                <div class="col-md-12">
                    <form action="{{route('admin.portfolio_add',$portfolio->id)}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                      @if ($errors->has('images'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('images') }}</p>
                                      @endif
                                    <input type="file" name="images[]" class="form-control" multiple="multiple" required="">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                      @if ($errors->has('link'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
                                      @endif
                                    <input type="text" name="link" value="{{old('link')}}" class="form-control" Placeholder="Enter Link">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                      @if ($errors->has('title'))
                                          <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                                      @endif
                                    <input type="text" name="title" value="{{old('title')}}" class="form-control" Placeholder="Enter Title">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <button type="submit" class="btn btn-success">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-12">
                    <table class="table table-bordered">
                        <tr>
                            <th>Image</th>
                            <th width="40%">Update</th>
                            <th width="30%">Action</th>
                        </tr>
                        @foreach($images as $image)
                        <tr>
                            <td>
                                <img src="{{asset('images/media/'.$image->image)}}" width="100px">
                            </td>
                            <td>
                                <span><strong>Name: </strong>{{$image->title}}</span><br>
                                <span><strong>Link: </strong>{{$image->link}}</span><br>
                            </td>
                            <td>
                                <a href="{{route('admin.portfolio_image_edit',$image->id)}}" class="btn btn-sm btn-info">Edit</a>
                                <a href="#deleteModal{{$image->id}}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>
                                <!-- Modal -->
                                <div class="modal fade" id="deleteModal{{$image->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                        <a href="{{route('admin.portfolio_image_delete',$image->id)}}" class="btn btn-primary">Yes</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>  
                            </td>
                        </tr>
                        
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
@push('js')
@endpush