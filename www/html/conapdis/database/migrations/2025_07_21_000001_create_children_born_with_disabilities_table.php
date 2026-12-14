<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('children_born_with_disabilities', function (Blueprint $table) {
            $table->id();
            // Centro de salud
            $table->string('health_center_name');
            $table->integer('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados');
            $table->integer('municipio_id');
            $table->foreign('municipio_id')->references('id')->on('municipios');
            $table->integer('parroquia_id');
            $table->foreign('parroquia_id')->references('id')->on('parroquias');
            $table->string('health_center_address');
            $table->string('health_center_phone')->nullable();
            $table->string('health_center_director')->nullable();
            $table->integer('tipo_cedula_id');
            $table->foreign('tipo_cedula_id')->references('id')->on('tipos_cedulas');
            $table->string('health_center_identity_number')->nullable();
            // Madre
            $table->string('mother_name');
            $table->string('mother_identity_type')->nullable();
            $table->integer('mother_tipo_cedula_id');
            $table->foreign('mother_tipo_cedula_id')->references('id')->on('tipos_cedulas');
            $table->boolean('mother_has_disability')->default(false);
            $table->unsignedBigInteger('tipo_discapacidad_general_id');
            $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general'); // Discapacidad
            // Niño
            $table->string('child_name');
            $table->date('child_birth_date');
             $table->integer('sexo_id');
            $table->foreign('sexo_id')->references('id')->on('sexos');
            $table->unsignedBigInteger('child_tipo_discapacidad_general_id');
            $table->foreign('child_tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general'); // Discapacidad
            $table->unsignedBigInteger('busine_id')->nullable();
            $table->foreign('busine_id')->references('id')->on('empresas');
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
        Schema::dropIfExists('children_born_with_disabilities');
    }
};
