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
        if (!Schema::hasTable('empresas')) {
            Schema::table('empresas', function (Blueprint $table) {
                $table->timestamp('fecha_activacion')->nullable();
                $table->timestamp('fecha_cese')->nullable();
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
        if (!Schema::hasTable('empresas')) {
            Schema::table('empresas', function (Blueprint $table) {
                $table->dropColumn(['fecha_activacion', 'fecha_cese']);
            });
        }
    }
};
