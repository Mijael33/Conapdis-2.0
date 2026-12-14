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
        if (!Schema::hasTable('gf_specialist_cases')) {
            Schema::table('gf_specialist_cases', function (Blueprint $table) {
                $table->unsignedBigInteger('gfam_pcd_advice_id')->after('gf_result_case_id')->nullable();
                $table->foreign('gfam_pcd_advice_id')->references('id')->on('gfam_pcd_advices');
                $table->string('specialist')->nullable()->after('hour_specialist');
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
        if (!Schema::hasTable('gf_specialist_cases')) {
            Schema::table('gf_specialist_cases', function (Blueprint $table) {
                $table->dropForeign(['gfam_pcd_advice_id']);
                $table->dropColumn('gfam_pcd_advice_id');
            });
        }
    }
};
