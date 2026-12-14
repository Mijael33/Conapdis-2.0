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
        Schema::create('gf_socio_family_groups', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('gfam_socio_family_id');
            $table->foreign('gfam_socio_family_id')->references('id')->on('gf_socio_families');

            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age');
            $table->unsignedBigInteger('sexo_id');
            $table->foreign('sexo_id')->references('id')->on('sexos');
            $table->string('relationship');

            $table->unsignedBigInteger('tipo_discapacidad_id');
            $table->foreign('tipo_discapacidad_id')->references('id')->on('tipos_discapacidad_general');

            $table->string('educational_level');
            $table->integer('user_id');
            $table->foreign('user_id')->references('id')->on('fos_user');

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
        Schema::dropIfExists('gf_socio_family_groups');
    }
};
