@extends('layouts.adminlayouts.app')
@section('title')
<title>Media | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">

            <h5>Media </h5>
        </div>
        <div class="ibox-content">
          <div>
                  @include('alerts')
          </div>
            <div class="row">
              <div class="col-md-12">
                <div style="border: 1px solid #e3e3f4;padding: 5px;">
                    <form role="form" action="{{route('admin.media_post')}}" method="post" enctype="multipart/form-data">
                      @csrf
                      <div class="row">
                       
                        <div class="form-group col-md-4">
                          <label>Title</label>
                           @if ($errors->has('title'))
                            <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                          @endif
                          <input name="title" type="text" multiple="" class="form-control" />
                        </div>
                        <div class="form-group col-md-4">
                          <label>Gallery Images</label>
                           @if ($errors->has('banner'))
                            <p style="color: red;margin: 0;">{{ $errors->first('banner') }}</p>
                          @endif
                          <input name="gallery[]" type="file" multiple="" class="form-control" required="" />
                        </div>
                        <div class="col-md-4" >
                          <label>Actions</label><br>
                          <button class="btn btn-sm btn-primary" type="submit"><strong>Submit</strong></button>
                      </div>
                      </div>
                  </form>

                  <div class="table-responsive">
                   <table class="table table-striped table-bordered table-hover dataTables-example">
                            <thead>
                            <tr>
                                <th style="width: 20%">Image</th>
                                <th>Image</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($images as $image)
                            <tr>
                              <td>
                                <div style="position: relative;">
                                <img src="{{asset('images/media/'.$image->image)}}" width="100%">
                              </div>
                                
                              </td>
                              <td>
                                <a href="{{route('admin.media_delete',$image->id)}}" style="color: red;"><i class="fa fa-trash"></i></a><hr>
                                <small>
                                  <pre style="font-size: 10px;padding: 8px;margin: 5px 0;">{{asset('images/media/'.$image->image)}}</pre>
                                </small>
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
</div>


@endsection
@push('js')
@endpush