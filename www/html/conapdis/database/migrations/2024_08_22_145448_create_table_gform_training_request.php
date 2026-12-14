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
        Schema::create('gform_training_request', function (Blueprint $table) {
            $table->id();
            $table->date('date_request');

            $table->integer('empresa_id');
            $table->foreign('empresa_id')->references('id')->on('empresas');

            $table->unsignedBigInteger('workshop_id');
            $table->foreign('workshop_id')->references('id')->on('gform_workshops');

            $table->string('responsible')->nullable();
            $table->string('phone_number');
            $table->tinyInteger('invited_institutions')->comment('si / no');
            $table->integer('invited_people_number')->nullable()->comment('si la respuesta anterior es si se debe indicar el numero de personas invitadas');

            $table->integer('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados');
            $table->integer('municipio_id');
            $table->foreign('municipio_id')->references('id')->on('municipios');
            $table->integer('parroquia_id');
            $table->foreign('parroquia_id')->references('id')->on('parroquias');

            $table->string('address')->nullable();
            $table->integer('number_of_participants');
            $table->date('proposed_date')->nullable();
            $table->string('zona')->nullable();
            $table->string('start_time');
            $table->string('end_time');
            $table->string('benchmark')->nullable()->comment('punto de referencia');
            $table->string('status');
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
        Schema::dropIfExists('gform_training_request');
    }
};
