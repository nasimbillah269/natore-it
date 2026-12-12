@extends('layouts.adminlayouts.app')
@section('title')
<title>Profile | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<script src="https://cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
@endpush
@section('contents')

<div class="row">
    <div class="ibox">
        <div class="ibox-title">
           <span class="pull-right"><a href="{{route('admin.users_admin')}}" class="btn btn-sm btn-primary">All User</a></span>
            <h5>User Profile</h5>
        </div>
        <div class="ibox-content">
              <div class="row">
                <div class="col-lg-4">
                <div class="ibox-content" style="border:1px solid #f3f3f4;min-height: 450px;box-shadow: 0 1px 4px rgb(211, 206, 206), 0 0 40px rgba(188, 181, 181, 0.1) inset;">
                  <div class="card" style="padding: 0% 20%;">
                   <p style="text-align: center;">
                    @if(!$user->image ==NULL)
                    <img src="{{asset('images/users/'.$user->image)}}" style="width: 100%;height:auto;border-radius: 50%;border: none;">
                    @else
                    <img src="{{asset('images/users/profile.jpg')}}" style="width: 100%;height:auto;border-radius: 50%;border: none;">
                    @endif
                  </p>
                  
                  </div>
                  <p style="text-align: center;"><strong>Author:</strong> @if($author =App\Permission::find($user->permission_id))
                            <span>{{$author->name}}</span><br>
                            @else
                            <span>Un-Authrized</span><br>
                            @endif</p>
                  <center>
                    @if($user->status==true)
                            <span class="badge badge-success">Active</span>
                            @else
                            <span class="badge btn-danger">Inactive</span>
                            @endif
                  </center>
                  <hr>
                  <table class="table table-bordered">
                    <tr>
                      <th>Name</th>
                      <td>{{$user->name}}</td>
                    </tr>
                    <tr>
                      <th>Email</th>
                      <td>{{$user->email}}</td>
                    </tr>
                    <tr>
                      <th>Mobile</th>
                      <td>{{$user->mobile}}</td>
                    </tr>
                    <tr>
                      <th>About</th>
                      <td>{{$user->about}}</td>
                    </tr>
                  </table>
                </div>
                </div>
                <div class="col-lg-8">
                  <h3>Profile Update</h3> 
                  @include('alerts')
                <div style="border: 1px solid #e3e3f4;padding: 5px;">
                <form action="{{route('admin.users_admin_update',$user->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                  
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>Name</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{$user->name}}" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>Email</label>
                        <input id="email"  type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{$user->email}}" required>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>Mobile</label>
                        <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror" name="mobile" value="{{$user->mobile}}" required>
                            @error('mobile')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>Profile Image (1X1)</label>
                        <input name="image" type="file" class="form-control"/>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="form-group">
                        <label>About</label>
                        <textarea rows="5" name="about" style="width: 100%">{{$user->about}}</textarea>
                          <script>
                                  CKEDITOR.replace( 'about' );
                          </script>
                      </div>
                    </div>
                    <div class="col-lg-6">
                    <div class="form-group">
                        <label>Permissin Role</label>
                         @if ($errors->has('permission_id'))
                            <p style="color: red;margin: 0;">{{ $errors->first('permission_id') }}</p>
                          @endif
                        <select class="form-control" name="permission_id" required="">
                          <option value="">Select Role</option>
                          @foreach($permissions as $permission)
                          <option value="{{$permission->id}}" {{$permission->id==$user->permission_id?'selected':''}}>{{$permission->name}}</option>
                          @endforeach
                        </select>
                    </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>Serial</label>
                            <input type="number" name="serial" value="{{$user->serial}}" class="form-control" >
                        </div>
                    </div>
                    <div class="col-lg-6">
                      <label>Designation</label>
                        <input type="text" class="form-control @error('designation') is-invalid @enderror" name="designation" value="{{$user->designation}}" required>
                            @error('designation')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                    </div>
                    <div class="col-lg-6">
                      <label>Active</label>
                      <div class="i-checks"><label> <input name="status" type="checkbox" {{$user->status==true?'checked':''}}> <i></i> Active </label></div>
                    </div>
                  </div>

                  <div style="padding: 0px 0px 30px 0px;">
                      <button class="btn btn-sm btn-primary pull-right m-t-n-xs" type="submit"><strong>Update</strong></button>
                  </div>
                </form>
                </div>
                <hr>
                <h3>Change Password</h3>
                <form action="{{route('admin.users_password_change',$user->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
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

                  <div style="padding: 0px 0px 30px 0px;">
                      <button class="btn btn-sm btn-danger pull-right m-t-n-xs" type="submit"><strong>Change Password</strong></button>
                  </div>
              </form>
                </div>
              </div>

        </div>
    </div>
</div>
@endsection
@push('js')

@endpush