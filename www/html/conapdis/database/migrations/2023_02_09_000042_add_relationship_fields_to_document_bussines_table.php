<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToDocumentBussinesTable extends Migration
{
    public function up()
    {
        Schema::table('document_bussines', function (Blueprint $table) {
            $table->unsignedBigInteger('bussine_id')->nullable();
            $table->foreign('bussine_id', 'bussine_fk_7455614')->references('id')->on('busines');
            $table->unsignedBigInteger('document_requirement_id')->nullable();
            $table->foreign('document_requirement_id', 'document_requirement_fk_8000948')->references('id')->on('document_requirements');
        });
    }
}
