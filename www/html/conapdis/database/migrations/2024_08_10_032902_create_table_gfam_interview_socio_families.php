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
        Schema::create('gf_socio_families', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('gf_interview_id');
            $table->foreign('gf_interview_id')->references('id')->on('gf_interviews');
            
            $table->unsignedBigInteger('gfam_pcd_advice_id');
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');


            $table->string('important_aspects')->nullable()->comment('aspectos importantes a resaltar en relaciones familiares');
            
            $table->tinyInteger('is_required_institution')->comment('valida si el pcd requiere ser enviado a otras instituciones');
            $table->tinyInteger('is_required_intimate_family')->comment('valida si requiere visita al medio intimo familiar');
            $table->string('motive')->nullable();
            $table->date('visit_date')->nullable()->comment('fecha de la visita');
            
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
        Schema::dropIfExists('gf_socio_families');
    }
};
