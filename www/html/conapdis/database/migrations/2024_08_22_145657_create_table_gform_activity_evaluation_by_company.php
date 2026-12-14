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
        Schema::create('gform_evaluation_companies', function (Blueprint $table) {
            $table->id();
            $table->date('evaluation_date')->nullable();
            $table->string('denomination_of_discussion')->nullable();
            $table->string('discussion_topic')->nullable()
            ;
            $table->integer('punctuality_and_attendance')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('presentation_objectives')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('precision_and_clarity')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('content_development')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('resource_utilization')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('precision_in_responses')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('group_motivation')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('uptime_intended')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('organization_activity')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('physical_environment')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');
            $table->integer('general_orientations')->nullable()->comment('Deficiente = 1; Regular = 2; Bueno = 3; Muy Bueno = 4; Excelente = 5');

            $table->string('observations')->nullable();
            
            $table->unsignedBigInteger('gform_training_request_id');
            $table->foreign('gform_training_request_id')->references('id')->on('gform_training_request');
            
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
        Schema::dropIfExists('gform_activity_evaluation_by_company');
    }
};
