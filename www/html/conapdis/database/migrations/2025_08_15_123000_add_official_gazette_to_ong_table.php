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
        if (!Schema::hasTable('ong')) {
            Schema::table('ong', function (Blueprint $table) {
                // Agrega la columna official_gazette como string nullable si no existe
                if (!Schema::hasColumn('ong', 'official_gazette')) {
                    $table->string('official_gazette')->nullable()->after('name');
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
        if (!Schema::hasTable('ong')) {
            Schema::table('ong', function (Blueprint $table) {
                $table->dropColumn('official_gazette');
            });
        }
    }
};
