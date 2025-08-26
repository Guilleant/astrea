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
        Schema::create('respuestasolicitudestados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('respuestasolicitud_id')->constrained('respuestasolicituds');
            $table->enum('estado', ['Verificar', 'Proyectar', 'Proyectado', 'Revisar', 'Revisado', 'Aprobar', 'Aprobado'])->default('Verificar');
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestasolicitudestados');
    }
};
