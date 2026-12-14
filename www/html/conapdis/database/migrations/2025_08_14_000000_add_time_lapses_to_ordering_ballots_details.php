<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimeLapsesToOrderingBallotsDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('ordering_ballots')) {
            Schema::table('ordering_ballots', function (Blueprint $table) {
                if (!Schema::hasColumn('ordering_ballots', 'time_lapses')) {
                    $table->integer('time_lapses')->nullable();
                }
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
        if (!Schema::hasTable('ordering_ballots')) {
            Schema::table('ordering_ballots', function (Blueprint $table) {
                if (Schema::hasColumn('ordering_ballots', 'time_lapses')) {
                    $table->dropColumn('time_lapses');
                }
            });
        }
    }
}
