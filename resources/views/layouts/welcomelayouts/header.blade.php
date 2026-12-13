<!--Header Part Start-->
<!--Top Header Part Start-->
<div class="top-header">
  <div class="container">
    <div class="row">
      <div class="col-5 col-md-6" style="padding: 0;">
        <div class="top-header-left">
          <ul>
            @if(!App\General::site()->	facebook_link==null)
            <li><a href="{{App\General::site()->facebook_link}}" target="_blank"><i class="fa fa-facebook"></i></a></li>
            @endif
             @if(!App\General::site()->twitter_link==null)
            <li><a href="{{App\General::site()->twitter_link}}" target="_blank"><i class="fa fa-twitter" ></i></a></li>
            @endif
             @if(!App\General::site()->linkdin_link==null)
            <li><a href="{{App\General::site()->linkdin_link}}" target="_blank"><i class="fa fa-linkedin" ></i></a></li>
            @endif
             @if(!App\General::site()->youtube_link==null)
            <li><a href="{{App\General::site()->youtube_link}}" target="_blank"><i class="fa fa-youtube"></i></a></li>
            @endif
          </ul>
        </div>
      </div>
      <div class="col-7 col-md-6" style="padding: 0;">
        <div class="top-header-right">
            <ul class="top-header-phone">
              <li class="mobilehide"><a href="tel:+8801628 092045"><i class="fa fa-phone"></i>01628 092045</a></li>
              <li class="mobilehide"><a href="mailto:info@natoreit.com"><i class="fa fa-envelope"></i>SendMail</a></li>
              <li><a href="https://billing.natoreit.com/clientarea.php" class="login"><i class="fa fa-user"></i>Login</a></li>
              <li><a href="https://billing.natoreit.com/register.php" class="singup"><i class="fa fa-user"></i>SignUp</a></li>
              <li><a href="{{route('coupon')}}" class="offers"><i class="fa fa-gift"></i>Coupon</a></li>
            </ul>
          </div>
      </div>
    </div>
  </div>
</div>
<!--Top Header Part End-->
<!-- main-menu Part start-->
<div class="main-header sticky-bar">
  <div class="container">
    <div class="row">
      <div class="col-9 col-md-3">
        <div class="logo">
          <a href="{{route('index')}}"><img src="{{asset('images/'.App\General::site()->logo)}}" alt="Natore-IT Webhosting and Domain Register Service"></a>
        </div>
      </div>
      <div class="col-md-9 mobilehide">
          <div class="main-menus">
            <ul>
              <li><a href="{{route('index')}}">HOME</a></li>
              <li><a href="#">HOSTING</a>
                <div class="sub-menu-header">
                  <div>
                    <div class="row">
                      <div class="col-md-4 sub-menu-header-list">
                        <div class="row" style="padding: 25px 0;">
                          <div class="col-3" style="padding: 0;border-right: 1px solid #b8b8b8;">
                            <a href="{{route('shared_hosting')}}"><i class="fa fa-users"></i></a>
                          </div>
                          <div class="col-9" style="padding: 0;padding-left: 5px;">
                            <a href="{{route('shared_hosting')}}"><h4>Shared Hosting</h4></a>
                            <a href="{{route('shared_hosting')}}"><p>Shared Web Hosting With cPanel</p></a>
                          </div>
                        </div>
                        <div class="row" style="padding: 25px 0;">
                          <div class="col-3" style="padding: 0;border-right: 1px solid #b8b8b8;">
                            <a href="{{route('wordpress_hosting')}}"><i class="fa fa-wordpress"></i></a>
                          </div>
                          <div class="col-9" style="padding: 0;padding-left: 5px;">
                            <a href="{{route('wordpress_hosting')}}"><h4>WordPress Hosting</h4></a>
                            <a href="{{route('wordpress_hosting')}}"><p>Security & Speed Managed by WP</p></a>
                          </div>
                        </div>
                        <div class="row" style="padding: 25px 0;">
                          <div class="col-3" style="padding: 0;border-right: 1px solid #b8b8b8;">
                            <a href="{{route('ecommerce_hosting')}}"><i class="fa fa-cart-plus"></i></a>
                          </div>
                          <div class="col-9" style="padding: 0;padding-left: 5px;">
                            <a href="{{route('ecommerce_hosting')}}"><h4>E-commerce Hosting</h4></a>
                            <a href="{{route('ecommerce_hosting')}}"><p>The Best Shopping Cart Performance</p></a>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4 sub-menu-header-list">
                        <div class="row" style="padding: 25px 0;">
                          <div class="col-3" style="padding: 0;border-right: 1px solid #b8b8b8;">
                            <a href="{{route('reseller_hosting')}}"><i class="fa fa-thumbs-o-up"></i></a>
                          </div>
                          <div class="col-9" style="padding: 0;padding-left: 5px;">
                            <a href="{{route('reseller_hosting')}}"><h4>Reseller Hosting</h4></a>
                            <a href="{{route('reseller_hosting')}}"><p>Business Class Hosting Experience</p></a>
                          </div>
                        </div>
                        {{-- hidden for now: Master Reseller & Alpha Master Reseller
                        <div class="row" style="padding: 25px 0;">
                          <div class="col-3" style="padding: 0;border-right: 1px solid #b8b8b8;">
                            <a href="{{route('master_reseller_hosting')}}"><i class="fa fa-server"></i></a>
                          </div>
                          <div class="col-9" style="padding: 0;padding-left: 5px;">
                            <a href="{{route('master_reseller_hosting')}}"><h4>Master Reseller Hosting</h4></a>
                            <a href="{{route('master_reseller_hosting')}}"><p>Cheap Master Reseller Hosting</p></a>
                          </div>
                        </div>
                        <div class="row" style="padding: 25px 0;">
                          <div class="col-3" style="padding: 0;border-right: 1px solid #b8b8b8;">
                            <a href="{{route('alpha_master_reseller_hosting')}}"><i class="fa fa-server"></i></a>
                          </div>
                          <div class="col-9" style="padding: 0;padding-left: 5px;">
                            <a href="{{route('alpha_master_reseller_hosting')}}"><h4>Alpha Master Reseller</h4></a>
                            <a href="{{route('alpha_master_reseller_hosting')}}"><p>Cheap Alpha Reseller Hosting</p></a>
                          </div>
                        </div>
                        --}}
                      </div>
                      <div class="col-md-4 sub-menu-header-list" style="background: #f3f3f3;padding: 15px;">
                        <a href="https://billing.natoreit.com/cart.php"><h3 style="padding: 15px 0;">Our All Package</h3>
                        <img src="{{asset('images/Best-SSD-Web-Hosting-Companies.jpg')}}" alt="best hosting service in natore it all packages" width="100%;">
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
                
              </li>
              <li>
                  <a href="{{route('web_design')}}">SOFTWARE</a>
                  <ul class="SubMenus">
                      <li><a href="{{route('erpSoftware')}}"><i class="fa fa-cogs"></i> Garments ERP Software</a></li>
                      <li><a href="{{route('posSoftware')}}"><i class="fa fa-desktop" aria-hidden="true"></i> Pos Software </a></li>
                      <li><a href="{{route('crmSoftware')}}"><i class="fa fa-desktop" aria-hidden="true"></i> CRM Software </a></li>
                      <li><a href="{{route('softwareSolution')}}"><i class="fa fa-code"></i> Software Solution</a></li>
                      <li><a href="{{route('multiVendorEcommerce')}}"><i class="fa fa-cart-plus"></i> Multi Vendor Ecommerce</a></li>
                  </ul>
              </li>
              <li><a href="{{route('vps')}}">VPS</a></li>
              <li><a href="{{route('ssl')}}">SSL</a></li>
              <li><a href="{{route('domain')}}">DOMAIN</a></li>
              <li><a href="{{route('seo')}}">SEO</a></li>
              <li><a href="{{route('about_us')}}">ABOUT</a></li>
              <li><a href="{{route('portfolio')}}">PORTFOLIO</a></li>
              <li><a href="https://blog.natoreit.com">BLOG</a></li>
              <li><a href="{{route('customer_opinion')}}">REVIEW</a></li>
              <li><a href="{{route('contact_us')}}">CONTACT</a></li>
            </ul>
          </div>
      </div>
      <div class="col-3 hestophide" style="padding: 5px;">
          <div class="mobilemenubar">
          <i class="fa fa-bars"></i>
          </div>
      </div>
    </div>
  </div>
</div>
<!--main-menu End-->


 <div id="fbboxdiv3">
     <div class="closemobilecanvas">
         
     </div>
     <div class="mobilecanvas">
       <div class="mobile-menu-div">
        <div class="row" style="padding:10px;">
            <div class="col-9">
                <div class="logo">
                    <a href="{{route('index')}}"><img src="{{asset('images/'.App\general::first()->logo)}}" style="width: 150px;padding: 5px;" alt="Natore-IT Webhosting and Domain Register Service"></a>
                </div>
            </div>
            <div class="col-3" style="text-align: right;">
                <a id="fbboxdiv4"><i class="fa fa-times" ></i></a>
            </div>
        </div>
       </div>
       <div class="mobile-menu-body">
           <ul>
               <li><a href="{{route('index')}}">HOME</a></li>
               <li><a href="#">HOSTING</a>
                <span class="fa fa-angle-down"></span>
               <ul class="submenu">
                   <li><a href="{{route('shared_hosting')}}"><i class="fa fa-users"></i> Share Hosting</a></li>
                   <li><a href="{{route('wordpress_hosting')}}"><i class="fa fa-wordpress"></i> WordPress Hosting</a></li>
                   <li><a href="{{route('ecommerce_hosting')}}"><i class="fa fa-cart-plus"></i> E-commerce Hosting</a></li>
                   <li><a href="{{route('reseller_hosting')}}"><i class="fa fa-thumbs-o-up"></i> Reseller Hosting</a></li>
{{-- hidden for now:
                   <li><a href="{{route('master_reseller_hosting')}}"><i class="fa fa-server"></i> Master Reseller Hosting</a></li>
                   <li><a href="{{route('alpha_master_reseller_hosting')}}"><i class="fa fa-server"></i> Alpha Master Reseller Hosting</a></li>
--}}
               </ul>
               </li>
               <li><a href="{{route('web_design')}}">SOFTWARE </a> <span class="fa fa-angle-down"></span>
                    <ul class="submenu">
                       <li><a href="{{route('erpSoftware')}}"><i class="fa fa-cogs"></i> Garments ERP Software</a></li>
                       <li><a href="{{route('posSoftware')}}"><i class="fa fa-desktop" aria-hidden="true"></i> Pos Software </a></li>
                        <li><a href="{{route('crmSoftware')}}"><i class="fa fa-desktop" aria-hidden="true"></i> CRM Software </a></li>
                      <li><a href="{{route('softwareSolution')}}"><i class="fa fa-code"></i> Software Solution</a></li>
                       <li><a href="{{route('multiVendorEcommerce')}}"><i class="fa fa-cart-plus"></i> Multi Vendor Ecommerce</a></li>
                   </ul>
               </li>
               <li><a href="{{route('vps')}}">VPS</a></li>
               <li><a href="{{route('ssl')}}">SSL</a></li>
               <li><a href="{{route('domain')}}">DOMAIN</a></li>
               <li><a href="{{route('seo')}}">SEO</a></li>
               <li><a href="{{route('about_us')}}">ABOUT</a></li>
               <li><a href="{{route('portfolio')}}">PORTFOLIO</a></li>
               <li><a href="https://blog.natoreit.com">BLOG</a></li>
               <li><a href="{{route('customer_opinion')}}">REVIEW</a></li>
               <li><a href="{{route('contact_us')}}">CONTACT</a></li>
           </ul>
       </div>
       <div class="call-us">
            <a href="tel:01628 092045"><i class="fa fa-phone"></i> 01628 092045</a>
        </div>
    </div>
</div>
	


<!--Header Part End-->