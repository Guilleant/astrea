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
        Schema::create('solicitudrecibos', function (Blueprint $table) {
            $table->id();
            $table->enum('tipoSolicitud', ['Uso de Suelo']);
            $table->foreignId('solicitante_id')->constrained('solicitantes');
            $table->text('telefonoNotificacion');
            $table->text('correoNotificacion');
            $table->longText('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudrecibos');
    }
};
