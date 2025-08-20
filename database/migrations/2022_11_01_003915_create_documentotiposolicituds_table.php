<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentotiposolicitudsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('documentotiposolicituds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('documento_id')->constrained('Documentos');
            $table->foreignId('tiposolicitud_id')->constrained('TipoSolicituds');
            $table->smallInteger('activoSN');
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
        Schema::drop('documentotiposolicituds');
    }
}
