<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertificateAbisTable extends Migration
{
    public function up()
    {
        Schema::create('certificate_abis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('date_certificate')->nullable();
            $table->date('due_date')->nullable();
            $table->string('number_certificate')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
