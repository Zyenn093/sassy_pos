@extends('master')
@section('title', 'My Orders - Sassy Latte')
@section('cs')
<style>
.orders-wrap { padding: 32px 0; }
.orders-card { background: var(--card-bg); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow); }
.orders-head { background: linear-gradient(135deg, #1f6fff, #4dabf7); padding: 24px 28px; color: #fff; }
.orders-head h2 { margin: 0; font-size: 1.4rem; font-weight: 700; }
.orders-head p  { margin: 4px 0 0; opacity: .85; font-size: .9rem; }
.orders-body { padding: 24px 28px; }
.order-row {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    padding: 18px 0; border-bottom: 1px solid var(--line);
}
.order-row:last-child { border-bottom: none; }
.order-id   { font-weight: 700; font-size: 1rem; color: var(--text); }
.order-meta { font-size: .82rem; color: var(--muted); margin-top: 3px; }
.order-amount { font-weight: 700; font-size: 1.05rem; color: var(--primary); }
.status-pill {
    display: inline-block; padding: 4px 12px; border-radius: 50px; font-size: .78rem; font-weight: 600;
}
.status-pill.pending    { background:#fef3c7; color:#92400e; }
.status-pill.processing { background:#dbeafe; color:#1e40af; }
.status-pill.completed  { background:#d1fae5; color:#065f46; }
.status-pill.cancelled  { background:#fee2e2; color:#991b1b; }
.btn-track {
    padding: 7px 18px; border-radius: 50px; background: var(--primary); color: #fff;
    font-size: .82rem; font-weight: 600; text-decoration: none; border: none;
    transition: opacity .2s;
}
.btn-track:hover { opacity: .85; color: #fff; }
.empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
.empty-state i { font-size: 3.5rem; display: block; margin-bottom: 16px; opacity: .35; }
</style>
@endsection
@section('content')
<div class="orders-wrap">
    <div class="container">
        <div class="orders-card">
            <div class="orders-head">
                <h2><i class="bi bi-bag-check me-2"></i>My Orders</h2>
                <p>{{ $orders->total() }} order(s) placed</p>
            </div>
            <div class="orders-body">
                @forelse($orders as $order)
                <div class="order-row">
                    <div>
                        <div class="order-id">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                        <div class="order-meta">
                            {{ $order->created_at->format('M d, Y · h:i A') }} &nbsp;·&nbsp;
                            {{ $order->orderItems->count() }} item(s)
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <span class="status-pill {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        <span class="order-amount">${{ number_format($order->total_amount, 2) }}</span>
                        <a href="{{ route('user.orders.track', $order->id) }}" class="btn-track">
                            <i class="bi bi-eye me-1"></i>Track
                        </a>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="bi bi-bag-x"></i>
                    <p>You haven't placed any orders yet.</p>
                    <a href="{{ url('/home') }}" class="btn-track mt-2 d-inline-block">Start Shopping</a>
                </div>
                @endforelse
            </div>
        </div>
        @if($orders->hasPages())
        <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection
