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
        Schema::create('ong_beneficiary', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ong_id');
            $table->foreign('ong_id')->references('id')->on('ong');
            $table->string('identity_card')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->unsignedBigInteger('sex_id')->nullable();
            $table->foreign('sex_id')->references('id')->on('sexos');
            $table->string('birthdate')->nullable();
            $table->string('phone_1')->nullable();
            $table->string('phone_2')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('tipo_discapacidad_general_id');
            $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general');
            $table->string('certificate_number')->nullable();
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
        Schema::dropIfExists('ong_beneficiary');
    }
};
