@extends('layouts.admin-master')

@section('title', 'Admin Dashboard - Sassy Latte')

@section('styles')
<style>
    /* ── KEYFRAMES ── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.92); }
        to   { opacity: 1; transform: scale(1); }
    }
    @keyframes countUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes shimmer {
        0%   { background-position: -400px 0; }
        100% { background-position: 400px 0; }
    }
    @keyframes pulse-dot {
        0%, 100% { transform: scale(1); opacity: 1; }
        50%       { transform: scale(1.4); opacity: .6; }
    }

    /* ── STAT CARDS ── */
    .stat-card {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
    }
    .stat-card:nth-child(1) { animation-delay: 0.05s; }
    .stat-card:nth-child(2) { animation-delay: 0.12s; }
    .stat-card:nth-child(3) { animation-delay: 0.19s; }
    .stat-card:nth-child(4) { animation-delay: 0.26s; }
    .stat-card:nth-child(5) { animation-delay: 0.33s; }

    /* ── STAT VALUE COUNT-UP ── */
    .stat-value {
        animation: countUp 0.6s ease forwards;
        animation-delay: 0.3s;
        opacity: 0;
    }

    /* ── STAT ICON PULSE ── */
    .stat-icon {
        transition: transform 0.3s ease;
    }
    .stat-card:hover .stat-icon {
        transform: scale(1.15) rotate(-6deg);
    }

    /* ── CHART CARD ── */
    .chart-card {
        opacity: 0;
        animation: scaleIn 0.55s ease forwards;
        animation-delay: 0.4s;
    }

    /* ── DATA TABLE ── */
    .data-table {
        opacity: 0;
        animation: fadeUp 0.5s ease forwards;
        animation-delay: 0.45s;
    }

    /* ── TABLE ROWS STAGGER ── */
    .data-table tbody tr {
        opacity: 0;
        animation: fadeUp 0.35s ease forwards;
    }
    .data-table tbody tr:nth-child(1) { animation-delay: 0.55s; }
    .data-table tbody tr:nth-child(2) { animation-delay: 0.62s; }
    .data-table tbody tr:nth-child(3) { animation-delay: 0.69s; }
    .data-table tbody tr:nth-child(4) { animation-delay: 0.76s; }
    .data-table tbody tr:nth-child(5) { animation-delay: 0.83s; }

    /* ── ALERT CARDS ── */
    .alert-card {
        opacity: 0;
        animation: fadeUp 0.4s ease forwards;
    }
    .alert-card:nth-child(1) { animation-delay: 0.5s; }
    .alert-card:nth-child(2) { animation-delay: 0.58s; }
    .alert-card:nth-child(3) { animation-delay: 0.66s; }

    /* ── QUICK ACTION BUTTONS ── */
    .quick-action-btn {
        opacity: 0;
        animation: fadeUp 0.4s ease forwards;
    }
    .quick-action-btn:nth-child(1) { animation-delay: 0.3s; }
    .quick-action-btn:nth-child(2) { animation-delay: 0.37s; }
    .quick-action-btn:nth-child(3) { animation-delay: 0.44s; }
    .quick-action-btn:nth-child(4) { animation-delay: 0.51s; }

    /* ── WELCOME SECTION ── */
    .welcome-section {
        margin-bottom: 28px;
        opacity: 0;
        animation: fadeUp 0.45s ease forwards;
        animation-delay: 0.05s;
    }

    /* ── LIVE DOT on status badges ── */
    .status-badge.processing::before,
    .status-badge.pending::before {
        content: '';
        display: inline-block;
        width: 7px; height: 7px;
        border-radius: 50%;
        background: currentColor;
        margin-right: 5px;
        vertical-align: middle;
        animation: pulse-dot 1.4s ease-in-out infinite;
    }

    .welcome-section h4 { font-size: 1.375rem; font-weight: 700; color: var(--text-primary); margin-bottom: 4px; }
    .welcome-section p { color: var(--text-secondary); font-size: 0.875rem; }
    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .section-title i { color: var(--accent); }
    .chart-card .chart-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
    .chart-title { display: flex; flex-direction: column; gap: 2px; }
    .chart-title h5 { margin: 0; }
    .chart-subtitle { color: var(--text-muted); font-size: 0.8125rem; font-weight: 500; }
    .chart-tabs {
        display: inline-flex;
        background: var(--bg-page);
        border: 1px solid var(--border);
        border-radius: 999px;
        padding: 4px;
        gap: 2px;
    }
    .chart-tab {
        border: none;
        background: transparent;
        color: var(--text-muted);
        font-size: 0.8125rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 999px;
        transition: all 0.2s ease;
    }
    .chart-tab:hover { color: var(--text-primary); }
    .chart-tab.active { background: var(--accent); color: #fff; }
    .chart-body { display: grid; grid-template-columns: 160px 1fr; gap: 16px; align-items: center; }
    .chart-metric {
        padding: 14px;
        border-radius: var(--radius-md);
        background: var(--bg-page);
        border: 1px solid var(--border);
    }
    .chart-metric-label { color: var(--text-muted); font-size: 0.8125rem; margin-bottom: 4px; }
    .chart-metric-value { font-size: 1.25rem; font-weight: 700; color: var(--text-primary); }
    .chart-canvas-wrap { min-height: 200px; }
    .chart-canvas-wrap canvas { width: 100%; height: 240px; }
    @media (max-width: 992px) { .chart-body { grid-template-columns: 1fr; } }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    (function () {
        if (!window.Chart) {
            return;
        }
        const salesData = {
            week: {
                labels: @json($weeklyLabels),
                series: @json($weeklySeries),
                total: {{ $weeklyTotal }},
                rangeLabel: 'Last 7 Days'
            },
            day: {
                labels: @json($dailyLabels),
                series: @json($dailySeries),
                total: {{ $dailyTotal }},
                rangeLabel: 'Last 24 Hours'
            },
            month: {
                labels: @json($monthlyLabels),
                series: @json($monthlySeries),
                total: {{ $monthlyTotal }},
                rangeLabel: 'Last 12 Months'
            }
        };

        const currency = new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'USD',
            maximumFractionDigits: 2
        });

        const rootStyles = getComputedStyle(document.documentElement);
        const accent = rootStyles.getPropertyValue('--accent').trim() || '#4fd1c5';
        const textMuted = rootStyles.getPropertyValue('--text-muted').trim() || '#94a3b8';
        const gridColor = 'rgba(148, 163, 184, 0.2)';

        const ctx = document.getElementById('salesOverviewChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.week.labels,
                datasets: [{
                    label: 'Revenue',
                    data: salesData.week.series,
                    borderColor: accent,
                    backgroundColor: 'rgba(79, 209, 197, 0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                    pointBackgroundColor: accent
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return currency.format(context.parsed.y || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: textMuted },
                        grid: { color: gridColor }
                    },
                    y: {
                        ticks: {
                            color: textMuted,
                            callback: function (value) {
                                return currency.format(value);
                            }
                        },
                        grid: { color: gridColor }
                    }
                }
            }
        });

        const totalEl = document.getElementById('sales-total');
        const rangeLabelEl = document.getElementById('sales-range-label');
        const tabs = document.querySelectorAll('.chart-tab');

        const setRange = function (range) {
            const payload = salesData[range];
            chart.data.labels = payload.labels;
            chart.data.datasets[0].data = payload.series;
            chart.update();

            totalEl.textContent = currency.format(payload.total);
            rangeLabelEl.textContent = payload.rangeLabel;

            tabs.forEach(function (tab) {
                tab.classList.toggle('active', tab.dataset.range === range);
            });
        };

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                setRange(tab.dataset.range);
            });
        });
    // ── Animate stat values count-up ──
    document.querySelectorAll('.stat-value').forEach(el => {
        const raw = el.textContent.trim();
        const isPrice = raw.startsWith('$');
        const num = parseFloat(raw.replace(/[$,]/g, ''));
        if (isNaN(num) || num === 0) return;
        const duration = 900;
        const start = performance.now();
        const fmt = new Intl.NumberFormat('en-US', { maximumFractionDigits: isPrice ? 2 : 0, minimumFractionDigits: isPrice ? 2 : 0 });
        const tick = (now) => {
            const p = Math.min((now - start) / duration, 1);
            const ease = 1 - Math.pow(1 - p, 3);
            el.textContent = (isPrice ? '$' : '') + fmt.format(num * ease);
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    });
})();
</script>
@endsection

@section('content')
<!-- Welcome Section -->
<div class="welcome-section">
    @if(session('admin_role') === 'admin')
        <h4 data-i18n="admin_dashboard">Admin Dashboard</h4>
        <p><span data-i18n="welcome_back">Welcome back!</span> <span data-i18n="shop_overview">Here's your shop overview.</span></p>
    @else
        <h4 data-i18n="staff_dashboard">Staff Dashboard</h4>
        <p><span data-i18n="welcome_back">Welcome back,</span> {{ session('admin_name') }}! <span data-i18n="todays_overview">Here's today's overview.</span></p>
    @endif
</div>

@if(session('error'))
    <div class="alert alert-danger mb-4"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
@endif

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $totalOrders }}</div>
                    <div class="stat-label" data-i18n="total_orders">Total Orders</div>
                </div>
                <div class="stat-icon blue"><i class="bi bi-cart3"></i></div>
            </div>
        </div>
    </div>
    @if(session('admin_role') === 'admin')
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">${{ number_format($totalRevenue, 2) }}</div>
                    <div class="stat-label" data-i18n="total_revenue">Total Revenue</div>
                </div>
                <div class="stat-icon green"><i class="bi bi-currency-dollar"></i></div>
            </div>
        </div>
    </div>
    @endif
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $totalProducts }}</div>
                    <div class="stat-label" data-i18n="products">Products</div>
                </div>
                <div class="stat-icon orange"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>
    @if(session('admin_role') === 'admin')
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $totalCustomers }}</div>
                    <div class="stat-label" data-i18n="customers">Customers</div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>
    @endif
    <div class="col-md-4 col-xl-2">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-content">
                    <div class="stat-value">{{ $lowStockProducts->count() }}</div>
                    <div class="stat-label" data-i18n="low_stock_alerts">Low Stock Alerts</div>
                </div>
                <div class="stat-icon red"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="stat-card">
            <h5 class="section-title"><i class="bi bi-lightning-charge-fill"></i><span data-i18n="quick_actions">Quick Actions</span></h5>
            <div class="quick-action-grid">
                <a href="{{ route('admin.orders') }}" class="quick-action-btn">
                    <i class="bi bi-cart-plus-fill"></i>
                    <span data-i18n="view_orders">View Orders</span>
                </a>
                <a href="{{ route('admin.products') }}" class="quick-action-btn">
                    <i class="bi bi-box-seam-fill"></i>
                    <span data-i18n="products">Products</span>
                </a>
                @if(session('admin_role') === 'admin')
                <a href="{{ route('admin.categories') }}" class="quick-action-btn">
                    <i class="bi bi-tags-fill"></i>
                    <span data-i18n="categories">Categories</span>
                </a>
                <a href="{{ route('admin.customers') }}" class="quick-action-btn">
                    <i class="bi bi-people-fill"></i>
                    <span data-i18n="customers">Customers</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

@if(session('admin_role') === 'admin')
{{-- ── ADMIN ONLY: Charts + full analytics ── --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <h5><i class="bi bi-graph-up-arrow me-2"></i><span data-i18n="sales_overview">Sales Overview</span></h5>
                    <span id="sales-range-label" class="chart-subtitle" data-i18n="last_7_days">Last 7 Days</span>
                </div>
                <div class="chart-tabs">
                    <button class="chart-tab active" type="button" data-range="week" data-i18n="week">Week</button>
                    <button class="chart-tab" type="button" data-range="day" data-i18n="day">Day</button>
                    <button class="chart-tab" type="button" data-range="month" data-i18n="month">Month</button>
                </div>
            </div>
            <div class="chart-body">
                <div class="chart-metric">
                    <div class="chart-metric-label" data-i18n="revenue">Revenue</div>
                    <div class="chart-metric-value" id="sales-total">${{ number_format($weeklyTotal, 2) }}</div>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="salesOverviewChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card" style="height:100%;">
            <h5 class="section-title"><i class="bi bi-bell-fill"></i><span data-i18n="alerts">Alerts</span></h5>
            @forelse($lowStockProducts->take(3) as $product)
            <div class="alert-card warning">
                <div class="alert-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div class="alert-content"><h6 data-i18n="low_stock">Low Stock</h6><p>{{ $product->name }} — {{ $product->qty }} left</p></div>
            </div>
            @empty
            <div class="alert-card success">
                <div class="alert-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="alert-content"><h6 data-i18n="all_good">All Good!</h6><p data-i18n="no_low_stock">No low stock alerts</p></div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="data-table">
            <div class="table-header">
                <h5><i class="bi bi-table me-2"></i><span data-i18n="recent_orders">Recent Orders</span></h5>
                <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-primary" data-i18n="view_all">View All</a>
            </div>
            <table>
                <thead>
                    <tr><th data-i18n="order_num">Order #</th><th data-i18n="customer">Customer</th><th data-i18n="amount">Amount</th><th data-i18n="payment">Payment</th><th data-i18n="status">Status</th><th data-i18n="date">Date</th></tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>#{{ $order->order_number }}</strong></td>
                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="status-badge {{ $order->status === 'completed' || $order->payment_status === 'paid' ? 'paid' : 'pending' }}">{{ $order->status === 'completed' || $order->payment_status === 'paid' ? 'Paid' : ucfirst($order->payment_status ?? 'Unpaid') }}</span></td>
                        <td><span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-5"><p class="text-muted mb-0">No orders found</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h5 class="section-title"><i class="bi bi-star-fill"></i><span data-i18n="top_selling">Top Selling Products</span></h5>
            @forelse($topProducts->take(5) as $product)
            <div class="product-card">
                @php
                    $imgSrc = 'https://via.placeholder.com/54';
                    if (!empty($product->img)) {
                        if (strpos($product->img,'http')===0) $imgSrc=$product->img;
                        elseif (strpos($product->img,'products/')===0) $imgSrc=asset('storage/'.$product->img);
                        else $imgSrc=asset('storage/products/'.$product->img);
                    }
                @endphp
                <img src="{{ $imgSrc }}" alt="{{ $product->name }}" onerror="this.src='https://via.placeholder.com/54?text=No+Image'">
                <div class="flex-grow-1"><h6 class="mb-0">{{ $product->name }}</h6><small>{{ $product->total_sold }} units sold</small></div>
                <div class="text-end"><strong>${{ number_format($product->total_revenue, 2) }}</strong></div>
            </div>
            @empty
            <div class="text-center py-4"><p class="text-muted mb-0">No sales data yet</p></div>
            @endforelse
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h5 class="section-title"><i class="bi bi-pie-chart-fill"></i><span data-i18n="order_status_breakdown">Order Status Breakdown</span></h5>
            @foreach(['completed'=>['green','check-circle'],'pending'=>['warning','clock'],'processing'=>['info','arrow-repeat'],'cancelled'=>['red','x-circle']] as $status => $meta)
            <div class="d-flex align-items-center justify-content-between py-2" style="border-bottom:1px solid var(--border-light);">
                <div class="d-flex align-items-center gap-2">
                    <div class="stat-icon {{ $meta[0] }}" style="width:32px;height:32px;font-size:.8rem;"><i class="bi bi-{{ $meta[1] }}"></i></div>
                    <span style="font-size:.875rem;color:var(--text-primary);">{{ ucfirst($status) }}</span>
                </div>
                <strong>{{ $orderStats[$status] }}</strong>
            </div>
            @endforeach
        </div>
    </div>
</div>

@else
{{-- ── STAFF ONLY: Simplified view ── --}}
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="data-table">
            <div class="table-header">
                <h5><i class="bi bi-receipt me-2"></i><span data-i18n="recent_orders">Recent Orders</span></h5>
                <a href="{{ route('admin.orders') }}" class="btn btn-sm btn-primary" data-i18n="view_all">View All</a>
            </div>
            <table>
                <thead>
                    <tr><th data-i18n="order_num">Order #</th><th data-i18n="customer">Customer</th><th data-i18n="amount">Amount</th><th data-i18n="status">Status</th><th data-i18n="date">Date</th></tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>#{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name ?? ($order->user->name ?? 'Guest') }}</td>
                        <td>${{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="status-badge {{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5"><p class="text-muted mb-0">No orders yet</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card" style="height:100%;">
            <h5 class="section-title"><i class="bi bi-bell-fill"></i><span data-i18n="stock_alerts">Stock Alerts</span></h5>
            @forelse($lowStockProducts->take(5) as $product)
            <div class="alert-card warning">
                <div class="alert-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div class="alert-content"><h6 data-i18n="low_stock">Low Stock</h6><p>{{ $product->name }} — {{ $product->qty }} left</p></div>
            </div>
            @empty
            <div class="alert-card success">
                <div class="alert-icon"><i class="bi bi-check-circle-fill"></i></div>
                <div class="alert-content"><h6 data-i18n="all_good">All Good!</h6><p data-i18n="no_low_stock">No low stock alerts</p></div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endif

@endsection

