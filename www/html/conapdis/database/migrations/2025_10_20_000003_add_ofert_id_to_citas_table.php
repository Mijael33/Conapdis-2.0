<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('citas') && !Schema::hasColumn('citas', 'ofert_id')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->unsignedBigInteger('ofert_id')->nullable()->after('personas_discapacidad_id');
                $table->index('ofert_id');
                // Si la FK causa problemas por datos existentes, puede comentarse la siguiente línea
                if (Schema::hasTable('oferts')) {
                    $table->foreign('ofert_id')->references('id')->on('oferts')->onDelete('set null');
                }
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('citas') && Schema::hasColumn('citas', 'ofert_id')) {
            Schema::table('citas', function (Blueprint $table) {
                if (Schema::hasTable('oferts')) {
                    try { $table->dropForeign(['ofert_id']); } catch (\Throwable $e) {}
                }
                $table->dropIndex(['ofert_id']);
                $table->dropColumn('ofert_id');
            });
        }
    }
};
