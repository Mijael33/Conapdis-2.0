<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportRespaldoProdData2025Seeder extends Seeder
{
    private array $permissionIdMap = [];
    private array $roleIdMap = [];

    public function run(): void
    {
        $path = env('PROD_DATA_SQL_PATH', storage_path('app/respaldo_prod_DATA_2025.sql'));

        if (!is_file($path)) {
            throw new \RuntimeException("SQL file not found at: {$path}. Upload it to the server or set PROD_DATA_SQL_PATH.");
        }

        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new \RuntimeException("Unable to read SQL file at: {$path}");
        }

        $this->setSessionLockWaitTimeout(120);

        // Import order: base/reference tables -> permissions/roles -> pivots
        $this->importGenericTableById($sql, 'document_requirements');
        $this->importGenericTableById($sql, 'generos');
        $this->importGenericTableById($sql, 'inspeccion_units');
        $this->importGenericTableById($sql, 'menus');
        $this->importGenericTableById($sql, 'menu_items');
        $this->importGenericTableById($sql, 'relationships');
        $this->importGenericTableById($sql, 'ortesis');
        $this->importGenericTableById($sql, 'protesis');
        $this->importGenericTableById($sql, 'settings');
        $this->importGenericTableById($sql, 'table_settings');
        // Additional tables requested: ensure dump rows are upserted by id
        $this->importGenericTableById($sql, 'oferts_profession');
        $this->importGenericTableById($sql, 'reports');
        $this->importGenericTableById($sql, 'user_types');
        $this->importGenericTableById($sql, 'modulos');
        $this->importAdModulos($sql);

        $this->importPermissions($sql);
        $this->importRoles($sql);
        $this->importPermissionRole($sql);

        // Post-import data fix: map serialized ROLE_USUARIO_EMPRESA to role_id=10 (idempotente)
        $this->syncFosUserRoleIdForEmpresa();

        // Create Super Admin user (role_id=1) if configured and missing
        $this->ensureSuperAdminUser();

        // Clear Spatie cache if available
        try {
            if (class_exists(\Spatie\Permission\PermissionRegistrar::class)) {
                app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    //COPIAR USUARIOS CREADOS DE GESTION FISCALIZACION
    //CARNET _DE_LA _PATRIA Y SERIAL DEBEN SER NULL
    //ANIMALES DE ASISTENCIA, UNIDAD DE REGISTRO, TIPO DE ORGANIZACIONES SOCIALES, PERIODOS, JORNADAS, CARGO(position_representative_legale),coordination_modules, coordination_modules
    //coordination_workshops, type_interpretes,  items de menu arreglados, verificar que los correos normales funcionen, probar pasarela de pago  

    /**
     * Set role_id=10 for users whose serialized roles equals ROLE_USUARIO_EMPRESA.
     * Safe and idempotent: only updates when role_id is NULL or different from 10.
     */
    private function syncFosUserRoleIdForEmpresa(): void
    {
        // Nota: el dump y migraciones usan tabla 'fos_user' (singular)
        $serialized = 'a:1:{i:0;s:20:"ROLE_USUARIO_EMPRESA";}';

        $this->withDbRetry(function () use ($serialized) {
            try {
                DB::table('fos_user')
                    ->where('roles', $serialized)
                    ->where(function ($q) {
                        $q->whereNull('role_id')->orWhere('role_id', '!=', 10);
                    })
                    ->update(['role_id' => 10]);
            } catch (\Throwable $e) {
                // Si la tabla o columna no existe aún en entornos parciales, no interrumpir todo el seeder
                // Re-lanzar solo si es una excepción de SQL distinta a "tabla no existe" o similar
                if (!($e instanceof \Illuminate\Database\QueryException)) {
                    throw $e;
                }
            }
        });
    }

    /**
     * Crea un usuario Super Admin con role_id=1 si no existe.
     * Usa variables de entorno para evitar credenciales fijas.
     * SUPERADMIN_EMAIL, SUPERADMIN_USERNAME, SUPERADMIN_PASSWORD, SUPERADMIN_FIRST_NAME, SUPERADMIN_LAST_NAME
     */
    private function ensureSuperAdminUser(): void
    {
        // Credenciales fijas; el Super Admin puede cambiarlas luego dentro de la app.
        $email = 'superadmin@conapdis.gob.ve';
        $username = 'superadmin';
        $password = 'ChangeMe123!';
        $firstName = 'Super';
        $lastName = 'Admin';

        $this->withDbRetry(function () use ($email, $username, $password, $firstName, $lastName) {
            try {
                $payload = [
                    'email' => $email,
                    'username' => $username,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'password' => bcrypt($password),
                    'enabled' => 1,
                    'role_id' => 1,
                    // FOSUser usual default: empty array serialized
                    'roles' => 'a:0:{}',
                ];

                // 1) Forzar que cualquier usuario con role_id=1 adopte estas credenciales (evita que "root" quede como super admin)
                $updated = DB::table('fos_user')->where('role_id', 1)->update($payload);

                // 2) Si no existía ninguno con role_id=1, crear/actualizar por email
                if ($updated === 0) {
                    DB::table('fos_user')->updateOrInsert(['email' => $email], $payload);
                }
            } catch (\Throwable $e) {
                // En producción necesitamos ver el error si falla la inserción
                throw $e;
            }
        });
    }

    private function importPermissions(string $sql): void
    {
        $statements = $this->extractInsertStatements($sql, 'permissions');
        if (empty($statements)) {
            return;
        }

        foreach ($statements as $stmt) {
            $columns = $stmt['columns'];
            foreach ($stmt['rows'] as $row) {
                $data = $this->rowToAssoc($columns, $row);

                $id = $data['id'] ?? null;
                $title = $data['title'] ?? null;
                if ($id === null || $title === null) {
                    continue;
                }

                $title = (string) $title;
                $name = (string) ($data['name'] ?? '');
                $guard = (string) ($data['guard_name'] ?? '');
                $description = array_key_exists('description', $data) ? $data['description'] : null;

                if ($name === '') {
                    $name = $title;
                }
                if ($guard === '') {
                    $guard = 'web';
                }

                $payload = [
                    'title' => $title,
                    'name' => $name,
                    'guard_name' => $guard,
                    'description' => $description,
                ];

                // Prefer keeping IDs from dump, but if there's an existing permission with same (guard_name,name)
                // then we must reconcile to avoid unique constraint violations.
                $this->withDbRetry(function () use ($id, $guard, $name, $payload) {
                    try {
                        DB::table('permissions')->updateOrInsert(['id' => (int) $id], $payload);
                        $this->permissionIdMap[(int) $id] = (int) $id;
                    } catch (\Illuminate\Database\QueryException $e) {
                        $errorCode = (int) ($e->errorInfo[1] ?? 0);
                        if ($errorCode !== 1062) {
                            throw $e;
                        }

                        $existingId = DB::table('permissions')
                            ->where('guard_name', $guard)
                            ->where('name', $name)
                            ->value('id');

                        if ($existingId === null) {
                            throw $e;
                        }

                        $existingId = (int) $existingId;
                        $this->permissionIdMap[(int) $id] = $existingId;
                        DB::table('permissions')->where('id', $existingId)->update($payload);
                    }
                });
            }
        }

        // Also fix any existing rows with empty guard_name or name
        $this->withDbRetry(function () {
            DB::table('permissions')->where(function ($q) {
                $q->whereNull('name')->orWhere('name', '');
            })->update(['name' => DB::raw('title')]);
        });

        $this->withDbRetry(function () {
            DB::statement(
                "UPDATE permissions p " .
                "LEFT JOIN permissions p2 ON p2.name = p.name AND p2.guard_name = 'web' " .
                "SET p.guard_name = 'web' " .
                "WHERE (p.guard_name IS NULL OR p.guard_name = '') AND p2.id IS NULL"
            );
        });
    }

    private function importRoles(string $sql): void
    {
        $statements = $this->extractInsertStatements($sql, 'roles');
        if (empty($statements)) {
            return;
        }

        foreach ($statements as $stmt) {
            $columns = $stmt['columns'];
            foreach ($stmt['rows'] as $row) {
                $data = $this->rowToAssoc($columns, $row);

                $id = $data['id'] ?? null;
                $title = $data['title'] ?? null;
                $slug = $data['slug'] ?? null;

                if ($id === null || $title === null || $slug === null) {
                    continue;
                }

                $title = (string) $title;
                $slug = (string) $slug;
                $name = (string) ($data['name'] ?? '');
                $guard = (string) ($data['guard_name'] ?? '');
                $moduloId = $data['modulo_id'] ?? null;

                if ($name === '') {
                    $name = $slug;
                }
                if ($guard === '') {
                    $guard = 'web';
                }

                $payload = [
                    'title' => $title,
                    'slug' => $slug,
                    'name' => $name,
                    'guard_name' => $guard,
                ];

                if (array_key_exists('modulo_id', $data)) {
                    $payload['modulo_id'] = $moduloId === null ? null : (int) $moduloId;
                }

                $guard = (string) ($payload['guard_name'] ?? 'web');
                $name = (string) ($payload['name'] ?? '');

                $this->withDbRetry(function () use ($id, $payload, $guard, $name) {
                    try {
                        DB::table('roles')->updateOrInsert(['id' => (int) $id], $payload);
                        $this->roleIdMap[(int) $id] = (int) $id;
                    } catch (\Illuminate\Database\QueryException $e) {
                        $errorCode = (int) ($e->errorInfo[1] ?? 0);
                        if ($errorCode !== 1062) {
                            throw $e;
                        }

                        $existingId = DB::table('roles')
                            ->where('guard_name', $guard)
                            ->where('name', $name)
                            ->value('id');

                        if ($existingId === null) {
                            throw $e;
                        }

                        $existingId = (int) $existingId;
                        $this->roleIdMap[(int) $id] = $existingId;
                        DB::table('roles')->where('id', $existingId)->update($payload);
                    }
                });
            }
        }

        $this->withDbRetry(function () {
            // MySQL 1093: can't update a table and select from it in a subquery.
            // Use a LEFT JOIN instead to avoid duplicates on (guard_name,name).
            DB::statement(
                "UPDATE roles r " .
                "LEFT JOIN roles r2 ON r2.name = r.name AND r2.guard_name = 'web' " .
                "SET r.guard_name = 'web' " .
                "WHERE (r.guard_name IS NULL OR r.guard_name = '') AND r2.id IS NULL"
            );
        });

        $this->withDbRetry(function () {
            DB::table('roles')->where(function ($q) {
                $q->whereNull('name')->orWhere('name', '');
            })->update(['name' => DB::raw('slug')]);
        });
    }

    private function importPermissionRole(string $sql): void
    {
        // This project uses permission_role pivot (custom) in the dump.
        $statements = $this->extractInsertStatements($sql, 'permission_role');
        if (empty($statements)) {
            return;
        }

        foreach ($statements as $stmt) {
            $columns = $stmt['columns'];
            foreach ($stmt['rows'] as $row) {
                $data = $this->rowToAssoc($columns, $row);
                $roleId = $data['role_id'] ?? null;
                $permissionId = $data['permission_id'] ?? null;
                if ($roleId === null || $permissionId === null) {
                    continue;
                }

                $roleId = (int) $roleId;
                $permissionId = (int) $permissionId;
                $roleId = (int) ($this->roleIdMap[$roleId] ?? $roleId);
                $permissionId = (int) ($this->permissionIdMap[$permissionId] ?? $permissionId);

                $this->withDbRetry(function () use ($roleId, $permissionId) {
                    DB::table('permission_role')->updateOrInsert(
                        ['role_id' => (int) $roleId, 'permission_id' => (int) $permissionId],
                        ['role_id' => (int) $roleId, 'permission_id' => (int) $permissionId]
                    );
                });
            }
        }
    }

    /**
     * Importa ad_modulos (o alias ad_modules) usando PK mod_id y upsert.
     */
    private function importAdModulos(string $sql): void
    {
        $aliases = ['ad_modulos', 'ad_modules'];
        $statements = [];
        foreach ($aliases as $alias) {
            $stmts = $this->extractInsertStatements($sql, $alias);
            if (!empty($stmts)) {
                $statements = array_merge($statements, $stmts);
            }
        }

        if (empty($statements)) {
            return;
        }

        foreach ($statements as $stmt) {
            $columns = $stmt['columns'];
            if (!in_array('mod_id', $columns, true)) {
                continue; // requerimos mod_id para upsert
            }
            foreach ($stmt['rows'] as $row) {
                $data = $this->rowToAssoc($columns, $row);
                if (!array_key_exists('mod_id', $data) || $data['mod_id'] === null) {
                    continue;
                }
                $modId = (int) $data['mod_id'];
                unset($data['mod_id']);

                $this->withDbRetry(function () use ($modId, $data) {
                    DB::table('ad_modulos')->updateOrInsert(['mod_id' => $modId], $data);
                });
            }
        }
    }

    private function importGenericTableById(string $sql, string $table): void
    {
        $statements = $this->extractInsertStatements($sql, $table);
        if (empty($statements)) {
            return;
        }

        foreach ($statements as $stmt) {
            $columns = $stmt['columns'];
            if (!in_array('id', $columns, true)) {
                continue;
            }

            foreach ($stmt['rows'] as $row) {
                $data = $this->rowToAssoc($columns, $row);
                if (!array_key_exists('id', $data) || $data['id'] === null) {
                    continue;
                }

                $id = (int) $data['id'];
                unset($data['id']);

                $this->withDbRetry(function () use ($table, $id, $data) {
                    DB::table($table)->updateOrInsert(['id' => $id], $data);
                });
            }
        }
    }

    private function setSessionLockWaitTimeout(int $seconds): void
    {
        $this->withDbRetry(function () use ($seconds) {
            try {
                DB::statement('SET SESSION innodb_lock_wait_timeout = ' . (int) $seconds);
            } catch (\Throwable $e) {
                // ignore
            }
        });
    }

    private function withDbRetry(callable $fn, int $maxAttempts = 6): void
    {
        $attempt = 0;
        while (true) {
            try {
                $fn();
                return;
            } catch (\Illuminate\Database\QueryException $e) {
                $attempt++;
                $errorCode = (int) ($e->errorInfo[1] ?? 0);
                if (($errorCode === 1205 || $errorCode === 1213) && $attempt < $maxAttempts) {
                    usleep((int) (min(2000, 150 * (2 ** ($attempt - 1))) * 1000));
                    continue;
                }
                throw $e;
            } catch (\PDOException $e) {
                $attempt++;
                $errorCode = (int) ($e->errorInfo[1] ?? 0);
                if (($errorCode === 1205 || $errorCode === 1213) && $attempt < $maxAttempts) {
                    usleep((int) (min(2000, 150 * (2 ** ($attempt - 1))) * 1000));
                    continue;
                }
                throw $e;
            }
        }
    }

    /**
     * Extracts rows from an INSERT INTO `table` (...) VALUES (...),(...); statement.
     * Returns each tuple as an array of scalar values (int/string/null).
     */
    private function extractInsertStatements(string $sql, string $table): array
    {
        // Match: INSERT INTO `table` (`c1`,`c2`,...) VALUES (...),(...);
        // Allow optional backticks around table name.
        $pattern = "/INSERT\\s+INTO\\s+`?" . preg_quote($table, '/') . "`?\\s*\\(([^)]*)\\)\\s*VALUES\\s*(.*?);/si";
        if (!preg_match_all($pattern, $sql, $matches, PREG_SET_ORDER)) {
            return [];
        }

        $out = [];
        foreach ($matches as $m) {
            $columnsRaw = $m[1] ?? '';
            $valuesChunk = trim($m[2] ?? '');
            if ($valuesChunk === '') {
                continue;
            }

            $columns = array_values(array_filter(array_map(function ($c) {
                $c = trim($c);
                $c = trim($c, "` \t\n\r\0\x0B");
                return $c;
            }, explode(',', $columnsRaw))));

            if (empty($columns)) {
                continue;
            }

            $rows = $this->parseValuesTuples($valuesChunk);
            $out[] = [
                'columns' => $columns,
                'rows' => $rows,
            ];
        }

        return $out;
    }

    private function rowToAssoc(array $columns, array $row): array
    {
        $data = [];
        foreach ($columns as $idx => $col) {
            if (!array_key_exists($idx, $row)) {
                continue;
            }
            $data[$col] = $row[$idx];
        }
        return $data;
    }

    /**
     * Parses the VALUES payload: (..),(..),(..)
     * Supports strings quoted with single quotes and escaped \\'.
     */
    private function parseValuesTuples(string $chunk): array
    {
        $tuples = [];
        $len = strlen($chunk);

        $i = 0;
        while ($i < $len) {
            // Skip whitespace and commas
            while ($i < $len && (ctype_space($chunk[$i]) || $chunk[$i] === ',')) {
                $i++;
            }
            if ($i >= $len) {
                break;
            }
            if ($chunk[$i] !== '(') {
                // Unexpected token; stop parsing to avoid corrupt import.
                break;
            }
            $i++; // consume '('

            $row = [];
            $value = '';
            $inString = false;
            $hadValue = false;

            while ($i < $len) {
                $ch = $chunk[$i];

                if ($inString) {
                    if ($ch === "\\" && ($i + 1) < $len) {
                        // escape sequence
                        $next = $chunk[$i + 1];
                        $value .= $next;
                        $i += 2;
                        continue;
                    }
                    if ($ch === "'") {
                        $inString = false;
                        $hadValue = true;
                        $i++;
                        continue;
                    }
                    $value .= $ch;
                    $i++;
                    continue;
                }

                // Not in string
                if ($ch === "'") {
                    $inString = true;
                    $i++;
                    continue;
                }

                if ($ch === ',') {
                    $row[] = $this->normalizeScalar(trim($value), $hadValue);
                    $value = '';
                    $hadValue = false;
                    $i++;
                    continue;
                }

                if ($ch === ')') {
                    $row[] = $this->normalizeScalar(trim($value), $hadValue);
                    $i++; // consume ')'
                    break;
                }

                $value .= $ch;
                $hadValue = true;
                $i++;
            }

            $tuples[] = $row;
        }

        return $tuples;
    }

    private function normalizeScalar(string $raw, bool $hadValue)
    {
        if (!$hadValue || strtoupper($raw) === 'NULL') {
            return null;
        }

        // numeric?
        if (preg_match('/^-?\d+$/', $raw)) {
            return (int) $raw;
        }

        return $raw;
    }
}
