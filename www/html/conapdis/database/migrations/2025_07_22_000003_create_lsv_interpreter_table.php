<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('lsv_interpreter')) {
            Schema::create('lsv_interpreter', function (Blueprint $table) {
                $table->id();
                $table->string('full_name'); // A) Nombre y apellido del intérprete
                $table->string('identity_card'); // B) Cédula de identidad
                $table->string('interpreter_type'); // C) Tipo de intérprete (desplegable)
                $table->boolean('has_disability')->default(false); // D) Posee discapacidad (sí/no)
                $table->unsignedBigInteger('tipo_discapacidad_general_id');
                $table->foreign('tipo_discapacidad_general_id')->references('id')->on('tipos_discapacidad_general');
                $table->string('accrediting_institute')->nullable(); // F) Instituto que acredita al intérprete (desplegable)
                $table->integer('busine_id')->nullable();
                $table->foreign('busine_id')->references('id')->on('empresas')->onDelete('set null');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lsv_interpreter');
    }
};
