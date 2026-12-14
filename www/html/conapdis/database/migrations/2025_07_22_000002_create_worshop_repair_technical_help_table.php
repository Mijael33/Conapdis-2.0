<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('worshop_repair_technical_help')) {
            Schema::create('worshop_repair_technical_help', function (Blueprint $table) {
                $table->id();
                $table->string('workshop_name'); // K) Nombre del taller
                $table->string('workshop_address'); // L) Dirección del laboratorio/taller
                $table->integer('estado_id');
                $table->foreign('estado_id')->references('id')->on('estados');
                $table->integer('municipio_id');
                $table->foreign('municipio_id')->references('id')->on('municipios');
                $table->integer('parroquia_id');
                $table->foreign('parroquia_id')->references('id')->on('parroquias');
                $table->string('workshop_phone')->nullable(); // M) Teléfonos
                $table->integer('technical_device_id')->nullable(); // N) Herramientas/dispositivos técnicos a reparar (desplegable)
                $table->foreign('technical_device_id')->references('id')->on('tipos_ayuda_tecnicas');
                $table->integer('busine_id')->nullable(); // Relación con empresa si aplica
                $table->foreign('busine_id')->references('id')->on('empresas')->onDelete('set null');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('worshop_repair_technical_help');
    }
};
