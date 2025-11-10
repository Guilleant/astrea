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
        Schema::create('demandantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipodocumento_id')->constrained('valors');
            $table->bigInteger('numeroidentificacion')->unique();
            $table->text('nombre');
            $table->text('telefono');
            $table->text('email')->unique();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandantes');
    }
};
