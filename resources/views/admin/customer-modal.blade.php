<div class="d-flex align-items-center gap-3 mb-4">
    <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=1c1917&color=fafaf9&size=64' }}"
         alt="{{ $user->name }}" class="rounded-circle" style="width:64px;height:64px;object-fit:cover;">
    <div>
        <h5 class="mb-1" style="font-weight:700;">{{ $user->name }}</h5>
        <div class="small" style="color:var(--text-secondary);">{{ $user->email }}</div>
        <span class="status-badge {{ $user->email_verified_at ? 'completed' : 'pending' }} mt-1 d-inline-block">
            {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
        </span>
    </div>
</div>

{{-- Info rows without Bootstrap table --}}
<div class="mb-4" style="background:var(--bg-page);border-radius:10px;padding:14px 18px;border:1px solid var(--border);">
    <div class="d-flex justify-content-between py-2" style="border-bottom:1px solid var(--border);">
        <span style="color:var(--text-muted);font-size:.85rem;">ID</span>
        <strong style="color:var(--text-primary);">#{{ $user->id }}</strong>
    </div>
    <div class="d-flex justify-content-between py-2">
        <span style="color:var(--text-muted);font-size:.85rem;">Joined</span>
        <span style="color:var(--text-primary);">{{ $user->created_at->format('M d, Y') }}</span>
    </div>
</div>

<h6 class="mb-3" style="font-weight:600;color:var(--text-primary);">
    <i class="bi bi-receipt me-2"></i>Order History
</h6>

@if($user->orders->count() > 0)
<div style="max-height:240px;overflow-y:auto;border-radius:10px;border:1px solid var(--border);">
    <table style="width:100%;border-collapse:collapse;font-size:.875rem;">
        <thead>
            <tr style="background:var(--bg-page);border-bottom:1px solid var(--border);">
                <th style="padding:10px 14px;color:var(--text-muted);font-weight:600;text-align:left;">Order #</th>
                <th style="padding:10px 14px;color:var(--text-muted);font-weight:600;text-align:left;">Date</th>
                <th style="padding:10px 14px;color:var(--text-muted);font-weight:600;text-align:left;">Amount</th>
                <th style="padding:10px 14px;color:var(--text-muted);font-weight:600;text-align:left;">Status</th>
                <th style="padding:10px 14px;"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($user->orders as $order)
            <tr style="border-bottom:1px solid var(--border);background:var(--bg-card);">
                <td style="padding:10px 14px;color:var(--text-primary);font-weight:600;">{{ $order->order_number }}</td>
                <td style="padding:10px 14px;color:var(--text-secondary);">{{ $order->created_at->format('M d, Y') }}</td>
                <td style="padding:10px 14px;color:var(--text-primary);">${{ number_format($order->total_amount, 2) }}</td>
                <td style="padding:10px 14px;"><span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td style="padding:10px 14px;">
                    <a href="{{ route('admin.orders.receipt', $order->id) }}" target="_blank" class="action-btn view" title="View Receipt">
                        <i class="bi bi-receipt"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="text-center py-4">
    <i class="bi bi-cart-x" style="font-size:2rem;color:var(--text-muted);"></i>
    <p class="mb-0 mt-2" style="color:var(--text-muted);font-size:.875rem;">No orders yet</p>
</div>
@endif
