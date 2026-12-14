# Producción: Igualar esquema y dejar `php artisan migrate` funcionando

Este documento describe el procedimiento para:

- Aplicar **una sola** migración de “parche” (fix) para igualar tablas/columnas/tipos.
- Sembrar (baseline) la tabla `migrations` para que Laravel no intente ejecutar migraciones históricas que ya están reflejadas en la BD.
- Terminar con `php artisan migrate` en producción devolviendo **"Nothing to migrate"**.

> Este flujo asume que en producción usas la conexión por defecto de Laravel (**DB_CONNECTION=mysql**) con variables nativas (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

---

## Archivos involucrados

- **Fix definitivo (se ejecuta 1 vez):**
  - `database/migrations/2025_12_27_195352_fix_prod_schema.php`

- **Fix viejos/anteriores (NO se ejecutan):**
  - `database/migrations/production/legacy_prod_fixes/*.php`

- **Comando de baseline (se ejecuta 1 vez):**
  - `app/Console/Commands/BaselineMigrationsForProd.php`
  - Artisan: `php artisan migrations:baseline-prod`

---

## 0) Requisitos previos

- Tener un **backup** de la BD de producción (dump completo).
- Tener el código actualizado en el servidor.
- Confirmar que el `.env` de producción apunta a la BD correcta:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

---

## 1) Verificación inicial (recomendado)

En el servidor, desde el proyecto:

```bash
php artisan migrate:status
```

Esto es solo para tener visibilidad del estado antes de iniciar.

---

## 2) Ejecutar el FIX definitivo (1 sola vez)

Ejecutar **solo** la migración definitiva por `--path`:

```bash
php artisan migrate --path=database/migrations/2025_12_27_195352_fix_prod_schema.php
```

Notas:

- No ejecutes los fixes antiguos (`legacy_prod_fixes`).
- El fix está diseñado para ser tolerante (checks `hasTable/hasColumn`, `try/catch`, etc.).

---

## 3) Baseline (sembrar tabla `migrations` en producción)

Luego de aplicar el fix, ejecuta:

```bash
php artisan migrations:baseline-prod --connection=mysql
```

Nota:

- Este comando usa `--connection` (no `--database`).
- Si tu proyecto tiene configurada una conexión tipo `mysql_prodclone` que apunta a una BD por defecto como `cona_produccion`, y ejecutas el baseline sin `--connection=mysql`, puedes ver errores como:
  - `SQLSTATE[HY000] [1049] Unknown database 'cona_produccion'`

Qué logra esto:

- Marca como **Ran** migraciones históricas que ya están reflejadas en el esquema real.
- Incluye migraciones de vendor (por ejemplo Sanctum) para evitar casos como `personal_access_tokens`.
- Evita errores del tipo: "Table already exists" en migraciones antiguas.

---

## 4) Validación final

Ejecuta migraciones normales:

```bash
php artisan migrate
```

Resultado esperado:

- **`Nothing to migrate.`**

---

## 5) Operación futura (regla de oro)

A partir de aquí:

- Para cualquier cambio nuevo, usar **solo**:

```bash
php artisan migrate
```

- No volver a ejecutar el fix (ya quedó aplicado y registrado en `migrations`).

---

## 6) Troubleshooting rápido

### Caso A: `php artisan migrate` intenta crear una tabla que ya existe

- Corre de nuevo el baseline:

```bash
php artisan migrations:baseline-prod --connection=mysql
```

- Luego vuelve a probar:

```bash
php artisan migrate
```

### Caso B: El fix falla por llaves foráneas / tipos incompatibles

- Revisa el error exacto.
- Normalmente se resuelve con:
  - drop/recreate puntual de FKs específicas.
  - o ajustes manuales muy puntuales.


### Caso C: `personal_access_tokens` ya existe pero la migración de Sanctum está Pending

Síntoma:

- Al correr `php artisan migrate` falla `2019_12_14_000001_create_personal_access_tokens_table` con `SQLSTATE[42S01] ... Table 'personal_access_tokens' already exists`.

Por qué ocurre:

- La tabla existe en la BD, pero la migración no quedó marcada como "Ran" en `migrations` (por ejemplo si el baseline no la incluyó).

Soluciones:

1) Re-ejecuta el baseline asegurando la conexión:

```bash
php artisan migrations:baseline-prod --connection=mysql
```

Si tras esto `migrate:status` muestra esa migración todavía como Pending, usa la opción 2.

2) Registrar manualmente esa migración como ejecutada en la tabla `migrations` (solo si ya existe la tabla), usando variables para evitar el error 1093:

Primero verifica que la tabla existe:

```sql
SHOW TABLES LIKE 'personal_access_tokens';
```

Luego calcula el siguiente `batch` en una variable y registra la migración:

```sql
SELECT @next_batch := COALESCE(MAX(batch), 0) + 1 FROM migrations;
INSERT INTO migrations (migration, batch)
VALUES ('2019_12_14_000001_create_personal_access_tokens_table', @next_batch);
```

Finalmente:

```bash
php artisan migrate
```

Esto evitará que Laravel intente crear nuevamente la tabla ya existente.

---

## 9) Runbook en servidor (orden recomendado)

Para igualar el esquema y dejar `php artisan migrate` funcionando en producción, sigue este orden:

1) Baseline de migraciones (con conexión explícita):

```bash
php artisan migrations:baseline-prod --connection=mysql
```

2) Ejecutar migraciones normales:

```bash
php artisan migrate
```

3) Si `migrate` falla con `SQLSTATE[42S01] ... Table '<tabla>' already exists` y la tabla ya existe en la BD, registra esa migración como "Ran" en `migrations` y vuelve a migrar:

```sql
-- Verificar existencia de la tabla
SHOW TABLES LIKE '<tabla>';

-- Calcular siguiente batch y registrar la migración
SELECT @next_batch := COALESCE(MAX(batch), 0) + 1 FROM migrations;
INSERT INTO migrations (migration, batch)
VALUES ('<nombre_migracion>', @next_batch);
```

Luego:

```bash
php artisan migrate
```

4) Validar estado:

```bash
php artisan migrate:status
```

Ejemplos reales:

- Sanctum (`personal_access_tokens` existente):

```sql
SELECT @next_batch := COALESCE(MAX(batch), 0) + 1 FROM migrations;
INSERT INTO migrations (migration, batch)
VALUES ('2019_12_14_000001_create_personal_access_tokens_table', @next_batch);
```

- Notificaciones de empresa (`company_notifications` existente):

```sql
SELECT @next_batch := COALESCE(MAX(batch), 0) + 1 FROM migrations;
INSERT INTO migrations (migration, batch)
VALUES ('2025_05_18_202323_create_company_notifications_table', @next_batch);
```

Con esto, `php artisan migrate` debería ejecutar solo migraciones realmente nuevas (por ejemplo, ajustes de columnas recientes) y terminar en **Nothing to migrate**.

## 7) Checklist (para ejecutar en producción)

- [ ] Backup DB
- [ ] `php artisan migrate --path=database/migrations/2025_12_27_195352_fix_prod_schema.php`
- [ ] `php artisan migrations:baseline-prod --connection=mysql`
- [ ] `php artisan migrate` => **Nothing to migrate**

---

## 8) Importar data (roles/permisos) desde respaldo SQL (opcional)

Si necesitas cargar en producción datos como `permissions`, `roles` y la tabla pivote `permission_role` (por ejemplo desde un dump/export), **no lo hagas directo por SQL** si vienen campos como `guard_name` vacíos, porque Spatie Permission puede fallar.

Además, si ejecutas el dump directo como `INSERT INTO ... (id, ...) VALUES ...` sobre una BD que ya tiene registros, vas a ver errores tipo:

- `Error de SQL (1062): Duplicate entry '1' for key '<tabla>.PRIMARY'`

Por eso la importación se hace con un seeder que usa **upsert** (insert-or-update) para evitar conflictos por claves primarias.

En su lugar usa el seeder:

- `Database\\Seeders\\ImportRespaldoProdData2025Seeder`

### 8.1 Subir el archivo al servidor

Sube tu archivo al servidor y déjalo en:

- `storage/app/respaldo_prod_DATA_2025.sql`

Si lo colocas en otra ruta, define la variable de entorno:

```env
PROD_DATA_SQL_PATH=/ruta/completa/respaldo_prod_DATA_2025.sql
```

### 8.2 Ejecutar el seeder

```bash
php artisan db:seed --class=Database\Seeders\ImportRespaldoProdData2025Seeder
```

Si tu terminal interpreta raro los `\`, usa comillas:

```bash
php artisan db:seed --class="Database\Seeders\ImportRespaldoProdData2025Seeder"
```

Este seeder:

- Inserta/actualiza `permissions` corrigiendo `guard_name` vacío a `web` y `name` vacío a `title`.
- Inserta/actualiza `roles` corrigiendo `guard_name` vacío a `web` y `name` vacío a `slug`.
- Inserta/actualiza la pivote `permission_role`.
- Inserta/actualiza varias tablas base del dump (por ejemplo `document_requirements`) usando upsert para evitar duplicados.
- Limpia el caché de Spatie Permission.
