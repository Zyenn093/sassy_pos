@extends('master')
@section('title', 'About Us - Sassy Latte')
@section('cs')
<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=DM+Sans:wght@300;400;500;600&display=swap');
.ab {
    --ink:#0e0a07; --sub:#6b5c4e; --tan:#c97b3a; --gold:#f5c98a;
    --bg:#fdf8f3; --card:#fff; --line:#ede3d8;
    font-family:'DM Sans',sans-serif; color:var(--ink); background:var(--bg);
    border-radius:20px; overflow:hidden;
}
[data-theme="dark"] .ab { --ink:#f0e6da; --sub:#a08070; --bg:#110c08; --card:#1a1210; --line:#2a1f18; }
.ab h1,.ab h2,.ab h3 { font-family:'Cormorant Garamond',serif; letter-spacing:-.01em; }
/* HERO */
.ab-hero { display:grid; grid-template-columns:1fr 1fr; min-height:520px; }
.ab-hero-left { padding:72px 56px; display:flex; flex-direction:column; justify-content:center; background:var(--bg); }
.ab-tag { display:inline-flex; align-items:center; gap:6px; background:#fdf0e0; color:var(--tan); border-radius:999px; padding:5px 14px; font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; margin-bottom:20px; width:fit-content; }
[data-theme="dark"] .ab-tag { background:rgba(201,123,58,.15); }
.ab-hero-left h1 { font-size:3.4rem; line-height:1.08; margin-bottom:20px; color:var(--ink); }
.ab-hero-left h1 em { font-style:normal; color:var(--tan); }
.ab-hero-left p { color:var(--sub); line-height:1.8; font-size:.97rem; max-width:420px; margin-bottom:32px; }
.ab-hero-btns { display:flex; gap:12px; flex-wrap:wrap; }
.ab-btn-dark { background:var(--ink); color:#fff; padding:12px 26px; border-radius:999px; font-weight:600; font-size:.88rem; text-decoration:none; transition:opacity .2s; }
.ab-btn-dark:hover { opacity:.8; color:#fff; }
.ab-btn-outline { border:1.5px solid var(--line); color:var(--sub); padding:12px 26px; border-radius:999px; font-weight:600; font-size:.88rem; text-decoration:none; transition:all .2s; background:transparent; }
.ab-btn-outline:hover { border-color:var(--tan); color:var(--tan); }
.ab-hero-right { position:relative; overflow:hidden; }
.ab-hero-right img { width:100%; height:100%; object-fit:cover; }
.ab-hero-badge { position:absolute; bottom:24px; left:24px; background:rgba(14,10,7,.82); backdrop-filter:blur(10px); border:1px solid rgba(201,123,58,.3); color:#f5c98a; padding:10px 18px; border-radius:14px; font-size:.8rem; font-weight:600; }
</style>
@endsection
@section('content')
<div class="ab">

<style>
/* STATS */
.ab-stats { display:grid; grid-template-columns:repeat(4,1fr); border-top:1px solid var(--line); border-bottom:1px solid var(--line); }
.ab-stat { padding:36px 24px; text-align:center; border-right:1px solid var(--line); }
.ab-stat:last-child { border-right:none; }
.ab-stat-n { font-family:'Cormorant Garamond',serif; font-size:2.6rem; font-weight:700; color:var(--tan); line-height:1; margin-bottom:6px; }
.ab-stat-l { font-size:.8rem; color:var(--sub); font-weight:500; }
/* STORY */
.ab-story { display:grid; grid-template-columns:1fr 1fr; border-bottom:1px solid var(--line); }
.ab-story-img { overflow:hidden; min-height:420px; }
.ab-story-img img { width:100%; height:100%; object-fit:cover; transition:transform .5s; }
.ab-story-img:hover img { transform:scale(1.04); }
.ab-story-text { padding:64px 56px; display:flex; flex-direction:column; justify-content:center; background:var(--card); }
.ab-story-text h2 { font-size:2.2rem; margin-bottom:20px; line-height:1.15; }
.ab-story-text p { color:var(--sub); line-height:1.85; font-size:.95rem; margin-bottom:14px; }
/* VALUES */
.ab-values { padding:72px 56px; background:var(--bg); }
.ab-values-head { text-align:center; margin-bottom:48px; }
.ab-values-head h2 { font-size:2.4rem; margin-bottom:10px; }
.ab-values-head p { color:var(--sub); font-size:.95rem; max-width:480px; margin:0 auto; }
.ab-values-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.ab-value-card { background:var(--card); border:1px solid var(--line); border-radius:16px; padding:32px 28px; transition:box-shadow .2s; }
.ab-value-card:hover { box-shadow:0 8px 32px rgba(201,123,58,.12); }
.ab-value-icon { width:48px; height:48px; background:linear-gradient(135deg,#fdf0e0,#f5c98a); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; margin-bottom:18px; }
[data-theme="dark"] .ab-value-icon { background:rgba(201,123,58,.2); }
.ab-value-card h3 { font-size:1.25rem; margin-bottom:10px; }
.ab-value-card p { color:var(--sub); font-size:.88rem; line-height:1.75; margin:0; }
/* TEAM */
.ab-team { padding:72px 56px; background:var(--card); border-top:1px solid var(--line); }
.ab-team-head { text-align:center; margin-bottom:48px; }
.ab-team-head h2 { font-size:2.4rem; margin-bottom:10px; }
.ab-team-head p { color:var(--sub); font-size:.95rem; }
.ab-team-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:28px; }
.ab-team-card { text-align:center; }
.ab-team-img { width:100px; height:100px; border-radius:50%; object-fit:cover; margin:0 auto 16px; border:3px solid var(--line); }
.ab-team-card h3 { font-size:1.15rem; margin-bottom:4px; }
.ab-team-card span { font-size:.82rem; color:var(--tan); font-weight:600; text-transform:uppercase; letter-spacing:.06em; }
.ab-team-card p { color:var(--sub); font-size:.85rem; line-height:1.7; margin-top:10px; }
/* CTA */
.ab-cta { padding:80px 56px; text-align:center; background:var(--ink); color:#fff; position:relative; overflow:hidden; }
.ab-cta::before { content:''; position:absolute; inset:0; background:radial-gradient(ellipse at 60% 50%,rgba(201,123,58,.25),transparent 70%); pointer-events:none; }
.ab-cta h2 { font-family:'Cormorant Garamond',serif; font-size:2.8rem; color:#fff; margin-bottom:14px; position:relative; }
.ab-cta h2 em { font-style:italic; color:var(--gold); }
.ab-cta p { color:rgba(255,255,255,.65); font-size:.97rem; max-width:480px; margin:0 auto 32px; position:relative; }
.ab-cta-btns { display:flex; gap:14px; justify-content:center; flex-wrap:wrap; position:relative; }
.ab-cta-btn { background:var(--tan); color:#fff; padding:13px 30px; border-radius:999px; font-weight:600; font-size:.9rem; text-decoration:none; transition:opacity .2s; }
.ab-cta-btn:hover { opacity:.85; color:#fff; }
.ab-cta-btn-ghost { border:1.5px solid rgba(255,255,255,.3); color:#fff; padding:13px 30px; border-radius:999px; font-weight:600; font-size:.9rem; text-decoration:none; transition:all .2s; }
.ab-cta-btn-ghost:hover { border-color:#fff; color:#fff; }
@media(max-width:768px) {
    .ab-hero,.ab-story { grid-template-columns:1fr; }
    .ab-hero-right { min-height:280px; }
    .ab-hero-left,.ab-story-text { padding:48px 28px; }
    .ab-hero-left h1 { font-size:2.4rem; }
    .ab-stats { grid-template-columns:repeat(2,1fr); }
    .ab-values-grid,.ab-team-grid { grid-template-columns:1fr; }
    .ab-values,.ab-team,.ab-cta { padding:48px 28px; }
}
</style>

<!-- HERO -->
<section class="ab-hero">
    <div class="ab-hero-left">
        <div class="ab-tag">☕ Our Story</div>
        <h1>Where Every Cup<br>Tells a <em>Story</em></h1>
        <p>Sassy Latte was born from a simple belief — that great coffee deserves great company. We craft every drink with intention, warmth, and a little bit of sass.</p>
        <div class="ab-hero-btns">
            <a href="{{ route('home') }}" class="ab-btn-dark">Explore Menu</a>
            <a href="{{ route('contact') }}" class="ab-btn-outline">Get in Touch</a>
        </div>
    </div>
    <div class="ab-hero-right">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&q=80" alt="Coffee shop interior">
        <div class="ab-hero-badge">✦ Est. 2020 · Artisan Coffee</div>
    </div>
</section>

<!-- STATS -->
<section class="ab-stats">
    <div class="ab-stat"><div class="ab-stat-n">5+</div><div class="ab-stat-l">Years Brewing</div></div>
    <div class="ab-stat"><div class="ab-stat-n">12K</div><div class="ab-stat-l">Happy Customers</div></div>
    <div class="ab-stat"><div class="ab-stat-n">40+</div><div class="ab-stat-l">Menu Items</div></div>
    <div class="ab-stat"><div class="ab-stat-n">100%</div><div class="ab-stat-l">Ethically Sourced</div></div>
</section>

<!-- STORY -->
<section class="ab-story">
    <div class="ab-story-img">
        <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=800&q=80" alt="Barista crafting coffee">
    </div>
    <div class="ab-story-text">
        <div class="ab-tag">Our Beginning</div>
        <h2>From a Small Kitchen<br>to Your Favourite Spot</h2>
        <p>It started with a single espresso machine, a rented corner, and an obsession with the perfect shot. Our founder spent years learning the craft — from bean selection to extraction timing — before opening Sassy Latte's first location.</p>
        <p>Today we serve hundreds of guests daily, but the philosophy hasn't changed: slow down, savour the moment, and let the coffee do the talking.</p>
    </div>
</section>

<!-- VALUES -->
<section class="ab-values">
    <div class="ab-values-head">
        <h2>What We Stand For</h2>
        <p>Three principles guide everything we do, from sourcing beans to serving your order.</p>
    </div>
    <div class="ab-values-grid">
        <div class="ab-value-card">
            <div class="ab-value-icon">🌱</div>
            <h3>Ethical Sourcing</h3>
            <p>Every bean is traceable. We partner directly with small farms that pay fair wages and practice sustainable agriculture.</p>
        </div>
        <div class="ab-value-card">
            <div class="ab-value-icon">✦</div>
            <h3>Craft Quality</h3>
            <p>No shortcuts. Our baristas train for months before pulling their first shot on the floor. Consistency is our craft.</p>
        </div>
        <div class="ab-value-card">
            <div class="ab-value-icon">🤝</div>
            <h3>Community First</h3>
            <p>We're more than a café — we're a gathering place. Local art on our walls, local events in our space, local love in every cup.</p>
        </div>
    </div>
</section>

<!-- TEAM -->
<section class="ab-team">
    <div class="ab-team-head">
        <h2>The People Behind the Cup</h2>
        <p>Passionate, skilled, and always ready to make your day a little better.</p>
    </div>
    <div class="ab-team-grid">
        <div class="ab-team-card">
            <img class="ab-team-img" src="https://images.unsplash.com/photo-1607631568010-a87245c0daf8?w=200&q=80" alt="Head Barista">
            <h3>Maya Chen</h3>
            <span>Head Barista</span>
            <p>Champion-level latte artist with 8 years of specialty coffee experience across three countries.</p>
        </div>
        <div class="ab-team-card">
            <img class="ab-team-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=200&q=80" alt="Founder">
            <h3>James Lim</h3>
            <span>Founder & Roaster</span>
            <p>Started Sassy Latte with a dream and a hand grinder. Still personally selects every single-origin bean.</p>
        </div>
        <div class="ab-team-card">
            <img class="ab-team-img" src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=200&q=80" alt="Pastry Chef">
            <h3>Sofia Reyes</h3>
            <span>Pastry Chef</span>
            <p>Trained in Paris, bakes everything fresh daily. Her croissants have their own fan club.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="ab-cta">
    <h2>Come In, <em>Stay Awhile</em></h2>
    <p>Whether you're here for a quick espresso or a slow afternoon — there's always a seat with your name on it.</p>
    <div class="ab-cta-btns">
        <a href="{{ route('home') }}" class="ab-cta-btn">Order Now</a>
        <a href="{{ route('contact') }}" class="ab-cta-btn-ghost">Find Us</a>
    </div>
</section>

</div>
@endsection
