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
        Schema::create('company_notifications', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id_fiscal');
            $table->integer('empresa_id');
            $table->foreign('user_id_fiscal')->references('id')->on('fos_user')->onDelete('cascade');
            $table->foreign('empresa_id')->references('id')->on('empresas')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('empresas', function (Blueprint $table) {
           $table->boolean('is_notify')->default(2)->comment('1: Notificada, 2: Sin notificar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_notifications');
        
        Schema::dropColumns('company_notifications');
    }
};
