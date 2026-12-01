@extends('layouts.admin-master')

@section('title', 'Customers - Sassy Latte Admin')

@section('styles')
<style>
    .customer-row {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
    }

    .customer-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .customer-email {
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    .joined-date {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .btn-info {
        background: rgba(59, 130, 246, 0.1);
        border: none;
        color: #3b82f6;
    }

    .btn-info:hover {
        background: #3b82f6;
        color: #fff;
    }
    /* ── RESPONSIVE ── */
    .customers-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    @media(max-width:768px) {
        .customers-table-wrap table { min-width: 500px; }
    }

</style>
@endsection

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h4 data-i18n="customers">Customers</h4>
        <p data-i18n="manage_customers">Manage your customers</p>
    </div>
</div>

<!-- Customers Table -->
<div class="data-table">
    <div class="table-header">
        <h5><i class="bi bi-people me-2"></i><span data-i18n="all_customers">All Customers</span></h5>
    </div>
    <div class="customers-table-wrap">
    <table>
        <thead>
            <tr>
                <th data-i18n="id">ID</th>
                <th data-i18n="name">Name</th>
                <th data-i18n="email">Email</th>
                <th data-i18n="joined_date">Joined Date</th>
                <th data-i18n="actions">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>#{{ $user->id }}</td>
                <td>
                    <div class="customer-row">
                        <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=1e3a5f&color=fff' }}" alt="{{ $user->name }}" class="customer-avatar">
                        <div>
                            <div class="customer-name">{{ $user->name }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $user->email }}</td>
                <td class="joined-date">{{ $user->created_at->format('M d, Y') }}</td>
                <td>
                    <div class="action-btns">
                        <button type="button" class="action-btn view btn-view-customer" title="View Details" data-customer-id="{{ $user->id }}">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-5">
                    <i class="bi bi-people" style="font-size: 3rem; color: #9ca3af; margin-bottom: 10px; display: block;"></i>
                    <p class="text-muted mb-0" data-i18n="no_customers">No customers found</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>{{-- .customers-table-wrap --}}
</div>

<!-- Pagination -->
<div class="d-flex justify-content-end mt-4">
    {{ $users->links() }}
</div>

<!-- Customer View Modal -->
<div class="modal fade" id="customerViewModal" tabindex="-1" aria-labelledby="customerViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:var(--bg-card);border:1px solid var(--border);border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="background:var(--bg-card);border-bottom:1px solid var(--border);padding:18px 24px;">
                <h5 class="modal-title" id="customerViewModalLabel" style="color:var(--text-primary);font-weight:700;">
                    <i class="bi bi-person me-2"></i><span data-i18n="customer_details">Customer Details</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    style="filter: var(--bs-btn-close-filter, none);"></button>
            </div>
            <div class="modal-body" id="customerModalBody" style="background:var(--bg-card);padding:24px;">
                <div class="text-center py-5">
                    <div class="spinner-border text-secondary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.btn-view-customer').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var id = this.getAttribute('data-customer-id');
        var modal = new bootstrap.Modal(document.getElementById('customerViewModal'));
        var body = document.getElementById('customerModalBody');
        body.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-secondary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
        modal.show();
        fetch('{{ url("admin/customers") }}/' + id + '/modal')
            .then(function(r) { return r.text(); })
            .then(function(html) {
                body.innerHTML = html;
            })
            .catch(function() {
                body.innerHTML = '<div class="alert alert-danger">Failed to load customer details.</div>';
            });
    });
});
</script>
@endsection

