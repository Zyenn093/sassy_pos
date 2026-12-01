@extends('layouts.admin-master')

@section('title', 'Products - Sassy Latte Admin')

@section('styles')
<style>
    .product-img {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        object-fit: cover;
    }

    .low-stock {
        color: #ef4444;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    /* Dark mode: input group search box */
    .input-group-text {
        background: var(--bg-card) !important;
        border-color: var(--border) !important;
        color: var(--text-secondary) !important;
    }

    .input-group .form-control {
        background: var(--bg-card) !important;
        border-color: var(--border) !important;
        color: var(--text-primary) !important;
    }

    .input-group .form-control::placeholder {
        color: var(--text-muted) !important;
    }

    /* Alert dark mode */
    [data-theme="dark"] .alert-success {
        background: var(--success-bg) !important;
        color: #4ade80 !important;
        border-color: #166534 !important;
    }

    /* text-muted in dark mode */
    [data-theme="dark"] .text-muted {
        color: var(--text-muted) !important;
    }

    /* Category filter tabs */
    .cat-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
    .cat-tab {
        padding: 6px 16px;
        border-radius: 50px;
        border: 1.5px solid var(--border);
        background: var(--bg-card);
        color: var(--text-secondary);
        font-size: .85rem;
        font-weight: 500;
        cursor: pointer;
        transition: all .2s;
        white-space: nowrap;
    }
    .cat-tab:hover {
        border-color: var(--primary);
        color: var(--primary);
    }
    .cat-tab.active {
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
    }
    .cat-tab .cat-count {
        display: inline-block;
        background: rgba(255,255,255,.25);
        border-radius: 50px;
        padding: 0 7px;
        font-size: .75rem;
        margin-left: 4px;
    }
    .cat-tab:not(.active) .cat-count {
        background: var(--bg-secondary, #f3f4f6);
        color: var(--text-muted);
    }
    /* ── RESPONSIVE ── */
    .products-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    @media(max-width:768px) {
        .products-table-wrap table { min-width: 700px; }
        .page-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        .page-header > div:last-child { width: 100%; }
        .search-box-container { max-width: 100% !important; }
        .cat-tabs { overflow-x: auto; flex-wrap: nowrap; padding-bottom: 4px; }
    }
    @media(max-width:480px) {
        .cat-tab { padding: 5px 12px; font-size: .78rem; }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h4 data-i18n="products">Products</h4>
        <p data-i18n="manage_inventory">Manage your product inventory</p>
    </div>
    @if(session('admin_role') === 'admin')
    <div class="d-flex gap-2">
        <div class="dropdown" id="bulkActionsDropdown" style="display:none!important;">
            <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-check2-square me-1"></i><span data-i18n="bulk_actions">Bulk Actions</span> <span id="selectedCount" class="badge bg-light text-dark ms-1">0</span>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item text-danger" href="#" onclick="bulkDelete()"><i class="bi bi-trash me-2"></i><span data-i18n="delete_selected">Delete Selected</span></a></li>
                <li><a class="dropdown-item" href="#" onclick="bulkStatus(1)"><i class="bi bi-check-circle me-2 text-success"></i><span data-i18n="set_active">Set Active</span></a></li>
                <li><a class="dropdown-item" href="#" onclick="bulkStatus(0)"><i class="bi bi-x-circle me-2 text-secondary"></i><span data-i18n="set_inactive">Set Inactive</span></a></li>
            </ul>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProductModal">
            <i class="bi bi-plus-circle me-1"></i><span data-i18n="add_product">Add Product</span>
        </button>
    </div>
    @endif
</div>

<!-- Search Box -->
<div class="mb-4">
    <div class="search-box-container" style="max-width: 500px;">
        <div class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text border-end-0">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       id="searchInput"
                       class="form-control border-start-0 ps-0" 
                       data-i18n-placeholder="search_products"
                       placeholder="Search products by name..." 
                       autocomplete="off"
                       style="box-shadow: none;">
            </div>
            <button type="button" onclick="clearSearch()" class="btn btn-secondary" style="white-space: nowrap;">
                <i class="bi bi-x-circle"></i> <span data-i18n="clear">Clear</span>
            </button>
        </div>
    </div>
    <small class="text-muted mt-2 d-block" id="searchStatus"></small>
</div>

<!-- Category Filter Tabs -->
<div class="cat-tabs" id="catTabs">
    <button class="cat-tab active" data-cat="" onclick="selectCat(this, '')">
        All <span class="cat-count">{{ $products->total() }}</span>
    </button>
    @foreach($categories as $cat)
    <button class="cat-tab" data-cat="{{ $cat->id }}" data-name-en="{{ $cat->name }}" onclick="selectCat(this, {{ $cat->id }})">
        {{ $cat->name }} <span class="cat-count">{{ $cat->products_count }}</span>
    </button>
    @endforeach
</div>

<!-- Alert Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Products Table -->
<div class="data-table">
    <div class="table-header">
        <h5><i class="bi bi-box-seam me-2"></i><span data-i18n="all_products">All Products</span></h5>
    </div>
    <div class="products-table-wrap">
    <table>
        <thead>
            <tr>
                @if(session('admin_role') === 'admin')
                <th style="width:40px;"><input type="checkbox" id="selectAll" class="form-check-input" onchange="toggleSelectAll(this)"></th>
                @endif
                <th data-i18n="image">Image</th>
                <th data-i18n="name">Name</th>
                <th data-i18n="category">Category</th>
                <th data-i18n="price">Price</th>
                <th data-i18n="stock">Stock</th>
                <th data-i18n="rating">Rating</th>
                <th data-i18n="status">Status</th>
                <th data-i18n="actions">Actions</th>
            </tr>
        </thead>
        <tbody id="productsTableBody">
            @forelse($products as $product)
                <tr>
                    @if(session('admin_role') === 'admin')
                    <td><input type="checkbox" class="form-check-input row-check" value="{{ $product->id }}" onchange="updateBulkBar()"></td>
                    @endif
                    <td>
                        @php
                            $imgSrc = $product->image_url;
                        @endphp
                        <img src="{{ $imgSrc ?? 'https://via.placeholder.com/50' }}" class="product-img" alt="{{ $product->name }}">
                    </td>
                    <td>
                        <strong>{{ $product->name }}</strong>
                        <br>
                        <small class="text-muted">{{ Str::limit($product->description, 40) }}</small>
                    </td>
                    <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                    <td>
                        @if($product->has_active_discount)
                            <span style="text-decoration:line-through;color:var(--text-muted);font-size:.82rem;">${{ number_format($product->price, 2) }}</span>
                            <span class="badge bg-danger ms-1" style="font-size:.72rem;">-{{ $product->discount_percent }}%</span><br>
                            <span style="color:#16a34a;font-weight:700;">${{ number_format($product->discounted_price, 2) }}</span>
                        @else
                            ${{ number_format($product->price, 2) }}
                        @endif
                    </td>
                    <td class="{{ $product->qty < 5 ? 'low-stock' : '' }}">
                        {{ $product->qty }}
                    </td>
                    <td>
                        @php $r = round($product->rating ?? 0); @endphp
                        <div style="display:flex;align-items:center;gap:4px;">
                            <span style="color:#f59e0b;font-size:.95rem;letter-spacing:1px;">
                                @for($s=1;$s<=5;$s++){{ $s<=$r?'★':'☆' }}@endfor
                            </span>
                            <small style="color:var(--text-muted);">({{ $product->rating_count ?? 0 }})</small>
                        </div>
                    </td>
                    <td>
                        @if(session('admin_role') === 'admin')
                        <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm {{ $product->status == 1 ? 'btn-success' : 'btn-secondary' }}">
                                {{ $product->status == 1 ? __('Active') : __('Inactive') }}
                            </button>
                        </form>
                        @else
                        <span class="badge {{ $product->status == 1 ? 'bg-success' : 'bg-secondary' }}">
                            {{ $product->status == 1 ? __('Active') : __('Inactive') }}
                        </span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            @if(session('admin_role') === 'admin')
                            <button type="button" class="btn btn-sm btn-warning" onclick="openEditModal({{ $product->id }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $product->id }}, '{{ addslashes($product->name) }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                            @else
                            <span class="text-muted" style="font-size:.8rem;" data-i18n="view_only">View only</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af; margin-bottom: 10px; display: block;"></i>
                        <p class="text-muted mb-0" data-i18n="no_products">No products found</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>{{-- .products-table-wrap --}}
</div>
@if(method_exists($products, 'links'))
<div class="d-flex justify-content-center mt-4">
    {{ $products->appends(['search' => request('search')])->links() }}
</div>
@endif

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editProductForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i><span data-i18n="edit_product">Edit Product</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" data-i18n="product_name">Product Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="category">Category</label>
                            <select name="cat_id" id="edit_cat_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="price">Price</label>
                            <input type="number" name="price" id="edit_price" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="quantity">Quantity</label>
                            <input type="number" name="qty" id="edit_qty" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="status">Status</label>
                            <select name="status" id="edit_status" class="form-control" required>
                                <option value="1" data-i18n="active">Active</option>
                                <option value="0" data-i18n="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="description">Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="discount_pct">Discount (%)</label>
                            <input type="number" name="discount_percent" id="edit_discount_percent" class="form-control" min="0" max="100" value="0" placeholder="0 = no discount">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="discount_expires">Discount Expires At <small class="text-muted">(optional)</small></label>
                            <input type="datetime-local" name="discount_expires_at" id="edit_discount_expires_at" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="current_image">Current Image</label>                        <div class="mb-2">
                            <img id="edit_current_img" src="" alt="Current product image"
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border);">
                        </div>
                        <label class="form-label" data-i18n="replace_image">Replace Image (optional)</label>
                        <input type="file" name="image" id="edit_image_file" class="form-control" accept="image/*">
                        <input type="hidden" name="existing_img" id="edit_existing_img">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i><span data-i18n="save_changes">Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border-radius:16px; border:none; overflow:hidden;">
            <div class="modal-body text-center p-4">
                <div style="width:64px;height:64px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="bi bi-trash3" style="font-size:1.6rem;color:#dc2626;"></i>
                </div>
                <h5 style="font-weight:700;margin-bottom:8px;color:var(--text-primary);" data-i18n="delete_product">Delete Product?</h5>
                <p style="color:var(--text-secondary);font-size:.9rem;margin-bottom:24px;">
                    Are you sure you want to delete <strong id="deleteProductName"></strong>? This action cannot be undone.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal" data-i18n="cancel">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn">
                        <i class="bi bi-trash me-1"></i><span data-i18n="delete">Delete</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden delete form -->
<form id="deleteProductForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<!-- Add Product Modal (admin only) -->
@if(session('admin_role') === 'admin')
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" data-i18n="add_new_product">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" data-i18n="product_name">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="category">Category</label>
                            <select name="cat_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="price">Price</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="quantity">Quantity</label>
                        <input type="number" name="qty" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="description">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="discount_pct">Discount (%)</label>
                            <input type="number" name="discount_percent" class="form-control" min="0" max="100" value="0" placeholder="0 = no discount">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="discount_expires">Discount Expires At <small class="text-muted">(optional)</small></label>
                            <input type="datetime-local" name="discount_expires_at" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" data-i18n="product_image">Product Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary" data-i18n="add_product">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
const isAdmin = {{ session('admin_role') === 'admin' ? 'true' : 'false' }};

// ── BULK ACTIONS ──
function toggleSelectAll(cb) {
    document.querySelectorAll('.row-check').forEach(c => { c.checked = cb.checked; });
    updateBulkBar();
}

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-check:checked');
    const bar = document.getElementById('bulkActionsDropdown');
    const cnt = document.getElementById('selectedCount');
    if (checked.length > 0) {
        bar.style.display = 'block';
        cnt.textContent = checked.length;
    } else {
        bar.style.display = 'none';
    }
}

function getSelectedIds() {
    return [...document.querySelectorAll('.row-check:checked')].map(c => c.value);
}

async function bulkDelete() {
    const ids = getSelectedIds();
    if (!ids.length) return;
    if (!confirm(`Delete ${ids.length} product(s)? This cannot be undone.`)) return;
    const res = await fetch('{{ route("admin.products.bulk-delete") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
        body: JSON.stringify({ ids })
    });
    if ((await res.json()).success) location.reload();
}

async function bulkStatus(status) {
    const ids = getSelectedIds();
    if (!ids.length) return;
    const res = await fetch('{{ route("admin.products.bulk-status") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
        body: JSON.stringify({ ids, status })
    });
    if ((await res.json()).success) location.reload();
}

// Real-time search functionality
const searchInput = document.getElementById('searchInput');
let searchTimeout;
let activeCatId = '';

if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            loadProducts();
        }, 300);
    });
}

function selectCat(btn, catId) {
    activeCatId = catId;
    document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    loadProducts();
}

function clearSearch() {
    searchInput.value = '';
    loadProducts();
}

async function loadProducts() {
    const query = searchInput.value.trim();
    const searchStatus = document.getElementById('searchStatus');
    
    if (query) {
        searchStatus.textContent = `Searching for: "${query}"...`;
    } else {
        searchStatus.textContent = '';
    }
    
    try {
        let url = `/api/admin/products?search=${encodeURIComponent(query)}`;
        if (activeCatId) url += `&cat_id=${activeCatId}`;
        const response = await fetch(url);
        const data = await response.json();
        
        displayProducts(data.products);
        
        if (query) {
            searchStatus.textContent = `Found ${data.products.length} product(s) matching "${query}"`;
        }
    } catch (error) {
        console.error('Error loading products:', error);
    }
}

function displayProducts(products) {
    const tbody = document.getElementById('productsTableBody');
    
    if (!products || products.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af; margin-bottom: 10px; display: block;"></i>
                    <p class="text-muted mb-2">No products found</p>
                    <button onclick="clearSearch()" class="btn btn-sm btn-secondary">Clear Search</button>
                </td>
            </tr>
        `;
        return;
    }
    
    const html = products.map(product => {
        const imgSrc = getImageSrc(product.image_url);
        const stockClass = product.qty < 5 ? 'low-stock' : '';
        const statusBtn = product.status == 1 
            ? (isAdmin ? '<button class="btn btn-sm btn-success">Active</button>' : '<span class="badge bg-success">Active</span>')
            : (isAdmin ? '<button class="btn btn-sm btn-secondary">Inactive</button>' : '<span class="badge bg-secondary">Inactive</span>');
        
        return `
            <tr>
                ${isAdmin ? `<td><input type="checkbox" class="form-check-input row-check" value="${product.id}" onchange="updateBulkBar()"></td>` : ''}
                <td>
                    <img src="${imgSrc}" class="product-img" alt="${escapeHtml(product.name)}">
                </td>
                <td>
                    <strong>${escapeHtml(product.name)}</strong><br>
                    <small class="text-muted">${escapeHtml(product.description ? product.description.substring(0, 40) + '...' : '')}</small>
                </td>
                <td>${escapeHtml(product.category || 'Uncategorized')}</td>
                <td>
                    ${product.has_active_discount
                        ? `<span style="text-decoration:line-through;color:#9ca3af;font-size:.85rem;">$${parseFloat(product.price).toFixed(2)}</span><br><span style="color:#16a34a;font-weight:700;">$${parseFloat(product.discounted_price).toFixed(2)}</span> <span class="badge bg-danger">-${product.discount_percent}%</span>`
                        : `$${parseFloat(product.price).toFixed(2)}`
                    }
                </td>
                <td class="${stockClass}">${product.qty}</td>
                <td><span style="color:#f59e0b;font-size:.9rem;">${[1,2,3,4,5].map(s=>s<=Math.round(product.rating||0)?'★':'☆').join('')}</span> <small style="color:#9ca3af;">(${product.rating_count||0})</small></td>
                <td>${statusBtn}</td>
                <td>
                    <div class="action-buttons">
                        ${isAdmin ? `
                        <button type="button" class="btn btn-sm btn-warning" onclick="openEditModal(${product.id})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(${product.id}, '${escapeHtml(product.name).replace(/'/g, "\\'")}')">
                            <i class="bi bi-trash"></i>
                        </button>
                        ` : '<span class="text-muted" style="font-size:.8rem;">View only</span>'}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
    
    tbody.innerHTML = html;
    // Reset select-all checkbox after re-render
    const selectAll = document.getElementById('selectAll');
    if (selectAll) selectAll.checked = false;
    updateBulkBar();
}

function getImageSrc(img) {
    return img || '{{ asset("products/placeholder.svg") }}';
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ── DELETE CONFIRM ──
function confirmDelete(id, name) {
    document.getElementById('deleteProductName').textContent = name;
    document.getElementById('deleteProductForm').action = `/admin/products/${id}`;
    document.getElementById('confirmDeleteBtn').onclick = function () {
        document.getElementById('deleteProductForm').submit();
    };
    new bootstrap.Modal(document.getElementById('deleteConfirmModal')).show();
}

// ── EDIT PRODUCT MODAL ──
async function openEditModal(id) {
    try {
        const res = await fetch(`/api/admin/products/${id}`);
        const data = await res.json();
        const p = data.product;

        // Populate form fields
        document.getElementById('edit_name').value        = p.name || '';
        document.getElementById('edit_price').value       = p.price || '';
        document.getElementById('edit_qty').value         = p.qty || '';
        document.getElementById('edit_description').value = p.description || '';
        document.getElementById('edit_status').value      = p.status ?? 1;
        document.getElementById('edit_discount_percent').value    = p.discount_percent || 0;
        document.getElementById('edit_discount_expires_at').value = p.discount_expires_at || '';

        // Category select
        const catSelect = document.getElementById('edit_cat_id');
        catSelect.value = p.cat_id || '';

        // Current image preview
        const imgEl = document.getElementById('edit_current_img');
        if (p.img) {
            imgEl.src = p.img.startsWith('http') ? p.img : `/storage/${p.img}`;
            imgEl.style.display = 'block';
        } else {
            imgEl.src = 'https://via.placeholder.com/80';
        }

        // Store existing img path for fallback
        document.getElementById('edit_existing_img').value = p.img || '';

        // Reset file input and live preview
        const fileInput = document.getElementById('edit_image_file');
        fileInput.value = '';
        fileInput.onchange = function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { imgEl.src = e.target.result; };
                reader.readAsDataURL(this.files[0]);
            }
        };

        // Set form action to update route
        document.getElementById('editProductForm').action = `/admin/products/${id}`;

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
        modal.show();
    } catch (err) {
        console.error('Failed to load product:', err);
        alert('Could not load product data. Please try again.');
    }
}
</script>
@endsection
