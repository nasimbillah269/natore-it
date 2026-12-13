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

    /* live demo credentials */
    .erp-demo {
        display: flex;
        align-items: center;
        gap: 30px;
        background: linear-gradient(135deg, #0d2247 0%, #0d6efd 100%);
        border-radius: 14px;
        padding: 28px 30px;
        margin-bottom: 30px;
        color: #fff;
        box-shadow: 0 10px 25px rgba(13, 110, 253, .25);
        position: relative;
        overflow: hidden;
    }
    .erp-demo::after {
        content: "";
        position: absolute;
        right: -60px;
        top: -60px;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .07);
        pointer-events: none;
    }
    .erp-demo-intro { flex: 0 0 30%; }
    .erp-demo-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        background: rgba(255, 255, 255, .15);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }
    .erp-demo-badge i { color: #4ade80; font-size: 9px; }
    .erp-demo .erp-demo-intro h3 {
        color: #fff !important;
        font-size: 24px;
        font-weight: 700;
        margin: 12px 0 8px;
    }
    .erp-demo-intro p {
        color: rgba(255, 255, 255, .85);
        font-size: 14.5px;
        line-height: 1.6;
        margin: 0;
    }
    .erp-demo-creds {
        flex: 1;
        min-width: 0;
        display: grid;
        grid-template-columns: minmax(0, 1fr); /* long URL can't stretch the box past the screen */
        gap: 10px;
        position: relative;
        z-index: 1;
    }
    .erp-demo-row {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
        border-radius: 10px;
        padding: 10px 12px;
        color: #1e293b;
    }
    .erp-demo-row > i {
        flex: 0 0 36px;
        height: 36px;
        line-height: 36px;
        text-align: center;
        border-radius: 8px;
        background: #e8f0fe;
        color: #0d6efd;
        font-size: 16px;
    }
    .erp-demo-row div { flex: 1; min-width: 0; }
    .erp-demo-row small {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .4px;
    }
    .erp-demo-row code {
        display: block;
        background: none;
        padding: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .erp-copy {
        flex: 0 0 auto;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        border-radius: 6px;
        padding: 5px 10px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
    }
    .erp-copy:hover { background: #0d6efd; border-color: #0d6efd; color: #fff; }
    .erp-copy.is-copied { background: #16a34a; border-color: #16a34a; color: #fff; }
    .erp-demo-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 4px;
        padding: 12px 20px;
        border-radius: 10px;
        background: #ffc107;
        color: #0d2247 !important;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none !important;
        transition: transform .2s, box-shadow .2s;
    }
    .erp-demo-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(0, 0, 0, .2); }

    @media only screen and (max-width: 769px) {
        .section-title {
            font-size: 20px;
        }
        .erp-thumbs { grid-template-columns: repeat(2, 1fr); }
        .erp-demo { flex-direction: column; align-items: stretch; gap: 18px; padding: 22px 18px; }
        .erp-demo-intro h3 { font-size: 20px; }
        .erp-demo-intro, .erp-demo-creds { flex: none; }
        .erp-demo-row { padding: 10px; gap: 10px; }
        .erp-demo-row code { font-size: 13px; white-space: normal; overflow-wrap: anywhere; } /* show the full URL on 2 lines */
        .erp-copy { padding: 5px 8px; }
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
  $erpDemo = [
    'url'      => 'https://garmenterp.nit.hostrb.com/login',
    'email'    => 'admin@gmail.com',
    'password' => '123456789',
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
                    <div class="erp-demo" id="erpDemo">
                        <div class="erp-demo-intro">
                            <span class="erp-demo-badge"><i class="fa fa-circle" aria-hidden="true"></i> Live Demo</span>
                            <h3>Try the ERP Yourself</h3>
                            <p>Log in to the demo with the credentials below and explore every module: HR, accounts, inventory, merchandising and more.</p>
                        </div>
                        <div class="erp-demo-creds">
                            <div class="erp-demo-row">
                                <i class="fa fa-globe" aria-hidden="true"></i>
                                <div><small>Login URL</small><code>{{ $erpDemo['url'] }}</code></div>
                                <button type="button" class="erp-copy" data-copy="{{ $erpDemo['url'] }}"><i class="fa fa-copy" aria-hidden="true"></i> Copy</button>
                            </div>
                            <div class="erp-demo-row">
                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                <div><small>Email</small><code>{{ $erpDemo['email'] }}</code></div>
                                <button type="button" class="erp-copy" data-copy="{{ $erpDemo['email'] }}"><i class="fa fa-copy" aria-hidden="true"></i> Copy</button>
                            </div>
                            <div class="erp-demo-row">
                                <i class="fa fa-key" aria-hidden="true"></i>
                                <div><small>Password</small><code>{{ $erpDemo['password'] }}</code></div>
                                <button type="button" class="erp-copy" data-copy="{{ $erpDemo['password'] }}"><i class="fa fa-copy" aria-hidden="true"></i> Copy</button>
                            </div>
                            <a href="{{ $erpDemo['url'] }}" target="_blank" rel="noopener" class="erp-demo-btn"><i class="fa fa-sign-in" aria-hidden="true"></i> Login to Live Demo</a>
                        </div>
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

  // demo credentials: copy to clipboard
  (function () {
    var btns = document.querySelectorAll('#erpDemo .erp-copy');
    function fallback(text) {
      var t = document.createElement('textarea');
      t.value = text; t.style.position = 'fixed'; t.style.opacity = '0';
      document.body.appendChild(t); t.select();
      try { document.execCommand('copy'); } catch (e) {}
      document.body.removeChild(t);
    }
    Array.prototype.forEach.call(btns, function (b) {
      var original = b.innerHTML;
      b.addEventListener('click', function () {
        var text = b.getAttribute('data-copy');
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(text).catch(function () { fallback(text); });
        } else {
          fallback(text);
        }
        b.classList.add('is-copied');
        b.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i> Copied';
        setTimeout(function () { b.classList.remove('is-copied'); b.innerHTML = original; }, 1500);
      });
    });
  })();
</script>
@endpush
