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
        Schema::create('guide_observations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('guide_inspection_id')->nullable();
            $table->foreign('guide_inspection_id', 'guide_inspection_fk_8090400')->references('id')->on('guide_inspections');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id', 'user_fk_8090400')->references('id')->on('users');
            $table->date('date_observation')->nullable();
            $table->text('observation')->nullable();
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
        Schema::dropIfExists('guide_observations');
    }
};
