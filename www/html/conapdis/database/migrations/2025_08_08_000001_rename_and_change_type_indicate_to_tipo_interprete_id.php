<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('gfam_attendances')) {
            Schema::table('gfam_attendances', function (Blueprint $table) {
                // Primero renombrar la columna
                if (Schema::hasColumn('gfam_attendances', 'indicate')) {
                    $table->renameColumn('indicate', 'tipo_interprete_id');
                }
            });
        }
        // Luego cambiar el tipo de dato en una segunda operación
        if (Schema::hasTable('gfam_attendances')) {
            Schema::table('gfam_attendances', function (Blueprint $table) {
                if (Schema::hasColumn('gfam_attendances', 'tipo_interprete_id')) {
                    $table->integer('tipo_interprete_id')->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('gfam_attendances')) {
            Schema::table('gfam_attendances', function (Blueprint $table) {
                if (Schema::hasColumn('gfam_attendances', 'tipo_interprete_id')) {
                    $table->string('indicate')->nullable()->change();
                    $table->renameColumn('tipo_interprete_id', 'indicate');
                }
            });
        }
    }
};
