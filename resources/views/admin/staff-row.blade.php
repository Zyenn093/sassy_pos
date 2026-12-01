<tr>
    <td>
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $member->avatar ? asset('storage/'.$member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name).'&background=c45c26&color=fff&size=80' }}"
                 class="rounded-circle" style="width:38px;height:38px;object-fit:cover;flex-shrink:0;">
            <div>
                <div style="font-weight:600;color:var(--text-primary);">{{ $member->name }}</div>
                @if($member->id == session('admin_id'))
                    <small style="color:var(--accent);font-size:.72rem;font-weight:600;">● You</small>
                @endif
            </div>
        </div>
    </td>
    <td style="color:var(--text-secondary);">{{ $member->email }}</td>
    <td>
        <span class="status-badge {{ $member->status ? 'active' : 'inactive' }}">
            {{ $member->status ? 'Active' : 'Inactive' }}
        </span>
    </td>
    <td style="color:var(--text-muted);font-size:.85rem;">{{ $member->created_at->format('M d, Y') }}</td>
    <td>
        <div class="d-flex gap-2">
            <button type="button" class="action-btn view btn-view-staff" title="View"
                data-id="{{ $member->id }}"
                data-name="{{ $member->name }}"
                data-email="{{ $member->email }}"
                data-phone="{{ $member->phone ?? '—' }}"
                data-status="{{ $member->status ? 'Active' : 'Inactive' }}"
                data-joined="{{ $member->created_at->format('M d, Y') }}"
                data-avatar="{{ $member->avatar ? asset('storage/'.$member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name).'&background=c45c26&color=fff&size=160' }}">
                <i class="bi bi-eye"></i>
            </button>
            <button type="button" class="action-btn edit btn-edit-staff" title="Edit"
                data-id="{{ $member->id }}"
                data-name="{{ $member->name }}"
                data-phone="{{ $member->phone ?? '' }}"
                data-status="{{ $member->status }}">
                <i class="bi bi-pencil"></i>
            </button>
            @if($member->id != session('admin_id'))
            <button type="button" class="action-btn delete btn-delete-staff" title="Delete"
                data-id="{{ $member->id }}"
                data-name="{{ $member->name }}"
                data-action="{{ route('admin.staff.destroy', $member->id) }}">
                <i class="bi bi-trash"></i>
            </button>
            @endif
        </div>
    </td>
</tr>
