<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInmueblesTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'inmuebles';

    /**
     * Run the migrations.
     * @table inmuebles
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('propietarioarrendatario_id')->nullable()->constrained('propietarioarrendatarios');
            $table->text('descripcion')->nullable();
            $table->text('direccion')->nullable();
            $table->foreignId('ciudad_id')->nullable()->constrained('regiondepartamentomunicipios');
            $table->string('matriculainmobiliaria', 100)->nullable();
            $table->text('ubicaciongps')->nullable();
            $table->foreignId('servicio_id')->nullable()->constrained('servicios');
            $table->foreignId('categoria_id')->nullable()->constrained('categorias');
            $table->string('numerocuentabancaria', 100)->nullable();
            $table->foreignId('banco_id')->nullable()->constrained('bancos');
            $table->double('precio');
            $table->integer('likes')->nullable();
            $table->json('library')->nullable();            
            $table->decimal('canon', 10, 2)->nullable();
            $table->decimal('administracion', 10, 2)->nullable();
            $table->string('matricula', 100)->nullable();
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
