<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToParishesTable extends Migration
{
    public function up()
    {
        /* Schema::table('parishes', function (Blueprint $table) {
            $table->unsignedBigInteger('municipality_id')->nullable();
            $table->foreign('municipality_id', 'municipality_fk_8000672')->references('id')->on('municipalities');
        }); */
    }
}
