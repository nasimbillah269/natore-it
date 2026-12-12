@extends('layouts.welcomelayouts.app') @section('title')
@include('partials.seo', [
  'title'       => 'Garments ERP Software in Bangladesh | Natore-IT',
  'description' => 'Garments ERP software in Bangladesh: HR, payroll, attendance, accounts, inventory, merchandising, production and commercial in one web based ERP system.',
  'keywords'    => 'garments erp software, garments erp software in bangladesh, erp software, erp software in bangladesh, erp software bd, best erp software in bangladesh, garments management software, apparel erp software, textile erp software, rmg erp software, garments factory management software, merchandising software, garments production management software, garments inventory software, garments accounts software, hr payroll software bangladesh, attendance management software, cloud erp software, web based erp software, erp software company in dhaka, erp software price in bangladesh, buying house software, natore-it erp',
  'url'         => route('erpSoftware'),
  'image'       => asset('images/software/erp-dashboard-1.png'),
  'software'    => [
    'name'     => 'Garments ERP Software',
    'category' => 'BusinessApplication',
    'features' => ['HR & attendance', 'Payroll', 'Accounts & finance', 'Inventory & store', 'Merchandising', 'Planning', 'Production', 'Commercial & export', 'Approvals & audit log', 'Role based access'],
  ],
])
@endsection @push('css')
<style>
    .hosting-price-package-div {
        margin: 0px 0 !important;
        padding-top: 10px;
        background-color: #f1f5f9;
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
        background: #fff;
        border-left: 5px solid #0d6efd;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        transition: all 0.3s ease-in-out;
    }

    .intro-card:hover {
        transform: translateY(-5px);
    }

    .intro-card p {
        font-size: 16px;
        color: #333;
        line-height: 1.8;
        margin: 0;
    }

    /* screenshot viewer: big screen + clickable thumbnails */
    .erp-shots {
        border: 2px solid #2e7cb5;
        padding: 10px;
        background: #fff;
        margin-bottom: 30px;
    }
    .erp-main {
        position: relative;
        overflow: hidden;
        border: 1px solid #a3a3a3;
        background: #f4f6fa;
    }
    .erp-main img {
        display: block;
        width: 100%;
        height: auto;
        aspect-ratio: 1900 / 860;
        object-fit: contain;
        object-position: top center;
        transition: opacity .35s ease;
    }
    .erp-main img.is-fading { opacity: 0; }
    .erp-main figcaption {
        position: absolute;
        left: 12px;
        bottom: 12px;
        padding: 5px 12px;
        border-radius: 6px;
        background: rgba(13, 34, 71, .78);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
    }
    .erp-thumbs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 10px;
    }
    .erp-thumbs button {
        padding: 0;
        border: 2px solid #dbe3ee;
        border-radius: 6px;
        background: #f4f6fa;
        overflow: hidden;
        cursor: pointer;
        text-align: left;
        transition: border-color .25s, transform .25s, box-shadow .25s;
    }
    .erp-thumbs button:hover { transform: translateY(-3px); box-shadow: 0 6px 14px rgba(0, 0, 0, .12); }
    .erp-thumbs button.is-active { border-color: #0d6efd; }
    .erp-thumbs img {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 8;
        object-fit: cover;
        object-position: top left;
    }
    .erp-thumbs span {
        display: block;
        padding: 6px 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: #2e3b52;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    @media only screen and (max-width: 769px) {
        .section-title {
            font-size: 20px;
        }
        .erp-thumbs { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush @section('contents')
@php
  $erpShots = [
    ['img' => 'images/software/erp-dashboard-1.png', 'title' => 'Main Dashboard: Users & Login Flow'],
    ['img' => 'images/software/erp-dashboard-2.png', 'title' => 'HR & Attendance Overview'],
    ['img' => 'images/software/erp-dashboard-3.png', 'title' => 'Accounting Overview'],
    ['img' => 'images/software/erp-dashboard-4.png', 'title' => 'Inventory Overview'],
  ];
@endphp
<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
    <h1>Garments ERP Software in Bangladesh</h1>
    <p><a href="{{route('index')}}">Home </a>/ ERP Software</p>
</div>
<!--Page Head End-->

<!--ERP intro part start-->
<div class="hosting-price-package-div">
    <div class="container">
        <div class="hosting-price-package-div-title">
            <h2>Garments ERP Management System</h2>
        </div>
        <div class="hosting-price-package">
            <div class="row">
                <div class="col-md-12">
                    <div class="intro-card">
                        <p>
                            <strong>Introducing ERP</strong> Our Garments ERP software, built with PHP and Laravel, brings every department of your factory into one system.
                            HR and attendance, accounts, inventory, merchandising, planning, production and commercial all share the same data, so the numbers
                            you see on the dashboard are always live. Every change is recorded in the data change log, important actions go through approvals,
                            and each user only sees the menus their role allows. From the first sample to the final shipment, you can track orders, stock and cash
                            in one place and make faster, smarter decisions.
                        </p>
                    </div>
                </div>
                <div class="col-md-12">
                    <figure class="erp-shots" id="erpShots">
                        <div class="erp-main">
                            <img src="{{ asset($erpShots[0]['img']) }}" width="1900" height="860" alt="Garments ERP software - {{ $erpShots[0]['title'] }}" id="erpMainImg">
                            <figcaption id="erpMainCap">{{ $erpShots[0]['title'] }}</figcaption>
                        </div>
                        <div class="erp-thumbs" role="group" aria-label="ERP software screens">
                            @foreach($erpShots as $shot)
                            <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" data-img="{{ asset($shot['img']) }}" data-title="{{ $shot['title'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                <img src="{{ asset($shot['img']) }}" alt="" loading="lazy">
                                <span>{{ $shot['title'] }}</span>
                            </button>
                            @endforeach
                        </div>
                    </figure>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="feature-section">
    <div class="container">
      <h2 class="text-center section-title mb-5">Exciting Features of ERP</h2>
          <div class="row g-4">

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>1. Smart Dashboard</h5>
                  <ul>
                    <li>Live KPI cards for every department</li>
                    <li>User, role and login overview</li>
                    <li>Last 30 days login and activity charts</li>
                    <li>HR, accounts and inventory summaries</li>
                    <li>Quick links to daily tasks</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>2. HR Management</h5>
                  <ul>
                    <li>Employee profiles by department</li>
                    <li>Daily attendance: present, late, absent</li>
                    <li>Shift setup and scheduling</li>
                    <li>Monthly joining trend</li>
                    <li>Requisitions and HR reports</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>3. Accounts Management</h5>
                  <ul>
                    <li>Cash receive and expense entry</li>
                    <li>Expense IOU with outstanding tracking</li>
                    <li>Cash in hand by branch</li>
                    <li>Daily cash flow and 6-month trend</li>
                    <li>Receipts vs payments reports</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>4. Inventory Management</h5>
                  <ul>
                    <li>Item masters and main store inventory</li>
                    <li>Purchase and goods receive (GRN)</li>
                    <li>Total stock value and low stock alerts</li>
                    <li>Stock ledger and stock adjustment</li>
                    <li>Stock movement and GRN vs issue charts</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>5. Requisition, Issue & Transfer</h5>
                  <ul>
                    <li>Store requisition and issue</li>
                    <li>Stock transfer between stores</li>
                    <li>Production consumption entry</li>
                    <li>Gate pass and manual challan</li>
                    <li>Finished goods handling</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>6. Merchandising</h5>
                  <ul>
                    <li>Merchandising master data</li>
                    <li>Sync items from inventory</li>
                    <li>Order with BOM (bill of materials)</li>
                    <li>Merchandising dashboard</li>
                    <li>Order and costing reports</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>7. Development (R&amp;D) & Samples</h5>
                  <ul>
                    <li>Style development records</li>
                    <li>Sample stages tracking</li>
                    <li>Sample submission form</li>
                    <li>Buyer comments and status</li>
                    <li>Sample history by style</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>8. Planning</h5>
                  <ul>
                    <li>Order-wise production planning</li>
                    <li>Capacity and line planning</li>
                    <li>Material requirement planning</li>
                    <li>Delivery date follow-up</li>
                    <li>Plan vs actual tracking</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>9. Production</h5>
                  <ul>
                    <li>Cutting, sewing and finishing flow</li>
                    <li>Daily production entry</li>
                    <li>Quality control records</li>
                    <li>Broken needle tracking</li>
                    <li>Production reports</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>10. Commercial</h5>
                  <ul>
                    <li>Export and import documents</li>
                    <li>LC and shipment follow-up</li>
                    <li>Buyer and supplier records</li>
                    <li>Commercial invoices</li>
                    <li>Commercial reports</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>11. Approvals</h5>
                  <ul>
                    <li>Pending approvals in one place</li>
                    <li>Requisition and store order approval</li>
                    <li>Gate pass and adjustment approval</li>
                    <li>Approve or reject with notes</li>
                    <li>Approval history</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>12. User & Role Management</h5>
                  <ul>
                    <li>Super admin and user accounts</li>
                    <li>Role-based menu permissions</li>
                    <li>Active and inactive users</li>
                    <li>My profile and password change</li>
                    <li>Department-wise access control</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>13. Security & Audit Log</h5>
                  <ul>
                    <li>Login history with date and time</li>
                    <li>Data change log for every edit</li>
                    <li>Data conflict and negative stock fix tools</li>
                    <li>Today's logins at a glance</li>
                    <li>Secure Laravel authentication</li>
                  </ul>
                </div>
              </div>

              <div class="col-md-4">
                <div class="card-feature">
                  <h5>14. Reports & Settings</h5>
                  <ul>
                    <li>Department-wise reports</li>
                    <li>Date range filters</li>
                    <li>Print and export ready</li>
                    <li>Company and app settings</li>
                    <li>Quick menu search</li>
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
<!--ERP features part End-->

@endsection @push('js')
<script>
  // ERP screen viewer: click a thumbnail to show it in the big frame
  (function () {
    var box = document.getElementById('erpShots');
    if (!box) return;
    var main = document.getElementById('erpMainImg'), cap = document.getElementById('erpMainCap'),
        btns = box.querySelectorAll('.erp-thumbs button');
    Array.prototype.forEach.call(btns, function (b) {
      b.addEventListener('click', function () {
        if (b.classList.contains('is-active')) return;
        Array.prototype.forEach.call(btns, function (x) { x.classList.remove('is-active'); x.setAttribute('aria-pressed', 'false'); });
        b.classList.add('is-active'); b.setAttribute('aria-pressed', 'true');
        main.classList.add('is-fading');
        setTimeout(function () {
          main.src = b.getAttribute('data-img');
          main.alt = 'Garments ERP software - ' + b.getAttribute('data-title');
          cap.textContent = b.getAttribute('data-title');
          main.classList.remove('is-fading');
        }, 250);
      });
    });
  })();
</script>
@endpush
