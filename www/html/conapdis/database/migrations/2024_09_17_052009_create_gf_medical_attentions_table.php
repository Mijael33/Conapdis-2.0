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
        Schema::create('gf_medical_attentions', function (Blueprint $table) {
            $table->id(); 
            $table->string('file_number')->comment('Número de Expediente');
            $table->string('referred_by')->comment('Referido por:');
            $table->boolean('has_diagnosis')->comment('Diagnóstico: Sí/No');
            $table->text('diagnosis')->nullable()->comment('Descripción del diagnóstico');
            $table->text('reason_for_consultation')->comment('Motivo de la consulta');
            $table->boolean('medical_treatment')->comment('Actualmente con tratamiento médico? Sí/No');
            $table->foreign('gf_action_plan_id')->references('id')->on('gf_action_plans')->onDelete('cascade');
            $table->bigInteger('gf_action_plan_id')->unsigned()->nullable();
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
        Schema::dropIfExists('medical_attentions');
    }
};


