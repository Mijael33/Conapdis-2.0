<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('ortesis_laboratories')) {
            Schema::create('ortesis_laboratories', function (Blueprint $table) {
                $table->id();
                $table->string('laboratory_name'); // F) Nombre del laboratorio
                $table->string('laboratory_address'); // G) Dirección del laboratorio
                $table->integer('estado_id');
                $table->foreign('estado_id')->references('id')->on('estados');
                $table->integer('municipio_id');
                $table->foreign('municipio_id')->references('id')->on('municipios');
                $table->integer('parroquia_id');
                $table->foreign('parroquia_id')->references('id')->on('parroquias');
                $table->string('laboratory_phone')->nullable(); // H) Teléfonos
                $table->unsignedBigInteger('tipo_protesis_id')->nullable(); // I) Tipos de prótesis
                // (desplegable)
                $table->foreign('tipo_protesis_id')->references('id')->on('protesis');
                $table->string('beneficiary_identity_number')->nullable(); // J) Nº de cédula del beneficiario
                $table->integer('busine_id')->nullable(); // Relación con empresa si aplica
                $table->foreign('busine_id')->references('id')->on('empresas');
                $table->timestamps();
                $table->softDeletes(); // Para manejar eliminaciones lógicas
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ortesis_laboratories');
    }
};
