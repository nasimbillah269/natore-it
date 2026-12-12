@extends('layouts.adminlayouts.app')
@section('title')
<title>Sliders | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">

            <h5>Sliders </h5>
        </div>
        <div class="ibox-content">
              <div class="row">
                <div class="col-lg-8">
                  @include('alerts')
                   <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th style="width: 10%">S:L</th>
                                <th>Title</th>
                                <th style="width: 30%">Image</th>
                                <th style="width: 20%">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($slider as $key=>$d)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td>{{$d->title}}</td>
                                <td>
                                  @if($d->image==null)
                                  <p>NO IMAGE</p>
                                  @else
                                  <img src="{{asset('images/'.$d->image)}}" width="100%" border="1px solid gray;" >
                                  @endif
                                  </td>
                                <td>
                                  @isset(json_decode(Auth::user()->permission->permission, true)['sliders']['edit'])
                                  <a href="{{route('admin.slider_edit',$d->id)}}" class="btn  btn-info">Edit</a>
                                  @endisset
                                  @isset(json_decode(Auth::user()->permission->permission, true)['sliders']['delete'])
                                  <a href="#deleteModal{{$d->id}}" class="btn  btn-danger" data-toggle="modal">Delete</a>

                                  <!-- Modal -->
                                  <div class="modal fade" id="deleteModal{{$d->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                          <a href="{{route('admin.slider_delete',$d->id)}}" class="btn btn-primary">Yes</a>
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
                @isset(json_decode(Auth::user()->permission->permission, true)['sliders']['add'])
                <div class="col-lg-4">
                  
                  <div style="border: 1px solid #e3e3f4;padding: 5px;">

                    <h2>Add Slider Image</h2>
                    <form role="form" action="{{route('admin.slider_create')}}" method="post" enctype="multipart/form-data">
                      @csrf

                      <div class="form-group">
                        <label>Slider Title</label>
                         @if ($errors->has('title'))
                            <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                        @endif
                        <input name="title" type="text" value="{{old('title')}}" class="form-control" />
                      </div>
                                            <div class="form-group">
                        <label>Slider Sub-Title</label>
                         @if ($errors->has('subtitle'))
                            <p style="color: red;margin: 0;">{{ $errors->first('subtitle') }}</p>
                        @endif
                        <input name="subtitle" type="text" value="{{old('subtitle')}}" class="form-control" />
                      </div>
                      <div class="form-group">
                        <label>Texts</label>
                         @if ($errors->has('texts'))
                            <p style="color: red;margin: 0;">{{ $errors->first('texts') }}</p>
                        @endif
                        <textarea name="texts" class="form-control">{!!old('texts')!!}</textarea>
                      </div>
                      <div class="form-group">
                        <label>Button Link</label>
                         @if ($errors->has('link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
                        @endif
                        <input name="link" type="text" value="{{old('link')}}" class="form-control" />
                      </div>
                      <div class="form-group">
                        <label>Button Text</label>
                         @if ($errors->has('button_text'))
                            <p style="color: red;margin: 0;">{{ $errors->first('button_text') }}</p>
                        @endif
                        <input name="button_text" type="text" value="{{old('button_text')}}" class="form-control" />
                      </div>
                      <div class="form-group">
                        <label>Slider Image (1500X600)</label>
                         @if ($errors->has('slider'))
                              <p style="color: red;margin: 0;">{{ $errors->first('slider') }}</p>
                          @endif
                        <input name="slider" type="file" class="form-control" required="" />
                      </div>

                      <div style="padding: 0px 0px 30px 0px;">
                          <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Submit</strong></button>
                      </div>
                  </form>
                  </div>

                </div>
                @endisset
              </div>

        </div>
    </div>
</div>


@endsection
@push('js')
@endpush