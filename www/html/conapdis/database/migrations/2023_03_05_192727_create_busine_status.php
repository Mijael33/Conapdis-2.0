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
        Schema::create('busine_status', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('busine_status_processes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('busine_status_id')->nullable();
            $table->foreign('busine_status_id', 'busine_status_fk_620019634785')->references('id')->on('busine_status');
            $table->unsignedBigInteger('busine_id')->nullable();
            $table->foreign('busine_id', 'busine_fk_93047364162')->references('id')->on('busines');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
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
        Schema::dropIfExists('busine_status');
        Schema::dropIfExists('busine_status_processes');
    }
};
