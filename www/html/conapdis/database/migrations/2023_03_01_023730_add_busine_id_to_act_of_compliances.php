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
        Schema::table('act_of_compliances', function (Blueprint $table) {
            $table->unsignedBigInteger('busine_id')->nullable();
            $table->foreign('busine_id', 'busine_fk_901470365842103214')->references('id')->on('busines');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('act_of_compliances', function (Blueprint $table) {
            //
        });
    }
};
