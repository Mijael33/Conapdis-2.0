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
        Schema::create('gf_medicals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gf_interview_id');
            $table->foreign('gf_interview_id')->references('id')->on('gf_interviews');

            $table->unsignedBigInteger('gfam_pcd_advice_id');
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');

            $table->string('medical_diagnosis')->nullable()->comment('diagnostico medico');
            $table->string('receive_medical_treatment')->nullable()->comment('Recibe tratamiento médico');
            $table->string('medical_treatment')->nullable()->comment('tratamiento médico que recibe');
            $table->string('receive_rehabilitation')->nullable()->comment('recibe rehabilitación');
            $table->string('place_rehabilitation')->nullable()->comment('lugar donde recibe la rehabilitacion');
            $table->tinyInteger('has_pcd_certificate')->nullable()->comment('posee certificado de PCD');
            $table->string('certificate_number')->nullable();

            $table->unsignedBigInteger('grado_discapacidad_id');
            $table->foreign('grado_discapacidad_id')->references('id')->on('grados_discapacidades');
            
            $table->unsignedBigInteger('tipo_discapacidad_general_id');
            $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general');
            
            $table->string('background_situation')->nullable()->comment('Antecedentes de la situación ');
            
            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');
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
        Schema::dropIfExists('gf_medicals');
    }
};
