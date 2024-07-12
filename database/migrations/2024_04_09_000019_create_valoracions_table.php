<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateValoracionsTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'valoracions';

    /**
     * Run the migrations.
     * @table valoracions
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('tipovaloracion_id')->nullable()->constrained('tipovaloracions');
            $table->text('descripcion')->nullable();
            $table->integer('valoracion')->nullable();
            $table->foreignId('inmueble_id')->nullable()->constrained('inmuebles');
            $table->foreignId('habitacion_id')->nullable()->constrained('habitacions');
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
