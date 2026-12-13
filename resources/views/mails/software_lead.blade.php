@php
  $siteName = $site->name ?? 'Natore-IT';
  // logo goes inside the mail itself (inline attachment), so it shows without a public URL and even when remote images are blocked
  $logoPath = !empty($site->logo) ? public_path('images/'.$site->logo) : null;
  $logo     = ($logoPath && is_file($logoPath) && isset($message)) ? $message->embed($logoPath) : null;
  $time     = optional($lead->created_at)->timezone('Asia/Dhaka')->format('d M Y, h:i A');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>New Software Lead</title>
</head>
<body style="margin:0;padding:0;background:#eef2f7;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f7;padding:30px 12px;">
<tr><td align="center">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 6px 20px rgba(15,23,42,.08);">

    {{-- header --}}
    <tr>
      <td style="background:#0d2247;background-image:linear-gradient(135deg,#0d2247 0%,#0d6efd 100%);padding:28px 30px;" align="center">
        @if($logo)
          <img src="{{ $logo }}" alt="{{ $siteName }}" width="120" style="display:block;margin:0 auto 14px;max-width:120px;height:auto;background:#fff;border-radius:8px;padding:6px;">
        @endif
        <span style="display:inline-block;padding:4px 12px;border-radius:20px;background:rgba(255,255,255,.18);color:#ffffff;font-size:11px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">New Lead</span>
        <h1 style="margin:12px 0 6px;color:#ffffff;font-size:24px;line-height:1.3;">Someone is interested in<br>{{ $lead->software }}</h1>
        <p style="margin:0;color:#cfe0ff;font-size:14px;">A visitor left their phone number from the website popup.</p>
      </td>
    </tr>

    {{-- phone highlight --}}
    <tr>
      <td style="padding:28px 30px 10px;" align="center">
        <p style="margin:0 0 6px;color:#64748b;font-size:12px;font-weight:bold;letter-spacing:.6px;text-transform:uppercase;">Phone Number</p>
        <p style="margin:0 0 18px;font-size:30px;font-weight:bold;color:#0d6efd;letter-spacing:1px;">{{ $lead->phone }}</p>
        <a href="tel:{{ $lead->phone }}" style="display:inline-block;padding:12px 28px;background:#16a34a;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;border-radius:8px;">&#128222; Call Now</a>
      </td>
    </tr>

    {{-- details --}}
    <tr>
      <td style="padding:20px 30px 10px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e2e8f0;border-radius:10px;border-collapse:separate;overflow:hidden;">
          <tr>
            <td style="padding:12px 16px;background:#f8fafc;color:#64748b;font-size:13px;font-weight:bold;width:38%;border-bottom:1px solid #e2e8f0;">Name</td>
            <td style="padding:12px 16px;font-size:14px;border-bottom:1px solid #e2e8f0;">{{ $lead->name ?: 'Not given' }}</td>
          </tr>
          <tr>
            <td style="padding:12px 16px;background:#f8fafc;color:#64748b;font-size:13px;font-weight:bold;border-bottom:1px solid #e2e8f0;">Phone</td>
            <td style="padding:12px 16px;font-size:14px;border-bottom:1px solid #e2e8f0;"><a href="tel:{{ $lead->phone }}" style="color:#0d6efd;text-decoration:none;font-weight:bold;">{{ $lead->phone }}</a></td>
          </tr>
          <tr>
            <td style="padding:12px 16px;background:#f8fafc;color:#64748b;font-size:13px;font-weight:bold;border-bottom:1px solid #e2e8f0;">Software</td>
            <td style="padding:12px 16px;font-size:14px;border-bottom:1px solid #e2e8f0;">
              @if($link)<a href="{{ $link }}" style="color:#0d6efd;text-decoration:none;">{{ $lead->software }}</a>@else{{ $lead->software }}@endif
            </td>
          </tr>
          <tr>
            <td style="padding:12px 16px;background:#f8fafc;color:#64748b;font-size:13px;font-weight:bold;border-bottom:1px solid #e2e8f0;">Date &amp; Time</td>
            <td style="padding:12px 16px;font-size:14px;border-bottom:1px solid #e2e8f0;">{{ $time }}</td>
          </tr>
          <tr>
            <td style="padding:12px 16px;background:#f8fafc;color:#64748b;font-size:13px;font-weight:bold;">IP Address</td>
            <td style="padding:12px 16px;font-size:14px;">{{ $lead->ip ?: '-' }}</td>
          </tr>
        </table>
      </td>
    </tr>

    {{-- admin link --}}
    <tr>
      <td style="padding:18px 30px 28px;" align="center">
        <a href="{{ route('admin.software_leads') }}" style="display:inline-block;padding:11px 24px;border:2px solid #0d6efd;color:#0d6efd;text-decoration:none;font-weight:bold;font-size:14px;border-radius:8px;">View All Leads in Admin Panel</a>
        <p style="margin:16px 0 0;color:#94a3b8;font-size:12.5px;">Tip: call within an hour while the visitor is still interested.</p>
      </td>
    </tr>

    {{-- footer --}}
    <tr>
      <td style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:18px 30px;" align="center">
        <p style="margin:0;color:#64748b;font-size:12.5px;">This is an automatic message from <strong>{{ $siteName }}</strong> website.</p>
        <p style="margin:4px 0 0;color:#94a3b8;font-size:12px;">{{ config('app.url') }}</p>
      </td>
    </tr>

  </table>
</td></tr>
</table>
</body>
</html>
