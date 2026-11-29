<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comprobantes', function (Blueprint $table) {
            // Cada recibo representa un cobro, incluidos los pagos parciales.
            $table->string('forma_pago', 15)->nullable()->after('moneda');
            $table->string('referencia_pago', 100)->nullable()->after('forma_pago');
            $table->string('entidad_pago', 100)->nullable()->after('referencia_pago');
            $table->char('ultimos_digitos_tarjeta', 4)->nullable()->after('entidad_pago');
        });
    }

    public function down(): void
    {
        Schema::table('comprobantes', function (Blueprint $table) {
            $table->dropColumn([
                'forma_pago',
                'referencia_pago',
                'entidad_pago',
                'ultimos_digitos_tarjeta',
            ]);
        });
    }
};
