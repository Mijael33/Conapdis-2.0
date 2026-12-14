<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToCertificateAbisTable extends Migration
{
    public function up()
    {
        Schema::table('certificate_abis', function (Blueprint $table) {
            $table->unsignedBigInteger('busine_id')->nullable();
            $table->foreign('busine_id', 'busine_fk_8092570')->references('id')->on('empresas');
            $table->unsignedBigInteger('user_id_inspector_id')->nullable();
            $table->foreign('user_id_inspector_id', 'user_id_inspector_fk_8092571')->references('id')->on('fos_user');
        });
    }
}
