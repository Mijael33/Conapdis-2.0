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
        if (Schema::hasTable('gform_training_request')) {
            Schema::table('gform_training_request', function (Blueprint $table) {
                $table->string('name_institution')->nullable()->after('invited_institutions');
                //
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
        if (Schema::hasTable('gform_training_request')) {
            Schema::table('gform_training_request', function (Blueprint $table) {
                //
            });
        }
    }
};
