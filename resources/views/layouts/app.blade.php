<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>@yield('titulo', 'Panel') | {{ config('gestautos.negocio.nombre') }}</title>

    {{-- AdminLTE 3 (incluye Bootstrap compilado) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <style>
        :root { color-scheme:light; --app-ink:#1f2937; --app-muted:#64748b; --app-line:#dce4ed; --app-green:#e11d48; --app-bg:#edf2f7; --app-card:#f8fafc; }
        body { font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',sans-serif; color:var(--app-ink); background:var(--app-bg); }
        .main-sidebar { background:#111216; border-right:1px solid var(--app-line); }
        .main-header.navbar,.navbar-white { color:var(--app-ink); background:#111216!important; border-bottom:1px solid var(--app-line); }
        .main-header .nav-link { color:#cbd5e1!important; }
        .brand-link { border-bottom:1px solid rgba(255,255,255,.1)!important; font-weight:800!important; letter-spacing:-.03em; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active { position:relative; background:#1b1e24; color:#fff; box-shadow:none; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active:before { content:''; position:absolute; left:0; top:5px; bottom:5px; width:3px; background:var(--app-green); }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link { color:#94a3b8; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover { color:#fff; background:#1b1e24; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover,
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover p,
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover i { color:#fff!important; }
        .main-header .nav-link:hover,.main-header .nav-link:focus { color:#fff!important; background:#1b1e24; }
        .nav-header { color:#647084!important; }
        .content-wrapper { background:var(--app-bg); }
        .content-header { padding:1.4rem 0 .8rem; }
        .content-header h1 { color:var(--app-ink); font-family:'Barlow Condensed',sans-serif; font-size:2rem; font-weight:700; letter-spacing:.04em; text-transform:uppercase; }
        .content { padding-bottom:1.5rem; }
        .card { color:var(--app-ink); background:var(--app-card); border:1px solid var(--app-line); border-radius:10px; box-shadow:0 10px 28px rgba(0,0,0,.24); }
        .card-header { color:var(--app-ink); background:var(--app-card); border-bottom:1px solid var(--app-line); border-radius:10px 10px 0 0!important; }
        .card-title { font-weight:700; }
        .card-outline.card-primary { border-top:3px solid var(--app-green); }
        .small-box { border:1px solid var(--app-line); border-radius:10px; box-shadow:0 5px 18px rgba(0,0,0,.22); }
        .small-box.bg-primary,.small-box.bg-danger { background:linear-gradient(125deg,#16181d,#20232a)!important; }
        .small-box.bg-success,.small-box.bg-warning { background:linear-gradient(125deg,#35131e,#1d171c)!important; }
        .small-box .icon { color:rgba(255,255,255,.15); }
        .small-box .inner,.small-box .inner h3,.small-box .inner h4,.small-box .inner div,
        .small-box .inner small,.small-box .small-box-footer { color:#f8fafc!important; }
        .small-box .inner small { opacity:.82; }
        .small-box .small-box-footer { background:rgba(0,0,0,.2); }
        .small-box .small-box-footer:hover { color:#fff!important; background:rgba(225,29,72,.28); }
        .btn-primary { color:#fff; background:var(--app-green); border-color:var(--app-green); }
        .btn-primary:hover,.btn-primary:focus { color:#fff; background:#be123c; border-color:#be123c; box-shadow:0 0 15px rgba(225,29,72,.4); }
        .form-control,.custom-select { color:var(--app-ink); background:#101115; border-color:var(--app-line); border-radius:7px; }
        .form-control:focus,.custom-select:focus { color:#fff; background:#101115; border-color:var(--app-green); box-shadow:0 0 0 .2rem rgba(225,29,72,.14); }
        .table { color:var(--app-ink); }
        .table,.table-hover { --bs-table-bg:transparent; --bs-table-color:var(--app-ink); --bs-table-border-color:var(--app-line); --bs-table-hover-color:#fff; --bs-table-hover-bg:rgba(255,255,255,.035); }
        .table thead th { border-top:0; border-bottom:1px solid var(--app-line); color:var(--app-muted); font-size:.72rem; letter-spacing:.06em; text-transform:uppercase; }
        .table td { vertical-align:middle; border-color:var(--app-line); }
        .table-hover tbody tr:hover { color:#f8fafc; background-color:#20232a; }
        .table-hover tbody tr:hover td { color:#f8fafc; }
        .table a { color:#f1f5f9; text-decoration:none; }
        .table a:hover { color:#fb7185; text-decoration:underline; }
        .table-danger,.table-danger>td,.table-danger>th { color:#fecdd3!important; background-color:#2a171e!important; }
        .table-hover .table-danger:hover,.table-hover .table-danger:hover>td { color:#fff!important; background-color:#3a1b25!important; }
        .table-danger a { color:#fda4af!important; }
        .table-danger a:hover { color:#fff!important; }
        .table-danger .text-danger { color:#fb7185!important; }
        .cuotas-table { width:100%; min-width:1160px; table-layout:auto; }
        .cuotas-table th,.cuotas-table td { padding:.8rem .65rem; vertical-align:middle; }
        .cuotas-table .cuotas-actions { min-width:190px; white-space:nowrap; }
        .cuotas-table .cuotas-actions .btn { margin-bottom:3px; }
        .main-footer { color:var(--app-muted); background:#111216; border-top:1px solid var(--app-line); }
        .text-muted { color:var(--app-muted)!important; }
        .vehicle-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:1rem; }
        .vehicle-card { overflow:hidden; transition:transform .2s ease,border-color .2s ease,box-shadow .2s ease; }
        .vehicle-card:hover { transform:translateY(-3px); border-color:#414551; box-shadow:0 0 15px rgba(225,29,72,.18); }
        .vehicle-card-media { position:relative; overflow:hidden; background:#101115; }
        .vehicle-card-media img,.vehicle-card-media .sin-foto { display:block; width:100%; aspect-ratio:16/9; object-fit:cover; }
        .vehicle-card-media img { transition:transform .35s ease; }
        .vehicle-card:hover .vehicle-card-media img { transform:scale(1.05); }
        .vehicle-card-body { padding:1rem; }
        .vehicle-card-title { margin:0; font-family:'Barlow Condensed',sans-serif; font-size:1.55rem; font-weight:700; text-transform:uppercase; }
        .vehicle-card-price { color:#fff; font-family:'Barlow Condensed',sans-serif; font-size:1.7rem; font-weight:800; }
        .vehicle-card-actions { display:flex; gap:.5rem; padding:0 1rem 1rem; }
        .vehicle-meta { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.25rem; border-top:1px solid var(--app-line); padding-top:.85rem; margin-top:.85rem; }
        .vehicle-meta-item { min-width:0; color:var(--app-muted); font-size:.68rem; display:flex; align-items:flex-start; gap:.35rem; }
        .vehicle-meta-item i { margin-top:2px; color:var(--app-green); }
        .vehicle-meta-item strong { display:block; color:#e2e8f0; font-size:.68rem; font-weight:600; }
        .status-disponible { color:#34d399; background:rgba(6,78,59,.88); }
        .status-reservado { color:#fbbf24; background:rgba(120,53,15,.88); }
        .status-vendido { color:#fb7185; background:rgba(136,19,55,.88); }
        .page-link { color:#cbd5e1; background:#16181d; border-color:var(--app-line); }
        .page-item.active .page-link { color:#fff; background:var(--app-green); border-color:var(--app-green); }
        .dropdown-menu { color:var(--app-ink); background:#16181d; border:1px solid var(--app-line); }
        .dropdown-item { color:#cbd5e1; }
        .dropdown-item:hover { color:#fff; background:#252832; }
        .alert { color:var(--app-ink); background:#16181d; border-color:var(--app-line); }
        .bg-white { color:var(--app-ink)!important; background-color:var(--app-card)!important; }
        .badge-secondary { color:#cbd5e1; background:#343843; }
        .dashboard-chart { height:300px; }
        .filtro-responsive { gap: .5rem; }

        /* Tema claro para todo el panel */
        body,.wrapper,.content-wrapper { color:#1f2937; background:#edf2f7!important; }
        .main-sidebar { background:#f4f7fb!important; border-right:1px solid #dce4ed; box-shadow:2px 0 12px rgba(15,23,42,.035); }
        .brand-link { color:#111827!important; background:#f4f7fb; border-bottom:1px solid #dce4ed!important; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link { color:#475569; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link p { color:inherit; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link i { color:#64748b; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover { color:#111827; background:#e9eff5; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover p,.sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link:hover i { color:#111827!important; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active { color:#be123c; background:#fff1f2; }
        .sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active p,.sidebar-dark-primary .nav-sidebar>.nav-item>.nav-link.active i { color:#be123c!important; }
        .nav-header { color:#94a3b8!important; }
        .main-header.navbar,.navbar-white { color:#1f2937; background:#f8fafc!important; border-bottom:1px solid #dce4ed; }
        .main-header .nav-link,.main-header .nav-link:hover,.main-header .nav-link:focus { color:#334155!important; background:transparent; }
        .main-header .nav-link:hover { background:#edf2f7; }
        .content-header h1 { color:#111827; }
        .card,.card-header,.card-footer { color:#1f2937; background:#f8fafc; border-color:#dce4ed; }
        .card { box-shadow:0 4px 16px rgba(15,23,42,.045); }
        .card-header { background:#f4f7fb; }
        .card-title { color:#111827; }
        .small-box { color:#1f2937; background:#f8fafc!important; border-color:#dce4ed; box-shadow:0 4px 16px rgba(15,23,42,.045); }
        .small-box.bg-primary,.small-box.bg-danger,.small-box.bg-success,.small-box.bg-warning { background:#f8fafc!important; }
        .small-box .inner,.small-box .inner h3,.small-box .inner h4,.small-box .inner div,.small-box .inner small { color:#334155!important; }
        .small-box .inner h3 { color:#111827!important; }
        .small-box .icon { color:rgba(225,29,72,.14); }
        .small-box .small-box-footer { color:#be123c!important; background:#fff1f2; }
        .small-box .small-box-footer:hover { color:#9f1239!important; background:#ffe4e6; }
        .info-box { color:#1f2937; background:#f8fafc; border:1px solid #dce4ed; box-shadow:0 4px 16px rgba(15,23,42,.04); }
        .info-box.bg-danger { color:#9f1239!important; background:#fff1f2!important; }
        .form-control,.custom-select,.custom-file-label { color:#1f2937; background-color:#f8fafc; border-color:#cbd5e1; }
        .form-control:focus,.custom-select:focus { color:#111827; background:#f8fafc; border-color:#e11d48; box-shadow:0 0 0 .2rem rgba(225,29,72,.12); }
        .form-control::placeholder { color:#94a3b8; }
        .form-group label,.col-form-label { color:#334155; }
        .table { color:#334155; }
        .table,.table-hover { --bs-table-bg:transparent; --bs-table-color:#334155; --bs-table-border-color:#e2e8f0; --bs-table-hover-color:#1f2937; --bs-table-hover-bg:#f8fafc; }
        .table thead th { color:#64748b; border-bottom-color:#e2e8f0; }
        .table td,.table th { border-color:#e2e8f0; }
        .table-hover tbody tr:hover,.table-hover tbody tr:hover td { color:#1f2937; background-color:#edf2f7; }
        .table a { color:#334155; }
        .table a:hover { color:#be123c; }
        .table-danger,.table-danger>td,.table-danger>th { color:#9f1239!important; background-color:#fff1f2!important; }
        .table-hover .table-danger:hover,.table-hover .table-danger:hover>td { color:#881337!important; background-color:#ffe4e6!important; }
        .table-danger a,.table-danger .text-danger { color:#be123c!important; }
        .main-footer { color:#64748b; background:#f8fafc; border-top:1px solid #dce4ed; }
        .text-muted { color:#64748b!important; }
        .vehicle-card { color:#1f2937; background:#f8fafc; border-color:#dce4ed; }
        .vehicle-card:hover { border-color:#fda4af; box-shadow:0 8px 22px rgba(190,18,60,.08); }
        .vehicle-card-media { background:#f1f5f9; }
        .vehicle-card-price,.vehicle-meta-item strong { color:#111827; }
        .vehicle-meta { border-color:#e2e8f0; }
        .page-link { color:#475569; background:#f8fafc; border-color:#dce4ed; }
        .page-link:hover { color:#be123c; background:#fff1f2; border-color:#fecdd3; }
        .page-item.active .page-link { color:#fff; background:#e11d48; border-color:#e11d48; }
        .dropdown-menu { color:#1f2937; background:#f8fafc; border-color:#dce4ed; box-shadow:0 8px 24px rgba(15,23,42,.1); }
        .dropdown-item { color:#334155; }
        .dropdown-item:hover { color:#111827; background:#edf2f7; }
        .alert { color:#334155; background:#f8fafc; border-color:#dce4ed; }
        .alert-danger { color:#9f1239; background:#fff1f2; border-color:#fecdd3; }
        .bg-white { color:#1f2937!important; background-color:#f8fafc!important; }
        .badge-secondary { color:#475569; background:#e2e8f0; }
        .badge-success { color:#166534; background:#dcfce7; }
        .badge-warning { color:#854d0e; background:#fef3c7; }
        .badge-danger { color:#9f1239; background:#ffe4e6; }

        @media (max-width: 767.98px) {
            .dashboard-chart { height:260px; }
            .content-header .container-fluid { padding-left: .75rem; padding-right: .75rem; }
            .content-header h1 { max-width: 65%; }
            .filtro-responsive { display: flex; align-items: stretch; }
            .filtro-responsive .form-control,
            .filtro-responsive .btn { margin-right: 0 !important; width: 100%; }
            .filtro-responsive .form-control { min-width: 0 !important; }
            .filtro-responsive .btn { white-space: nowrap; }
            .table-responsive { border: 0; }
            .table-responsive > .table { min-width: 680px; }
            .card-body.table-responsive { overflow-x: auto; }
        }
    </style>
    @stack('estilos')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    @include('partials.navbar')
    @include('partials.sidebar')

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <h1 class="h4 mb-0">@yield('titulo', 'Panel')</h1>
                    <div>@yield('acciones')</div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                @include('partials.mensajes')
                @yield('contenido')
            </div>
        </section>
    </div>

    <footer class="main-footer text-sm">
        <strong>{{ config('gestautos.negocio.nombre') }}</strong> &mdash; GestAutos
        <div class="float-right d-none d-sm-inline">{{ now()->format('d/m/Y') }}</div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>
