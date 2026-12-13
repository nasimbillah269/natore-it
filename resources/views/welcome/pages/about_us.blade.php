@extends('layouts.welcomelayouts.app') @section('title')
<title>About Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}" />
<meta name="keywords" content="{{App\General::site()->meta_key}}" />
<meta property="og:title" content="About Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}" />
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}" />
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}" />
<meta property="og:url" content="{{route('about_us')}}" />
@endsection @push('css') @endpush @section('contents')

<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
    <h1>About Us</h1>
    <p><a href="{{route('index')}}">Home </a>/ About Us</p>
</div>
<!--Page Head End--!>

<!--about-us part start-->

<div class="about-choose-us">
    <div class="container">
        <h3>WHAT WE DO</h3>
        <div class="row">
            <div class="col-md-6" style="padding: 0;">
                <div class="website-running">
                    <img src="{{asset('images/site-img33.jpg')}}" alt="We Keeps Your Website &amp; Software Up and Running" />
                    <p>We Keeps Your Website &amp; Software Up and Running</p>
                </div>
            </div>
            <div class="col-md-6" style="padding: 0;">
                <div class="website-running">
                    <img src="{{asset('images/site-img32.png')}}" alt="Web Hosting Made Easy Now!" />
                    <p>Web Hosting Made Easy Now!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="about-whychoose">
    <div class="container">
        <h2>WHY CHOOSE US?</h2>
        <div class="row">
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-15.png')}}" />
                    <p>Reliability, Speed and Security</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-8.png')}}" />
                    <p>Responsive Design</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-9.png')}}" />
                    <p>Easy Knowledge Base</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-26.png')}}" />
                    <p>Free Web Tools & Applications</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-18.png')}}" />
                    <p>24/7 Award Winning Support</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-27.png')}}" />
                    <p>Free Updates Lifetime</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Our Team part start-->

<div class="our-team-div">
    <div class="container">
        <h2>Our Teams</h2>
        <div class="row">
            @foreach($users as $user)
            <div class="col-md-6" style="padding: 0;">
                <a href="{{route('our_team',$user->slug)}}" style="text-decoration: none;">
                    <div class="teams-part">
                        <div class="row">
                            <div class="col-4">
                                <div class="team-imgage">
                                    @if(!$user->image ==NULL)
                                    <img src="{{asset('images/users/'.$user->image)}}" alt="{{$user->name}}" />
                                    @else
                                    <img src="{{asset('images/users/profile.jpg')}}" alt="{{$user->name}}" />
                                    @endif
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="team-profile">
                                    <h2>{{$user->name}}</h2>
                                     <h6 style="font-size: 15px;">{!! $user->designation !!}</h6>
                                    <p>{{ Str::limit(strip_tags($user->about), 150, '...') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!--Our Team part End-->

<!--about-us part end-->

@endsection @push('js')
<script>
    $(document).ready(function () {
        $(".teams-part").hover(function () {
            $(this).toggleClass("active");
        });
    });
</script>
@endpush