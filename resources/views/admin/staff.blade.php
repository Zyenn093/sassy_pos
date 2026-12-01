@extends('layouts.admin-master')
@section('title', 'Staff - Sassy Latte Staff')

@section('styles')
<style>
.staff-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
@media(max-width:768px) {
    .staff-table-wrap table { min-width: 520px; }
    .page-header { flex-direction: column; align-items: flex-start; gap: 10px; }
}
</style>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h4 data-i18n="staff">Staff</h4>
        <p data-i18n="manage_staff">Manage your team members</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
        <i class="bi bi-person-plus me-1"></i><span data-i18n="add_staff">Add Staff</span>
    </button>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@php
    $staffOnly = $staff->where('role', 'staff');
@endphp

<div class="data-table">
    <div class="table-header">
        <h5><i class="bi bi-person-badge me-2"></i>Staff Members <span class="badge ms-2" style="background:var(--primary);font-size:.75rem;">{{ $staffOnly->count() }}</span></h5>
    </div>
    <div class="staff-table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staffOnly as $member)
                @include('admin.staff-row', ['member' => $member])
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="bi bi-people" style="font-size:3rem;color:#9ca3af;display:block;margin-bottom:10px;"></i>
                        <p class="text-muted mb-0">No staff members found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.btn-view-staff').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = this.dataset;
        document.getElementById('sv-avatar').src             = d.avatar;
        document.getElementById('sv-name').textContent       = d.name;
        document.getElementById('sv-email').textContent      = d.email;
        document.getElementById('sv-phone').textContent      = d.phone;
        document.getElementById('sv-joined').textContent     = d.joined;
        document.getElementById('sv-status').textContent     = d.status;
        document.getElementById('sv-status').className       = 'status-badge ' + (d.status === 'Active' ? 'active' : 'inactive');
        new bootstrap.Modal(document.getElementById('staffViewModal')).show();
    });
});

document.querySelectorAll('.btn-edit-staff').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = this.dataset;
        document.getElementById('edit-staff-name').value   = d.name;
        document.getElementById('edit-staff-phone').value  = d.phone;
        document.getElementById('edit-staff-status').value = d.status;
        document.getElementById('editStaffForm').action    = '/admin/staff/' + d.id;
        new bootstrap.Modal(document.getElementById('staffEditModal')).show();
    });
});

document.querySelectorAll('.btn-delete-staff').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const d = this.dataset;
        document.getElementById('deleteStaffName').textContent = d.name;
        document.getElementById('deleteStaffForm').action = d.action;
        new bootstrap.Modal(document.getElementById('staffDeleteModal')).show();
    });
});
</script>
@endsection

<!-- Staff Edit Modal -->
<div class="modal fade" id="staffEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#1c1917,#3a2e28);border:none;padding:20px 24px;">
                <h5 class="modal-title" style="color:#fff;font-weight:700;"><i class="bi bi-pencil-square me-2"></i>Edit Staff</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editStaffForm" method="POST" action="">
                @csrf @method('PUT')
                <div class="modal-body" style="padding:24px;background:var(--bg-card);">
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Full Name</label>
                        <input type="text" name="name" id="edit-staff-name" class="form-control" required
                               style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Phone Number</label>
                        <input type="text" name="phone" id="edit-staff-phone" class="form-control" placeholder="+855 xx xxx xxxx"
                               style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Status</label>
                        <select name="status" id="edit-staff-status" class="form-select"
                                style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid var(--border);padding:16px 24px;background:var(--bg-card);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Staff Delete Confirm Modal -->
<div class="modal fade" id="staffDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div class="modal-body" style="padding:32px 28px 24px;background:var(--bg-card);text-align:center;">
                <div style="width:64px;height:64px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;">
                    <i class="bi bi-trash3-fill" style="font-size:1.6rem;color:#dc2626;"></i>
                </div>
                <h5 style="font-weight:700;color:var(--text-primary);margin-bottom:8px;">Delete Staff Member?</h5>
                <p style="color:var(--text-muted);font-size:.9rem;margin-bottom:0;">
                    You are about to delete <strong id="deleteStaffName" style="color:var(--text-primary);"></strong>.<br>They will no longer be able to log in.
                </p>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);padding:16px 24px;background:var(--bg-card);justify-content:center;gap:12px;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="min-width:100px;">Cancel</button>
                <form id="deleteStaffForm" method="POST" action="" style="margin:0;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="min-width:100px;"><i class="bi bi-trash3 me-1"></i>Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Staff View Modal -->
<div class="modal fade" id="staffViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1c1917,#3a2e28);padding:28px;position:relative;">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="position:absolute;top:16px;right:16px;"></button>
                <div class="d-flex align-items-center gap-4">
                    <img id="sv-avatar" src="" class="rounded-circle" style="width:72px;height:72px;object-fit:cover;border:3px solid rgba(255,255,255,.2);flex-shrink:0;">
                    <div style="color:#fff;">
                        <h5 id="sv-name" style="font-weight:700;margin-bottom:6px;"></h5>
                        <span class="status-badge active" id="sv-status"></span>
                    </div>
                </div>
            </div>
            <div style="padding:24px;background:var(--bg-card);">
                <div class="d-flex flex-column gap-3">
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--bg-page);border-radius:12px;border:1px solid var(--border);">
                        <div style="width:36px;height:36px;background:var(--info-bg);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-envelope" style="color:var(--info);"></i>
                        </div>
                        <div>
                            <div style="font-size:.72rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Email</div>
                            <div id="sv-email" style="font-weight:600;color:var(--text-primary);font-size:.9rem;"></div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--bg-page);border-radius:12px;border:1px solid var(--border);">
                        <div style="width:36px;height:36px;background:var(--success-bg);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-telephone" style="color:var(--success);"></i>
                        </div>
                        <div>
                            <div style="font-size:.72rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Phone</div>
                            <div id="sv-phone" style="font-weight:600;color:var(--text-primary);font-size:.9rem;"></div>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 16px;background:var(--bg-page);border-radius:12px;border:1px solid var(--border);">
                        <div style="width:36px;height:36px;background:var(--orange-bg);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-calendar3" style="color:var(--orange);"></i>
                        </div>
                        <div>
                            <div style="font-size:.72rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Joined</div>
                            <div id="sv-joined" style="font-weight:600;color:var(--text-primary);font-size:.9rem;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
