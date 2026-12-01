<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $order->id }} - Sassy Latte</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: white;
            min-height: 100vh;
            padding: 0;
            margin: 0;
        }

        .receipt-container {
            max-width: 100%;
            width: 100%;
            background: white;
            box-shadow: none;
        }

        .receipt-header {
            background: linear-gradient(135deg, #2d3748, #1a202c);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
        }

        .receipt-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 0;
            right: 0;
            height: 40px;
            background: white;
            border-radius: 50% 50% 0 0 / 100% 100% 0 0;
        }

        .receipt-logo {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .receipt-subtitle {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .receipt-body {
            padding: 40px;
        }

        .receipt-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 2px dashed #e2e8f0;
        }

        .info-block h4 {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a0aec0;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .info-block p {
            margin: 6px 0;
            color: #2d3748;
            font-size: 0.95rem;
        }

        .info-block strong {
            font-weight: 600;
        }

        .order-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .order-date {
            color: #718096;
            font-size: 0.9rem;
        }

        .items-table {
            width: 100%;
            margin-bottom: 30px;
        }

        .items-table thead {
            background: #f7fafc;
        }

        .items-table th {
            padding: 16px;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #718096;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
        }

        .items-table td {
            padding: 16px;
            color: #2d3748;
            border-bottom: 1px solid #f0f0f0;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-name {
            font-weight: 600;
        }

        .item-qty {
            color: #718096;
            font-size: 0.9rem;
        }

        .totals-section {
            background: #f7fafc;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            font-size: 0.95rem;
        }

        .total-row.subtotal {
            color: #718096;
        }

        .total-row.grand-total {
            border-top: 2px solid #e2e8f0;
            margin-top: 12px;
            padding-top: 16px;
            font-size: 1.25rem;
            font-weight: 700;
            color: #2d3748;
        }

        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-badge.completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .receipt-footer {
            text-align: center;
            padding: 30px;
            background: #f7fafc;
            border-top: 2px dashed #e2e8f0;
        }

        .receipt-footer p {
            color: #718096;
            font-size: 0.9rem;
            margin: 8px 0;
        }

        .receipt-footer strong {
            color: #2d3748;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-print, .btn-close {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print {
            background: linear-gradient(135deg, #2d3748, #1a202c);
            color: white;
            
        }

        .btn-print:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(45, 55, 72, 0.3);
        }

        .btn-close {
            background: #e2e8f0;
            color: #2d3748;
        }

        .btn-close:hover {
            background: #cbd5e0;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            html, body {
                height: auto;
                background: white;
                padding: 0;
                margin: 0;
            }

            .receipt-container {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
            }

            .action-buttons {
                display: none !important;
            }

            .receipt-header {
                padding: 18px 24px;
            }

            .receipt-logo {
                font-size: 1.3rem;
                margin-bottom: 4px;
            }

            .receipt-subtitle {
                font-size: 0.8rem;
            }

            .receipt-header::after {
                height: 20px;
                bottom: -10px;
            }

            .receipt-body {
                padding: 20px 24px;
            }

            .receipt-info {
                gap: 16px;
                margin-bottom: 16px;
                padding-bottom: 14px;
            }

            .order-number {
                font-size: 1.1rem;
            }

            .order-date {
                font-size: 0.78rem;
            }

            .info-block p {
                font-size: 0.8rem;
                margin: 3px 0;
            }

            .items-table th,
            .items-table td {
                padding: 8px 10px;
                font-size: 0.8rem;
            }

            .totals-section {
                padding: 14px 16px;
                margin-bottom: 14px;
                border-radius: 8px;
            }

            .total-row {
                padding: 6px 0;
                font-size: 0.82rem;
            }

            .total-row.grand-total {
                font-size: 1rem;
                padding-top: 10px;
                margin-top: 6px;
            }

            .receipt-footer {
                padding: 14px 24px;
            }

            .receipt-footer p {
                font-size: 0.78rem;
                margin: 4px 0;
            }

            .status-badge {
                padding: 4px 10px;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 768px) {
            .receipt-info {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .receipt-body {
                padding: 24px;
            }

            .items-table {
                font-size: 0.85rem;
            }

            .items-table th,
            .items-table td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Header -->
        <div class="receipt-header">
            <div class="receipt-logo">Sassy Latte</div>
            <div class="receipt-subtitle">Order Receipt</div>
        </div>

        <!-- Body -->
        <div class="receipt-body">
            <!-- Order Info -->
            <div class="receipt-info">
                <div class="info-block">
                    <h4>Order Details</h4>
                    <div class="order-number">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</div>
                    <div class="order-date">{{ $order->created_at->timezone(config('app.timezone'))->format('F d, Y - h:i A') }}</div>
                    <div class="mt-2">
                        @php
                            $typeIcons  = ['dine_in'=>'☕','takeaway'=>'🛍️','delivery'=>'🚲'];
                            $typeLabels = ['dine_in'=>'Dine In','takeaway'=>'Takeaway','delivery'=>'Delivery'];
                            $t = $order->order_type ?? 'dine_in';
                        @endphp
                        <span style="font-weight:600;font-size:.9rem;">
                            {{ $typeIcons[$t] ?? '☕' }} {{ $typeLabels[$t] ?? 'Dine In' }}
                            @if($t === 'dine_in' && $order->table_number)
                                — {{ $order->table_number }}
                            @endif
                        </span>
                    </div>
                    <div class="mt-2">
                        <span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </div>
                </div>

                <div class="info-block">
                    <h4>Customer Information</h4>
                    <p><strong>{{ $order->customer_name ?? $order->user->name ?? 'Guest' }}</strong></p>
                    @if($order->customer_email)
                        <p><i class="bi bi-envelope me-2"></i>{{ $order->customer_email }}</p>
                    @endif
                    @if($order->customer_phone)
                        <p><i class="bi bi-telephone me-2"></i>{{ $order->customer_phone }}</p>
                    @endif
                    @if($order->table_number)
                        <p><i class="bi bi-grid-3x3-gap me-2"></i>{{ $order->table_number }}</p>
                    @endif
                    @if($order->customer_address)
                        <p><i class="bi bi-geo-alt me-2"></i>{{ $order->customer_address }}</p>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Price</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr>
                        <td>
                            <div class="item-name">{{ $item->product->name ?? 'Product' }}</div>
                            @if($item->product->description ?? false)
                                <div class="item-qty">{{ Str::limit($item->product->description, 50) }}</div>
                            @endif
                        </td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">
                            @if($item->discount_percent > 0 && $item->original_price && $item->original_price != $item->unit_price)
                                <span style="text-decoration:line-through;color:#a0aec0;font-size:.82rem;display:block;">${{ number_format($item->original_price, 2) }}</span>
                                <span style="color:#16a34a;font-weight:600;">${{ number_format($item->unit_price, 2) }}</span>
                                <span style="background:#fee2e2;color:#dc2626;border-radius:4px;padding:1px 5px;font-size:.72rem;font-weight:700;margin-left:2px;">-{{ $item->discount_percent }}%</span>
                            @else
                                ${{ number_format($item->unit_price, 2) }}
                            @endif
                        </td>
                        <td style="text-align: right;"><strong>${{ number_format($item->subtotal, 2) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Totals -->
            <div class="totals-section">
                @php
                    $totalSaved = $order->orderItems->sum(function($item) {
                        return $item->discount_percent > 0 && $item->original_price
                            ? ($item->original_price - $item->unit_price) * $item->quantity
                            : 0;
                    });
                @endphp
                <div class="total-row subtotal">
                    <span>Subtotal</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
                @if($totalSaved > 0)
                <div class="total-row" style="color:#16a34a;font-weight:600;">
                    <span>🎉 You saved</span>
                    <span>-${{ number_format($totalSaved, 2) }}</span>
                </div>
                @endif
                <div class="total-row grand-total">
                    <span>Total</span>
                    <span>${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button class="btn-print" onclick="window.print()">
                    <i class="bi bi-printer"></i>
                    Print Receipt
                </button>
                <button class="btn-close" onclick="window.parent.postMessage('closeReceiptModal', '*')">
                Close
                </button>
            </div>
        </div>

        <!-- Footer -->
        <div class="receipt-footer">
            <p><strong>Thank you for your order!</strong></p>
            <p>For any questions, please contact us at support@sassylatte.com</p>
            <p class="mt-3" style="font-size: 0.8rem;">© {{ date('Y') }} Sassy Latte. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Hide buttons when printing
        window.onbeforeprint = function() {
            document.querySelector('.action-buttons').style.display = 'none';
        };
        
        window.onafterprint = function() {
            document.querySelector('.action-buttons').style.display = 'flex';
        };
    </script>
</body>
</html>
