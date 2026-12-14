<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('banco_orig', 10)->nullable();
                $table->date('fecha_movimiento')->nullable();
                $table->time('hora_movimiento')->nullable();
                $table->string('nro_referencia', 30)->nullable();
                $table->string('phone_orig', 20)->nullable();
                $table->string('phone_dest', 20)->nullable();
                $table->string('status_payment_mobile', 10)->nullable();
                $table->string('descripcion', 100)->nullable();
                //$table->decimal('amount', 15, 2)->nullable();
                $table->string('refpk', 50)->unique()->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn([
                    'banco_orig',
                    'fecha_movimiento',
                    'hora_movimiento',
                    'nro_referencia',
                    'phone_orig',
                    'phone_dest',
                    'status',
                    'descripcion',
                    'amount',
                    'refpk',
                ]);
            });
        }
    }
};
