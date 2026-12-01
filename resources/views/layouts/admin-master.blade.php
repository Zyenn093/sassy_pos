<!DOCTYPE html>
@php $rp = session('admin_role') === 'staff' ? 'staff' : 'admin'; @endphp
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Sassy Latte')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hanuman:wght@400;700&display=swap" rel="stylesheet">
    <script>
        (function() {
            var t = localStorage.getItem('sassy_admin_theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <style>
        :root {
            --primary: #b45309;
            --primary-light: #d97706;
            --primary-dark: #92400e;
            --accent: #c45c26;
            --accent-soft: #ea580c;
            --bg-page: #f5f0eb;
            --bg-card: #fefdfb;
            --bg-sidebar: #1c1917;
            --sidebar-surface: #292524;
            --border: #e7e5e4;
            --border-light: #f5f5f4;
            --text-primary: #1c1917;
            --text-secondary: #57534e;
            --text-muted: #78716c;
            --text-light: #d6d3d1;
            --success: #15803d;
            --success-bg: #dcfce7;
            --warning: #ca8a04;
            --warning-bg: #fef9c3;
            --danger: #b91c1c;
            --danger-bg: #fee2e2;
            --info: #0369a1;
            --info-bg: #e0f2fe;
            --purple: #7c3aed;
            --purple-bg: #ede9fe;
            --teal: #0f766e;
            --teal-bg: #ccfbf1;
            --orange: #ea580c;
            --orange-bg: #ffedd5;
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --shadow-sm: 0 1px 2px rgba(28,25,23,.06);
            --shadow-md: 0 4px 14px rgba(28,25,23,.08);
            --shadow-lg: 0 12px 28px rgba(28,25,23,.1);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
        }
        [data-theme="dark"] {
            --bg-page: #0a1f12;
            --bg-card: #0c2116;
            --bg-sidebar: #071510;
            --sidebar-surface: #122b1a;
            --border: #1e4028;
            --border-light: #163320;
            --text-primary: #e2f5e8;
            --text-secondary: #7db891;
            --text-muted: #4a7a5a;
            --text-light: #1e4028;
            --success-bg: #052e16;
            --warning-bg: #1c1400;
            --danger-bg: #1f0707;
            --info-bg: #0c1a2e;
            --purple-bg: #1a0a3a;
            --teal-bg: #021a18;
            --orange-bg: #1f0d00;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.5);
            --shadow-md: 0 4px 16px rgba(0,0,0,.6);
            --shadow-lg: 0 12px 32px rgba(0,0,0,.7);
        }
        *, *::before, *::after { transition: background-color .3s ease, border-color .3s ease, color .3s ease, box-shadow .3s ease; }
        .theme-toggle { width:40px;height:40px;border-radius:var(--radius-md);background:var(--bg-page);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-secondary);cursor:pointer;transition:all .2s;position:relative;overflow:hidden; }
        .theme-toggle:hover { background:var(--accent);color:#fff;border-color:var(--accent);transform:rotate(15deg); }
        .theme-toggle .icon-sun,.theme-toggle .icon-moon { position:absolute;font-size:1.1rem;transition:all .35s ease; }
        .theme-toggle .icon-sun  { opacity:1;transform:rotate(0deg) scale(1); }
        .theme-toggle .icon-moon { opacity:0;transform:rotate(90deg) scale(.5); }
        [data-theme="dark"] .theme-toggle .icon-sun  { opacity:0;transform:rotate(-90deg) scale(.5); }
        [data-theme="dark"] .theme-toggle .icon-moon { opacity:1;transform:rotate(0deg) scale(1); }
        [data-theme="dark"] .admin-topbar { background:var(--bg-card);border-bottom-color:var(--border); }
        [data-theme="dark"] .dropdown-menu { background:#122b1a !important;border-color:#1e4028 !important; }
        [data-theme="dark"] .dropdown-item { color:var(--text-primary) !important; }
        [data-theme="dark"] .dropdown-item:hover { background:#1e4028 !important; }
        [data-theme="dark"] .dropdown-divider { border-color:#1e4028 !important; }
        [data-theme="dark"] .data-table { background:var(--bg-card);border-color:var(--border); }
        [data-theme="dark"] table thead { background:#0a1f12 !important; }
        [data-theme="dark"] table th { color:var(--text-secondary) !important;border-color:var(--border) !important; }
        [data-theme="dark"] table td { border-color:var(--border) !important;color:var(--text-primary) !important; }
        [data-theme="dark"] table tbody tr:hover { background:#122b1a !important; }
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select { background:#122b1a !important;border-color:var(--border) !important;color:var(--text-primary) !important; }
        [data-theme="dark"] .modal-content { background:#0c2116 !important;border-color:var(--border) !important; }
        [data-theme="dark"] .modal-header { border-color:var(--border) !important; }
        [data-theme="dark"] .modal-footer { border-color:var(--border) !important;background:#0a1f12 !important; }
        [data-theme="dark"] .search-box input { background:#122b1a !important;color:var(--text-primary) !important;border-color:var(--border) !important; }
        [data-theme="dark"] .btn-light { background:#1e4028 !important;color:var(--text-primary) !important;border-color:var(--border) !important; }
        [data-theme="dark"] .pagination .page-link { background:#0c2116 !important;color:var(--text-secondary) !important;border-color:var(--border) !important; }
        [data-theme="dark"] .pagination .page-item.active .page-link { background:var(--accent) !important;color:#fff !important; }
        [data-theme="dark"] .input-group-text { background:#122b1a !important;border-color:var(--border) !important;color:var(--text-secondary) !important; }
        [data-theme="dark"] .input-group .form-control,[data-theme="dark"] .input-group .form-select { background:#122b1a !important;border-color:var(--border) !important;color:var(--text-primary) !important; }
        [data-theme="dark"] .alert-success { background:var(--success-bg) !important;color:#4ade80 !important;border-color:#166534 !important; }
        [data-theme="dark"] .alert-danger { background:var(--danger-bg) !important;color:#f87171 !important;border-color:#7f1d1d !important; }
        [data-theme="dark"] .alert-warning { background:var(--warning-bg) !important;color:#fbbf24 !important;border-color:#78350f !important; }
        [data-theme="dark"] .text-muted { color:var(--text-muted) !important; }
        .notif-dropdown { position:relative; }
        .notif-panel { display:none;position:absolute;top:calc(100% + 10px);right:0;width:340px;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);z-index:1060;overflow:hidden; }
        .notif-panel.open { display:block; }
        .notif-panel-head { display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border-bottom:1px solid var(--border); }
        .notif-panel-head h6 { margin:0;font-weight:700;font-size:.9rem;color:var(--text-primary); }
        .notif-mark-all { font-size:.75rem;color:var(--accent);background:none;border:none;cursor:pointer;font-weight:600;padding:0; }
        .notif-list { max-height:320px;overflow-y:auto; }
        .notif-item { display:flex;align-items:flex-start;gap:12px;padding:13px 18px;border-bottom:1px solid var(--border-light);cursor:pointer;transition:background .15s; }
        .notif-item:last-child { border-bottom:none; }
        .notif-item:hover { background:var(--bg-page); }
        .notif-item.unread { background:rgba(196,92,38,.05); }
        [data-theme="dark"] .notif-item.unread { background:rgba(196,92,38,.08); }
        .notif-icon { width:38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0; }
        .notif-body { flex:1;min-width:0; }
        .notif-body p { margin:0 0 3px;font-size:.83rem;color:var(--text-primary);line-height:1.4; }
        .notif-body span { font-size:.73rem;color:var(--text-muted); }
        .notif-unread-dot { width:8px;height:8px;border-radius:50%;background:var(--accent);flex-shrink:0;margin-top:5px; }
        .notif-panel-foot { padding:11px 18px;text-align:center;border-top:1px solid var(--border); }
        .notif-panel-foot a { font-size:.8rem;color:var(--accent);text-decoration:none;font-weight:600; }
        .msg-avatar { width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0; }
        .msg-avatar-placeholder { width:38px;height:38px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;flex-shrink:0; }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',-apple-system,BlinkMacSystemFont,sans-serif;background-color:var(--bg-page);color:var(--text-primary);font-size:.9375rem;line-height:1.55;-webkit-font-smoothing:antialiased; }
        /* Language toggle button */
        .lang-toggle { display:flex;flex-direction:column;align-items:center;justify-content:center;gap:1px; }
        .lang-opt { display:flex;align-items:center;gap:10px;width:100%;padding:10px 14px;background:transparent;border:none;color:var(--text-primary);font-size:.85rem;font-weight:600;cursor:pointer;transition:background .15s; }
        .lang-opt:hover { background:var(--bg-page); }
        .lang-opt.active { color:var(--accent); }
        .lang-opt span { font-size:1.1rem; }
        /* Khmer font when active */
        [lang="km"] body, [lang="km"] .sidebar-menu a span, [lang="km"] [data-i18n] { font-family:'Hanuman','Khmer',sans-serif !important; }
        .admin-layout { display:flex;min-height:100vh; }
        .admin-sidebar { width:var(--sidebar-width);background:var(--bg-sidebar);min-height:100vh;position:fixed;left:0;top:0;z-index:1000;display:flex;flex-direction:column;transition:width .25s ease;border-right:1px solid rgba(255,255,255,.06); }
        .sidebar-brand { padding:22px 20px;font-size:1.25rem;font-weight:700;color:#fafaf9;border-bottom:1px solid rgba(255,255,255,.06);display:flex;align-items:center;gap:10px;letter-spacing:-.02em; }
        .sidebar-brand i { color:var(--accent);font-size:1.4rem; }
        .sidebar-menu { list-style:none;padding:16px 12px;margin:0;flex:1; }
        .sidebar-menu li { margin-bottom:2px; }
        .sidebar-menu a { display:flex;align-items:center;gap:12px;padding:12px 14px;color:rgba(250,250,249,.7);text-decoration:none;transition:background .2s,color .2s;border-radius:var(--radius-md);font-weight:500;font-size:.9rem;border-left:3px solid transparent; }
        .sidebar-menu a:hover { background:var(--sidebar-surface);color:#fafaf9; }
        .sidebar-menu a.active { background:var(--sidebar-surface);color:#fafaf9;border-left-color:var(--accent); }
        .sidebar-menu a i { font-size:1.1rem;width:22px;text-align:center;opacity:.9; }
        .sidebar-footer { padding:12px;border-top:1px solid rgba(255,255,255,.06); }
        .sidebar-logout-btn { width:100%;display:flex;align-items:center;gap:12px;padding:12px 14px;background:transparent;border:1px solid rgba(239,68,68,.35);color:#fca5a5;text-decoration:none;transition:all .2s;border-radius:var(--radius-md);font-weight:600;font-size:.875rem;cursor:pointer; }
        .sidebar-logout-btn:hover { background:rgba(239,68,68,.15);color:#fecaca; }
        .dropdown-logout-btn { width:100%;display:flex;align-items:center;gap:10px;padding:10px 12px;background:var(--danger-bg);border:1px solid rgba(185,28,28,.3);border-radius:var(--radius-sm);color:var(--danger);font-weight:600;font-size:.875rem;cursor:pointer;transition:background .2s,color .2s; }
        .dropdown-logout-btn:hover { background:var(--danger);color:white; }
        .admin-main { flex:1;margin-left:var(--sidebar-width);min-height:100vh;display:flex;flex-direction:column; }
        .admin-topbar { background:var(--bg-card);padding:0 28px;height:var(--topbar-height);display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100; }
        .topbar-left { display:flex;align-items:center;gap:24px; }
        .page-title { font-size:.9375rem;font-weight:600;color:var(--text-primary); }
        .search-box { position:relative;width:280px; }
        .search-box input { width:100%;padding:10px 14px 10px 40px;border:1px solid var(--border);border-radius:var(--radius-lg);outline:none;font-size:.875rem;background:var(--bg-page);color:var(--text-primary);transition:border-color .2s; }
        .search-box input:focus { border-color:var(--accent); }
        .search-box i { position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.95rem; }
        .topbar-right { display:flex;align-items:center;gap:10px;position:relative;z-index:1050; }
        .topbar-icon { width:40px;height:40px;border-radius:var(--radius-md);background:var(--bg-page);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-secondary);cursor:pointer;transition:all .2s;position:relative; }
        .topbar-icon:hover { background:var(--primary);color:#fff;border-color:var(--primary); }
        .topbar-icon .badge-dot { position:absolute;top:8px;right:8px;width:8px;height:8px;background:var(--danger);border-radius:50%;border:2px solid var(--bg-card); }
        .user-profile { display:flex;align-items:center;gap:10px;padding:6px 12px 6px 6px;background:var(--bg-page);border-radius:var(--radius-lg);cursor:pointer;border:1px solid var(--border);transition:border-color .2s,background .2s; }
        .user-profile:hover { border-color:var(--accent);background:var(--bg-card); }
        #user-dropdown { position:relative;z-index:1050; }
        #user-dropdown .dropdown-menu { z-index:1060 !important;border-radius:var(--radius-md);border:1px solid var(--border); }
        .user-profile img { width:34px;height:34px;border-radius:50%;object-fit:cover; }
        .user-profile span { font-weight:600;color:var(--text-primary);font-size:.875rem; }
        .page-content { flex:1;padding:28px; }
        .stat-card { background:var(--bg-card);border-radius:var(--radius-lg);padding:22px;box-shadow:var(--shadow-sm);transition:box-shadow .2s,border-color .2s;border:1px solid var(--border);height:100%;position:relative;overflow:hidden; }
        .stat-card:hover { box-shadow:var(--shadow-md); }
        .stat-header { display:flex;justify-content:space-between;align-items:flex-start; }
        .stat-icon { width:48px;height:48px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:1.25rem; }
        .stat-icon.blue { background:var(--info-bg);color:var(--info); }
        .stat-icon.green { background:var(--success-bg);color:var(--success); }
        .stat-icon.orange { background:var(--orange-bg);color:var(--orange); }
        .stat-icon.purple { background:var(--purple-bg);color:var(--purple); }
        .stat-icon.red { background:var(--danger-bg);color:var(--danger); }
        .stat-icon.teal { background:var(--teal-bg);color:var(--teal); }
        .stat-content { flex:1; }
        .stat-value { font-size:1.65rem;font-weight:700;color:var(--text-primary);margin-bottom:2px;line-height:1.2;letter-spacing:-.02em; }
        .stat-label { color:var(--text-secondary);font-size:.8125rem;font-weight:500; }
        .data-table { background:var(--bg-card);border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border); }
        .table-header { padding:18px 24px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;background:var(--bg-card); }
        .table-header h5 { margin:0;font-weight:600;color:var(--text-primary);font-size:1rem; }
        .data-table table { width:100%;border-collapse:collapse; }
        .data-table th,.data-table td { padding:14px 24px;text-align:left; }
        .data-table th { background:var(--bg-page);color:var(--text-secondary);font-weight:600;font-size:.6875rem;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid var(--border); }
        .data-table tr { border-bottom:1px solid var(--border-light);transition:background .15s; }
        .data-table tbody tr:hover { background:var(--bg-page); }
        .data-table tr:last-child { border-bottom:none; }
        .data-table td { color:var(--text-primary);font-size:.875rem; }
        .status-badge { padding:5px 12px;border-radius:999px;font-size:.6875rem;font-weight:600;text-transform:capitalize;display:inline-block; }
        .status-badge.completed,.status-badge.active,.status-badge.paid { background:var(--success-bg);color:var(--success); }
        .status-badge.pending { background:var(--warning-bg);color:var(--warning); }
        .status-badge.processing,.status-badge.in_progress { background:var(--info-bg);color:var(--info); }
        .status-badge.cancelled,.status-badge.inactive { background:var(--danger-bg);color:var(--danger); }
        .action-btns { display:flex;gap:8px; }
        .action-btn { width:36px;height:36px;border:none;border-radius:var(--radius-sm);cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;text-decoration:none; }
        .action-btn.view { background:var(--info-bg);color:var(--info); }
        .action-btn.edit { background:var(--warning-bg);color:var(--warning); }
        .action-btn.delete { background:var(--danger-bg);color:var(--danger); }
        .action-btn:hover { opacity:.9;transform:scale(1.05); }
        .alert-card { background:var(--bg-card);border-radius:var(--radius-md);padding:14px 18px;margin-bottom:12px;display:flex;align-items:center;gap:14px;border:1px solid transparent;border-left-width:4px; }
        .alert-card.warning { border-left:4px solid var(--warning);background:var(--warning-bg); }
        .alert-card.danger  { border-left:4px solid var(--danger);background:var(--danger-bg); }
        .alert-card.info    { border-left:4px solid var(--info);background:var(--info-bg); }
        .alert-card.success { border-left:4px solid var(--success);background:var(--success-bg); }
        .alert-icon { width:40px;height:40px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0; }
        .alert-card.warning .alert-icon,.alert-card.danger .alert-icon,.alert-card.info .alert-icon,.alert-card.success .alert-icon { background:#fff; }
        .alert-card.warning .alert-icon { color:var(--warning); }
        .alert-card.danger  .alert-icon { color:var(--danger); }
        .alert-card.info    .alert-icon { color:var(--info); }
        .alert-card.success .alert-icon { color:var(--success); }
        .alert-content h6 { margin:0 0 2px;font-weight:600;color:var(--text-primary);font-size:.875rem; }
        .alert-content p  { margin:0;font-size:.8125rem;color:var(--text-secondary); }
        .quick-action-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:14px; }
        .quick-action-btn { background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-md);padding:20px 16px;text-align:center;cursor:pointer;transition:border-color .2s,background .2s,transform .2s;text-decoration:none;display:block; }
        .quick-action-btn:hover { border-color:var(--accent);background:var(--bg-page);transform:translateY(-2px); }
        .quick-action-btn i { font-size:1.5rem;color:var(--accent);margin-bottom:10px;display:block; }
        .quick-action-btn span { display:block;font-weight:600;color:var(--text-primary);font-size:.875rem; }
        .chart-card { background:var(--bg-card);border-radius:var(--radius-lg);padding:22px;border:1px solid var(--border); }
        .chart-header { display:flex;justify-content:space-between;align-items:center;margin-bottom:20px; }
        .chart-header h5 { margin:0;font-weight:600;color:var(--text-primary);font-size:1rem; }
        .product-card { display:flex;align-items:center;padding:12px;border-radius:var(--radius-md);background:var(--bg-page);margin-bottom:10px;transition:background .2s; }
        .product-card:hover { background:var(--border-light); }
        .product-card img { width:48px;height:48px;border-radius:var(--radius-sm);object-fit:cover;margin-right:14px; }
        .product-card h6 { margin:0 0 2px;font-weight:600;font-size:.875rem;color:var(--text-primary); }
        .product-card small { color:var(--text-secondary);font-size:.8125rem; }
        .page-header { display:flex;justify-content:space-between;align-items:center;margin-bottom:28px; }
        .page-header h4 { margin:0 0 4px;font-weight:700;color:var(--text-primary);font-size:1.375rem; }
        .page-header p { margin:0;color:var(--text-secondary);font-size:.875rem; }
        .btn-primary { background:var(--primary);border-color:var(--primary);padding:10px 20px;border-radius:var(--radius-md);font-weight:600;font-size:.875rem;transition:background .2s,border-color .2s; }
        .btn-primary:hover { background:var(--primary-dark);border-color:var(--primary-dark); }
        .btn-secondary { background:var(--bg-card);border:1px solid var(--border);color:var(--text-secondary);padding:10px 20px;border-radius:var(--radius-md);font-weight:600;font-size:.875rem; }
        .btn-secondary:hover { background:var(--bg-page);color:var(--text-primary);border-color:var(--text-muted); }
        .btn-sm { padding:6px 14px;border-radius:var(--radius-sm);font-size:.8125rem; }
        .form-control,.form-select { border:1px solid var(--border);border-radius:var(--radius-md);padding:10px 14px;font-size:.875rem;background:var(--bg-card);color:var(--text-primary); }
        .form-control:focus,.form-select:focus { border-color:var(--accent);outline:none;box-shadow:0 0 0 3px rgba(196,92,38,.15); }
        .form-label { font-weight:600;color:var(--text-primary);margin-bottom:6px;font-size:.875rem; }
        .alert { border-radius:var(--radius-md);padding:14px 18px;border:1px solid transparent; }
        .alert-success { background:var(--success-bg);color:var(--success); }
        .pagination { margin-top:20px; }
        .page-link { border:1px solid var(--border);border-radius:var(--radius-sm);margin:0 2px;color:var(--text-secondary);padding:8px 14px;font-weight:500;font-size:.875rem; }
        .page-link:hover { background:var(--bg-page);color:var(--primary);border-color:var(--border); }
        .page-item.active .page-link { background:var(--primary);color:#fff;border-color:var(--primary); }
        @media(max-width:1200px) { .admin-sidebar{width:72px;} .sidebar-brand span,.sidebar-menu a span,.sidebar-footer a span{display:none;} .sidebar-brand{justify-content:center;padding:20px 0;} .sidebar-menu a,.sidebar-footer a{justify-content:center;padding:12px;} .admin-main{margin-left:72px;} .search-box{width:200px;} }
        @media(max-width:992px) { .search-box{display:none;} }
        @media(max-width:768px) {
            .admin-sidebar{transform:translateX(-100%);width:var(--sidebar-width);z-index:1100;transition:transform .28s ease;}
            .admin-sidebar.show{transform:translateX(0);}
            .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:1099;}
            .sidebar-overlay.show{display:block;}
            .admin-main{margin-left:0;}
            .page-content{padding:16px;}
            .data-table th,.data-table td{padding:10px 14px;font-size:.8rem;}
            .page-header{flex-direction:column;align-items:flex-start;gap:12px;}
            .topbar-hamburger{display:flex !important;}
            .stat-value{font-size:1.3rem;}
            .pos-wrap{flex-direction:column;height:auto;overflow:visible;}
            .pos-left{height:60vh;overflow:hidden;}
            .pos-right{width:100%;border-left:none;border-top:1.5px solid var(--border);max-height:50vh;}
        }
        @media(max-width:480px) { .admin-topbar{padding:0 14px;} .page-content{padding:12px;} .topbar-right{gap:6px;} .user-profile span{display:none;} .data-table th,.data-table td{padding:8px 10px;font-size:.75rem;} }
        ::-webkit-scrollbar{width:6px;height:6px;}
        ::-webkit-scrollbar-track{background:var(--bg-page);}
        ::-webkit-scrollbar-thumb{background:#a8a29e;border-radius:4px;}
        ::-webkit-scrollbar-thumb:hover{background:#78716c;}
        .modal-backdrop{z-index:1040;display:none !important;background-color:rgba(0,0,0,.5);opacity:1;}
        .modal{z-index:1050;overflow:auto !important;}
        .modal.show{display:flex !important;align-items:flex-start !important;padding:30px 15px !important;}
        .modal-dialog{margin:20px auto;max-width:600px;}
        .modal-content{border:none;border-radius:var(--radius-lg);box-shadow:var(--shadow-lg);}
        .modal-header{border-bottom:1px solid var(--border-light);padding:20px 24px;}
        .modal-title{font-weight:600;color:var(--text-primary);}
        .modal-body{padding:24px;overflow-y:auto;max-height:calc(100vh - 200px);}
        .modal-footer{border-top:1px solid var(--border-light);padding:16px 24px;}
        body.modal-open{overflow:auto !important;padding-right:0 !important;}
        .popup-mode .admin-sidebar,.popup-mode .admin-topbar{display:none !important;}
        .popup-mode .admin-main{margin-left:0;}
        .popup-mode .page-content{padding:20px;}
        body.popup-mode{background:#fff;}
        @keyframes fadeIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
        .stat-card{animation:fadeIn .35s ease forwards;}
        .stat-card:nth-child(1){animation-delay:.03s;}
        .stat-card:nth-child(2){animation-delay:.06s;}
        .stat-card:nth-child(3){animation-delay:.09s;}
        .stat-card:nth-child(4){animation-delay:.12s;}
        .stat-card:nth-child(5){animation-delay:.15s;}
        .stat-card:nth-child(6){animation-delay:.18s;}
    </style>
    @yield('styles')
</head>
<body class="{{ request()->query('popup') ? 'popup-mode' : '' }}">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-cup-hot-fill"></i>
            <span>Sassy Latte</span>
        </div>
        <ul class="sidebar-menu">
            @if(session('admin_role') === 'admin')
            <li><a href="{{ route($rp.'.dashboard') }}" class="{{ request()->routeIs($rp.'.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2-fill"></i><span data-i18n="dashboard">Dashboard</span></a></li>
            @endif
            <li><a href="{{ route($rp.'.menu') }}" class="{{ request()->routeIs($rp.'.menu') ? 'active' : '' }}"><i class="bi bi-cup-hot-fill"></i><span data-i18n="menu">Menu</span></a></li>
            @if(session('admin_role') === 'admin')
            <li><a href="{{ route($rp.'.products') }}" class="{{ request()->routeIs($rp.'.products*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill"></i><span data-i18n="products">Products</span></a></li>
            <li><a href="{{ route($rp.'.categories') }}" class="{{ request()->routeIs($rp.'.categories*') ? 'active' : '' }}"><i class="bi bi-tags-fill"></i><span data-i18n="categories">Categories</span></a></li>
            @endif
            <li><a href="{{ route($rp.'.orders') }}" class="{{ request()->routeIs($rp.'.orders*') ? 'active' : '' }}"><i class="bi bi-receipt"></i><span data-i18n="orders">Orders</span></a></li>
            @if(session('admin_role') === 'admin')
            <li><a href="{{ route($rp.'.customers') }}" class="{{ request()->routeIs($rp.'.customers*') ? 'active' : '' }}"><i class="bi bi-people-fill"></i><span data-i18n="customers">Customers</span></a></li>
            <li><a href="{{ route('admin.staff') }}" class="{{ request()->routeIs('admin.staff*') ? 'active' : '' }}"><i class="bi bi-person-badge-fill"></i><span data-i18n="staff">Staff</span></a></li>
            @endif
        </ul>
        <div class="sidebar-footer">
            <form action="{{ route($rp.'.logout') }}" method="POST" style="width:100%;">
                @csrf
                <button type="submit" class="sidebar-logout-btn"><i class="bi bi-box-arrow-left"></i><span data-i18n="logout">Logout</span></button>
            </form>
        </div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <main class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <button class="topbar-hamburger topbar-icon" id="sidebarToggle" style="display:none;" title="Menu">
                    <i class="bi bi-list" style="font-size:1.2rem;"></i>
                </button>
            </div>
            <div class="topbar-right">
                <button class="theme-toggle topbar-icon" id="themeToggle" title="Toggle Dark/Light Mode">
                    <i class="bi bi-sun-fill icon-sun"></i>
                    <i class="bi bi-moon-fill icon-moon"></i>
                </button>
                <!-- Language Switcher -->
                <div class="lang-dropdown-wrap" style="position:relative;">
                    <button class="topbar-icon lang-toggle" id="langToggle" title="Switch Language" onclick="toggleLangMenu()" style="font-size:.75rem;font-weight:700;letter-spacing:.03em;gap:3px;flex-direction:column;line-height:1;">
                        <span id="langFlag" style="font-size:1.1rem;line-height:1;">🇺🇸</span>
                        <span id="langLabel" style="font-size:.6rem;font-weight:700;color:var(--text-muted);">EN</span>
                    </button>
                    <div id="langMenu" style="display:none;position:absolute;top:calc(100% + 8px);right:0;background:var(--bg-card);border:1px solid var(--border);border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.12);min-width:130px;z-index:9999;overflow:hidden;">
                        <button onclick="selectLang('en')"  class="lang-opt" id="langOpt-en"><span>🇺🇸</span> English</button>
                        <button onclick="selectLang('km')"  class="lang-opt" id="langOpt-km"><span>🇰🇭</span> ខ្មែរ</button>
                        <button onclick="selectLang('zh')"  class="lang-opt" id="langOpt-zh"><span>🇨🇳</span> 中文</button>
                    </div>
                </div>
                @php
                    $notifOrders = \App\Models\Order::with('user')->orderBy('created_at','desc')->take(3)->get();
                    $notifLowStock = \App\Models\Product::where('qty','>',0)->where('qty','<',5)->where('status',1)->orderBy('qty','asc')->take(3)->get();
                    $notifNewUsers = \App\Models\User::where('created_at','>=',now()->subHours(48))->orderBy('created_at','desc')->take(2)->get();
                    $notifications = collect();
                    foreach($notifOrders as $order){$notifications->push(['icon'=>'bi-bag-check','bg'=>'var(--orange-bg)','color'=>'var(--orange)','text'=>'New order <strong>#'.($order->order_number??$order->id).'</strong> from '.e($order->customer_name?:($order->user->name??'a customer')).'.','time'=>$order->created_at->diffForHumans(),'unread'=>$order->created_at->gt(now()->subHours(1))]);}
                    foreach($notifLowStock as $p){$notifications->push(['icon'=>'bi-exclamation-triangle','bg'=>'var(--danger-bg)','color'=>'var(--danger)','text'=>'<strong>Low stock:</strong> '.e($p->name).' has only '.$p->qty.' left.','time'=>'Stock alert','unread'=>true]);}
                    foreach($notifNewUsers as $u){$notifications->push(['icon'=>'bi-person-check','bg'=>'var(--success-bg)','color'=>'var(--success)','text'=>'<strong>'.e($u->name).'</strong> just registered.','time'=>$u->created_at->diffForHumans(),'unread'=>true]);}
                    $unreadNotifCount = $notifications->where('unread',true)->count();
                @endphp
                <div class="notif-dropdown" id="notifDropdown">
                    <button class="topbar-icon" id="notifBtn" onclick="togglePanel('notifPanel','msgPanel')" title="Notifications">
                        <i class="bi bi-bell"></i>
                        @if($unreadNotifCount > 0)<span class="badge-dot" id="notifDot"></span>@endif
                    </button>
                    <div class="notif-panel" id="notifPanel">
                        <div class="notif-panel-head">
                            <h6><i class="bi bi-bell me-2"></i>Notifications @if($unreadNotifCount > 0)<span style="background:var(--danger);color:#fff;font-size:.65rem;padding:2px 7px;border-radius:999px;margin-left:6px;">{{ $unreadNotifCount }}</span>@endif</h6>
                            <button class="notif-mark-all" onclick="markAllRead()">Mark all read</button>
                        </div>
                        <div class="notif-list" id="notifList">
                            @forelse($notifications as $n)
                            <div class="notif-item {{ $n['unread'] ? 'unread' : '' }}">
                                <div class="notif-icon" style="background:{{ $n['bg'] }};color:{{ $n['color'] }};"><i class="bi {{ $n['icon'] }}"></i></div>
                                <div class="notif-body"><p>{!! $n['text'] !!}</p><span>{{ $n['time'] }}</span></div>
                                @if($n['unread'])<div class="notif-unread-dot"></div>@endif
                            </div>
                            @empty
                            <div class="notif-item" style="justify-content:center;padding:28px 18px;">
                                <div style="text-align:center;color:var(--text-muted);"><i class="bi bi-bell-slash" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4;"></i><span style="font-size:.82rem;">No notifications</span></div>
                            </div>
                            @endforelse
                        </div>
                        <div class="notif-panel-foot"><a href="{{ route($rp.'.orders') }}">View all orders →</a></div>
                    </div>
                </div>
                <div class="notif-dropdown" id="msgDropdown">
                    @php $unreadMsgs = \App\Models\ContactMessage::where('is_read',false)->count(); @endphp
                    <button class="topbar-icon" id="msgBtn" onclick="togglePanel('msgPanel','notifPanel')" title="Messages">
                        <i class="bi bi-chat-dots"></i>
                        @if($unreadMsgs > 0)<span class="badge-dot" id="msgDot"></span>@endif
                    </button>
                    <div class="notif-panel" id="msgPanel">
                        <div class="notif-panel-head">
                            <h6><i class="bi bi-chat-dots me-2"></i>Messages @if($unreadMsgs > 0)<span class="badge bg-danger ms-1" style="font-size:.7rem;">{{ $unreadMsgs }}</span>@endif</h6>
                            <button class="notif-mark-all" onclick="markAllMsgRead()">Mark all read</button>
                        </div>
                        <div class="notif-list">
                            @php $contactMsgs = \App\Models\ContactMessage::latest()->take(10)->get(); $colors=['var(--primary)','var(--teal)','var(--purple)','var(--success)','var(--info)']; @endphp
                            @forelse($contactMsgs as $i => $msg)
                            <div class="notif-item {{ !$msg->is_read ? 'unread' : '' }}">
                                <div class="msg-avatar-placeholder" style="background:{{ $colors[$i % count($colors)] }};">{{ strtoupper(substr($msg->name,0,1)) }}</div>
                                <div class="notif-body"><p><strong>{{ $msg->name }}</strong> — "{{ \Str::limit($msg->message,55) }}"</p><span>{{ $msg->subject }} · {{ $msg->created_at->diffForHumans() }}</span></div>
                                @if(!$msg->is_read)<div class="notif-unread-dot"></div>@endif
                            </div>
                            @empty
                            <div class="notif-item" style="justify-content:center;padding:28px 18px;">
                                <div style="text-align:center;color:var(--text-muted);"><i class="bi bi-chat-dots" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4;"></i><span style="font-size:.82rem;">No messages yet</span></div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="user-profile dropdown" id="user-dropdown">
                    @php $adminAvatar = session('admin_avatar'); @endphp
                    <button class="btn btn-secondary dropdown-toggle d-flex align-items-center gap-2 px-3 py-2" type="button" id="adminUserDropdownBtn" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                        @if($adminAvatar)
                            <img src="{{ asset('storage/'.$adminAvatar) }}" alt="Admin" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(session('admin_name','Admin')) }}&background=c45c26&color=fff" alt="Admin" class="rounded-circle" style="width:36px;height:36px;">
                        @endif
                        <span class="fw-semibold">{{ session('admin_name','Admin') }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg" style="min-width:250px;border-radius:12px;border:1px solid var(--border);padding:8px;">
                        <li class="px-3 py-2 d-flex align-items-center gap-3">
                            @if($adminAvatar)
                                <img src="{{ asset('storage/'.$adminAvatar) }}" class="rounded-circle" style="width:42px;height:42px;object-fit:cover;flex-shrink:0;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(session('admin_name','Admin')) }}&background=c45c26&color=fff&size=80" class="rounded-circle" style="width:42px;height:42px;flex-shrink:0;">
                            @endif
                            <div>
                                <div style="font-weight:700;color:var(--text-primary);">{{ session('admin_name') }}</div>
                                <div style="font-size:.8rem;color:var(--text-muted);">{{ session('admin_email') }}</div>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider my-2"></li>
                        <li class="px-3 py-1"><small style="color:var(--text-muted);"><i class="bi bi-shield-check me-2"></i>Role: <strong>{{ ucfirst(session('admin_role','staff')) }}</strong></small></li>
                        <li><hr class="dropdown-divider my-2"></li>
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center gap-2" style="border-radius:8px;padding:10px 12px;font-weight:500;" data-bs-toggle="modal" data-bs-target="#myProfileModal">
                                <i class="bi bi-person-circle" style="color:#c45c26;"></i><span data-i18n="my_profile">My Profile</span>
                            </button>
                        </li>
                        @if(session('admin_role') === 'admin')
                        <li><hr class="dropdown-divider my-2"></li>
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center gap-2" style="border-radius:8px;padding:10px 12px;font-weight:500;" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                                <i class="bi bi-person-plus" style="color:#14b8a6;"></i><span data-i18n="add_staff">Add Staff</span>
                            </button>
                        </li>
                        @endif
                        <li><hr class="dropdown-divider my-2"></li>
                        <li>
                            <button type="button" class="dropdown-item d-flex align-items-center gap-2" style="border-radius:8px;padding:10px 12px;font-weight:500;" onclick="openSwitchModal()">
                                <i class="bi bi-arrow-left-right" style="color:#6366f1;"></i><span data-i18n="switch_account">Switch Account</span>
                            </button>
                        </li>
                        <li><hr class="dropdown-divider my-2"></li>
                        <li>
                            <form action="{{ route($rp.'.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-logout-btn"><i class="bi bi-box-arrow-right"></i><span data-i18n="logout">Logout</span></button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        <div class="page-content">
            @yield('content')
        </div>
        @if(session('admin_role') === 'admin')
        <div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:16px;border:none;overflow:hidden;">
                    <div class="modal-header" style="background:linear-gradient(135deg,#0f172a,#1e293b);color:white;border:none;padding:20px 24px;">
                        <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Add New Staff</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.staff.store') }}" method="POST">
                        @csrf
                        <div class="modal-body" style="padding:24px;">
                            @if(session('staff_success'))<div class="alert alert-success d-flex align-items-center gap-2" style="border-radius:10px;"><i class="bi bi-check-circle"></i> {{ session('staff_success') }}</div>@endif
                            @if(session('staff_error'))<div class="alert alert-danger d-flex align-items-center gap-2" style="border-radius:10px;"><i class="bi bi-exclamation-circle"></i> {{ session('staff_error') }}</div>@endif
                            <div class="mb-3"><label class="form-label fw-semibold">Full Name</label><input type="text" name="name" class="form-control" placeholder="Enter staff name" required style="border-radius:10px;padding:12px 16px;"></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Email Address</label><input type="email" name="email" class="form-control" placeholder="Enter email address" required style="border-radius:10px;padding:12px 16px;"></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Phone Number</label><input type="text" name="phone" class="form-control" placeholder="+855 xx xxx xxxx" style="border-radius:10px;padding:12px 16px;"></div>
                            <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" placeholder="Min 8 characters" required minlength="8" style="border-radius:10px;padding:12px 16px;"></div>
                            <input type="hidden" name="role" value="staff">
                        </div>
                        <div class="modal-footer" style="border:none;padding:16px 24px;background:var(--bg-page);">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px;padding:10px 20px;">Cancel</button>
                            <button type="submit" class="btn" style="background:linear-gradient(135deg,#14b8a6,#0d9488);color:white;border-radius:10px;padding:10px 24px;font-weight:600;border:none;"><i class="bi bi-person-plus me-2"></i>Add Staff</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </main>
</div>

<!-- My Profile Modal -->
<div class="modal fade" id="myProfileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:500px;">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;">
            <div style="background:linear-gradient(135deg,#1c1917,#3a2e28);padding:28px;position:relative;">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="position:absolute;top:16px;right:16px;"></button>
                <div class="d-flex align-items-center gap-4">
                    <div style="position:relative;display:inline-block;">
                        @php $av = session('admin_avatar'); @endphp
                        <img id="profileAvatarPreview" src="{{ $av ? asset('storage/'.$av) : 'https://ui-avatars.com/api/?name='.urlencode(session('admin_name','Admin')).'&background=c45c26&color=fff&size=160' }}" class="rounded-circle" style="width:80px;height:80px;object-fit:cover;border:3px solid rgba(255,255,255,.2);">
                        <label for="avatarInput" style="position:absolute;bottom:0;right:0;width:26px;height:26px;background:#c45c26;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;border:2px solid #1c1917;"><i class="bi bi-camera-fill" style="font-size:.65rem;color:#fff;"></i></label>
                    </div>
                    <div style="color:#fff;">
                        <h5 style="font-weight:700;margin-bottom:3px;">{{ session('admin_name') }}</h5>
                        <p style="opacity:.7;font-size:.82rem;margin-bottom:6px;">{{ session('admin_email') }}</p>
                        <span style="background:rgba(196,92,38,.3);color:#fbbf24;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:600;"><i class="bi bi-shield-check me-1"></i>{{ ucfirst(session('admin_role','staff')) }}</span>
                    </div>
                </div>
            </div>
            <div style="padding:24px;background:var(--bg-card);">
                @if(session('profile_success'))<div class="alert alert-success d-flex align-items-center gap-2 mb-3" style="border-radius:10px;font-size:.875rem;"><i class="bi bi-check-circle-fill"></i> {{ session('profile_success') }}</div>@endif
                <form action="{{ route($rp.'.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none;" onchange="previewAvatar(this)">
                    <div class="row g-3">
                        <div class="col-12"><label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Full Name</label><input type="text" name="name" class="form-control" value="{{ session('admin_name') }}" required style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);"></div>
                        <div class="col-12"><label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Email Address</label><input type="email" class="form-control" value="{{ session('admin_email') }}" disabled style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-muted);opacity:.7;"><small style="color:var(--text-muted);font-size:.75rem;">Email cannot be changed</small></div>
                        <div class="col-12"><label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Phone Number</label><input type="text" name="phone" class="form-control" placeholder="+855 xx xxx xxxx" value="{{ \App\Models\Admin::find(session('admin_id'))?->phone }}" style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);"></div>
                        <div class="col-12"><hr style="border-color:var(--border);margin:4px 0;"></div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">New Password <span style="color:var(--text-muted);font-weight:400;">(leave blank to keep current)</span></label>
                            <div style="position:relative;"><input type="password" name="password" id="profilePwd" class="form-control" placeholder="Min 6 characters" style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);padding-right:44px;"><span onclick="toggleProfilePwd('profilePwd','profilePwdIcon')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--text-muted);"><i class="bi bi-eye" id="profilePwdIcon"></i></span></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Confirm Password</label>
                            <div style="position:relative;"><input type="password" name="password_confirmation" id="profilePwdC" class="form-control" placeholder="Repeat new password" style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);padding-right:44px;"><span onclick="toggleProfilePwd('profilePwdC','profilePwdCIcon')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--text-muted);"><i class="bi bi-eye" id="profilePwdCIcon"></i></span></div>
                        </div>
                    </div>
                    <button type="submit" class="btn w-100 mt-4 py-2 fw-bold" style="background:var(--primary);color:#fff;border:none;border-radius:12px;"><i class="bi bi-check-lg me-2"></i>Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Switch Account Modal -->
<div class="modal fade" id="switchAccountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content" style="border-radius:20px;border:none;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.2);">
            <div style="background:#1c1917;color:#fafaf9;padding:28px;text-align:center;position:relative;">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" style="position:absolute;top:16px;right:16px;"></button>
                <div style="width:52px;height:52px;background:rgba(255,255,255,.1);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:12px;"><i class="bi bi-arrow-left-right"></i></div>
                <h5 style="font-weight:700;margin-bottom:4px;">Switch Account</h5>
                <p style="opacity:.75;font-size:.85rem;margin:0;">Sign in with a different account</p>
            </div>
            <div style="padding:28px;background:var(--bg-card);">
                <div id="switchLoginError" class="alert alert-danger d-none mb-3" style="border-radius:10px;font-size:.85rem;"></div>
                <form id="switchLoginForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Email</label>
                        <input type="email" id="switchEmail" class="form-control" placeholder="admin@example.com" required style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" style="font-size:.82rem;font-weight:600;color:var(--text-secondary);">Password</label>
                        <div style="position:relative;">
                            <input type="password" id="switchPassword" class="form-control" placeholder="••••••••" required style="border-radius:10px;background:var(--bg-page);border-color:var(--border);color:var(--text-primary);padding-right:44px;">
                            <span onclick="toggleSwitchPwd()" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:var(--text-muted);"><i class="bi bi-eye" id="switchPwdIcon"></i></span>
                        </div>
                    </div>
                    <button type="submit" id="switchLoginBtn" class="btn w-100 py-2 fw-bold" style="background:linear-gradient(135deg,#c45c26,#ea580c);color:#fff;border:none;border-radius:12px;">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
@yield('scripts')
<script>
// Theme toggle
const themeToggle = document.getElementById('themeToggle');
if(themeToggle){
    themeToggle.addEventListener('click',function(){
        const html = document.documentElement;
        const isDark = html.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('sassy_admin_theme', newTheme);
    });
}
// Sidebar toggle (mobile)
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.querySelector('.admin-sidebar');
const overlay = document.getElementById('sidebarOverlay');
if(sidebarToggle){
    sidebarToggle.addEventListener('click',function(){
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });
}
if(overlay){
    overlay.addEventListener('click',function(){
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
}
// Notification panels
function togglePanel(openId, closeId){
    const open = document.getElementById(openId);
    const close = document.getElementById(closeId);
    if(close) close.classList.remove('open');
    if(open) open.classList.toggle('open');
}
document.addEventListener('click',function(e){
    if(!e.target.closest('#notifDropdown') && !e.target.closest('#msgDropdown')){
        document.querySelectorAll('.notif-panel').forEach(p=>p.classList.remove('open'));
    }
});
function markAllRead(){
    document.querySelectorAll('#notifList .notif-item.unread').forEach(el=>{el.classList.remove('unread');});
    const dot = document.getElementById('notifDot');
    if(dot) dot.remove();
}
function markAllMsgRead(){
    fetch('{{ route($rp.".messages.mark-read") }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'}});
    document.querySelectorAll('#msgPanel .notif-item.unread').forEach(el=>el.classList.remove('unread'));
    const dot = document.getElementById('msgDot');
    if(dot) dot.remove();
}
function previewAvatar(input){
    if(input.files && input.files[0]){
        const reader = new FileReader();
        reader.onload = e => { document.getElementById('profileAvatarPreview').src = e.target.result; };
        reader.readAsDataURL(input.files[0]);
    }
}
function toggleProfilePwd(inputId, iconId){
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if(input.type === 'password'){ input.type='text'; icon.className='bi bi-eye-slash'; }
    else { input.type='password'; icon.className='bi bi-eye'; }
}

function openSwitchModal() {
    // Close dropdown first, then open modal after a short delay
    const dropdownEl = document.getElementById('adminUserDropdownBtn');
    const dropdown = bootstrap.Dropdown.getInstance(dropdownEl);
    if (dropdown) dropdown.hide();
    setTimeout(function() {
        // Reset form
        document.getElementById('switchLoginForm').reset();
        document.getElementById('switchLoginError').classList.add('d-none');
        new bootstrap.Modal(document.getElementById('switchAccountModal')).show();
    }, 150);
}

function toggleSwitchPwd() {
    const input = document.getElementById('switchPassword');
    const icon  = document.getElementById('switchPwdIcon');
    if (input.type === 'password') { input.type = 'text';     icon.className = 'bi bi-eye-slash'; }
    else                           { input.type = 'password'; icon.className = 'bi bi-eye'; }
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('switchLoginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn   = document.getElementById('switchLoginBtn');
        const error = document.getElementById('switchLoginError');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
        error.classList.add('d-none');
        try {
            const res = await fetch('{{ route("admin.login.post") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({ email: document.getElementById('switchEmail').value, password: document.getElementById('switchPassword').value })
            });
            const data = await res.json();
            if (data.success) {
                window.location.href = data.redirect || '{{ route("admin.dashboard") }}';
            } else {
                error.textContent = data.message || 'Invalid credentials.';
                error.classList.remove('d-none');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
            }
        } catch(err) {
            error.textContent = 'Something went wrong. Please try again.';
            error.classList.remove('d-none');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
        }
    });
});

// ── i18n Language System ──
const i18n = {
    en: {
        dashboard:  'Dashboard',
        menu:       'Menu',
        products:   'Products',
        categories: 'Categories',
        orders:     'Orders',
        customers:  'Customers',
        logout:     'Logout',
        checkout:   'Checkout',
        pay:        'Pay',
        all:        'All',
        in_stock:   'In Stock',
        out_of_stock:'Out of Stock',
        dine_in:    'Dine In',
        takeaway:   'Takeaway',
        pick_up:    'Takeaway',
        delivery:   'Delivery',
        manage_orders: 'Manage customer orders',
        view_update_orders: 'View and update order status',
        period_all_orders: 'All Orders',
        period_today_orders: "Today's Orders",
        period_week_orders: 'This Week',
        period_month_orders: 'This Month',
        name:       'Name',
        qty:        'QTY',
        price:      'Price',
        no_items:   'No items added yet',
        discount_pct:'Discount (%)',
        product_savings:'Product Savings',
        sub_total:  'Sub Total',
        total:      'Total',
        scan_to_pay:'Scan to Pay',
        show_qr:    'Show this QR code to the customer',
        order_total:'Order Total',
        you_saved:  'You Saved',
        payment_ref:'Payment Ref',
        cancel:     'Cancel',
        confirm_payment:'Confirm Payment',
        search_items:'Search items...',
        table_seat: 'Table / Seat number',
        customer_phone: 'Customer phone number',
        'my_profile':     'My Profile',
        'add_staff':      'Add Staff',
        'switch_account': 'Switch Account',
        'mark_all_read':  'Mark all read',
        'notifications':  'Notifications',
        'messages':       'Messages',
        // Products page
        manage_inventory: 'Manage your product inventory',
        bulk_actions:     'Bulk Actions',
        delete_selected:  'Delete Selected',
        set_active:       'Set Active',
        set_inactive:     'Set Inactive',
        add_product:      'Add Product',
        search_products:  'Search products by name...',
        clear:            'Clear',
        all_products:     'All Products',
        image:            'Image',
        stock:            'Stock',
        rating:           'Rating',
        actions:          'Actions',
        no_products:      'No products found',
        edit_product:     'Edit Product',
        product_name:     'Product Name',
        quantity:         'Quantity',
        description:      'Description',
        discount_expires: 'Discount Expires At',
        current_image:    'Current Image',
        replace_image:    'Replace Image (optional)',
        save_changes:     'Save Changes',
        add_new_product:  'Add New Product',
        product_image:    'Product Image',
        delete_product:   'Delete Product?',
        delete:           'Delete',
        cancel:           'Cancel',
        active:           'Active',
        inactive:         'Inactive',
        view_only:        'View only',
        // Orders page
        period_all:       'All',
        period_today:     'Today',
        period_week:      'This Week',
        period_month:     'This Month',
        revenue:          'Revenue',
        pending:          'Pending',
        completed:        'Completed',
        order_num:        'Order #',
        customer:         'Customer',
        amount:           'Amount',
        type:             'Type',
        date:             'Date',
        status:           'Status',
        processing:       'Processing',
        cancelled:        'Cancelled',
        receipt:          'Receipt',
        no_orders:        'No orders found',
        order_receipt:    'Order Receipt',
        // Categories page
        manage_categories:'Manage product categories',
        add_category:     'Add Category',
        no_categories:    'No categories found',
        add_new_category: 'Add New Category',
        category_name:    'Category Name',
        update_category:  'Update Category',
        edit_category:    'Edit Category',
        // Customers page
        manage_customers: 'Manage your customers',
        all_customers:    'All Customers',
        id:               'ID',
        email:            'Email',
        joined_date:      'Joined Date',
        no_customers:     'No customers found',
        customer_details: 'Customer Details',
        // Dashboard
        admin_dashboard:  'Admin Dashboard',
        staff_dashboard:  'Staff Dashboard',
        welcome_back:     'Welcome back!',
        shop_overview:    "Here's your shop overview.",
        todays_overview:  "Here's today's overview.",
        total_orders:     'Total Orders',
        total_revenue:    'Total Revenue',
        low_stock_alerts: 'Low Stock Alerts',
        quick_actions:    'Quick Actions',
        view_orders:      'View Orders',
        sales_overview:   'Sales Overview',
        last_7_days:      'Last 7 Days',
        week:             'Week',
        day:              'Day',
        month:            'Month',
        alerts:           'Alerts',
        low_stock:        'Low Stock',
        all_good:         'All Good!',
        no_low_stock:     'No low stock alerts',
        recent_orders:    'Recent Orders',
        view_all:         'View All',
        payment:          'Payment',
        top_selling:      'Top Selling Products',
        order_status_breakdown: 'Order Status Breakdown',
        stock_alerts:     'Stock Alerts',
        // Staff page
        staff:            'Staff',
        manage_staff:     'Manage your team members',
        // POS
        add:              'Add',
        // Category names
        coffee:           'Coffee',
        tea:              'Tea',
        pastries:         'Pastries',
        'cold drinks':    'Cold Drinks',
        snacks:           'Snacks',
        food:             'Food',
        drinks:           'Drinks',
        desserts:         'Desserts',
    },
    km: {
        dashboard:  'ផ្ទាំងគ្រប់គ្រង',
        menu:       'ម៉ឺនុយ',
        products:   'ផលិតផល',
        categories: 'ប្រភេទ',
        orders:     'បញ្ជាទិញ',
        customers:  'អតិថិជន',
        logout:     'ចាកចេញ',
        checkout:   'ទូទាត់',
        pay:        'បង់ប្រាក់',
        all:        'ទាំងអស់',
        in_stock:   'មានស្តុក',
        out_of_stock:'អស់ស្តុក',
        dine_in:    'ញ៉ាំនៅទីនេះ',
        takeaway:   'យកទៅ',
        pick_up:    'យកទៅ',
        delivery:   'ដឹកជញ្ជូន',
        manage_orders: 'គ្រប់គ្រងការបញ្ជាទិញ',
        view_update_orders: 'មើល និងធ្វើបច្ចុប្បន្នភាពស្ថានភាព',
        period_all_orders: 'ការបញ្ជាទិញទាំងអស់',
        period_today_orders: 'ការបញ្ជាទិញថ្ងៃនេះ',
        period_week_orders: 'សប្តាហ៍នេះ',
        period_month_orders: 'ខែនេះ',
        name:       'ឈ្មោះ',
        qty:        'ចំនួន',
        price:      'តម្លៃ',
        no_items:   'មិនទាន់មានទំនិញ',
        discount_pct:'បញ្ចុះតម្លៃ (%)',
        product_savings:'សន្សំបាន',
        sub_total:  'សរុបរង',
        total:      'សរុប',
        scan_to_pay:'ស្កែនដើម្បីបង់',
        show_qr:    'បង្ហាញ QR ដល់អតិថិជន',
        order_total:'សរុបការបញ្ជាទិញ',
        you_saved:  'អ្នកសន្សំបាន',
        payment_ref:'លេខយោងការទូទាត់',
        cancel:     'បោះបង់',
        confirm_payment:'បញ្ជាក់ការទូទាត់',
        search_items:'ស្វែងរកទំនិញ...',
        table_seat: 'លេខតុ / កៅអី',
        customer_phone: 'លេខទូរស័ព្ទអតិថិជន',
        'my_profile':     'គណនីខ្ញុំ',
        'add_staff':      'បន្ថែមបុគ្គលិក',
        'switch_account': 'ប្តូរគណនី',
        'mark_all_read':  'សម្គាល់ទាំងអស់',
        'notifications':  'ការជូនដំណឹង',
        'messages':       'សារ',
        // Products page
        manage_inventory: 'គ្រប់គ្រងស្តុកផលិតផល',
        bulk_actions:     'សកម្មភាពច្រើន',
        delete_selected:  'លុបដែលបានជ្រើស',
        set_active:       'កំណត់ជាសកម្ម',
        set_inactive:     'កំណត់ជាអសកម្ម',
        add_product:      'បន្ថែមផលិតផល',
        search_products:  'ស្វែងរកផលិតផល...',
        clear:            'សម្អាត',
        all_products:     'ផលិតផលទាំងអស់',
        image:            'រូបភាព',
        stock:            'ស្តុក',
        rating:           'ការវាយតម្លៃ',
        actions:          'សកម្មភាព',
        no_products:      'រកមិនឃើញផលិតផល',
        edit_product:     'កែប្រែផលិតផល',
        product_name:     'ឈ្មោះផលិតផល',
        quantity:         'បរិមាណ',
        description:      'ការពិពណ៌នា',
        discount_expires: 'ផុតកំណត់បញ្ចុះតម្លៃ',
        current_image:    'រូបភាពបច្ចុប្បន្ន',
        replace_image:    'ជំនួសរូបភាព (ស្រេចចិត្ត)',
        save_changes:     'រក្សាទុកការផ្លាស់ប្តូរ',
        add_new_product:  'បន្ថែមផលិតផលថ្មី',
        product_image:    'រូបភាពផលិតផល',
        delete_product:   'លុបផលិតផល?',
        delete:           'លុប',
        cancel:           'បោះបង់',
        active:           'សកម្ម',
        inactive:         'អសកម្ម',
        view_only:        'មើលប៉ុណ្ណោះ',
        // Orders page
        period_all:       'ទាំងអស់',
        period_today:     'ថ្ងៃនេះ',
        period_week:      'សប្តាហ៍នេះ',
        period_month:     'ខែនេះ',
        revenue:          'ចំណូល',
        pending:          'រង់ចាំ',
        completed:        'បានបញ្ចប់',
        order_num:        'លេខបញ្ជាទិញ',
        customer:         'អតិថិជន',
        amount:           'ចំនួនទឹកប្រាក់',
        type:             'ប្រភេទ',
        date:             'កាលបរិច្ឆេទ',
        status:           'ស្ថានភាព',
        processing:       'កំពុងដំណើរការ',
        cancelled:        'បានបោះបង់',
        receipt:          'វិក្កយបត្រ',
        no_orders:        'រកមិនឃើញការបញ្ជាទិញ',
        order_receipt:    'វិក្កយបត្រការបញ្ជាទិញ',
        // Categories page
        manage_categories:'គ្រប់គ្រងប្រភេទផលិតផល',
        add_category:     'បន្ថែមប្រភេទ',
        no_categories:    'រកមិនឃើញប្រភេទ',
        add_new_category: 'បន្ថែមប្រភេទថ្មី',
        category_name:    'ឈ្មោះប្រភេទ',
        update_category:  'ធ្វើបច្ចុប្បន្នភាពប្រភេទ',
        edit_category:    'កែប្រែប្រភេទ',
        // Customers page
        manage_customers: 'គ្រប់គ្រងអតិថិជន',
        all_customers:    'អតិថិជនទាំងអស់',
        id:               'លេខសម្គាល់',
        email:            'អ៊ីមែល',
        joined_date:      'កាលបរិច្ឆេទចូលរួម',
        no_customers:     'រកមិនឃើញអតិថិជន',
        customer_details: 'ព័ត៌មានអតិថិជន',
        // Dashboard
        admin_dashboard:  'ផ្ទាំងគ្រប់គ្រងអ្នកគ្រប់គ្រង',
        staff_dashboard:  'ផ្ទាំងគ្រប់គ្រងបុគ្គលិក',
        welcome_back:     'សូមស្វាគមន៍!',
        shop_overview:    'នេះជាទិដ្ឋភាពទូទៅនៃហាង។',
        todays_overview:  'នេះជាទិដ្ឋភាពថ្ងៃនេះ។',
        total_orders:     'ការបញ្ជាទិញសរុប',
        total_revenue:    'ចំណូលសរុប',
        low_stock_alerts: 'ការជូនដំណឹងស្តុកទាប',
        quick_actions:    'សកម្មភាពរហ័ស',
        view_orders:      'មើលការបញ្ជាទិញ',
        sales_overview:   'ទិដ្ឋភាពទូទៅនៃការលក់',
        last_7_days:      '7 ថ្ងៃចុងក្រោយ',
        week:             'សប្តាហ៍',
        day:              'ថ្ងៃ',
        month:            'ខែ',
        alerts:           'ការជូនដំណឹង',
        low_stock:        'ស្តុកទាប',
        all_good:         'គ្រប់យ៉ាងល្អ!',
        no_low_stock:     'គ្មានការជូនដំណឹងស្តុកទាប',
        recent_orders:    'ការបញ្ជាទិញថ្មីៗ',
        view_all:         'មើលទាំងអស់',
        payment:          'ការទូទាត់',
        top_selling:      'ផលិតផលលក់ដាច់ជាងគេ',
        order_status_breakdown: 'ការបែងចែកស្ថានភាពការបញ្ជាទិញ',
        stock_alerts:     'ការជូនដំណឹងស្តុក',
        // Staff page
        staff:            'បុគ្គលិក',
        manage_staff:     'គ្រប់គ្រងសមាជិកក្រុម',
        // POS
        add:              'បន្ថែម',
        // Category names
        coffee:           'កាហ្វេ',
        tea:              'តែ',
        pastries:         'នំ',
        'cold drinks':    'ភេសជ្ជៈត្រជាក់',
        snacks:           'អាហារសម្រន់',
        food:             'អាហារ',
        drinks:           'ភេសជ្ជៈ',
        desserts:         'បង្អែម',
    },
    zh: {
        dashboard:  '仪表板',
        menu:       '菜单',
        products:   '产品',
        categories: '分类',
        orders:     '订单',
        customers:  '客户',
        logout:     '退出',
        checkout:   '结账',
        pay:        '付款',
        all:        '全部',
        in_stock:   '有库存',
        out_of_stock:'缺货',
        dine_in:    '堂食',
        takeaway:   '打包',
        pick_up:    '自取',
        delivery:   '外卖',
        manage_orders: '管理客户订单',
        view_update_orders: '查看和更新订单状态',
        period_all_orders: '全部订单',
        period_today_orders: '今日订单',
        period_week_orders: '本周',
        period_month_orders: '本月',
        name:       '名称',
        qty:        '数量',
        price:      '价格',
        no_items:   '暂无商品',
        discount_pct:'折扣 (%)',
        product_savings:'节省金额',
        sub_total:  '小计',
        total:      '合计',
        scan_to_pay:'扫码付款',
        show_qr:    '向顾客展示此二维码',
        order_total:'订单总额',
        you_saved:  '您节省了',
        payment_ref:'付款参考',
        cancel:     '取消',
        confirm_payment:'确认付款',
        search_items:'搜索商品...',
        table_seat: '桌号 / 座位号',
        customer_phone: '客户电话号码',
        'my_profile':     '我的资料',
        'add_staff':      '添加员工',
        'switch_account': '切换账户',
        'mark_all_read':  '全部标为已读',
        'notifications':  '通知',
        'messages':       '消息',
        manage_inventory: '管理产品库存',
        bulk_actions:     '批量操作',
        delete_selected:  '删除所选',
        set_active:       '设为启用',
        set_inactive:     '设为禁用',
        add_product:      '添加产品',
        search_products:  '按名称搜索产品...',
        clear:            '清除',
        all_products:     '所有产品',
        image:            '图片',
        stock:            '库存',
        rating:           '评分',
        actions:          '操作',
        no_products:      '未找到产品',
        edit_product:     '编辑产品',
        product_name:     '产品名称',
        quantity:         '数量',
        description:      '描述',
        discount_expires: '折扣到期时间',
        current_image:    '当前图片',
        replace_image:    '替换图片（可选）',
        save_changes:     '保存更改',
        add_new_product:  '添加新产品',
        product_image:    '产品图片',
        delete_product:   '删除产品？',
        delete:           '删除',
        active:           '启用',
        inactive:         '禁用',
        view_only:        '仅查看',
        period_all:       '全部',
        period_today:     '今天',
        period_week:      '本周',
        period_month:     '本月',
        revenue:          '收入',
        pending:          '待处理',
        completed:        '已完成',
        order_num:        '订单号',
        customer:         '客户',
        amount:           '金额',
        type:             '类型',
        date:             '日期',
        status:           '状态',
        processing:       '处理中',
        cancelled:        '已取消',
        receipt:          '收据',
        no_orders:        '未找到订单',
        order_receipt:    '订单收据',
        manage_categories:'管理产品分类',
        add_category:     '添加分类',
        no_categories:    '未找到分类',
        add_new_category: '添加新分类',
        category_name:    '分类名称',
        update_category:  '更新分类',
        edit_category:    '编辑分类',
        manage_customers: '管理客户',
        all_customers:    '所有客户',
        id:               'ID',
        email:            '邮箱',
        joined_date:      '注册日期',
        no_customers:     '未找到客户',
        customer_details: '客户详情',
        admin_dashboard:  '管理员仪表板',
        staff_dashboard:  '员工仪表板',
        welcome_back:     '欢迎回来！',
        shop_overview:    '这是您的店铺概览。',
        todays_overview:  '这是今天的概览。',
        total_orders:     '总订单',
        total_revenue:    '总收入',
        low_stock_alerts: '低库存提醒',
        quick_actions:    '快捷操作',
        view_orders:      '查看订单',
        sales_overview:   '销售概览',
        last_7_days:      '最近7天',
        week:             '周',
        day:              '天',
        month:            '月',
        alerts:           '提醒',
        low_stock:        '低库存',
        all_good:         '一切正常！',
        no_low_stock:     '无低库存提醒',
        recent_orders:    '最近订单',
        view_all:         '查看全部',
        payment:          '付款',
        top_selling:      '热销产品',
        order_status_breakdown: '订单状态分布',
        stock_alerts:     '库存提醒',
        staff:            '员工',
        manage_staff:     '管理团队成员',
        // POS
        add:              '添加',
        // Category names
        coffee:           '咖啡',
        tea:              '茶',
        pastries:         '糕点',
        'cold drinks':    '冷饮',
        snacks:           '小吃',
        food:             '食物',
        drinks:           '饮料',
        desserts:         '甜点',
    }
};

let currentLang = localStorage.getItem('sassy_lang') || 'en';

function applyLang(lang) {
    currentLang = lang;
    localStorage.setItem('sassy_lang', lang);
    const t = i18n[lang] || i18n['en'];
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (t[key] !== undefined) el.textContent = t[key];
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
        const key = el.getAttribute('data-i18n-placeholder');
        if (t[key] !== undefined) el.placeholder = t[key];
    });
    // Translate POS category buttons and product card category badges
    document.querySelectorAll('.pos-cat[data-name-en], .cat-tab[data-name-en], .pos-card-cat-badge[data-name-en]').forEach(btn => {
        const enName = btn.getAttribute('data-name-en').toLowerCase();
        const countBadge = btn.querySelector('.cat-count');
        const translated = t[enName] || btn.getAttribute('data-name-en');
        if (countBadge) {
            btn.childNodes[0].textContent = translated + ' ';
        } else {
            btn.textContent = translated;
        }
    });
    const flagMap  = { en:'🇺🇸', km:'🇰🇭', zh:'🇨🇳' };
    const labelMap = { en:'EN',  km:'KH',  zh:'ZH'  };
    const flag  = document.getElementById('langFlag');
    const label = document.getElementById('langLabel');
    if (flag)  flag.textContent  = flagMap[lang]  || '🇺🇸';
    if (label) label.textContent = labelMap[lang] || 'EN';
    document.documentElement.lang = lang === 'km' ? 'km' : (lang === 'zh' ? 'zh' : 'en');
    // Highlight active option
    document.querySelectorAll('.lang-opt').forEach(b => b.classList.remove('active'));
    const activeOpt = document.getElementById('langOpt-' + lang);
    if (activeOpt) activeOpt.classList.add('active');
}

function toggleLangMenu() {
    const menu = document.getElementById('langMenu');
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
}

function selectLang(lang) {
    applyLang(lang);
    document.getElementById('langMenu').style.display = 'none';
}

// Close menu when clicking outside
document.addEventListener('click', function(e) {
    const wrap = document.querySelector('.lang-dropdown-wrap');
    if (wrap && !wrap.contains(e.target)) {
        const menu = document.getElementById('langMenu');
        if (menu) menu.style.display = 'none';
    }
});

// Apply on page load
document.addEventListener('DOMContentLoaded', function() { applyLang(currentLang); });

</script>
</body>
</html>
