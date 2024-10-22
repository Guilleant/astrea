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
        Schema::create('detallepautas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('servicioplan_id')->constrained('servicioplans');
            $table->integer('dias')->default(0);
            $table->double('valor')->default(0);
            $table->foreignId('habitacion_id')->constrained('habitacions');
            $table->dateTime('fechaInicio')->comment('Cuando inicia la pauta');
            $table->dateTime('fechaFin')->nullable()->comment('Se calcula desde la fecha de inicio más días.');
            $table->enum('estado', ['Proceso', 'Terminado', 'Eliminado', 'Pagado'])->default('Proceso');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detallepautas');
    }
};
