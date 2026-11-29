<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasacion_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tasacion_id')->constrained('tasaciones')->cascadeOnDelete();
            $table->string('tipo', 30);
            $table->string('ruta');
            $table->timestamps();

            $table->unique(['tasacion_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasacion_fotos');
    }
};
