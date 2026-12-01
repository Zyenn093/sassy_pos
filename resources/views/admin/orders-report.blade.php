<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Report — Sassy Latte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#fff; color:#1a202c; font-size:13px; }

        .rpt-header {
            background:linear-gradient(135deg,#2d3748,#1a202c);
            color:#fff; padding:22px 28px 42px; text-align:center; position:relative;
        }
        .rpt-header::after {
            content:''; position:absolute; bottom:-20px; left:0; right:0;
            height:40px; background:#fff; border-radius:50% 50% 0 0/100% 100% 0 0;
        }
        .rpt-logo { font-size:1.5rem; font-weight:800; margin-bottom:3px; }
        .rpt-sub  { opacity:.75; font-size:.85rem; }

        .rpt-body { padding:20px 20px 12px; }

        .rpt-period {
            display:inline-flex; align-items:center; gap:6px;
            background:#edf2f7; border-radius:8px; padding:6px 14px;
            font-size:.8rem; font-weight:700; color:#4a5568; margin-bottom:20px;
        }

        .rpt-meta {
            display:grid; grid-template-columns:repeat(4,1fr); gap:12px;
            margin-bottom:24px; padding-bottom:20px; border-bottom:2px dashed #e2e8f0;
        }
        .meta-card { background:#f7fafc; border-radius:12px; padding:14px 16px; text-align:center; }
        .meta-card .val { font-size:1.2rem; font-weight:800; color:#2d3748; }
        .meta-card .lbl { font-size:.68rem; text-transform:uppercase; letter-spacing:.06em; color:#718096; margin-top:3px; }

        /* Table — auto layout, no fixed widths */
        .rpt-table { width:100%; border-collapse:collapse; margin-bottom:24px; }
        .rpt-table thead tr { background:#f7fafc; }
        .rpt-table th {
            padding:8px 10px; text-align:left; font-size:.65rem; text-transform:uppercase;
            letter-spacing:.06em; color:#718096; font-weight:700; border-bottom:2px solid #e2e8f0;
            white-space:nowrap;
        }
        .rpt-table td {
            padding:8px 10px; border-bottom:1px solid #f0f4f8; color:#2d3748;
            vertical-align:middle; font-size:.78rem;
        }
        .rpt-table tbody tr:last-child td { border-bottom:none; }
        .rpt-table tbody tr:hover { background:#fafbfc; }

        /* Order number — no break */
        .order-num { font-weight:700; white-space:nowrap; font-size:.78rem; }

        .pill { display:inline-block; padding:3px 9px; border-radius:20px; font-size:.7rem; font-weight:700; white-space:nowrap; }
        .pill.completed  { background:#d1fae5; color:#065f46; }
        .pill.pending    { background:#fef3c7; color:#92400e; }
        .pill.processing { background:#dbeafe; color:#1e40af; }
        .pill.cancelled  { background:#fee2e2; color:#991b1b; }
        .pill.paid       { background:#d1fae5; color:#065f46; }
        .pill.unpaid     { background:#fef3c7; color:#92400e; }

        .rpt-totals {
            background:#f7fafc; border-radius:12px; padding:16px 20px;
            max-width:300px; margin-left:auto; margin-bottom:24px;
        }
        .tot-row { display:flex; justify-content:space-between; padding:6px 0; font-size:.88rem; color:#718096; }
        .tot-row.grand { border-top:2px solid #e2e8f0; margin-top:8px; padding-top:12px; font-size:1rem; font-weight:800; color:#2d3748; }

        .rpt-footer {
            text-align:center; padding:18px 28px; background:#f7fafc;
            border-top:2px dashed #e2e8f0; font-size:.8rem; color:#718096;
        }

        .action-bar { display:flex; gap:10px; justify-content:center; padding:18px 28px 24px; }
        .btn-act {
            padding:10px 22px; border-radius:10px; font-weight:700; border:none;
            cursor:pointer; font-size:.85rem; display:inline-flex; align-items:center; gap:7px; transition:all .2s;
        }
        .btn-act.print { background:linear-gradient(135deg,#2d3748,#1a202c); color:#fff; }
        .btn-act.print:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(45,55,72,.3); }
        .btn-act.close { background:#e2e8f0; color:#2d3748; }

        @media print {
            @page { size:A4 landscape; margin:8mm; }
            body { font-size:11px; }
            .action-bar { display:none !important; }
            .rpt-header { padding:14px 20px 32px; }
            .rpt-logo { font-size:1.1rem; }
            .rpt-header::after { height:16px; bottom:-8px; }
            .rpt-body { padding:16px 16px 10px; }
            .rpt-meta { gap:8px; margin-bottom:14px; padding-bottom:12px; }
            .meta-card { padding:8px 10px; }
            .meta-card .val { font-size:.95rem; }
            .rpt-table th, .rpt-table td { padding:6px 8px; font-size:.7rem; }
            .rpt-totals { padding:10px 14px; }
            .rpt-footer { padding:10px 16px; }
        }
    </style>
</head>
<body>

<div class="rpt-header">
    <div class="rpt-logo">☕ Sassy Latte</div>
    <div class="rpt-sub">Orders Report</div>
</div>

<div class="rpt-body">

    <div class="rpt-period">
        <i class="bi bi-calendar3"></i>
        {{ $periodLabel }} &nbsp;·&nbsp; Generated {{ now()->format('M d, Y H:i') }}
    </div>

    @php
        $totalOrders    = $orders->count();
        $completedCount = $orders->where('status','completed')->count();
        $pendingCount   = $orders->where('status','pending')->count();
        $totalRevenue   = $orders->where('status','completed')->sum('total_amount');
    @endphp

    <div class="rpt-meta">
        <div class="meta-card">
            <div class="val">{{ $totalOrders }}</div>
            <div class="lbl">Orders</div>
        </div>
        <div class="meta-card">
            <div class="val" style="color:#065f46;">${{ number_format($totalRevenue,2) }}</div>
            <div class="lbl">Revenue</div>
        </div>
        <div class="meta-card">
            <div class="val" style="color:#065f46;">{{ $completedCount }}</div>
            <div class="lbl">Completed</div>
        </div>
        <div class="meta-card">
            <div class="val" style="color:#92400e;">{{ $pendingCount }}</div>
            <div class="lbl">Pending</div>
        </div>
    </div>

    <table class="rpt-table">
        <thead>
            <tr>
                <th style="width:28px;">#</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Type</th>
                <th style="max-width:120px;">Items</th>
                <th style="text-align:right;white-space:nowrap;">Amt</th>
                <th>Pay</th>
                <th>Status</th>
                <th style="white-space:nowrap;">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
            @php
                $typeLabels = ['dine_in'=>'Dine In','takeaway'=>'Takeaway','delivery'=>'Delivery'];
                $typeIcons  = ['dine_in'=>'☕','takeaway'=>'🛍️','delivery'=>'🚲'];
                $t = $order->order_type ?? 'dine_in';
                $isPaid = $order->status === 'completed' || $order->payment_status === 'paid';
                $itemsSummary = $order->orderItems->map(fn($it) => ($it->product->name ?? 'Item').' ×'.$it->quantity)->implode(', ');
            @endphp
            <tr>
                <td style="color:#a0aec0;font-size:.72rem;">{{ $i + 1 }}</td>
                <td><span class="order-num">{{ $order->order_number }}</span></td>
                <td style="white-space:nowrap;">{{ Str::limit($order->customer_name ?? ($order->user->name ?? 'Guest'), 14) }}</td>
                <td style="white-space:nowrap;font-size:.75rem;">
                    {{ $typeIcons[$t] ?? '☕' }}
                    @if($t === 'dine_in' && $order->table_number)
                        <span style="color:#a0aec0;font-size:.7rem;"> · {{ $order->table_number }}</span>
                    @endif
                </td>
                <td style="color:#4a5568;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $itemsSummary }}">{{ $itemsSummary }}</td>
                <td style="text-align:right;font-weight:700;white-space:nowrap;">${{ number_format($order->total_amount,2) }}</td>
                <td><span class="pill {{ $isPaid ? 'paid' : 'unpaid' }}">{{ $isPaid ? 'Paid' : 'Unpaid' }}</span></td>
                <td><span class="pill {{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td style="color:#718096;white-space:nowrap;font-size:.72rem;">
                    {{ $order->created_at->format('M d, Y') }}<br>
                    {{ $order->created_at->format('h:i A') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center;padding:32px;color:#a0aec0;">No orders found for this period.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="rpt-totals">
        <div class="tot-row"><span>Total Orders</span><span>{{ $totalOrders }}</span></div>
        <div class="tot-row"><span>Completed</span><span>{{ $completedCount }}</span></div>
        <div class="tot-row"><span>Pending</span><span>{{ $pendingCount }}</span></div>
        <div class="tot-row"><span>Cancelled</span><span>{{ $orders->where('status','cancelled')->count() }}</span></div>
        <div class="tot-row grand"><span>Total Revenue</span><span>${{ number_format($totalRevenue,2) }}</span></div>
    </div>

</div>

<div class="rpt-footer">
    <strong>Sassy Latte</strong> — Orders Report &nbsp;·&nbsp; © {{ date('Y') }} All rights reserved.
</div>

<div class="action-bar">
    <button class="btn-act print" onclick="window.print()">
        <i class="bi bi-printer"></i> Print / Save as PDF
    </button>
    <button class="btn-act close" onclick="window.parent.postMessage('closeReceiptModal','*')">
        <i class="bi bi-x-lg"></i> Close
    </button>
</div>

<script>
    window.onbeforeprint = function() { document.querySelector('.action-bar').style.display = 'none'; };
    window.onafterprint  = function() { document.querySelector('.action-bar').style.display = 'flex'; };
</script>
</body>
</html>
