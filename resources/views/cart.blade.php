@extends('master')
@section('title', 'Shopping Cart - Sassy Latte')
@section('cs')
<style>
.cart-wrap { padding: 36px 0 60px; }
/* ── LAYOUT ── */
.cart-grid { display: grid; grid-template-columns: 1fr 380px; gap: 28px; align-items: start; }
@media(max-width:900px){ .cart-grid { grid-template-columns:1fr; } }

/* ── PANEL ── */
.cp { background:var(--card-bg); border:1px solid var(--line); border-radius:20px; overflow:hidden; }
.cp-head { padding:22px 28px; border-bottom:1px solid var(--line); display:flex; align-items:center; gap:12px; }
.cp-head-icon { width:42px;height:42px;border-radius:12px;background:linear-gradient(135deg,#c97b3a,#f5c98a);
    display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0; }
.cp-head h5 { margin:0;font-weight:700;font-size:1rem;color:var(--text); }
.cp-head span { font-size:.8rem;color:var(--text-muted); }
.cp-body { padding:0 28px; }

/* ── CART ITEM ── */
.ci { display:flex;align-items:center;gap:16px;padding:18px 0;border-bottom:1px solid var(--line); }
.ci:last-child { border-bottom:none; }
.ci-img { width:72px;height:72px;border-radius:14px;object-fit:cover;flex-shrink:0;background:var(--line); }
.ci-info { flex:1;min-width:0; }
.ci-name { font-weight:700;font-size:.95rem;color:var(--text);margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis; }
.ci-price { font-size:.85rem;color:var(--text-muted); }
.ci-price strong { color:#c97b3a;font-size:.95rem; }
.ci-price s { color:var(--text-muted);font-size:.78rem;margin-right:4px; }
.ci-badge { display:inline-block;background:#fef3c7;color:#b45309;font-size:.68rem;font-weight:700;
    padding:2px 7px;border-radius:999px;margin-left:4px; }
.ci-qty { display:flex;align-items:center;gap:8px;flex-shrink:0; }
.qty-btn { width:30px;height:30px;border-radius:8px;border:1.5px solid var(--line);background:var(--card-bg);
    color:var(--text);display:flex;align-items:center;justify-content:center;cursor:pointer;
    transition:all .2s;font-size:.9rem;padding:0; }
.qty-btn:hover { border-color:#c97b3a;color:#c97b3a; }
.qty-val { font-weight:700;font-size:.95rem;min-width:24px;text-align:center;color:var(--text); }
.ci-total { font-weight:700;font-size:1rem;color:var(--text);min-width:64px;text-align:right;flex-shrink:0; }
.ci-del { width:32px;height:32px;border-radius:8px;border:1.5px solid #fecdd3;background:#fff1f2;
    color:#e11d48;display:flex;align-items:center;justify-content:center;cursor:pointer;
    transition:all .2s;flex-shrink:0;padding:0; }
.ci-del:hover { background:#ffe4e6;transform:scale(1.08); }

/* ── SUMMARY ── */
.sum-row { display:flex;justify-content:space-between;align-items:center;padding:10px 0;
    font-size:.9rem;color:var(--text-muted);border-bottom:1px solid var(--line); }
.sum-row:last-of-type { border-bottom:none; }
.sum-row.total { font-size:1.15rem;font-weight:800;color:var(--text);padding-top:14px;margin-top:4px;
    border-top:2px solid var(--line);border-bottom:none; }
.sum-row.saved { color:#16a34a;font-weight:600;font-size:.85rem; }

/* ── ORDER TYPE ── */
.ot-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px; }
.ot-card { display:flex;flex-direction:column;align-items:center;gap:5px;padding:14px 8px;
    border-radius:14px;border:2px solid var(--line);background:var(--card-bg);cursor:pointer;
    transition:all .2s;font-weight:600;font-size:.8rem;color:var(--text-muted); }
.ot-card i { font-size:1.4rem; }
.ot-card.active { border-color:#c97b3a;background:#fef3c7;color:#b45309; }
[data-theme="dark"] .ot-card.active { background:rgba(201,123,58,.15);color:#f5c98a; }

/* ── FORM ── */
.cf-label { font-size:.8rem;font-weight:600;color:var(--text-muted);margin-bottom:6px;display:block; }
.cf-input { width:100%;padding:11px 14px;border:1.5px solid var(--line);border-radius:10px;
    font-size:.9rem;background:var(--card-bg);color:var(--text);transition:border-color .2s; }
.cf-input:focus { outline:none;border-color:#c97b3a;box-shadow:0 0 0 3px rgba(201,123,58,.12); }

/* ── BUTTONS ── */
.btn-place { width:100%;padding:14px;background:linear-gradient(135deg,#c97b3a,#e8943a);
    border:none;border-radius:12px;color:#fff;font-size:1rem;font-weight:700;cursor:pointer;
    transition:all .3s;margin-top:4px; }
.btn-place:hover { transform:translateY(-2px);box-shadow:0 8px 24px rgba(201,123,58,.35); }

/* ── PAYMENT METHOD ── */
.pm-grid { display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px; }
.pm-card { display:flex;flex-direction:column;align-items:center;gap:5px;padding:12px 8px;
    border-radius:14px;border:2px solid var(--line);background:var(--card-bg);cursor:pointer;
    transition:all .2s;font-weight:600;font-size:.8rem;color:var(--text-muted); }
.pm-card i { font-size:1.3rem; }
.pm-card.active { border-color:#c97b3a;background:#fef3c7;color:#b45309; }
[data-theme="dark"] .pm-card.active { background:rgba(201,123,58,.15);color:#f5c98a; }

/* ── RECEIPT MODAL ── */
.receipt-overlay { display:none;position:fixed;inset:0;background:rgba(15,23,42,.6);z-index:10000;
    align-items:center;justify-content:center;padding:16px; }
.receipt-overlay.show { display:flex; }
.receipt-box { background:var(--card-bg);border-radius:22px;padding:24px;max-width:520px;width:100%;
    box-shadow:0 20px 60px rgba(0,0,0,.35);position:relative; }
.receipt-title { display:flex;align-items:center;gap:10px;font-weight:800;font-size:1.1rem;margin-bottom:10px;color:var(--text); }
.receipt-meta { display:grid;grid-template-columns:1fr 1fr;gap:8px 14px;font-size:.85rem;color:var(--text-muted);margin-bottom:14px; }
.receipt-meta span { color:var(--text);font-weight:600; }
.receipt-items { border-top:1px dashed var(--line);border-bottom:1px dashed var(--line);padding:10px 0;margin-bottom:12px; }
.receipt-item { display:flex;justify-content:space-between;align-items:center;padding:6px 0;font-size:.9rem;color:var(--text); }
.receipt-item small { color:var(--text-muted);font-weight:600; }
.receipt-price-old { text-decoration:line-through;color:var(--text-muted);font-size:.72rem;font-weight:600;display:block; }
.receipt-total { display:flex;justify-content:space-between;align-items:center;font-size:1.05rem;font-weight:800;color:var(--text);margin-bottom:14px; }
.receipt-actions { display:flex;gap:10px; }
.receipt-btn { flex:1;padding:12px;border-radius:12px;border:none;font-weight:700;cursor:pointer; }
.receipt-btn.primary { background:linear-gradient(135deg,#16a34a,#22c55e);color:#fff; }
.receipt-btn.ghost { background:var(--line);color:var(--text); }
.receipt-close { position:absolute;top:14px;right:16px;background:none;border:none;font-size:1.2rem;color:var(--text-muted);cursor:pointer; }

.receipt-print-only{display:none;}
.receipt-section-title,.receipt-print-line,.receipt-print-divider{display:none;}
.receipt-section-title{font-size:.72rem;font-weight:800;letter-spacing:.08em;color:#9ca3af;text-transform:uppercase;margin:10px 0 6px;}
.receipt-print-divider{border-top:1px dashed #e5e7eb;margin:10px 0 12px;}
.receipt-print-line{font-size:.9rem;color:#111827;margin:4px 0;}
.receipt-print-status{color:#166534;font-weight:700;}

@media print {
  .receipt-actions,
  .receipt-close,
  .receipt-title,
  .receipt-meta {
    display: none !important;
  }
  body { background:#fff !important; }
  .receipt-overlay {
    position: static !important;
    background: transparent !important;
    padding: 0 !important;
    display: block !important;
  }
  .receipt-box {
    max-width: 700px !important;
    width: 100% !important;
    margin: 0 auto !important;
    box-shadow: none !important;
    border-radius: 0 !important;
    padding: 0 !important;
  }
  .receipt-print-only{display:block !important;text-align:center;padding:10px 0 12px;}
  .receipt-section-title,.receipt-print-line,.receipt-print-divider{display:block !important;}
  .receipt-print-only .receipt-brand{font-size:1.2rem;font-weight:800;color:#111827;}
  .receipt-print-only .receipt-subtitle{font-size:.8rem;color:#9ca3af;margin-top:2px;}
  .receipt-body-print{padding:0 16px 8px;}
  .receipt-items, .receipt-total { box-shadow:none !important; }
}

/* ── EMPTY ── */
.cart-empty { text-align:center;padding:64px 24px; }
.cart-empty-icon { width:80px;height:80px;border-radius:50%;background:var(--line);
    display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;color:var(--text-muted); }
.cart-empty h4 { font-weight:700;color:var(--text);margin-bottom:8px; }
.cart-empty p { color:var(--text-muted);font-size:.9rem;margin-bottom:24px; }
.btn-shop { display:inline-flex;align-items:center;gap:8px;padding:12px 28px;
    background:linear-gradient(135deg,#c97b3a,#e8943a);color:#fff;border-radius:999px;
    font-weight:600;font-size:.9rem;text-decoration:none;transition:all .2s; }
.btn-shop:hover { opacity:.88;color:#fff;transform:translateY(-1px); }

/* ── ALERTS ── */
.cart-alert { padding:13px 18px;border-radius:12px;margin-bottom:20px;font-size:.88rem;display:flex;align-items:center;gap:10px; }
.cart-alert.success { background:#dcfce7;color:#16a34a;border:1px solid #bbf7d0; }
.cart-alert.danger  { background:#fee2e2;color:#dc2626;border:1px solid #fecaca; }
</style>
@endsection

@section('content')
@php $itemCount = collect($cart)->sum('quantity'); @endphp
<div class="cart-wrap">
<div class="container">

@if(session('success'))
<div class="cart-alert success"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="cart-alert danger"><i class="bi bi-exclamation-circle-fill"></i>{{ session('error') }}</div>
@endif

@if(count($cart) > 0)
<div class="cart-grid">

{{-- LEFT: Items --}}
<div class="cp">
    <div class="cp-head">
        <div class="cp-head-icon"><i class="bi bi-cart3"></i></div>
        <div>
            <h5 data-shop-i18n="shopping_cart">Shopping Cart</h5>
            <span>{{ $itemCount }} item{{ $itemCount != 1 ? 's' : '' }}</span>
        </div>
    </div>
    <div class="cp-body">
        @php $subtotal = 0; $originalSubtotal = 0; @endphp
        @foreach($cart as $index => $item)
        @php
            $subtotal += $item['price'] * $item['quantity'];
            $origPrice = $item['original_price'] ?? $item['price'];
            $originalSubtotal += $origPrice * $item['quantity'];
            $imgSrc = asset('products/placeholder.svg');
            if (!empty($item['img'])) {
                $product = \App\Models\Product::find($item['id'] ?? null);
                if ($product) $imgSrc = $product->image_url;
            }
        @endphp
        <div class="ci">
            <img class="ci-img" src="{{ $imgSrc }}" alt="{{ $item['name'] }}"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(substr($item['name'],0,1)) }}&background=f5c98a&color=7c3a00&size=72'">
            <div class="ci-info">
                <div class="ci-name">{{ $item['name'] }}</div>
                <div class="ci-price">
                    @if(!empty($item['has_discount']) && $item['has_discount'])
                        <s>${{ number_format($item['original_price'], 2) }}</s>
                        <strong>${{ number_format($item['price'], 2) }}</strong>
                        <span class="ci-badge">-{{ $item['discount_percent'] }}%</span>
                    @else
                        <strong>${{ number_format($item['price'], 2) }}</strong>
                    @endif
                </div>
            </div>
            <div class="ci-qty">
                <form method="POST" action="{{ route('cart.update') }}">
                    @csrf
                    <input type="hidden" name="index" value="{{ $index }}">
                    <button class="qty-btn" type="submit" name="action" value="decrement"><i class="bi bi-dash"></i></button>
                </form>
                <span class="qty-val">{{ $item['quantity'] }}</span>
                <form method="POST" action="{{ route('cart.update') }}">
                    @csrf
                    <input type="hidden" name="index" value="{{ $index }}">
                    <button class="qty-btn" type="submit" name="action" value="increment"><i class="bi bi-plus"></i></button>
                </form>
            </div>
            <div class="ci-total">${{ number_format($item['price'] * $item['quantity'], 2) }}</div>
            <form method="POST" action="{{ route('cart.remove') }}">
                @csrf
                <input type="hidden" name="index" value="{{ $index }}">
                <button class="ci-del" type="submit"><i class="bi bi-trash3"></i></button>
            </form>
        </div>
        @endforeach
    </div>
</div>

{{-- RIGHT: Summary + Checkout --}}
<div style="display:flex;flex-direction:column;gap:20px;">

    {{-- Order Summary --}}
    <div class="cp">
        <div class="cp-head">
            <div class="cp-head-icon" style="background:linear-gradient(135deg,#0f172a,#1e3a5f)"><i class="bi bi-receipt"></i></div>
            <div><h5 data-shop-i18n="order_summary">Order Summary</h5></div>
        </div>
        <div class="cp-body" style="padding-top:16px;padding-bottom:20px;">
            <div class="sum-row"><span data-shop-i18n="subtotal">Subtotal</span> ({{ $itemCount }} items)<span>${{ number_format($subtotal, 2) }}</span></div>
            <div class="sum-row"><span data-shop-i18n="delivery">Delivery</span><span style="color:#16a34a;font-weight:600;" data-shop-i18n="free">Free</span></div>
            @if($originalSubtotal - $subtotal > 0.01)
            <div class="sum-row saved"><span data-shop-i18n="discount">Discount</span><span>-${{ number_format($originalSubtotal - $subtotal, 2) }}</span></div>
            @endif
            <div class="sum-row total"><span data-shop-i18n="total">Total</span><span style="color:#c97b3a;">${{ number_format($total, 2) }}</span></div>
        </div>
    </div>

    {{-- Checkout --}}
    <div class="cp">
        <div class="cp-head">
            <div class="cp-head-icon" style="background:linear-gradient(135deg,#16a34a,#22c55e)"><i class="bi bi-bag-check"></i></div>
            <div><h5 data-shop-i18n="checkout">Checkout</h5></div>
        </div>
        <div class="cp-body" style="padding-top:20px;padding-bottom:24px;">
        @auth
            <form method="POST" action="{{ route('cart.checkout') }}" id="checkoutForm">
                @csrf
                <p style="font-size:.82rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px;" data-shop-i18n="order_type">Order Type</p>
                <div class="ot-grid" style="grid-template-columns:1fr 1fr;">
                    <label class="ot-card active" for="type_dine">
                        <input type="radio" name="order_type" id="type_dine" value="dine_in" checked hidden>
                        <i class="bi bi-cup-hot-fill"></i><span data-shop-i18n="dine_in">Dine In</span>
                    </label>
                    <label class="ot-card" for="type_del">
                        <input type="radio" name="order_type" id="type_del" value="delivery" hidden>
                        <i class="bi bi-bicycle"></i><span data-shop-i18n="delivery_opt">Delivery</span>
                    </label>
                </div>

                <div id="fields_dine_in">
                    <label class="cf-label"><span data-shop-i18n="table_number">Table Number</span> <span style="color:#e11d48;">*</span></label>
                    <input type="text" name="table_number" id="field_table" class="cf-input mb-3" placeholder="e.g. Table 5, Counter" required>
                </div>
                <div id="fields_takeaway" style="display:none;"></div>
                <div id="fields_delivery" style="display:none;">
                    <label class="cf-label">Phone Number <span style="color:#e11d48;">*</span></label>
                    <input type="text" name="phone_delivery" id="field_phone" class="cf-input mb-3" placeholder="Your phone number" disabled>
                    <label class="cf-label">Delivery Address <span style="color:#e11d48;">*</span></label>
                    <div style="position:relative;">
                        <input type="text" name="address" id="deliveryAddress" class="cf-input" placeholder="Your delivery address" style="padding-right:44px;" disabled>
                        <button type="button" id="locBtn" onclick="getMyLocation()"
                                title="Use my current location"
                                style="position:absolute;right:8px;top:50%;transform:translateY(-50%);
                                       width:30px;height:30px;border-radius:8px;border:none;
                                       background:var(--primary,#1f6fff);color:#fff;cursor:pointer;
                                       display:flex;align-items:center;justify-content:center;font-size:.85rem;
                                       transition:opacity .2s;flex-shrink:0;">
                            <i class="bi bi-geo-alt-fill" id="locIcon"></i>
                        </button>
                    </div>
                    <div id="locStatus" style="font-size:.75rem;color:var(--text-muted);margin-top:5px;min-height:18px;"></div>
                    <div style="margin-bottom:12px;"></div>
                </div>

                <p style="font-size:.82rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:12px;margin-top:4px;" data-shop-i18n="payment_method">Payment Method</p>
                <div class="pm-grid" style="grid-template-columns:1fr;">
                    <label class="pm-card active" for="pay_qr">
                        <input type="radio" name="payment_method" id="pay_qr" value="qr" checked hidden>
                        <i class="bi bi-qr-code-scan"></i><span data-shop-i18n="qr_pay">QR Pay</span>
                    </label>
                </div>

                {{-- QR: open currency picker then QR modal --}}
                <button type="button" class="btn-place" id="btn-qr-place" style="background:linear-gradient(135deg,#0a3d1f,#16a34a);"
                        onclick="cartOpenCurrencyPicker()">
                    <i class="bi bi-qr-code-scan me-2"></i>Pay with QR &mdash; ${{ number_format($total, 2) }}
                </button>
            </form>
        @else
            <p style="font-size:.88rem;color:var(--text-muted);margin-bottom:16px;">Please login to complete your purchase.</p>
            <a href="#" class="btn-place text-center text-decoration-none d-block"
               data-bs-toggle="modal" data-bs-target="#authModal" data-auth-open="login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login to Checkout
            </a>
        @endauth
        </div>
    </div>

</div>{{-- end right --}}
</div>{{-- end grid --}}

@else
{{-- Empty Cart --}}
<div class="cp">
    <div class="cart-empty">
        <div class="cart-empty-icon"><i class="bi bi-cart-x"></i></div>
        <h4 data-shop-i18n="your_cart_is_empty">Your cart is empty</h4>
        <p data-shop-i18n="cart_empty_desc">Looks like you haven't added anything yet.</p>
        <a href="{{ url('/home') }}" class="btn-shop"><i class="bi bi-arrow-left"></i><span data-shop-i18n="continue_shopping">Continue Shopping</span></a>
    </div>
</div>
@endif

</div>
</div>

{{-- Cart Currency Picker --}}
<div id="cartCurrencyOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:10002;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;width:92%;max-width:320px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.3);">
    <div style="background:linear-gradient(135deg,#0a3d1f,#16a34a);padding:18px 20px;text-align:center;position:relative;">
      <button onclick="document.getElementById('cartCurrencyOverlay').style.display='none'" style="position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:.9rem;"><i class="bi bi-x-lg"></i></button>
      <h5 style="color:#fff;margin:0;font-weight:800;"><i class="bi bi-qr-code-scan me-2"></i>Choose Currency</h5>
      <p style="color:rgba(255,255,255,.75);font-size:.78rem;margin:4px 0 0;">Select payment currency for QR</p>
    </div>
    <div style="padding:20px;display:flex;flex-direction:column;gap:12px;">
      <button onclick="cartPickCurrency('USD')"
              style="display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:14px;border:2px solid #d1fae5;background:#f0fdf4;cursor:pointer;text-align:left;"
              onmouseover="this.style.borderColor='#16a34a';this.style.background='#dcfce7'"
              onmouseout="this.style.borderColor='#d1fae5';this.style.background='#f0fdf4'">
        <span style="font-size:1.8rem;">🇺🇸</span>
        <div><div style="font-weight:800;font-size:.95rem;color:#1a202c;">USD</div><div style="font-size:.78rem;color:#718096;">US Dollar</div></div>
        <span style="margin-left:auto;font-weight:700;color:#16a34a;font-size:.85rem;">$ Dollar</span>
      </button>
      <button onclick="cartPickCurrency('KHR')"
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

{{-- Cart QR Payment Modal --}}
<div id="cartQrOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:10001;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;width:92%;max-width:360px;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,.3);">
    <div style="background:linear-gradient(135deg,#0a3d1f,#16a34a);padding:18px 20px;text-align:center;position:relative;">
      <button onclick="cartCloseQr()" style="position:absolute;top:10px;right:12px;background:rgba(255,255,255,.2);border:none;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:.9rem;"><i class="bi bi-x-lg"></i></button>
      <h5 style="color:#fff;margin:0;font-weight:800;"><i class="bi bi-qr-code-scan me-2"></i>Scan to Pay</h5>
    </div>
    <div style="padding:20px;text-align:center;">
      <div style="display:inline-block;padding:10px;background:#fff;border-radius:12px;border:2px solid #d1fae5;margin-bottom:14px;">
        <img id="cartQrImg" src="" width="200" height="300" style="display:block;border-radius:8px;" alt="QR Code">
      </div>
      <div style="background:#f0fdf4;border-radius:10px;padding:10px 14px;margin-bottom:12px;text-align:left;font-size:.83rem;">
        <div style="display:flex;justify-content:space-between;"><span>Total</span><strong id="cartQrTotal" style="color:#16a34a;">${{ number_format($total,2) }}</strong></div>
      </div>
      {{-- Countdown --}}
      <div id="cartQrCountdownWrap" style="display:none;margin-bottom:10px;">
        <div style="display:flex;align-items:center;justify-content:center;gap:8px;font-size:.82rem;color:#6b7280;">
          <i class="bi bi-clock"></i><span>Expires in</span>
          <span id="cartQrCountdown" style="font-weight:700;font-size:.95rem;color:#b45309;min-width:36px;">2:00</span>
        </div>
        <div style="height:4px;background:#e5e7eb;border-radius:4px;margin-top:6px;overflow:hidden;">
          <div id="cartQrCountdownBar" style="height:100%;width:100%;background:#16a34a;border-radius:4px;transition:width .9s linear;"></div>
        </div>
      </div>
      <div id="cartQrStatusBadge" style="padding:8px 14px;border-radius:8px;font-size:.83rem;font-weight:600;margin-bottom:10px;background:#fef3c7;color:#b45309;">
        <span id="cartQrStatus">Generating QR...</span>
      </div>
      <button onclick="cartCloseQr()" style="width:100%;padding:10px;border-radius:10px;border:1.5px solid #d1fae5;background:transparent;color:#6b7280;font-weight:600;cursor:pointer;">
        <i class="bi bi-x-circle me-1"></i>Cancel
      </button>
    </div>
  </div>
</div>

{{-- Receipt Modal --}}
<div class="receipt-overlay" id="receiptOverlay">
    <div class="receipt-box">
        <button class="receipt-close" id="receiptClose" aria-label="Close">&times;</button>
        <div class="receipt-print-only">
            <div class="receipt-brand">Sassy Latte</div>
            <div class="receipt-subtitle">Order Receipt</div>
        </div>
        <div class="receipt-body-print">
            <div class="receipt-title"><i class="bi bi-receipt"></i> Payment Receipt</div>
            <div class="receipt-meta">
                <div>Order: <span id="receiptOrderNumber"></span></div>
                <div>Date: <span id="receiptDate"></span></div>
                <div>Type: <span id="receiptType"></span></div>
                <div>Customer: <span id="receiptCustomer"></span></div>
            </div>
            <div class="receipt-section-title">Order Details</div>
            <div class="receipt-print-line" id="receiptOrderNumberPrint"></div>
            <div class="receipt-print-line" id="receiptDatePrint"></div>
            <div class="receipt-print-line" id="receiptTypePrint"></div>
            <div class="receipt-print-line receipt-print-status">Completed</div>
            <div class="receipt-section-title">Customer Information</div>
            <div class="receipt-print-line" id="receiptCustomerPrint"></div>
            <div class="receipt-print-divider"></div>
            <div class="receipt-items" id="receiptItems"></div>
            <div class="receipt-total"><span>Total</span><span id="receiptTotal"></span></div>
            <div class="receipt-actions">
                <button class="receipt-btn ghost" id="receiptPrint">Print</button>
                <button class="receipt-btn primary" id="receiptDone">Done</button>
            </div>
        </div>
    </div>
</div>

<script>
// Order type toggle
document.querySelectorAll('input[name="order_type"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.ot-card').forEach(function(c) { c.classList.remove('active'); });
        this.closest('.ot-card').classList.add('active');
        var isDine    = this.value === 'dine_in';
        var isDelivery = this.value === 'delivery';
        document.getElementById('fields_dine_in').style.display   = isDine     ? '' : 'none';
        document.getElementById('fields_delivery').style.display   = isDelivery ? '' : 'none';
        // Toggle required/disabled so browser validation only fires on visible fields
        document.getElementById('field_table').required  = isDine;
        document.getElementById('field_table').disabled  = !isDine;
        document.getElementById('field_phone').required  = isDelivery;
        document.getElementById('field_phone').disabled  = !isDelivery;
        document.getElementById('deliveryAddress').required = isDelivery;
        document.getElementById('deliveryAddress').disabled = !isDelivery;
    });
});

var csrfToken = '{{ csrf_token() }}';
var receiptRedirect = null;

function showReceiptPopup(receipt) {
    var orderLabel = receipt.order_number || (receipt.order_id ? ('#' + receipt.order_id) : '');
    document.getElementById('receiptOrderNumber').textContent = orderLabel;
    document.getElementById('receiptDate').textContent = receipt.created_at || '';
    document.getElementById('receiptType').textContent = (receipt.order_type || '').replace('_', ' ');
    document.getElementById('receiptCustomer').textContent = receipt.customer_name || 'Customer';
    document.getElementById('receiptTotal').textContent = '$' + (receipt.total || '0.00');
    var orderPrint = document.getElementById('receiptOrderNumberPrint');
    if (orderPrint) orderPrint.textContent = orderLabel;
    var datePrint = document.getElementById('receiptDatePrint');
    if (datePrint) datePrint.textContent = receipt.created_at || '';
    var typePrint = document.getElementById('receiptTypePrint');
    if (typePrint) typePrint.textContent = (receipt.order_type || '').replace('_', ' ');
    var custPrint = document.getElementById('receiptCustomerPrint');
    if (custPrint) custPrint.textContent = receipt.customer_name || 'Customer';

    var itemsEl = document.getElementById('receiptItems');
    itemsEl.innerHTML = '';
    if (Array.isArray(receipt.items) && receipt.items.length) {
        receipt.items.forEach(function(item) {
            var row = document.createElement('div');
            row.className = 'receipt-item';

            var left = document.createElement('div');
            left.textContent = item.name || 'Item';
            var meta = document.createElement('small');
            meta.textContent = ' x' + (item.qty || 1);
            left.appendChild(document.createTextNode(' '));
            left.appendChild(meta);

            var right = document.createElement('div');
            var price = parseFloat(item.price || 0);
            var orig = parseFloat(item.original_price || price);
            right.textContent = '$' + (item.subtotal || item.price || '0.00');
            if (orig > price) {
                var old = document.createElement('span');
                old.className = 'receipt-price-old';
                old.textContent = '$' + orig.toFixed(2);
                right.appendChild(old);
            }

            row.appendChild(left);
            row.appendChild(right);
            itemsEl.appendChild(row);
        });
    } else {
        var empty = document.createElement('div');
        empty.className = 'receipt-item';
        empty.textContent = 'No items found.';
        itemsEl.appendChild(empty);
    }

    document.getElementById('receiptOverlay').classList.add('show');
}

function formatReceiptNow() {
    var d = new Date();
    return d.toLocaleString('en-US', {
        year: 'numeric', month: 'short', day: '2-digit',
        hour: '2-digit', minute: '2-digit'
    });
}

function closeReceipt() {
    document.getElementById('receiptOverlay').classList.remove('show');
    if (receiptRedirect) {
        window.location.href = receiptRedirect;
    }
}

document.getElementById('receiptClose').addEventListener('click', closeReceipt);
document.getElementById('receiptDone').addEventListener('click', closeReceipt);
document.getElementById('receiptPrint').addEventListener('click', function() { window.print(); });

var serverReceipt = @json(session('receipt'));
if (serverReceipt) {
    receiptRedirect = '{{ url('/home') }}';
    showReceiptPopup(serverReceipt);
}

// ── Real location ────────────────────────────────────────────────────────────
function getMyLocation() {
    var btn  = document.getElementById('locBtn');
    var icon = document.getElementById('locIcon');
    var status = document.getElementById('locStatus');

    if (!navigator.geolocation) {
        status.textContent = '⚠️ Geolocation not supported by your browser.';
        return;
    }

    // Spinner state
    btn.disabled = true;
    icon.className = 'bi bi-arrow-repeat';
    icon.style.animation = 'spin .8s linear infinite';
    status.textContent = 'Getting your location...';

    navigator.geolocation.getCurrentPosition(
        function(pos) {
            var lat = pos.coords.latitude;
            var lng = pos.coords.longitude;
            status.textContent = 'Resolving address...';

            // Nominatim reverse geocode (free, no API key)
            fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lat + '&lon=' + lng, {
                headers: { 'Accept-Language': 'en' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var addr = data.display_name || (lat.toFixed(5) + ', ' + lng.toFixed(5));
                document.getElementById('deliveryAddress').value = addr;
                icon.className = 'bi bi-check-lg';
                icon.style.animation = '';
                btn.style.background = '#16a34a';
                status.innerHTML = '<i class="bi bi-geo-alt-fill" style="color:#16a34a;"></i> Location detected';
                btn.disabled = false;
            })
            .catch(function() {
                // Fallback: just use coordinates
                document.getElementById('deliveryAddress').value = lat.toFixed(6) + ', ' + lng.toFixed(6);
                icon.className = 'bi bi-geo-alt-fill';
                icon.style.animation = '';
                btn.disabled = false;
                status.textContent = '📍 Coordinates used (address lookup failed)';
            });
        },
        function(err) {
            icon.className = 'bi bi-geo-alt-fill';
            icon.style.animation = '';
            btn.disabled = false;
            var msgs = {
                1: '🔒 Location permission denied. Please allow access in your browser.',
                2: '📡 Location unavailable. Check your GPS/network.',
                3: '⏱️ Location request timed out. Try again.',
            };
            status.textContent = msgs[err.code] || '❌ Could not get location.';
        },
        { timeout: 10000, enableHighAccuracy: true }
    );
}

// CSS spin animation
(function() {
    var s = document.createElement('style');
    s.textContent = '@keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }';
    document.head.appendChild(s);
})();

// ── Cart QR Payment ──────────────────────────────────────────────────────────
var _cqPoll = null, _cqCountdown = null, _cqPaymentId = null, _cqTotalSecs = 120;

function cartOpenCurrencyPicker() {
    // Validate required fields before allowing QR
    var orderType = document.querySelector('input[name="order_type"]:checked').value;
    if (orderType === 'dine_in') {
        var table = document.getElementById('field_table');
        if (!table.value.trim()) {
            table.focus();
            table.style.borderColor = '#e11d48';
            table.placeholder = 'Please enter table number';
            setTimeout(function(){ table.style.borderColor = ''; }, 2500);
            return;
        }
    } else if (orderType === 'delivery') {
        var phone = document.getElementById('field_phone');
        var addr  = document.getElementById('deliveryAddress');
        if (!phone.value.trim()) {
            phone.focus();
            phone.style.borderColor = '#e11d48';
            phone.placeholder = 'Phone number is required';
            setTimeout(function(){ phone.style.borderColor = ''; }, 2500);
            return;
        }
        if (!addr.value.trim()) {
            addr.focus();
            addr.style.borderColor = '#e11d48';
            addr.placeholder = 'Delivery address is required';
            setTimeout(function(){ addr.style.borderColor = ''; }, 2500);
            return;
        }
    }
    document.getElementById('cartCurrencyOverlay').style.display = 'flex';
}

function cartPickCurrency(currency) {
    document.getElementById('cartCurrencyOverlay').style.display = 'none';
    cartOpenQr(currency);
}

function cartOpenQr(currency) {
    currency = currency || 'USD';
    const KHR_RATE = 4100;
    const baseAmount = {{ $total }};
    const qrAmount = currency === 'KHR' ? Math.round(baseAmount * KHR_RATE) : baseAmount;
    const symbol = currency === 'KHR' ? '៛' : '$';
    const displayAmt = currency === 'KHR' ? symbol + qrAmount.toLocaleString() + ' KHR' : symbol + baseAmount.toFixed(2) + ' USD';

    document.getElementById('cartQrImg').src = '';
    document.getElementById('cartQrCountdownWrap').style.display = 'none';
    _cartSetStatus('waiting', 'Generating QR...');
    document.getElementById('cartQrOverlay').style.display = 'flex';
    // Update total display
    var totalEl = document.getElementById('cartQrTotal');
    if (totalEl) totalEl.textContent = displayAmt;

    fetch('{{ route("khqr.generate") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ amount: qrAmount, currency: currency, bill_number: 'CART-' + Date.now().toString(36).toUpperCase() })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) { _cartSetStatus('error', 'Failed: ' + (data.message || 'error')); return; }
        _cqPaymentId = data.payment_id;
        document.getElementById('cartQrImg').src = 'data:image/png;base64,' + data.qr_svg;
        _cartSetStatus('waiting', 'Waiting for payment...');
        _cartStartCountdown();
        if (_cqPoll) clearInterval(_cqPoll);
        _cqPoll = setInterval(_cartPollQr, 3000);
    })
    .catch(() => _cartSetStatus('error', 'Network error'));
}

function _cartPollQr() {
    if (!_cqPaymentId) return;
    fetch('{{ route("khqr.check-by-id") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ payment_id: _cqPaymentId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.paid) {
            clearInterval(_cqPoll); _cqPoll = null;
            if (_cqCountdown) { clearInterval(_cqCountdown); _cqCountdown = null; }
            _cartSetStatus('success', '✅ Payment received!');
            setTimeout(function() {
                cartCloseQr();
                document.getElementById('checkoutForm').submit();
            }, 1200);
        }
    })
    .catch(() => {});
}

function _cartStartCountdown() {
    var remaining = _cqTotalSecs;
    document.getElementById('cartQrCountdownWrap').style.display = 'block';
    _cartUpdateCountdown(remaining);
    if (_cqCountdown) clearInterval(_cqCountdown);
    _cqCountdown = setInterval(function() {
        remaining--;
        _cartUpdateCountdown(remaining);
        if (remaining <= 0) {
            clearInterval(_cqCountdown); _cqCountdown = null;
            if (_cqPoll) { clearInterval(_cqPoll); _cqPoll = null; }
            _cartSetStatus('error', '⏰ QR expired. Please try again.');
            document.getElementById('cartQrCountdownBar').style.width = '0%';
            setTimeout(cartCloseQr, 2000);
        }
    }, 1000);
}

function _cartUpdateCountdown(remaining) {
    var m = Math.floor(remaining / 60), s = remaining % 60;
    document.getElementById('cartQrCountdown').textContent = m + ':' + (s < 10 ? '0' : '') + s;
    var pct = (remaining / _cqTotalSecs) * 100;
    var bar = document.getElementById('cartQrCountdownBar');
    bar.style.width = pct + '%';
    bar.style.background = pct > 50 ? '#16a34a' : pct > 20 ? '#f59e0b' : '#ef4444';
}

function _cartSetStatus(type, msg) {
    document.getElementById('cartQrStatus').textContent = msg;
    var colors = { waiting: ['#fef3c7','#b45309'], success: ['#dcfce7','#16a34a'], error: ['#fee2e2','#dc2626'] };
    var c = colors[type] || colors.waiting;
    document.getElementById('cartQrStatusBadge').style.background = c[0];
    document.getElementById('cartQrStatusBadge').style.color = c[1];
}

function cartCloseQr() {
    document.getElementById('cartQrOverlay').style.display = 'none';
    if (_cqPoll) { clearInterval(_cqPoll); _cqPoll = null; }
    if (_cqCountdown) { clearInterval(_cqCountdown); _cqCountdown = null; }
    document.getElementById('cartQrCountdownWrap').style.display = 'none';
    _cqPaymentId = null;
}
</script>
@endsection
