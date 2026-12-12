@extends('layouts.welcomelayouts.app')
@section('title')
<title>Payment Method - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="Payment Method, {!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="Payment Method, {{App\General::site()->meta_key}}">
<meta property="og:title" content="Payment Method - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="Payment Method, {!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('payment_method')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'Payment Method'])

<div class="payment-methods">
    <div class="container">
            <h1>Natore-IT Payment Method</h1>
            <p><strong>Natore-IT</strong> accepts all major Rocket, bKash, Western Union and Bank Transfer payment method. The Western Union and Bank transfer take some time to active your service. If you pay your invoice bill via bank, please send your payment slip and wait for verification for your payment. When your payment will deposit in our bank account, we will active your service. Rocket and bKash is instantly activation payment method.</p>
            <div class="pay-img-div">
            <div class="row">
                <div class="col-md-4" style="padding:0;">
                    <div class="pay-img">
                        <span>DBBL</span>
                        <img src="{{asset('images/dach-bangla.png')}}">
                    </div>
                </div>
                <div class="col-md-4" style="padding:0;">
                    <div class="pay-img">
                        <span>BKASH</span>
                        <img src="{{asset('images/bkash.png')}}">
                    </div>
                </div>
                <div class="col-md-4" style="padding:0;">
                    <div class="pay-img">
                        <span>Western Union</span>
                        <img src="{{asset('images/western-union.png')}}">
                    </div>
                </div>
            </div>
            </div>
            
            <div class="bankinformation">
                <h2>Bank Details Information</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="bangkdbbl">
                            <img src="{{asset('images/dach-bangla.png')}}" width="100%">
                            <p><b>Payee Name: </b>Natore IT.<br>
                            <b>Account Number: </b>1171100038047<br>
                            <b>Bank Name: </b>Dutch Bangla Bank Ltd<br>
                            <b>Branch: </b>Uttara Branch</p>
                            <b>Routing No: </b>090264630</p>	
                        </div>
                    </div>
                    <div class="col-md-4">
                         <div class="bangkdbbl">
                            <img src="{{asset('images/bank_asia.jpg')}}" width="100%">
                            <p><b>Payee Name: </b>Raihan Ali.<br>
                            <b>Account Number: </b>07534001395<br>
                            <b>Bank Name: </b>Bank Asia Limited, Bangladesh<br>
                            <b>Branch: </b>Sonargaon Janapath Road Branch</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                         <div class="bangkdbbl">
                            <img src="{{asset('images/code222.png')}}" width="100%">
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="bangkdbbl">
                            <img src="{{asset('images/bkash.png')}}" style="max-width:100%;">
                            <p>Marchant Mobile Number: <strong>01628092045</strong><br>
<strong>Step 1:</strong> Go to bKash Menu by dialling *247#<br>
<strong>Step 2:</strong> Choose the ‘Payment’ option by pressing ‘3’<br>
<strong>Step 3:</strong> Enter our Merchant wallet number: 01628092045<br>
<strong>Step 4:</strong> Enter BDT. the amount you have to pay: xxxx<br>
<strong>Step 5:</strong> Enter a reference against your payment: xxxx<br>
<strong>Step 6:</strong> Enter the counter number: 1<br>
<strong>Step 7:</strong> Now enter your PIN to confirm: xxxx<br>
Done! You will get a confirmation SMS</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bangkdbbl">
                            <img src="{{asset('images/new-logo.7939432.png')}}" style="max-width:100%;">
                            <p>Nagad Personal: <strong>01738611938</strong><br>
<strong>Step 1:</strong> Go to the Mobile option by dialling *167#<br>
<strong>Step 2:</strong> Choose ‘Send Money’ option<br>
<strong>Step 3:</strong> Enter our Nagad number: 01738611938<br>
<strong>Step 4:</strong> Enter BDT. the amount you have to send: xxxx<br>
<strong>Step 5:</strong> Now enter your PIN to confirm: xxxx<br>
Done! You will get a confirmation SMS</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bangkdbbl">
                            <img src="{{asset('images/western-union.png')}}" style="max-width:100%;">
                            <p><strong>Payee Name:</strong>&nbsp;Raihan Ali.<br>
<strong>Mobile Number:</strong>&nbsp;017386119385<br>
<strong>Location:</strong>&nbsp;Uttara, Dhaka, Bangladesh<br>
<strong>Step 1:&nbsp;</strong>Find a Western Union location<br>
<strong>Step 2:&nbsp;</strong>Visit your Western Union agent, taking personal identification* with you.<br>
<strong>Step 3:</strong> Give the Agent clerk the form, cash and sign the receipt.<br>
Get the Receipt. Your receipt will have the MTCN (Money Transfer Control Number) that will allow you to track the status of your money transfer online.<br>
Open a support ticket with your First Name, Last Name, Country and Control Number (MTCN)s</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bangkdbbl">
                            <img src="{{asset('images/sss-300x152.jpg')}}" style="max-width:100%;">
                            <p>bKash Personal Number: <strong>01738611938</strong><br>
<strong>Step 1:</strong> Go to bKash Menu by dialling *247#<br>
<strong>Step 2:</strong> Choose the ‘Send Money’ option by pressing ‘1’<br>
<strong>Step 3:</strong> Enter our bKash Personal Number: <strong>01738611938</strong><br>
<strong>Step 4:</strong> Enter Amount. the amount you have to pay: xxxx<br>
<strong>Step 5:</strong> Enter a reference against your payment: xxxx<br>
<strong>Step 6:</strong> Now enter your PIN to confirm: xxxx<br>
Done! You will get a confirmation SMS</p>
                        </div>
                    </div>
                </div>
            </div>
    </div>
</div>
 
@endsection
@push('js')
@endpush