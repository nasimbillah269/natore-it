@extends('layouts.welcomelayouts.app') @section('title')
@include('partials.seo', [
  'title'       => 'CRM Software in Bangladesh | Online CRM - Natore-IT',
  'description' => 'Online CRM software in Bangladesh: manage leads, customers, follow-ups, sales pipeline, tasks, invoices and team performance from one web based dashboard.',
  'keywords'    => 'crm software, crm software in bangladesh, crm software bd, best crm software in bangladesh, online crm software, web based crm software, customer relationship management software, lead management software, sales crm software, sales pipeline software, customer management software, follow up software, crm for small business, real estate crm software, crm software company in dhaka, crm software price in bangladesh, laravel crm software, natore-it crm',
  'url'         => route('crmSoftware'),
  'image'       => asset('images/crm-opt.webp'),
  'software'    => [
    'name'     => 'CRM Software',
    'category' => 'BusinessApplication',
    'features' => ['Lead management', 'Customer management', 'Follow-ups & reminders', 'Sales pipeline', 'Task management', 'Team performance reports'],
  ],
])
@endsection @push('css')
<style>
    .vendor-img img {
        max-width: 100%;
        border: 1px solid #a3a3a3;
            width: 100%;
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
    
    
    
     .hosting-price-package-div {
        margin: 0px 0 !important;
        padding-top: 10px;
        background-color: transparent; /* same as page background, so no visible seam under the banner */
    }
    
     .feature-section {
        padding: 50px 0;
        background-color: #f1f5f9;
    }

    .card-feature {
      background-color: #fff;
      border-radius: 10px;
      border-left: 4px solid #0d6efd;
      border-right: 4px solid #0d6efd;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
      padding: 20px;
      transition: all 0.3s ease-in-out;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      margin-bottom: 20px;
    }

    .card-feature:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .card-feature h5 {
      color: #0d6efd;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .card-feature ul {
      padding-left: 20px;
      margin-bottom: 0;
    }

    .card-feature ul li {
      margin-bottom: 8px;
      font-size: 15px;
    }

    .section-title {
      font-size: 32px;
      font-weight: bold;
      color: #333;
    text-transform: uppercase;
    }
    
    .intro-card {
        background: #ffff;
        border-left: 5px solid #0d6efd;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        transition: all 0.3s ease-in-out;
    }

    .intro-card:hover {
        background: #fff;
        transform: translateY(-5px);
    }

    .intro-card p {
        font-size: 16px;
        color: #333;
        line-height: 1.8;
        margin: 0;
    }
    
    @media only screen and (max-width: 769px) {
        .section-title {
            font-size: 20px;
        }
    }
    
    
</style>
@endpush @section('contents')
<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
    <h1>CRM Software in Bangladesh</h1>
    <p><a href="{{route('index')}}">Home </a>/ CRM Software</p>
</div>
<!--Page Head End-->

<!--Multi Vendor package part start-->

<div class="hosting-price-package-div">
    <div class="container">
        <div class="hosting-price-package-div-title">
            <h2>Online CRM Software</h2>
        </div>
        <div class="hosting-price-package">
            <div class="row">
                <div class="col-md-12">
                     <div class="intro-card">
                        <p>
                            <strong>Introducing CRM</strong> Our state-of-the-art CRM software, built with PHP and Laravel, is designed to simplify and enhance your daily business operations. 
                            This all-in-one solution is perfect for efficiently managing customer relationships, sales pipelines, and team collaboration. It enables seamless tracking of leads,
                            clients, and communications while providing insightful analytics to boost productivity and customer satisfaction. Furthermore, this CRM system streamlines task
                            management, automates follow-ups, and ensures smarter decision-making for your business growth.
                        </p>
                    </div>
                   
                </div>
                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/crm-opt.webp')}}" width="1600" height="1000" style="max-width:100%;height:auto" alt="Natore-IT CRM software dashboard - online CRM software in Bangladesh" />
                    </div>
                </div>
           
            </div>
        </div>
    </div>
</div>

 <section class="feature-section">
    <div class="container">
      <h2 class="text-center section-title mb-5">Exciting Features of CRM </h2>
          <div class="row g-4">
    
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>1. Dashboard</h5>
                  <ul>
                    <li>Interactive analytics and KPIs</li>
                    <li>Leads, deals, and activity overview</li>
                    <li>Customer engagement summary</li>
                    <li>Team performance metrics</li>
                    <li>Revenue and conversion insights</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>2. Lead Management</h5>
                  <ul>
                    <li>Create and track new leads</li>
                    <li>Assign leads to team members</li>
                    <li>Lead scoring and prioritization</li>
                    <li>Convert leads into customers</li>
                    <li>Lead source tracking</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>3. Customer Management</h5>
                  <ul>
                    <li>Centralized customer database</li>
                    <li>Detailed customer profiles</li>
                    <li>Communication and interaction history</li>
                    <li>Follow-up scheduling</li>
                    <li>Segmentation and filtering</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>4. Sales Pipeline</h5>
                  <ul>
                    <li>Customizable sales stages</li>
                    <li>Drag-and-drop deal movement</li>
                    <li>Pipeline visualization</li>
                    <li>Track potential revenue</li>
                    <li>Sales forecasting</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>5. Task & Activity Management</h5>
                  <ul>
                    <li>Create, assign, and track tasks</li>
                    <li>Follow-up reminders</li>
                    <li>Meeting scheduling</li>
                    <li>Email and call logs</li>
                    <li>Team collaboration tools</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>6. Marketing Automation</h5>
                  <ul>
                    <li>Email campaign management</li>
                    <li>Lead nurturing automation</li>
                    <li>Custom email templates</li>
                    <li>Campaign performance tracking</li>
                    <li>Audience segmentation</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>7. Communication Center</h5>
                  <ul>
                    <li>Built-in messaging and notes</li>
                    <li>Email and SMS integration</li>
                    <li>Customer chat records</li>
                    <li>Notifications and alerts</li>
                    <li>Internal team chat support</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>8. Invoices & Payments</h5>
                  <ul>
                    <li>Generate professional invoices</li>
                    <li>Track payments and dues</li>
                    <li>Customer billing history</li>
                    <li>Tax and discount setup</li>
                    <li>Payment gateway integration</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>9. Team Management</h5>
                  <ul>
                    <li>Employee roles and permissions</li>
                    <li>Team activity logs</li>
                    <li>Performance tracking</li>
                    <li>Collaboration across departments</li>
                    <li>Access control system</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>10. Reports & Analytics</h5>
                  <ul>
                    <li>Lead and sales reports</li>
                    <li>Revenue and conversion trends</li>
                    <li>Customer retention reports</li>
                    <li>Agent performance reports</li>
                    <li>Custom report generation</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>11. Support & Tickets</h5>
                  <ul>
                    <li>Customer support ticket system</li>
                    <li>Assign and prioritize issues</li>
                    <li>Status tracking and notifications</li>
                    <li>Support history management</li>
                    <li>Customer feedback log</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>12. File Management</h5>
                  <ul>
                    <li>Upload and manage documents</li>
                    <li>Attach files to leads or customers</li>
                    <li>Secure cloud storage</li>
                    <li>Version control</li>
                    <li>Download and share access</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>13. HR Management</h5>
                  <ul>
                    <li>Employee Users</li>
                    <li>Supper Admin</li>
                    <li>Roles Setup</li>
                    <li>Department</li>
                    <li> Designation</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>14. Notifications</h5>
                  <ul>
                    <li>Real-time alerts</li>
                    <li>Email and SMS notifications</li>
                    <li>Reminder for follow-ups</li>
                    <li>Deal stage updates</li>
                    <li>Custom notification preferences</li>
                  </ul>
                </div>
              </div>
            
              <div class="col-md-4">
                <div class="card-feature">
                  <h5>Contact Us</h5>
                  <br>
                  <a href="tel:8801628092045" class="btn btn-primary"><i class="fa fa-phone" aria-hidden="true"></i> 8801628092045</a>
                  <br><br>
                  <span>Have any questions? We’re here to help!</span>
                  <br>
                </div>
              </div>
        </div>

    </div>
  </section>

<!--Multi Vendor package part End-->

@endsection @push('js') @endpush
