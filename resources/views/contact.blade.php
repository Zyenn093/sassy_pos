@extends('master')
@section('title', 'Contact Us - Sassy Latte')
@section('cs')
<style>
    .contact-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #2563eb 100%);
        border-radius: 24px;
        padding: 72px 48px;
        color: #fff;
        text-align: center;
        position: relative;
        overflow: hidden;
        margin-bottom: 48px;
    }
    .contact-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 70% 50%, rgba(96,165,250,0.18), transparent 60%),
                    radial-gradient(circle at 20% 80%, rgba(139,92,246,0.12), transparent 50%);
    }
    .contact-hero h1 { font-size: 2.8rem; font-weight: 800; margin-bottom: 12px; position: relative; }
    .contact-hero p  { font-size: 1.05rem; opacity: .82; max-width: 520px; margin: 0 auto; position: relative; }

    /* ── CARDS ROW ── */
    .info-card {
        background: var(--card-bg);
        border: 1px solid var(--line);
        border-radius: 20px;
        padding: 32px 28px;
        text-align: center;
        transition: transform .3s, box-shadow .3s;
        height: 100%;
    }
    .info-card:hover { transform: translateY(-6px); box-shadow: 0 20px 48px rgba(0,0,0,.1); }
    .info-icon {
        width: 60px; height: 60px; border-radius: 16px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: 16px;
    }
    .info-icon.blue  { background: #dbeafe; color: #2563eb; }
    .info-icon.green { background: #d1fae5; color: #059669; }
    .info-icon.purple{ background: #ede9fe; color: #7c3aed; }
    [data-theme="dark"] .info-icon.blue   { background: rgba(37,99,235,.2); }
    [data-theme="dark"] .info-icon.green  { background: rgba(5,150,105,.2); }
    [data-theme="dark"] .info-icon.purple { background: rgba(124,58,237,.2); }
    .info-card h5 { font-weight: 700; margin-bottom: 6px; color: var(--text); }
    .info-card p  { font-size: .88rem; color: var(--muted); margin: 0; }
</style>
@endsection

@section('content')
<div class="container py-4">

    {{-- Hero --}}
    <div class="contact-hero">
        <h1><i class="bi bi-chat-dots me-3"></i>Get in Touch</h1>
        <p>Have a question, feedback, or just want to say hi? We'd love to hear from you. Send us a message and we'll get back to you shortly.</p>
    </div>

    {{-- Info Cards --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon blue"><i class="bi bi-geo-alt-fill"></i></div>
                <h5>Visit Us</h5>
                <p>123 Veng Sreng Blvd<br>Phnom Penh, Cambodia</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon green"><i class="bi bi-telephone-fill"></i></div>
                <h5>Call Us</h5>
                <p>+855 97 807 7809<br>Mon–Fri, 8am – 6pm</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-card">
                <div class="info-icon purple"><i class="bi bi-envelope-fill"></i></div>
                <h5>Email Us</h5>
                <p>info@sassylatte.com<br>We reply within 24 hours</p>
            </div>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="row g-4 align-items-start">

        {{-- Message Form --}}
        <div class="col-lg-7">
            <div class="info-card text-start">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="info-icon blue"><i class="bi bi-send-fill"></i></div>
                    <div>
                        <h4 class="fw-bold mb-0" style="color:var(--text)">Send a Message</h4>
                        <p class="mb-0" style="font-size:.85rem;color:var(--muted)">We'll reply to your inbox</p>
                    </div>
                </div>

                @if(session('contact_success'))
                    <div class="alert alert-success rounded-3 d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('contact_success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4">
                        @foreach($errors->all() as $e)<div><i class="bi bi-exclamation-circle me-1"></i>{{ $e }}</div>@endforeach
                    </div>
                @endif

                @guest
                <div class="alert rounded-3 d-flex align-items-center gap-3 mb-4" style="background:#fef3c7;border:1px solid #fcd34d;color:#92400e;">
                    <i class="bi bi-lock-fill fs-5"></i>
                    <div>
                        <strong>Login required</strong> — Please
                        <a href="{{ route('user.login') }}" class="fw-bold" style="color:#b45309;">sign in</a>
                        or <a href="{{ route('user.register') }}" class="fw-bold" style="color:#b45309;">create an account</a>
                        to send a message.
                    </div>
                </div>
                @endguest

                <form method="POST" action="{{ route('contact.send') }}" id="contactForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="color:var(--muted);font-size:.85rem;">Full Name *</label>
                            <input type="text" name="name" class="form-control rounded-3"
                                style="background:var(--input-bg);border-color:var(--line);color:var(--text);"
                                placeholder="Your name" value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold" style="color:var(--muted);font-size:.85rem;">Email Address *</label>
                            <input type="email" name="email" class="form-control rounded-3"
                                style="background:var(--input-bg);border-color:var(--line);color:var(--text);"
                                placeholder="your@email.com" value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color:var(--muted);font-size:.85rem;">Subject *</label>
                            <select name="subject" class="form-select rounded-3"
                                style="background:var(--input-bg);border-color:var(--line);color:var(--text);" required>
                                <option value="">Choose a topic...</option>
                                <option value="Order Inquiry" {{ old('subject')=='Order Inquiry'?'selected':'' }}>Order Inquiry</option>
                                <option value="Product Feedback" {{ old('subject')=='Product Feedback'?'selected':'' }}>Product Feedback</option>
                                <option value="General Question" {{ old('subject')=='General Question'?'selected':'' }}>General Question</option>
                                <option value="Partnership" {{ old('subject')=='Partnership'?'selected':'' }}>Partnership</option>
                                <option value="Other" {{ old('subject')=='Other'?'selected':'' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color:var(--muted);font-size:.85rem;">Message *</label>
                            <textarea name="message" rows="5" class="form-control rounded-3"
                                style="background:var(--input-bg);border-color:var(--line);color:var(--text);resize:none;"
                                placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                        </div>
                        <div class="col-12">
                            @auth
                            <button type="submit" class="btn w-100 py-3 fw-bold rounded-3"
                                style="background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;font-size:1rem;border:none;">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>
                            @else
                            <a href="{{ route('user.login') }}" class="btn w-100 py-3 fw-bold rounded-3"
                                style="background:linear-gradient(135deg,#6b7280,#4b5563);color:#fff;font-size:1rem;border:none;">
                                <i class="bi bi-lock me-2"></i>Login to Send Message
                            </a>
                            @endauth
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="col-lg-5 d-flex flex-column gap-4">

            {{-- Notifications Panel --}}
            <div class="info-card text-start">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="info-icon blue" style="position:relative;">
                        <i class="bi bi-bell-fill"></i>
                        <span style="position:absolute;top:-4px;right:-4px;width:10px;height:10px;background:#ef4444;border-radius:50%;border:2px solid var(--card-bg);"></span>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color:var(--text)">Announcements</h5>
                        <p class="mb-0" style="font-size:.8rem;color:var(--muted)">Latest updates from us</p>
                    </div>
                </div>
                <div class="d-flex flex-column gap-2">
                    @php
                        $announcements = [
                            ['icon'=>'bi-cup-hot','color'=>'#2563eb','bg'=>'#dbeafe','title'=>'New seasonal menu is live!','time'=>'2 hours ago'],
                            ['icon'=>'bi-tag-fill','color'=>'#059669','bg'=>'#d1fae5','title'=>'Weekend 20% off all drinks','time'=>'Yesterday'],
                            ['icon'=>'bi-clock-fill','color'=>'#d97706','bg'=>'#fef3c7','title'=>'Extended hours this Saturday','time'=>'2 days ago'],
                        ];
                    @endphp
                    @foreach($announcements as $a)
                    <div class="d-flex align-items-start gap-3 p-3 rounded-3" style="background:var(--bg);">
                        <div style="width:36px;height:36px;border-radius:10px;background:{{ $a['bg'] }};color:{{ $a['color'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="{{ $a['icon'] }}"></i>
                        </div>
                        <div>
                            <div style="font-size:.85rem;font-weight:600;color:var(--text);">{{ $a['title'] }}</div>
                            <div style="font-size:.75rem;color:var(--muted);">{{ $a['time'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Live Chat CTA --}}
            <div class="info-card text-start" style="background:linear-gradient(135deg,#0f172a,#1e3a5f);border:none;">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div style="width:52px;height:52px;border-radius:14px;background:rgba(255,255,255,.12);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:#fff;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0" style="color:#fff;">Live Chat</h5>
                        <p class="mb-0" style="font-size:.8rem;color:rgba(255,255,255,.6);">Typically replies in minutes</p>
                    </div>
                </div>
                <p style="color:rgba(255,255,255,.75);font-size:.88rem;margin-bottom:16px;">
                    Need a faster response? Start a live chat with our team right now.
                </p>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span style="width:8px;height:8px;background:#22c55e;border-radius:50%;display:inline-block;"></span>
                    <span style="font-size:.8rem;color:rgba(255,255,255,.7);">3 agents online now</span>
                </div>
                <button class="btn w-100 py-2 fw-bold rounded-3"
                    style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.2);backdrop-filter:blur(8px);"
                    onclick="openLiveChat()">
                    <i class="bi bi-chat-fill me-2"></i>Start Chat
                </button>
            </div>

            {{-- Hours --}}
            <div class="info-card text-start">
                <h5 class="fw-bold mb-3" style="color:var(--text)"><i class="bi bi-clock me-2 text-primary"></i>Opening Hours</h5>
                @php
                    $hours = [
                        ['day'=>'Monday – Friday','time'=>'8:00 AM – 6:00 PM','open'=>true],
                        ['day'=>'Saturday','time'=>'9:00 AM – 4:00 PM','open'=>true],
                        ['day'=>'Sunday','time'=>'9:00 AM – 4:00 PM','open'=>true],
                    ];
                @endphp
                @foreach($hours as $h)
                <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom:1px solid var(--line);">
                    <span style="font-size:.88rem;color:var(--text);">{{ $h['day'] }}</span>
                    <span style="font-size:.82rem;font-weight:600;color:{{ $h['open'] ? '#059669' : '#ef4444' }};">{{ $h['time'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function openLiveChat() {
    // Trigger the admin messages panel if on admin, otherwise show toast
    const toast = document.getElementById('toastNotification');
    if (toast) {
        document.getElementById('toastMessage').textContent = 'Live chat coming soon! Use the form to reach us.';
        toast.className = 'toast-notification success show';
        setTimeout(() => toast.classList.remove('show'), 3500);
    } else {
        alert('Live chat coming soon! Please use the contact form.');
    }
}
</script>
@endsection
