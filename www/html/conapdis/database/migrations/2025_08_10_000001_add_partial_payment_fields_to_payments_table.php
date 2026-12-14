<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddPartialPaymentFieldsToPaymentsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                // Campo para el monto restante por pagar
                $table->decimal('remaining_amount', 15, 2)->default(0)->after('amount');
            });

            // Evitar dependencia de Doctrine DBAL para ENUM usando SQL crudo
            DB::statement("ALTER TABLE `payments` MODIFY COLUMN `status` ENUM('pending','partial','paid') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down()
    {
        if (!Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('remaining_amount');
            });

            // Revertir el ENUM al estado anterior
            DB::statement("ALTER TABLE `payments` MODIFY COLUMN `status` ENUM('pending','paid') NOT NULL DEFAULT 'pending'");
        }
    }
}
