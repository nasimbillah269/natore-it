@extends('layouts.adminlayouts.app')
@section('title')
<title>Dashboard | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
@endpush
@section('contents')

        @php $adLeadsToday = App\SoftwareLead::whereDate('created_at', today())->count(); $adLeadsAll = App\SoftwareLead::count(); @endphp
        <div class="ad-quick">
            @isset(json_decode(Auth::user()->permission->permission, true)['services']['add'])
            <a href="{{route('admin.posts_new')}}"><i class="fa fa-pencil"></i><span>Write a Post<small>Publish a new blog post</small></span></a>
            @endisset
            <a href="{{route('admin.software_leads')}}"><i class="fa fa-phone-square"></i><span>Software Leads<small>{{ $adLeadsAll }} total · {{ $adLeadsToday }} today</small></span></a>
            <a href="{{route('admin.software_tabs')}}"><i class="fa fa-th-large"></i><span>Software Tabs<small>Edit home page tabs</small></span></a>
            <a href="{{route('admin.portfolio')}}"><i class="fa fa-briefcase"></i><span>Portfolio<small>Manage your work</small></span></a>
            @isset(json_decode(Auth::user()->permission->permission, true)['setting']['list'])
            <a href="{{route('admin.setting')}}"><i class="fa fa-cog"></i><span>Site Setting<small>Logo, contact &amp; SEO</small></span></a>
            @endisset
            <a href="{{route('index')}}" target="_blank"><i class="fa fa-external-link"></i><span>View Website<small>Open in a new tab</small></span></a>
        </div>
        <div class="row">
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-success pull-right">Total</span>
                                <h5>POSTS</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">{{App\Post::count()}} Posts</h1>
                                @isset(json_decode(Auth::user()->permission->permission, true)['posts']['list'])
                                <div class="stat-percent font-bold text-success"><a href="{{route('admin.posts')}}">ALL</a></div>
                                @endisset
                                <small>Total POSTS</small>
                                <span class="ad-stat-ic"><i class="fa fa-file-text-o"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-info pull-right">Total</span>
                                <h5>CATAGORIES</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">{{App\Catagory::count()}} Catagory</h1>
                                @isset(json_decode(Auth::user()->permission->permission, true)['catagories']['list'])
                                <div class="stat-percent font-bold text-info"><a href="{{route('admin.catagories')}}">ALL</a></div>
                                @endisset
                                <small>Total CATAGORIES</small>
                                <span class="ad-stat-ic c"><i class="fa fa-folder-open-o"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-primary pull-right">Total</span>
                                <h5>PAGES</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">{{App\Page::count()}} Pages</h1>
                                @isset(json_decode(Auth::user()->permission->permission, true)['catagories']['list'])
                                <div class="stat-percent font-bold text-navy"><a href="{{route('admin.pages')}}">ALL</a></div>
                                @endisset
                                <small>Total PAGES</small>
                                <span class="ad-stat-ic g"><i class="fa fa-clone"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="ibox float-e-margins">
                            <div class="ibox-title">
                                <span class="label label-danger pull-right">Total</span>
                                <h5>USERS</h5>
                            </div>
                            <div class="ibox-content">
                                <h1 class="no-margins">{{App\User::count()}} User</h1>
                                @if(Auth::user()->permission_id== 1)
                                <div class="stat-percent font-bold text-danger"><a href="{{route('admin.users_admin')}}">ALL</a></div>
                                @endisset
                                <small>Total USERS</small>
                                <span class="ad-stat-ic r"><i class="fa fa-users"></i></span>
                            </div>
                        </div>
            </div>
        </div>

        <div class="row">
    <div class="ibox">
        <div class="ibox-title">
            @isset(json_decode(Auth::user()->permission->permission, true)['posts']['list'])
            <span class="pull-right"><a href="{{route('admin.posts')}}" class="btn btn-sm btn-primary">All Post</a></span>
            @endisset
            <h5>Dashboard</h5>
        </div>
        <div class="ibox-content">
              <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover dataTables-example" >
                    <thead>
                    <tr>
                        <th width="10%">ID</th>
                        <th>Post Name</th>
                        <th width="15%">Catagory</th>
                        <th width="15%">Author & Date</th>
                        <th width="20%">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($posts as $key=>$post)
                    <tr>
                        <td><label><input type="checkbox" name="postid[]" value="{{$post->id}}"> <strong>ID: </strong> {{$post->id}}</label><br>
                          @if($post->status==true)
                          <i class="fa fa-check-circle" style="font-size: 18px;color: #1ab394;"></i>
                          @else
                          <i class="fa fa-times-circle" style="font-size: 18px;color: #ed5565;"></i>
                          @endif
                          
                          
                        </td>
                        <td><a href="#" target="_blank">{{$post->name}}</a> | <i class="fa fa-eye" style="font-size: 18px;color: #1ab394;"></i> {{$post->view}}</td>
                        <td>
                          @foreach(App\post_catagory::where('post_id',$post->id)->get() as $ctg)
                          @if($ctgh =App\Catagory::find($ctg->catagory_id))
                          <a href="">{{$ctgh->name}}</a>
                          @endif
                          @endforeach
                          

                        </td>
                        <td>
                          @if($user =App\User::find($post->author_id))
                          <span>{{$user->name}}</span>
                          @endif
                          <br>
                          <span>{{$post->created_at->format('d-d-Y')}}</span>
                        </td>
                        <td class="center">
                            @isset(json_decode(Auth::user()->permission->permission, true)['posts']['edit'])
                            <a href="{{route('admin.posts_edit',$post->id)}}" class="btn btn-sm btn-info">Edit</a>
                            @endisset

                            @isset(json_decode(Auth::user()->permission->permission, true)['posts']['delete'])
                            <a href="#deleteModal{{$post->id}}" class="btn btn-sm btn-danger" data-toggle="modal">Delete</a>
                          <!-- Modal -->
                          <div class="modal fade" id="deleteModal{{$post->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                              <div class="modal-content">
                                <div class="modal-header" style="padding: 6px 15px;">
                                  <a class="modal-title" id="exampleModalLabel">Confirmation</a>
                                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                                </div>
                                <div class="modal-body" style="padding: 6px 15px;">
                                  <p>Are you sure want to Delete?</p>
                                </div>
                                <div class="modal-footer" style="padding: 6px 15px;">
                                  <a href="{{route('admin.posts_delete',$post->id)}}" style="padding: 2px 15px;" type="submit" class="btn btn-info">Yes</a>
                                </div>
                              </div>
                            </div>
                          </div>
                          @endisset
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <th width="10%">ID</th>
                        <th>Post Name</th>
                        <th width="15%">Catagory</th>
                        <th width="15%">Author & Date</th>
                        <th width="20%">Action</th>
                    </tr>
                    </tfoot>
                    </table>
                </div>

        </div>
    </div>
</div>

@endsection
@push('js')
@endpush