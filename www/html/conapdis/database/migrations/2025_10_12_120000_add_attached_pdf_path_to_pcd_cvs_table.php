<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pcd_cvs') && !Schema::hasColumn('pcd_cvs', 'attached_pdf_path')) {
            Schema::table('pcd_cvs', function (Blueprint $table) {
                $table->string('attached_pdf_path')->nullable()->after('photo_path');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pcd_cvs') && Schema::hasColumn('pcd_cvs', 'attached_pdf_path')) {
            Schema::table('pcd_cvs', function (Blueprint $table) {
                $table->dropColumn('attached_pdf_path');
            });
        }
    }
};
