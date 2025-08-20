<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActividadpotsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('actividadpots', function (Blueprint $table) {
            $table->id();
            $table->integer('articulo');
            $table->string('tituloArticulo');
            $table->integer('nroNorma');
            $table->string('tituloNorma');
            $table->text('descripcionNorma');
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
        Schema::drop('actividadpots');
    }
}
