@extends('layouts.app')
@section('titulo', 'Vehículos')

@section('acciones')
    <a href="{{ route('vehiculos.create') }}" class="btn btn-primary btn-sm">Cargar vehículo</a>
@endsection

@section('contenido')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4 mb-2 mb-md-0">
                <input type="text" name="q" value="{{ $filtros['q'] ?? '' }}" class="form-control"
                       placeholder="Marca, modelo, código o chasis">
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <select name="marca" class="form-control">
                    <option value="">Todas las marcas</option>
                    @foreach($marcas as $m)
                        <option value="{{ $m }}" @selected(($filtros['marca'] ?? '') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <select name="estado" class="form-control">
                    <option value="">Todos los estados</option>
                    @foreach($estados as $valor => $etiqueta)
                        <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $etiqueta }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 mb-2 mb-md-0">
                <input type="number" name="precio_desde" value="{{ $filtros['precio_desde'] ?? '' }}"
                       class="form-control" placeholder="Precio desde">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Buscar</button>
            </div>
        </form>
    </div>
</div>

<div class="vehicle-grid">
    @forelse($vehiculos as $v)
        <article class="card vehicle-card">
            <div class="vehicle-card-media">
                <span class="vehicle-status status-{{ strtolower($v->estado->value) }}">{{ $v->estado->etiqueta() }}</span>
                @if($v->fotoPrincipal)
                    <img src="{{ $v->fotoPrincipal->url }}" alt="{{ $v->descripcion_corta }}">
                @else
                    <div class="sin-foto"><i class="fas fa-car-side" aria-hidden="true"></i></div>
                @endif
            </div>
            <div class="vehicle-card-body">
                <div class="small text-muted mb-1">{{ $v->codigo_publicacion }} &bull; {{ $v->version ?: $v->color }}</div>
                <h2 class="vehicle-card-title">{{ $v->marca }} {{ $v->modelo }}</h2>
                <div class="text-muted">{{ $v->anio }}</div>
                <div class="vehicle-card-price mt-2">{{ $v->precioFormateado() }}</div>
                <div class="vehicle-meta">
                    <div class="vehicle-meta-item"><i class="fas fa-gauge-high"></i><span><strong>{{ number_format($v->kilometraje, 0, ',', '.') }}</strong>km</span></div>
                    <div class="vehicle-meta-item"><i class="fas fa-gears"></i><span><strong>{{ $v->transmision->etiqueta() }}</strong>transmisión</span></div>
                    <div class="vehicle-meta-item"><i class="fas fa-gas-pump"></i><span><strong>{{ $v->combustible->etiqueta() }}</strong>combustible</span></div>
                </div>
            </div>
            <div class="vehicle-card-actions">
                <a href="{{ route('vehiculos.show', $v) }}" class="btn btn-sm btn-outline-light flex-fill">Ver ficha</a>
                @if($v->estado === \App\Enums\EstadoVehiculo::DISPONIBLE)
                    <a href="{{ route('ventas.create', ['vehiculo_id' => $v->id]) }}" class="btn btn-sm btn-primary flex-fill">Vender</a>
                @else
                    <a href="{{ route('vehiculos.edit', $v) }}" class="btn btn-sm btn-primary flex-fill">Editar</a>
                @endif
            </div>
        </article>
    @empty
        <div class="card text-center text-muted py-5">No hay vehículos que coincidan con la búsqueda.</div>
    @endforelse
</div>
<div class="mt-3">{{ $vehiculos->links() }}</div>
@endsection
