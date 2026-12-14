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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('module_id')->nullable(); // Relación con la tabla modulos
            $table->decimal('amount', 10, 2); // Monto a pagar
            $table->enum('status', ['pending', 'processing', 'paid'])->default('pending'); // Estado del pago
            $table->text('concept')->nullable(); // Concepto o descripción del pago
            $table->string('phone')->nullable(); // Teléfono de quien procesa el pago
            $table->string('first_name')->nullable(); // Nombre de quien procesa el pago
            $table->string('last_name')->nullable(); // Apellidos de quien procesa el pago
            $table->string('email')->nullable(); // Email de quien procesa el pago
            $table->string('bank_name')->nullable(); // Nombre del banco emisor
            $table->string('method_payment')->nullable();
            $table->string('capture')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('module_id')->references('id')->on('modulos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
