<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ISPSC Library Logbook')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ═══════════════════════════════════════════════════
           ISPSC BRAND SYSTEM
           Brand colors  → sidebar, topbar, footer stripe
           Gray-white    → all content areas, cards, forms
           Font          → Inter (clean, readable)
        ═══════════════════════════════════════════════════ */
        :root {
            /* Brand palette from lanyard + logo */
            --green:         #2e7d32;
            --green-dark:    #1b5e20;
            --green-mid:     #388e3c;
            --maroon:        #7b1c2c;
            --maroon-dark:   #560d1a;
            --maroon-mid:    #9b2335;
            --yellow:        #f9c800;
            --yellow-dark:   #c9a000;
            --white:         #ffffff;

            /* Lanyard stripe (green → yellow → white → maroon) */
            --stripe: linear-gradient(90deg,
                #2e7d32 0%, #2e7d32 35%,
                #f9c800 48%, #f9c800 55%,
                #ffffff 60%, #ffffff 65%,
                #7b1c2c 72%, #7b1c2c 100%);

            /* Content area – gray-white */
            --bg:           #f4f5f7;
            --card:         #ffffff;
            --card-border:  #e0e4e8;
            --input-bg:     #f8f9fa;
            --input-border: #d0d5dd;

            /* Text on light bg */
            --tx1: #111827;
            --tx2: #374151;
            --tx3: #6b7280;
            --tx4: #9ca3af;

            /* UI sizes */
            --sw: 260px;
            --th: 60px;
            --r:  10px;
            --rs: 7px;

            /* ── Short aliases used by child views ── */
            --gr:  #2e7d32;
            --grD: #1b5e20;
            --grL: #388e3c;
            --mr:  #7b1c2c;
            --mrD: #560d1a;
            --mrL: #9b2335;
            --yw:  #f9c800;
            --ywD: #c9a000;
            --t1:  #111827;
            --t2:  #374151;
            --t3:  #6b7280;
            --t4:  #9ca3af;
            --ibg: #f8f9fa;
            --ibd: #d0d5dd;
            --bdr: #e0e4e8;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--tx1);
            min-height: 100vh;
            display: flex;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ═══════════════ SIDEBAR (maroon) ═══════════════ */
        .sidebar {
            width: var(--sw);
            background: #1e3a5f;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 200;
            box-shadow: 2px 0 16px rgba(0,0,0,.25);
        }

        /* Top lanyard stripe */
        .sidebar-stripe {
            height: 6px;
            background: var(--stripe);
            flex-shrink: 0;
        }

        /* School identity */
        .sidebar-head {
            background: #1a3352;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 11px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            flex-shrink: 0;
        }

        .sidebar-seal {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid rgba(255,255,255,.4);
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,.3);
            display: flex; align-items: center; justify-content: center;
        }

        .sidebar-seal img {
            width: 100%; height: 100%;
            object-fit: contain;
        }

        .sidebar-title {
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
        }

        .sidebar-sub {
            font-size: 10px;
            color: rgba(255,255,255,.5);
            margin-top: 1px;
            font-weight: 400;
        }

        /* Navigation */
        .sidebar-nav {
            flex: 1;
            padding: 10px 8px;
            overflow-y: auto;
        }

        .nav-group {
            font-size: 9.5px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
            padding: 10px 12px 4px;
            margin-top: 2px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: var(--rs);
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 1px;
            transition: all .15s;
            position: relative;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(99,179,237,.2), rgba(99,179,237,.05));
            color: #63b3ed;
            font-weight: 600;
        }

        .nav-link.active::before {
            content: '';
            position: absolute; left: 0; top: 20%; bottom: 20%;
            width: 3px;
            background: #63b3ed;
            border-radius: 0 3px 3px 0;
        }

        .nav-link i { width: 16px; text-align: center; font-size: 13px; opacity: .85; }

        .nav-count {
            margin-left: auto;
            background: #63b3ed;
            color: var(--maroon-dark);
            font-size: 9.5px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 20px;
        }

        /* Bottom status */
        .sidebar-foot {
            padding: 10px 12px 12px;
            border-top: 1px solid rgba(255,255,255,.08);
            flex-shrink: 0;
        }

        .iot-row {
            display: flex; align-items: center; gap: 9px;
            background: rgba(0,0,0,.2);
            border-radius: var(--rs);
            padding: 9px 11px;
            border: 1px solid rgba(255,255,255,.06);
        }

        .iot-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--yellow);
            flex-shrink: 0;
            animation: blink 2s infinite;
        }

        @keyframes blink {
            0%,100% { box-shadow: 0 0 0 0 rgba(99,179,237,.5); }
            50%      { box-shadow: 0 0 0 5px rgba(99,179,237,0); }
        }

        .iot-label { font-size: 11px; color: rgba(255,255,255,.45); line-height: 1.3; }
        .iot-label strong { color: #63b3ed; font-size: 10px; display: block; }

        /* ═══════════════ TOP BAR (green) ═══════════════ */
        .main-wrap {
            margin-left: var(--sw);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--green);
            height: var(--th);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px;
            position: sticky; top: 0; z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
            border-bottom: 3px solid var(--yellow);
            flex-shrink: 0;
        }

        .topbar-left .page-title {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
            letter-spacing: -.1px;
        }

        .topbar-left .page-sub {
            font-size: 11px;
            color: rgba(255,255,255,.65);
            margin-top: 1px;
        }

        .topbar-right { display: flex; align-items: center; gap: 9px; }

        /* ═══════════════ CONTENT (gray-white) ═══════════════ */
        .page-body { padding: 22px; flex: 1; padding-bottom: 28px; }

        /* ═══════════════ FOOTER STRIPE ═══════════════ */
        .page-footer {
            height: 6px;
            background: var(--stripe);
            flex-shrink: 0;
        }

        /* ═══════════════ CARDS ═══════════════ */
        .card {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: var(--r);
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }

        .card-head {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--tx1);
        }

        /* ═══════════════ BUTTONS ═══════════════ */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border-radius: var(--rs);
            font-size: 13px; font-weight: 600; cursor: pointer;
            border: none; transition: all .15s;
            text-decoration: none; font-family: 'Inter', sans-serif;
            line-height: 1;
        }

        .btn-maroon {
            background: var(--maroon);
            color: #fff;
            box-shadow: 0 2px 8px rgba(123,28,44,.3);
        }
        .btn-maroon:hover { background: var(--maroon-mid); transform: translateY(-1px); }

        .btn-green {
            background: var(--green);
            color: #fff;
            box-shadow: 0 2px 8px rgba(46,125,50,.3);
        }
        .btn-green:hover { background: var(--green-mid); transform: translateY(-1px); }

        .btn-yellow {
            background: var(--yellow);
            color: var(--maroon-dark);
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(249,200,0,.35);
        }
        .btn-yellow:hover { background: #ffd700; transform: translateY(-1px); }

        .btn-outline {
            background: transparent;
            color: var(--tx2);
            border: 1px solid var(--input-border);
        }
        .btn-outline:hover { background: #f3f4f6; color: var(--tx1); }

        /* Short aliases */
        .btn-mr  { background: var(--maroon); color:#fff; box-shadow:0 2px 8px rgba(123,28,44,.3); }
        .btn-mr:hover  { background: var(--maroon-mid); transform:translateY(-1px); }
        .btn-gr  { background: var(--green); color:#fff; box-shadow:0 2px 8px rgba(46,125,50,.3); }
        .btn-gr:hover  { background: var(--green-mid); transform:translateY(-1px); }
        .btn-yw  { background: #63b3ed; color: #1e3a5f; font-weight:700; }
        .btn-yw:hover  { background:#ffd700; transform:translateY(-1px); }
        .btn-out { background:transparent; color:var(--tx2); border:1px solid var(--input-border); }
        .btn-out:hover { background:#f3f4f6; color:var(--tx1); }
        .btn-del { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .btn-del:hover { background:#fee2e2; }

        .btn-danger {
            background: #fef2f2; color: #dc2626;
            border: 1px solid #fecaca;
        }
        .btn-danger:hover { background: #fee2e2; }

        .btn-sm { padding: 6px 12px; font-size: 12px; }

        /* Alias – keep old class names working */
        .btn-primary { background: var(--maroon); color: #fff; box-shadow: 0 2px 8px rgba(123,28,44,.3); }
        .btn-primary:hover { background: var(--maroon-mid); transform: translateY(-1px); }

        /* ═══════════════ FORMS ═══════════════ */
        .form-group { margin-bottom: 15px; }

        .form-label {
            display: block;
            font-size: 12px; font-weight: 600;
            color: var(--tx2);
            text-transform: uppercase; letter-spacing: .6px;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: var(--rs);
            padding: 9px 12px;
            color: var(--tx1);
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(46,125,50,.12);
        }

        .form-control option, .form-control optgroup { background: #fff; color: var(--tx1); }

        /* ═══════════════ ALERTS ═══════════════ */
        .alert {
            padding: 11px 15px; border-radius: var(--rs);
            margin-bottom: 16px; font-size: 13.5px;
            display: flex; align-items: center; gap: 9px;
        }

        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

        /* ═══════════════ MODAL ═══════════════ */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.45);
            backdrop-filter: blur(3px);
            z-index: 1000;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none; transition: opacity .22s;
        }

        .modal-overlay.active { opacity: 1; pointer-events: all; }

        .modal {
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 14px; padding: 26px;
            width: 90%; max-width: 520px; max-height: 90vh; overflow-y: auto;
            transform: scale(.96) translateY(8px); transition: transform .22s;
            box-shadow: 0 20px 50px rgba(0,0,0,.2);
        }

        .modal-overlay.active .modal { transform: scale(1) translateY(0); }

        .modal-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px; padding-bottom: 14px;
            border-bottom: 1px solid var(--card-border);
        }

        .modal-title { font-size: 16px; font-weight: 700; color: var(--tx1); }

        .modal-close {
            width: 30px; height: 30px; border-radius: 7px;
            background: var(--input-bg); border: 1px solid var(--input-border);
            color: var(--tx3); cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; transition: all .15s;
        }

        .modal-close:hover { background: #e5e7eb; color: var(--tx1); }

        /* ═══════════════ TOAST ═══════════════ */
        .toast-container {
            position: fixed; top: 16px; right: 16px;
            z-index: 9999; display: flex; flex-direction: column; gap: 8px;
        }

        .toast {
            background: var(--card); border: 1px solid var(--card-border);
            border-radius: var(--rs); padding: 11px 15px;
            min-width: 260px; display: flex; align-items: center; gap: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.12);
            animation: toastIn .25s ease;
            font-size: 13.5px; font-weight: 500; color: var(--tx1);
        }

        @keyframes toastIn { from { transform: translateX(110%); opacity:0; } to { transform: translateX(0); opacity:1; } }

        .toast.success i { color: var(--green); }
        .toast.error   i { color: #dc2626; }

        /* ═══════════════ SCROLLBAR ═══════════════ */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: var(--bg); }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>

<!-- ██ SIDEBAR ████████████████████████████████████████ -->
<aside class="sidebar">
    <div class="sidebar-stripe"></div>

    <div class="sidebar-head">
        <div class="sidebar-seal">
            <img src="data:image/webp;base64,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" alt="ISPSC Seal">
        </div>
        <div>
            <div class="sidebar-title">ISPSC Library</div>
            <div class="sidebar-sub">QR Logbook System</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-group">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-gauge"></i> Dashboard
        </a>

        <div class="nav-group">Students</div>
        <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
            <i class="fas fa-users"></i> All Students
            <span class="nav-count">{{ \App\Models\Student::count() }}</span>
        </a>
        <a href="{{ route('students.create') }}" class="nav-link {{ request()->routeIs('students.create') ? 'active' : '' }}">
            <i class="fas fa-user-plus"></i> Register Student
        </a>

        <div class="nav-group">Activity</div>
        <a href="{{ route('logs.index') }}" class="nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}">
            <i class="fas fa-clipboard-list"></i> Logbook
            <span class="nav-count">{{ \App\Models\Log::whereDate('created_at', today())->count() }}</span>
        </a>

        <div class="nav-group">System</div>
        <a href="{{ route('api.docs') }}" class="nav-link {{ request()->routeIs('api.docs') ? 'active' : '' }}">
            <i class="fas fa-plug"></i> IoT API Docs
        </a>
    </nav>

    <div class="sidebar-foot">
        <div class="iot-row">
            <div class="iot-dot"></div>
            <div class="iot-label">
                <strong>IoT Status</strong>
                ESP32-CAM Pending
            </div>
        </div>
    </div>
</aside>

<!-- ██ MAIN ████████████████████████████████████████████ -->
<div class="main-wrap">

    <div class="topbar">
        <div class="topbar-left">
            <div class="page-title">@yield('page-title', 'Dashboard')</div>
            <div class="page-sub">@yield('page-subtitle', '')</div>
        </div>
        <div class="topbar-right">@yield('top-bar-actions')</div>
    </div>

    <div class="page-body">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-circle-xmark"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <div class="page-footer"></div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
function showToast(m, t='success'){
    const c=document.getElementById('toastContainer');
    const el=document.createElement('div'); el.className=`toast ${t}`;
    el.innerHTML=`<i class="fas fa-${t==='success'?'circle-check':'circle-xmark'}"></i> ${m}`;
    c.appendChild(el); setTimeout(()=>el.remove(),3500);
}
function openModal(id)  { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }
document.addEventListener('DOMContentLoaded',()=>{
    document.querySelectorAll('.modal-overlay').forEach(o=>
        o.addEventListener('click',function(e){ if(e.target===this) this.classList.remove('active'); })
    );
});
</script>
@stack('scripts')
</body>
</html>