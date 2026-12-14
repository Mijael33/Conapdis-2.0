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
        Schema::create('gf_psychological_evaluations', function (Blueprint $table) {
            $table->id();
            $table->date('evaluation_date')->comment('Fecha');
            $table->string('ci_number')->comment('Número de Cédula');
            $table->string('performed_by')->comment('Realizado Por:');
            $table->text('situation_description')->comment('Descripción de la situación');
            $table->boolean('is_pregnant')->comment('Actualmente está embarazada: Sí/No');
            $table->integer('gestation_weeks')->nullable()->comment('Semanas de gestación');
            $table->integer('number_of_births')->nullable()->comment('N. de Partos');
            $table->boolean('has_disability')->comment('Presenta Discapacidad (Sí/No)');
            $table->text('behavioral_history')->comment('Antecedentes de la conducta');
            $table->text('physical_health')->comment('Enfermedades y/o salud física');
            $table->text('psychomotor_development')->comment('Desarrollo psicomotor');
            $table->boolean('sphincter_control')->comment('Control de esfínteres (Sí/No)');
            $table->text('self_care_behavior')->comment('Conducta de autocuidado');
            $table->text('sleep')->comment('Sueño');
            $table->text('nutrition')->comment('Alimentación');
            $table->text('sexual_area')->comment('Área sexual');
            $table->text('family_area')->comment('Área familiar');
            $table->text('school_area')->comment('Área escolar');
            $table->text('recreational_area')->comment('Área recreativa');
            $table->text('social_area')->comment('Área social');
            $table->text('emotional_behavior')->comment('Conducta emocional');
            $table->text('skills_and_abilities')->comment('Habilidades y destrezas');
            $table->text('observations_and_recommendations')->comment('Observaciones y recomendaciones');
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
        Schema::dropIfExists('gf_psychological_evaluations');
    }
};


