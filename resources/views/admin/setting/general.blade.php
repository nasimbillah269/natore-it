@extends('layouts.adminlayouts.app')
@section('title')
<title>Setting | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
        <h5>Setting </h5>
        </div>
        <div class="ibox-content">
          @include('alerts')
        <form  action="{{route('admin.setting_update')}}" method="post" enctype="multipart/form-data">
             @csrf
              <div class="row">
                <div class="col-lg-6">
                <div style="border: 1px solid #e3e3f4;padding: 5px;">
                    <div class="form-group">
                      <label>Website Name</label>
                      @if ($errors->has('name'))
                          <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                      @endif
                      <input type="text" name="name" value="{{$general->name}}" placeholder="Enter Website Name" class="form-control">
                    </div>
                    <div class="form-group">
                      <label>SubTitle (Optional)</label>
                      @if ($errors->has('subtitle'))
                          <p style="color: red;margin: 0;">{{ $errors->first('subtitle') }}</p>
                      @endif
                      <input type="text" name="subtitle" value="{{$general->subtitle}}"  placeholder="Enter SubTitle" class="form-control">
                    </div>
                    <div class="form-group">
                      <label>Meta keyword (, / keyword)</label>
                      @if ($errors->has('meta_key'))
                          <p style="color: red;margin: 0;">{{ $errors->first('meta_key') }}</p>
                      @endif
                      <textarea name="meta_key" placeholder="Enter Website Keyword Word" class="form-control">{!!$general->meta_key!!}</textarea>
                    </div>
                    <div class="form-group">
                      <label>Meta Description</label>
                      @if ($errors->has('meta_dsc'))
                          <p style="color: red;margin: 0;">{{ $errors->first('meta_dsc') }}</p>
                      @endif
                      <textarea name="meta_dsc" placeholder="Enter Website Description" class="form-control">{!!$general->meta_dsc!!}</textarea>
                    </div>
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label>Facebook Link</label>
                          @if ($errors->has('facebook_link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('facebook_link') }}</p>
                          @endif
                          <input name="facebook_link" type="text" value="{{$general->facebook_link}}" class="form-control"/>
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <label>Twitter Link</label>
                         @if ($errors->has('twitter_link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('twitter_link') }}</p>
                          @endif
                          <input name="twitter_link" type="text" value="{{$general->twitter_link}}" class="form-control"/>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label>Instagram Link</label>
                           @if ($errors->has('instagram_link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('instagram_link') }}</p>
                          @endif
                          <input name="instagram_link" type="text" value="{{$general->instagram_link}}" class="form-control"/>
                        </div>
                      </div>
                      <div class="col-lg-6">
                        <label>Linkdin Link</label>
                         @if ($errors->has('linkdin_link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('linkdin_link') }}</p>
                          @endif
                          <input name="linkdin_link" type="text" value="{{$general->linkdin_link}}" class="form-control"/>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="form-group">
                          <label>Youtube Link</label>
                           @if ($errors->has('youtube_link'))
                            <p style="color: red;margin: 0;">{{ $errors->first('youtube_link') }}</p>
                          @endif
                          <input name="youtube_link" type="text" value="{{$general->youtube_link}}" class="form-control"/>
                        </div>
                      </div>
                    </div>
                    <div style="padding: 0px 0px 30px 0px;">
                        <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Update</strong></button>
                    </div>
                </div>
                </div>
                <div class="col-lg-6">
                  <div style="border: 1px solid #e3e3f4;padding: 5px;">
                      <div class="row">
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Website Logo (200X60)</label>
                             @if ($errors->has('logo'))
                                <p style="color: red;margin: 0;">{{ $errors->first('logo') }}</p>
                              @endif
                            <input name="logo" type="file" class="form-control"/>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          @if($general->logo==null)
                          <p>No Logo</p>
                          @else
                          <img src="{{asset('images/'.$general->logo)}}" style="min-height:100px;width: 100%;border: 1px solid gray; ">
                          @endif
                        </div>
                      </div>
                      <br>
                      <div class="row">
                        <div class="col-lg-6">
                          <div class="form-group">
                            <label>Website favicon (32X32)</label>
                             @if ($errors->has('favicon'))
                            <p style="color: red;margin: 0;">{{ $errors->first('favicon') }}</p>
                          @endif
                            <input name="favicon" type="file" class="form-control"/>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          @if($general->favicon==null)
                          <p>No Logo</p>
                          @else
                          <img src="{{asset('images/'.$general->favicon)}}" style="height:100px; width: 100px;border: 1px solid gray; ">
                          @endif
                        </div>
                      </div>
                      <br>

                      <div class="form-group">
                        <label>Phone Number</label>
                         @if ($errors->has('mobile'))
                            <p style="color: red;margin: 0;">{{ $errors->first('mobile') }}</p>
                          @endif
                        <input type="text"  value="{{$general->mobile}}" name="mobile" placeholder="Enter Phone Number" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>Email Address</label>
                         @if ($errors->has('email'))
                            <p style="color: red;margin: 0;">{{ $errors->first('email') }}</p>
                          @endif
                        <input type="text" value="{{$general->email}}" name="email" placeholder="Enter Email" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>Office Address</label>
                         @if ($errors->has('address'))
                            <p style="color: red;margin: 0;">{{ $errors->first('address') }}</p>
                          @endif
                        <textarea name="address" class="form-control" placeholder="Enter Office Address" rows="3">{!!$general->address!!}</textarea>
                      </div>
                  </div>

                </div>
              </div>
                 </form>
        </div>
    </div>
</div>


@endsection
@push('js')
@endpush