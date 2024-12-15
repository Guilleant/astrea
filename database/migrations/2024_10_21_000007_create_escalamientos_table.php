<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEscalamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('escalamientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->nullable()->constrained('tickets'); // Relación con tickets
            $table->foreignId('agente_anterior_id')->nullable()->constrained('agentes'); // Relación con agentes
            $table->foreignId('agente_actual_id')->nullable()->constrained('agentes'); // Relación con agentes
            $table->longText('motivoescalamiento')->nullable();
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
        Schema::dropIfExists('escalamientos');
    }
}
