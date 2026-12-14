<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incidencias', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('reporter_user_id');
            $table->unsignedBigInteger('reporter_empresa_id')->nullable();
            $table->unsignedBigInteger('reporter_modulo_id')->nullable();
            $table->string('reporter_gerencia')->nullable();

            $table->unsignedBigInteger('assigned_user_id')->nullable();
            $table->unsignedBigInteger('empresa_id')->nullable();

            $table->unsignedBigInteger('categoria_id');
            $table->unsignedBigInteger('estatus_id');
            $table->unsignedTinyInteger('prioridad')->default(3);

            $table->string('seccion_nombre');
            $table->string('url', 2048)->nullable();
            $table->text('descripcion');

            $table->string('foto_path')->nullable();
            $table->string('foto_original')->nullable();
            $table->string('foto_mime')->nullable();

            $table->json('meta')->nullable();
            $table->timestamp('atendido_at')->nullable();
            $table->timestamp('cerrado_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['reporter_user_id']);
            $table->index(['categoria_id']);
            $table->index(['estatus_id']);
            $table->index(['prioridad']);

            // FKs only for tables managed by this module.
            // Legacy tables (fos_user/empresas/modulos) may have non-standard key types; keep as indexes.
            $table->foreign('categoria_id')->references('id')->on('incidencia_categorias');
            $table->foreign('estatus_id')->references('id')->on('incidencia_estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidencias');
    }
};
