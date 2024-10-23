<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('consecutivo', 100)->nullable();
            $table->foreignId('user_empresa_id')->nullable()->constrained('user_empresas');
            $table->foreignId('categoria_id')->nullable()->constrained('categorias');
            $table->text('descripcion');
            $table->foreignId('agente_id')->nullable()->constrained('agentes');
            $table->enum('estado', ['Abierto', 'Cerrado', 'Cancelado'])->default('Abierto');
            $table->dateTime('fechaCierre')->nullable();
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
        Schema::dropIfExists('tickets');
    }
}
