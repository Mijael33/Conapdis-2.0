<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsTemporalClosureToGuideInspectionsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('empresas')) {
            Schema::table('empresas', function (Blueprint $table) {
                $table->boolean('is_temporal_closure')->default(false)->nullable();
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('empresas')) {
            Schema::table('empresas', function (Blueprint $table) {
                $table->dropColumn('is_temporal_closure');
            });
        }
    }
}
