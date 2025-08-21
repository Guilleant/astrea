<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentoentregadosuelosTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documentoentregadosuelos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suelo_id')->constrained('suelos');
            // $table->foreignId('documentostiposolicitud_id')->constrained('documentotiposolicituds');
            $table->text('rutaDocumentoEntregado');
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
        Schema::drop('documentoentregadosuelos');
    }
}
