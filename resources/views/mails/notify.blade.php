  <!DOCTYPE html>
  <html>
  <head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>{{App\General::site()->name}}</title>
  <style>
  table.toptable {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  table.toptable2 {
    font-family: arial, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }


  table.toptable2 td, th {
    border: 1px solid #000;
    text-align: left;
    padding: 8px;
  }
  </style>
  </head>
  <body>
  <div style="border:1px solid gray;width:95%;margin:auto;padding:10px;">
  <table class="toptable">
  <tr>
  <td colspan="2" width="50%">
  <img src="{{asset('images/'.App\General::site()->logo)}}" width="120px">
  </td>
  <td colspan="2" style="text-align: center;">
      <p style="margin: 0;padding: 5px 0;color: #00aeef;font-size: 22px">{{App\general::first()->name}}</p>
      <p style="margin: 0;color: #1f67b0;">{{App\General::site()->subtitle}}</p>

      <p style="margin: 0;color: #1f67b0;font-size: 15px;">www.natoreit.com</p>
  </td>
  </tr>
  <tr>
  <td colspan="4" style="text-align:center;">
  <h3 style="margin: 0;font-size: 25px;padding: 10px;">CONTACT MAIL</h3>
  </td>
  </tr>
  <tr>
  <td style="width: 25%;">

  </td>
  <td >

  </td>
  <td style="text-align: right;"></td>
  <td>

  </td>
  </tr>
  </table>
  <br>
  <table class="toptable2">
  <tr>
  <td style="width:25%;padding:1px;">Name </td>
  <td colspan="3">{{$d->first_name}} {{$d->last_name}}</td>
  </tr>
  <tr>
  <td style="width:25%;padding:1px;">Phone </td>
  <td colspan="3">{{$d->phone_number}}</td>
  </tr>
  <tr>
  <td style="width:25%;padding:1px;">Email </td>
  <td colspan="3">{{$d->email}}</td>
  </tr>
  <tr>
  <td style="width:25%;padding:1px;">Address </td>
  <td colspan="3">{{$d->address}}</td>
  </tr>
  <tr>
  <td style="width:25%;padding:1px;">Subject </td>
  <td colspan="3">{{$d->subject}}</td>
  </tr>
    <tr>
  <td style="width:25%;padding:1px;">Message </td>
  <td colspan="3">{{$d->message}}</td>
  </tr>
  </table>

  <br>
  <p style="text-align:center;">Thank You</p>

  </div>
  </body>
  </html>