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
        Schema::create('ong', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->enum('type', ['ente', 'fundacion','ong','natural'])->nullable();
            $table->string('object')->nullable();
            $table->string('company_name')->nullable();
            $table->integer('state_id');
            $table->foreign('state_id')->references('id')->on('estados');
            $table->integer('municipality_id');
            $table->foreign('municipality_id')->references('id')->on('municipios');
            $table->integer('parishe_id');
            $table->foreign('parishe_id')->references('id')->on('parroquias');
            $table->text('address')->nullable();
            $table->string('phone_1')->nullable();
            $table->string('phone_2')->nullable();
            $table->string('took')->nullable();
            $table->string('folio')->nullable();
            $table->string('number')->nullable();
            $table->string('year')->nullable();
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
        Schema::dropIfExists('ong');
    }
};
