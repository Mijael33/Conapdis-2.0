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
        Schema::table('inspection_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('expedient_id')->nullable();
            $table->foreign('expedient_id', 'expedient_fk_99663300147521')->references('id')->on('expedients');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inspection_requests', function (Blueprint $table) {
            //
        });
    }
};
