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
        if (!Schema::hasTable('guide_inspections')) {
            Schema::table('guide_inspections', function (Blueprint $table) {
                $table->string('prefix_admin')->after('phone_admin')->nullable();      // Adding prefix_admin column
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
        if (!Schema::hasTable('guide_inspections')) {
            Schema::table('guide_inspections', function (Blueprint $table) {
                $table->dropColumn('prefix_admin'); // Dropping prefix_admin column
            });
        }
    }
};
