<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `sanctioning_tickets` MODIFY COLUMN `status` ENUM('pending','paid','annulled','cancel','approved') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `sanctioning_tickets` MODIFY COLUMN `status` ENUM('pending','paid','annulled','cancel') NOT NULL DEFAULT 'pending'");
    }
};
