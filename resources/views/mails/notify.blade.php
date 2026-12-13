@php
  $site     = App\General::site();
  $siteName = $site->name ?? 'Natore-IT';
  $tagline  = $site->subtitle ?? '';
  // mail clients open images from the public site, never from a local dev address
  $base     = rtrim(config('app.url') ?: url('/'), '/');
  // logo goes inside the mail itself (inline attachment), so it shows without a public URL and even when remote images are blocked
  $logoPath = !empty($site->logo) ? public_path('images/'.$site->logo) : null;
  $logo     = ($logoPath && is_file($logoPath) && isset($message)) ? $message->embed($logoPath) : null;

  $fullName = trim($d->first_name.' '.$d->last_name);
  $initials = strtoupper(mb_substr((string) $d->first_name, 0, 1).mb_substr((string) $d->last_name, 0, 1)) ?: '?';
  $phone    = trim((string) $d->phone_number);
  $digits   = preg_replace('/\D/', '', $phone);
  $waNumber = str_starts_with($digits, '0') ? '88'.$digits : $digits; // 01XXXXXXXXX -> 8801XXXXXXXXX
  $time     = now()->timezone('Asia/Dhaka')->format('d M Y, h:i A');
  $replyUrl = 'mailto:'.$d->email.'?subject='.rawurlencode('Re: '.$d->subject);
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="color-scheme" content="light">
<title>New Contact Message - {{ $siteName }}</title>
<style>
  body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; }
  a { text-decoration: none; }
  @media only screen and (max-width: 620px) {
    .wrap { padding: 14px 8px !important; }
    .px { padding-left: 20px !important; padding-right: 20px !important; }
    .hero-title { font-size: 22px !important; }
    .stack { display: block !important; width: 100% !important; box-sizing: border-box; }
    .stack-gap { padding: 0 0 10px 0 !important; }
    .btn { display: block !important; text-align: center !important; }
    .label-cell { display: block !important; width: 100% !important; border-bottom: 0 !important; padding-bottom: 2px !important; background: #ffffff !important; }
    .value-cell { display: block !important; width: 100% !important; padding-top: 0 !important; }
  }
</style>
</head>
<body style="margin:0;padding:0;background:#eef2f7;font-family:'Segoe UI',Roboto,Arial,Helvetica,sans-serif;color:#1e293b;">

{{-- inbox preview line --}}
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">New message from {{ $fullName }}: {{ \Illuminate\Support\Str::limit($d->message, 90) }}</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef2f7;">
<tr><td align="center" class="wrap" style="padding:32px 12px;">

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:620px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 8px 28px rgba(15,23,42,.08);">

    {{-- brand bar --}}
    <tr>
      <td class="px" style="padding:18px 32px;border-bottom:1px solid #eef2f7;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td style="vertical-align:middle;">
              @if($logo)
                <img src="{{ $logo }}" alt="{{ $siteName }}" width="110" style="display:block;max-width:110px;height:auto;border:0;">
              @else
                <span style="font-size:20px;font-weight:800;color:#0d2247;">{{ $siteName }}</span>
              @endif
            </td>
            <td align="right" style="vertical-align:middle;font-size:12px;color:#94a3b8;">{{ $time }}</td>
          </tr>
        </table>
      </td>
    </tr>

    {{-- hero --}}
    <tr>
      <td class="px" style="background:#0d2247;background-image:linear-gradient(135deg,#0d2247 0%,#1f5fff 70%,#22a8ff 100%);padding:34px 32px;">
        <span style="display:inline-block;padding:5px 12px;border-radius:20px;background:rgba(255,255,255,.16);color:#ffffff;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;">&#9993;&nbsp; New Contact Message</span>
        <h1 class="hero-title" style="margin:14px 0 6px;color:#ffffff;font-size:26px;line-height:1.3;font-weight:700;">{{ $d->subject }}</h1>
        <p style="margin:0;color:#cfe0ff;font-size:14px;line-height:1.5;">Sent from the contact form on {{ $siteName }} website.</p>
      </td>
    </tr>

    {{-- sender --}}
    <tr>
      <td class="px" style="padding:28px 32px 8px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td style="vertical-align:middle;padding-right:14px;">
              <div style="width:52px;height:52px;line-height:52px;border-radius:50%;background:#e8f0fe;color:#1f5fff;font-size:18px;font-weight:700;text-align:center;">{{ $initials }}</div>
            </td>
            <td style="vertical-align:middle;">
              <p style="margin:0;font-size:18px;font-weight:700;color:#0f172a;">{{ $fullName }}</p>
              <p style="margin:3px 0 0;font-size:13.5px;color:#64748b;">{{ $d->address }}</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    {{-- message --}}
    <tr>
      <td class="px" style="padding:18px 32px 6px;">
        <p style="margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#64748b;">Message</p>
        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-left:4px solid #1f5fff;border-radius:10px;padding:16px 18px;font-size:15px;line-height:1.7;color:#1e293b;word-break:break-word;">{!! nl2br(e($d->message)) !!}</div>
      </td>
    </tr>

    {{-- quick actions --}}
    <tr>
      <td class="px" style="padding:22px 32px 6px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td class="stack stack-gap" width="34%" style="padding-right:8px;">
              <a href="{{ $replyUrl }}" class="btn" style="display:block;padding:13px 10px;border-radius:10px;background:#1f5fff;color:#ffffff;font-size:14px;font-weight:700;text-align:center;">&#8617;&nbsp; Reply by Email</a>
            </td>
            <td class="stack stack-gap" width="33%" style="padding:0 4px;">
              <a href="tel:{{ $digits ? '+'.$waNumber : $phone }}" class="btn" style="display:block;padding:13px 10px;border-radius:10px;background:#16a34a;color:#ffffff;font-size:14px;font-weight:700;text-align:center;">&#128222;&nbsp; Call Now</a>
            </td>
            <td class="stack stack-gap" width="33%" style="padding-left:8px;">
              <a href="https://wa.me/{{ $waNumber }}" class="btn" style="display:block;padding:13px 10px;border-radius:10px;background:#ffffff;border:2px solid #25d366;color:#128c4a;font-size:14px;font-weight:700;text-align:center;">&#128172;&nbsp; WhatsApp</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    {{-- details --}}
    <tr>
      <td class="px" style="padding:22px 32px 8px;">
        <p style="margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#64748b;">Contact Details</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:1px solid #e2e8f0;border-radius:10px;border-collapse:separate;overflow:hidden;">
          @foreach([
            ['Name', e($fullName)],
            ['Email', '<a href="mailto:'.e($d->email).'" style="color:#1f5fff;">'.e($d->email).'</a>'],
            ['Phone', '<a href="tel:'.e($phone).'" style="color:#1f5fff;">'.e($phone).'</a>'],
            ['Address', e($d->address)],
            ['Subject', e($d->subject)],
          ] as [$label, $value])
          <tr>
            <td class="label-cell" width="32%" style="padding:12px 16px;background:#f8fafc;color:#64748b;font-size:13px;font-weight:700;{{ $loop->last ? '' : 'border-bottom:1px solid #e2e8f0;' }}">{{ $label }}</td>
            <td class="value-cell" style="padding:12px 16px;font-size:14px;color:#0f172a;word-break:break-word;{{ $loop->last ? '' : 'border-bottom:1px solid #e2e8f0;' }}">{!! $value !!}</td>
          </tr>
          @endforeach
        </table>
      </td>
    </tr>

    {{-- tip --}}
    <tr>
      <td class="px" style="padding:18px 32px 30px;">
        <div style="background:#fff8e6;border:1px solid #fde7a8;border-radius:10px;padding:12px 16px;font-size:13px;line-height:1.6;color:#8a5a00;">
          <strong>Tip:</strong> just press <strong>Reply</strong> in your inbox &mdash; it goes straight to {{ $d->first_name }}.
        </div>
      </td>
    </tr>

    {{-- footer --}}
    <tr>
      <td class="px" align="center" style="background:#0d2247;padding:22px 32px;">
        <p style="margin:0;color:#ffffff;font-size:15px;font-weight:700;">{{ $siteName }}</p>
        @if($tagline)<p style="margin:4px 0 0;color:#9fb3d9;font-size:12.5px;">{{ $tagline }}</p>@endif
        <p style="margin:8px 0 0;"><a href="{{ $base }}" style="color:#7cb4ff;font-size:12.5px;">{{ preg_replace('#^https?://#', '', $base) }}</a></p>
        <p style="margin:12px 0 0;color:#6b7fa6;font-size:11.5px;">This is an automatic notification from your website contact form.</p>
      </td>
    </tr>

  </table>

</td></tr>
</table>
</body>
</html>
