<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('sanctioning_tickets')) {
            Schema::table('sanctioning_tickets', function (Blueprint $table) {
                if (!Schema::hasColumn('sanctioning_tickets', 'total_fine_amount')) {
                    $table->decimal('total_fine_amount', 12, 2)->nullable()->after('art_54');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sanctioning_tickets')) {
            Schema::table('sanctioning_tickets', function (Blueprint $table) {
                $table->dropColumn('total_fine_amount');
            });
        }
    }
};
