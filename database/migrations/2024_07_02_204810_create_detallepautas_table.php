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
            $table->foreignId('pauta_id')->constrained('pautas');
            $table->foreignId('habitacion_id')->constrained('habitacions');
            $table->double('valorPagado')->default(0);
            $table->double('valorPaginaPrincipal')->default(0);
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
