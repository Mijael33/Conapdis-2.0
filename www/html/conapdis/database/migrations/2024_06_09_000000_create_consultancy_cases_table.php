<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultancyCasesTable extends Migration
{
    public function up()
    {
        Schema::create('consultancy_cases', function (Blueprint $table) {
            $table->id();
            $table->integer('busine_id');
            $table->unsignedBigInteger('guide_inspection_id');
            $table->integer('user_id');
            $table->string('status')->default('pendiente');
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->foreign('busine_id')->references('id')->on('empresas');
            $table->foreign('guide_inspection_id')->references('id')->on('guide_inspections');
            $table->foreign('user_id')->references('id')->on('fos_user');
        });
    }

    public function down()
    {
        Schema::dropIfExists('consultancy_cases');
    }
}
