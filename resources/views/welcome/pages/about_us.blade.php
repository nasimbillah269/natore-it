@extends('layouts.welcomelayouts.app') @section('title')
<title>About Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}</title>
<meta name="description" content="{!!App\General::site()->meta_dsc!!}" />
<meta name="keywords" content="{{App\General::site()->meta_key}}" />
<meta property="og:title" content="About Us - {{App\General::site()->name}} | {{App\General::site()->subtitle}}" />
<meta property="og:description" content="{!!App\General::site()->meta_dsc!!}" />
<meta property="og:image" content="{{asset('images/'.App\General::site()->logo)}}" />
<meta property="og:url" content="{{route('about_us')}}" />
@endsection @push('css')
<style>
.our-team-div{overflow-x:clip;overflow-y:visible}
/* IT office interior behind the team; swap the url() for a photo if you like */
#teamSection.our-team-div{position:relative;background:
  linear-gradient(180deg,rgba(240,245,255,.85) 0%,rgba(236,243,255,.45) 14%,rgba(236,243,255,.4) 60%,rgba(244,248,255,.97) 100%),
  url("{{ asset('images/team/it-office-bg.jpg') }}") center/cover no-repeat}
.tr{position:relative;z-index:2;overflow-x:clip;overflow-y:visible;color:#0b1d4f;padding:10px 0 30px;outline:none}
.tr:focus-visible{outline:3px solid #2f7bff;outline-offset:-4px;border-radius:12px}
.tr *{box-sizing:border-box}
.tr-stage{position:relative;display:grid;place-items:center;cursor:grab;touch-action:pan-y;user-select:none;-webkit-user-select:none}
.tr-stage.held{cursor:grabbing}
.tr-ring{position:relative;transform-style:preserve-3d;will-change:transform}
.tr-card{position:absolute;inset:0;margin:0;will-change:transform;outline:1px solid transparent;-webkit-font-smoothing:antialiased;overflow:hidden;border-radius:22px;color:#fff;background:#14234a;cursor:pointer;box-shadow:0 18px 40px rgba(16,42,100,.18)}
.tr-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;pointer-events:none}
.tr-card::after{content:"";position:absolute;inset:40% 0 0;background:linear-gradient(transparent,var(--c) 72%)}
.tr-card figcaption{position:absolute;z-index:1;inset:auto 0 0;padding:0 8% 8%}
.tr-card b{display:block;font-size:clamp(18px,2.1vw,24px);line-height:1.25;text-transform:uppercase}
.tr-card p{margin:6px 0 0;font-size:14px;line-height:1.45;color:#fff;opacity:.9}
.tr-role{position:absolute;z-index:1;top:14px;left:14px;max-width:calc(100% - 28px);padding:4px 11px;border-radius:10px;background:rgba(10,20,50,.72);font-size:12.5px;line-height:1.4}
/* CEO card: fixed in the middle of the ring, raised and larger */
.tr-hub{box-shadow:0 0 0 4px #fff,0 0 0 7px #cfe0ff,0 26px 60px rgba(16,42,100,.3);transition:box-shadow .45s}
.tr-hub .tr-role{top:16px;left:16px;padding:5px 16px;border-radius:999px;background:linear-gradient(135deg,#ffd76a,#f59e2b);color:#2a1600;font-weight:700;font-size:13px;letter-spacing:.12em;box-shadow:0 6px 16px rgba(245,158,43,.35)}
.tr-hub::after{background:linear-gradient(transparent,#2a1456 55%,#1b0d3d)}
.tr-hub.lifted{box-shadow:0 0 0 4px #fff,0 0 0 7px #9fc2ff,0 40px 90px rgba(16,42,100,.45)}
.tr-shade{position:absolute;z-index:2;inset:0;background:#0a1430;opacity:0;will-change:opacity}
</style>
@endpush @section('contents')

<!--Page Head Start-->
<div class="page-title-div" style="background: #999 url({{asset('images/reseller-hosting.jpg')}}) no-repeat center top;">
    <h1>About Us</h1>
    <p><a href="{{route('index')}}">Home </a>/ About Us</p>
</div>
<!--Page Head End--!>

<!--about-us part start-->

<div class="about-choose-us">
    <div class="container">
        <h3>WHAT WE DO</h3>
        <div class="row">
            <div class="col-md-6" style="padding: 0;">
                <div class="website-running">
                    <img src="{{asset('images/site-img33.jpg')}}" alt="We Keeps Your Website &amp; Software Up and Running" />
                    <p>We Keeps Your Website &amp; Software Up and Running</p>
                </div>
            </div>
            <div class="col-md-6" style="padding: 0;">
                <div class="website-running">
                    <img src="{{asset('images/site-img32.png')}}" alt="Web Hosting Made Easy Now!" />
                    <p>Web Hosting Made Easy Now!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="about-whychoose">
    <div class="container">
        <h2>WHY CHOOSE US?</h2>
        <div class="row">
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-15.png')}}" />
                    <p>Reliability, Speed and Security</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-8.png')}}" />
                    <p>Responsive Design</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-9.png')}}" />
                    <p>Easy Knowledge Base</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-26.png')}}" />
                    <p>Free Web Tools & Applications</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-18.png')}}" />
                    <p>24/7 Award Winning Support</p>
                </div>
            </div>
            <div class="col-4 col-md-2" style="padding: 0;">
                <div class="chooseimg">
                    <img src="{{asset('images/icon-27.png')}}" />
                    <p>Free Updates Lifetime</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Our Team part start-->

<div class="our-team-div" id="teamSection">
    <div class="container">
        <h2>Our Teams</h2>
    </div>
    <section class="tr" id="teamRing" tabindex="0" aria-label="Our team: rotating cards. Drag or use arrow keys to turn, Space to pause, Enter or click a card to open the profile."></section>
</div>

@php
    // decode twice: some saved text is double-encoded (e.g. "I&amp;#39;m", "&amp;hellip;")
    $plain = function ($s) {
        $s = strip_tags((string) $s);
        for ($i = 0; $i < 2; $i++) $s = html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', strip_tags($s)));
    };
    $teamData = collect($users->items())->map(function ($user) use ($plain) {
        return [
            'photo' => asset('images/users/' . ($user->image ?: 'profile.jpg')),
            'name'  => $user->name,
            'role'  => $plain($user->designation),
            'about' => Str::limit($plain($user->about), 95, '...'),
            'url'   => route('our_team', $user->slug),
        ];
    })->values();
@endphp

<!--Our Team part End-->

<!--about-us part end-->

@endsection @push('js')
<script>
function teamRing(root, team, opts = {}) {
  const COLORS = ['#0b2a6f', '#0a4a7a', '#123a8c', '#0b5566', '#1d2f7e', '#0e3f73'];
  root.innerHTML = `<div class="tr-stage"><div class="tr-ring"></div></div>`;
  const stage = root.querySelector('.tr-stage'), ring = root.querySelector('.tr-ring');
  let hub = null; // the fixed CEO card in the centre
  const HUB_SCALE = 1.12, HUB_RAISE = .62; // size and how far up (fraction of card height)
  // on hover the CEO card glides forward, in front of the ring, so the whole profile shows
  let lift = 0, liftTo = 0;
  const LIFT_FORWARD = 0, LIFT_RAISE = 1.1; // how far forward (× ring radius); raise while lifted

  const SPEED = 20; // degrees per second
  let cards = [], step = 60, angle = -18, speed = 0, goal = null, held = false, hover = false, seen = true, last = 0, x0 = 0;
  let playing = !matchMedia('(prefers-reduced-motion:reduce)').matches;

  function layout() {
    const W = root.clientWidth, n = cards.length;
    const w = Math.max(Math.min(340, W * .34), Math.min(250, W * .62)), h = w * 1.5;
    const r = w / 2 / Math.tan(Math.PI / n) + w * .12;
    stage.style.height = h * (hub ? 1.5 : 1.3) + 'px';
    if (hub) ring.style.marginTop = h * .34 + 'px';
    stage.style.perspective = r * 4.5 + 'px';
    ring.style.width = w + 'px'; ring.style.height = h + 'px';
    ring.dataset.r = r;
    cards.forEach((c, i) => c.style.transform = `rotateY(${i * step}deg) translateZ(${r}px)`);
    paint();
  }
  function paint() {
    ring.style.transform = `translateZ(${-ring.dataset.r}px) rotateY(${angle}deg)`;
    // counter-rotate so the CEO card always faces the front and never moves
    if (hub) {
      const e = lift * lift * (3 - 2 * lift); // smoothstep easing
      const raise = HUB_RAISE + (LIFT_RAISE - HUB_RAISE) * e;
      hub.style.transform = `rotateY(${-angle}deg) translateZ(${e * LIFT_FORWARD * ring.dataset.r}px) translateY(${-raise * 100}%) scale(${HUB_SCALE})`;
    }
    cards.forEach((c, i) => {
      const front = Math.cos((angle + i * step) * Math.PI / 180);
      c.lastChild.style.opacity = (.3 * (1 - front)).toFixed(3);
    });
  }
  function makeCard(m, color) {
    const f = document.createElement('figure'); f.className = 'tr-card';
    f.style.setProperty('--c', color);
    f.innerHTML = '<img draggable="false" loading="lazy"><span class="tr-role"></span><figcaption><b></b><p></p></figcaption><div class="tr-shade"></div>';
    f.children[0].src = m.photo; f.children[0].alt = m.name;
    f.children[1].textContent = m.role; f.children[1].hidden = !m.role;
    f.querySelector('b').textContent = m.name; f.querySelector('p').textContent = m.about || '';
    if (m.url) f.dataset.href = m.url;
    return f;
  }
  function set(list) {
    // the CEO / founder stays fixed in the centre; everyone else rotates around
    let lead = list.findIndex(m => /\bCEO\b|chief executive|founder/i.test(m.role || ''));
    if (lead < 0 && list.length > 3) lead = 0;
    hub = null;
    if (lead >= 0 && list.length > 3) {
      // CEO card: own photo, short "CEO" badge and its own colour
      hub = makeCard({ ...list[lead], photo: opts.ceoPhoto || list[lead].photo, role: 'CEO' }, '#2a1456'); hub.classList.add('tr-hub');
      list = list.filter((_, i) => i !== lead);
    }
    let all = list.slice();
    while (all.length && all.length < 5) all = all.concat(list); // keep the ring full with few members
    step = 360 / (all.length || 1);
    goal = null;
    cards = all.map((m, i) => {
      const f = makeCard(m, COLORS[i % list.length % COLORS.length]);
      if (i >= list.length) f.setAttribute('aria-hidden', 'true');
      return f;
    });
    ring.replaceChildren(...(hub ? [hub] : []), ...cards); layout();
  }
  function tick(t) {
    const dt = Math.min(.05, (t - last) / 1000); last = t;
    let dirty = false;
    if (hub && lift !== liftTo) {
      const sp = dt / .45; // ~0.45 s up or down
      lift = liftTo > lift ? Math.min(liftTo, lift + sp) : Math.max(liftTo, lift - sp);
      dirty = true;
    }
    if (seen && !held) {
      if (goal !== null) {
        angle += (goal - angle) * Math.min(1, dt * 7);
        if (Math.abs(goal - angle) < .1) { angle = goal; goal = null; speed = 0; }
        paint();
      } else {
        const want = playing ? (hover ? -SPEED * .25 : -SPEED) : 0;
        speed += (want - speed) * Math.min(1, dt * 2.2);
        if (Math.abs(speed) > .05) { angle += speed * dt; dirty = true; }
      }
    }
    if (dirty) paint();
    requestAnimationFrame(tick);
  }
  const move = d => { goal = (Math.round((goal ?? angle) / step) + d) * step; };
  // the card currently facing the viewer
  const frontCard = () => cards[((Math.round(-angle / step) % cards.length) + cards.length) % cards.length];
  root.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft') move(1);
    if (e.key === 'ArrowRight') move(-1);
    if (e.key === ' ') { e.preventDefault(); playing = !playing; }
    if (e.key === 'Enter') { const c = frontCard(); if (c && c.dataset.href) location.href = c.dataset.href; }
  });
  // CEO hover: start when the mouse is on the visible part of the CEO card, and stay up until the
  // mouse really leaves the card's area. Plain enter/leave events made it bounce whenever a
  // rotating card passed between the mouse and the CEO card.
  const setLift = v => { if (!hub || liftTo === +v) return; liftTo = +v; hub.classList.toggle('lifted', v); };
  root.addEventListener('pointermove', e => {
    if (!hub || held || e.pointerType !== 'mouse') return;
    if (!liftTo) { if (e.target.closest && e.target.closest('.tr-hub')) setLift(true); return; }
    const b = hub.getBoundingClientRect(), m = 6;
    setLift(e.clientX > b.left - m && e.clientX < b.right + m && e.clientY > b.top - m && e.clientY < b.bottom + m);
  });
  root.addEventListener('pointerleave', () => setLift(false));
  let t0 = 0, far = 0, downCard = null;
  stage.addEventListener('pointerdown', e => { held = true; far = 0; goal = null; speed = 0; x0 = e.clientX; t0 = e.timeStamp; downCard = e.target.closest('.tr-card'); stage.setPointerCapture(e.pointerId); stage.classList.add('held'); });
  stage.addEventListener('pointermove', e => {
    if (!held) return;
    const d = (e.clientX - x0) * .35, dt = Math.max(8, e.timeStamp - t0) / 1000;
    angle += d; far += Math.abs(d); speed = Math.max(-300, Math.min(300, d / dt)); x0 = e.clientX; t0 = e.timeStamp; paint();
  });
  // a tap (no drag) on a card opens that member's profile
  stage.addEventListener('click', () => { if (far < 2 && downCard && downCard.dataset.href) location.href = downCard.dataset.href; });
  const drop = () => { held = false; stage.classList.remove('held'); };
  stage.addEventListener('pointerup', drop); stage.addEventListener('pointercancel', drop);
  stage.addEventListener('pointerenter', e => hover = e.pointerType === 'mouse');
  stage.addEventListener('pointerleave', () => hover = false);
  new IntersectionObserver(e => seen = e[0].isIntersecting).observe(root);
  let width = 0;
  new ResizeObserver(() => { if (root.clientWidth !== width) { width = root.clientWidth; layout(); } }).observe(root);
  set(team); requestAnimationFrame(tick);
  return { set };
}
teamRing(document.getElementById('teamRing'), @json($teamData), { ceoPhoto: @json(asset('images/team/ceo-raihan-ali.jpg')) });
</script>
@endpush