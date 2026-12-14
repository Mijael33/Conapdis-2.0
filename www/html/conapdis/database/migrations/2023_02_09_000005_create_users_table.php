<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->datetime('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('remember_token')->nullable();
            $table->string('type_document')->nullable();
            $table->string('number_document_identity')->nullable();
            $table->enum('type_identity_card',['1', '2'])->nullable();
            $table->string('phone')->nullable();
            $table->longText('address')->nullable();
            $table->string('type_rif')->nullable();
            $table->string('rif')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('providence_administrative')->nullable();
            $table->date('providence_date')->nullable();
            $table->integer('inspection_unit_id')->nullable();
            $table->boolean('is_active')->default(0)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
