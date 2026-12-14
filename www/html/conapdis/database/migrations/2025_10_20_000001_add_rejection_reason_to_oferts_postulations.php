<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('oferts_postulations') && !Schema::hasColumn('oferts_postulations', 'rejection_reason')) {
            Schema::table('oferts_postulations', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('oferts_postulations') && Schema::hasColumn('oferts_postulations', 'rejection_reason')) {
            Schema::table('oferts_postulations', function (Blueprint $table) {
                $table->dropColumn('rejection_reason');
            });
        }
    }
};
