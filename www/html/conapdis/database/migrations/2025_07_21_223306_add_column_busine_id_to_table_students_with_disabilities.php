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
        if (Schema::hasTable('students_with_disabilities')) {
            Schema::table('students_with_disabilities', function (Blueprint $table) {
                $table->integer('busine_id')->nullable();
                $table->foreign('busine_id')->references('id')->on('empresas');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('students_with_disabilities')) {
            Schema::table('students_with_disabilities', function (Blueprint $table) {
                //
            });
        }
    }
};
