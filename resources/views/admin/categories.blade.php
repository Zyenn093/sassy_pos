@extends('layouts.admin-master')
@section('title', 'Categories - Sassy Latte Admin')
@section('styles')
<style>
.cat-list{background:var(--bg-card);border:1.5px solid var(--border);border-radius:16px;overflow:hidden;}
.cat-list-head{display:grid;grid-template-columns:80px 1fr 150px 120px 130px;align-items:center;padding:14px 28px;font-size:.75rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.06em;border-bottom:1.5px solid var(--border);}
.cat-row{display:grid;grid-template-columns:80px 1fr 150px 120px 130px;align-items:center;padding:20px 28px;border-bottom:1px solid var(--border);transition:background .15s;}
.cat-row:last-child{border-bottom:none;}
.cat-row:hover{background:var(--bg-page);}
.cat-thumb{width:64px;height:64px;border-radius:14px;object-fit:cover;background:var(--border);}
.cat-info-name{font-weight:700;font-size:1rem;color:var(--text-primary);}
.cat-info-desc{font-size:.82rem;color:var(--text-muted);margin-top:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:380px;}
.badge-products{display:inline-block;background:rgba(59,130,246,.1);color:#3b82f6;font-weight:700;padding:6px 16px;border-radius:999px;font-size:.8rem;}
.status-badge.active{background:rgba(16,185,129,.1);color:#10b981;font-weight:700;padding:6px 16px;border-radius:999px;font-size:.8rem;}
.status-badge.inactive{background:rgba(107,114,128,.1);color:#6b7280;font-weight:700;padding:6px 16px;border-radius:999px;font-size:.8rem;}
.cat-actions{display:flex;gap:8px;justify-content:flex-end;}
.cat-btn{width:38px;height:38px;border-radius:10px;border:none;display:flex;align-items:center;justify-content:center;font-size:.9rem;cursor:pointer;transition:all .2s;}
.cat-btn-toggle{background:rgba(16,185,129,.1);color:#10b981;}
.cat-btn-toggle:hover{background:#10b981;color:#fff;}
.cat-btn-toggle.off{background:rgba(107,114,128,.1);color:#6b7280;}
.cat-btn-toggle.off:hover{background:#6b7280;color:#fff;}
.cat-btn-edit{background:rgba(245,158,11,.1);color:#f59e0b;}
.cat-btn-edit:hover{background:#f59e0b;color:#fff;}
.cat-btn-del{background:rgba(239,68,68,.1);color:#ef4444;}
.cat-btn-del:hover{background:#ef4444;color:#fff;}
.category-img-preview{width:80px;height:80px;object-fit:cover;border-radius:10px;margin-top:10px;}
/* ── RESPONSIVE ── */
@media(max-width:768px){
    .cat-list-head{display:none;}
    .cat-row{grid-template-columns:56px 1fr auto;grid-template-rows:auto auto;gap:6px 10px;padding:14px 16px;}
    .cat-row > div:nth-child(3),
    .cat-row > div:nth-child(4){display:none;}
    .cat-row > div:nth-child(5){grid-column:3;grid-row:1/3;}
    .cat-thumb{width:48px;height:48px;}
    .cat-info-desc{max-width:200px;}
}
@media(max-width:480px){
    .cat-info-desc{display:none;}
}
</style>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h4 data-i18n="categories">Categories</h4>
        <p data-i18n="manage_categories">Manage product categories</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="bi bi-plus-circle me-1"></i><span data-i18n="add_category">Add Category</span>
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="cat-list">
    <div class="cat-list-head">
        <span></span>
        <span data-i18n="category">Category</span>
        <span data-i18n="products">Products</span>
        <span data-i18n="status">Status</span>
        <span style="text-align:right;" data-i18n="actions">Actions</span>
    </div>

    @forelse($categories as $category)
    <div class="cat-row">
        <div>
            <img class="cat-thumb"
                 src="{{ $category->image ? asset('storage/'.$category->image) : 'https://ui-avatars.com/api/?name='.urlencode($category->name).'&background=d1fae5&color=166534&size=80' }}"
                 alt="{{ $category->name }}"
                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($category->name) }}&background=d1fae5&color=166534&size=80'">
        </div>
        <div>
            <div class="cat-info-name">{{ $category->name }}</div>
            <div class="cat-info-desc">{{ $category->description ?: '—' }}</div>
        </div>
        <div>
            <span class="badge-products">{{ $category->products_count ?? 0 }} Products</span>
        </div>
        <div>
            <span class="status-badge {{ $category->status == 1 ? 'active' : 'inactive' }}" data-i18n="{{ $category->status == 1 ? 'active' : 'inactive' }}">
                {{ $category->status == 1 ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="cat-actions">
            <form action="{{ route('admin.categories.toggle-status', $category->id) }}" method="POST">
                @csrf @method('PUT')
                <button type="submit" class="cat-btn cat-btn-toggle {{ $category->status == 1 ? '' : 'off' }}" title="{{ $category->status == 1 ? 'Deactivate' : 'Activate' }}">
                    <i class="bi bi-power"></i>
                </button>
            </form>
            <button class="cat-btn cat-btn-edit" data-bs-toggle="modal" data-bs-target="#editCategoryModal"
                data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                data-description="{{ $category->description }}"
                data-image="{{ $category->image ? asset('storage/'.$category->image) : '' }}"
                data-status="{{ $category->status }}" title="Edit">
                <i class="bi bi-pencil"></i>
            </button>
            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="cat-btn cat-btn-del" title="Delete"
                    onclick="return confirm('Delete this category?')">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:60px 20px;color:var(--text-muted);">
        <i class="bi bi-tags" style="font-size:3rem;display:block;margin-bottom:12px;opacity:.3;"></i>
        <p data-i18n="no_categories">No categories found</p>
    </div>
    @endforelse
</div>

{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;">
            <div class="modal-header" style="border-bottom:1px solid var(--border);padding:20px 24px;">
                <h5 class="modal-title" style="font-weight:700;color:var(--text-primary);" data-i18n="add_new_category">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body" style="padding:24px;">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="category_name">Category Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Coffee">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="description">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Short description..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="image">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="status">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" data-i18n="active">Active</option>
                            <option value="0" data-i18n="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:16px 24px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary" data-i18n="add_category">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Category Modal --}}
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;">
            <div class="modal-header" style="border-bottom:1px solid var(--border);padding:20px 24px;">
                <h5 class="modal-title" style="font-weight:700;color:var(--text-primary);" data-i18n="edit_category">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" id="editCategoryForm">
                @csrf @method('PUT')
                <div class="modal-body" style="padding:24px;">
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="category_name">Category Name</label>
                        <input type="text" name="name" class="form-control" id="editCategoryName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="description">Description</label>
                        <textarea name="description" class="form-control" id="editCategoryDescription" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="image">Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <img src="" id="editCategoryImagePreview" class="category-img-preview" style="display:none;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;color:var(--text-primary);" data-i18n="status">Status</label>
                        <select name="status" class="form-select" id="editCategoryStatus">
                            <option value="1" data-i18n="active">Active</option>
                            <option value="0" data-i18n="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:16px 24px;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="cancel">Cancel</button>
                    <button type="submit" class="btn btn-primary" data-i18n="update_category">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('editCategoryModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id = btn.dataset.id;
    document.getElementById('editCategoryForm').action = '/admin/categories/' + id;
    document.getElementById('editCategoryName').value = btn.dataset.name;
    document.getElementById('editCategoryDescription').value = btn.dataset.description || '';
    document.getElementById('editCategoryStatus').value = btn.dataset.status;
    const preview = document.getElementById('editCategoryImagePreview');
    if (btn.dataset.image) { preview.src = btn.dataset.image; preview.style.display = 'block'; }
    else { preview.style.display = 'none'; preview.src = ''; }
});
</script>
@endsection
