<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('reports')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->boolean('is_sql')->default(false)->after('is_active');
                $table->longText('custom_sql')->nullable()->after('is_sql');
                $table->json('sql_parameters')->nullable()->after('custom_sql');
                $table->text('sql_description')->nullable()->after('sql_parameters');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('reports')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropColumn(['is_sql', 'custom_sql', 'sql_parameters', 'sql_description']);
            });
        }
    }
};
