<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('payments')) {
            // Añadir columnas sólo si no existen para evitar errores en entornos donde ya fueron añadidas
            $hasPayableId = Schema::hasColumn('payments', 'payable_id');
            $hasPayableType = Schema::hasColumn('payments', 'payable_type');

            Schema::table('payments', function (Blueprint $table) use ($hasPayableId, $hasPayableType) {
                // Si ninguna existe, las creamos a la vez y añadimos el índice
                if (!$hasPayableId && !$hasPayableType) {
                    $table->unsignedBigInteger('payable_id')->nullable()->after('id')->comment('ID polimórfico: sanctioning_tickets o gform_training_request');
                    $table->string('payable_type')->nullable()->after('payable_id')->comment('Tipo polimórfico: App\\Models\\SanctioningTicket o App\\Models\\GformTrainingRequest');
                    $table->index(['payable_id', 'payable_type']);
                    return;
                }

                // Si alguna falta, la añadimos individualmente
                if (!$hasPayableId) {
                    $table->unsignedBigInteger('payable_id')->nullable()->after('id')->comment('ID polimórfico: sanctioning_tickets o gform_training_request');
                }
                if (!$hasPayableType) {
                    $table->string('payable_type')->nullable()->after('payable_id')->comment('Tipo polimórfico: App\\Models\\SanctioningTicket o App\\Models\\GformTrainingRequest');
                }
                // No intentamos crear el índice si ya existía — crear índices ya existentes puede lanzar excepción
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                // Intentamos eliminar el índice si existe; protegemos con try/catch para evitar excepciones
                try {
                    $table->dropIndex(['payable_id', 'payable_type']);
                } catch (\Exception $e) {
                    // índice no existe o nombre diferente — ignorar
                }

                if (Schema::hasColumn('payments', 'payable_id')) {
                    $table->dropColumn('payable_id');
                }
                if (Schema::hasColumn('payments', 'payable_type')) {
                    $table->dropColumn('payable_type');
                }
            });
        }
    }
};
