<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertsuelofirmasTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certsuelofirmas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipoSolicitud_id')->constrained('tipoSolicituds');
            $table->foreignId('firmaAutorizada_id')->constrained('firmaautorizadas');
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
        Schema::drop('certsuelofirmas');
    }
}
