@extends('layouts.admin-master')
@section('title', $user->name . ' - Customer Profile')

@section('styles')
<style>
    .profile-hero {
        background: linear-gradient(135deg, #1c1917 0%, #292524 60%, #3a2e28 100%);
        border-radius: var(--radius-xl);
        padding: 36px 32px 28px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .profile-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 80% 50%, rgba(196,92,38,.25), transparent 55%),
                    radial-gradient(circle at 10% 90%, rgba(180,83,9,.15), transparent 45%);
    }
    .profile-avatar {
        width: 88px; height: 88px; border-radius: 50%;
        border: 3px solid rgba(255,255,255,.2);
        object-fit: cover; flex-shrink: 0; position: relative; z-index: 1;
    }
    .profile-info { position: relative; z-index: 1; }
    .profile-info h3 { font-size: 1.5rem; font-weight: 700; margin-bottom: 4px; }
    .profile-info p  { opacity: .7; font-size: .88rem; margin: 0; }

    .stat-pill {
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 12px;
        padding: 14px 20px;
        text-align: center;
        backdrop-filter: blur(8px);
        position: relative; z-index: 1;
    }
    .stat-pill .val { font-size: 1.4rem; font-weight: 800; display: block; }
    .stat-pill .lbl { font-size: .75rem; opacity: .7; }

    .section-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        overflow: hidden;
    }
    .section-card-head {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .section-card-head h6 { margin: 0; font-weight: 700; color: var(--text-primary); font-size: .95rem; }

    .info-row {
        display: flex; align-items: center; gap: 12px;
        padding: 13px 22px;
        border-bottom: 1px solid var(--border-light);
        font-size: .875rem;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .icon-box {
        width: 34px; height: 34px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: .9rem; flex-shrink: 0;
    }
    .info-row .label { color: var(--text-muted); font-size: .78rem; }
    .info-row .value { color: var(--text-primary); font-weight: 600; }

    .order-row { display: flex; align-items: center; gap: 14px; padding: 14px 22px; border-bottom: 1px solid var(--border-light); transition: background .15s; }
    .order-row:last-child { border-bottom: none; }
    .order-row:hover { background: var(--bg-page); }
    .order-num { font-weight: 700; font-size: .875rem; color: var(--text-primary); }
    .order-date { font-size: .78rem; color: var(--text-muted); }
    .order-amount { font-weight: 700; color: var(--text-primary); font-size: .9rem; }
</style>
@endsection

@section('content')
@php
    $totalSpent   = $user->orders->sum('total_amount');
    $totalOrders  = $user->orders->count();
    $completedOrders = $user->orders->where('status','completed')->count();
    $lastOrder    = $user->orders->sortByDesc('created_at')->first();
    $memberDays   = $user->created_at->diffInDays(now());
@endphp

{{-- Back --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.customers') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Customers
    </a>
    <span style="color:var(--text-muted);font-size:.85rem;">/ {{ $user->name }}</span>
</div>

{{-- Hero --}}
<div class="profile-hero">
    <div class="d-flex align-items-center gap-4 mb-4 flex-wrap">
        <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=c45c26&color=fff&size=160&bold=true' }}"
             alt="{{ $user->name }}" class="profile-avatar">
        <div class="profile-info">
            <h3>{{ $user->name }}</h3>
            <p><i class="bi bi-envelope me-1"></i>{{ $user->email }}</p>
            <div class="d-flex align-items-center gap-2 mt-2">
                <span style="background:rgba(34,197,94,.2);color:#4ade80;padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:600;">
                    <i class="bi bi-check-circle me-1"></i>Active Customer
                </span>
                <span style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.7);padding:4px 12px;border-radius:999px;font-size:.75rem;">
                    <i class="bi bi-calendar me-1"></i>Member for {{ $memberDays }} days
                </span>
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="stat-pill">
                <span class="val">${{ number_format($totalSpent, 2) }}</span>
                <span class="lbl">Total Spent</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-pill">
                <span class="val">{{ $totalOrders }}</span>
                <span class="lbl">Total Orders</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-pill">
                <span class="val">{{ $completedOrders }}</span>
                <span class="lbl">Completed</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-pill">
                <span class="val">{{ $lastOrder ? $lastOrder->created_at->format('M d') : '—' }}</span>
                <span class="lbl">Last Order</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Left: Profile Info --}}
    <div class="col-lg-4">
        <div class="section-card mb-4">
            <div class="section-card-head">
                <h6><i class="bi bi-person me-2"></i>Profile Info</h6>
            </div>
            <div class="info-row">
                <div class="icon-box" style="background:var(--info-bg);color:var(--info);"><i class="bi bi-hash"></i></div>
                <div><div class="label">Customer ID</div><div class="value">#{{ $user->id }}</div></div>
            </div>
            <div class="info-row">
                <div class="icon-box" style="background:var(--orange-bg);color:var(--orange);"><i class="bi bi-person-fill"></i></div>
                <div><div class="label">Full Name</div><div class="value">{{ $user->name }}</div></div>
            </div>
            <div class="info-row">
                <div class="icon-box" style="background:var(--purple-bg);color:var(--purple);"><i class="bi bi-envelope-fill"></i></div>
                <div><div class="label">Email</div><div class="value" style="word-break:break-all;">{{ $user->email }}</div></div>
            </div>
            <div class="info-row">
                <div class="icon-box" style="background:var(--success-bg);color:var(--success);"><i class="bi bi-calendar-check"></i></div>
                <div><div class="label">Joined</div><div class="value">{{ $user->created_at->format('M d, Y') }}</div></div>
            </div>
            <div class="info-row">
                <div class="icon-box" style="background:var(--teal-bg);color:var(--teal);"><i class="bi bi-clock-history"></i></div>
                <div><div class="label">Last Active</div><div class="value">{{ $user->updated_at->diffForHumans() }}</div></div>
            </div>
        </div>

        {{-- Spending Summary --}}
        <div class="section-card">
            <div class="section-card-head">
                <h6><i class="bi bi-bar-chart me-2"></i>Spending Summary</h6>
            </div>
            @php
                $statuses = ['completed'=>['label'=>'Completed','color'=>'var(--success)','bg'=>'var(--success-bg)'],
                             'pending'  =>['label'=>'Pending',  'color'=>'var(--warning)','bg'=>'var(--warning-bg)'],
                             'processing'=>['label'=>'Processing','color'=>'var(--info)',  'bg'=>'var(--info-bg)'],
                             'cancelled'=>['label'=>'Cancelled','color'=>'var(--danger)', 'bg'=>'var(--danger-bg)']];
            @endphp
            @foreach($statuses as $key => $s)
            @php $cnt = $user->orders->where('status',$key)->count(); @endphp
            @if($cnt > 0)
            <div class="info-row">
                <div class="icon-box" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};"><i class="bi bi-circle-fill" style="font-size:.5rem;"></i></div>
                <div style="flex:1;"><div class="label">{{ $s['label'] }}</div></div>
                <span style="background:{{ $s['bg'] }};color:{{ $s['color'] }};padding:3px 10px;border-radius:999px;font-size:.75rem;font-weight:700;">{{ $cnt }}</span>
            </div>
            @endif
            @endforeach
            @if($totalOrders === 0)
            <div class="info-row"><span style="color:var(--text-muted);font-size:.85rem;">No orders yet</span></div>
            @endif
        </div>
    </div>

    {{-- Right: Order History --}}
    <div class="col-lg-8">
        <div class="section-card">
            <div class="section-card-head">
                <h6><i class="bi bi-receipt me-2"></i>Order History
                    <span style="background:var(--bg-page);color:var(--text-muted);padding:2px 10px;border-radius:999px;font-size:.75rem;margin-left:8px;">{{ $totalOrders }}</span>
                </h6>
            </div>
            @forelse($user->orders->sortByDesc('created_at') as $order)
            <div class="order-row">
                <div style="width:40px;height:40px;border-radius:12px;background:var(--orange-bg);color:var(--orange);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-bag-check"></i>
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="order-num">{{ $order->order_number ?? '#'.$order->id }}</div>
                    <div class="order-date">{{ $order->created_at->format('M d, Y · H:i') }}</div>
                </div>
                <div class="text-center" style="min-width:80px;">
                    <div class="order-amount">${{ number_format($order->total_amount, 2) }}</div>
                </div>
                <div>
                    <span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>
                <a href="{{ route('admin.orders.receipt', $order->id) }}" class="action-btn view" title="View Receipt">
                    <i class="bi bi-receipt"></i>
                </a>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-cart-x" style="font-size:2.5rem;color:var(--text-muted);display:block;margin-bottom:12px;opacity:.5;"></i>
                <p style="color:var(--text-muted);margin:0;font-size:.9rem;">No orders yet</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
