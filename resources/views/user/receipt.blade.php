<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ str_pad($order->id,6,'0',STR_PAD_LEFT) }} — Sassy Latte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f8fafc; min-height:100vh; }

        .receipt-wrap { max-width:640px; margin:32px auto; padding:0 16px 48px; }

        .receipt-container { background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 8px 32px rgba(0,0,0,.1); }

        /* Header */
        .receipt-header { background:linear-gradient(135deg,#2d3748,#1a202c); color:#fff; padding:36px 40px 52px; text-align:center; position:relative; }
        .receipt-header::after { content:''; position:absolute; bottom:-20px; left:0; right:0; height:40px; background:#fff; border-radius:50% 50% 0 0/100% 100% 0 0; }
        .receipt-logo { font-size:1.8rem; font-weight:800; margin-bottom:4px; }
        .receipt-subtitle { opacity:.8; font-size:.9rem; }

        /* Success badge */
        .success-badge { display:inline-flex; align-items:center; gap:6px; background:rgba(34,197,94,.2); border:1px solid rgba(34,197,94,.4); color:#86efac; border-radius:999px; padding:5px 14px; font-size:.8rem; font-weight:700; margin-top:12px; }

        /* Body */
        .receipt-body { padding:36px 40px; }

        /* Info grid */
        .receipt-info { display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:32px; padding-bottom:24px; border-bottom:2px dashed #e2e8f0; }
        .info-block h4 { font-size:.7rem; text-transform:uppercase; letter-spacing:1px; color:#a0aec0; margin-bottom:10px; font-weight:700; }
        .info-block p { margin:5px 0; color:#2d3748; font-size:.9rem; }
        .order-number { font-size:1.4rem; font-weight:800; color:#2d3748; margin-bottom:3px; }
        .order-date { color:#718096; font-size:.85rem; }

        /* Status badge */
        .status-badge { display:inline-block; padding:5px 14px; border-radius:20px; font-size:.78rem; font-weight:700; text-transform:capitalize; }
        .status-badge.completed  { background:#d1fae5; color:#065f46; }
        .status-badge.pending    { background:#fef3c7; color:#92400e; }
        .status-badge.processing { background:#dbeafe; color:#1e40af; }
        .status-badge.cancelled  { background:#fee2e2; color:#991b1b; }

        /* Items table */
        .items-table { width:100%; border-collapse:collapse; margin-bottom:24px; }
        .items-table thead { background:#f7fafc; }
        .items-table th { padding:12px 14px; text-align:left; font-size:.7rem; text-transform:uppercase; letter-spacing:1px; color:#718096; font-weight:700; border-bottom:2px solid #e2e8f0; }
        .items-table td { padding:14px; color:#2d3748; border-bottom:1px solid #f0f0f0; font-size:.9rem; }
        .items-table tbody tr:last-child td { border-bottom:none; }
        .item-name { font-weight:700; }

        /* Totals */
        .totals-section { background:#f7fafc; padding:20px 24px; border-radius:14px; margin-bottom:28px; }
        .total-row { display:flex; justify-content:space-between; padding:9px 0; font-size:.9rem; color:#718096; }
        .total-row.grand { border-top:2px solid #e2e8f0; margin-top:8px; padding-top:14px; font-size:1.15rem; font-weight:800; color:#2d3748; }

        /* Actions */
        .action-buttons { display:flex; gap:10px; justify-content:center; flex-wrap:wrap; }
        .btn-act { padding:12px 24px; border-radius:12px; font-weight:700; border:none; cursor:pointer; font-size:.88rem; display:inline-flex; align-items:center; gap:7px; text-decoration:none; transition:all .2s; }
        .btn-act.print { background:linear-gradient(135deg,#2d3748,#1a202c); color:#fff; }
        .btn-act.print:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(45,55,72,.3); }
        .btn-act.home  { background:#e2e8f0; color:#2d3748; }
        .btn-act.home:hover { background:#cbd5e0; }
        .btn-act.orders { background:linear-gradient(135deg,#16a34a,#22c55e); color:#fff; }
        .btn-act.orders:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(22,163,74,.3); }

        /* Footer */
        .receipt-footer { text-align:center; padding:24px 40px; background:#f7fafc; border-top:2px dashed #e2e8f0; }
        .receipt-footer p { color:#718096; font-size:.85rem; margin:6px 0; }

        @media(max-width:600px) {
            .receipt-info { grid-template-columns:1fr; }
            .receipt-body { padding:24px 20px; }
            .receipt-header { padding:28px 20px 44px; }
        }

        @media print {
            @page { size:A4 portrait; margin:10mm; }
            body { background:#fff; }
            .receipt-wrap { margin:0; padding:0; max-width:100%; }
            .receipt-container { box-shadow:none; border-radius:0; }
            .action-buttons { display:none !important; }
            .receipt-header { padding:18px 24px 36px; }
            .receipt-logo { font-size:1.3rem; }
            .receipt-header::after { height:18px; bottom:-9px; }
            .receipt-body { padding:20px 24px; }
            .items-table th, .items-table td { padding:8px 10px; font-size:.8rem; }
            .totals-section { padding:12px 16px; }
            .receipt-footer { padding:14px 24px; }
        }
    </style>
</head>
<body>
<div class="receipt-wrap">
  <div class="receipt-container">

    <div class="receipt-header">
      <div class="receipt-logo">☕ Sassy Latte</div>
      <div class="receipt-subtitle">Order Receipt</div>
      @if($order->status === 'completed')
      <div><span class="success-badge"><i class="bi bi-check-circle-fill"></i> Payment Successful</span></div>
      @endif
    </div>

    <div class="receipt-body">

      <div class="receipt-info">
        <div class="info-block">
          <h4>Order Details</h4>
          <div class="order-number">#{{ str_pad($order->id,6,'0',STR_PAD_LEFT) }}</div>
          <div class="order-date">{{ $order->created_at->format('F d, Y · h:i A') }}</div>
          <div style="margin-top:10px;">
            @php
              $typeIcons  = ['dine_in'=>'☕','takeaway'=>'🛍️','delivery'=>'🚲'];
              $typeLabels = ['dine_in'=>'Dine In','takeaway'=>'Takeaway','delivery'=>'Delivery'];
              $t = $order->order_type ?? 'dine_in';
            @endphp
            <span style="font-weight:600;font-size:.88rem;">
              {{ $typeIcons[$t] ?? '☕' }} {{ $typeLabels[$t] ?? 'Dine In' }}
              @if($t === 'dine_in' && $order->table_number) — {{ $order->table_number }} @endif
            </span>
          </div>
          <div style="margin-top:8px;">
            <span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
          </div>
        </div>

        <div class="info-block">
          <h4>Customer</h4>
          <p><strong>{{ $order->customer_name ?? $order->user->name ?? 'Guest' }}</strong></p>
          @if($order->customer_email)
            <p><i class="bi bi-envelope" style="color:#a0aec0;margin-right:5px;"></i>{{ $order->customer_email }}</p>
          @endif
          @if($order->customer_phone)
            <p><i class="bi bi-telephone" style="color:#a0aec0;margin-right:5px;"></i>{{ $order->customer_phone }}</p>
          @endif
          @if($order->customer_address)
            <p><i class="bi bi-geo-alt" style="color:#a0aec0;margin-right:5px;"></i>{{ $order->customer_address }}</p>
          @endif
          <p style="margin-top:8px;font-size:.82rem;color:#718096;">
            <i class="bi bi-credit-card" style="margin-right:4px;"></i>
            {{ ucfirst($order->payment_method ?? 'cash') }} ·
            <span style="color:{{ ($order->payment_status === 'paid' || $order->status === 'completed') ? '#16a34a' : '#b45309' }};font-weight:700;">
              {{ ($order->payment_status === 'paid' || $order->status === 'completed') ? 'Paid' : 'Unpaid' }}
            </span>
          </p>
        </div>
      </div>

      <table class="items-table">
        <thead>
          <tr>
            <th>Item</th>
            <th style="text-align:center;">Qty</th>
            <th style="text-align:right;">Price</th>
            <th style="text-align:right;">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->orderItems as $item)
          <tr>
            <td><div class="item-name">{{ $item->product->name ?? 'Product' }}</div></td>
            <td style="text-align:center;">{{ $item->quantity }}</td>
            <td style="text-align:right;">
              @if($item->discount_percent > 0 && $item->original_price && $item->original_price != $item->unit_price)
                <span style="text-decoration:line-through;color:#a0aec0;font-size:.78rem;display:block;">${{ number_format($item->original_price,2) }}</span>
                <span style="color:#16a34a;font-weight:700;">${{ number_format($item->unit_price,2) }}</span>
                <span style="background:#fee2e2;color:#dc2626;border-radius:4px;padding:1px 5px;font-size:.68rem;font-weight:700;">-{{ $item->discount_percent }}%</span>
              @else
                ${{ number_format($item->unit_price,2) }}
              @endif
            </td>
            <td style="text-align:right;font-weight:700;">${{ number_format($item->subtotal,2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      @php
        $saved = $order->orderItems->sum(fn($i) =>
          $i->discount_percent > 0 && $i->original_price
            ? ($i->original_price - $i->unit_price) * $i->quantity : 0);
      @endphp
      <div class="totals-section">
        <div class="total-row"><span>Subtotal</span><span>${{ number_format($order->total_amount,2) }}</span></div>
        @if($saved > 0.005)
        <div class="total-row" style="color:#16a34a;font-weight:600;"><span>🎉 You saved</span><span>-${{ number_format($saved,2) }}</span></div>
        @endif
        <div class="total-row"><span>Delivery</span><span style="color:#16a34a;font-weight:600;">Free</span></div>
        <div class="total-row grand"><span>Total</span><span>${{ number_format($order->total_amount,2) }}</span></div>
      </div>

      <div class="action-buttons">
        <button class="btn-act print" onclick="window.print()">
          <i class="bi bi-printer"></i> Print Receipt
        </button>
        <a href="{{ route('user.orders') }}" class="btn-act orders">
          <i class="bi bi-bag-check"></i> My Orders
        </a>
        <a href="{{ url('/home') }}" class="btn-act home">
          <i class="bi bi-house"></i> Home
        </a>
      </div>

    </div>

    <div class="receipt-footer">
      <p><strong>Thank you for your order!</strong></p>
      <p>We'll notify you when your order is ready.</p>
      <p style="font-size:.75rem;margin-top:8px;">© {{ date('Y') }} Sassy Latte. All rights reserved.</p>
    </div>

  </div>
</div>

<script>
  window.onbeforeprint = function() { document.querySelector('.action-buttons').style.display = 'none'; };
  window.onafterprint  = function() { document.querySelector('.action-buttons').style.display = 'flex'; };
</script>
</body>
</html>
