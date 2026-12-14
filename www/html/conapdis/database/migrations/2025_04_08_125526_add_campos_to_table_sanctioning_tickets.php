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
        Schema::table('sanctioning_tickets', function (Blueprint $table) {
            $table->string('art_32')->nullable();
            $table->string('art_33')->nullable();
            $table->string('art_36')->nullable();
            $table->string('art_56')->nullable()->comment('aplica cuando una entidad de trabajo no esta registrada');
            $table->string('art_48')->nullable();
            $table->string('art_49')->nullable();
            $table->string('art_52')->nullable();
            $table->string('art_54')->nullable();
            $table->enum('status', ['pending', 'paid', 'annulled', 'cancel'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sanctioning_tickets', function (Blueprint $table) {
            //
        });
    }
};
