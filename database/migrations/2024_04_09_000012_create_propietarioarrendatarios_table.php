<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePropietarioarrendatariosTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'propietarioarrendatarios';

    /**
     * Run the migrations.
     * @table propietarioarrendatarios
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('tipoidentificacion_id')->nullable()->constrained('tipoidentificacions');
            $table->bigInteger('nroidentificacion')->nullable();
            $table->string('razonsocial', 100)->nullable();
            $table->string('direccion', 100)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('tipo', ['Externo', 'Arrendatario', 'Propietario', 'Pautar'])->nullable();
            $table->foreignId('grupo_id')->nullable()->constrained('grupos');
            $table->foreignId('user_id')->unique()->nullable()->constrained('users');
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
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists($this->tableName);
        Schema::enableForeignKeyConstraints();
    }
}
