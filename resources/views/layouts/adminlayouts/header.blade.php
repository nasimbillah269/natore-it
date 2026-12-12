<div class="row border-bottom">
        <nav class="navbar navbar-static-top white-bg" role="navigation" style="margin-bottom: 0">
        <div class="navbar-header">
            <a class="navbar-minimalize minimalize-styl-2 btn btn-primary " href="#" title="Toggle menu"><i class="fa fa-bars"></i> </a>
            @php $adHour = (int) now()->format('G'); @endphp
            <div class="ad-greet">
                <strong>{{ $adHour < 12 ? 'Good morning' : ($adHour < 17 ? 'Good afternoon' : 'Good evening') }}, {{ \Illuminate\Support\Str::of(Auth::user()->name)->explode(' ')->first() }}</strong>
                <small><i class="fa fa-calendar-o"></i> {{ now()->format('l, d F Y') }}</small>
            </div>
        </div>
            <ul class="nav navbar-top-links navbar-right">
                <li>
                    <span class="m-r-sm text-muted welcome-message"><i class="fa fa-globe"></i><a href="{{route('index')}}" target="_blank"> {{App\General::site()->name}}</a></span>
                </li>



                <li>
                    <a class="ad-logout" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out"></i> Log out
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                </li>
                <li class="ad-user">
                    <img src="{{ asset('images/users/'.(Auth::user()->image ?: 'profile.jpg')) }}" alt="">
                    <span>{{ Auth::user()->name }}<small>{{ optional(Auth::user()->permission)->name ?: 'Administrator' }}</small></span>
                </li>
            </ul>

        </nav>
        </div>
