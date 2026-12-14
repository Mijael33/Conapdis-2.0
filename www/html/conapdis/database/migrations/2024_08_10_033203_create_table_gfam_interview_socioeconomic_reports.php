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
        Schema::create('gf_socioeconomics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gf_interview_id');
            $table->foreign('gf_interview_id')->references('id')->on('gf_interviews');

            $table->unsignedBigInteger('gfam_pcd_advice_id');
            $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');

            $table->tinyInteger('is_required_socioeconomic_report')->comment('valida si requiere informe socioeconomico');
            $table->date('evaluation_date')->nullable()->comment('fecha de la evaluacion');
            $table->string('reason_referral')->nullable()->comment('motivo de la remision');
            $table->longText('socio_family_area')->nullable()->comment('describir area socio familiar');
            $table->longText('socio_medical_area')->nullable()->comment('describir area medico social');
            $table->longText('socio_economic_area')->nullable()->comment('describir area socio economica');
            $table->longText('socio_physical_environmental')->nullable()->comment('describir area socio economica');
            $table->string('total_income')->nullable()->comment('Total Ingresos');
            $table->string('total_expense')->nullable()->comment('Total Egresos');
            
            $table->longText('conclusion')->nullable()->comment('conclusion');
            $table->longText('recommendations')->nullable()->comment('recomendaciones');
            
            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gf_balances', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('gf_socioeconomic_id');
            $table->foreign('gf_socioeconomic_id')->references('id')->on('gf_socioeconomics');

            $table->string('description')->nullable()->comment('describir ingresos mensuales');
            $table->enum('type_balance', ['income','expense'])->comment('describir egresos mensuales');
            $table->double('monthly')->nullable()->comment('monto de ingreso o egresos');
           
            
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
        Schema::dropIfExists('gf_socioeconomics');
        Schema::dropIfExists('gf_balances');
    }
};
