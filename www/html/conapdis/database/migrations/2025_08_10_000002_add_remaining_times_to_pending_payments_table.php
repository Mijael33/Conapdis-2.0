<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRemainingTimesToPendingPaymentsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('pending_payments')) {
            Schema::table('pending_payments', function (Blueprint $table) {
                if (!Schema::hasColumn('pending_payments', 'remaining_times')) {
                    $table->integer('remaining_times')->default(0)->after('amount');
                }
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('pending_payments')) {
            Schema::table('pending_payments', function (Blueprint $table) {
                if (Schema::hasColumn('pending_payments', 'remaining_times')) {
                    $table->dropColumn('remaining_times');
                }
            });
        }
    }
}
