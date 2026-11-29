<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>@yield('titulo', 'Vehículos usados') | {{ config('gestautos.negocio.nombre') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <style>
        :root { --ink:#f8fafc; --muted:#94a3b8; --line:#272a33; --canvas:#0c0d0f; --green:#e11d48; --green-dark:#be123c; --panel:#16181d; --panel-raised:#1b1e24; }
        body { background:var(--canvas); color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,sans-serif; }
        .navbar { background:#111216!important; border-bottom:1px solid var(--line); min-height:76px; }
        .navbar .container { max-width:1240px; }
        .navbar-brand { color:#fff!important; font-weight:850; letter-spacing:-.04em; text-transform:uppercase; }
        .navbar-brand:before { content:'G'; display:inline-grid; place-items:center; width:34px; height:34px; margin-right:10px; border-radius:8px; color:#fff; background:var(--green); font-size:17px; font-style:italic; }
        .navbar .nav-link { color:#d0d0d2!important; font-size:.86rem; font-weight:700; letter-spacing:.035em; text-transform:uppercase; padding:.65rem .9rem!important; }
        .navbar .nav-link:hover { color:var(--green)!important; }
        main.container { max-width:1240px; min-height:65vh; }
        .card { border:1px solid var(--line); border-radius:10px; box-shadow:0 5px 20px rgba(25,26,28,.045); }
        .card-vehiculo { overflow:hidden; transition:transform .2s ease, box-shadow .2s ease; }
        .card-vehiculo:hover { transform:translateY(-4px); box-shadow:0 16px 34px rgba(25,26,28,.13); }
        .card-vehiculo img { height:190px; object-fit:cover; }
        .sin-foto { height:190px; display:flex; align-items:center; justify-content:center; gap:12px; flex-direction:column; background:radial-gradient(ellipse at 50% 120%,#3d4045,#202226 70%); color:#8a8d92; }
        .sin-foto i { font-size:2.5rem; }
        .sin-foto-detalle { height:420px; color:#b6b8bc; }
        .sin-foto-detalle span { font-size:.9rem; }
        .card-vehiculo .card-body { padding:1.1rem; }
        .card-vehiculo .card-footer { padding:0 1.1rem 1.1rem; }
        .catalog-hero { position:relative; overflow:hidden; display:flex; align-items:flex-end; justify-content:space-between; gap:24px; padding:46px 48px; border:1px solid #282a2e; border-radius:12px; color:#fff; background:radial-gradient(ellipse at 85% 100%,rgba(212,75,50,.24),transparent 36%),linear-gradient(115deg,#17181b 0%,#24262a 62%,#191a1d 100%); }
        .catalog-hero:after { content:''; position:absolute; right:25%; top:-55%; width:1px; height:220%; background:rgba(255,255,255,.08); transform:rotate(30deg); box-shadow:28px 0 rgba(255,255,255,.05),56px 0 rgba(255,255,255,.04); }
        .catalog-hero-copy { max-width:670px; }
        .catalog-hero .eyebrow,.eyebrow { color:var(--green); font-size:.7rem; font-weight:850; letter-spacing:.17em; }
        .catalog-hero h1 { margin:.8rem 0 .55rem; font-size:clamp(2.2rem,4.6vw,3.7rem); line-height:.99; letter-spacing:-.06em; font-weight:900; text-transform:uppercase; font-style:italic; }
        .catalog-hero p { margin:0; color:#b8b9bd; font-size:1rem; }
        .catalog-hero-stat { position:relative; z-index:1; min-width:170px; padding:16px 20px; border:1px solid rgba(255,255,255,.18); border-left:3px solid var(--green); border-radius:8px; background:rgba(255,255,255,.06); }
        .catalog-hero-stat span,.catalog-hero-stat small { display:block; }
        .catalog-hero-stat span { font-size:2rem; font-weight:850; line-height:1.1; }
        .catalog-hero-stat small { margin-top:5px; color:#b8b9bd; }
        .catalogo-filtros label { color:#697a73; font-weight:600; }
        .catalogo-filtros .btn-dark { padding:.65rem; }
        .btn-dark { background:var(--green); border-color:var(--green); font-weight:750; letter-spacing:.035em; text-transform:uppercase; }
        .btn-dark:hover { background:var(--green-dark); border-color:var(--green-dark); }
        .btn-outline-dark { border-color:#c9cacc; color:var(--ink); }
        .btn-outline-dark:hover { background:var(--ink); border-color:var(--ink); }
        .form-control,.form-select { border-color:#dce5e0; border-radius:9px; min-height:40px; }
        .form-control:focus,.form-select:focus { border-color:#78b7a0; box-shadow:0 0 0 .2rem rgba(20,125,98,.12); }
        .btn-whatsapp { background:#20b86a; border-color:#20b86a; color:#fff; border-radius:9px; font-weight:600; }
        .btn-whatsapp:hover,.btn-whatsapp:focus { background:#168c50; border-color:#168c50; color:#fff; }
        footer { background:#151619!important; color:#b9babd!important; }
        footer .text-white { color:#fff!important; font-weight:700; }
        .whatsapp-flotante {
            position: fixed;
            right: 1rem;
            bottom: 1rem;
            z-index: 1030;
            width: 3.5rem;
            height: 3.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #25d366;
            color: #fff;
            box-shadow: 0 .25rem .75rem rgba(0,0,0,.25);
            font-size: 1.8rem;
            text-decoration: none;
        }
        .whatsapp-flotante:hover, .whatsapp-flotante:focus { background:#1ebe5d; color:#fff; transform: translateY(-2px); }
        .navbar-brand { color:#fff!important; font-family:'Barlow Condensed',sans-serif; font-size:1.5rem; font-weight:800; letter-spacing:.06em; text-transform:uppercase; }
        .navbar .nav-link { color:#cbd5e1!important; font-size:.82rem; font-weight:600; letter-spacing:.035em; text-transform:uppercase; }
        .navbar .nav-link:hover { color:var(--green)!important; }
        .card { color:var(--ink); background:var(--panel); border:1px solid var(--line); box-shadow:0 10px 28px rgba(0,0,0,.24); }
        .card-vehiculo:hover { border-color:#454957; box-shadow:0 0 15px rgba(225,29,72,.22); }
        .card-vehiculo .vehicle-media { position:relative; overflow:hidden; background:#101115; }
        .card-vehiculo img { width:100%; aspect-ratio:16/9; height:auto; object-fit:cover; transition:transform .35s ease; }
        .card-vehiculo .vehicle-media:hover img { transform:scale(1.05); }
        .sin-foto { aspect-ratio:16/9; height:auto; background:radial-gradient(ellipse at 50% 120%,#252832,#101115 70%); color:#647084; }
        .catalog-hero { background:radial-gradient(ellipse at 85% 100%,rgba(225,29,72,.2),transparent 36%),linear-gradient(115deg,#111216,#1b1e24 62%,#111216); border-color:var(--line); }
        .catalog-hero h1,.vehicle-title { font-family:'Barlow Condensed',sans-serif; font-weight:800; text-transform:uppercase; letter-spacing:.02em; }
        .catalog-hero h1 { font-size:clamp(2.7rem,5vw,4.5rem); }
        .catalog-hero p,.catalog-hero-stat small,.text-muted { color:var(--muted)!important; }
        .catalog-hero-stat { border-color:var(--line); border-left:3px solid var(--green); background:rgba(255,255,255,.04); }
        .catalogo-filtros label { color:var(--muted); }
        .catalogo-filtros .form-control,.catalogo-filtros .form-select,.form-control,.form-select { color:var(--ink); background-color:#101115; border-color:var(--line); }
        .form-control::placeholder { color:#647084; }
        .form-control:focus,.form-select:focus { color:#fff; background:#101115; border-color:var(--green); box-shadow:0 0 0 .2rem rgba(225,29,72,.15); }
        .btn-dark,.btn-primary { color:#fff; background:var(--green); border-color:var(--green); font-weight:700; text-transform:uppercase; }
        .btn-dark:hover,.btn-primary:hover { color:#fff; background:var(--green-dark); border-color:var(--green-dark); box-shadow:0 0 15px rgba(225,29,72,.4); }
        .btn-outline-dark { color:var(--ink); border-color:#3b3e48; }
        .btn-outline-dark:hover { color:#fff; background:var(--green); border-color:var(--green); }
        .card-footer { color:var(--ink); background:transparent!important; border-color:var(--line)!important; }
        .bg-white { color:var(--ink)!important; background-color:var(--panel)!important; }
        .text-dark { color:var(--ink)!important; }
        .catalog-hero-stat span,.vehicle-meta-item strong { color:#f8fafc; }
        .vehicle-price,.price-display { color:#f8fafc; font-family:'Barlow Condensed',sans-serif; font-size:1.7rem!important; font-weight:800; letter-spacing:.02em; }
        .vehicle-meta { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); border-top:1px solid var(--line); padding-top:.85rem; margin-top:.85rem; }
        .vehicle-meta-item { color:var(--muted); font-size:.72rem; display:flex; align-items:center; gap:.4rem; }
        .vehicle-meta-item i { color:var(--green); }
        .vehicle-meta-item strong { display:block; color:#e2e8f0; font-size:.72rem; font-weight:600; }
        .vehicle-status { position:absolute; top:12px; right:12px; z-index:1; padding:.36rem .58rem; border:1px solid currentColor; border-radius:4px; font-size:.67rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
        .status-disponible { color:#34d399; background:rgba(6,78,59,.88); }
        .status-reservado { color:#fbbf24; background:rgba(120,53,15,.88); }
        .status-vendido { color:#fb7185; background:rgba(136,19,55,.88); }
        .bg-dark { background-color:#111216!important; }
        .alert-light { color:var(--ink); background:var(--panel); border-color:var(--line)!important; }
        .page-link { color:#cbd5e1; background:#16181d; border-color:var(--line); }
        .page-item.active .page-link { color:#fff; background:var(--green); border-color:var(--green); }
        footer { background:#111216!important; color:var(--muted)!important; border-top:1px solid var(--line); }
        @media (max-width: 575.98px) {
            .container { --bs-gutter-x: 1rem; }
            .catalog-hero { align-items:flex-start; flex-direction:column; padding:30px 24px; }
            .catalog-hero-stat { min-width:0; width:100%; }
            .card-vehiculo img, .sin-foto { height: 165px; }
            .sin-foto-detalle { height:260px; }
            .catalogo-filtros .row { --bs-gutter-x: .5rem; }
            .whatsapp-flotante { right: .75rem; bottom: .75rem; width: 3.25rem; height: 3.25rem; }
        }
        /* Tema claro compartido por el sitio público y el panel del cliente */
        :root { color-scheme:light; --ink:#1f2937; --muted:#64748b; --line:#dce4ed; --canvas:#edf2f7; --panel:#f8fafc; --panel-raised:#f1f5f9; }
        body { color:#1f2937; background:#edf2f7; }
        .navbar { background:#f8fafc!important; border-color:#dce4ed; box-shadow:0 2px 12px rgba(15,23,42,.04); }
        .navbar-brand { color:#111827!important; }
        .navbar .nav-link { color:#475569!important; }
        .navbar .nav-link:hover { color:#be123c!important; }
        .navbar-toggler { border-color:#cbd5e1; }
        .card { color:#1f2937; background:#f8fafc; border-color:#dce4ed; box-shadow:0 8px 24px rgba(15,23,42,.05); }
        .catalog-hero { color:#1f2937; border-color:#dce4ed; background:radial-gradient(ellipse at 88% 100%,rgba(225,29,72,.08),transparent 37%),linear-gradient(120deg,#f8fafc,#edf2f7); box-shadow:0 8px 24px rgba(15,23,42,.04); }
        .catalog-hero:after { background:rgba(15,23,42,.07); box-shadow:28px 0 rgba(15,23,42,.04),56px 0 rgba(15,23,42,.03); }
        .catalog-hero p,.catalog-hero-stat small,.text-muted { color:#64748b!important; }
        .catalog-hero-stat { border-color:#dce4ed; background:rgba(248,250,252,.9); }
        .catalog-hero-stat span,.vehicle-meta-item strong { color:#111827; }
        .card-vehiculo:hover { border-color:#fda4af; box-shadow:0 12px 28px rgba(190,18,60,.08); }
        .card-vehiculo .vehicle-media,.sin-foto { background:radial-gradient(ellipse at 50% 120%,#f1f5f9,#e8edf3 70%); color:#64748b; }
        .form-control,.form-select { color:#1f2937; background:#f8fafc; border-color:#cbd5e1; }
        .form-control::placeholder { color:#94a3b8; }
        .form-control:focus,.form-select:focus { color:#111827; background:#f8fafc; border-color:#e11d48; box-shadow:0 0 0 .2rem rgba(225,29,72,.12); }
        .form-label,.catalogo-filtros label { color:#334155; }
        .btn-dark,.btn-primary { color:#fff; background:#e11d48; border-color:#e11d48; }
        .btn-dark:hover,.btn-primary:hover { color:#fff; background:#be123c; border-color:#be123c; }
        .btn-outline-dark { color:#334155; border-color:#cbd5e1; }
        .btn-outline-dark:hover { color:#fff; background:#e11d48; border-color:#e11d48; }
        .vehicle-price,.price-display { color:#111827; }
        .vehicle-meta { border-color:#e2e8f0; }
        .vehicle-status.status-disponible { color:#166534; background:#dcfce7; }
        .vehicle-status.status-reservado { color:#854d0e; background:#fef3c7; }
        .vehicle-status.status-vendido { color:#9f1239; background:#ffe4e6; }
        .bg-dark { color:#1f2937!important; background:#f8fafc!important; }
        .bg-white { background-color:#f8fafc!important; }
        .text-dark { color:#1f2937!important; }
        .text-white { color:#1f2937!important; }
        .text-white-50 { color:#64748b!important; }
        .alert-light { color:#334155; background:#f8fafc; border-color:#dce4ed!important; }
        .page-link { color:#475569; background:#f8fafc; border-color:#dce4ed; }
        .page-link:hover { color:#be123c; background:#fff1f2; }
        .page-item.active .page-link { color:#fff; background:#e11d48; border-color:#e11d48; }
        footer { color:#64748b!important; background:#f4f7fb!important; border-top:1px solid #dce4ed; }
        footer .text-white { color:#111827!important; }
        footer a { color:#475569!important; }
        footer a:hover { color:#be123c!important; }
    </style>
    @stack('estilos')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('catalogo.index') }}">{{ config('gestautos.negocio.nombre') }}</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('catalogo.index') }}">Vehículos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('permuta.create') }}">Vendé tu auto</a></li>
                @auth
                    @if(auth()->user()->rol === \App\Enums\Rol::CLIENTE)
                        <li class="nav-item"><a class="nav-link" href="{{ route('cliente.cuotas') }}">Mis cuotas</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Panel</a></li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.mensajes')
    @yield('contenido')
</main>

<footer class="bg-dark text-white-50 py-4 mt-5">
    <div class="container small">
        <div class="row">
            <div class="col-md-6">
                <div class="text-white">{{ config('gestautos.negocio.nombre') }}</div>
                <div>{{ config('gestautos.negocio.direccion') }}</div>
            </div>
            <div class="col-md-6 text-md-end">
                <div>{{ config('gestautos.negocio.telefono') }}</div>
                <div>
                    <a href="mailto:{{ config('gestautos.negocio.email') }}" class="text-white-50">
                        {{ config('gestautos.negocio.email') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

@php
    $whatsappNumero = preg_replace('/\D+/', '', (string) config('services.whatsapp.numero'));
    $whatsappGeneralUrl = $whatsappNumero
        ? 'https://wa.me/'.$whatsappNumero.'?text='.urlencode('Hola, quisiera consultar por un vehículo')
        : null;
@endphp
@if($whatsappGeneralUrl)
    <a href="{{ $whatsappGeneralUrl }}"
       class="whatsapp-flotante"
       target="_blank" rel="noopener"
       aria-label="Consultar por WhatsApp"
       title="Consultar por WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
