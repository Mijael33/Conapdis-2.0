<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('document_bussines')) {
            Schema::table('document_bussines', function (Blueprint $table) {
                $table->text('refused_reason')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        Schema::table('document_bussines', function (Blueprint $table) {
            $table->dropColumn('refused_reason');
        });
    }
};
