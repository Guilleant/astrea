<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRespuestaSolicitudsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('respuestasolicituds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('suelo_id')->constrained('suelos');
            $table->smallInteger('establecimientoSN');
            // $table->string('establecimientoNombre');
            // $table->string('establecimientoDireccion');
            // $table->string('cedula_nit');
            // $table->string('matriculaMercantil');
            // $table->string('administrador');
            // $table->text('actividadPrincipal');
            // $table->smallInteger('cumpleSN');
            // $table->string('tipoEspacio');
            $table->enum('estado', ['Verificar', 'Proyectar', 'Proyectado', 'Revisar', 'Revisado', 'Aprobar', 'Aprobado'])->default('Verificar');
            $table->text('nroconsignacion')->default('null');
            $table->foreignId('area_id')->constrained('areas');
            $table->foreignId('actividadpot_id')->constrained('actividadpots');
            $table->foreignId('cuadrouso_id')->constrained('cuadrousos');
            $table->text('requerimientos')->nullable();
            $table->text('notaAdicional')->nullable();
            // $table->integer('fimaJefe')->unsigned();
            $table->foreignId('firmaSecretario')->nullable()->references('id')->on('firmaautorizadas');
            $table->foreignId('firmaElabora')->nullable()->references('id')->on('firmaautorizadas');
            $table->foreignId('firmaAprueba')->nullable()->references('id')->on('firmaautorizadas');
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
        Schema::drop('respuestasolicituds');
    }
}
