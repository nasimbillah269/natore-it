
<div class="our-sales-teams">
    <h2 style="text-align: center;margin-bottom: 10px;">Our Sales Team</h2>
    <p style="text-align: center;margin-bottom: 10px;">We Are Ready To Sarve you</p>
    <div class="row" style="    margin: 0;background: #f2f2f2;">
        @foreach(App\User::where('status',true)->limit(3)->get() as $team)
        <div class="col-md-4" style="padding: 0;">
            <div class="sales-team">
                <div class="row" style="margin: 0;padding: 10px 0;">
                    <div class="col-xs-6 col-md-6">
                        @if(!$team->image ==NULL)
                        <img src="{{asset('images/users/'.$team->image)}}">
                        @else
                        <img src="{{asset('images/users/profile.jpg')}}">
                        @endif
                        <h4>{{$team->name}}</h4>
                    </div>
                    <div class="col-xs-6 col-md-6">
                        <p style="text-align: center;"><i class="fa fa-whatsapp" aria-hidden="true" style="color: #1f9d15;font-size: 18px;font-weight: bold;"></i> {{$team->whatsapp}}</p>
                        <img src="{{asset('images/users/'.$team->scanimage)}}" style="border-radius: 0;">
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
<br><br>
<div class="our-fetureds">
    <div class="row" style="margin: 0;background: #ccc;">
        <div class="col-md-4" style="padding: 0;">
            <div class="fetureds-div">
                <div class="row" style="margin: 0;padding: 10px 0;">
                    <div class="col-xs-5 col-md-5" style="text-align: center;">
                        <i class="fa fa-truck" aria-hidden="true" style="font-size: 50px;color:#ed1e79;"></i>
                    </div>
                    <div class="col-xs-7 col-md-7">
                        <h4 style="color:#000;">Easy Delivery</h4>
                        <p>Sub title for fetured hare...</p>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="col-md-4" style="padding: 0;">
            <div class="fetureds-div">
                <div class="row" style="margin: 0;padding: 10px 0;">
                    <div class="col-xs-5 col-md-5" style="text-align: center;">
                        <i class="fa fa-credit-card" aria-hidden="true" style="font-size: 50px;color:#ed1e79;"></i>
                    </div>
                    <div class="col-xs-7 col-md-7">
                        <h4 style="color:#000;">Secure Payments</h4>
                        <p>Sub title for fetured hare...</p>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="col-md-4" style="padding: 0;">
            <div class="fetureds-div">
                <div class="row" style="margin: 0;padding: 10px 0;">
                    <div class="col-xs-5 col-md-5" style="text-align: center;">
                        <i class="fa fa-gift" aria-hidden="true" style="font-size: 50px;color:#ed1e79;"></i>
                    </div>
                    <div class="col-xs-7 col-md-7">
                        <h4 style="color:#000;">Special Offers</h4>
                        <p>Sub title for fetured hare...</p>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>