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
/* tighter team section: less empty space above the title and below the ring */
body.nh-page #teamSection.our-team-div{padding:56px 0 24px}
body.nh-page #teamSection.our-team-div > .container > h2{margin-bottom:34px}
.tr{position:relative;z-index:2;overflow-x:clip;overflow-y:visible;color:#0b1d4f;padding:6px 0 0;outline:none}
/* logo-coloured glow behind the CEO glass card, so the frost has colour to show */
.tr::before,.tr::after{content:"";position:absolute;z-index:-1;border-radius:50%;pointer-events:none}
.tr::before{top:-10px;left:calc(50% - 380px);width:200px;height:200px;background:radial-gradient(circle at 35% 35%,#5fd6ff,#1e9be6 55%,rgba(30,155,230,0) 72%);opacity:.85}
.tr::after{top:170px;left:calc(50% + 230px);width:170px;height:170px;background:radial-gradient(circle at 40% 40%,#4f8dff,#1e4fd6 55%,rgba(30,79,214,0) 72%);opacity:.75}
@media (max-width:767px){.tr::before{left:-40px;width:150px;height:150px}.tr::after{left:auto;right:-30px;top:240px;width:130px;height:130px}}
.tr:focus-visible{outline:3px solid #2f7bff;outline-offset:-4px;border-radius:12px}
.tr *{box-sizing:border-box}
.tr-stage{position:relative;display:grid;place-items:center;cursor:grab;touch-action:pan-y;user-select:none;-webkit-user-select:none}
.tr-stage.held{cursor:grabbing}
.tr-ring{position:relative;transform-style:preserve-3d;will-change:transform}
.tr-card{position:absolute;inset:0;margin:0;will-change:transform;outline:1px solid transparent;-webkit-font-smoothing:antialiased;overflow:hidden;border-radius:22px;color:#fff;display:flex;flex-direction:column;gap:0;padding:9px;background:linear-gradient(160deg,#ffffff,#e8eef9);border:1px solid rgba(255,255,255,.9);cursor:pointer;box-shadow:0 22px 50px rgba(16,42,100,.22),inset 0 1px 0 rgba(255,255,255,.6)}
/* glass sheen across the top-left of every card */
.tr-card::before{content:"";position:absolute;z-index:1;inset:0;border-radius:inherit;background:linear-gradient(135deg,rgba(255,255,255,.28) 0%,rgba(255,255,255,.06) 28%,transparent 45%);pointer-events:none}
/* photo tile on top, info tile below: they no longer overlap */
.tr-photo{position:relative;flex:1 1 0;min-height:0;overflow:hidden;border-radius:15px 15px 0 0;background:#dde6f3;box-shadow:0 0 0 1px rgba(11,29,79,.08)}
/* blurred copy of the photo fills the sides, so the whole photo can show without cropping */
.tr-photo::before{content:"";position:absolute;inset:-24px;background:var(--p) center/cover no-repeat;filter:blur(18px) saturate(1.2);opacity:.85}
.tr-card img{position:relative;display:block;width:100%;height:100%;object-fit:contain;object-position:center bottom;pointer-events:none}
.tr-card figcaption{position:relative;z-index:2;flex:none;margin:0;padding:15px 17px;border-radius:0 0 15px 15px;overflow:hidden;isolation:isolate;border:1px solid rgba(255,255,255,.45);border-top:0;box-shadow:inset 0 1px 0 rgba(255,255,255,.55),inset 0 -1px 0 rgba(255,255,255,.12),0 14px 34px rgba(4,12,40,.3)}
/* frosted glass: the same photo, aligned with the card, blurred behind the text */
.tr-frost{position:absolute;z-index:-1;left:-10px;bottom:-10px;width:var(--w);height:var(--h);background:center/cover no-repeat;filter:blur(16px) saturate(1.5);transform:scale(1.06);pointer-events:none}
.tr-frost::after{content:"";position:absolute;inset:0;background:linear-gradient(140deg,rgba(255,255,255,.26) 0%,rgba(255,255,255,.08) 40%,rgba(0,0,0,.22) 100%),color-mix(in srgb,var(--c) 72%,transparent)}
.tr-card b,.tr-card p{text-shadow:0 1px 10px rgba(4,12,40,.45)}
.tr-card figcaption::before{content:"";display:block;width:30px;height:3px;margin-bottom:10px;border-radius:3px;background:linear-gradient(90deg,var(--a,#38c6f4),rgba(255,255,255,.6))}
.tr-card b{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:clamp(17px,1.6vw,20px);font-weight:700;line-height:1.25;letter-spacing:.2px;color:#fff;text-shadow:0 1px 12px rgba(0,0,0,.35)}
.tr-pos{display:block;margin-top:5px;font-style:normal;font-size:11.5px;font-weight:600;line-height:1.4;letter-spacing:.14em;text-transform:uppercase;color:var(--a,#5fd0fa)}
.tr-card p{margin:10px 0 0;padding-top:10px;border-top:1px solid rgba(255,255,255,.2);font-size:13px;font-weight:400;line-height:1.6;color:rgba(255,255,255,.82);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.tr-role{position:absolute;z-index:1;top:14px;left:14px;max-width:calc(100% - 28px);padding:4px 11px;border-radius:10px;background:rgba(10,20,50,.72);font-size:12.5px;line-height:1.4}
.tr-card:not(.tr-hub) .tr-role{display:none}
/* CEO spotlight: a calm horizontal card above the rotating team */
.tr-lead{position:relative;display:grid;grid-template-columns:220px 1fr;align-items:stretch;max-width:740px;margin:4px auto 6px;padding:0;overflow:hidden;border-radius:22px;background:linear-gradient(135deg,rgba(255,255,255,.62),rgba(255,255,255,.28));-webkit-backdrop-filter:blur(22px) saturate(170%);backdrop-filter:blur(22px) saturate(170%);border:1px solid rgba(255,255,255,.75);box-shadow:0 30px 70px rgba(16,42,100,.18),inset 0 1px 0 rgba(255,255,255,.9),inset 0 -1px 0 rgba(255,255,255,.3);color:#0b1d4f}
.tr-lead::before{content:"";position:absolute;inset:-1px;border-radius:inherit;padding:1px;background:linear-gradient(135deg,#38c6f4,rgba(30,111,224,.15) 45%,#1e6fe0);-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;pointer-events:none}
.tr-lead-photo{position:relative;min-height:220px;overflow:hidden;background:#dfe8f7 center 20%/cover no-repeat}
.tr-lead-photo::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,transparent 70%,rgba(255,255,255,.25))}
.tr-lead-info{padding:24px 30px}
.tr-lead-badge{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:999px;background:linear-gradient(135deg,#38c6f4,#1e6fe0);color:#fff;font-size:10.5px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;box-shadow:0 8px 20px rgba(30,111,224,.3)}
.tr-lead h3{margin:12px 0 3px;font-size:clamp(22px,2.4vw,28px);font-weight:800;line-height:1.15;color:#0b1d4f}
.tr-lead-pos{display:block;font-style:normal;font-size:12px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:#1e7be6}
.tr-lead p{margin:14px 0 0;padding-top:14px;border-top:1px solid rgba(11,29,79,.1);font-size:14px;line-height:1.65;color:#4a5878;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.tr-lead a{display:inline-flex;align-items:center;gap:8px;margin-top:16px;padding:9px 18px;border-radius:10px;background:#0b1d4f;color:#fff;font-size:13.5px;font-weight:600;text-decoration:none;transition:background .25s,transform .25s}
.tr-lead a:hover{background:#1e6fe0;color:#fff;transform:translateY(-2px)}
.tr-lead a span{transition:transform .25s}
.tr-lead a:hover span{transform:translateX(4px)}
@media (max-width:767px){
  .tr-lead{grid-template-columns:1fr;margin:0 16px 30px;text-align:center}
  .tr-lead-photo{min-height:0;aspect-ratio:4/3}
  .tr-lead-photo::after{background:linear-gradient(180deg,transparent 70%,rgba(255,255,255,.25))}
  .tr-lead-info{padding:20px 20px 24px}
}
.tr-shade{position:absolute;z-index:3;inset:0;background:#0a1430;opacity:0;will-change:opacity}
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
            'bio'   => Str::limit($plain($user->about), 200, '...'),
            'url'   => route('our_team', $user->slug),
        ];
    })->values();
@endphp

<!--Our Team part End-->

<!--about-us part end-->

@endsection @push('js')
<script>
function teamRing(root, team, opts = {}) {
  // each card gets its own glass tint [background, light accent for the role text]
  const COLORS = [
    ['#1556c9', '#8fdcff'], // ocean blue
    ['#6b2fc4', '#e0c3ff'], // violet
    ['#0b8a7a', '#9ff5e3'], // teal
    ['#c0335f', '#ffc2d4'], // rose
    ['#c46a12', '#ffe0a8'], // amber
    ['#2b3a9e', '#b9c6ff'], // indigo
    ['#15803d', '#b6f5c8'], // emerald
    ['#0e7490', '#a5ecff'], // cyan
  ];
  root.innerHTML = `<div class="tr-stage"><div class="tr-ring"></div></div>`;
  const titleCase = s => (s || '').toLowerCase().replace(/(^|[\s.\-'])(\p{L})/gu, (_, a, c) => a + c.toUpperCase());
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
    const w = Math.max(Math.min(340, W * .34), Math.min(250, W * .62)), h = w * 1.3;
    const r = w / 2 / Math.tan(Math.PI / n) + w * .12;
    stage.style.height = h * (hub ? 1.5 : 1.14) + 'px';
    if (hub) ring.style.marginTop = h * .34 + 'px';
    stage.style.perspective = r * 4.5 + 'px';
    ring.style.width = w + 'px'; ring.style.height = h + 'px';
    ring.style.setProperty('--w', w + 'px'); ring.style.setProperty('--h', h + 'px'); // for the frosted panel
    ring.dataset.r = r;
    cards.forEach((c, i) => c.style.transform = `rotateY(${i * step}deg) translateZ(${r}px)`);
    paint();
    fitLead(W);
  }
  // make the CEO card exactly as wide as the ring looks, so both share the same left and right edges
  function fitLead(W) {
    const lead = root.querySelector('.tr-lead');
    if (!lead || W < 768) { if (lead) lead.style.maxWidth = ''; return; }
    const s = stage.getBoundingClientRect().left + stage.clientWidth / 2;
    let half = 0;
    cards.forEach(c => { const b = c.getBoundingClientRect(); half = Math.max(half, s - b.left, b.right - s); });
    // the outermost cards are at the sides of the ring, so this barely changes as it turns
    lead.style.maxWidth = Math.round(Math.min(W - 32, Math.max(560, half * 2))) + 'px';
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
    const [bg, accent] = Array.isArray(color) ? color : [color, ''];
    f.style.setProperty('--c', bg); if (accent) f.style.setProperty('--a', accent);
    f.innerHTML = '<div class="tr-photo"><img draggable="false" loading="lazy"></div><span class="tr-role"></span><figcaption><span class="tr-frost"></span><b></b><i class="tr-pos"></i><p></p></figcaption><div class="tr-shade"></div>';
    const img = f.querySelector('img'); img.src = m.photo; img.alt = m.name;
    f.style.setProperty('--p', `url("${m.photo}")`);
    f.querySelector('.tr-frost').style.backgroundImage = `url("${m.photo}")`;
    const badge = m.badge || '';
    f.children[1].textContent = badge; f.children[1].hidden = !badge;
    // "MD. MONIRUZZAMAN MONIR" -> "Md. Moniruzzaman Monir"
    f.querySelector('b').textContent = titleCase(m.name);
    const pos = f.querySelector('.tr-pos'); pos.textContent = m.role || ''; pos.hidden = !m.role;
    const about = f.querySelector('p'); about.textContent = m.about || ''; about.hidden = !m.about;
    if (m.url) f.dataset.href = m.url;
    return f;
  }
  function set(list) {
    // the CEO / founder stays fixed in the centre; everyone else rotates around
    let lead = list.findIndex(m => /\bCEO\b|chief executive|founder/i.test(m.role || ''));
    if (lead < 0 && list.length > 3) lead = 0;
    hub = null;
    const old = root.querySelector('.tr-lead'); if (old) old.remove();
    if (lead >= 0 && list.length > 3) {
      // CEO: a spotlight card above the ring instead of a card inside it
      const m = list[lead], el = document.createElement('article');
      el.className = 'tr-lead';
      el.innerHTML = '<div class="tr-lead-photo" role="img"></div><div class="tr-lead-info"><span class="tr-lead-badge">Founder &amp; CEO</span><h3></h3><i class="tr-lead-pos"></i><p></p><a>View Profile <span>&rarr;</span></a></div>';
      const ph = el.querySelector('.tr-lead-photo'); ph.style.backgroundImage = `url("${opts.ceoPhoto || m.photo}")`; ph.setAttribute('aria-label', m.name);
      el.querySelector('h3').textContent = titleCase(m.name);
      const pos = el.querySelector('.tr-lead-pos'); pos.textContent = m.role || ''; pos.hidden = !m.role;
      const p = el.querySelector('p'); p.textContent = m.bio || m.about || ''; p.hidden = !p.textContent;
      const a = el.querySelector('a'); if (m.url) a.href = m.url; else a.remove();
      root.insertBefore(el, stage);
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