<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuelosTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suelos', function (Blueprint $table) {
            $table->id();
            // $table->text('file_consignacion');
            // $table->text('file_referenciacatastral');
            // $table->text('file_registromercantil');
            // $table->text('file_cedularepresentante');
            // $table->text('file_certificadosueloanterior');
            $table->enum('tipoSolicitud', ['Nuevo', 'Renovación']);
            $table->foreignId('establecimientoEvento_id')->constrained('establecimientoeventos');
            $table->foreignId('solicitante_id')->constrained('solicitantes');
            $table->foreignId('predio_id')->constrained('predios');
            $table->text('telefonoNotificacion');
            $table->text('correoNotificacion');
            $table->longText('objetivo');
            $table->longText('pretenciones');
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
        Schema::drop('suelos');
    }
}
