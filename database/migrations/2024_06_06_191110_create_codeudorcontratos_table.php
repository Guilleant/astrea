<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('codeudorcontratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained('contratos');
            $table->string('nombre');
            $table->foreignId('tipoidentificacion_id')->constrained('tipoidentificacions');
            $table->integer('identificacion');
            $table->string('direccion');
            $table->foreignId('regiondepartamentomunicipio_id')->constrained('regiondepartamentomunicipios');
            $table->string('telefono');
            $table->string('email');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('codeudorcontratos');
    }
};
