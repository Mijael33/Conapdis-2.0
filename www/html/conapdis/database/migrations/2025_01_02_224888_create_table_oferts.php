<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('oferts')) {
            Schema::create('oferts', function (Blueprint $table) {
                $table->id();
                $table->integer('empresa_id');
                $table->foreign('empresa_id')->references('id')->on('empresas');
                $table->string('fecha');
                $table->unsignedBigInteger('ofert_position_id');
                $table->foreign('ofert_position_id')->references('id')->on('oferts_positions');
                $table->string('description');
                $table->string('requirements');
                $table->string('benefits');
                $table->integer('quantity');
                $table->unsignedBigInteger('ofert_profession_id');
                $table->foreign('ofert_profession_id')->references('id')->on('oferts_profession');
                $table->integer('experience');
                $table->string('status');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

   
    public function down()
    {
        Schema::dropIfExists('oferts');
    }
    
};
