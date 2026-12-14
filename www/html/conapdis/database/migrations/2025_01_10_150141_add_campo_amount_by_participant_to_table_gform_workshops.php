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
        if (Schema::hasTable('gform_workshops')) {
            Schema::table('gform_workshops', function (Blueprint $table) {
                $table->float('amount_by_participant')->after('format')->comment('monto por taller');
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
        if (Schema::hasTable('gform_workshops')) {
            Schema::table('gform_workshops', function (Blueprint $table) {
                //
            });
        }
    }
};
