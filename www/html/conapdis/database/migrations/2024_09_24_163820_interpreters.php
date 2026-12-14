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
        Schema::create('type_interpretes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gs_interpreters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('document_type');
            $table->string('identity_card')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('sex');
            $table->date('date_of_birth');
            $table->string('homeland_card')->nullable();
            $table->string('email')->unique();
            $table->string('phone_1');
            $table->string('phone_2')->nullable();
            $table->string('phone_3')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->integer('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados');

            $table->integer('municipio_id');
            $table->foreign('municipio_id')->references('id')->on('municipios');

            $table->integer('parroquia_id');
            $table->foreign('parroquia_id')->references('id')->on('parroquias');

            $table->text('address')->nullable();
            $table->enum('geographic_location', ['rural', 'urbana', 'turistica', 'otro']);

            $table->unsignedBigInteger('type_interprete_id');
            $table->date('date_register');

            $table->boolean('have_discapacity');
            $table->string('number_certificate')->nullable();
            $table->unsignedBigInteger('tipo_discapacidad_id')->nullable();
            $table->unsignedBigInteger('grado_discapacidad_id')->nullable();
            $table->string('technical_help')->nullable();
            $table->boolean('have_ayuda_tecnica')->nullable();
            $table->boolean('have_family_discapacity');
            $table->enum('relationship', ['hermano', 'tio', 'abuelo', 'otro']);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('type_interprete_id')->references('id')->on('type_interpretes');
            $table->foreign('tipo_discapacidad_id')->references('id')->on('tipos_discapacidades');
            $table->foreign('grado_discapacidad_id')->references('id')->on('grados_discapacidades');
        });


        Schema::create('gs_interpreter_references', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('gs_interpreter_id');
            $table->string('identity_card');
            $table->string('full_name');
            $table->string('contact');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('gs_interpreter_id')->references('id')->on('gs_interpreters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('type_interpretes');
        Schema::dropIfExists('gs_interpreters');
        Schema::dropIfExists('interpreter_references');
    }
};
