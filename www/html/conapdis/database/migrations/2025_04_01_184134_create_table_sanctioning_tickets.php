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
        Schema::create('sanctioning_tickets', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');
            $table->integer('busine_id');
            $table->foreign('busine_id')->references('id')->on('empresas');
            $table->unsignedBigInteger('guide_inspection_id');
            $table->foreign('guide_inspection_id')->references('id')->on('guide_inspections');
            $table->date('current_date');
            $table->string('ticket_type')->comment('tipo 1','tipo 2');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sanctioning_tickets');
    }
};
