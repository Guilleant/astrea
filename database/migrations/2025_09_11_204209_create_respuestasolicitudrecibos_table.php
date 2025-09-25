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
        Schema::create('respuestasolicitudrecibos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitudrecibo_id')->constrained('solicitudrecibos');
            $table->enum('estado', ['Solicitar', 'Rechazado', 'Entregado'])->default('Solicitar');
            $table->text('observaciones')->default('null');
            $table->text('ruta');
            $table->foreignId('user_id')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuestasolicitudrecibos');
    }
};
