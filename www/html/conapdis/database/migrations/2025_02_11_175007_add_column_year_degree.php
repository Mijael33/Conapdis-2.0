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
        if (Schema::hasTable('gs_interpreter_educationals')) {
            Schema::table('gs_interpreter_educationals', function (Blueprint $table) {
                $table->string('year_degree')->nullable()->after('degree_obtained');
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
        if (Schema::hasTable('gs_interpreter_educationals')) {
            Schema::table('gs_interpreter_educationals', function (Blueprint $table) {
                //
            });
        }
    }
};
