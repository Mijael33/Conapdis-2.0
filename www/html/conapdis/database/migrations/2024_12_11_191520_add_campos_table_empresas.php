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
        Schema::table('empresas', function (Blueprint $table) {
            $table->string('hospital_center')->nullable();
            $table->string('human_help')->nullable();
            $table->string('maintenance_and_repair')->nullable();
            $table->string('ortesis_protesis')->nullable();
            $table->string('has_workers_interpretes')->nullable();
            $table->string('have_certificate')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('empresas', function (Blueprint $table) {
            //
        });
    }
};
