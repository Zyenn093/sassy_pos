@extends('layouts.admin-master')

@section('title', 'Orders - Sassy Latte Admin')

@section('styles')
<style>
.orders-stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 20px; }
.orders-filter-bar { display: flex; gap: 6px; background: var(--bg-card); border: 1.5px solid var(--border); border-radius: 12px; padding: 4px; flex-wrap: wrap; }
.orders-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
@media(max-width:768px) {
    .orders-stats-grid { grid-template-columns: repeat(2,1fr); }
    .orders-filter-bar a { padding: 6px 10px; font-size: .72rem; }
    .orders-table-wrap table { min-width: 600px; }
    .page-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    .orders-filter-bar { width: 100%; }
}
@media(max-width:480px) {
    .orders-stats-grid { grid-template-columns: repeat(2,1fr); gap: 8px; }
}
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
    <div>
        <h4 data-i18n="orders">Orders</h4>
        <p data-i18n="{{ session('admin_role') === 'admin' ? 'manage_orders' : 'view_update_orders' }}">{{ session('admin_role') === 'admin' ? 'Manage customer orders' : 'View and update order status' }}</p>
    </div>
    {{-- Period filter --}}
    @php $rp = session('admin_role') === 'staff' ? 'staff' : 'admin'; @endphp
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div class="orders-filter-bar">
            @foreach(['all'=>'All','today'=>'Today','week'=>'This Week','month'=>'This Month'] as $key=>$label)
            <a href="{{ route($rp.'.orders', ['period'=>$key]) }}"
               style="padding:7px 16px;border-radius:9px;font-size:.78rem;font-weight:700;text-decoration:none;transition:all .2s;
                      {{ $period===$key ? 'background:#16a34a;color:#fff;' : 'color:var(--text-muted);' }}"
               data-i18n="period_{{ $key }}">
                {{ $label }}
            </a>
            @endforeach
        </div>
        <button onclick="document.getElementById('exportModal').style.display='flex'"
                style="display:inline-flex;align-items:center;gap:7px;padding:8px 16px;border-radius:10px;border:none;
                       background:#16a34a;color:#fff;font-weight:700;font-size:.82rem;cursor:pointer;white-space:nowrap;">
            <i class="bi bi-file-earmark-bar-graph"></i> Report
        </button>
    </div>
</div>

{{-- Mini stats --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;" class="orders-stats-grid">
    @php
        $statCards = [
            ['label'=>'Orders','value'=>$stats['total'],'icon'=>'bi-receipt','color'=>'#6366f1','i18n'=>'orders'],
            ['label'=>'Revenue','value'=>'$'.number_format($stats['revenue'],2),'icon'=>'bi-cash-stack','color'=>'#16a34a','i18n'=>'revenue'],
            ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'bi-hourglass-split','color'=>'#f59e0b','i18n'=>'pending'],
            ['label'=>'Completed','value'=>$stats['completed'],'icon'=>'bi-check-circle-fill','color'=>'#10b981','i18n'=>'completed'],
        ];
    @endphp
    @foreach($statCards as $sc)
    <div style="background:var(--bg-card);border:1.5px solid var(--border);border-radius:14px;padding:14px 18px;display:flex;align-items:center;gap:12px;">
        <div style="width:40px;height:40px;border-radius:10px;background:{{ $sc['color'] }}1a;display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:{{ $sc['color'] }};flex-shrink:0;">
            <i class="bi {{ $sc['icon'] }}"></i>
        </div>
        <div>
            <div style="font-size:1.15rem;font-weight:800;color:var(--text-primary);">{{ $sc['value'] }}</div>
            <div style="font-size:.72rem;color:var(--text-muted);font-weight:600;" data-i18n="{{ $sc['i18n'] }}">{{ $sc['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<!-- Orders Table -->
<div class="data-table">
    <div class="table-header">
        <h5><i class="bi bi-receipt me-2"></i>
            <span data-i18n="period_{{ $period ?? 'all' }}_orders">{{ ['all'=>'All Orders','today'=>"Today's Orders",'week'=>'This Week','month'=>'This Month'][$period] ?? 'All Orders' }}</span>
        </h5>
    </div>
    <div class="orders-table-wrap">
    <table>
        <thead>
            <tr>
                <th data-i18n="order_num">Order #</th>
                <th data-i18n="customer">Customer</th>
                <th data-i18n="amount">Amount</th>
                <th data-i18n="type">Type</th>
                <th data-i18n="status">Status</th>
                <th data-i18n="date">Date</th>
                <th data-i18n="actions">Actions</th>
                <th data-i18n="receipt">Receipt</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                <td>{{ $order->customer_name ?? ($order->user ? $order->user->name : 'Guest') }}</td>
                <td>
                    @php
                        $originalTotal = $order->orderItems->sum(function($item) {
                            return ($item->original_price ?? $item->price) * $item->quantity;
                        });
                        $saved = $originalTotal - $order->total_amount;
                    @endphp
                    <strong>${{ number_format($order->total_amount, 2) }}</strong>
                    @if($saved > 0.01)
                        <br>
                        <small style="text-decoration:line-through;color:var(--text-muted);">${{ number_format($originalTotal, 2) }}</small>
                        <small style="color:#16a34a;font-weight:600;"> -${{ number_format($saved, 2) }}</small>
                    @endif
                </td>
                <td>
                    @php
                        $typeIcons = ['dine_in'=>'bi-cup-hot-fill','takeaway'=>'bi-bag-fill','delivery'=>'bi-bicycle'];
                        $typeColors = ['dine_in'=>'#1f6fff','takeaway'=>'#f59e0b','delivery'=>'#10b981'];
                        $typeLabels = ['dine_in'=>'Dine In','takeaway'=>'Takeaway','delivery'=>'Delivery'];
                        $typeI18n   = ['dine_in'=>'dine_in','takeaway'=>'takeaway','delivery'=>'delivery'];
                        $t = $order->order_type ?? 'dine_in';
                    @endphp
                    <span style="display:inline-flex;align-items:center;gap:5px;font-size:.82rem;font-weight:600;color:{{ $typeColors[$t] ?? '#6b7280' }};">
                        <i class="bi {{ $typeIcons[$t] ?? 'bi-cup-hot-fill' }}"></i>
                        <span data-i18n="{{ $typeI18n[$t] ?? 'dine_in' }}">{{ $typeLabels[$t] ?? 'Dine In' }}</span>
                        @if($t === 'dine_in' && $order->table_number)
                            <span style="color:var(--text-muted);font-weight:400;">· {{ $order->table_number }}</span>
                        @endif
                    </span>
                </td>
                <td>
                    <form action="{{ route($rp.'.orders.update', $order->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="width: auto;">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }} data-i18n="pending">Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }} data-i18n="processing">Processing</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }} data-i18n="completed">Completed</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }} data-i18n="cancelled">Cancelled</option>
                        </select>
                    </form>
                </td>
                <td>{{ $order->created_at->format('M d, Y') }}</td>
                <td>
                    @if($order->status === 'pending')
                    <button class="btn btn-sm btn-warning" style="font-weight:700;"
                            onclick="openOrderQr({{ $order->id }}, '{{ number_format($order->total_amount, 2) }}', '{{ $order->order_number }}')">
                        <i class="bi bi-qr-code-scan"></i> Pay
                    </button>
                    @endif
                </td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="showReceipt({{ $order->id }})">
                        <i class="bi bi-receipt"></i> <span data-i18n="receipt">Receipt</span>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-5">
                    <i class="bi bi-receipt" style="font-size: 3rem; color: #9ca3af; margin-bottom: 10px; display: block;"></i>
                    <p class="text-muted mb-0" data-i18n="no_orders">No orders found</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>{{-- .orders-table-wrap --}}
</div>

<!-- Pagination -->
@if(method_exists($orders, 'links'))
<div class="d-flex justify-content-center mt-4">
    {{ $orders->links() }}
</div>
@endif

<!-- Export Report Modal -->
<div id="exportModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9998;align-items:center;justify-content:center;">
  <div style="background:var(--bg-card,#fff);border-radius:18px;width:92%;max-width:400px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.25);">
    <div style="background:linear-gradient(135deg,#2d3748,#1a202c);padding:18px 22px;display:flex;align-items:center;justify-content:space-between;">
      <div>
        <h5 style="color:#fff;margin:0;font-weight:800;font-size:1rem;"><i class="bi bi-file-earmark-bar-graph me-2"></i>Orders Report</h5>
        <p style="color:rgba(255,255,255,.75);font-size:.78rem;margin:3px 0 0;">Preview &amp; print as PDF</p>
      </div>
      <button onclick="document.getElementById('exportModal').style.display='none'"
              style="background:rgba(255,255,255,.15);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:.9rem;">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>
    <div style="padding:22px;">

      {{-- Quick period dropdown --}}
      <label style="font-size:.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.05em;display:block;margin-bottom:8px;">Filter Period</label>
      <select id="reportPeriodSelect"
              style="width:100%;padding:10px 12px;border-radius:10px;border:1.5px solid var(--border,#e5e7eb);
                     font-size:.88rem;font-weight:600;background:var(--bg-card,#fff);color:var(--text-primary,#111);margin-bottom:16px;cursor:pointer;">
        <option value="today">Today</option>
        <option value="week">This Week</option>
        <option value="month" selected>This Month</option>
        <option value="year">This Year</option>
        <option value="all">All Time</option>
        <option value="custom">Custom Range...</option>
      </select>

      {{-- Custom date range (hidden by default) --}}
      <div id="reportCustomRange" style="display:none;margin-bottom:16px;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
          <div>
            <label style="font-size:.72rem;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px;">From</label>
            <input type="date" id="reportDateFrom"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1.5px solid var(--border,#e5e7eb);font-size:.83rem;background:var(--bg-card,#fff);color:var(--text-primary,#111);">
          </div>
          <div>
            <label style="font-size:.72rem;color:var(--text-muted);font-weight:600;display:block;margin-bottom:4px;">To</label>
            <input type="date" id="reportDateTo"
                   style="width:100%;padding:8px 10px;border-radius:8px;border:1.5px solid var(--border,#e5e7eb);font-size:.83rem;background:var(--bg-card,#fff);color:var(--text-primary,#111);">
          </div>
        </div>
      </div>

      <button onclick="openReport()"
              style="width:100%;padding:12px;border-radius:11px;border:none;background:linear-gradient(135deg,#2d3748,#1a202c);
                     color:#fff;font-weight:700;font-size:.88rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
        <i class="bi bi-eye"></i> Preview Report
      </button>
      <p style="text-align:center;font-size:.75rem;color:var(--text-muted);margin-top:10px;">
        <i class="bi bi-info-circle me-1"></i>Use Print → Save as PDF in the preview
      </p>
    </div>
  </div>
</div>

<!-- Pay QR Modal -->
<!-- Pay QR Modal -->
<div id="orderCurrencyOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:10000;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;width:92%;max-width:320px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.3);">
    <div style="background:linear-gradient(135deg,#0a3d1f,#16a34a);padding:18px 20px;text-align:center;position:relative;">
      <button onclick="document.getElementById('orderCurrencyOverlay').style.display='none'" style="position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:.9rem;"><i class="bi bi-x-lg"></i></button>
      <h5 style="color:#fff;margin:0;font-weight:800;"><i class="bi bi-qr-code-scan me-2"></i>Choose Currency</h5>
      <p style="color:rgba(255,255,255,.75);font-size:.78rem;margin:4px 0 0;">Select payment currency for QR</p>
    </div>
    <div style="padding:20px;display:flex;flex-direction:column;gap:12px;">
      <button onclick="_oqPickCurrency('USD')"
              style="display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:14px;border:2px solid #d1fae5;background:#f0fdf4;cursor:pointer;text-align:left;"
              onmouseover="this.style.borderColor='#16a34a';this.style.background='#dcfce7'"
              onmouseout="this.style.borderColor='#d1fae5';this.style.background='#f0fdf4'">
        <span style="font-size:1.8rem;">🇺🇸</span>
        <div><div style="font-weight:800;font-size:.95rem;color:#1a202c;">USD</div><div style="font-size:.78rem;color:#718096;">US Dollar</div></div>
        <span style="margin-left:auto;font-weight:700;color:#16a34a;font-size:.85rem;">$ Dollar</span>
      </button>
      <button onclick="_oqPickCurrency('KHR')"
              style="display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:14px;border:2px solid #fde68a;background:#fffbeb;cursor:pointer;text-align:left;"
              onmouseover="this.style.borderColor='#f59e0b';this.style.background='#fef3c7'"
              onmouseout="this.style.borderColor='#fde68a';this.style.background='#fffbeb'">
        <span style="font-size:1.8rem;">🇰🇭</span>
        <div><div style="font-weight:800;font-size:.95rem;color:#1a202c;">KHR</div><div style="font-size:.78rem;color:#718096;">Khmer Riel</div></div>
        <span style="margin-left:auto;font-weight:700;color:#b45309;font-size:.85rem;">៛ Riel</span>
      </button>
    </div>
  </div>
</div>

<div id="orderQrOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;width:92%;max-width:360px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.3);">
    <div style="background:linear-gradient(135deg,#0a3d1f,#16a34a);padding:18px 20px;text-align:center;position:relative;">
      <button onclick="closeOrderQr()" style="position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:.9rem;"><i class="bi bi-x-lg"></i></button>
      <h5 style="color:#fff;margin:0;font-weight:800;"><i class="bi bi-qr-code-scan me-2"></i>Scan to Pay</h5>
    </div>
    <div style="padding:20px;text-align:center;">
      <div style="display:inline-block;padding:10px;background:#fff;border-radius:12px;border:2px solid #d1fae5;margin-bottom:14px;">
        <img id="orderQrImg" src="" width="220" height="320" style="display:block;border-radius:8px;" alt="QR Code">
      </div>
      <div style="background:#f0fdf4;border-radius:10px;padding:10px 14px;margin-bottom:12px;text-align:left;font-size:.83rem;">
        <div style="display:flex;justify-content:space-between;"><span>Order</span><strong id="orderQrRef" style="color:#374151;"></strong></div>
        <div style="display:flex;justify-content:space-between;margin-top:4px;"><span>Total</span><strong id="orderQrTotal" style="color:#16a34a;"></strong></div>
      </div>
      {{-- Countdown --}}
      <div id="orderQrCountdownWrap" style="display:none;margin-bottom:10px;">
        <div style="display:flex;align-items:center;justify-content:center;gap:8px;font-size:.82rem;color:#6b7280;">
          <i class="bi bi-clock"></i><span>Expires in</span>
          <span id="orderQrCountdown" style="font-weight:700;font-size:.95rem;color:#b45309;min-width:36px;">2:00</span>
        </div>
        <div style="height:4px;background:#e5e7eb;border-radius:4px;margin-top:6px;overflow:hidden;">
          <div id="orderQrCountdownBar" style="height:100%;width:100%;background:#16a34a;border-radius:4px;transition:width .9s linear;"></div>
        </div>
      </div>
      <div id="orderQrStatusBadge" style="padding:8px 14px;border-radius:8px;font-size:.83rem;font-weight:600;margin-bottom:10px;background:#fef3c7;color:#b45309;">
        <span id="orderQrStatus">Generating QR...</span>
      </div>
    </div>
  </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #2d3748, #1a202c); color: white; border: none; padding: 20px 30px;">
                <h5 class="modal-title" style="font-size: 1.25rem;"><i class="bi bi-receipt me-2"></i><span data-i18n="order_receipt">Order Receipt</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="font-size: 1.5rem;"></button>
            </div>
            <div class="modal-body p-0" style="background: #f8fafc;">
                <iframe id="receiptFrame" style="width: 100%; height: calc(100vh - 70px); border: none;"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let receiptModal;

document.addEventListener('DOMContentLoaded', function() {
    receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));
});

function showReceipt(orderId) {
    const iframe = document.getElementById('receiptFrame');
    @if(session('admin_role') === 'staff')
    iframe.src = '/staff/orders/' + orderId + '/receipt';
    @else
    iframe.src = '/admin/orders/' + orderId + '/receipt';
    @endif
    receiptModal.show();
}

// Clear iframe when modal is closed
document.getElementById('receiptModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('receiptFrame').src = '';
});

// Ensure modal is closed when page loads (fixes back button issue)
window.addEventListener('pageshow', function(event) {
    if (event.persisted || performance.getEntriesByType("navigation")[0].type === 'back_forward') {
        const modalElement = document.getElementById('receiptModal');
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) {
            modalInstance.hide();
        }
        document.getElementById('receiptFrame').src = '';
        // Remove modal backdrop if it exists
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }
});

// Listen for close message from iframe
window.addEventListener('message', function(event) {
    if (event.data === 'closeReceiptModal') {
        receiptModal.hide();
    }
});

// ── Export modal ────────────────────────────────────────────────────────────
document.getElementById('exportModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});

document.getElementById('reportPeriodSelect').addEventListener('change', function() {
    document.getElementById('reportCustomRange').style.display = this.value === 'custom' ? 'block' : 'none';
});

function openReport() {
    const period = document.getElementById('reportPeriodSelect').value;
    @if(session('admin_role') === 'staff')
    const rp = 'staff';
    @else
    const rp = 'admin';
    @endif
    let url = `/${rp}/orders/report?period=${period}`;
    if (period === 'custom') {
        const from = document.getElementById('reportDateFrom').value;
        const to   = document.getElementById('reportDateTo').value;
        if (!from || !to) { alert('Please select both From and To dates.'); return; }
        url += `&date_from=${from}&date_to=${to}`;
    }
    document.getElementById('exportModal').style.display = 'none';
    document.getElementById('receiptFrame').src = url;
    receiptModal.show();
}

// ── Order Pay QR ────────────────────────────────────────────────────────────
var _oqPollInterval = null, _oqCountdownInterval = null;
var _oqPaymentId = null, _oqOrderId = null;
var _oqTotalSecs = 120;
var _oqPendingArgs = null;

function openOrderQr(orderId, amount, orderNumber) {
  _oqPendingArgs = { orderId: orderId, amount: amount, orderNumber: orderNumber };
  document.getElementById('orderCurrencyOverlay').style.display = 'flex';
}

function _oqPickCurrency(currency) {
  document.getElementById('orderCurrencyOverlay').style.display = 'none';
  if (!_oqPendingArgs) return;
  var orderId = _oqPendingArgs.orderId, amount = _oqPendingArgs.amount, orderNumber = _oqPendingArgs.orderNumber;
  _oqPendingArgs = null;
  var KHR_RATE = 4100;
  var baseAmount = parseFloat(amount);
  var qrAmount = currency === 'KHR' ? Math.round(baseAmount * KHR_RATE) : baseAmount;
  var symbol = currency === 'KHR' ? '៛' : '\$';
  var displayAmt = currency === 'KHR' ? symbol + qrAmount.toLocaleString() + ' KHR' : symbol + baseAmount.toFixed(2) + ' USD';
  _oqOrderId = orderId;
  document.getElementById('orderQrRef').textContent = orderNumber;
  document.getElementById('orderQrTotal').textContent = displayAmt;
  document.getElementById('orderQrImg').src = '';
  document.getElementById('orderQrCountdownWrap').style.display = 'none';
  _setOqStatus('waiting', 'Generating QR...');
  document.getElementById('orderQrOverlay').style.display = 'flex';
  fetch('/cart/khqr/generate', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({ pos_amount: qrAmount, pos_ref: orderNumber, currency: currency })
  })
  .then(function(r){ return r.json(); })
  .then(function(data) {
    if (!data.success) { _setOqStatus('error', 'Failed: ' + (data.message || 'error')); return; }
    _oqPaymentId = data.payment_id;
    document.getElementById('orderQrImg').src = 'data:image/png;base64,' + data.qr_svg;
    _setOqStatus('waiting', 'Waiting for payment...');
    _startOqCountdown();
    if (_oqPollInterval) clearInterval(_oqPollInterval);
    _oqPollInterval = setInterval(_pollOq, 3000);
  })
  .catch(function(){ _setOqStatus('error', 'Network error'); });
}

function _pollOq() {
  if (!_oqPaymentId) return;
  fetch('{{ route("khqr.check-by-id") }}', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({ payment_id: _oqPaymentId })
  })
  .then(r => r.json())
  .then(data => {
    if (data.paid) {
      clearInterval(_oqPollInterval); _oqPollInterval = null;
      if (_oqCountdownInterval) { clearInterval(_oqCountdownInterval); _oqCountdownInterval = null; }
      _setOqStatus('success', '✅ Payment received!');
      // Update order status to completed
      setTimeout(() => _markOrderCompleted(), 1200);
    }
  })
  .catch(() => {});
}

function _markOrderCompleted() {
  @if(session('admin_role') === 'staff')
  const rp = 'staff';
  @else
  const rp = 'admin';
  @endif
  const form = new FormData();
  form.append('_token', '{{ csrf_token() }}');
  form.append('_method', 'PUT');
  form.append('status', 'completed');
  fetch(`/${rp}/orders/${_oqOrderId}`, { method: 'POST', body: form })
    .then(() => { closeOrderQr(); location.reload(); })
    .catch(() => { closeOrderQr(); location.reload(); });
}

function _startOqCountdown() {
  var remaining = _oqTotalSecs;
  document.getElementById('orderQrCountdownWrap').style.display = 'block';
  _updateOqCountdown(remaining);
  if (_oqCountdownInterval) clearInterval(_oqCountdownInterval);
  _oqCountdownInterval = setInterval(function() {
    remaining--;
    _updateOqCountdown(remaining);
    if (remaining <= 0) {
      clearInterval(_oqCountdownInterval); _oqCountdownInterval = null;
      if (_oqPollInterval) { clearInterval(_oqPollInterval); _oqPollInterval = null; }
      _setOqStatus('error', '⏰ QR expired — order remains pending');
      document.getElementById('orderQrCountdownBar').style.width = '0%';
      setTimeout(closeOrderQr, 2000);
    }
  }, 1000);
}

function _updateOqCountdown(remaining) {
  var m = Math.floor(remaining / 60), s = remaining % 60;
  document.getElementById('orderQrCountdown').textContent = m + ':' + (s < 10 ? '0' : '') + s;
  var pct = (remaining / _oqTotalSecs) * 100;
  var bar = document.getElementById('orderQrCountdownBar');
  bar.style.width = pct + '%';
  bar.style.background = pct > 50 ? '#16a34a' : pct > 20 ? '#f59e0b' : '#ef4444';
}

function _setOqStatus(type, msg) {
  document.getElementById('orderQrStatus').textContent = msg;
  const colors = { waiting: ['#fef3c7','#b45309'], success: ['#dcfce7','#16a34a'], error: ['#fee2e2','#dc2626'] };
  const [bg, color] = colors[type] || colors.waiting;
  document.getElementById('orderQrStatusBadge').style.background = bg;
  document.getElementById('orderQrStatusBadge').style.color = color;
}

function closeOrderQr() {
  document.getElementById('orderQrOverlay').style.display = 'none';
  if (_oqPollInterval) { clearInterval(_oqPollInterval); _oqPollInterval = null; }
  if (_oqCountdownInterval) { clearInterval(_oqCountdownInterval); _oqCountdownInterval = null; }
  document.getElementById('orderQrCountdownWrap').style.display = 'none';
  _oqPaymentId = null; _oqOrderId = null;
}
</script>
@endsection
