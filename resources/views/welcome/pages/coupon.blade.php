@extends('layouts.welcomelayouts.app') @section('title')
<title>{{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}" />
<meta name="keywords" content="{{App\General::site()->meta_key}}" />
<meta property="og:title" content="Coupon" />
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}" />
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}" />
<meta property="og:url" content="{{route('coupon')}}" />
@endsection @push('css')

<style>
    .package ul {
        margin: 0;
        background: white;
    }
    .package ul li {
        list-style: none;
    }
    p.package-btn {
        padding: 10px;
        margin: 0;
    }

    .offer-btn:hover {
        background: white;
        color: black !important;
    }
    .package {
        box-shadow: 1px 1px 4px 1px #a19f9f;
    }
    .package:hover {
        cursor: pointer;
        box-shadow: 1px 1px 4px 1px #a19f9f;
    }
    .offer-img img {
        width: 170px;
        padding: 10px;
    }

    .couponorder {
        float: right;
        border: 1px solid #f3f3f3;
        color: #005b30;
        font-size: 16px;
        display: inline-block;
        margin: 0px 5px;
        padding: 1px 10px;
        text-decoration: none;
        background: #f3f3f3;
    }

    a.couponorder:hover {
        text-decoration: none;
        background: #4aa4db;
        color: white;
        border: 1px solid #4aa4db;
    }

    @media only screen and (max-width: 600px) {
        .offer-img img {
            width: 150px;
        }
    }
</style>

@endpush @section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Coupons & Offers'])

<div class="portfolio-divs" style="padding: 0;">
    <div class="container">
        <div class="container" style="background: #f3f3f3; padding-bottom: 20px;">
            <h4 style="text-align: center; padding: 10px;"><i class="fa fa-hand-o-right" aria-hidden="true"></i> Coupon</h4>
            <br />
            {{--<div class="row">
                <div class="col-md-4" style="padding: 10px;">
                    <div class="package">
                        <div style="text-align: center;">
                            <p style="color: white; font-size: 25px; margin: 0; text-transform: uppercase; padding: 10px; background: #005b30;">Share hosting</p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Stater hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                1 GB Hosting ($12/Y) <a href="https://billing.natoreit.com/cart.php?a=add&pid=1" target="_blank" class="couponorder">Order Now</a>
                            </p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Business hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                5 GB Hosting ($25/Y) <a href="https://billing.natoreit.com/cart.php?a=add&pid=2" target="_blank" class="couponorder">Order Now</a>
                            </p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Premium hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                Unlimited Hosting ($60/Y) <a href="https://billing.natoreit.com/cart.php?a=add&pid=3" target="_blank" class="couponorder">Order Now</a>
                            </p>
                        </div>
                        <div style="text-align: center; background: #4aa4db;">
                            <p class="package-btn"><a href="https://natoreit.com/shared-hosting" class="btn offer-btn" style="color: white; text-decoration: none; border: 1px solid white;">View Details</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" style="padding: 10px;">
                    <div class="package">
                        <div style="text-align: center;">
                            <p style="color: white; font-size: 25px; margin: 0; text-transform: uppercase; padding: 10px; background: #005b30;">Wordpress hosting</p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Stater hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                1 GB Hosting ($12/Y) <a href="https://billing.natoreit.com/cart.php?a=add&pid=1" target="_blank" class="couponorder">Order Now</a>
                            </p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Business hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                5 GB Hosting ($25/Y) <a href="https://billing.natoreit.com/cart.php?a=add&pid=3" target="_blank" class="couponorder">Order Now</a>
                            </p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Premium hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                Unlimited Hosting ($60/Y) <a href="https://billing.natoreit.com/cart.php?a=add&pid=4" target="_blank" class="couponorder">Order Now</a>
                            </p>
                        </div>
                        <div style="text-align: center; background: #4aa4db;">
                            <p class="package-btn"><a href="https://natoreit.com/wordpress-hosting" class="btn offer-btn" style="color: white; text-decoration: none; border: 1px solid white;">View Details</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" style="padding: 10px;">
                    <div class="package">
                        <div style="text-align: center;">
                            <p style="color: white; font-size: 25px; margin: 0; text-transform: uppercase; padding: 10px; background: #005b30;">E-commerce hosting</p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Stater hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                1 GB Hosting ($36/Y) <a href="https://billing.natoreit.com//cart.php?a=add&pid=11" target="_blank" class="couponorder">Order Now</a>
                            </p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Business hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                5 GB Hosting ($59/Y) <a href="https://billing.natoreit.com//cart.php?a=add&pid=3" target="_blank" class="couponorder">Order Now</a>
                            </p>
                            <p style="color: black; font-size: 16px; margin: 0; text-transform: uppercase; background: #f3f3f3; padding: 5px 0;">Premium hosting</p>
                            <p style="color: #2b363e; font-size: 16px; margin: 2px 0; background: white; text-transform: uppercase; padding: 10px 0;">
                                Unlimited Hosting ($118/Y) <a href="https://billing.natoreit.com//cart.php?a=add&pid=4" target="_blank" class="couponorder">Order Now</a>
                            </p>
                        </div>
                        <div style="text-align: center; background: #4aa4db;">
                            <p class="package-btn"><a href="https://natoreit.com/e-commerce-hosting" class="btn offer-btn" style="color: white; text-decoration: none; border: 1px solid white;">View Details</a></p>
                        </div>
                    </div>
                </div>
            </div>--}}
            <div class="row">
                <div class="col-md-4">
                    <div class="couponBiox">
                        <h3>40% Off</h3>
                        <h6>Starter Hosting</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" value="ZWR345FG">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fa fa-copy"></i></span>
                            </div>
                        </div>
                        {{--<div class="input-group">
                            <input type="text" class="form-control" placeholder="Paste Here">
                            <div class="input-group-append">
                                <span class="input-group-text">Apply</span>
                            </div>
                        </div>--}}
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="couponBiox">
                        <h3>40% Off</h3>
                        <h6>Starter Hosting</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" value="ZWR345FG">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fa fa-copy"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="couponBiox">
                        <h3>40% Off</h3>
                        <h6>Starter Hosting</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" value="ZWR345FG">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fa fa-copy"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection @push('js') @endpush