<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                if (!Schema::hasColumn('fos_user', 'initials')) {
                    $table->string('initials', 10)->nullable()->after('last_name');
                }
                if (Schema::hasColumn('fos_user', 'unidad_registro_id')) {
                    $table->unsignedBigInteger('unidad_registro_id')->nullable()->after('parishe_id');
                    if (Schema::hasTable('unidad_registros')) {
                        $table->foreign('unidad_registro_id')->references('id')->on('unidad_registros')->nullOnDelete();
                    }
                }
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                if (Schema::hasColumn('fos_user', 'unidad_registro_id')) {
                    $table->dropForeign(['unidad_registro_id']);
                    $table->dropColumn('unidad_registro_id');
                }
                if (Schema::hasColumn('fos_user', 'initials')) {
                    $table->dropColumn('initials');
                }
            });
        }
    }
};
