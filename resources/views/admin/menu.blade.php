@extends('layouts.admin-master')
@section('title', 'Menu - Sassy Latte')
@section('styles')
<style>
.pos-wrap{display:flex;height:calc(100vh - 64px);margin:-28px;overflow:hidden;background:#f0faf5;}
[data-theme="dark"] .pos-wrap{background:#0a1f12;}
.pos-left{flex:1;display:flex;flex-direction:column;min-width:0;overflow:hidden;}
.pos-topbar{display:flex;align-items:center;gap:12px;padding:16px 20px 0;flex-shrink:0;}
.pos-search{flex:1;max-width:380px;padding:10px 16px;border:1.5px solid #d1fae5;border-radius:999px;background:#fff;font-size:.88rem;outline:none;color:#1c1917;}
[data-theme="dark"] .pos-search{background:#122b1a;border-color:#1e4028;color:#e2f5e8;}
.pos-search:focus{border-color:#16a34a;}
.pos-date{font-size:.8rem;color:#9ca3af;margin-left:auto;}
.pos-cats{display:flex;gap:8px;overflow-x:auto;flex-shrink:0;padding:12px 20px;border-bottom:1.5px solid #d1fae5;}
[data-theme="dark"] .pos-cats{border-bottom-color:#1e4028;}
.pos-cats::-webkit-scrollbar{height:3px;}
.pos-cat{padding:7px 18px;border-radius:999px;border:1.5px solid #d1fae5;background:#fff;cursor:pointer;font-size:.78rem;font-weight:600;color:#6b7280;white-space:nowrap;transition:all .2s;}
[data-theme="dark"] .pos-cat{background:#122b1a;border-color:#1e4028;color:#7db891;}
.pos-cat:hover,.pos-cat.active{border-color:#16a34a;color:#fff;background:#16a34a;}
.pos-grid-wrap{flex:1;overflow-y:auto;padding:16px 20px;}
.pos-grid-wrap::-webkit-scrollbar{width:4px;}
.pos-grid-wrap::-webkit-scrollbar-thumb{background:#1e4028;border-radius:99px;}
.pos-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;}
</style><style>
.pos-card{background:#fff;border:1.5px solid #e7f5ee;border-radius:16px;overflow:hidden;cursor:pointer;transition:all .2s;position:relative;display:flex;flex-direction:column;box-shadow:0 2px 8px rgba(0,0,0,.06);}
[data-theme="dark"] .pos-card{background:#122b1a;border-color:#1e4028;}
.pos-card.on-sale{border-color:#fca5a5;background:#fffbfb;}
[data-theme="dark"] .pos-card.on-sale{border-color:#7f1d1d;background:#1f1010;}
.pos-card.on-sale:hover{border-color:#ef4444;box-shadow:0 8px 24px rgba(239,68,68,.18);}
.pos-disc-badge{position:absolute;top:10px;left:50%;transform:translateX(-50%);background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;font-size:.68rem;font-weight:800;padding:3px 10px;border-radius:999px;white-space:nowrap;box-shadow:0 2px 8px rgba(220,38,38,.4);z-index:3;}
.pos-card:hover{border-color:#16a34a;box-shadow:0 8px 24px rgba(22,163,74,.2);transform:translateY(-3px);}
.pos-card-img{width:100%;height:160px;object-fit:cover;display:block;background:#f0faf5;}
.pos-card-cat-badge{position:absolute;top:10px;left:10px;background:rgba(10,31,18,.8);backdrop-filter:blur(6px);color:#7db891;font-size:.68rem;font-weight:700;padding:3px 9px;border-radius:999px;}
.pos-card-stock-badge{position:absolute;top:10px;right:10px;background:rgba(187,247,208,.92);color:#15803d;font-size:.68rem;font-weight:700;padding:3px 9px;border-radius:999px;}
.pos-card-stock-badge.out{background:rgba(254,226,226,.92);color:#dc2626;}
.pos-card-body{padding:12px 14px 14px;display:flex;flex-direction:column;gap:5px;}
.pos-card-name{font-weight:800;font-size:.92rem;color:#1c1917;line-height:1.3;}
[data-theme="dark"] .pos-card-name{color:#e2f5e8;}
.pos-card-desc{font-size:.75rem;color:#9ca3af;line-height:1.4;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;}
.pos-card-footer{display:flex;align-items:center;justify-content:space-between;margin-top:6px;gap:8px;}
.pos-card-price-wrap{flex:1;min-width:0;}
.pos-card-orig{font-size:.75rem;text-decoration:line-through;color:#9ca3af;line-height:1;}
.pos-card-price{font-weight:900;font-size:1.05rem;color:#1c1917;line-height:1.2;}
[data-theme="dark"] .pos-card-price{color:#e2f5e8;}
.pos-card.on-sale .pos-card-price{color:#16a34a;}
.pos-card-add-btn{flex-shrink:0;width:80px;height:36px;display:flex;align-items:center;justify-content:center;gap:5px;background:#1c1917;color:#fff;border:none;border-radius:999px;font-size:.78rem;font-weight:700;cursor:pointer;transition:all .2s;}
[data-theme="dark"] .pos-card-add-btn{background:#e2f5e8;color:#0a1f12;}
.pos-card-add-btn:hover{background:#16a34a;transform:scale(1.04);}
.pos-qty-badge{position:absolute;top:8px;right:8px;background:#16a34a;color:#fff;width:22px;height:22px;border-radius:50%;font-size:.68rem;font-weight:700;display:flex;align-items:center;justify-content:center;z-index:2;}
.pos-out-overlay{position:absolute;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;border-radius:14px;}
.pos-out-overlay span{background:#fff;color:#374151;font-size:.72rem;font-weight:700;padding:4px 10px;border-radius:999px;}
</style><style>
.pos-right{width:340px;flex-shrink:0;background:#fff;border-left:1.5px solid #d1fae5;display:flex;flex-direction:column;overflow:hidden;}
[data-theme="dark"] .pos-right{background:#0c2116;border-left-color:#1e4028;}
.pos-checkout-head{padding:16px 22px 12px;text-align:center;border-bottom:1.5px solid #d1fae5;flex-shrink:0;}
.pos-checkout-head h5{font-weight:700;font-size:1rem;color:#1c1917;margin:0;}
[data-theme="dark"] .pos-checkout-head h5{color:#e2f5e8;}
.pos-ot-row{display:flex;gap:6px;padding:10px 16px;flex-shrink:0;border-bottom:1px solid #f0faf5;}
.pos-ot{flex:1;padding:6px 4px;border-radius:999px;border:1.5px solid #d1fae5;background:#f9fafb;font-size:.72rem;font-weight:700;cursor:pointer;text-align:center;transition:all .2s;color:#6b7280;}
[data-theme="dark"] .pos-ot{background:#122b1a;border-color:#1e4028;color:#7db891;}
.pos-ot.active{background:#16a34a;border-color:#16a34a;color:#fff;}
.pos-table-input{width:calc(100% - 32px);margin:0 16px 8px;padding:8px 12px;border:1.5px solid #d1fae5;border-radius:10px;font-size:.83rem;background:#f9fafb;color:#1c1917;outline:none;display:none;}
[data-theme="dark"] .pos-table-input{background:#122b1a;border-color:#1e4028;color:#e2f5e8;}
.pos-table-input:focus{border-color:#16a34a;}
.pos-order-table-head{display:grid;grid-template-columns:1fr 80px 70px;padding:8px 16px;font-size:.7rem;font-weight:700;color:#9ca3af;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #f0faf5;flex-shrink:0;}
.pos-order-items{flex:1;overflow-y:auto;padding:4px 0;}
.pos-order-items::-webkit-scrollbar{width:3px;}
.pos-order-items::-webkit-scrollbar-thumb{background:#1e4028;border-radius:99px;}
.poi{display:grid;grid-template-columns:1fr 80px 70px;align-items:center;padding:9px 16px;border-bottom:1px solid #f9fafb;}
.poi:hover{background:#f9fafb;}
[data-theme="dark"] .poi:hover{background:#122b1a;}
.poi-name-wrap{display:flex;align-items:center;gap:6px;min-width:0;}
.poi-del{width:20px;height:20px;border-radius:5px;border:none;background:transparent;color:#9ca3af;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.72rem;flex-shrink:0;padding:0;}
.poi-del:hover{color:#dc2626;}
.poi-name{font-size:.8rem;font-weight:600;color:#1c1917;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
[data-theme="dark"] .poi-name{color:#e2f5e8;}
.poi-qty{display:flex;align-items:center;gap:4px;justify-content:center;}
.poi-qty-btn{width:20px;height:20px;border-radius:50%;border:1.5px solid #16a34a;background:transparent;color:#16a34a;font-size:.75rem;cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0;transition:all .2s;}
.poi-qty-btn:hover{background:#16a34a;color:#fff;}
.poi-qty-val{font-size:.8rem;font-weight:700;min-width:14px;text-align:center;color:#1c1917;}
[data-theme="dark"] .poi-qty-val{color:#e2f5e8;}
.poi-price{font-size:.8rem;font-weight:700;color:#1c1917;text-align:right;}
[data-theme="dark"] .poi-price{color:#e2f5e8;}
.pos-empty{text-align:center;padding:40px 20px;color:#9ca3af;}
.pos-empty i{font-size:2.5rem;display:block;margin-bottom:10px;opacity:.3;}
.pos-empty p{font-size:.82rem;}
.pos-totals{padding:12px 16px;border-top:1.5px solid #d1fae5;flex-shrink:0;}
[data-theme="dark"] .pos-totals{border-top-color:#1e4028;}
.pos-total-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:7px;font-size:.83rem;color:#6b7280;}
[data-theme="dark"] .pos-total-row{color:#7db891;}
.pos-total-row input[type=number]{width:56px;padding:3px 7px;border:1.5px solid #d1fae5;border-radius:8px;font-size:.8rem;font-weight:700;text-align:center;outline:none;background:#f0fdf4;color:#16a34a;}
.pos-grand{display:flex;justify-content:space-between;align-items:center;padding-top:8px;border-top:1.5px solid #d1fae5;margin-top:4px;font-size:1rem;font-weight:800;color:#1c1917;}
[data-theme="dark"] .pos-grand{border-top-color:#1e4028;color:#e2f5e8;}
.pos-grand span:last-child{color:#16a34a;font-size:1.1rem;}
.pos-pay-wrap{padding:12px 16px 18px;flex-shrink:0;}
.pay-method-row{display:flex;gap:8px;margin-bottom:10px;}
.btn-pay-method{flex:1;padding:10px 4px;border-radius:12px;border:1.5px solid #d1fae5;background:#f0fdf4;color:#16a34a;font-weight:700;font-size:.78rem;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px;transition:all .2s;}
[data-theme="dark"] .btn-pay-method{background:#122b1a;border-color:#1e4028;color:#4ade80;}
.btn-pay-method i{font-size:1.2rem;}
.btn-pay-method:hover,.btn-pay-method.active{background:#16a34a;color:#fff;border-color:#16a34a;transform:translateY(-2px);box-shadow:0 4px 12px rgba(22,163,74,.25);}
.btn-pay{width:100%;padding:14px;border-radius:12px;background:#16a34a;border:none;color:#fff;font-size:.95rem;font-weight:700;cursor:pointer;transition:all .3s;}
.btn-pay:hover{background:#15803d;transform:translateY(-1px);box-shadow:0 6px 20px rgba(22,163,74,.3);}
.btn-pay:disabled{opacity:.45;cursor:not-allowed;transform:none;box-shadow:none;}
/* RECEIPT MODAL */
.pos-receipt-overlay{display:none;position:fixed;inset:0;background:rgba(15,23,42,.6);z-index:10000;align-items:center;justify-content:center;padding:16px;}
.pos-receipt-overlay.show{display:flex;}
.pos-receipt-box{background:#fff;border-radius:18px;max-width:560px;width:100%;box-shadow:0 24px 70px rgba(0,0,0,.35);position:relative;overflow:hidden;max-height:90vh;display:flex;flex-direction:column;}
[data-theme="dark"] .pos-receipt-box{background:#0f1f14;border:1px solid #1e4028;color:#e2f5e8;}
.pos-receipt-head{background:linear-gradient(135deg,#1f2937,#111827);color:#fff;padding:16px 18px;display:flex;align-items:center;gap:10px;font-weight:800;}
.pos-receipt-head i{font-size:1rem;}
.pos-receipt-close{margin-left:auto;background:transparent;border:none;color:#fff;font-size:1.2rem;cursor:pointer;opacity:.85;}
.pos-receipt-close:hover{opacity:1;}
.pos-receipt-body{padding:18px 20px;overflow:auto;}
.pos-receipt-date{font-size:.85rem;color:#9ca3af;margin-bottom:10px;}
.pos-receipt-status{display:flex;align-items:center;gap:8px;margin-bottom:14px;}
.pos-receipt-type{font-weight:700;color:#1f2937;font-size:.9rem;}
.pos-receipt-badge{background:#dcfce7;color:#166534;font-weight:700;font-size:.78rem;padding:4px 10px;border-radius:999px;}
.pos-receipt-section-title{font-size:.72rem;font-weight:800;letter-spacing:.08em;color:#9ca3af;margin:12px 0 6px;text-transform:uppercase;}
.pos-receipt-customer{font-weight:700;color:#1f2937;margin-bottom:8px;}
.pos-receipt-divider{border-top:1px dashed #e5e7eb;margin:12px 0;}
.pos-receipt-table{width:100%;border-collapse:collapse;font-size:.85rem;}
.pos-receipt-table thead th{font-size:.7rem;color:#9ca3af;font-weight:800;letter-spacing:.06em;text-transform:uppercase;padding:8px 0;border-bottom:1px solid #e5e7eb;text-align:left;}
.pos-receipt-table thead th.num{text-align:right;}
.pos-receipt-table tbody td{padding:10px 0;border-bottom:1px solid #f3f4f6;}
.pos-receipt-table td.num{text-align:right;font-weight:700;}
.pos-receipt-summary{background:#f8fafc;border-radius:16px;padding:14px 16px;margin:14px 0 6px;}
[data-theme="dark"] .pos-receipt-summary{background:#0b1a12;}
.pos-receipt-summary-row{display:flex;justify-content:space-between;align-items:center;font-size:.85rem;color:#6b7280;margin-bottom:8px;}
.pos-receipt-summary-row strong{color:#111827;}
.pos-receipt-total{display:flex;justify-content:space-between;align-items:center;font-size:1.1rem;font-weight:800;color:#111827;border-top:1px solid #e5e7eb;padding-top:10px;margin-top:6px;}
.pos-receipt-actions{padding:14px 20px 18px;display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.pos-receipt-btn{width:100%;padding:12px 14px;border-radius:12px;border:none;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;white-space:nowrap;}
.pos-receipt-btn.primary{background:#111827;color:#fff;box-shadow:0 10px 22px rgba(17,24,39,.25);}
.pos-receipt-btn.ghost{background:#eef2f7;color:#6b7280;box-shadow:0 8px 18px rgba(148,163,184,.35);}

@media print {
  .pos-receipt-actions,
  .pos-receipt-close {
    display: none !important;
  }
}
.pos-receipt-price-old{display:block;text-decoration:line-through;color:#9ca3af;font-size:.72rem;font-weight:600;margin-top:2px;}
.pos-receipt-discount{display:inline-block;color:#16a34a;font-weight:800;font-size:.7rem;margin-top:2px;}

/* DETAIL MODAL */
.pd-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:2000;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .25s;}
.pd-overlay.open{opacity:1;pointer-events:all;}
.pd-modal{background:#fff;border-radius:20px;overflow:hidden;width:100%;max-width:500px;box-shadow:0 24px 60px rgba(0,0,0,.2);transform:scale(.94);transition:transform .25s;position:relative;}
[data-theme="dark"] .pd-modal{background:#122b1a;border:1px solid #1e4028;}
.pd-overlay.open .pd-modal{transform:scale(1);}
.pd-img{width:100%;height:240px;object-fit:cover;display:block;}
.pd-body{padding:20px 22px 22px;}
.pd-name{font-size:1.25rem;font-weight:800;color:#1c1917;margin-bottom:5px;}
[data-theme="dark"] .pd-name{color:#e2f5e8;}
.pd-desc{font-size:.86rem;color:#6b7280;line-height:1.7;margin-bottom:14px;}
.pd-price-row{display:flex;align-items:center;gap:10px;margin-bottom:18px;}
.pd-price{font-size:1.35rem;font-weight:800;color:#16a34a;}
.pd-orig{font-size:.9rem;text-decoration:line-through;color:#9ca3af;}
.pd-actions{display:flex;gap:10px;}
.btn-pd-add{flex:1;padding:12px;border-radius:12px;border:2px solid #16a34a;background:transparent;color:#16a34a;font-weight:700;font-size:.9rem;cursor:pointer;transition:all .2s;}
.btn-pd-add:hover{background:#f0fdf4;}
.btn-pd-buy{flex:1;padding:12px;border-radius:12px;border:none;background:#16a34a;color:#fff;font-weight:700;font-size:.9rem;cursor:pointer;transition:all .2s;}
.btn-pd-buy:hover{background:#15803d;}
.pd-close{position:absolute;top:12px;right:12px;width:30px;height:30px;border-radius:50%;background:rgba(0,0,0,.4);color:#fff;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.9rem;}
.pd-close:hover{background:rgba(0,0,0,.65);}


@keyframes cardFadeUp {
  from { opacity:0; transform:translateY(22px) scale(.97); }
  to   { opacity:1; transform:translateY(0)    scale(1);   }
}
.pos-card {
  opacity: 0;
  animation: cardFadeUp .38s ease forwards;
}
.pos-card.visible { opacity: 1; }
</style>
@endsection
@section('content')
<div class="pos-wrap">
  {{-- LEFT: Product Grid --}}
  <div class="pos-left">
    <div class="pos-topbar">
      <input type="text" class="pos-search" id="posSearch" placeholder="Search items..." data-i18n-placeholder="search_items">
      <span class="pos-date">{{ now()->format('F d, Y') }}</span>
    </div>
    <div class="pos-cats">
      <button class="pos-cat active" data-cat="" data-i18n="all">All</button>
      @foreach($categories as $cat)
        <button class="pos-cat" data-cat="{{ $cat->id }}" data-name-en="{{ $cat->name }}">{{ $cat->name }}</button>
      @endforeach
    </div>
    <div class="pos-grid-wrap">
      <div class="pos-grid" id="posGrid">
        @forelse($products as $p)
        @php
          $imgSrc = $p->image_url;
          $salePrice = $p->has_active_discount ? $p->discounted_price : $p->price;
        @endphp
        <div class="pos-card {{ $p->has_active_discount ? 'on-sale' : '' }}"
             data-id="{{ $p->id }}"
             data-name="{{ addslashes($p->name) }}"
             data-desc="{{ addslashes($p->description ?? 'Freshly prepared with quality ingredients.') }}"
             data-price="{{ $salePrice }}"
             data-orig="{{ $p->price }}"
             data-discount="{{ $p->has_active_discount ? $p->discount_percent : 0 }}"
             data-img="{{ $imgSrc }}"
             data-cat="{{ $p->cat_id }}"
             data-stock="{{ $p->qty }}"
             onclick="addItem(this)">
          <img class="pos-card-img" src="{{ $imgSrc }}" alt="{{ $p->name }}"
               onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(substr($p->name,0,1)) }}&background=d1fae5&color=166534&size=300'">
          @if($p->has_active_discount)
            <span class="pos-disc-badge">{{ $p->discount_percent }}% OFF</span>
          @endif
          @if($p->category)
            <span class="pos-card-cat-badge" data-name-en="{{ $p->category->name }}">{{ $p->category->name }}</span>
          @endif
          <span class="pos-card-stock-badge {{ $p->qty <= 0 ? 'out' : '' }}">
            {{ $p->qty > 0 ? 'In Stock' : 'Out' }}
          </span>
          <div class="pos-card-body">
            <div class="pos-card-name">{{ $p->name }}</div>
            <div class="pos-card-desc">{{ $p->description ?: 'Freshly prepared with quality ingredients.' }}</div>
            <div class="pos-card-footer">
              <div class="pos-card-price-wrap">
                @if($p->has_active_discount)
                  <div class="pos-card-orig">${{ number_format($p->price,2) }}</div>
                @endif
                <div class="pos-card-price">${{ number_format($salePrice,2) }}</div>
              </div>
              <button class="pos-card-add-btn" onclick="event.stopPropagation(); addItem(this.closest('.pos-card'))">
                <i class="bi bi-cart-plus"></i> <span data-i18n="add">Add</span>
              </button>
            </div>
          </div>
          @if($p->qty <= 0)<div class="pos-out-overlay"><span>Out of Stock</span></div>@endif
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:#9ca3af;">
          <i class="bi bi-box-seam" style="font-size:3rem;display:block;margin-bottom:12px;opacity:.3;"></i>
          <p>No products available</p>
        </div>
        @endforelse
      </div>
    </div>
  </div>  {{-- RIGHT: Checkout Panel --}}
  <div class="pos-right">
    <div class="pos-checkout-head"><h5 data-i18n="checkout">Checkout</h5></div>
    <div class="pos-ot-row">
      <button class="pos-ot active" data-type="dine_in" data-i18n="dine_in">Dine In</button>
      <button class="pos-ot" data-type="takeaway" data-i18n="pick_up">Takeaway</button>
    </div>
    <input type="text" class="pos-table-input" id="posTableInput" placeholder="Table / Seat number" data-i18n-placeholder="table_seat">
    <input type="text" class="pos-table-input" id="posPhoneInput" placeholder="Customer phone number" data-i18n-placeholder="customer_phone" style="display:none;">
    <div class="pos-order-table-head">
      <span data-i18n="name">Name</span><span style="text-align:center;" data-i18n="qty">QTY</span><span style="text-align:right;" data-i18n="price">Price</span>
    </div>
    <div class="pos-order-items" id="posOrderItems">
      <div class="pos-empty" id="posEmpty">
        <i class="bi bi-cart3"></i><p data-i18n="no_items">No items added yet</p>
      </div>
    </div>
    <div class="pos-totals" id="posTotals" style="display:none;">
      <div class="pos-total-row"><span data-i18n="discount_pct">Discount (%)</span><input type="number" id="discountInput" min="0" max="100" value="0" oninput="renderTotals()"></div>
      <div class="pos-total-row" id="productSavingsRow" style="display:none;"><span style="color:#16a34a;" data-i18n="product_savings">Product Savings</span><span id="productSavings" style="color:#16a34a;font-weight:700;"></span></div>
      <div class="pos-total-row"><span data-i18n="sub_total">Sub Total</span><span id="posSubtotal">$0.00</span></div>
      <div class="pos-grand"><span data-i18n="total">Total</span><span id="posTotal">$0.00</span></div>
    </div>
    <div class="pos-pay-wrap" id="posPayWrap">
      <div class="pay-method-row" id="payMethodRow" style="display:none;">
        <button class="btn-pay-method" id="btnCash" onclick="selectPayMethod('cash')">
          <i class="bi bi-cash-coin"></i><span data-i18n="pay">Cash</span>
        </button>
        <button class="btn-pay-method" id="btnQr" onclick="selectPayMethod('qr')">
          <i class="bi bi-qr-code-scan"></i><span>KHQR</span>
        </button>
      </div>
      <button class="btn-pay" id="posPayBtn" disabled style="display:none;" onclick="confirmPay()">
        <span data-i18n="pay">Pay</span> (<span id="posPayLabel">$0.00</span>)
      </button>
    </div>
  </div>
</div>


{{-- Receipt Overlay --}}
<div class="pos-receipt-overlay" id="posReceiptOverlay">
  <div class="pos-receipt-box">
    <div class="pos-receipt-head">
      <i class="bi bi-receipt"></i> Order Receipt
      <button class="pos-receipt-close" id="posReceiptClose" aria-label="Close">&times;</button>
    </div>
    <div class="pos-receipt-body">
      <div class="pos-receipt-date" id="posReceiptDate"></div>
      <div class="pos-receipt-status">
        <span class="pos-receipt-type" id="posReceiptType"></span>
        <span class="pos-receipt-badge">Completed</span>
      </div>
      <div class="pos-receipt-section-title">Customer Information</div>
      <div class="pos-receipt-customer" id="posReceiptCustomer"></div>
      <div class="pos-receipt-divider"></div>
      <table class="pos-receipt-table">
        <thead>
          <tr>
            <th>Item</th>
            <th class="num">Quantity</th>
            <th class="num">Price</th>
            <th class="num">Subtotal</th>
          </tr>
        </thead>
        <tbody id="posReceiptItems"></tbody>
      </table>
      <div class="pos-receipt-summary">
        <div class="pos-receipt-summary-row"><span>Subtotal</span><span id="posReceiptSubtotal"></span></div>
        <div class="pos-receipt-summary-row" id="posReceiptDiscountRow" style="display:none;"><span>Discount</span><span id="posReceiptDiscount"></span></div>
        <div class="pos-receipt-total"><span>Total</span><span id="posReceiptTotal"></span></div>
      </div>
    </div>
    <div class="pos-receipt-actions">
      <button class="pos-receipt-btn primary" id="posReceiptPrint"><i class="bi bi-printer me-2"></i>Print Receipt</button>
      <button class="pos-receipt-btn ghost" id="posReceiptDone">Cancel</button>
    </div>
  </div>
</div>

{{-- Receipt Modal --}}
<div class="pd-overlay" id="receiptOverlay" style="z-index:10000;">
  <div class="pd-modal" style="max-width:700px;max-height:90vh;overflow-y:auto;">
    <button class="pd-close" onclick="closeReceipt()" style="z-index:1;"><i class="bi bi-x-lg"></i></button>
    <iframe id="receiptIframe" style="width:100%;min-height:600px;border:none;display:block;" src=""></iframe>
  </div>
</div>

<form id="posForm" method="POST" action="{{ route('pos.checkout') }}" style="display:none;">
  @csrf
  <input type="hidden" name="order_type" id="posOrderType" value="dine_in">
  <input type="hidden" name="table_number" id="posTableNumber">
  <input type="hidden" name="customer_phone" id="posPhoneNumber">
  <input type="hidden" name="pos_items" id="posItemsInput">
  <input type="hidden" name="payment_method" id="posPaymentMethod" value="cash">
  <input type="hidden" name="pos_mode" value="1">
</form>

{{-- Currency Picker Modal --}}
<div id="currencyPickerOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:10000;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;width:92%;max-width:320px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.3);">
    <div style="background:linear-gradient(135deg,#0a3d1f,#16a34a);padding:18px 20px;text-align:center;position:relative;">
      <button onclick="closeCurrencyPicker()" style="position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:.9rem;"><i class="bi bi-x-lg"></i></button>
      <h5 style="color:#fff;margin:0;font-weight:800;"><i class="bi bi-qr-code-scan me-2"></i>Choose Currency</h5>
      <p style="color:rgba(255,255,255,.75);font-size:.78rem;margin:4px 0 0;">Select payment currency for QR</p>
    </div>
    <div style="padding:20px;display:flex;flex-direction:column;gap:12px;">
      <button onclick="pickCurrency('USD')"
              style="display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:14px;border:2px solid #d1fae5;background:#f0fdf4;cursor:pointer;transition:all .2s;text-align:left;"
              onmouseover="this.style.borderColor='#16a34a';this.style.background='#dcfce7'"
              onmouseout="this.style.borderColor='#d1fae5';this.style.background='#f0fdf4'">
        <span style="font-size:1.8rem;line-height:1;">🇺🇸</span>
        <div>
          <div style="font-weight:800;font-size:.95rem;color:#1a202c;">USD</div>
          <div style="font-size:.78rem;color:#718096;">US Dollar</div>
        </div>
        <span style="margin-left:auto;font-size:.8rem;font-weight:700;color:#16a34a;">$ Dollar</span>
      </button>
      <button onclick="pickCurrency('KHR')"
              style="display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:14px;border:2px solid #fde68a;background:#fffbeb;cursor:pointer;transition:all .2s;text-align:left;"
              onmouseover="this.style.borderColor='#f59e0b';this.style.background='#fef3c7'"
              onmouseout="this.style.borderColor='#fde68a';this.style.background='#fffbeb'">
        <span style="font-size:1.8rem;line-height:1;">🇰🇭</span>
        <div>
          <div style="font-weight:800;font-size:.95rem;color:#1a202c;">KHR</div>
          <div style="font-size:.78rem;color:#718096;">Khmer Riel</div>
        </div>
        <span style="margin-left:auto;font-size:.8rem;font-weight:700;color:#b45309;">៛ Riel</span>
      </button>
    </div>
  </div>
</div>

{{-- KHQR Modal --}}
<div id="qrOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;width:92%;max-width:360px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.3);">
    <div style="background:linear-gradient(135deg,#0a3d1f,#16a34a);padding:18px 20px;text-align:center;position:relative;">
      <button onclick="closeQr()" style="position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:.9rem;"><i class="bi bi-x-lg"></i></button>
      <h5 style="color:#fff;margin:0;font-weight:800;"><i class="bi bi-qr-code-scan me-2"></i>Scan to Pay</h5>
    </div>
    <div style="padding:20px;text-align:center;">
      <div id="qrImgWrap" style="display:inline-block;padding:10px;background:#fff;border-radius:12px;border:2px solid #d1fae5;margin-bottom:14px;">
        <img id="qrImg" src="" width="220" height="300" style="display:block;border-radius:8px;" alt="QR Code">
      </div>
      <div style="background:#f0fdf4;border-radius:10px;padding:10px 14px;margin-bottom:12px;text-align:left;font-size:.83rem;">
        <div style="display:flex;justify-content:space-between;"><span>Total</span><strong id="qrTotal" style="color:#16a34a;">$0.00</strong></div>
        <div style="display:flex;justify-content:space-between;margin-top:4px;"><span>Ref</span><span id="qrRef" style="font-size:.75rem;color:#6b7280;"></span></div>
      </div>
      {{-- Countdown timer --}}
      <div id="qrCountdownWrap" style="display:none;margin-bottom:10px;">
        <div style="display:flex;align-items:center;justify-content:center;gap:8px;font-size:.82rem;color:#6b7280;">
          <i class="bi bi-clock" style="font-size:.9rem;"></i>
          <span>QR expires in</span>
          <span id="qrCountdown" style="font-weight:700;font-size:.95rem;color:#b45309;min-width:36px;">2:00</span>
        </div>
        <div style="height:4px;background:#e5e7eb;border-radius:4px;margin-top:6px;overflow:hidden;">
          <div id="qrCountdownBar" style="height:100%;width:100%;background:#16a34a;border-radius:4px;transition:width .9s linear;"></div>
        </div>
      </div>
      <div id="qrStatusBadge" style="padding:8px 14px;border-radius:8px;font-size:.83rem;font-weight:600;margin-bottom:10px;background:#fef3c7;color:#b45309;">
        <span id="qrStatus">Generating QR...</span>
      </div>
      <a id="qrDeepLink" href="#" target="_blank" style="display:none;margin-bottom:10px;padding:10px;background:#1f6fff;color:#fff;border-radius:10px;text-decoration:none;font-weight:700;font-size:.85rem;width:100%;text-align:center;display:none;">
        <i class="bi bi-phone me-1"></i> Open in Bakong App
      </a>
      <button onclick="confirmQrPay()" id="qrConfirmBtn" style="width:100%;padding:12px;border-radius:10px;border:none;background:#16a34a;color:#fff;font-weight:700;cursor:pointer;margin-bottom:8px;">
        <i class="bi bi-check-circle me-2"></i>Confirm Payment
      </button>
      <button onclick="closeQr()" style="width:100%;padding:10px;border-radius:10px;border:1.5px solid #d1fae5;background:transparent;color:#6b7280;font-weight:600;cursor:pointer;">
        <i class="bi bi-x-circle me-1"></i>Cancel
      </button>
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script>
let order = [], orderType = 'dine_in';
var _selectedMethod = null;

// Category filter
document.querySelectorAll('.pos-cat').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.pos-cat').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const cat = this.dataset.cat;
    document.querySelectorAll('.pos-card').forEach(c => {
      c.style.display = (!cat || c.dataset.cat == cat) ? '' : 'none';
    });
  });
});

// Search
document.getElementById('posSearch').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  document.querySelectorAll('.pos-card').forEach(c => {
    c.style.display = c.dataset.name.toLowerCase().includes(q) ? '' : 'none';
  });
});

// Order type
document.querySelectorAll('.pos-ot').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.pos-ot').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    orderType = this.dataset.type;
    document.getElementById('posTableInput').style.display = (orderType === 'dine_in') ? 'block' : 'none';
    document.getElementById('posPhoneInput').style.display = (orderType === 'delivery') ? 'block' : 'none';
  });
});

function addItem(card) {
  if (!card || card.dataset.stock == '0') return;
  const id = card.dataset.id, name = card.dataset.name;
  const price = parseFloat(card.dataset.price), orig = parseFloat(card.dataset.orig);
  const disc = parseInt(card.dataset.discount), img = card.dataset.img;
  const ex = order.find(i => i.id === id);
  if (ex) { ex.qty++; } else { order.push({id,name,price,orig,disc,img,qty:1}); }
  card.style.transform = 'scale(0.95)';
  setTimeout(() => card.style.transform = '', 120);
  render();
}

function changeQty(id, delta) {
  const idx = order.findIndex(i => i.id === id);
  if (idx === -1) return;
  order[idx].qty += delta;
  if (order[idx].qty <= 0) order.splice(idx, 1);
  render();
}

function clearOrder() { order = []; render(); }

function render() {
  const container = document.getElementById('posOrderItems');
  const empty = document.getElementById('posEmpty');
  const totals = document.getElementById('posTotals');
  const payMethodRow = document.getElementById('payMethodRow');
  const payBtn = document.getElementById('posPayBtn');

  document.querySelectorAll('.pos-qty-badge').forEach(b => b.remove());
  order.forEach(item => {
    const c = document.querySelector('.pos-card[data-id="' + item.id + '"]');
    if (c) {
      const b = document.createElement('div');
      b.className = 'pos-qty-badge';
      b.textContent = item.qty;
      c.appendChild(b);
    }
  });

  container.querySelectorAll('.poi').forEach(el => el.remove());

  if (order.length === 0) {
    empty.style.display = '';
    totals.style.display = 'none';
    payMethodRow.style.display = 'none';
    payBtn.style.display = 'none';
    payBtn.disabled = true;
    _selectedMethod = null;
    return;
  }

  empty.style.display = 'none';
  totals.style.display = '';
  payMethodRow.style.display = 'flex';
  payBtn.style.display = '';

  let html = '';
  order.forEach(item => {
    html += '<div class="poi">'
      + '<div class="poi-name-wrap">'
      + '<button class="poi-del" onclick="changeQty(\'' + item.id + '\',-999)"><i class="bi bi-trash3"></i></button>'
      + '<span class="poi-name">' + item.name + '</span>'
      + '</div>'
      + '<div class="poi-qty">'
      + '<button class="poi-qty-btn" onclick="changeQty(\'' + item.id + '\',-1)"><i class="bi bi-dash"></i></button>'
      + '<span class="poi-qty-val">' + item.qty + '</span>'
      + '<button class="poi-qty-btn" onclick="changeQty(\'' + item.id + '\',1)"><i class="bi bi-plus"></i></button>'
      + '</div>'
      + '<div class="poi-price">$' + (item.price * item.qty).toFixed(2) + '</div>'
      + '</div>';
  });
  container.insertAdjacentHTML('beforeend', html);
  renderTotals();
}

function renderTotals() {
  if (order.length === 0) return;
  const discPct = Math.min(100, Math.max(0, parseFloat(document.getElementById('discountInput').value) || 0));
  const originalTotal = order.reduce((s, i) => s + i.orig * i.qty, 0);
  const subtotal = order.reduce((s, i) => s + i.price * i.qty, 0);
  const productSaved = originalTotal - subtotal;
  const afterDisc = subtotal - (subtotal * discPct / 100);
  const total = afterDisc;

  const savingsRow = document.getElementById('productSavingsRow');
  if (productSaved > 0.005) {
    document.getElementById('productSavings').textContent = '-$' + productSaved.toFixed(2);
    savingsRow.style.display = 'flex';
  } else {
    savingsRow.style.display = 'none';
  }

  document.getElementById('posSubtotal').textContent = '$' + subtotal.toFixed(2);
  document.getElementById('posTotal').textContent = '$' + total.toFixed(2);
  document.getElementById('posPayLabel').textContent = '$' + total.toFixed(2);
}

function selectPayMethod(method) {
  _selectedMethod = method;
  document.getElementById('btnCash').classList.toggle('active', method === 'cash');
  document.getElementById('btnQr').classList.toggle('active', method === 'qr');
  const payBtn = document.getElementById('posPayBtn');
  payBtn.disabled = false;
}

function confirmPay() {
  if (!_selectedMethod) return;
  if (orderType === 'dine_in' && !document.getElementById('posTableInput').value.trim()) {
    var inp = document.getElementById('posTableInput');
    inp.focus();
    inp.style.borderColor = '#ef4444';
    inp.placeholder = 'Table / Seat number is required!';
    setTimeout(function() {
      inp.style.borderColor = '';
      inp.placeholder = 'Table / Seat number';
    }, 2500);
    return;
  }
  if (_selectedMethod === 'cash') {
    submitOrder('cash');
  } else if (_selectedMethod === 'qr') {
    openCurrencyPicker();
  }
}

var _pollInterval = null;
var _qrCountdownInterval = null;
var _qrTotalSeconds = 120; // 2 minutes

function openCurrencyPicker() {
  document.getElementById('currencyPickerOverlay').style.display = 'flex';
}

function closeCurrencyPicker() {
  document.getElementById('currencyPickerOverlay').style.display = 'none';
}

function pickCurrency(currency) {
  closeCurrencyPicker();
  openQr(currency);
}

function startQrCountdown() {
  var remaining = _qrTotalSeconds;
  document.getElementById('qrCountdownWrap').style.display = 'block';
  _updateCountdownDisplay(remaining);

  if (_qrCountdownInterval) clearInterval(_qrCountdownInterval);
  _qrCountdownInterval = setInterval(function() {
    remaining--;
    _updateCountdownDisplay(remaining);
    if (remaining <= 0) {
      clearInterval(_qrCountdownInterval); _qrCountdownInterval = null;
      if (_pollInterval) { clearInterval(_pollInterval); _pollInterval = null; }
      setQrStatus('error', '⏰ QR expired — order saved as pending');
      document.getElementById('qrCountdownBar').style.width = '0%';
      // Submit order as pending (not paid)
      setTimeout(function() {
        closeQr();
        submitOrder('qr_expired');
      }, 1800);
    }
  }, 1000);
}

function _updateCountdownDisplay(remaining) {
  var m = Math.floor(remaining / 60);
  var s = remaining % 60;
  document.getElementById('qrCountdown').textContent = m + ':' + (s < 10 ? '0' : '') + s;
  var pct = (remaining / _qrTotalSeconds) * 100;
  var bar = document.getElementById('qrCountdownBar');
  bar.style.width = pct + '%';
  bar.style.background = pct > 50 ? '#16a34a' : pct > 20 ? '#f59e0b' : '#ef4444';
  document.getElementById('qrCountdown').style.color = pct > 50 ? '#b45309' : pct > 20 ? '#b45309' : '#dc2626';
}

function openQr(currency) {
  currency = currency || 'USD';
  const discPct = parseFloat(document.getElementById('discountInput').value) || 0;
  const subtotal = order.reduce((s, i) => s + i.price * i.qty, 0);
  const afterDisc = subtotal - (subtotal * discPct / 100);
  // KHR: convert at ~4100 rate; USD: keep as is
  const KHR_RATE = 4100;
  const displayTotal = currency === 'KHR'
    ? Math.round(afterDisc * KHR_RATE)
    : afterDisc;
  const totalForQr = currency === 'KHR'
    ? Math.round(afterDisc * KHR_RATE)
    : afterDisc;
  const symbol = currency === 'KHR' ? '៛' : '$';
  const ref = 'POS-' + Date.now().toString(36).toUpperCase();

  document.getElementById('qrTotal').textContent = symbol + (currency === 'KHR' ? displayTotal.toLocaleString() : displayTotal.toFixed(2)) + ' ' + currency;
  document.getElementById('qrRef').textContent = ref;
  document.getElementById('qrImg').src = '';
  document.getElementById('qrStatus').textContent = 'Generating QR...';
  document.getElementById('qrStatusBadge').style.background = '#fef3c7';
  document.getElementById('qrStatusBadge').style.color = '#b45309';
  document.getElementById('qrDeepLink').style.display = 'none';
  document.getElementById('qrOverlay').style.display = 'flex';

  fetch('{{ route("khqr.generate") }}', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({
      pos_amount: totalForQr,
      pos_ref: ref,
      currency: currency,
      order_type: orderType,
      table_number: document.getElementById('posTableInput').value || '',
      phone: document.getElementById('posPhoneInput').value || '',
    })
  })
  .then(r => r.json())
  .then(data => {
    if (!data.success) { setQrStatus('error', 'Failed: ' + (data.message || 'error')); return; }
    window._posPaymentId = data.payment_id;
    document.getElementById('qrImg').src = 'data:image/png;base64,' + data.qr_svg;
    if (data.deep_link) {
      const dl = document.getElementById('qrDeepLink');
      dl.href = data.deep_link;
      dl.style.display = 'block';
    }
    setQrStatus('waiting', 'Waiting for payment...');
    if (_pollInterval) clearInterval(_pollInterval);
    _pollInterval = setInterval(pollQr, 3000);
    startQrCountdown();
  })
  .catch(() => setQrStatus('error', 'Network error'));
}

function pollQr() {
  if (!window._posPaymentId) return;
  fetch('{{ route("khqr.check-by-id") }}', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
    body: JSON.stringify({ payment_id: window._posPaymentId })
  })
  .then(r => r.json())
  .then(data => {
    if (data.paid) {
      clearInterval(_pollInterval); _pollInterval = null;
      setQrStatus('success', '✅ Payment received!');
      document.getElementById('qrStatusBadge').style.background = '#dcfce7';
      document.getElementById('qrStatusBadge').style.color = '#16a34a';
      setTimeout(() => confirmQrPay(), 1500);
    }
  })
  .catch(() => {});
}

function setQrStatus(type, msg) {
  document.getElementById('qrStatus').textContent = msg;
  const colors = { waiting: ['#fef3c7','#b45309'], success: ['#dcfce7','#16a34a'], error: ['#fee2e2','#dc2626'] };
  const [bg, color] = colors[type] || colors.waiting;
  document.getElementById('qrStatusBadge').style.background = bg;
  document.getElementById('qrStatusBadge').style.color = color;
}

function confirmQrPay() {
  if (_qrCountdownInterval) { clearInterval(_qrCountdownInterval); _qrCountdownInterval = null; }
  closeQr();
  submitOrder('qr');
}

function closeQr() {
  document.getElementById('qrOverlay').style.display = 'none';
  if (_pollInterval) { clearInterval(_pollInterval); _pollInterval = null; }
  if (_qrCountdownInterval) { clearInterval(_qrCountdownInterval); _qrCountdownInterval = null; }
  document.getElementById('qrCountdownWrap').style.display = 'none';
  document.getElementById('qrDeepLink').style.display = 'none';
  window._posPaymentId = null;
}

function submitOrder(method) {
  const discPct = parseFloat(document.getElementById('discountInput').value) || 0;
  const subtotal = order.reduce((s, i) => s + i.price * i.qty, 0);
  const afterDisc = subtotal - (subtotal * discPct / 100);
  const total = afterDisc;
  const payload = order.map(i => Object.assign({}, i, {final_total: total}));

  const formData = new FormData();
  formData.append('_token', '{{ csrf_token() }}');
  formData.append('order_type', orderType);
  formData.append('table_number', document.getElementById('posTableInput').value || '');
  formData.append('customer_phone', document.getElementById('posPhoneInput').value || '');
  formData.append('pos_items', JSON.stringify(payload));
  formData.append('payment_method', method);
  formData.append('pos_mode', '1');

  fetch('{{ route("pos.checkout") }}', { method: 'POST', body: formData })
    .then(function(res) {
      // Laravel redirects to receipt ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â follow the redirect URL
      return res.url;
    })
    .then(function(url) {
      // Show receipt in modal
      document.getElementById('receiptIframe').src = url;
      document.getElementById('receiptOverlay').classList.add('open');
      // Reset order
      order = [];
      render();
    })
    .catch(function(e) { console.error(e); });
}

function closeReceipt() {
  document.getElementById('receiptOverlay').classList.remove('open');
  document.getElementById('receiptIframe').src = '';
}

// Listen for close message from receipt iframe
window.addEventListener('message', function(e) {
  if (e.data === 'closeReceiptModal') closeReceipt();
});


function showPosReceipt(receipt) {
  document.getElementById('posReceiptDate').textContent = formatPosReceiptNow();
  var typeLabels = { dine_in: 'Dine In', takeaway: 'Takeaway', delivery: 'Delivery' };
  document.getElementById('posReceiptType').textContent = typeLabels[receipt.order_type] || (receipt.order_type || '').replace('_', ' ');
  document.getElementById('posReceiptCustomer').textContent = receipt.customer_name || 'Customer';

  var itemsEl = document.getElementById('posReceiptItems');
  itemsEl.innerHTML = '';
  var subtotal = 0;
  var discount = 0;
  if (Array.isArray(receipt.items) && receipt.items.length) {
    receipt.items.forEach(function(item) {
      var qty = item.qty || 1;
      var price = parseFloat(item.price || 0);
      var orig = parseFloat(item.original_price || price);
      var sub = parseFloat(item.subtotal || (price * qty));
      subtotal += sub;
      if (orig > price) {
        discount += (orig - price) * qty;
      }

      var tr = document.createElement('tr');
      var tdName = document.createElement('td');
      tdName.textContent = item.name || 'Item';
      var tdQty = document.createElement('td');
      tdQty.className = 'num';
      tdQty.textContent = qty;
      var tdPrice = document.createElement('td');
      tdPrice.className = 'num';
      tdPrice.innerHTML = '$' + price.toFixed(2);
      if (orig > price) {
        tdPrice.innerHTML += '<span class="pos-receipt-price-old">$' + orig.toFixed(2) + '</span>';
      }
      var tdSub = document.createElement('td');
      tdSub.className = 'num';
      tdSub.textContent = '$' + sub.toFixed(2);
      tr.appendChild(tdName);
      tr.appendChild(tdQty);
      tr.appendChild(tdPrice);
      tr.appendChild(tdSub);
      itemsEl.appendChild(tr);
    });
  } else {
    var tr = document.createElement('tr');
    var td = document.createElement('td');
    td.colSpan = 4;
    td.textContent = 'No items found.';
    tr.appendChild(td);
    itemsEl.appendChild(tr);
  }

  var tax = 0;
  var total = subtotal + tax;
  document.getElementById('posReceiptSubtotal').textContent = '$' + subtotal.toFixed(2);
  var discountRow = document.getElementById('posReceiptDiscountRow');
  if (discount > 0.005) {
    document.getElementById('posReceiptDiscount').textContent = '-$' + discount.toFixed(2);
    discountRow.style.display = 'flex';
  } else {
    discountRow.style.display = 'none';
  }
  document.getElementById('posReceiptTotal').textContent = '$' + total.toFixed(2);

  document.getElementById('posReceiptOverlay').classList.add('show');
}

function closePosReceipt() {
  document.getElementById('posReceiptOverlay').classList.remove('show');
}

function formatPosReceiptNow() {
  var d = new Date();
  return d.toLocaleString('en-US', {
    year: 'numeric', month: 'short', day: '2-digit',
    hour: '2-digit', minute: '2-digit'
  });
}

document.getElementById('posReceiptClose').addEventListener('click', closePosReceipt);
document.getElementById('posReceiptDone').addEventListener('click', closePosReceipt);
document.getElementById('posReceiptPrint').addEventListener('click', function() { window.print(); });

var posServerReceipt = @json(session('receipt'));
if (posServerReceipt) {
  showPosReceipt(posServerReceipt);
}

// ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ SCROLL ANIMATION ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬
function initCardAnimations() {
  var cards = document.querySelectorAll('.pos-card');
  if (!cards.length) return;
  var observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        var el = entry.target;
        var idx = Array.from(document.querySelectorAll('.pos-card')).indexOf(el);
        el.style.animationDelay = (idx % 8 * 0.05) + 's';
        el.style.animation = 'cardFadeUp .38s ease forwards';
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.05 });
  cards.forEach(function(card) {
    card.style.opacity = '0';
    card.style.animation = 'none';
    observer.observe(card);
  });
}

document.addEventListener('DOMContentLoaded', function() { initCardAnimations(); });
document.querySelectorAll('.pos-cat').forEach(function(btn) {
  btn.addEventListener('click', function() { setTimeout(initCardAnimations, 60); });
});
document.getElementById('posSearch').addEventListener('input', function() {
  setTimeout(initCardAnimations, 60);
});
</script>
@endsection
