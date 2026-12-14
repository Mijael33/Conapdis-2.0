<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrtesisProtesisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('ortesis_protesis')) {
            Schema::create('ortesis_protesis', function (Blueprint $table) {
                $table->id();
                $table->string('company_name');
                $table->enum('tipo', ['fabricante', 'distribuidor', 'proveedor']);
                $table->unsignedBigInteger('tipo_protesis_id')->nullable();
                $table->unsignedBigInteger('tipo_ortesis_id')->nullable();
                $table->foreign('tipo_protesis_id')->references('id')->on('protesis');
                $table->foreign('tipo_ortesis_id')->references('id')->on('ortesis');
                $table->string('otros')->nullable();
                $table->integer('busine_id')->nullable();
                $table->foreign('busine_id')->references('id')->on('empresas');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ortesis_protesis');
    }
}
