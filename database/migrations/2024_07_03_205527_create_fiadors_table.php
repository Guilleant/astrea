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
        Schema::create('fiadors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipoidentificacion_id')->nullable()->constrained('tipoidentificacions');
            $table->bigInteger('nroidentificacion')->nullable();
            $table->string('razonsocial', 100)->nullable();
            $table->string('direccion', 100)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiadors');
    }
};
