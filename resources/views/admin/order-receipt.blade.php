@extends('layouts.admin-master')

@section('title', 'Order Receipt #{{ $order->order_number }}')

@section('styles')
<style>
    .receipt-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 70%);
        color: white;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 28px;
        text-align: left;
        position: relative;
        overflow: hidden;
    }
    .receipt-header::after {
        content: '';
        position: absolute;
        right: -40px;
        top: -60px;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(99,102,241,0.35) 0%, rgba(99,102,241,0) 70%);
        pointer-events: none;
    }
    .receipt-header h2 {
        font-size: 1.9rem;
        font-weight: 700;
        margin-bottom: 6px;
        letter-spacing: -0.5px;
    }
    .receipt-header p {
        margin: 0;
        color: rgba(255,255,255,0.7);
        font-size: 0.95rem;
    }
    .receipt-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 24px;
        font-size: 0.95rem;
    }
    .meta-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(255,255,255,0.08);
        padding: 12px 16px;
        border-radius: 14px;
        backdrop-filter: blur(10px);
    }
    .receipt-items {
        background: var(--bg-card);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        margin-bottom: 28px;
    }
    .items-table th {
        background: #f8fafc;
        font-weight: 600;
        color: var(--text-secondary);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        padding: 16px 20px;
    }
    .items-table td {
        padding: 18px 20px;
        border-bottom: 1px solid #eef2f7;
        vertical-align: middle;
    }
    .product-row {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .product-img {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #e5e7eb;
    }
    .totals-section {
        background: #ffffff;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        border: 1px solid #eef2f7;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        font-size: 1rem;
    }
    .total-row.total {
        font-size: 1.4rem;
        font-weight: 700;
        border-top: 2px solid #eef2f7;
        padding-top: 16px;
        margin-top: 16px;
        color: #4f46e5;
    }
    .print-btn {
        background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
        border: none;
        padding: 12px 24px;
        font-weight: 600;
        border-radius: 14px;
        transition: all 0.3s;
    }
    .print-btn:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
        .page-content { padding: 0 !important; box-shadow: none !important; }
    }
    @media (max-width: 768px) {
        .receipt-meta { grid-template-columns: 1fr; }
        .product-row { flex-direction: column; align-items: flex-start; gap: 8px; }
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <!-- Receipt Header -->
    <div class="receipt-header">
        <h2>Order Receipt</h2>
        <p>Order Confirmation & Invoice</p>
        <div class="receipt-meta">
            <div class="meta-item">
                <i class="bi bi-hash" style="font-size: 1.2rem;"></i>
                <div>
                    <strong>#{{ $order->order_number }}</strong>
                    <div>{{ $order->created_at->timezone(config('app.timezone'))->format('M d, Y h:i A') }}</div>
                </div>
            </div>
            <div class="meta-item">
                <i class="bi bi-person" style="font-size: 1.2rem;"></i>
                <div>
                    <strong>{{ $order->user->name ?? 'Walk-in Customer' }}</strong>
                    <div>{{ $order->user->email ?? 'N/A' }}</div>
                    <div>{{ $order->customer_phone ?? 'N/A' }}</div>
                </div>
            </div>
            <div class="meta-item">
                <i class="bi bi-credit-card" style="font-size: 1.2rem;"></i>
                <div>
                    <strong>Payment: {{ $order->status === 'completed' || $order->payment_status === 'paid' ? 'Paid' : ucfirst($order->payment_status ?? 'Unpaid') }}</strong>
                    <div>Status: <span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="receipt-items">
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td>
                        <div class="product-row">
                            <img src="{{ $item->product->img ? asset('storage/' . $item->product->img) : 'https://via.placeholder.com/60?text=No+Image' }}" 
                                 alt="{{ $item->product->name }}" class="product-img" onerror="this.src='https://via.placeholder.com/60?text=No+Image'">
                            <div>
                                <div class="fw-semibold">{{ $item->product->name }}</div>
                                <small class="text-muted">{{ $item->product->description }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="fw-semibold">{{ $item->quantity }}</span></td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td class="fw-semibold">${{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Totals -->
    <div class="row">
        <div class="col-lg-8"></div>
        <div class="col-lg-4">
            <div class="totals-section">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>${{ number_format($order->subtotal ?? 0, 2) }}</span>
                </div>
                @if(isset($order->tax_amount) && $order->tax_amount > 0)
                <div class="total-row">
                    <span>Tax ({{ $order->tax_rate ?? 10 }}%):</span>
                    <span>${{ number_format($order->tax_amount, 2) }}</span>
                </div>
                @endif
                <div class="total-row total">
                    <span>Total Amount:</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    @if(request()->query('popup'))
    <div class="text-end mt-4 no-print">
        <button onclick="window.print()" class="btn print-btn">
            <i class="bi bi-printer me-2"></i>Print Receipt
        </button>
    </div>
    @else
    <div class="text-end mt-4 no-print">
        <button onclick="window.print()" class="btn print-btn">
            <i class="bi bi-printer me-2"></i>Print Receipt
        </button>
        <a href="{{ route('admin.orders') }}" class="btn btn-secondary ms-2">
            <i class="bi bi-arrow-left me-2"></i>Back to Orders
        </a>
    </div>
    @endif
</div>
@endsection

