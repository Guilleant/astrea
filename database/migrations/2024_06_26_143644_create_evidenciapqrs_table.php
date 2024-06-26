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
        Schema::create('evidenciapqrs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pqr_id')->nullable()->constrained('pqrs');
            $table->foreignId('respuestapqr_id')->nullable()->constrained('respuestapqrs');
            $table->text('ruta');
            $table->string('tipoarchivo');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidenciapqrs');
    }
};
