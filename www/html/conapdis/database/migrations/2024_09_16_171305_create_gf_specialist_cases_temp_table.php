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
        Schema::create('gf_specialist_cases_temp', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('gf_result_case_id')->nullable(); // Initially NULL
            $table->tinyInteger('is_attention')->default(0); // Set a default value
            $table->date('date')->nullable();
            $table->integer('assigned_to_user_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('assigned_to_user_id')->references('id')->on('fos_user')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('fos_user')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gf_specialist_cases_temp');
    }
};
