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
        Schema::create('procesos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dependencia_id')->constrained('dependencias');
            $table->timestamp('fechaproceso');
            $table->text('numeroproceso')->unique();
            $table->text('link')->nullable()->unique();
            $table->integer('diasrespuesta')->default(3);
            $table->foreignId('clase_id')->constrained('valors');
            $table->foreignId('despacho_id')->constrained('valors');
            $table->foreignId('abogado_id')->nullable()->constrained('abogados');
            $table->foreignId('demandante_id')->constrained('demandantes');
            $table->text('concepto');
            $table->foreignId('estado_id')->nullable()->constrained('estados');
            $table->double('monto')->default(0);
            $table->boolean('cerrado')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procesos');
    }
};
