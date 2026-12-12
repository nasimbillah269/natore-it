
 <!--Footer Part Start-->

 <!--Footer Top Start-->
<div class="footer-top">
  <div class="container">
    <div class="row">
      <div class="col-md-5">
        <div class="help-number">
        <p><span>NEED HELP?</span> 01648471607</p>
        <h2>01628 092045</h2>
        </div>
      </div>
      <div class="col-md-7">
        <div class="subsribe-form">
        <p>Sign up to Newsletter for get special offers</p>
        <form action="{{route('subscribe')}}" class="form-subcribers" method="post">
            @csrf
        <input type="email" name="email" class="form-control" placeholder="Please Enter Your E-mail">
        <button type="submit" class="btn subscribe">SUBSCRIBE</button>
        </form>
        </div>
        <div class="subscribemsg" style="color: white;margin: 0 20px;">
        </div>
      </div>
    </div>
  </div>
</div>
 <!--Footer Top End-->
 
  <div class="footer">
    <div class="container" >
      <div class="row" >
        <div class="col-md-3">
          <div  class="footer-widget footer-widget-one">
               <h5>Hosting Packages</h5>
               <ul style="text-align:left;">
                <li><a href="{{route('shared_hosting')}}">Shared Hosting</a></li>
                <li><a href="{{route('reseller_hosting')}}">Reseller Hosting</a></li>
                <li><a href="{{route('ecommerce_hosting')}}">E-commerce Hosting</a></li>
                <li><a href="{{route('newspaper_hosting')}}">Newspaper Web Hosting</a></li>
                <li><a href="{{route('wordpress_hosting')}}">Wordpress Hosting</a></li>
                <li><a href="{{route('master_reseller_hosting')}}">Master Reseller Hosting</a></li>
                <!--<li><a href="">Dedicated Servers</a></li>-->
                <li><a href="{{route('demo_hosting')}}">Demo cPanel</a></li>
              </ul>
              <div class="follow-us">
                <h5>Follow Us</h5>
                <ul >
                @if(!App\General::site()->facebook_link==null)
                  <li><a href="{{App\General::site()->facebook_link}}" target="_blank"><i class="fa fa-facebook" style="background: #2b87c7;"></i></a></li>
                @endif
                @if(!App\General::site()->twitter_link==null)
                  <li><a href="{{App\General::site()->twitter_link}}" target="_blank"><i class="fa fa-twitter" style="background: #38c0dd;"></i></a></li>
                @endif
                @if(!App\General::site()->linkdin_link==null)
                  <li><a href="{{App\General::site()->linkdin_link}}" target="_blank"><i class="fa fa-linkedin" style="background: #2862d8;"></i></a></li>
                @endif
                @if(!App\General::site()->youtube_link==null)
                  <li><a href="{{App\General::site()->youtube_link}}" target="_blank"><i class="fa fa-youtube" style="background: #b34300;"></i></a></li>
                @endif
                </ul>
              </div>
          </div>
        </div>
        <div class="col-md-3">
           <div  class="footer-widget footer-widget-two">
            <h5>Our Services</h5>
            <ul>
              <li><a href="{{route('web_design')}}">Web Design</a></li>
              <li><a href="{{route('seo')}}">SEO</a></li>
            </ul>
            <h5 >Resources</h5>
            <ul>
               <li><a href="https://blog.natoreit.com/outlook-configuration-step-by-step-webmail/">Outlook configuration step by step</a></li>
              <li><a href="https://blog.natoreit.com/3-reasons-websites-are-vital-for-small-businesses/">3 Reasons Websites Are Vital for Small Businesses</a></li>
            </ul>
            <h5>We Accept</h5>
            <img src="{{asset('images/paymentimg.png')}}" style="background: white;padding: 5px;" alt="Natore-IT Payment Method" width="100%">
          </div>
        </div>
        <div class="col-md-3">
          <div  class="footer-widget footer-widget-three">
             <h5>Company</h5>
              <ul>
                <li><a href="{{route('about_us')}}">About Us</a></li>
                <li><a href="{{route('blog')}}">News / Blogs</a></li>
                <li><a href="{{route('refund_policy')}}">Refund Policy</a></li>
              </ul>
              <h5>Support</h5>
              <ul>
                <li><a href="{{route('contact_us')}}">Product Support</a></li>
                <li><a href="tel:+8801648471607">Support Team No :+8801648471607</a></li>
                <li><a href="{{route('contact_us')}}">Contact Us</a></li>
                <li><a href="{{route('blog')}}">Knowledge Base</a></li>
                <li><a href="{{route('payment_method')}}">Payment Method</a></li>
              </ul>
          </div>
        </div>
        <div class="col-md-3">
          <div  class="footer-widget footer-widget-four">
          <h5>Contact Us</h5>
            <p>
              House:7, Road 14/C, Sector: 4,<br>
                Uttara, Dhaka-1230. Bangladesh.<br>
                Phone: +8801628092045<br>
                Phone: +8801738611938<br>
                Support Team No:+8801648471607<br>
                Website: www.natoreit.com<br>
                Whatsapp: +8801738611938<br>
                Mail: <a href="https://www.natoreit.com/">info@natoreit.com</a> <br>
            </p>
            <h5>Location Map</h5>
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d29189.294696560264!2d90.40105!3d23.866139!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xdce189c32e361a0a!2sNatore-IT!5e0!3m2!1sen!2sbd!4v1642245382357!5m2!1sen!2sbd" width="100%" height="100" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
          </div>
        </div>
    </div>
  </div>
</div>

<!--Footer Bottom Start-->
<div class="footer-bottom">
    <div class="container">
      <div  class="row">
        <div class="col-md-6">
          <div class="copytright-text">
            <p >Copyright © 2015-23 <a href="#">Natore-IT</a> - All rights reserved.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="footer-bottom-menu">
            <ul>
              <li><a href="{{route('terms_service')}}">Terms & Service |</a></li>
              <li><a href="{{route('privacy_policy')}}">Privacy Policy</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
<!--Footer Bottom Start-->

<!--Footer Part End-->