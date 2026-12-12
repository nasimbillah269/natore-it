@extends('layouts.adminlayouts.app')
@section('title')
<title>Edit Slider | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
          @isset(json_decode(Auth::user()->permission->permission, true)['sliders']['list'])
            <span class="pull-right"><a href="{{route('admin.slider')}}" class="btn btn-sm btn-primary" >BACK</a></span>
            @endisset
            <h5>Slider Update </h5>
        </div>
        <div class="ibox-content">
              <div class="row">
                <div class="col-lg-6">
                  @include('alerts')
                  <div style="border: 1px solid #e3e3f4;padding: 5px;">
                    @if($slider->image==null)
                    <p>NO IMAGE</p>
                    @else
                    <img src="{{asset('images/'.$slider->image)}}" width="100%" border="1px solid gray;" >
                    @endif
                    <hr>
                    <form role="form" action="{{route('admin.slider_update',$slider->id)}}" method="post" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group">
                        <label>Slider Title</label>
                         @if ($errors->has('title'))
                            <p style="color: red;margin: 0;">{{ $errors->first('title') }}</p>
                        @endif
                        <input name="title" type="text" value="{{$slider->title}}" class="form-control" />
                      </div>
                                            <div class="form-group">
                        <label>Slider Sub-Title</label>
                         @if ($errors->has('subtitle'))
                            <p style="color: red;margin: 0;">{{ $errors->first('subtitle') }}</p>
                        @endif
                        <input name="subtitle" type="text" value="{{$slider->subtitle}}" class="form-control" />
                      </div>
                      <div class="form-group">
                        <label>Texts</label>
                         @if ($errors->has('texts'))
                            <p style="color: red;margin: 0;">{{ $errors->first('texts') }}</p>
                        @endif
                        <textarea name="texts" class="form-control">{!!$slider->texts!!}</textarea>
                      </div>
                      <div class="form-group">
                        <label>Button Link</label>
                         @if ($errors->has('link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('link') }}</p>
                        @endif
                        <input name="link" type="text" value="{{$slider->link}}" class="form-control" />
                      </div>
                      <div class="form-group">
                        <label>Button Text</label>
                         @if ($errors->has('button_text'))
                            <p style="color: red;margin: 0;">{{ $errors->first('button_text') }}</p>
                        @endif
                        <input name="button_text" type="text" value="{{$slider->button_text}}" class="form-control" />
                      </div>
                      <div class="form-group">
                        <label>Upload Image (1500X600)</label>
                         @if ($errors->has('slider'))
                            <p style="color: red;margin: 0;">{{ $errors->first('slider') }}</p>
                        @endif
                        <input name="slider" type="file" class="form-control"/>
                      </div>

                      <div style="padding: 0px 0px 30px 0px;">
                          <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Update</strong></button>
                      </div>
                  </form>
                  </div>

                </div>

              </div>

        </div>
    </div>
</div>


@endsection
@push('js')
@endpush