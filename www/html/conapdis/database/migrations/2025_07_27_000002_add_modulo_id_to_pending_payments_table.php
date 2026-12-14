<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModuloIdToPendingPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('pending_payments')) {
            Schema::table('pending_payments', function (Blueprint $table) {
                $table->unsignedBigInteger('module_id')->nullable()->after('busine_id');
                $table->foreign('module_id')->references('id')->on('modulos')->onDelete('set null');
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
        if (!Schema::hasTable('pending_payments')) {
            Schema::table('pending_payments', function (Blueprint $table) {
                $table->dropColumn('modulo_id');
            });
        }
    }
}
