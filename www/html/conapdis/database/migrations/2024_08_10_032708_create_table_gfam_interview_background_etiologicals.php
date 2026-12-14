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
        Schema::create('gf_etiologicals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('gf_interview_id');
            $table->foreign('gf_interview_id')->references('id')->on('gf_interviews');
            
            $table->unsignedBigInteger('gfam_pcd_advice_id');
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');

            $table->string('review_reporrts')->nullable()->comment('revision de reportes');
            $table->date('date')->nullable()->comment('fecha');
            $table->string('specialist')->nullable()->comment('especialista');
            $table->string('institution')->nullable()->comment('institucion');
            $table->string('place')->nullable()->comment('lugar');
            $table->longText('conclusion')->nullable()->comment('conclusion');
            $table->longText('recommendations')->nullable()->comment('recomendaciones');
            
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
        Schema::dropIfExists('gfam_interview_etiologicals');
    }
};
