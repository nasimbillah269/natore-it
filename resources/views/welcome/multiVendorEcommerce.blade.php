@extends('layouts.welcomelayouts.app') @section('title')
@include('partials.seo', [
  'title'       => 'Multi Vendor Ecommerce Website in Bangladesh | Natore-IT',
  'description' => 'Multi vendor ecommerce website and app: admin, vendor and customer panels, payment gateway and Android & iOS app, built for marketplaces in Bangladesh.',
  'keywords'    => 'multi vendor ecommerce, multi vendor ecommerce website, multi vendor ecommerce software, ecommerce website in bangladesh, ecommerce software bangladesh, marketplace website development, online shop website, ecommerce website development company in dhaka, ecommerce app development, laravel ecommerce, ecommerce website price in bangladesh, natore-it ecommerce',
  'url'         => route('multiVendorEcommerce'),
  'image'       => asset('images/home-demo-opt.webp'),
  'software'    => [
    'name'     => 'Multi Vendor Ecommerce',
    'category' => 'BusinessApplication',
    'features' => ['Admin panel', 'Vendor panel', 'Customer panel', 'Payment gateway', 'Android & iOS app'],
  ],
])
@endsection @push('css')
<style>
    .vendor-img img {
        max-width: 100%;
        border: 1px solid #a3a3a3;
    }
    .vendor-img {
        border: 2px solid #2e7cb5;
        padding: 10px;
    }
    .vendor-text h3 {
        font-size: 20px;
        text-transform: uppercase;
        color: #2e7cb5;
    }
    .vendor-text ul {
        padding-left: 15px;
        font-size: 14px;
    }
    .vendor-text h4 {
        color: #2e7cb5;
        font-size: 16px;
        text-transform: uppercase;
    }
</style>
@endpush @section('contents')
<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
    <h1>Multi Vendor Ecommerce Website in Bangladesh</h1>
    <p><a href="{{route('index')}}">Home </a>/ Multi Vendor Ecommerce</p>
</div>
<!--Page Head End-->

<!--Multi Vendor package part start-->

<div class="hosting-price-package-div">
    <div class="container">
        <div class="hosting-price-package-div-title">
            <h2>Our Multi Vendor Ecommerce All Fetured For You!</h2>
        </div>
        <div class="hosting-price-package">
            <div class="row">
                <div class="col-md-12">
                    <p>
                        Our team will ensure to combine the technical process and creative process together to develop a great website for your business which will be visually appealing and professional giving significant results while
                        meeting all your expectations.
                    </p>
                    <p>
                        One of the most important aspects during the whole process will be to manage the timeline schedule and to ensure that the agreed timelines are followed in every phase of the project. Details of key activities and
                        deliverables of every phase will be shared with Your Company to ensure it matches the requirements. Based on approval, the next phase of the project will begin.
                    </p>
                    <p>The project will have below phases:</p>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <ul>
                                    <li>Initial Mockup Designing (Proposal Stage)</li>
                                    <li>Front-end designing (After Quotation Approved)</li>
                                    <li>Functionality Development</li>
                                    <li>Bugs and Error Correction</li>
                                    <li>Real-time testing – Client Side</li>
                                    <li>Handover</li>
                                </ul>
                                <h3>SEO (Search Engine Optimize)</h3>
                                <ul>
                                    <li>Website SEO Friendly Configration</li>
                                    <li>Dynamic Alt tag, meta tag, SEO tile, SEO description</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h3>Payment getaway</h3>
                                <ul>
                                    <li>Online auto payment getaway</li>
                                    <li>EMI set-up</li>
                                    <li>Manual payment getaway</li>
                                </ul>
                                <h3>Manual payment getaway</h3>
                                <ul>
                                    <li>bKash</li>
                                    <li>Rocket</li>
                                    <li>Manual payment getaway</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h3>SMS getaway setup</h3>
                                <ul>
                                    <li>Sign-up SMS</li>
                                    <li>Order conformation SMS</li>
                                    <li>Others</li>
                                </ul>
                                <h3>Social Setup</h3>
                                <ul>
                                    <li>Social Login</li>
                                    <li>Social Registration</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/home-demo-opt.webp')}}" width="1366" height="1016" style="max-width:100%;height:auto" alt="Multi vendor ecommerce home page demo" />
                    </div>
                </div>
                <div class="col-md-12">
                    <hr />
                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h3>Design</h3>
                                <ul>
                                    <li>Initial Mockup Design will be provided in JPEG format or as snapshots</li>
                                    <li>Based on the initial design approval, we will work on the actual design of the website. The actual design will be implemented on HTML, css3 with the bootstrap framework as a Frontend design.</li>
                                    <li>We will create the frontend design for all the required pages and it will be presented to Your Company. Any modifications requirements shall be worked upon.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h3>Programming and Technologies</h3>
                                <ul>
                                    <li>The whole website will be based on PHP as the core language (Laravel).</li>
                                    <li>The backend database will be in MySQL.</li>
                                    <li>The Frontend pages will be developed in html5, CSS, JavaScript, Ajax and jQuery.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h3>Development</h3>
                                <ul>
                                    <li>The website will be developed Based on the project planning.</li>
                                    <li>Web Site will be programmed using PHP language with custom coded.</li>
                                    <li>The functionalities and web pages are scalable and can be extended when they needed.</li>
                                    <li>The website will be developed by consideration of SEO Compatibility and W3C standards.</li>
                                    <li>Website’s Coding will be, well documented and well-structured, easy to understand for future modifications or changes.</li>
                                    <li>Frontend sliders will be loaded with JavaScript</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/Admin-Panel.jpg')}}" alt="Multi vendor ecommerce admin panel" loading="lazy" />
                    </div>
                </div>
                <div class="col-md-12">
                    <hr />
                    <center>
                        <h2>Admin Panel Features:</h2>
                    </center>
                    <hr />
                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Dashboard:</h4>
                                <p>User-friendly Administrator dashboard with Features and Characteristics for better Site Management</p>

                                <h4>Vendor Management:</h4>
                                <ul>
                                    <li>Vendor Approve/ edit/delete/suspend</li>
                                    <li>Vendor products Approve/ edit/delete/suspend</li>
                                    <li>To maintain all the accounts of the vendor</li>
                                    <li>Set the percentage of commission to be taken from the vendor</li>
                                </ul>

                                <h4>Product post:</h4>
                                <ul>
                                    <li>All Products- edit, delete</li>
                                    <li>Add Product</li>
                                    <li>Regular Price</li>
                                    <li>Sell Price (Optional)</li>
                                    <li>Product Discount</li>
                                    <li>Purchase Price</li>
                                    <li>Unit Quantity</li>
                                    <li>Stock Quantity</li>
                                    <li>Unit Weight</li>
                                    <li>Stock management</li>
                                    <li>Publish Status</li>
                                    <li>Hot Deal</li>
                                    <li>Offer One</li>
                                    <li>Product Featured Images</li>
                                    <li>Product multi Images</li>
                                    <li>Category</li>
                                    <li>Sub Category Categories</li>
                                    <li>Attributes</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>All Products</h4>
                                <ul>
                                    <li>Delete product</li>
                                    <li>Delete product</li>
                                </ul>

                                <h4>Categories</h4>
                                <ul>
                                    <li>Add categories, sub categories</li>
                                    <li>Delete categories</li>
                                    <li>Edit categories, update categories</li>
                                </ul>

                                <h4>Attributes</h4>
                                <ul>
                                    <li>Add attributes</li>
                                    <li>Delete attributes</li>
                                    <li>Edit attributes, update attributes</li>
                                </ul>

                                <h4>Orders Managements</h4>
                                <ul>
                                    <li>Pending Orders</li>
                                    <li>Confirmed Orders</li>
                                    <li>Shipped Orders</li>
                                    <li>Delivered Orders</li>
                                    <li>Cancelled Orders</li>
                                    <li>Returned Orders</li>
                                    <li>Undelivered Orders</li>
                                    <li>Paid Orders</li>
                                    <li>Unpaid Orders</li>
                                </ul>

                                <h4>Report System</h4>
                                <ul>
                                    <li>Order Report</li>
                                    <li>Product Report</li>
                                    <li>Payments Reports</li>
                                    <li>Vendor Payment Reports</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Review</h4>
                                <ul>
                                    <li>Accept reviews</li>
                                    <li>Pending reviews</li>
                                </ul>

                                <h4>Pages</h4>
                                <ul>
                                    <li>All Pages</li>
                                    <li>Add page</li>
                                    <li>Delete page</li>
                                    <li>Edit page, update page</li>
                                </ul>

                                <h4>Delivery Services</h4>
                                <ul>
                                    <li>Delivery Team</li>
                                    <li>Delivery Courier</li>
                                </ul>

                                <h4>Administrator Users</h4>
                                <ul>
                                    <li>Admin User</li>
                                    <li>User Role</li>
                                </ul>

                                <h4>Customer Users</h4>
                                <ul>
                                    <li>Customer Name, Email, Phone number and address etc.</li>
                                </ul>

                                <h4>Home Slider</h4>
                                <ul>
                                    <li>Slider image upload, delete, edit</li>
                                </ul>

                                <h4>Menu Setting</h4>
                                <ul>
                                    <li>Setup menu</li>
                                </ul>

                                <h4>General Setting</h4>
                                <ul>
                                    <li>Logo change(As discussed), Language: Bangla and English ,Phone number change, Meta keyword (, / keyword), Meta Description, Google Verified Content (xxxxxx)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/vendor-Panel.jpg')}}" alt="Multi vendor ecommerce vendor panel" loading="lazy" />
                    </div>
                </div>

                <div class="col-md-12">
                    <hr />
                    <center>
                        <h2>Vendor Panel Features:</h2>
                    </center>
                    <hr />
                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Registration/ Login/ password reset</h4>
                                <ul>
                                    <li>Email/Mobile Login</li>
                                    <li>Social Registration /login</li>
                                    <li>Phone verification</li>
                                    <li>Inportant Document</li>
                                </ul>
                                <h4>Product Uploard</h4>
                                <ul>
                                    <li>All Products- edit, delete</li>
                                    <li>Add Product</li>
                                    <li>Regular Price</li>
                                    <li>Sell Price (Optional)</li>
                                    <li>Product Discount</li>
                                    <li>Purchase Price</li>
                                    <li>Unit Quantity</li>
                                    <li>Stock Quantity</li>
                                    <li>Unit Weight</li>
                                    <li>Stock management</li>
                                    <li>Publish Status</li>
                                    <li>Hot Deal</li>
                                    <li>Offer One</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <ul>
                                    <li>Product Featured Images</li>
                                    <li>Product multi Images</li>
                                    <li>Category</li>
                                    <li>Sub Category Categories</li>
                                    <li>Attributes</li>
                                </ul>
                                <h4>Order Received</h4>
                                <ul>
                                    <li>Pending Items</li>
                                    <li>Confirmed Items</li>
                                    <li>Shipped Items</li>
                                    <li>Delivered Items</li>
                                    <li>Cancelled Items</li>
                                    <li>Returned Items</li>
                                    <li>Undelivered Items</li>
                                    <li>Paid Items</li>
                                    <li>Unpaid Items</li>
                                </ul>
                                <h4>Payment Settlement</h4>
                                <ul>
                                    <li>The admin will pay the vendor after the specified amount.</li>
                                    <li>All payment information on the network will be stored</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Store Profile</h4>
                                <ul>
                                    <li>Update information: Name, Shop Name, Shop details, Email, Address, Phone number, Password. (can be change</li>
                                    <li>Business Information</li>
                                    <li>Bank Documents Details</li>
                                    <li>Vendor Warehouse information</li>
                                </ul>

                                <h4>Finance Report</h4>
                                <ul>
                                    <li>Vendor Releace Balance Withdrawal Request</li>
                                    <li>Pendding Request Invoice Report</li>
                                    <li>Completed Payment Report</li>
                                    <li>7 Day Return Balance</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/mypanel.jpg')}}" alt="Ecommerce customer panel" loading="lazy" />
                    </div>
                </div>
                <div class="col-md-12">
                    <hr />
                    <center>
                        <h2>Customer Panel Features:</h2>
                    </center>
                    <hr />
                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Registration/ Login/ password reset</h4>
                                <ul>
                                    <li>Email/Mobile Login</li>
                                    <li>Social Registration /login</li>
                                    <li>Phone verification</li>
                                </ul>
                                <h4>Manage My Account</h4>
                                <ul>
                                    <li>Update information: Name, Email, Address, Phone number, Password. (can be change)</li>
                                    <li>Address Book - Show address information</li>
                                    <li>Change Password</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>My Orders</h4>
                                <ul>
                                    <li>My All Orders</li>
                                    <li>Order Status Pending, Confirmed , On Delivery, Completed</li>
                                    <li>Show Order Details Invoice</li>
                                    <li>All Status Time show</li>
                                    <li>Payment Status</li>
                                </ul>
                                <h4>Return & Cancellations</h4>
                                <ul>
                                    <li>Return and Cancel Orders</li>
                                    <li>Return Resions show</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>My Review</h4>
                                <ul>
                                    <li>All Review List</li>
                                    <li>Review status</li>
                                    <li>Review View</li>
                                </ul>

                                <h4>Balance Wallet</h4>
                                <ul>
                                    <li>Balance Wallet Ammount Show</li>
                                    <li>Balance Transection Show</li>
                                    <li>Balance Add By payment Method</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/apps.jpg')}}" alt="Ecommerce Android and iOS app" loading="lazy" />
                    </div>
                </div>
                <div class="col-md-12">
                    <hr />
                    <center>
                        <h2>App Android & IOS (API Based)</h2>
                    </center>
                    <hr />
                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <ul>
                                    <li>Easy sign-up process</li>
                                    <li>Super-fast checkout</li>
                                    <li>Sending push notifications</li>
                                    <li>Offline functionality</li>
                                    <li>Allow reviews of your app</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <ul>
                                    <li>Advanced search capability</li>
                                    <li>Customer wishlists</li>
                                    <li>Effortless log in</li>
                                    <li>A selection of payment options</li>
                                    <li>In-store features</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <ul>
                                    <li>Detailed product information</li>
                                    <li>Available to review orders</li>
                                    <li>Managing orders and returns</li>
                                    <li>Personalized user experience</li>
                                    <li>Customer service support</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <hr />
                    <center>
                        <h2>Our Deals Fetured</h2>
                    </center>
                    <hr />

                    <div class="row">
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>SEO Compatibility</h4>
                                <ul>
                                    <li>
                                        While developing the website, we will use a structured approach to represent your business and the services you provide in the best possible way which will allow the search engine to easily crawl and
                                        easily understand the content
                                    </li>
                                    <li>
                                        For better crawling and accessibility, we will focus on the indexation and link structure. We will use a sensible naming convention with the keywords for the URLs to make them more SEO friendly. •
                                        Effective navigation is one of the most important parts of website usability. Your website will be well-structured and easy to navigate for the users to access the relevant information with good
                                        search features, good internal linking, informative headers and footers. • Mobile-friendly design for your website. We will give equal consideration to the mobile layout of your website as most of
                                        your prospective customers will use mobiles to search for and browse your website. From the SEO perspective, mobile friendliness is a confirmed ranking factor for mobile search. We will work to
                                        optimize the experience of mobile users for more traffic and engagement
                                    </li>
                                    <li>
                                        Another important consideration will be the page speed. A customer could be impatient or might not always have a great data connection. We will optimize the website for mobile-friendliness, mobile
                                        speed and desktop speed.
                                    </li>
                                    <li>
                                        For usability, various factors will be combined together – page layout, visual hierarchy, home page, site navigation, site search, great design. We will consider HTML title tags, Meta description tags
                                        and Heading tags for better usability
                                    </li>
                                    <li>We will work on image optimization. Unique/relevant images, with a high-quality format, reduced sizes and a concise caption.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Security</h4>
                                <ul>
                                    <li>All data stored in the database will be fully encrypted.</li>
                                    <li>Basic Database Schema will be encrypted as per MD5 Meta Encryption method.</li>
                                    <li>
                                        By developing the website through PHP (Laravel), the website will have high- level security.
                                    </li>
                                    <li>
                                        We follow OWASP (Open Web Application Security Project) principles.
                                    </li>
                                    <li>
                                        Before we deliver the project and while inside the maintenance period the whole website will be monitored, and files & coding will be scanned regularly.
                                    </li>
                                    <li>
                                        We build 13-layered anti-injection codes for high-end security.
                                    </li>
                                </ul>
                                <h4>Website Maintenance Support</h4>
                                <ul>
                                    <li>Initial Maintenance duration of 3 months is included with the Website Development package. Required additional years can be purchased with NFINITY8.</li>
                                    <li>Maintenance will include solving any future errors on the website, optimization issues, slow loading issues due to any website’s files or coding other than web hosting issues.</li>
                                    <li>
                                        Any update or maintenance will be informed a day before implementation in case the task has any Downtime.
                                    </li>
                                    <li>
                                        Website support/maintenance responsible for any bugs or issues only. New features or ideas implementation or modifications/changes will not consider as support.
                                    </li>
                                    <li>
                                        NFINITY8 will be having the full administrator rights, while we are IN contract for maintaining your website, to avoid any technical issues, we will provide Editor Access or Content Admin Rights only
                                        to the user.
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="vendor-text">
                                <h4>Implementation</h4>
                                <ul>
                                    <li>The website migration from testing server to live server will be done by our team</li>
                                    <li>
                                        The website live implementation will be done after all the tests are done
                                    </li>
                                    <li>
                                        After the implementation, we will do the website optimization
                                    </li>
                                </ul>
                                <h4>Testing</h4>
                                <p>
                                    Testing is a critical part of our quality control process that allows us to make sure your website works correctly for every user, no matter where they are or what device they use to access your website.
                                </p>
                                <ul>
                                    <li>The website will be fully tested on our end, for bugs and usability issues.</li>
                                    <li>We will ensure the website works in multiple browsers, different sized monitors and cross-platform devices.</li>
                                    <li>We will ensure the website works in multiple browsers, different sized monitors and cross-platform devices.</li>
                                    <li>
                                        The testing will be done with our testing team using W3 standards and in-house checklist.
                                    </li>
                                    <li>
                                        AB testing will be done by our testing team to ensure the navigations and page continuities works properly.
                                    </li>
                                    <li>
                                        Website testing by Client
                                    </li>
                                    <li>
                                        Website will be presented to Your Company to test the web pages, navigations and front end.
                                    </li>
                                    <li>
                                        The temporary website for testing will be available on client testing URL with password protected access.
                                    </li>
                                    <li>
                                        We will test with the client to fix any UI/UX issues and improvements of the website.
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Multi Vendor package part End-->

@endsection @push('js') @endpush
