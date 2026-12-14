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
        if (Schema::hasTable('gform_training_request')) {
            Schema::table('gform_training_request', function (Blueprint $table) {
                $table->float('workshop_amount')->nullable();
                $table->integer('payment_proccesed')->default(0)->comment('este campo indicará si el pago fue aceptado por administración');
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
        if (Schema::hasTable('gform_training_request')) {
            Schema::table('gform_training_request', function (Blueprint $table) {
                //
            });
        }
    }
};
