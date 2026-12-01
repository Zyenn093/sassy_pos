@extends('master')
@section('title', 'Track Order #{{ $order->id }} - Sassy Latte')
@section('cs')
<style>
.track-wrap { padding: 32px 0; }
.track-card { background: var(--card-bg); border-radius: 18px; overflow: hidden; box-shadow: var(--shadow); }
.track-head { background: linear-gradient(135deg, #1f6fff, #4dabf7); padding: 24px 28px; color: #fff; }
.track-head h2 { margin: 0; font-size: 1.3rem; font-weight: 700; }
.track-head p  { margin: 4px 0 0; opacity: .85; font-size: .88rem; }
.track-body { padding: 28px; }

/* Status stepper */
.stepper { display: flex; align-items: flex-start; gap: 0; margin-bottom: 36px; }
.step { flex: 1; display: flex; flex-direction: column; align-items: center; position: relative; }
.step:not(:last-child)::after {
    content: ''; position: absolute; top: 18px; left: 50%; width: 100%; height: 3px;
    background: var(--line); z-index: 0;
}
.step.done:not(:last-child)::after  { background: #22c55e; }
.step.active:not(:last-child)::after { background: linear-gradient(90deg, #22c55e 50%, var(--line) 50%); }
.step-circle {
    width: 38px; height: 38px; border-radius: 50%; border: 3px solid var(--line);
    background: var(--card-bg); display: flex; align-items: center; justify-content: center;
    font-size: 1rem; z-index: 1; position: relative; transition: all .3s;
}
.step.done   .step-circle { background: #22c55e; border-color: #22c55e; color: #fff; }
.step.active .step-circle { background: #1f6fff; border-color: #1f6fff; color: #fff; box-shadow: 0 0 0 5px rgba(31,111,255,.15); }
.step.cancelled .step-circle { background: #ef4444; border-color: #ef4444; color: #fff; }
.step-label { font-size: .75rem; font-weight: 600; margin-top: 8px; color: var(--muted); text-align: center; }
.step.done .step-label, .step.active .step-label { color: var(--text); }

/* Info grid */
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 28px; }
.info-block { background: var(--bg, #f8fafc); border-radius: 12px; padding: 16px 18px; }
.info-block h6 { font-size: .72rem; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 10px; }
.info-block p  { margin: 4px 0; font-size: .9rem; color: var(--text); }

/* Items */
.item-row { display: flex; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid var(--line); }
.item-row:last-child { border-bottom: none; }
.item-img { width: 52px; height: 52px; border-radius: 10px; object-fit: cover; background: var(--line); }
.item-name { font-weight: 600; font-size: .92rem; color: var(--text); }
.item-sub  { font-size: .8rem; color: var(--muted); }
.item-price { margin-left: auto; font-weight: 700; color: var(--primary); white-space: nowrap; }

/* Total */
.total-box { background: var(--bg, #f8fafc); border-radius: 12px; padding: 16px 18px; margin-top: 20px; }
.total-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: .9rem; color: var(--muted); }
.total-row.grand { font-size: 1.1rem; font-weight: 700; color: var(--text); border-top: 2px solid var(--line); margin-top: 8px; padding-top: 12px; }

.status-pill { display:inline-block; padding:4px 12px; border-radius:50px; font-size:.78rem; font-weight:600; }
.status-pill.pending    { background:#fef3c7; color:#92400e; }
.status-pill.processing { background:#dbeafe; color:#1e40af; }
.status-pill.completed  { background:#d1fae5; color:#065f46; }
.status-pill.cancelled  { background:#fee2e2; color:#991b1b; }

@media(max-width:600px) {
    .info-grid { grid-template-columns: 1fr; }
    .stepper { gap: 0; }
    .step-label { font-size: .65rem; }
}
</style>
@endsection
@section('content')
@php
    $steps = ['pending','processing','completed'];
    $isCancelled = $order->status === 'cancelled';
    $currentStep = array_search($order->status, $steps);
@endphp
<div class="track-wrap">
    <div class="container">
        <div class="mb-3">
            <a href="{{ route('user.orders') }}" style="color:var(--primary);font-weight:600;text-decoration:none;font-size:.9rem;">
                <i class="bi bi-arrow-left me-1"></i>Back to My Orders
            </a>
        </div>
        <div class="track-card">
            <div class="track-head">
                <h2><i class="bi bi-geo-alt me-2"></i>Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h2>
                <p>Placed on {{ $order->created_at->format('F d, Y · h:i A') }}</p>
            </div>
            <div class="track-body">

                {{-- Status Stepper --}}
                @if(!$isCancelled)
                <div class="stepper">
                    @foreach($steps as $i => $step)
                    @php
                        $state = $i < $currentStep ? 'done' : ($i == $currentStep ? 'active' : '');
                        $icons = ['bi-clock','bi-gear','bi-check-circle'];
                    @endphp
                    <div class="step {{ $state }}">
                        <div class="step-circle"><i class="bi {{ $icons[$i] }}"></i></div>
                        <div class="step-label">{{ ucfirst($step) }}</div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center mb-4">
                    <span class="status-pill cancelled" style="font-size:.95rem;padding:8px 20px;">
                        <i class="bi bi-x-circle me-1"></i>Order Cancelled
                    </span>
                </div>
                @endif

                {{-- Info Grid --}}
                <div class="info-grid">
                    <div class="info-block">
                        <h6>Order Info</h6>
                        <p><strong>Status:</strong> <span class="status-pill {{ $order->status }}">{{ ucfirst($order->status) }}</span></p>
                        <p><strong>Type:</strong>
                            @php $tl = ['dine_in'=>'☕ Dine In','takeaway'=>'🛍️ Takeaway','delivery'=>'🚲 Delivery']; @endphp
                            {{ $tl[$order->order_type ?? 'dine_in'] ?? 'Dine In' }}
                            @if(($order->order_type ?? '') === 'dine_in' && $order->table_number)
                                — {{ $order->table_number }}
                            @endif
                        </p>
                        <p><strong>Order #:</strong> {{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</p>
                        <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="info-block">
                        <h6>Delivery Info</h6>
                        @if($order->customer_phone)
                        <p><i class="bi bi-telephone me-1"></i>{{ $order->customer_phone }}</p>
                        @endif
                        @if($order->customer_address)
                        <p><i class="bi bi-geo-alt me-1"></i>{{ $order->customer_address }}</p>
                        @endif
                        @if(!$order->customer_phone && !$order->customer_address)
                        <p class="text-muted">No delivery info</p>
                        @endif
                    </div>
                </div>

                {{-- Items --}}
                <h6 style="font-weight:700;margin-bottom:12px;">Items Ordered</h6>
                @foreach($order->orderItems as $item)
                @php
                    $img = $item->product->img ?? null;
                    $imgSrc = $img ? (str_starts_with($img,'http') ? $img : asset('storage/'.$img)) : 'https://via.placeholder.com/52';
                @endphp
                <div class="item-row">
                    <img src="{{ $imgSrc }}" class="item-img" alt="{{ $item->product->name ?? 'Product' }}"
                         onerror="this.src='https://via.placeholder.com/52'">
                    <div>
                        <div class="item-name">{{ $item->product->name ?? 'Product' }}</div>
                        <div class="item-sub">
                            Qty: {{ $item->quantity }} ×
                            @if($item->discount_percent > 0 && $item->original_price && $item->original_price != $item->unit_price)
                                <span style="text-decoration:line-through;color:#9ca3af;">${{ number_format($item->original_price, 2) }}</span>
                                <span style="color:#16a34a;">${{ number_format($item->unit_price, 2) }}</span>
                                <span class="badge bg-danger ms-1" style="font-size:.65rem;">-{{ $item->discount_percent }}%</span>
                            @else
                                ${{ number_format($item->unit_price, 2) }}
                            @endif
                        </div>
                    </div>
                    <div class="item-price">${{ number_format($item->subtotal, 2) }}</div>
                </div>
                @endforeach

                {{-- Total --}}
                @php
                    $savedAmt = $order->orderItems->sum(function($i) {
                        return $i->discount_percent > 0 && $i->original_price
                            ? ($i->original_price - $i->unit_price) * $i->quantity : 0;
                    });
                @endphp
                <div class="total-box">
                    <div class="total-row"><span>Subtotal</span><span>${{ number_format($order->total_amount, 2) }}</span></div>
                    @if($savedAmt > 0)
                    <div class="total-row" style="color:#16a34a;font-weight:600;"><span>🎉 You saved</span><span>-${{ number_format($savedAmt, 2) }}</span></div>
                    @endif
                    <div class="total-row"><span>Delivery</span><span>Free</span></div>
                    <div class="total-row grand"><span>Total</span><span>${{ number_format($order->total_amount, 2) }}</span></div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
