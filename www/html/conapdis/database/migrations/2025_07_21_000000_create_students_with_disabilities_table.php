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
        if (!Schema::hasTable('students_with_disabilities')) {
            Schema::create('students_with_disabilities', function (Blueprint $table) {
                $table->id();
                $table->string('school_name'); // Nombre del centro educativo
                $table->integer('estado_id');
                $table->foreign('estado_id')->references('id')->on('estados');
                $table->integer('municipio_id');
                $table->foreign('municipio_id')->references('id')->on('municipios');
                $table->integer('parroquia_id');
                $table->foreign('parroquia_id')->references('id')->on('parroquias');
                $table->string('address'); // Dirección
                $table->string('dea_code'); // Código DEA
                $table->boolean('linked')->default(true); // Vinculado/desvinculado
                $table->string('student_card_number')->nullable(); // Nº cédula estudiantil
                $table->string('student_ci')->nullable(); // C.I. del estudiante
                $table->string('first_name'); // Nombre
                $table->string('last_name'); // Apellido
                $table->unsignedBigInteger('tipo_discapacidad_general_id');
                $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general'); // Discapacidad
                $table->enum('academic_level', ['inicial', 'primaria', 'secundaria','tsu','universitario','talleres','ince','arte_oficio']); // Nivel académico
                $table->enum('academic_sublevel', ['pregrado', 'maestría', 'doctorado', 'post_grado'])->nullable(); // Subnivel (pregrado, maestría, etc)
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students_with_disabilities');
    }
};
