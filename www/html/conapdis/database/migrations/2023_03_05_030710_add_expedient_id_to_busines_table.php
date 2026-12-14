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
        Schema::table('busines', function (Blueprint $table) {
            $table->unsignedBigInteger('expedient_id')->nullable();
            $table->foreign('expedient_id', 'expedient_fk_8093162')->references('id')->on('expedients');
        });

        Schema::table('expedients', function (Blueprint $table) {
           // $table->dropForeign('busine_fk_8093162');
            //$table->dropColumn('busine_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('busines', function (Blueprint $table) {
            //
        });
    }
};
