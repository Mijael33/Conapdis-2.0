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
        Schema::create('administrative_providence', function (Blueprint $table) {
            $table->id();
            $table->integer('correlativo')->comment('correlativo de providencia administrativa');
            $table->date('current_date')->comment('fecha de la providencia administrativa');
            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');
            $table->integer('busine_id');
            $table->foreign('busine_id')->references('id')->on('empresas');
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
        Schema::table('administrative_providence', function (Blueprint $table) {
            //
        });
    }
};
