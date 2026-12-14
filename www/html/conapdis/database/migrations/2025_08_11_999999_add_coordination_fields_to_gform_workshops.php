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
        if (!Schema::hasTable('gform_workshops')) {
            Schema::table('gform_workshops', function (Blueprint $table) {
                $table->unsignedBigInteger('coordination_module_id')->nullable()->after('id');
                $table->unsignedBigInteger('coordination_workshop_id')->nullable()->after('coordination_module_id');
                $table->foreign('coordination_module_id')->references('id')->on('coordination_modules');
                $table->foreign('coordination_workshop_id')->references('id')->on('coordination_workshops');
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
        if (!Schema::hasTable('gform_workshops')) {
            Schema::table('gform_workshops', function (Blueprint $table) {
                // Si agregaste las foreign keys, elimina primero las restricciones:
                $table->dropForeign(['coordination_module_id']);
                $table->dropForeign(['coordination_workshop_id']);
                $table->dropColumn(['coordination_module_id', 'coordination_workshop_id']);
            });
        }
    }
};
