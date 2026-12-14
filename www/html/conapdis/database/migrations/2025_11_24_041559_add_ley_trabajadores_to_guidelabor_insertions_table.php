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
        if (Schema::hasTable('guidelabor_insertions')) {
            Schema::table('guidelabor_insertions', function (Blueprint $table) {
                if (!Schema::hasColumn('guidelabor_insertions', 'ley_trabajadores')) {
                    $table->string('ley_trabajadores')->nullable()->after('supera_num_119');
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
        if (Schema::hasTable('guidelabor_insertions')) {
            Schema::table('guidelabor_insertions', function (Blueprint $table) {
                if (Schema::hasColumn('guidelabor_insertions', 'ley_trabajadores')) {
                    $table->dropColumn('ley_trabajadores');
                }
            });
        }
    }
};
