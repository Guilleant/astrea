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
        Schema::create('contratoinmueble', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->nullable()->constrained('contratos');
            $table->foreignId('inmueble_id')->nullable()->constrained('inmuebles');
            $table->foreignId('arrendatario_id')->nullable()->constrained('users');
            $table->foreignId('arrendador_id')->nullable()->constrained('users');
            $table->string('fechainicio')->nullable();
            $table->string('fechafin')->nullable();
            $table->string('valorcanon')->nullable();
            $table->string('valoradministracion')->nullable();
            $table->foreignId('fiador_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratoinmueble');
    }
};
