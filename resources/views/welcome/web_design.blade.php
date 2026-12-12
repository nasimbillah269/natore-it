@extends('layouts.welcomelayouts.app')
@section('title')
<title>Website Design In Dhaka - Best Web Design In BD </title>
<meta name="description" content="Natore-IT  Web Design In Dhaka Bangladeh, Best web design company from Bangladesh for all your website design, web application development, eCommerce website projects to outsource.">
<meta name="keywords" content="Website Design In Dhaka,Best Web design in dhaka Bangladesh,Best Web design in uttara,best e-commerce web design in dhaka,top Web Design & Development In uttara, Best Web Design company in uttara">
<meta property="og:title" content="Website Design In Dhaka - Best Web Design In BD">
<meta property="og:description" content="Natore-IT  Web Design In Dhaka Bangladeh, Best web design company from Bangladesh for all your website design, web application development, eCommerce website projects to outsource.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('web_design')}}">
@endsection
@push('css')
<style>
    .domain-hosting-title1 h1 {
    padding: 10px;
    text-align: center;
    color: #2e7cb5;
    font-size: 30px;
    }
    .webdesigntext {
    padding: 10px;
    text-align: justify;
    }
</style>
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Web Design'])
  <!--Hosting package part start-->
<div class="hosting-package-div">
  <div class="container">
    <div class="hosting-package-title">
    <h1>Web Design Package for you</h1>
    <p style="font-size: 12px;margin-top: 0;margin-bottom: 40px;color: gray;font-style: normal">Natore-IT Providing you with a hesitate free Web Design service we take words look the believable.</p>
    </div>
    <div class="hosting-package">
        <div class="row">
          <div class="col-md-3" style="padding: 10px;">
            <div class="host-package-grid">
              <div class="hosting-packages-title">
                <h4>BASIC</h4>
              </div>
              <div class="hosting-packages-price">
                <p><strong>$62</strong>/One Time </p>
                <span>Regularly $100</span>
                <a href="https://billing.natoreit.com/cart.php?a=add&pid=5&carttpl=boxes" class="btn">ORDER NOW</a>
              </div>
              <ul>
                <li>1 .com domain</li>
                <li>1 GB Hosting</li>
                <li>Unlimited Monthly Bandwidth</li>
                <li>1-5 Pages</li>
                <li>Dynamic Website</li>
                <li>Responsive Web Design</li>
                <li>On Page SEO</li>
                <li>Email : 10</li>
                <li><strong>Life Time Support</strong></li>
                <li>Renewal Fee : $24</li>
              </ul>
            </div>
          </div>
          <div class="col-md-3" style="padding: 10px;">
            <div class="host-package-grid hightlight">
              <img src="{{asset('images/best-seller.png')}}" alt="best reseller business hosting">
              <div class="hosting-packages-title">
                <h4>BUSINESS</h4>
              </div>
              <div class="hosting-packages-price" style="background:#3183d7;">
                <p><strong>$93</strong>/One Time </p>
                <span>Regularly $150</span>
                <a href="{{route('contact_us')}}" class="btn">ORDER NOW</a>
              </div>
              <ul>
                <li>1 .com domain</li>
                <li>2 GB Hosting</li>
                <li>Unlimited Monthly Bandwidth</li>
                <li>5-10 Pages</li>
                <li>Dynamic Website</li>
                <li>Responsive Web Design</li>
                <li>On Page SEO</li>
                <li>Email : 20</li>
                <li><strong>Life Time Support</strong></li>
                <li>Renewal Fee : $30</li>
              </ul>
            </div>
          </div>
          <div class="col-md-3" style="padding: 10px;">
            <div class="host-package-grid">
              <div class="hosting-packages-title">
                <h4>E-COMMERCE</h4>
              </div>
              <div class="hosting-packages-price">
                <p><strong>$150</strong>/One Time </p>
                <span>Regularly $300</span>
                <a href="{{route('contact_us')}}" class="btn">ORDER NOW</a>
              </div>
              <ul>
                <li>1 .com domain</li>
                <li>5 GB Hosting</li>
                <li>Unlimited Monthly Bandwidth</li>
                <li>Unlimited Pages</li>
                <li>Dynamic Website</li>
                <li>Responsive Web Design</li>
                <li>On Page SEO</li>
                <li>Email : Unlimited</li>
                <li><strong>Life Time Support</strong></li>
                <li>Renewal Fee : $37</li>
              </ul>
            </div>
          </div>
          <div class="col-md-3" style="padding: 10px;">
            <div class="host-package-grid">
              <div class="hosting-packages-title">
                <h4>CLASSIFIED OR NEWSPAPER</h4>
              </div>
              <div class="hosting-packages-price">
                <p><strong>$190</strong>/One Time </p>
                <span>Regularly $450</span>
                <a href="{{route('contact_us')}}" class="btn">ORDER NOW</a>
              </div>
              <ul>
                <li>1 .com domain</li>
                <li>Unlimited Hosting</li>
                <li>Unlimited Monthly Bandwidth</li>
                <li>Unlimited  Pages</li>
                <li>Dynamic Website</li>
                <li>Responsive Web Design</li>
                <li>On Page SEO</li>
                <li>Email : Unlimited </li>
                <li><strong>Life Time Support</strong></li>
                <li>Renewal Fee : $75</li>
              </ul>
            </div>
          </div>
        </div>
    </div>
  </div>
</div>

<!--Hosting package part End-->

<!--why-choose part End-->
<div class="why-choose">
    <div class="container">
      <div class="why-choose-title">
        <h2>WHY CHOOSE US</h2>
      </div>
      <div class="row">
        <div class="col-md-4" style="padding: 15px 10px;">
          <div class="row">
            <div class="col-3" style="padding: 0;">
              <i class="fa fa-download element-icon "></i>
            </div>
            <div class="col-9" style="padding: 0;">
              <h4>Backups Available</h4>
              <p>Email, Database, files backup is available. Also create full backup & restore..</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" style="padding: 15px 10px;">
          <div class="row">
            <div class="col-3" style="padding: 0;">
              <i class="fa fa-sitemap element-icon "></i>
            </div>
            <div class="col-9" style="padding: 0;">
              <h4>Unlimited Email Addresses</h4>
              <p>Create as many email addresses, and email forwards as you need!</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" style="padding: 15px 10px;">
          <div class="row">
            <div class="col-3" style="padding: 0;">
              <i class="fa fa-desktop element-icon"></i>
            </div>
            <div class="col-9" style="padding: 0;">
              <h4>Reliable Hardware</h4>
              <p>If a major vulnerability appears, we develop & apply server-level fixes.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" style="padding: 15px 10px;">
          <div class="row">
            <div class="col-3" style="padding: 0;">
              <i class="fa fa-rocket element-icon "></i>
            </div>
            <div class="col-9" style="padding: 0;">
              <h4>Autoupdates</h4>
              <p>We update WordPress core and plugins to keep your site protected.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" style="padding:15px 10px;">
          <div class="row">
            <div class="col-3" style="padding: 0;">
              <i class="fa fa-cog element-icon "></i>
            </div>
            <div class="col-9" style="padding: 0;">
              <h4>CloudFlare Integration</h4>
              <p>Cache content and filter malicious traffic before it hits your server.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4" style="padding: 15px 10px;">
          <div class="row">
            <div class="col-3" style="padding: 0;">
              <i class="fa fa-clock-o element-icon "></i>
            </div>
            <div class="col-9" style="padding: 0;">
              <h4>Free 24×7/365 Support</h4>
              <p>You can reach our team at any time, day or night.</p>
            </div>
          </div>
        </div>

      </div>
    </div>
</div>
<!--why-choose part End-->

<!--domain-hosting part End-->
<div class="domain-hosting-div">
  <div class="domain-hosting-title1">
    <h1>Web Design and Development</h1>
  </div>
  <div class="container">
      <div class="webdesigntext">
      <h3>What is Web Design?</h3>
      <p>Web design refers to the design of websites that are displayed on the internet. It usually refers to the user experience aspects of website development rather than software development. Web design used to be focused on designing websites for desktop browsers; however, since the mid-2010 s, design for mobile and tablet browsers has become ever-increasingly important.</p>
      <p>A web designer works on the appearance, layout, and, in some cases, content of a website. Appearance, for instance, relates to the colors, font, and images used. Layout refers to how information is structured and categorized. Good web design is easy to use, aesthetically pleasing and suits the user group and brand of the website. Many web pages are designed with a focus on simplicity so that no extraneous information and functionality that might distract or confuse users appears. As the keystone of a web designer’s output is a site that wins and fosters the trust of the target audience, removing as many potential points of user frustration as possible is a critical consideration.</p>
      <p>Two of the most common methods for designing websites that work well both on desktop and mobile are responsive and adaptive design. In responsive design, content moves dynamically depending on screen size; in adaptive design, the website content is fixed in layout sizes that match common screen sizes. Preserving a layout that is as consistent as possible between devices is crucial to maintain user trust and engagement. As responsive design can present difficulties in this regard, designers must be careful in the relinquishing control of how their work will appear. If they are responsible for the content as well, while they may need to broaden their skill set, they will enjoy having the advantage of full control of the finished product.</p>
      <h3>What is the use of Web design?</h3>
      <p>Web design is a process of conceptualizing, planning, and building a collection of electronic files that determine the layout, colors, text styles, structure, graphics, images, and use of interactive features that deliver pages to your site visitors.</p>
       <h3>Is Web Design a good career?</h3>
       <p>The easy answer is YES, it is still a good career in the sense that it still pays well. As far as prospects, many of the job postings come from the traditional employers of web designers. The technology skills you possess are critical to getting a job — that is because many others have these skills and more.</p>
       <h4>Tips to Learn Web Design …!!</h4>
       <ul>
           <li>Start a Website. The best way to start learning web design is to start doing it.</li>
           <li>Read Everything You Can. Start reading.</li>
           <li>Be An Effective Communicator.</li>
           <li>Subscribe to Tuts+ & Enveitg Elements.</li>
           <li>Think in HTML.</li>
           <li>Play with Code at Code academy.</li>
           <li>Learn to Understand CSS</li>
           <li> Apply Your Design Skills to the Web.</li>
       </ul>
       <h3>What is the main purpose of the website?</h3>
       <p>What is the purpose of a website? So there you have it, the purpose of a website is to turn visitors into prospects. And the way to do this is to identify the major user types visiting your site, speak to their needs, and give them a clear action step to take next.</p>
       <p>Natore-IT is a Web Design Providers company in Bangladesh.</p>
      </div>
  </div>
  <div class="domain-hosting-title">
    <h2>DOMAIN, HOSTING, WEB DESIGN & SEO SERVICE</h2>
  </div>
  <div class="domain-hosting-towin">
    <div class="container">
        <div class="row">
          <div class="col-md-6" style="padding: 0;">
            <div class="domain-hosting-left">
              <div class="row">
                <div class="col-2" style="padding: 0;">
                  <i class="fa fa-desktop element-icon "></i>
                </div>
                <div class="col-10" style="padding: 0;">
                  <p>Create your own website with our</p>
                  <h2>Web site builder </h2>
                </div>
              </div>
              <ul>
                <li><i class="fa fa-long-arrow-right"></i> EASY TO USE - build your professional site simply. </li>
                <li><i class="fa fa-long-arrow-right"></i> HUNDREDS! of customizable designs, media contents. </li>
                <li><i class="fa fa-long-arrow-right"></i> FREE domain, hosting, database, FTP account and business email.<br><span>Starting at Just $62 only.</span> </li>
              </ul>
              <a href="" class="btn">READ MORE</a>
            </div>
          </div>
          <div class="col-md-6" >
            <div class="domain-hosting-left">
              <ul>
                <li><i class="fa fa-long-arrow-right"></i> Landing Page Website </li>
                <li><i class="fa fa-long-arrow-right"></i> Dynamic Website Design</li>
                <li><i class="fa fa-long-arrow-right"></i> E-commerce Website</li>
                <li><i class="fa fa-long-arrow-right"></i> Newspaper Websites</li>
                <li><i class="fa fa-long-arrow-right"></i> Classified Website</li>
                <li><i class="fa fa-long-arrow-right"></i> SEO </li>
                <li><i class="fa fa-long-arrow-right"></i> Facebook Marketing </li> 
              </ul>
            </div>
          </div>
        </div>
    </div>
  </div>

</div>
<!--domain-hosting part End-->
 
@endsection
@push('js')
@endpush