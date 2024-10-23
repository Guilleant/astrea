<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvidenciaTrazabilidadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evidencia_trazabilidads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trazabilidad_id')->nullable()->constrained('trazabilidads'); // Relación con trazabilidads
            $table->text('ruta');
            $table->string('extension', 45)->nullable();
            $table->foreignId('agente_id')->nullable()->constrained('agentes'); // Relación con agentes
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evidencia_trazabilidads');
    }
}
