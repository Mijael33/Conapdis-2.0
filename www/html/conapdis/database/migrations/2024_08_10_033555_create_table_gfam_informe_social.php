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
        Schema::create('gf_social_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gf_interview_id');
            $table->foreign('gf_interview_id')->references('id')->on('gf_interviews');

            $table->unsignedBigInteger('gfam_pcd_advice_id');
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');
            
            $table->tinyInteger('is_required_social_report')->comment('valida si requiere un informe social');
            $table->string('dimensions_salud')->nullable();
            $table->string('dimensions_educativa')->nullable();
             $table->string('dimensions_familiar')->nullable();
            $table->string('dimensions_habitacional')->nullable();
            $table->string('dimensions_economica')->nullable();
            $table->string('recommendations')->nullable();

            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');
            
            $table->timestamps();
            $table->softDeletes();
        });


        Schema::create('gf_social_report_family_groups', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('gf_social_report_id');
            $table->foreign('gf_social_report_id')->references('id')->on('gf_social_reports');

            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age');
            $table->unsignedBigInteger('sexo_id');
            $table->foreign('sexo_id')->references('id')->on('sexos');
            $table->string('relationship');
            
            $table->unsignedBigInteger('tipo_discapacidad_id');
            $table->foreign('tipo_discapacidad_id')->references('id')->on('tipos_discapacidad_general');

            $table->string('occupation');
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
        Schema::dropIfExists('gf_social_reports');
        Schema::dropIfExists('gf_social_report_family_groups');
    }
};
