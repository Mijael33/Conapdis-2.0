<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('personas_discapacidades_tipos_discapacidades')) {
            return;
        }

        $hasDeletedAt = Schema::hasColumn('personas_discapacidades_tipos_discapacidades', 'deleted_at');

        // Elimina duplicados semanticos conservando el registro con menor id.
        $deletedAtClause = $hasDeletedAt ? 'AND (t1.deleted_at <=> t2.deleted_at)' : '';

        DB::statement("\n            DELETE t1\n            FROM personas_discapacidades_tipos_discapacidades t1\n            INNER JOIN personas_discapacidades_tipos_discapacidades t2\n                ON t1.id > t2.id\n                AND t1.personas_discapacidad_id = t2.personas_discapacidad_id\n                AND (t1.tipos_discapacidad_id <=> t2.tipos_discapacidad_id)\n                AND (t1.causa_discapacidad_id <=> t2.causa_discapacidad_id)\n                AND (t1.nivel_dependencia <=> t2.nivel_dependencia)\n                AND (t1.tipos_discapacidad_general_id <=> t2.tipos_discapacidad_general_id)\n                AND (t1.tipos_discapacidad_especifica_id <=> t2.tipos_discapacidad_especifica_id)\n                AND (t1.tipos_afectacion_id <=> t2.tipos_afectacion_id)\n                AND (t1.localizacion_id <=> t2.localizacion_id)\n                AND (t1.grado_discapacidad_id <=> t2.grado_discapacidad_id)\n                AND (t1.causa_discapacidad_especifica_id <=> t2.causa_discapacidad_especifica_id)\n                AND (t1.nivel_funcionamiento <=> t2.nivel_funcionamiento)\n                {$deletedAtClause}\n        ");

        // Limpia duplicados parciales: conserva el registro mas completo cuando existe
        // una dupla con misma discapacidad base y otra fila con datos clinicos en NULL.
        $activeClauseNull = $hasDeletedAt ? 'AND t_null.deleted_at IS NULL AND t_full.deleted_at IS NULL' : '';

        DB::statement("\n            DELETE t_null\n            FROM personas_discapacidades_tipos_discapacidades t_null\n            INNER JOIN personas_discapacidades_tipos_discapacidades t_full\n                ON t_null.id <> t_full.id\n                AND t_null.personas_discapacidad_id = t_full.personas_discapacidad_id\n                AND (t_null.tipos_discapacidad_id <=> t_full.tipos_discapacidad_id)\n                AND (t_null.tipos_discapacidad_general_id <=> t_full.tipos_discapacidad_general_id)\n                AND (t_null.tipos_discapacidad_especifica_id <=> t_full.tipos_discapacidad_especifica_id)\n                AND (t_null.localizacion_id <=> t_full.localizacion_id)\n                AND (t_null.grado_discapacidad_id <=> t_full.grado_discapacidad_id)\n            WHERE t_null.causa_discapacidad_id IS NULL\n              AND t_null.causa_discapacidad_especifica_id IS NULL\n              AND t_null.nivel_dependencia IS NULL\n              AND t_null.tipos_afectacion_id IS NULL\n              AND t_null.nivel_funcionamiento IS NULL\n              AND (\n                    t_full.causa_discapacidad_id IS NOT NULL\n                 OR t_full.causa_discapacidad_especifica_id IS NOT NULL\n                 OR t_full.nivel_dependencia IS NOT NULL\n                 OR t_full.tipos_afectacion_id IS NOT NULL\n                 OR t_full.nivel_funcionamiento IS NOT NULL\n              )\n              {$activeClauseNull}\n        ");
    }

    public function down(): void
    {
        // No reversible: solo sanea duplicados existentes.
    }
};
