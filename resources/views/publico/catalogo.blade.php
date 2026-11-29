@extends('layouts.publico')
@section('titulo', 'Vehículos disponibles')

@push('estilos')
<style>
    .catalog-filter-card { border-radius:14px; }
    .catalog-filter-card .card-body { padding:1.2rem; }
    .catalog-filter-title { display:flex; align-items:center; gap:.55rem; margin-bottom:1.2rem!important; color:#1e293b; font-size:1rem; font-weight:750; }
    .catalog-filter-title i { display:grid; place-items:center; width:32px; height:32px; border-radius:9px; color:#be123c; background:#ffe4e6; }
    .catalogo-filtros label { display:block; margin-bottom:.4rem; color:#475569!important; font-size:.78rem; font-weight:650; }
    .catalogo-filtros .form-control,.catalogo-filtros .form-select { min-height:44px; padding:.55rem .75rem; color:#1f2937!important; background-color:#f1f5f9!important; border:1px solid #d8e1eb!important; border-radius:9px; font-size:.86rem; box-shadow:none; }
    .catalogo-filtros .form-control::placeholder { color:#64748b; opacity:1; }
    .catalogo-filtros .form-control:focus,.catalogo-filtros .form-select:focus { color:#111827!important; background:#f8fafc!important; border-color:#e11d48!important; box-shadow:0 0 0 3px rgba(225,29,72,.1); }
    .catalogo-filtros .btn-dark { min-height:44px; padding:.65rem 1rem; border-radius:9px; font-size:.8rem; letter-spacing:.06em; }
    .catalogo-filtros .btn-link { padding:.6rem .5rem 0; color:#64748b; font-size:.82rem; font-weight:600; text-decoration:none; }
    .catalogo-filtros .btn-link:hover { color:#be123c; text-decoration:underline; }
</style>
@endpush

@section('contenido')
<section class="catalog-hero mb-4">
    <div class="catalog-hero-copy">
        <span class="eyebrow">SELECCIÓN GESTAUTOS</span>
        <h1>Encontrá tu próximo vehículo.</h1>
        <p>Opciones revisadas, información clara y asesoría para elegir con confianza.</p>
    </div>
    <div class="catalog-hero-stat"><span>{{ $vehiculos->total() }}</span><small>vehículos disponibles</small></div>
</section>

<div class="row">
    <aside class="col-lg-3 mb-4">
        <div class="card catalog-filter-card">
            <div class="card-body">
                <h2 class="catalog-filter-title"><i class="fas fa-sliders" aria-hidden="true"></i>Filtrar inventario</h2>
                <form method="GET" class="catalogo-filtros">
                    <div class="mb-3">
                        <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}"
                               class="form-control form-control-sm" placeholder="Marca o modelo">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Marca</label>
                        <select name="marca" class="form-select form-select-sm">
                            <option value="">Todas</option>
                            @foreach($marcas as $m)
                                <option value="{{ $m }}" @selected(($filtros['marca'] ?? '') === $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Año desde</label>
                            <input type="number" name="anio_desde" value="{{ $filtros['anio_desde'] ?? '' }}"
                                   class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Año hasta</label>
                            <input type="number" name="anio_hasta" value="{{ $filtros['anio_hasta'] ?? '' }}"
                                   class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Precio desde</label>
                            <input type="number" name="precio_desde" value="{{ $filtros['precio_desde'] ?? '' }}"
                                   class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Precio hasta</label>
                            <input type="number" name="precio_hasta" value="{{ $filtros['precio_hasta'] ?? '' }}"
                                   class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Combustible</label>
                        <select name="combustible" class="form-select form-select-sm">
                            <option value="">Cualquiera</option>
                            @foreach($combustibles as $valor => $etiqueta)
                                <option value="{{ $valor }}" @selected(($filtros['combustible'] ?? '') === $valor)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-dark btn-sm w-100">Filtrar</button>
                    <a href="{{ route('catalogo.index') }}" class="btn btn-link btn-sm w-100">Limpiar filtros</a>
                </form>
            </div>
        </div>

        <div class="card mt-3 bg-dark text-white">
            <div class="card-body">
                <h2 class="h6">Tenes un auto para entregar?</h2>
                <p class="small mb-3">Cargá los datos y te pasamos una oferta de permuta.</p>
                <a href="{{ route('permuta.create') }}" class="btn btn-light btn-sm">Ofrecer mi vehículo</a>
            </div>
        </div>
    </aside>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 mb-0">{{ $vehiculos->total() }} vehículos disponibles</h1>
        </div>

        <div class="row">
            @forelse($vehiculos as $v)
                <div class="col-sm-6 col-lg-4 mb-4">
                    <div class="card h-100 card-vehiculo">
                        <div class="vehicle-media">
                            <span class="vehicle-status status-disponible">Disponible</span>
                            @if($v->fotoPrincipal)
                                <img src="{{ $v->fotoPrincipal->url }}" class="card-img-top" alt="{{ $v->descripcion_corta }}">
                            @else
                                <div class="sin-foto"><i class="fas fa-car-side" aria-hidden="true"></i></div>
                            @endif
                        </div>
                        <div class="card-body">
                            <h2 class="vehicle-title mb-0">{{ $v->marca }} {{ $v->modelo }}</h2>
                            <span class="small text-muted">{{ $v->anio }} @if($v->version)&bull; {{ $v->version }}@endif</span>
                            <p class="vehicle-price mb-0 mt-2">{{ $v->precioFormateado() }}</p>
                            <div class="vehicle-meta">
                                <div class="vehicle-meta-item"><i class="fas fa-gauge-high"></i><span><strong>{{ number_format($v->kilometraje, 0, ',', '.') }}</strong>km</span></div>
                                <div class="vehicle-meta-item"><i class="fas fa-gears"></i><span><strong>{{ $v->transmision->etiqueta() }}</strong>transmisión</span></div>
                                <div class="vehicle-meta-item"><i class="fas fa-gas-pump"></i><span><strong>{{ $v->combustible->etiqueta() }}</strong>combustible</span></div>
                            </div>
                        </div>
                        <div class="card-footer border-0">
                            <a href="{{ route('catalogo.show', $v) }}" class="btn btn-dark btn-sm w-100 mb-2">Ver detalle</a>
                            @if($v->whatsappLink())
                                <a href="{{ config('services.whatsapp.registrar_consulta') ? route('whatsapp.redirect', $v) : $v->whatsappLink() }}"
                                   class="btn btn-whatsapp btn-sm w-100"
                                   target="_blank" rel="noopener">
                                    <i class="fa-brands fa-whatsapp me-1" aria-hidden="true"></i>
                                    Consultar por WhatsApp
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">
                        No hay vehículos que coincidan con la búsqueda. Probá quitando algún filtro.
                    </div>
                </div>
            @endforelse
        </div>

        {{ $vehiculos->links() }}
    </div>
</div>
@endsection
