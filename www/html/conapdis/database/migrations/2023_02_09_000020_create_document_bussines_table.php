<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentBussinesTable extends Migration
{
    public function up()
    {
        Schema::create('document_bussines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('approved')->nullable();
            $table->date('registration_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
