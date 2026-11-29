@extends('layouts.publico')
@section('titulo', 'Entregá tu vehículo')

@section('contenido')
<style>
    .permuta-card { overflow:hidden; }
    .row.justify-content-center > .col-lg-7 > h1 { font-family:'Barlow Condensed',sans-serif; font-size:2.2rem; font-weight:800; letter-spacing:.02em; text-transform:uppercase; }
    .row.justify-content-center > .col-lg-7 > p { max-width:700px; }
    .row.justify-content-center .card { margin-top:1.15rem; }
    .permuta-card .card-body { padding:clamp(1.15rem,3vw,2rem); }
    .foto-picker { display:flex; align-items:center; gap:.9rem; min-height:116px; height:100%; padding:.85rem; border:1px dashed #cbd5e1; border-radius:12px; background:linear-gradient(145deg,#f8fafc,#f1f5f9); transition:border-color .18s ease,background .18s ease; }
    .foto-picker:hover,.foto-picker:focus-within { border-color:#e11d48; background:#fff1f2; }
    .foto-picker:focus-within,.foto-picker:has(.foto-input:focus-visible) { box-shadow:0 0 0 3px rgba(225,29,72,.14); }
    .foto-picker.is-invalid { border-color:#f87171; }
    .foto-preview { display:grid; place-items:center; flex:0 0 82px; width:82px; height:82px; overflow:hidden; border:1px solid #e2e8f0; border-radius:9px; color:#94a3b8; background:#f1f5f9; }
    .foto-preview i { font-size:1.45rem; }
    .foto-preview img { width:100%; height:100%; object-fit:cover; }
    .foto-picker-body { min-width:0; flex:1; }
    .foto-picker-title { display:flex; align-items:center; gap:.45rem; margin:0 0 .25rem; color:#1f2937; font-size:.95rem; font-weight:700; }
    .foto-required { color:#be123c; font-size:.75rem; }
    .foto-file-name { display:block; overflow:hidden; margin-bottom:.55rem; color:#64748b; font-size:.75rem; text-overflow:ellipsis; white-space:nowrap; }
    .foto-select-btn { display:inline-flex; align-items:center; gap:.4rem; margin:0; padding:.38rem .65rem; border:1px solid #cbd5e1; border-radius:7px; color:#334155; background:#f8fafc; font-size:.75rem; font-weight:650; cursor:pointer; transition:all .18s ease; }
    .foto-select-btn:hover { border-color:#e11d48; color:#be123c; background:#fff1f2; }
    .foto-input { position:absolute; width:1px; height:1px; padding:0; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; clip-path:inset(50%); border:0; }
    @media(max-width:575.98px) { .foto-picker { min-height:104px; padding:.7rem; gap:.7rem; } .foto-preview { flex-basis:68px; width:68px; height:68px; } }
</style>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="h4">Entregá tu vehículo como parte de pago</h1>
        <p class="text-muted">Cargá los datos y te llamamos con una oferta. No hace falta crear una cuenta.</p>

        <div class="card permuta-card">
            <div class="card-body">
                <form method="POST" action="{{ route('permuta.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tu nombre</label>
                            <input type="text" name="nombre_contacto" class="form-control"
                                   value="{{ old('nombre_contacto') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono_contacto" class="form-control"
                                   value="{{ old('telefono_contacto') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Marca</label>
                            <input type="text" name="marca" class="form-control" value="{{ old('marca') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo" class="form-control" value="{{ old('modelo') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Año</label>
                            <input type="number" name="anio" class="form-control" value="{{ old('anio') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kilometraje</label>
                            <input type="number" name="kilometraje" class="form-control" value="{{ old('kilometraje') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Estado general, detalles, service</label>
                            <textarea name="observaciones" rows="3" class="form-control">{{ old('observaciones') }}</textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <h2 class="h6 mb-1">Fotos del vehículo</h2>
                            <p class="small text-muted mb-0">Adjuntá una foto clara de cada parte. Formatos JPG, PNG o WEBP; hasta 4 MB por foto.</p>
                        </div>
                        @php($tiposFoto = [
                            'motor' => ['Motor', 'fa-gears'],
                            'frente' => ['Frente', 'fa-car'],
                            'costado_izquierdo' => ['Costado izquierdo', 'fa-car-side'],
                            'costado_derecho' => ['Costado derecho', 'fa-car-side'],
                            'interior' => ['Interior', 'fa-chair'],
                            'tablero' => ['Tablero', 'fa-gauge-high'],
                        ])
                        @foreach($tiposFoto as $tipo => [$etiqueta, $icono])
                            <div class="col-md-6">
                                <div class="foto-picker @error('fotos.'.$tipo) is-invalid @enderror">
                                    <div class="foto-preview" id="preview-{{ $tipo }}" aria-hidden="true">
                                        <i class="fa-solid {{ $icono }}"></i>
                                    </div>
                                    <div class="foto-picker-body">
                                        <p class="foto-picker-title">{{ $etiqueta }} <span class="foto-required">Obligatoria</span></p>
                                        <span class="foto-file-name" id="filename-{{ $tipo }}">Todavía no seleccionaste una foto</span>
                                        <label class="foto-select-btn" for="foto-{{ $tipo }}">
                                            <i class="fa-solid fa-arrow-up-from-bracket" aria-hidden="true"></i> Elegir foto
                                        </label>
                                    </div>
                                    <input type="file" name="fotos[{{ $tipo }}]" id="foto-{{ $tipo }}"
                                           class="foto-input"
                                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                                </div>
                                @error('fotos.'.$tipo)
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
                        <button class="btn btn-dark px-4 py-2"><i class="fa-solid fa-paper-plane me-2" aria-hidden="true"></i>Pedir oferta</button>
                        <span class="small text-muted">Te contactaremos para continuar la tasación.</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('.foto-input').forEach((input) => {
        input.addEventListener('change', () => {
            const tipo = input.id.replace('foto-', '');
            const preview = document.getElementById(`preview-${tipo}`);
            const filename = document.getElementById(`filename-${tipo}`);
            const picker = input.closest('.foto-picker');
            const file = input.files?.[0];

            if (!file) return;

            filename.textContent = file.name;
            preview.innerHTML = '';
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.alt = `Vista previa: ${file.name}`;
            image.onload = () => URL.revokeObjectURL(image.src);
            preview.appendChild(image);
            picker.classList.remove('is-invalid');
        });
    });
</script>
@endsection
