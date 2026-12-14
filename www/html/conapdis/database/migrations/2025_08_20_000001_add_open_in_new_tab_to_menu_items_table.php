<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('menu_items') && !Schema::hasColumn('menu_items', 'open_in_new_tab')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->boolean('open_in_new_tab')->default(false)->after('url');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('menu_items') && Schema::hasColumn('menu_items', 'open_in_new_tab')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->dropColumn('open_in_new_tab');
            });
        }
    }
};
