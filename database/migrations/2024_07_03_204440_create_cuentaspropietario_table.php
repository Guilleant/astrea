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
        Schema::create('cuentapropietarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propietarioarrendatario_id')->nullable()->constrained('propietarioarrendatarios');
            $table->string('numerocuentabancaria', 100)->nullable();
            $table->foreignId('banco_id')->nullable()->constrained('bancos');
            $table->enum('activa', ['Si', 'No'])->default('Si');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentaspropietarios');
    }
};
