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
        Schema::create('gf_speech_therapy_evaluations', function (Blueprint $table) {
            $table->id();
            $table->text('identification_data')->comment('Datos de Identificación (E.I)');

            // Presenta
            $table->boolean('articulation_disorders')->comment('Fallas articulatorias: Sí/No');
            $table->text('articulation_disorders_details')->nullable()->comment('Especifique:');
            $table->boolean('language_development_delay')->comment('Retardo en el desarrollo del lenguaje: Sí/No');
            $table->text('language_development_delay_details')->nullable()->comment('Especifique:');
            $table->boolean('language_disorders')->comment('Alteraciones del lenguaje: Sí/No');
            $table->text('language_disorders_details')->nullable()->comment('Especifique:');
            $table->boolean('requires_exam')->comment('Requiere algún examen: Sí/No');
            $table->text('required_exam_details')->nullable()->comment('Especifique:');

            // Evaluación
            $table->text('evaluation_instrument')->comment('Instrumento de Evaluación Utilizado');
            $table->text('results')->comment('Resultados Obtenidos');
            $table->text('conclusion')->comment('Conclusión');
            $table->foreign('gf_action_plan_id')->references('id')->on('gf_action_plans')->onDelete('cascade');
            $table->bigInteger('gf_action_plan_id')->unsigned()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gf_speech_therapy_evaluations');
    }
};
