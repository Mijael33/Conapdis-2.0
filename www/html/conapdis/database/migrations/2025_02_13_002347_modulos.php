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
        Schema::create('modulos', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('gerencia')->nullable();
            $table->string('slug');
            $table->timestamps();
            $table->softDeletes();
        });

        if (Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                $table->unsignedBigInteger('modulo_id')->nullable();
                $table->foreign('modulo_id', 'modulo_fk_2671001730')->references('id')->on('modulos');
            });
        }

        if (Schema::hasTable('roles')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->unsignedBigInteger('modulo_id')->nullable();
                $table->foreign('modulo_id', 'modulo_fk_2671095412367')->references('id')->on('modulos');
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
        Schema::dropIfExists('modulos');

        if (Schema::hasTable('fos_user')) {
            Schema::table('fos_user', function (Blueprint $table) {
                $table->dropColumn('modulo');
            });
        }

        if (Schema::hasTable('roles')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->dropColumn('modulo');
            });
        }
    }
};
