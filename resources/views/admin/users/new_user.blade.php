@extends('layouts.adminlayouts.app')
@section('title')
<title>New User | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="{{asset('admin_asset/ckeditor/ckeditor.js')}}"></script>
<script src="{{asset('admin_asset/ckeditor/samples/js/sample.js')}}"></script>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
           <span class="pull-right"><a href="{{route('admin.users_admin')}}" class="btn btn-sm btn-primary">All User</a></span>
            <h5>New User Create</h5>
        </div>
        <div class="ibox-content">
              <div class="row">
                <div class="col-lg-6">
                  @include('alerts')
                  <div style="border: 1px solid #e3e3f4;padding: 5px;">
                    <form action="{{route('admin.users_admin_post')}}" method="post">
                        @csrf
                    <div class="form-group">
                        <label>Name</label>
                         @if ($errors->has('name'))
                    <p style="color: red;margin: 0;">{{ $errors->first('name') }}</p>
                  @endif
                        <input type="text" name="name" class="form-control" value="{{old('name')}}" placeholder="Eenter Your name">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                          @if ($errors->has('email'))
                    <p style="color: red;margin: 0;">{{ $errors->first('email') }}</p>
                  @endif
                        <input type="email" name="email" class="form-control" placeholder="Enter Email ID" value="{{old('email')}}" required="">
                    </div>
                    <div class="form-group">
                        <label>Mobile</label>
                         @if ($errors->has('mobile'))
                        <p style="color: red;margin: 0;">{{ $errors->first('mobile') }}</p>
                      @endif
                       <input type="text" name="mobile" class="form-control" value="{{old('mobile')}}" placeholder="Enter Mobile No" required="">
                    </div>
                    <div class="form-group">
                        <label>Permissin Role</label>
                         @if ($errors->has('permission_id'))
                            <p style="color: red;margin: 0;">{{ $errors->first('permission_id') }}</p>
                          @endif
                        <select class="form-control" name="permission_id" required="">
                          <option value="">Select Role</option>
                          @foreach($permissions as $permission)
                          <option value="{{$permission->id}}">{{$permission->name}}</option>
                          @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                         @if ($errors->has('password'))
                            <p style="color: red;margin: 0;">{{ $errors->first('password') }}</p>
                          @endif
                        <input type="password" name="password" class="form-control" placeholder="Enter Password" required="">
                    </div>
                    <div class="form-group">
                        <label>Re-Password</label>
                         @if ($errors->has('password_confirmation'))
                            <p style="color: red;margin: 0;">{{ $errors->first('password_confirmation') }}</p>
                          @endif
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Enter Re-password" required="">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-sm btn-success">Submit</button>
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
<script type="text/javascript">
  $(document).ready(function(){
    initSample();
  });
</script>
@endpush