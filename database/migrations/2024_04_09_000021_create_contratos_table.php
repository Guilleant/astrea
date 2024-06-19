<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateContratosTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'contrato';

    /**
     * Run the migrations.
     * @table contratos
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
<<<<<<< HEAD
            $table->string('nombrecontrato', 100)->nullable();
            $table->text('descripcion')->nullable();
            $table->text('cuerpocontrato')->nullable();
=======
            $table->foreignId('propietarioarrendatario_id')->nullable()->constrained('propietarioarrendatarios');
            $table->foreignId('inmueble_id')->nullable()->constrained('inmuebles');
            $table->foreignId('habitacion_id')->nullable()->constrained('habitacions');
            $table->integer('meses')->default(1);
            $table->date('fechainicio')->nullable();
            $table->date('fechafin')->nullable();
>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13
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
