<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHabitacionsTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'habitacions';

    /**
     * Run the migrations.
     * @table habitacions
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->text('descripcion')->nullable();
            $table->foreignId('inmueble_id')->nullable()->constrained('inmuebles');
            $table->double('precio');
            $table->integer('likes')->nullable();
            $table->enum('estado', ['Disponible', 'Revision', 'Ocupada', 'Rechazada'])->default('Revision');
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
        Schema::dropIfExists($this->tableName);
    }
}
