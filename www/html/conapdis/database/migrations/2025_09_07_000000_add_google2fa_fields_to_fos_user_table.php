<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                if (!Schema::hasColumn('fos_user', 'google2fa_secret')) {
                    $table->string('google2fa_secret')->nullable()->after('created_at');
                }
                if (!Schema::hasColumn('fos_user', 'google2fa_enabled')) {
                    $table->boolean('google2fa_enabled')->default(false)->after('google2fa_secret');
                }
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                if (Schema::hasColumn('fos_user', 'google2fa_enabled')) {
                    $table->dropColumn('google2fa_enabled');
                }
                if (Schema::hasColumn('fos_user', 'google2fa_secret')) {
                    $table->dropColumn('google2fa_secret');
                }
            });
        }
    }
};
