<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegiondepartamentomunicipiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('regiondepartamentomunicipios', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->text('region');
            $table->integer('cod_dpto');
            $table->text('nombre_dpto');
            $table->integer('cod_municipio');
            $table->text('nombre_municipio');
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
        Schema::dropIfExists('regiondepartamentomunicipios');
    }
}
