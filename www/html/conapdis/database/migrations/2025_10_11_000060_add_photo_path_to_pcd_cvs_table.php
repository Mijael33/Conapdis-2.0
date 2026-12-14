<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('pcd_cvs')) {
            Schema::table('pcd_cvs', function (Blueprint $table) {
                if (!Schema::hasColumn('pcd_cvs', 'photo_path')) {
                    $table->string('photo_path')->nullable()->after('skills_summary');
                }
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pcd_cvs')) {
            Schema::table('pcd_cvs', function (Blueprint $table) {
                if (Schema::hasColumn('pcd_cvs', 'photo_path')) {
                    $table->dropColumn('photo_path');
                }
            });
        }
    }
};
