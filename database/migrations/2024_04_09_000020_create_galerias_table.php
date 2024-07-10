<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateGaleriasTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'galerias';

    /**
     * Run the migrations.
     * @table galerias
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('inmueble_id')->nullable()->constrained('inmuebles');
            $table->foreignId('habitacion_id')->nullable()->constrained('habitacions');
            $table->foreignId('ciudad_id')->unique()->nullable()->constrained('regiondepartamentomunicipios');
            $table->foreignId('actividad_id')->nullable()->constrained('actividads');
            $table->text('rutafoto')->nullable();
            $table->text('descripcion')->nullable();
            $table->text('retribucion')->nullable();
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
