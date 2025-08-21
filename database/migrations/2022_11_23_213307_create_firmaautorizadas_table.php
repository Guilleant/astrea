<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmaautorizadasTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firmaautorizadas', function (Blueprint $table) {
            $table->id();
            $table->string('nombreFirma');
            $table->string('cargoFirma');
            $table->binary('firma')->default(null);
            $table->text('rutaFirma')->default(null);
            $table->string('tipoImagen')->default(null);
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
        Schema::drop('firmaautorizadas');
    }
}
