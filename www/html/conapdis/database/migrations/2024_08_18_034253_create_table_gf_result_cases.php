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
        Schema::create('gf_result_cases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gf_interview_id');
            $table->foreign('gf_interview_id')->references('id')->on('gf_interviews');

            $table->unsignedBigInteger('gfam_pcd_advice_id');
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');
            
            $table->tinyInteger('is_required_team_discussion')->comment('valida si requiere discusion por el equipo interdisciplinario');
            $table->string('motive_interdisciplinario')->nullable()->comment('se llena cuando marcan que no requieren discusion interdisciplinaria');
            $table->string('conclusion')->nullable();
            
            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');
            
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gf_specialist_cases', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('gf_result_case_id');
            $table->foreign('gf_result_case_id')->references('id')->on('gf_result_cases');

            $table->tinyInteger('is_attention')->comment('valida si requiere discusion por el equipo interdisciplinario');
            $table->date('date')->nullable();
            
            $table->integer('assigned_to_user_id');
            $table->foreign('assigned_to_user_id')->references('id')->on('fos_user');
            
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
        Schema::dropIfExists('gf_result_cases');
    }
};
