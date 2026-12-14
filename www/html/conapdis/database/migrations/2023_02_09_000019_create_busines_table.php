<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinesTable extends Migration
{
    public function up()
    {
        /* Schema::create('busines', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('company_name')->nullable();
            $table->string('type_rif');
            $table->string('rif');
            $table->boolean('is_major')->default(0)->nullable();
            $table->string('code_branch_office')->nullable();
            $table->string('comercial_designation')->nullable();
            $table->string('location')->nullable();
            $table->string('attached_body')->nullable();
            $table->date('registration_date')->nullable();
            $table->string('duration')->nullable();
            $table->string('representative_legal')->nullable();
            $table->string('email_rl');
            $table->string('first_name_rl')->nullable();
            $table->string('last_name_rl')->nullable();
            $table->string('identity_card_rl');
            $table->string('type_identity_card')->nullable();
            $table->string('position')->nullable();
            $table->string('email')->nullable();
            $table->integer('tomo')->nullable();
            $table->integer('folio')->nullable();
            $table->integer('number')->nullable();
            $table->string('employer_number_ivss')->nullable();
            $table->string('web')->nullable();
            $table->string('phone')->nullable();
            $table->timestamps();
            $table->softDeletes();
        }); */
    }
}
