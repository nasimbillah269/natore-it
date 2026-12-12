@extends('layouts.welcomelayouts.app')
@section('title')
<title>SSL certificate In Dhaka - Natore-IT Trusted ssl certificate Provider</title>
<meta name="description" content="SSL certificate In Dhaka. Natore-IT Best Trusted ssl certificate Service Provider.We provide best SSL Certificate.Trusted ssl certificate Service Provider Company in Uttara.">
<meta name="keywords" content="Trusted ssl certificate Service Provider in bd,SSL certificate In Dhaka,ssl certificate Service Provider in Uttara,ssl certificate in bd">
<meta property="og:title" content="SSL certificate In Dhaka - Natore-IT Trusted ssl certificate Provider">
<meta property="og:description" content="SSL certificate In Dhaka. Natore-IT Best Trusted ssl certificate Service Provider.We provide best SSL Certificate.Trusted ssl certificate Service Provider Company in Uttara.">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('ssl')}}">
@endsection
@push('css')
@endpush
@section('contents')
@include('layouts.welcomelayouts.page_banner', ['title' => 'SSL Certificates'])

<div class="ssl-divs">
    <div class="container">
            <h2>SSL Plan Perfect For You! </h2>
            <table class="ssl-table table table-striped ">
                <tr>
                  <td style="width: 60%;">Comodo PositiveSSL</td>
                  <td style="width: 20%;"><strong>$8.50</strong></td>
                  <td style="width: 20%;padding:5px;background: #2e7cb5;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=17"class="btn">ORDER</a></td>
                </tr>
                 <tr style="background: #dadada;">
                  <td  style="width: 60%;">Comodo PositiveSSL Wildcard</td>
                  <td style="width: 20%;"><strong>$81.00</strong></td>
                  <td style="width: 20%;padding:5px;background: #2e7cb5;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=34"class="btn">ORDER</a></td>
                </tr>
                <tr>
                  <td style="width: 60%;">Comodo Instant SSL</td>
                  <td style="width: 20%;"><strong>$36.00</strong></td>
                  <td style="width: 20%;padding:5px;background: #2e7cb5;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=35" class="btn">ORDER</a></td>
                </tr>
                <tr style="background: #dadada;">
                  <td style="width: 60%;">Comodo Essential SSL</td>
                  <td style="width: 20%;"><strong>$13.00</strong></td>
                  <td style="width: 20%;padding:5px;background: #2e7cb5;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=36"class="btn">ORDER</a></td>
                </tr>
                <tr>
                  <td style="width: 60%;">Rapid SSL Standard</td>
                  <td style="width: 20%;"><strong>$15.99</strong></td>
                  <td style="width: 20%;padding:5px;background: #2e7cb5;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=37"class="btn">ORDER</a></td>
                </tr>
                <tr style="background: #dadada;">
                  <td style="width: 60%;">Rapid SSL Wildcard SSL</td>
                  <td style="width: 20%;"><strong>$102.00</strong></td>
                  <td style="width: 20%;padding:5px;background: #2e7cb5;"><a href="https://billing.natoreit.com/cart.php?a=add&pid=38" class="btn">ORDER</a></td>
                </tr>
             </table>
    </div>
</div>
 
@endsection
@push('js')
@endpush