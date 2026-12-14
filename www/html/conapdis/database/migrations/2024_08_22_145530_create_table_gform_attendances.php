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
        Schema::create('gform_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gform_training_request_id');
            $table->foreign('gform_training_request_id')->references('id')->on('gform_training_request');

            $table->integer('identity_card');
            $table->string('first_name')->nullable();
            $table->string('last_name');

            $table->unsignedBigInteger('sex_id');
            $table->foreign('sex_id')->references('id')->on('sexos');

            $table->integer('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados');

            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();

            $table->unsignedBigInteger('tipo_discapacidad_id');
            $table->foreign('tipo_discapacidad_id')->references('id')->on('tipos_discapacidades');

            $table->unsignedBigInteger('grado_discapacidad_id');
            $table->foreign('grado_discapacidad_id')->references('id')->on('grados_discapacidades');

            $table->unsignedBigInteger('workshop_id');
            $table->foreign('workshop_id')->references('id')->on('gform_workshops');

            $table->integer('certificate_number')->nullable();
            $table->string('geographic_location')->nullable();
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
        Schema::dropIfExists('gform_attendances');
    }
};
