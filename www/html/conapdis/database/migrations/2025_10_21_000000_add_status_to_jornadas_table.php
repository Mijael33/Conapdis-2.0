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
        if (!Schema::hasTable('jornadas')) {
            Schema::table('jornadas', function (Blueprint $table) {
                // tinyInteger is suitable for small status codes (1,2...)
                // default 1 means 'active' or 'aprobado' depending on app logic
                $table->tinyInteger('status')->default(1)->after('id')->comment('Status de la jornada: 1=activo, 2=inactivo' );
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
        if (Schema::hasTable('jornadas') && Schema::hasColumn('jornadas', 'status')) {
            Schema::table('jornadas', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
