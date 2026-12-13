@extends('layouts.welcomelayouts.app') @section('title')
@include('partials.seo', [
  'title'       => 'POS Software in Bangladesh | Billing & Inventory - Natore-IT',
  'description' => 'POS software in Bangladesh: fast billing, auto barcode, stock, purchases, wholesale, returns, customer due and sales reports for retail shops and super shops.',
  'keywords'    => 'pos software, pos software in bangladesh, pos software bd, best pos software in bangladesh, point of sale software, billing software, billing software in bangladesh, inventory software, inventory management software bangladesh, super shop pos software, retail pos software, wholesale billing software, shop management software, barcode billing software, accounts and inventory software, online pos software, pos software price in bangladesh, natore-it pos',
  'url'         => route('posSoftware'),
  'image'       => asset('images/post-soft-opt.webp'),
  'software'    => [
    'name'     => 'POS Software',
    'category' => 'BusinessApplication',
    'features' => ['POS billing & invoices', 'Auto barcode', 'Stock & inventory', 'Purchases & suppliers', 'Wholesale orders & returns', 'Sale exchange', 'Expenses', 'Customer due', 'Reports'],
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
    <h1>POS Software in Bangladesh</h1>
    <p><a href="{{route('index')}}">Home </a>/ Pos Software</p>
</div>
<!--Page Head End-->

<!--Multi Vendor package part start-->

<div class="hosting-price-package-div">
    <div class="container">
        <div class="hosting-price-package-div-title">
            <h2>Online Pos Software</h2>
        </div>
        <div class="hosting-price-package">
            <div class="row">
                <div class="col-md-12">
                     <div class="intro-card">
                        <p>
                            <strong>Introducing POS</strong> – our state-of-the-art POS system powered by PHP and Laravel,
                            designed to streamline your daily business operations. This all-inclusive POS software is perfect
                            for managing your retail shop or store. It ensures efficient inventory control, sales and purchases
                            tracking, as well as comprehensive customer and supplier data management. Furthermore, this POS system
                            simplifies invoice handling and expedites payment transactions.
                        </p>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="vendor-img">
                        <img src="{{asset('images/post-soft-opt.webp')}}" width="1600" height="1000" style="max-width:100%;height:auto" alt="Natore-IT POS software dashboard - billing and inventory software in Bangladesh" />
                    </div>
                </div>
           
            </div>
        </div>
    </div>
</div>

 <section class="feature-section">
    <div class="container">
      <h2 class="text-center section-title mb-5">Exciting Features of POS </h2>
      <div class="row g-4">

        <div class="col-md-4">
          <div class="card-feature">
            <h5>1. Dashboard</h5>
            <ul>
              <li>Elegant dashboard interface</li>
              <li>Summary totals for sales/purchase</li>
              <li>Purchase vs Sales Total</li>
              <li>Stock Quantity Summery</li>
              <li>Expenses Total</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>2. Product Management</h5>
            <ul>
              <li>Product Create, edit , Update, delete</li>
              <li>Category Lists</li>
              <li>Attribute List</li>
              <li>Price, Auto barcode generate, easy to filter</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>3. POS Sales</h5>
            <ul>
              <li>Create POS Order</li>
              <li>Auto-calculated invoices</li>
              <li>View and track history</li>
              <li>Payment collection</li>
              <li>easy to print setup</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>4. POS Sale Exchange</h5>
            <ul>
              <li>Create POS Order</li>
              <li>Previous Order Invoice Number</li>
              <li>Exchange and new item purchase</li>
              <li>Adjust Amount</li>
              <li>Easy to print setup</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>5. Purchases</h5>
            <ul>
              <li>Supplier wise invoices</li>
              <li>Pay dues collect easily</li>
              <li>Date wise purchase summary</li>
              <li>Auto inventory update</li>
              <li>Purchases report</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>6. Wholesale Order</h5>
            <ul>
              <li>Create wholesale Customer Invoice</li>
              <li>Track due and paid</li>
              <li>Customer sales history</li>
              <li>Payment Collection</li>
              <li>Wholesale Price manage</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>7. Wholesale Returns</h5>
            <ul>
              <li>Previous order number to create Invoice</li>
              <li>Return item to quantity</li>
              <li>adjust stock quantity auto</li>
              <li>Minus Payment Adjustment</li>
              <li>Return History Report</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>8. Expenses</h5>
            <ul>
              <li>Create Expenses List</li>
              <li>Head of Expenses List</li>
              <li>Expenses to Report make</li>
              <li>Daily to Daily Expense</li>
              <li>Edit or delete easelly</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>9. Suppliers</h5>
            <ul>
              <li>Supplier List</li>
              <li>Create new Supplier</li>
              <li>Report get Supplier</li>
              <li>Supplier History</li>
              <li>Supplier Update</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>10. Customers</h5>
            <ul>
              <li>Customer register</li>
              <li>Customer Order Report</li>
              <li>Customer Profile Update</li>
              <li>History report</li>
              <li>Customer Due paid report</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>11. Account</h5>
            <ul>
              <li>Create payment method</li>
              <li>Method wise amount History</li>
              <li>Method Update</li>
              <li>Filter Method List</li>
              <li>Easy process for Account</li>
            </ul>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card-feature">
            <h5>12. Inventory</h5>
            <ul>
              <li>Store/Branch List</li>
              <li>Create , edit , Delete Store/Branch</li>
              <li>Stock Transfer</li>
              <li>Stock Report Data</li>
              <li>Product Wise History Report</li>
            </ul>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-feature">
            <h5>13. Reports</h5>
            <ul>
              <li>Today Report</li>
              <li>Summery Report</li>
              <li>Product Report</li>
              <li>Stock Report</li>
              <li>Expenses Report</li>
            </ul>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-feature">
            <h5>14. System Settings</h5>
            <ul>
              <li>General Setting</li>
              <li>Company information Update</li>
              <li>Currency, Tax Update</li>
              <li>Mail setup</li>
              <li>SMS setup</li>
            </ul>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-feature">
            <h5>Contact US</h5>
            <br>
            <a href="tel:8801628092045" class="btn btn-primary"><i class="fa fa-phone" aria-hidden="true"></i> 8801628092045</a>
            <br>
            <br>
            <span>Have any Question?</span>
            <br>
          </div>
        </div>

      </div>
    </div>
  </section>

<!--Multi Vendor package part End-->

@endsection @push('js') @endpush
