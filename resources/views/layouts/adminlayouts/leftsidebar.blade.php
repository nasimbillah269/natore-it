    <nav class="navbar-default navbar-static-side" role="navigation">
        <div class="sidebar-collapse">
            <ul class="nav metismenu" id="side-menu">
                <li class="nav-header">
                    <div class="dropdown profile-element"> <span>
                    @if(!Auth::user()->image == null)
                    <img alt="image" class="img-circle" src="{{asset('images/users/'.Auth::user()->image)}}" style="width: 50px;border-radius: 50%;height:auto;border: none;" />
                    @else
                    <img src="{{asset('images/users/profile.jpg')}}" style="width: 50px;height:auto;border-radius: 50%;border: none;" >
                    @endif

                    </span>
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <span class="clear"> <span class="block m-t-xs"> <strong class="font-bold"> {{Auth::user()->name}}</strong>
                             <span class="ad-role">{{ optional(Auth::user()->permission)->name ?: 'Administrator' }}</span>
                             </span> </span> </a>
                    </div>
                    <div class="logo-element">
                        R+
                    </div>
                </li>
                @if($activerole =App\Permission::find(Auth::user()->permission_id))

                <li class="{{Request::is('admin/dashboard')? 'active' : ''}}">
                    <a href="{{route('admin.dashboard')}}"><i class="fa fa-th-large"></i> <span class="nav-label">Dashboards</span></a>
                </li>
                <li class="{{Request::is('admin/my-profile*')? 'active' : ''}}">
                    <a href="{{route('admin.my_profile')}}"><i class="fa fa-user"></i> <span class="nav-label">My Profile</span></a>
                </li>
                @isset(json_decode(Auth::user()->permission->permission, true)['pages']['list'])
                <li class="{{Request::is('admin/pages*')? 'active' : ''}}">
                    <a href="#"><i class="fa fa-edit"></i> <span class="nav-label">Pages</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{Request::is('admin/pages')? 'active' : ''}}"><a href="{{route('admin.pages')}}">All Pages</a></li>
                        @isset(json_decode(Auth::user()->permission->permission, true)['pages']['add'])
                        <li class="{{Request::is('admin/pages/new')? 'active' : ''}}"><a href="{{route('admin.pages_new')}}">Add Page</a></li>
                        @endisset
                    </ul>
                </li>
                @endisset
                @isset(json_decode(Auth::user()->permission->permission, true)['media']['list'])
                <li class="{{Request::is('admin/media*')? 'active' : ''}}">
                    <a href="{{route('admin.media')}}"><i class="fa fa-file-image-o"></i> <span class="nav-label">Media</span></a>
                </li>
                @endisset
                <li class="{{Request::is('admin/portfolio*')? 'active' : ''}}">
                    <a href="{{route('admin.portfolio')}}"><i class="fa fa-file-image-o"></i> <span class="nav-label">Portfolio</span></a>
                </li>
                @isset(json_decode(Auth::user()->permission->permission, true)['services']['list'])
                <li class="{{Request::is('admin/services*')? 'active' : ''}}">
                    <a href="#"><i class="fa fa-file"></i> <span class="nav-label">Reviews</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{Request::is('admin/services')? 'active' : ''}}"><a href="{{route('admin.services')}}">All Review</a></li>
                        @isset(json_decode(Auth::user()->permission->permission, true)['services']['add'])
                        <li class="{{Request::is('admin/services/new')? 'active' : ''}}"><a href="{{route('admin.services_new')}}">Add Review</a></li>
                        @endisset
                    </ul>
                </li>
                @endisset
                @isset(json_decode(Auth::user()->permission->permission, true)['menu']['list'])
                <li class="{{Request::is('admin/categories*')? 'active' : ''}}">
                    <a href="{{route('admin.categories')}}"><i class="fa fa-square"></i> <span class="nav-label">Categories</span></a>
                </li>
                @endisset
                <li class="{{Request::is('admin/posts*')? 'active' : ''}}">
                    <a href="#"><i class="fa fa-file"></i> <span class="nav-label">Posts</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{Request::is('admin/posts')? 'active' : ''}}"><a href="{{route('admin.posts')}}">All Posts</a></li>
                        @isset(json_decode(Auth::user()->permission->permission, true)['services']['add'])
                        <li class="{{Request::is('admin/posts/new')? 'active' : ''}}"><a href="{{route('admin.posts_new')}}">Add Posts</a></li>
                        @endisset
                        <li class="{{Request::is('admin/posts/categories*')? 'active' : ''}}"><a href="{{route('admin.posts_categories')}}">Categories</a></li>
                        <li class="{{Request::is('admin/posts/tags*')? 'active' : ''}}"><a href="{{route('admin.posts_tags')}}">Tags</a></li>
                    </ul>
                </li>
                <li class="{{Request::is('admin/brands*')? 'active' : ''}}">
                    <a href="{{route('admin.brands')}}"><i class="fa fa-file-image-o"></i> <span class="nav-label">Brands</span></a>
                </li>
                <li class="{{Request::is('admin/clients*')? 'active' : ''}}">
                    <a href="{{route('admin.clients')}}"><i class="fa fa-file-image-o"></i> <span class="nav-label">Clients</span></a>
                </li>                <li class="{{Request::is('admin/software-tabs*')? 'active' : ''}}">
                    <a href="{{route('admin.software_tabs')}}"><i class="fa fa-th-large"></i> <span class="nav-label">Software Tabs</span></a>
                </li>                <li class="{{Request::is('admin/software-leads*')? 'active' : ''}}">
                    <a href="{{route('admin.software_leads')}}"><i class="fa fa-phone-square"></i> <span class="nav-label">Software Leads</span>
                    @php $nhNewLeads = App\SoftwareLead::whereDate('created_at', today())->count(); @endphp
                    @if($nhNewLeads)<span class="label label-warning pull-right">{{ $nhNewLeads }} new</span>@endif</a>
                </li>

                @isset(json_decode(Auth::user()->permission->permission, true)['menu']['list'])
                <li class="{{Request::is('admin/menus*')? 'active' : ''}}">
                    <a href="{{route('admin.menus')}}"><i class="fa fa-bars"></i> <span class="nav-label">Menu Setting</span></a>
                </li>
                @endisset

                @if(Auth::user()->permission_id== 1)
                <li class="{{Request::is('admin/users*')? 'active' : ''}}">
                    <a href="#"><i class="fa fa-users"></i> <span class="nav-label">Administrator Users</span><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{Request::is('admin/users')? 'active' : ''}}"><a href="{{route('admin.users_admin')}}">All Users</a></li>
                        <li class="{{Request::is('admin/users/roles*')? 'active' : ''}}"><a href="{{route('admin.users_roles')}}">User Role</a></li>
                    </ul>
                </li>
                @endif
                @isset(json_decode(Auth::user()->permission->permission, true)['setting']['list'])
                <li class="{{Request::is('admin/setting') || Request::is('admin/setting/update')? 'active' : ''}}">
                    <a href="{{route('admin.setting')}}"><i class="fa fa-cog"></i> <span class="nav-label">Setting</span></a>
                </li>
                <li class="{{Request::is('admin/setting/mail*')? 'active' : ''}}">
                    <a href="{{route('admin.mail_setting')}}"><i class="fa fa-envelope"></i> <span class="nav-label">Mail Setting</span></a>
                </li>
                @endisset
                @isset(json_decode(Auth::user()->permission->permission, true)['sliders']['list'])
                <li class="{{Request::is('admin/slider*')? 'active' : ''}}">
                    <a href="{{route('admin.slider')}}"><i class="fa fa-image"></i> <span class="nav-label">Slider</span></a>
                </li>
                @endisset
                <li>
                    <a href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out"></i> Log out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                </li>
                @endif
            </ul>

        </div>
    </nav>