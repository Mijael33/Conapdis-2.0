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
        Schema::create('gf_institutions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('gfam_socio_family_id');
            $table->foreign('gfam_socio_family_id')->references('id')->on('gf_socio_families');

            $table->string('name')->nullable()->comment('nombre de la institucion o comunidad');
            $table->string('address');

            $table->integer('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados');

            $table->integer('municipio_id');
            $table->foreign('municipio_id')->references('id')->on('municipios');

            $table->integer('parroquia_id');
            $table->foreign('parroquia_id')->references('id')->on('parroquias');

            $table->enum('geographic_location', ['rural', 'urbana', 'turistica']);
            $table->string('contact_person')->nullable()->comment('persona de contacto');
            $table->string('post')->nullable()->comment('cargo de la persona de contacto');
            $table->string('phone_number')->nullable()->comment('telefono de la persona de contacto');
            $table->enum('child_or_adolescent', ['child', 'adolescent'])->nullable()->comment('niño(a) o adolescente');
            $table->string('reason_for_Visit')->nullable()->comment('motivo de la visita');
            $table->string('email')->nullable()->comment('correo de la persona de contacto');
            $table->longText('observations')->nullable()->comment('observaciones');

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
        Schema::dropIfExists('gf_institutions');
    }
};
