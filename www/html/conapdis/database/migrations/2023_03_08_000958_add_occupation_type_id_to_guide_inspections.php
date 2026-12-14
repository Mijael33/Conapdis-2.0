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
        Schema::table('guide_inspections', function (Blueprint $table) {
            $table->unsignedBigInteger('occupation_type_id')->nullable();
            $table->foreign('occupation_type_id', 'occupation_type_id_fk_1059863172')->references('id')->on('occupation_types');
            $table->string('name_admin_designe')->nullable();
            $table->string('last_name_admin_designe')->nullable();
            $table->string('identity_card_admin')->nullable();
            $table->string('phone_admin')->nullable();
            $table->string('email_admin')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('guide_inspections', function (Blueprint $table) {
            Schema::dropIfExists('occupation_type_id');
        });
    }
};
