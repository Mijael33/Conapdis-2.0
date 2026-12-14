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
        Schema::create('gf_occupational_therapies', function (Blueprint $table) {
            $table->id();
            $table->date('evaluation_date')->comment('Fecha');
            $table->string('ci_number')->comment('Número de Cédula');

            // Área de ocupación
            $table->text('activities_of_daily_living')->comment('Actividades de la vida diaria (Baño, vestido, alimentación)');
            $table->text('instrumental_activities_of_daily_living')->comment('Actividades Instrumentales de la vida diaria (cuidados de otros, manejo de dinero, limpieza del hogar, movilidad, mantenimiento de la salud)');
            $table->text('rest_and_sleep')->comment('Descanso y sueño');
            $table->text('education')->comment('Educación');
            $table->text('work')->comment('Trabajo');
            $table->text('play')->comment('Juegos');
            $table->text('leisure')->comment('Ocio');
            $table->text('social_participation')->comment('Participación Social');

            // Componentes del desempeño
            $table->text('motor_skills')->comment('Motor');
            $table->text('sensory_perceptual_skills')->comment('Sensorial perceptivo');
            $table->text('emotional_regulation')->comment('Regulación Emocional');
            $table->text('cognitive_skills')->comment('Cognitivo');
            $table->text('communicative_and_social_skills')->comment('Comunicativo y Sociales');

            // Otros campos
            $table->text('interests')->comment('Intereses');
            $table->text('general_observations')->comment('Observaciones Generales');
            $table->text('conclusions_and_recommendations')->comment('Conclusiones y recomendaciones');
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
        Schema::dropIfExists('gf_occupational_therapies');
    }
};


