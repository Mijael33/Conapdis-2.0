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
        Schema::create('gform_formation_requirement', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gform_training_request_id');
            $table->foreign('gform_training_request_id')->references('id')->on('gform_training_request');
            $table->unsignedBigInteger('gform_requirement_id');
            $table->foreign('gform_requirement_id')->references('id')->on('gform_training_requirements');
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
        Schema::dropIfExists('gform_formation_requirement');
    }
};
