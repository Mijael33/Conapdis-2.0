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
        Schema::create('inspection_request_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('inspection_request_id')->nullable();
            $table->foreign('inspection_request_id', 'inspection_request_fk_93047364155')->references('id')->on('inspection_requests');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id', 'users_fk_93047364166')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inspection_request_user');
    }
};
