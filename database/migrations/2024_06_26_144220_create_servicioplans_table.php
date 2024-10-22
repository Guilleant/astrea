<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('servicioplans', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->integer('dias')->default(15);
            $table->double('valor')->default(0.0);
            $table->enum('fijo', ['Si', 'No'])->default('Si');
            $table->enum('paginaprincipal', ['Si', 'No'])->default('Si');
            $table->foreignId('plan_id')->nullable()->constrained('plans');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicioplans');
    }
};
