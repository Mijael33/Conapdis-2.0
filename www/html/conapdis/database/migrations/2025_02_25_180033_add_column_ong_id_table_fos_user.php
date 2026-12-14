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
        if (Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                $table->unsignedBigInteger('ong_id')->nullable();
                $table->foreign('ong_id')->references('id')->on('ong');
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
        if (Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                //
            });
        }
    }
};
