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
        if (Schema::hasTable('ong')) {
            Schema::table('ong', function (Blueprint $table) {
                $table->integer('type_rif_id')->after('id');
                $table->string('rif', 15)->after('type_rif_id');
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
        if (Schema::hasTable('ong')) {
            Schema::table('ong', function (Blueprint $table) {
                //
            });
        }
    }
};
