<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCuadrousosTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cuadrousos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vigencia_id')->constrained('vigencias');
            $table->foreignId('ficha_id')->constrained('fichas');
            $table->foreignId('tratamiento_id')->constrained('tratamientos');;
            $table->foreignId('area_id')->constrained('areas');
            $table->longText('permitidos');
            $table->longText('condicionados');
            $table->longText('altoImpacto');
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
        Schema::drop('cuadrousos');
    }
}
