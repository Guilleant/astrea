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
        Schema::create('contratoinmueblehabitacions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->nullable()->constrained('contratos');
            $table->foreignId('inmueble_id')->nullable()->constrained('inmuebles');
            $table->foreignId('habitacion_id')->nullable()->constrained('habitacions');
            $table->foreignId('arrendatario_id')->nullable()->constrained('propietarioarrendatarios');
            $table->string('fechainicio')->nullable();
            $table->string('fechafin')->nullable();
            $table->longText('cuerpocontrato')->nullable();
            $table->string('rutapdf')->nullable();
            $table->enum('estado',['Enviado','Aprobado','Rechazado','Cancelado'])->default('Enviado');
        #   $table->foreignId('fiador_id')->nullable()->constrained('fiadors');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratoinmueblehabitacions');
    }
};
