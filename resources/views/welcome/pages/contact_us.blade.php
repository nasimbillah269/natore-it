@extends('layouts.welcomelayouts.app')
@section('title')
<title>Contact Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="Natore-IT Contact Us: House :7, Road 14/C, Sector : 4, Uttara, Dhaka-1230. Bangladesh. Phone: +8801628092045, Mail:info@natoreit.com {!!App\General::site()->meta_dsc!!}">
<meta name="keywords" content="{{App\General::site()->meta_key}}">
<meta property="og:title" content="Contact Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}">
<meta property="og:description" content="Natore-IT Contact Us: House :7, Road 14/C, Sector : 4, Uttara, Dhaka-1230. Bangladesh. Phone: +8801628092045, Mail:info@natoreit.com {!!App\General::site()->meta_dsc!!}">
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}">
<meta property="og:url" content="{{route('contact_us')}}">
@endsection
@push('css')
@endpush
@section('contents')
<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
  <h1>Contact Us</h1>
  <p><a href="{{route('index')}}">Home </a>/ Contact Us</p>
</div>
<!--Page Head End-->
 
 
@php
  // one helper for every input: icon + field + its own error line
  $ncErr = function ($f) use ($errors) { return $errors->has($f) ? '<small class="nc-err">'.e($errors->first($f)).'</small>' : ''; };
@endphp
<section class="nc">
  <div class="container">

    {{-- quick contact strip --}}
    <div class="nc-quick">
      <a class="nc-q" href="tel:+8801628092045">
        <span class="nc-q-ic is-blue"><i class="fa fa-phone"></i></span>
        <span><small>Call Us</small><strong>+880 1628-092045</strong></span>
      </a>
      <a class="nc-q" href="https://wa.me/8801738611938" target="_blank" rel="noopener">
        <span class="nc-q-ic is-green"><i class="fa fa-whatsapp"></i></span>
        <span><small>WhatsApp</small><strong>+880 1738-611938</strong></span>
      </a>
      <a class="nc-q" href="mailto:info@natoreit.com">
        <span class="nc-q-ic is-orange"><i class="fa fa-envelope"></i></span>
        <span><small>Email Us</small><strong>info@natoreit.com</strong></span>
      </a>
      <a class="nc-q" href="https://maps.google.com/?q=Natore-IT+Uttara+Dhaka" target="_blank" rel="noopener">
        <span class="nc-q-ic is-purple"><i class="fa fa-map-marker"></i></span>
        <span><small>Visit Office</small><strong>Sector 4, Uttara, Dhaka</strong></span>
      </a>
    </div>

    <div class="nc-grid">
      {{-- form --}}
      <div class="nc-card nc-form-card" id="send-message">
        <span class="nc-kicker"><i class="fa fa-comments"></i> Get in touch</span>
        <h2>Send us a message</h2>
        <p class="nc-lead">Tell us about your project or problem. Our team usually replies within a few hours, and support is open 24/7.</p>

        @if(session()->has('success'))
          <div class="nc-alert" role="status"><i class="fa fa-check-circle"></i><span>{{ session()->get('success') }}</span><button type="button" aria-label="Close" onclick="this.parentNode.remove()">&times;</button></div>
        @endif
        @if(session()->has('error'))
          <div class="nc-alert nc-alert-error" role="alert"><i class="fa fa-exclamation-circle"></i><span>{{ session()->get('error') }}</span><button type="button" aria-label="Close" onclick="this.parentNode.remove()">&times;</button></div>
        @endif

        <form action="{{route('notifymail')}}" method="post" id="demo-form" class="nc-form">
          @csrf
          {{-- spam trap: hidden from people, bots fill it in --}}
          <div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
            <label>Leave this empty <input type="text" name="website" value="" tabindex="-1" autocomplete="off"></label>
          </div>
          <div class="nc-row">
            <label class="nc-field">
              <span class="nc-label">First name</span>
              <span class="nc-input"><i class="fa fa-user"></i><input type="text" name="first_name" value="{{old('first_name')}}" placeholder="e.g. Rahim" required autocomplete="given-name"></span>
              {!! $ncErr('first_name') !!}
            </label>
            <label class="nc-field">
              <span class="nc-label">Last name</span>
              <span class="nc-input"><i class="fa fa-user-o"></i><input type="text" name="last_name" value="{{old('last_name')}}" placeholder="e.g. Uddin" required autocomplete="family-name"></span>
              {!! $ncErr('last_name') !!}
            </label>
          </div>
          <div class="nc-row">
            <label class="nc-field">
              <span class="nc-label">Email</span>
              <span class="nc-input"><i class="fa fa-envelope-o"></i><input type="email" name="email" value="{{old('email')}}" placeholder="you@example.com" required autocomplete="email"></span>
              {!! $ncErr('email') !!}
            </label>
            <label class="nc-field">
              <span class="nc-label">Phone number</span>
              <span class="nc-input"><i class="fa fa-phone"></i><input type="tel" name="phone_number" value="{{old('phone_number')}}" placeholder="01XXXXXXXXX" required autocomplete="tel" inputmode="tel"></span>
              {!! $ncErr('phone_number') !!}
            </label>
          </div>
          <label class="nc-field">
            <span class="nc-label">Address</span>
            <span class="nc-input"><i class="fa fa-map-marker"></i><input type="text" name="address" value="{{old('address')}}" placeholder="Your city or full address" required autocomplete="street-address"></span>
            {!! $ncErr('address') !!}
          </label>
          <label class="nc-field">
            <span class="nc-label">Subject</span>
            <span class="nc-input"><i class="fa fa-tag"></i><input type="text" name="subject" value="{{old('subject')}}" placeholder="e.g. ERP software demo" required autocomplete="off"></span>
            {!! $ncErr('subject') !!}
          </label>
          <label class="nc-field">
            <span class="nc-label">Message</span>
            <span class="nc-input is-area"><i class="fa fa-pencil"></i><textarea rows="5" name="message" placeholder="Write your message..." required>{{ old('message') }}</textarea></span>
            {!! $ncErr('message') !!}
          </label>
          <div class="nc-submit-row">
            <button type="submit" class="nc-submit"><span>Send Message</span><i class="fa fa-paper-plane"></i></button>
            <small class="nc-safe"><i class="fa fa-lock"></i> Your details are safe with us. No spam.</small>
          </div>
        </form>
      </div>

      {{-- office info --}}
      <aside class="nc-card nc-info">
        <span class="nc-live"><i></i> 24/7 Support Online</span>
        <h3>Dhaka Office</h3>
        <p class="nc-info-sub">Please be patient while waiting for a response. We answer every message.</p>
        <ul class="nc-list">
          <li><span class="nc-li-ic"><i class="fa fa-map-marker"></i></span><div><small>Address</small>House 7, Road 14/C, Sector 4,<br>Uttara, Dhaka-1230, Bangladesh</div></li>
          <li><span class="nc-li-ic"><i class="fa fa-phone"></i></span><div><small>General Inquiries</small><a href="tel:+8801738611938">+880 1738-611938</a><br><a href="tel:+8801628092045">+880 1628-092045</a></div></li>
          <li><span class="nc-li-ic"><i class="fa fa-headphones"></i></span><div><small>Support Team</small><a href="tel:+8801648471608">+880 1648-471608</a><br><a href="tel:+8801648471607">+880 1648-471607</a></div></li>
          <li><span class="nc-li-ic"><i class="fa fa-envelope"></i></span><div><small>Email</small><a href="mailto:info@natoreit.com">info@natoreit.com</a></div></li>
          <li><span class="nc-li-ic"><i class="fa fa-globe"></i></span><div><small>Website</small><a href="https://www.natoreit.com">www.natoreit.com</a></div></li>
        </ul>
        <div class="nc-social">
          <a href="https://wa.me/8801738611938" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a>
          <a href="skype:raihan.ali27?chat" aria-label="Skype"><i class="fa fa-skype"></i></a>
          <a href="mailto:info@natoreit.com" aria-label="Email"><i class="fa fa-envelope"></i></a>
          <a href="tel:+8801628092045" aria-label="Call"><i class="fa fa-phone"></i></a>
        </div>
      </aside>
    </div>

    {{-- map --}}
    <div class="nc-map">
      <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14594.647348280132!2d90.40105!3d23.866139!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xdce189c32e361a0a!2sNatore-IT!5e0!3m2!1sen!2sbd!4v1598711561152!5m2!1sen!2sbd" width="100%" height="440" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Natore-IT office location"></iframe>
      <div class="nc-map-card">
        <span class="nc-li-ic"><i class="fa fa-building"></i></span>
        <div><strong>Natore-IT</strong><small>House 7, Road 14/C, Sector 4, Uttara</small></div>
        <a href="https://maps.google.com/?q=Natore-IT+Uttara+Dhaka" target="_blank" rel="noopener" class="nc-dir"><i class="fa fa-location-arrow"></i> Directions</a>
      </div>
    </div>
  </div>
</section>

@endsection
@push('js')
<script>
  // one click = one message: show "Sending..." and block double submits
  (function () {
    var form = document.getElementById('demo-form');
    if (!form) return;
    form.addEventListener('submit', function () {
      var btn = form.querySelector('.nc-submit');
      if (btn.disabled) return;
      btn.disabled = true; btn.style.opacity = '.75'; btn.style.cursor = 'wait';
      btn.querySelector('span').textContent = 'Sending...';
    });
  })();
</script>
@endpush