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
        Schema::create('pautas', function (Blueprint $table) {
            $table->id();
            $table->enum('estado', ['Inicial', 'Proceso', 'Terminado'])->default('Inicial');
            $table->foreignId('plan_id')->constrained('plans');
            $table->integer('dias')->default(15);
            $table->dateTime('fechaInicio')->comment('Cuando inicia la pauta');
            $table->dateTime('fechaFin')->comment('Se calcula desde la fecha de inicio más días.');
            $table->double('valorPagado')->comment('Total pagado por el número de habitaciones');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pautas');
    }
};
