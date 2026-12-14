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
        Schema::create('help_ong', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ong_id');
            $table->foreign('ong_id')->references('id')->on('ong');
            $table->unsignedBigInteger('help_id');
            $table->foreign('help_id')->references('id')->on('helps');
            $table->unsignedBigInteger('help_specific_id');
            $table->foreign('help_specific_id')->references('id')->on('help_specifics');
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
        Schema::dropIfExists('help_ong');
    }
};
