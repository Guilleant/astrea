<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstablecimientoeventosTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('establecimientoeventos', function (Blueprint $table) {
            $table->id();
            $table->text('razonSocial_Evento');
            $table->foreignId('tipoidentificacion_id')->constrained('tipoIdentificacions');
            $table->bigInteger('identificacionRepresentante');
            $table->string('nombreRepresentante');
            $table->string('direccionEstablecimiento_Evento');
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
        Schema::drop('establecimientoeventos');
    }
}
