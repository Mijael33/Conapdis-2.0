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
        Schema::create('ong_responsible', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ong_id');
            $table->foreign('ong_id')->references('id')->on('ong');
            $table->string('full_name')->nullable();
            $table->string('identity_card')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_1')->nullable();
            $table->string('phone_2')->nullable();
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
        Schema::dropIfExists('ong_responsible');
    }
};
