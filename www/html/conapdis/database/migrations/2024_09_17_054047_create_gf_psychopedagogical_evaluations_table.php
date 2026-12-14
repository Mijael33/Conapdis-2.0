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
        Schema::create('gf_psychopedagogical_evaluations', function (Blueprint $table) {
            $table->id();
            $table->date('evaluation_date')->comment('Fecha');
            $table->string('educational_level')->comment('Grado de instrucción');
            $table->string('occupation')->comment('Oficio');
            $table->boolean('is_studying')->comment('Estudia (Sí/No)');
            $table->string('educational_center')->nullable()->comment('Nombre del centro educativo');
            $table->string('location')->nullable()->comment('Ubicación');

            // Áreas de evaluación
            $table->text('psychomotor_area')->comment('Área psicomotora');
            $table->text('intellectual_area')->comment('Área intelectual');
            $table->text('academic_area')->comment('Área académica');
            $table->text('reading')->comment('Lectura');
            $table->text('writing')->comment('Escritura');
            $table->text('calculation')->comment('Cálculo');
            $table->text('language_area')->comment('Área del lenguaje');
            $table->text('emotional_social_area')->comment('Área emocional-social');
            $table->text('observations')->comment('Observaciones');

            // Conclusiones y recomendaciones
            $table->text('conclusions_and_recommendations')->comment('Conclusiones y recomendaciones');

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
        Schema::dropIfExists('gf_psychopedagogical_evaluations');
    }
};

