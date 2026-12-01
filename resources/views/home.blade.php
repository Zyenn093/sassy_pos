@extends('master')
@section('title', 'Sassy Latte - Cafe Shop')
@section('cs')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    * { font-family: 'Inter', sans-serif; }

    body { background: #f9fafb; }

    /* ── HERO SLIDESHOW ── */
    .hero-slideshow {
        position: relative;
        border-radius: 24px;
        overflow: hidden;
        height: 460px;
        margin-bottom: 48px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.18);
    }
    .slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.9s ease;
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        padding: 0 64px;
    }
    .slide.active { opacity: 1; }
    .slide-1 { background: linear-gradient(120deg,rgba(10,10,20,.82) 40%,rgba(30,58,138,.6)),url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1600&q=80') center/cover; }
    .slide-2 { background: linear-gradient(120deg,rgba(10,10,20,.82) 40%,rgba(6,95,70,.6)),url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1600&q=80') center/cover; }
    .slide-3 { background: linear-gradient(120deg,rgba(10,10,20,.82) 40%,rgba(88,28,135,.6)),url('https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=1600&q=80') center/cover; }
    .slide-content { color:#fff; max-width:560px; z-index:2; }
    .slide-tag {
        display:inline-flex; align-items:center; gap:6px;
        background:rgba(255,255,255,.12); backdrop-filter:blur(12px);
        border:1px solid rgba(255,255,255,.25); color:#fff;
        padding:6px 16px; border-radius:50px; font-size:.78rem;
        font-weight:600; letter-spacing:.8px; text-transform:uppercase; margin-bottom:18px;
    }
    .slide-content h1 { font-size:3rem; font-weight:800; line-height:1.15; margin-bottom:14px; text-shadow:0 2px 12px rgba(0,0,0,.3); }
    .slide-content p { font-size:1.05rem; opacity:.88; margin-bottom:28px; line-height:1.65; }
    .slide-cta {
        display:inline-flex; align-items:center; gap:8px;
        background:#fff; color:#111827; padding:13px 28px;
        border-radius:50px; font-weight:700; font-size:.92rem;
        text-decoration:none; transition:all .3s ease;
        box-shadow:0 8px 24px rgba(0,0,0,.2);
    }
    .slide-cta:hover { transform:translateY(-3px); box-shadow:0 14px 32px rgba(0,0,0,.28); color:#111827; }
    .slide-dots { position:absolute; bottom:22px; left:50%; transform:translateX(-50%); display:flex; gap:8px; z-index:10; }
    .slide-dot { width:9px; height:9px; border-radius:50%; background:rgba(255,255,255,.35); border:none; cursor:pointer; transition:all .3s; padding:0; }
    .slide-dot.active { background:#fff; width:26px; border-radius:5px; }
    .slide-arrow {
        position:absolute; top:50%; transform:translateY(-50%);
        background:rgba(255,255,255,.12); backdrop-filter:blur(10px);
        border:1px solid rgba(255,255,255,.25); color:#fff;
        width:44px; height:44px; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        cursor:pointer; transition:all .3s; z-index:10; font-size:1rem;
    }
    .slide-arrow:hover { background:rgba(255,255,255,.25); transform:translateY(-50%) scale(1.08); }
    .slide-arrow.prev { left:20px; }
    .slide-arrow.next { right:20px; }

    /* Search inside hero */
    .hero-search {
        position:absolute; bottom:28px; right:32px;
        display:flex; background:#fff; border-radius:50px;
        padding:5px; box-shadow:0 8px 28px rgba(0,0,0,.22); width:300px;
    }
    .hero-search input {
        border:none; background:transparent; padding:9px 18px;
        flex:1; font-size:.88rem; outline:none; color:#111827;
    }
    .hero-search button {
        background:#111827; border:none; border-radius:50px;
        padding:9px 20px; color:#fff; font-weight:600;
        font-size:.82rem; cursor:pointer; transition:all .3s;
        white-space:nowrap;
    }
    .hero-search button:hover { background:#374151; }

    /* ── SECTION HEADER ── */
    .section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:28px; }
    .section-header h2 { font-size:1.6rem; font-weight:800; color:#111827; margin:0; }
    .section-header h2 span { color:#14b8a6; }

    /* ── CATEGORY PILLS ── */
    .category-strip { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:36px; }
    .cat-pill {
        padding:9px 22px; border-radius:50px; font-size:.85rem; font-weight:600;
        border:2px solid #e5e7eb; background:#fff; color:#6b7280;
        text-decoration:none; transition:all .25s ease; cursor:pointer;
    }
    .cat-pill:hover, .cat-pill.active {
        background:#111827; color:#fff; border-color:#111827;
        transform:translateY(-2px); box-shadow:0 6px 16px rgba(17,24,39,.2);
    }

    /* ── PRODUCT CARD ── */
    .product-card {
        background:#fff; border-radius:20px; overflow:hidden;
        box-shadow:0 2px 12px rgba(0,0,0,.06); transition:all .35s ease;
        height:100%; display:flex; flex-direction:column; border:1px solid #f3f4f6;
    }
    .product-card:hover { transform:translateY(-8px); box-shadow:0 16px 40px rgba(0,0,0,.12); }

    /* ── SCROLL REVEAL ── */
    .reveal-card {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 0.55s ease, transform 0.55s ease;
    }
    .reveal-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    /* stagger delay per column position */
    .reveal-card:nth-child(2) { transition-delay: 0.08s; }
    .reveal-card:nth-child(3) { transition-delay: 0.16s; }
    .reveal-card:nth-child(4) { transition-delay: 0.24s; }
    .reveal-card:nth-child(5) { transition-delay: 0.08s; }
    .reveal-card:nth-child(6) { transition-delay: 0.16s; }
    .reveal-card:nth-child(7) { transition-delay: 0.24s; }
    .reveal-card:nth-child(8) { transition-delay: 0.08s; }
    .product-img-wrap { position:relative; overflow:hidden; height:210px; background:#f3f4f6; }
    .product-img-wrap img { width:100%; height:100%; object-fit:cover; transition:transform .4s ease; }
    .product-card:hover .product-img-wrap img { transform:scale(1.07); }
    .cat-badge {
        position:absolute; top:12px; left:12px;
        background:rgba(17,24,39,.75); backdrop-filter:blur(8px);
        color:#fff; padding:4px 12px; border-radius:50px;
        font-size:.7rem; font-weight:600; z-index:2;
    }
    .stock-badge {
        position:absolute; top:12px; right:12px;
        padding:4px 12px; border-radius:50px;
        font-size:.7rem; font-weight:700; z-index:2;
    }
    .stock-badge.in-stock { background:#d1fae5; color:#065f46; }
    .stock-badge.low-stock { background:#fef3c7; color:#92400e; }
    .stock-badge.out-of-stock { background:#fee2e2; color:#991b1b; }
    .card-body { padding:18px 20px 20px; flex:1; display:flex; flex-direction:column; }
    .card-body h5 { font-size:1rem; font-weight:700; color:#111827; margin-bottom:6px; }
    .card-body .desc { font-size:.82rem; color:#9ca3af; line-height:1.5; flex:1; margin-bottom:14px; }
    .card-footer-row { display:flex; align-items:center; justify-content:space-between; }
    .product-price { font-size:1.25rem; font-weight:800; color:#111827; }
    .btn-add {
        display:inline-flex; align-items:center; gap:6px;
        background:#111827; color:#fff; border:none;
        padding:9px 18px; border-radius:50px; font-size:.82rem;
        font-weight:600; cursor:pointer; transition:all .3s;
    }
    .btn-add:hover:not(:disabled) { background:#374151; transform:translateY(-2px); box-shadow:0 6px 16px rgba(17,24,39,.25); }
    .btn-add:disabled { background:#e5e7eb; color:#9ca3af; cursor:not-allowed; }

    /* ── EMPTY STATE ── */
    .empty-state { text-align:center; padding:80px 20px; }
    .empty-state i { font-size:4rem; color:#d1d5db; display:block; margin-bottom:16px; }
    .empty-state h4 { color:#6b7280; font-weight:600; margin-bottom:8px; }
    .empty-state p { color:#9ca3af; font-size:.9rem; }

    /* ── PAGINATION ── */
    .pagination-wrapper { margin-top:48px; display:flex; justify-content:center; }
    .pagination-wrapper .page-link { border:none; border-radius:10px; margin:0 3px; color:#6b7280; padding:10px 16px; font-weight:500; }
    .pagination-wrapper .page-item.active .page-link { background:#111827; color:#fff; }

    /* ── STAR RATING ── */
    .star-row { display:flex; align-items:center; gap:5px; margin-bottom:10px; }
    .stars { display:inline-flex; gap:2px; cursor:pointer; }
    .star { font-size:.95rem; color:#d1d5db; transition:color .15s, transform .15s; line-height:1; user-select:none; }
    .star.filled { color:#f59e0b; }
    .stars .star:hover,
    .stars .star:hover ~ .star { color:#d1d5db; }
    .stars:hover .star { color:#f59e0b; }
    .stars:hover .star:hover ~ .star { color:#d1d5db; }
    .rating-count { font-size:.75rem; color:#9ca3af; }

    /* ── TOAST ── */
    .toast-notification {
        position:fixed; bottom:24px; right:24px; background:#fff;
        border-radius:14px; padding:14px 22px; min-width:240px;
        box-shadow:0 12px 40px rgba(0,0,0,.14);
        transform:translateY(80px); opacity:0; transition:all .35s ease; z-index:9999;
        display:flex; align-items:center; gap:10px; font-weight:500; font-size:.9rem;
    }
    .toast-notification.show { transform:translateY(0); opacity:1; }
    .toast-notification.success { border-left:4px solid #10b981; }
    .toast-notification.error { border-left:4px solid #ef4444; }
    .toast-notification.success::before { content:'✓'; color:#10b981; font-weight:800; }
    .toast-notification.error::before { content:'✕'; color:#ef4444; font-weight:800; }
</style>
@endsection

@section('content')
<div class="container py-4">

    {{-- ── HERO SLIDESHOW ── --}}
    <div class="hero-slideshow">
        <div class="slide slide-1 active">
            <div class="slide-content">
                <div class="slide-tag">☕ Premium Coffee</div>
                <h1>Welcome to<br>Sassy Latte</h1>
                <p>Handcrafted beverages and fresh baked goods made with love every single day.</p>
                <a href="#products" class="slide-cta"><i class="bi bi-cup-hot"></i> Explore Menu</a>
            </div>
        </div>
        <div class="slide slide-2">
            <div class="slide-content">
                <div class="slide-tag">🍵 Fresh Daily</div>
                <h1>Brewed with<br>Passion</h1>
                <p>Every cup crafted with the finest ingredients sourced from around the world.</p>
                <a href="#products" class="slide-cta"><i class="bi bi-star"></i> View Specials</a>
            </div>
        </div>
        <div class="slide slide-3">
            <div class="slide-content">
                <div class="slide-tag">🎁 Member Deals</div>
                <h1>Taste the<br>Difference</h1>
                <p>Sign up today and enjoy exclusive member discounts on all your favorites.</p>
                <a href="#products" class="slide-cta"><i class="bi bi-bag-heart"></i> Order Now</a>
            </div>
        </div>

        <button class="slide-arrow prev" onclick="changeSlide(-1)"><i class="bi bi-chevron-left"></i></button>
        <button class="slide-arrow next" onclick="changeSlide(1)"><i class="bi bi-chevron-right"></i></button>
        <div class="slide-dots">
            <button class="slide-dot active" onclick="goToSlide(0)"></button>
            <button class="slide-dot" onclick="goToSlide(1)"></button>
            <button class="slide-dot" onclick="goToSlide(2)"></button>
        </div>

        <div class="hero-search">
            <input type="text" id="searchInput" placeholder="Search products..." value="{{ request('search') }}" autocomplete="off" data-shop-i18n-placeholder="search">
            <button type="button" onclick="clearSearch()">Clear</button>
        </div>
    </div>

    {{-- ── CATEGORY FILTER ── --}}
    @if(isset($categories) && $categories->count() > 0)
    <input type="hidden" id="categoryInput" value="{{ request('category') }}">
    <div class="category-strip">
        <button class="cat-pill {{ !request('category') ? 'active' : '' }}" data-cat="" onclick="filterCat(this, '')" data-shop-i18n="all">All</button>
        @foreach($categories as $cat)
            <button class="cat-pill {{ request('category') == $cat->id ? 'active' : '' }}" data-cat="{{ $cat->id }}" data-name-en="{{ $cat->name }}" onclick="filterCat(this, '{{ $cat->id }}')">
                {{ $cat->name }}
            </button>
        @endforeach
    </div>
    @endif

    {{-- ── PRODUCTS ── --}}
    <div class="section-header" id="products">
        <h2 data-shop-i18n="category" style="font-size:.75rem;font-weight:700;letter-spacing:.1em;color:#9ca3af;">CATEGORY</h2>
    </div>

    <div id="productsContainer">
    @if(isset($products) && $products->count())
        <div class="row g-4" id="productGrid">
            @foreach($products as $product)
            <div class="col-sm-6 col-lg-4 col-xl-3 reveal-card">
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" onerror="this.src='{{ asset('products/placeholder.svg') }}'">

                        @if($product->cat_id && isset($categories))
                            @php $cn = $categories->firstWhere('id', $product->cat_id); @endphp
                            @if($cn)<span class="cat-badge">{{ $cn->name }}</span>@endif
                        @endif

                        @if(!$product->qty || $product->qty <= 0)
                            <span class="stock-badge out-of-stock">Out of Stock</span>
                        @elseif($product->qty <= 10)
                            <span class="stock-badge low-stock">Low Stock</span>
                        @else
                            <span class="stock-badge in-stock">In Stock</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <p class="desc">{{ \Str::limit($product->description ?? 'No description available', 70) }}</p>
                        <div class="star-row">
                            <div class="stars" data-product-id="{{ $product->id }}" onclick="rateProduct(this, event)">
                                @for($s = 1; $s <= 5; $s++)
                                    <span class="star {{ $s <= round($product->rating ?? 0) ? 'filled' : '' }}" data-star="{{ $s }}">★</span>
                                @endfor
                            </div>
                            <span class="rating-count">({{ $product->rating_count ?? 0 }})</span>
                        </div>
                        <div class="card-footer-row">
                            <div class="product-price">
                                @if($product->has_active_discount)
                                    <span style="text-decoration:line-through;color:#9ca3af;font-size:.85rem;display:block;line-height:1;">${{ number_format($product->price, 2) }}</span>
                                    <span style="color:#16a34a;">${{ number_format($product->discounted_price, 2) }}</span>
                                    <span class="badge bg-danger ms-1" style="font-size:.65rem;vertical-align:middle;">-{{ $product->discount_percent }}%</span>
                                @else
                                    ${{ number_format($product->price ?? 0, 2) }}
                                @endif
                            </div>
                            <button class="btn-add"
                                onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->qty ?? 0 }})"
                                {{ (!$product->qty || $product->qty <= 0) ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus"></i>
                                {{ (!$product->qty || $product->qty <= 0) ? 'Sold Out' : 'Add' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if(method_exists($products, 'links'))
        <div class="pagination-wrapper" id="paginationContainer">
            {{ $products->appends(request()->query())->links() }}
        </div>
        @endif
    @else
        <div class="empty-state" id="emptyState">
            <i class="bi bi-cup-hot"></i>
            <h4>{{ request('search') ? 'No results for "' . request('search') . '"' : 'No Products Available' }}</h4>
            <p>{{ request('search') ? 'Try a different search term.' : 'Check back soon!' }}</p>
            @if(request('search'))<button onclick="clearSearch()" class="btn btn-dark mt-3 rounded-pill px-4">Clear Search</button>@endif
        </div>
    @endif
    </div>
</div>

{{-- Toast --}}
<div id="toastNotification" class="toast-notification"><span id="toastMessage"></span></div>

{{-- Auth Required Modal --}}
<div class="modal fade" id="authRequiredModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold"><i class="bi bi-shield-lock me-2"></i>Login Required</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-3" style="color:#6b7280;">Please login or register to add items to your cart.</div>
            <div class="modal-footer border-0 px-4 pb-4 pt-0 gap-2">
                <a href="#" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-open="login">Login</a>
                <a href="#" class="btn btn-outline-dark rounded-pill px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#authModal" data-auth-open="register">Sign Up</a>
            </div>
        </div>
    </div>
</div>

<script>
const isAuthenticated = @json(Auth::check());

// ── Toast ──
function showToast(msg, type = 'success') {
    const t = document.getElementById('toastNotification');
    document.getElementById('toastMessage').textContent = msg;
    t.className = 'toast-notification ' + type + ' show';
    setTimeout(() => t.classList.remove('show'), 3000);
}

// ── Auth modal ──
function showAuthRequiredModal() {
    const el = document.getElementById('authRequiredModal');
    if (el && typeof bootstrap !== 'undefined') bootstrap.Modal.getOrCreateInstance(el).show();
    else showToast('Please login first.', 'error');
}

// ── Add to cart ──
async function addToCart(productId, productName, availableQty) {
    if (!isAuthenticated) { showAuthRequiredModal(); return; }
    try {
        const res = await fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: new URLSearchParams({ product_id: productId, quantity: 1 })
        });
        const data = await res.json();
        if (res.status === 401) { showAuthRequiredModal(); return; }
        if (res.status === 403) {
            showToast(data.message || 'Please verify your email first.', 'error');
            if (data.redirect) setTimeout(() => window.location.href = data.redirect, 2000);
            return;
        }
        if (!res.ok || !data.success) { showToast(data.message || 'Could not add to cart.', 'error'); return; }
        showToast(productName + ' added to cart!', 'success');
        updateCartCount(data.cart_count || 0);
    } catch { showToast('Unable to add item right now.', 'error'); }
}

function updateCartCount(n = 0) {
    document.querySelectorAll('.cart-count').forEach(el => {
        el.textContent = n;
        el.style.display = n > 0 ? 'inline-block' : 'none';
    });
}

// ── Slideshow ──
let cur = 0, autoSlide;
function startAuto() { autoSlide = setInterval(() => changeSlide(1), 5000); }
function changeSlide(dir) { goToSlide((cur + dir + 3) % 3); }
function goToSlide(i) {
    document.querySelectorAll('.slide')[cur].classList.remove('active');
    document.querySelectorAll('.slide-dot')[cur].classList.remove('active');
    cur = i;
    document.querySelectorAll('.slide')[cur].classList.add('active');
    document.querySelectorAll('.slide-dot')[cur].classList.add('active');
    clearInterval(autoSlide); startAuto();
}

// ── Search ──
let searchTimeout;
function clearSearch() {
    const si = document.getElementById('searchInput');
    if (si) si.value = '';
    const ci = document.getElementById('categoryInput');
    if (ci) ci.value = '';
    document.querySelectorAll('.cat-pill').forEach((b, i) => b.classList.toggle('active', i === 0));
    loadProducts();
}

function filterCat(btn, catId) {
    document.querySelectorAll('.cat-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const input = document.getElementById('categoryInput');
    if (input) input.value = catId;
    loadProducts();
}

function escapeHtml(s) {
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function getImgSrc(img, name) {
    return img || '{{ asset("products/placeholder.svg") }}';
}

async function loadProducts() {
    const q = document.getElementById('searchInput')?.value.trim() || '';
    const catInput = document.getElementById('categoryInput');
    const cat = catInput ? catInput.value : '';

    // No search query — fetch all products via API
    if (!q && !cat) {
        try {
            const res = await fetch('/api/products');
            const data = await res.json();
            renderProducts(data.products, '');
        } catch(e) { console.error(e); }
        return;
    }

    let url = '/api/products?';
    if (q) url += 'search=' + encodeURIComponent(q) + '&';
    if (cat) url += 'category=' + cat;
    try {
        const res = await fetch(url);
        const data = await res.json();
        renderProducts(data.products, q);
    } catch(e) { console.error(e); }
}

function renderProducts(products, q = '') {
    const container = document.getElementById('productsContainer');
    if (!products || !products.length) {
        container.innerHTML = `<div class="empty-state">
            <i class="bi bi-cup-hot"></i>
            <h4>${q ? 'No results for "' + escapeHtml(q) + '"' : 'No Products Available'}</h4>
            <p>${q ? 'Try a different search term.' : 'Check back soon!'}</p>
            ${q ? '<button onclick="clearSearch()" class="btn btn-dark mt-3 rounded-pill px-4">Clear Search</button>' : ''}
        </div>`;
        return;
    }
    const cards = products.map(p => {
        const img = getImgSrc(p.image_url, p.name);
        const stockClass = !p.qty || p.qty <= 0 ? 'out-of-stock' : p.qty <= 10 ? 'low-stock' : 'in-stock';
        const stockLabel = !p.qty || p.qty <= 0 ? 'Out of Stock' : p.qty <= 10 ? 'Low Stock' : 'In Stock';
        const disabled = (!p.qty || p.qty <= 0) ? 'disabled' : '';
        const btnLabel = (!p.qty || p.qty <= 0) ? 'Sold Out' : 'Add';
        const rating = p.rating || 0;
        const ratingCount = p.rating_count || 0;
        const starsHtml = [1,2,3,4,5].map(s =>
            '<span class="star ' + (s <= Math.round(rating) ? 'filled' : '') + '" data-star="' + s + '">&#9733;</span>'
        ).join('');
        return `<div class="col-sm-6 col-lg-4 col-xl-3 reveal-card">
            <div class="product-card">
                <div class="product-img-wrap">
                    <img src="${img}" alt="${escapeHtml(p.name)}" onerror="this.src='https://via.placeholder.com/600x400?text=No+Image'">
                    ${p.category ? `<span class="cat-badge">${escapeHtml(p.category)}</span>` : ''}
                    <span class="stock-badge ${stockClass}">${stockLabel}</span>
                </div>
                <div class="card-body">
                    <h5>${escapeHtml(p.name)}</h5>
                    <p class="desc">${p.description ? escapeHtml(p.description.substring(0,70)) + (p.description.length > 70 ? '…' : '') : 'No description available'}</p>
                    <div class="star-row">
                        <div class="stars" data-product-id="${p.id}" onclick="rateProduct(this, event)">${starsHtml}</div>
                        <span class="rating-count">(${ratingCount})</span>
                    </div>
                    <div class="card-footer-row">
                        <div class="product-price">
                            ${p.has_active_discount
                                ? `<span style="text-decoration:line-through;color:#9ca3af;font-size:.85rem;display:block;line-height:1;">$` + parseFloat(p.price).toFixed(2) + `</span><span style="color:#16a34a;">$` + parseFloat(p.discounted_price).toFixed(2) + `</span> <span class="badge bg-danger" style="font-size:.65rem;vertical-align:middle;">-${p.discount_percent}%</span>`
                                : `$` + parseFloat(p.price).toFixed(2)
                            }
                        </div>
                        <button class="btn-add" onclick="addToCart(${p.id},'${escapeHtml(p.name).replace(/'/g,"\\'")}',${p.qty||0})" ${disabled}>
                            <i class="bi bi-cart-plus"></i> ${btnLabel}
                        </button>
                    </div>
                </div>
            </div>
        </div>`;
    }).join('');
    container.innerHTML = `<div class="row g-4" id="productGrid">${cards}</div>`;
    observeCards();
}

document.addEventListener('DOMContentLoaded', function () {
    startAuto();
    const si = document.getElementById('searchInput');
    if (si) {
        // If there's already a search value (e.g. from URL), trigger search
        if (si.value.trim()) {
            loadProducts();
        }
        si.addEventListener('input', () => { clearTimeout(searchTimeout); searchTimeout = setTimeout(loadProducts, 300); });
    }
    const badge = document.querySelector('.cart-count');
    const n = badge ? parseInt(badge.textContent || '0', 10) : 0;
    updateCartCount(isNaN(n) ? 0 : n);
    // Activate scroll reveal on server-rendered cards
    observeCards();
});

// ── SCROLL REVEAL ──
function observeCards() {
    const cards = document.querySelectorAll('.reveal-card');
    if (!cards.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    cards.forEach(card => observer.observe(card));
}

// ── STAR RATING ──
async function rateProduct(starsEl, event) {
    if (!isAuthenticated) { showAuthRequiredModal(); return; }
    const star = event.target.closest('.star');
    if (!star) return;
    const productId = starsEl.dataset.productId;
    const stars = parseInt(star.dataset.star);
    try {
        const res = await fetch(`/products/${productId}/rate`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: new URLSearchParams({ stars })
        });
        const data = await res.json();
        if (res.status === 401) { showAuthRequiredModal(); return; }
        if (!data.success) { showToast('Could not save rating.', 'error'); return; }
        // Update stars display
        starsEl.querySelectorAll('.star').forEach((s, i) => {
            s.classList.toggle('filled', i < Math.round(data.rating));
        });
        const countEl = starsEl.closest('.star-row')?.querySelector('.rating-count');
        if (countEl) countEl.textContent = `(${data.rating_count})`;
        showToast(`Rated ${stars} star${stars > 1 ? 's' : ''}!`, 'success');
    } catch { showToast('Unable to save rating.', 'error'); }
}</script>
@endsection
