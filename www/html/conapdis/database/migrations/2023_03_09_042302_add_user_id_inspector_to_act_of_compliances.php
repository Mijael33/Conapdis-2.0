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
            $table->unsignedBigInteger('user_id_inspector')->nullable();
            $table->foreign('user_id_inspector', 'user_id_inspector_fk_103395571')->references('id')->on('users');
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
            Schema::dropIfExists('user_id_inspector');
        });
    }
};
