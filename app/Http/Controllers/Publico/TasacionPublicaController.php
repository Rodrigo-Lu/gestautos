<?php

namespace App\Http\Controllers\Publico;

use App\Enums\EstadoTasacion;
use App\Http\Controllers\Controller;
use App\Http\Requests\TasacionPublicaRequest;
use App\Models\FotoTasacion;
use App\Models\Tasacion;
use Illuminate\Support\Facades\DB;

/**
 * "Ofrecer vehiculo en permuta" del diagrama de casos de uso publico.
 */
class TasacionPublicaController extends Controller
{
    public function create()
    {
        return view('publico.permuta');
    }

    public function store(TasacionPublicaRequest $request)
    {
        $datos = $request->validated();
        DB::transaction(function () use ($datos) {
            $tasacion = Tasacion::create(collect($datos)->except('fotos')->all() + [
                'fecha'  => now()->toDateString(),
                'estado' => EstadoTasacion::PENDIENTE,
            ]);

            foreach ($datos['fotos'] as $tipo => $archivo) {
                $ruta = $archivo->store("tasaciones/{$tasacion->id}", 'public');
                FotoTasacion::create([
                    'tasacion_id' => $tasacion->id,
                    'tipo' => $tipo,
                    'ruta' => $ruta,
                ]);
            }
        });

        return redirect()
            ->route('permuta.create')
            ->with('exito', 'Recibimos los datos de tu vehiculo. Te vamos a llamar con una oferta.');
    }
}
