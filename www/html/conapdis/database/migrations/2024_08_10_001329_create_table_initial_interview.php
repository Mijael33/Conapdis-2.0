<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /* DB::statement('ALTER TABLE fos_user
            CHANGE COLUMN id id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT FIRST'); */

        Schema::create('gf_interviews', function (Blueprint $table) {
            $table->id();           
            $table->unsignedBigInteger('gfam_pcd_advice_id')->nullable();
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');

            $table->tinyInteger('mom_is_caregiver')->comment('para saber si madre es cuidadora de PCD');
            $table->string('mom_names')->nullable();
            $table->date('mom_birthdate')->nullable();
            $table->string('mom_identity_card')->nullable();
            $table->unsignedBigInteger('mom_sexo_id')->nullable();
            $table->foreign('mom_sexo_id')->references('id')->on('sexos');
            $table->tinyInteger('have_discapacidad_mom')->comment('');
            $table->unsignedBigInteger('mom_discapacidad_id')->nullable();
            $table->foreign('mom_discapacidad_id')->references('id')->on('tipos_discapacidad_general');
            $table->unsignedBigInteger('mom_grade_discapacidad_id')->nullable();
            $table->foreign('mom_grade_discapacidad_id')->references('id')->on('grados_discapacidades');

            $table->tinyInteger('dad_is_caregiver')->comment('para saber si madre es cuidadora de PCD');
            $table->string('dad_names')->nullable();
            $table->date('dad_birthdate')->nullable();
            $table->string('dad_identity_card')->nullable();
            $table->unsignedBigInteger('dad_sexo_id')->nullable();
            $table->foreign('dad_sexo_id')->references('id')->on('sexos');
            $table->tinyInteger('have_discapacidad_dad')->comment('');
            $table->unsignedBigInteger('dad_discapacidad_id')->nullable();
            $table->foreign('dad_discapacidad_id')->references('id')->on('tipos_discapacidad_general');
            $table->unsignedBigInteger('dad_grade_discapacidad_id')->nullable();
            $table->foreign('dad_grade_discapacidad_id')->references('id')->on('grados_discapacidades');
            //DAtos del cuidador
            $table->string('caregiver_names')->nullable();
            $table->date('caregiver_birthdate')->nullable();
            $table->string('caregiver_identity_card')->nullable();
            $table->unsignedBigInteger('caregiver_sexo_id')->nullable();
            $table->foreign('caregiver_sexo_id')->references('id')->on('sexos');
            $table->tinyInteger('have_discapacidad_caregiver')->comment('saber si el cuidador tiene tambien discapacidad');
            $table->unsignedBigInteger('caregiver_discapacidad_id')->nullable();
            $table->foreign('caregiver_discapacidad_id')->references('id')->on('tipos_discapacidad_general');
            $table->unsignedBigInteger('caregiver_grade_discapacidad_id')->nullable();
            $table->foreign('caregiver_grade_discapacidad_id')->references('id')->on('grados_discapacidades');
            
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
        Schema::dropIfExists('gf_interviews');
    }
};
