@extends('layouts.adminlayouts.app')
@section('title')
<title>Mail Setting | {{App\General::site()->name}} {{App\General::site()->subtitle}}</title>
@endsection
@push('css')
<style>
  .ms-err { color: #d9534f; margin: 0 0 4px; font-size: 12px; }
  .ms-hint { color: #8a94a6; font-size: 11px; font-weight: normal; }
  .ms-receive { background: #f3f8ff; border: 1px solid #cfe2ff; border-radius: 6px; padding: 12px 14px 2px; margin-bottom: 18px; }
  .ms-receive label { color: #0b4f9c; }
  .ms-note { border: 1px solid #eee; border-radius: 8px; padding: 12px 16px; margin: 18px 0; }
  .ms-note h4 { margin: 0 0 6px; }
  .ms-note p { color: #e0565b; margin: 0; }
  .ms-help td { font-size: 12px; }
  .ms-status { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 11px; margin-left: 6px; }
  .ms-status.on { background: #e6f7ee; color: #18794e; }
  .ms-status.off { background: #f4f4f4; color: #888; }
</style>
@endpush
@section('contents')

<div class="row">
  <div class="ibox">
    <div class="ibox-title">
      <h5>Mail Setting
        <span class="ms-status {{ $general->mail_status ? 'on' : 'off' }}">{{ $general->mail_status ? 'Active' : 'Inactive (.env SMTP is used)' }}</span>
      </h5>
    </div>
    <div class="ibox-content">
      @include('alerts')
      <form action="{{ route('admin.mail_setting_update') }}" method="post" autocomplete="off">
        @csrf

        <div class="ms-receive">
          <div class="form-group">
            <label>Contact Form Receive Mail <span class="ms-hint">(Contact page form submit hole message ei mail-e jabe)</span></label>
            @if ($errors->has('contact_mail'))<p class="ms-err">{{ $errors->first('contact_mail') }}</p>@endif
            <input type="email" name="contact_mail" value="{{ old('contact_mail', $general->contact_mail ?: $general->email) }}" placeholder="e.g. info@natoreit.com" class="form-control" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 form-group">
            <label>Mail From Address</label>
            @if ($errors->has('mail_from_address'))<p class="ms-err">{{ $errors->first('mail_from_address') }}</p>@endif
            <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $general->mail_from_address) }}" placeholder="Mail From Address" class="form-control">
          </div>
          <div class="col-md-6 form-group">
            <label>Mail From Name</label>
            @if ($errors->has('mail_from_name'))<p class="ms-err">{{ $errors->first('mail_from_name') }}</p>@endif
            <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $general->mail_from_name) }}" placeholder="Mail From Name" class="form-control">
          </div>

          <div class="col-md-6 form-group">
            <label>Mail Driver</label>
            @if ($errors->has('mail_driver'))<p class="ms-err">{{ $errors->first('mail_driver') }}</p>@endif
            @php $drv = old('mail_driver', $general->mail_driver ?: 'smtp'); @endphp
            <select name="mail_driver" class="form-control">
              <option value="smtp" @selected($drv === 'smtp')>SMTP</option>
              <option value="sendmail" @selected($drv === 'sendmail')>Sendmail</option>
              <option value="log" @selected($drv === 'log')>Log (testing only, no real mail)</option>
            </select>
          </div>
          <div class="col-md-6 form-group">
            <label>Mail Host</label>
            @if ($errors->has('mail_host'))<p class="ms-err">{{ $errors->first('mail_host') }}</p>@endif
            <input type="text" name="mail_host" value="{{ old('mail_host', $general->mail_host) }}" placeholder="Mail Host (e.g. mail.natoreit.com)" class="form-control">
          </div>

          <div class="col-md-6 form-group">
            <label>Mail Port</label>
            @if ($errors->has('mail_port'))<p class="ms-err">{{ $errors->first('mail_port') }}</p>@endif
            <input type="number" name="mail_port" value="{{ old('mail_port', $general->mail_port ?: 587) }}" placeholder="587" class="form-control" min="1" max="65535">
          </div>
          <div class="col-md-6 form-group">
            <label>Mail Encryption</label>
            @if ($errors->has('mail_encryption'))<p class="ms-err">{{ $errors->first('mail_encryption') }}</p>@endif
            @php $enc = old('mail_encryption', $general->mail_encryption); @endphp
            <select name="mail_encryption" class="form-control">
              <option value="tls" @selected($enc === 'tls')>TLS</option>
              <option value="ssl" @selected($enc === 'ssl')>SSL</option>
              <option value="" @selected($enc === '' || $enc === null)>None</option>
            </select>
          </div>

          <div class="col-md-6 form-group">
            <label>Mail Username</label>
            @if ($errors->has('mail_username'))<p class="ms-err">{{ $errors->first('mail_username') }}</p>@endif
            <input type="text" name="mail_username" value="{{ old('mail_username', $general->mail_username) }}" placeholder="Mail Username" class="form-control" autocomplete="off">
          </div>
          <div class="col-md-6 form-group">
            <label>Mail Password @if($general->mail_password)<span class="ms-hint">(saved; khali rakhle purono password thakbe)</span>@endif</label>
            @if ($errors->has('mail_password'))<p class="ms-err">{{ $errors->first('mail_password') }}</p>@endif
            <div class="input-group">
              <input type="password" id="ms-pass" name="mail_password" placeholder="{{ $general->mail_password ? '••••••••••••' : 'Mail Password' }}" class="form-control" autocomplete="new-password">
              <span class="input-group-btn">
                <button type="button" class="btn btn-default" onclick="var p=document.getElementById('ms-pass');p.type=p.type==='password'?'text':'password';this.firstChild.className=p.type==='password'?'fa fa-eye-slash':'fa fa-eye';"><i class="fa fa-eye-slash"></i></button>
              </span>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label>Mail Status</label>
          <div class="checkbox" style="margin-top:0">
            <label><input type="checkbox" name="mail_status" value="1" @checked(old('mail_status', $general->mail_status))> Active <small class="ms-hint">(Mail System Active: on thakle upore-r SMTP diye mail jabe, off thakle .env-er SMTP)</small></label>
          </div>
        </div>

        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>

      <form action="{{ route('admin.mail_setting_test') }}" method="post" style="display:inline-block;margin-top:10px">
        @csrf
        <button type="submit" class="btn btn-default"><i class="fa fa-paper-plane"></i> Send Test Mail to {{ $general->contactRecipient() }}</button>
        <small class="ms-hint">Age Save korun, tarpor test korun.</small>
      </form>

      <div class="ms-note">
        <h4>Instruction</h4>
        <p>Please be careful when you are configuring SMTP. For incorrect configuration contact form mail will not be sent. Save korar por "Send Test Mail" diye check kore nin.</p>
      </div>

      <div class="row ms-help">
        <div class="col-md-6">
          <p>For Non-SSL</p>
          <table class="table table-bordered table-striped">
            <tr><td>Select 'sendmail' for Mail Driver if you face any issue after configuring 'smtp' as Mail Driver</td></tr>
            <tr><td>Set Mail Host according to your server Mail Client Manual Settings</td></tr>
            <tr><td>Set Mail port as '587'</td></tr>
            <tr><td>Set Mail Encryption as 'ssl' if you face issue with 'tls'</td></tr>
          </table>
        </div>
        <div class="col-md-6">
          <p>For SSL</p>
          <table class="table table-bordered table-striped">
            <tr><td>Select 'sendmail' for Mail Driver if you face any issue after configuring 'smtp' as Mail Driver</td></tr>
            <tr><td>Set Mail Host according to your server Mail Client Manual Settings</td></tr>
            <tr><td>Set Mail port as '465'</td></tr>
            <tr><td>Set Mail Encryption as 'ssl'</td></tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
