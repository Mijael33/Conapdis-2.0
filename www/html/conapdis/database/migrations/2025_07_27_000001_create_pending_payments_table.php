<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendingPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('pending_payments')) {
            Schema::create('pending_payments', function (Blueprint $table) {
                $table->id();
                $table->integer('busine_id');
                $table->string('payable_type');
                $table->unsignedBigInteger('payable_id');
                $table->string('description')->nullable();
                $table->decimal('amount', 12, 2);
                $table->enum('status', ['pending', 'paid'])->default('pending');
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('busine_id')->references('id')->on('empresas')->onDelete('cascade');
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
        Schema::dropIfExists('pending_payments');
    }
}
