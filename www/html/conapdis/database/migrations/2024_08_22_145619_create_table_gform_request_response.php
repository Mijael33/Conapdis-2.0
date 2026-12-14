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
        Schema::create('gform_request_response', function (Blueprint $table) {
            $table->id();
            $table->enum('request_response', ['aceptada', 'negada'])->comment('Respuesta a la Solicitud: Aceptada, Negada');
            $table->date('confirmation_date')->nullable();
            $table->string('place')->nullable();
            $table->string('time')->nullable();
            $table->string('observations')->nullable()->comment('si la solicitud es negada debe escribir la observación del por que se nego .');
            $table->integer('attendance_list_printing')->nullable();
            $table->integer('participation_certificates')->nullable();
            $table->integer('transport')->nullable();
            $table->integer('logistic_support')->nullable();
            $table->integer('hydration')->nullable();
            $table->integer('breakfast')->nullable();
            $table->integer('lunch')->nullable();
            $table->integer('refreshment')->nullable();
            $table->string('first_and_last_name')->nullable();
            $table->string('identity_card_facilitator')->nullable();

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
        Schema::dropIfExists('gform_request_response');
    }
};
