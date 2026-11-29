<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoTasacion extends Model
{
    protected $table = 'tasacion_fotos';

    protected $fillable = ['tasacion_id', 'tipo', 'ruta'];

    public function tasacion(): BelongsTo
    {
        return $this->belongsTo(Tasacion::class, 'tasacion_id');
    }

    public function getEtiquetaAttribute(): string
    {
        return match ($this->tipo) {
            'motor' => 'Motor',
            'frente' => 'Frente',
            'costado_izquierdo' => 'Costado izquierdo',
            'costado_derecho' => 'Costado derecho',
            'interior' => 'Interior',
            'tablero' => 'Tablero',
            default => ucfirst(str_replace('_', ' ', $this->tipo)),
        };
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/'.ltrim($this->ruta, '/'));
    }
}
