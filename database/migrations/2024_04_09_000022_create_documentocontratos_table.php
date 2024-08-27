<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocumentocontratosTable extends Migration
{
    /**
     * Schema table name to migrate
     * @var string
     */
    public $tableName = 'documentocontratos';

    /**
     * Run the migrations.
     * @table documentocontratos
     *
     * @return void
     */
    public function up()
    {
        Schema::create($this->tableName, function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->foreignId('contrato_id')->nullable()->constrained('contratos');
            $table->foreignId('documento_id')->nullable()->constrained('documentos');
            // $table->foreignId('documentogrupo_id')->nullable()->constrained('documentogrupos');
            // $table->text('rutadocumento')->nullable();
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
