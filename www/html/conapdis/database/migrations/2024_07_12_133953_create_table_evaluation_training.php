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
        Schema::create('evaluation_training', function (Blueprint $table) {
            $table->id();
            $table->integer('formacion_id')->nullable();
            $table->integer('answers_precision')->nullable();
            $table->integer('content_development')->nullable();
            $table->integer('general_guindance')->nullable();
            $table->integer('general_organization')->nullable();
            $table->integer('management_resources')->nullable();
            $table->integer('motivation_group')->nullable();
            $table->integer('physical_environment')->nullable();
            $table->integer('precision_instruction')->nullable();
            $table->integer('presentation_objetive')->nullable();
            $table->integer('punctuality_attendance')->nullable();
            $table->integer('time_Activities')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('evaluation_training');
    }
};
