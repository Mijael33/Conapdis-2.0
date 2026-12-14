correcto pero indicame el paso a apso de como correr toda esa cantidad de setencias que creastes

Paso a paso para correr esas sentencias (seguro y ordenado)
La idea es ejecutarlo por bloques en tu cliente de BD (phpMyAdmin, HeidiSQL, DBeaver, MySQL Workbench, etc.). No tienes que “pegar todo a ciegas”: lo haces en 4 fases y vas validando.

Recomendación previa

Hazlo en una ventana de mantenimiento.
Si puedes, toma un backup (ideal).
Asegúrate de estar en la BD correcta (USE tu_bd;).
Fase 1: Diagnóstico (solo consultas, no modifica nada)
Ejecuta esto para ver cuántos RIF están duplicados:
sql
SELECT rif, COUNT(*) AS total
FROM empresas
WHERE rif IS NOT NULL AND rif <> ''
GROUP BY rif
HAVING COUNT(*) > 1
ORDER BY total DESC;
Ejecuta esto para detectar los casos “manuales” (RIF con 2 o más status_id=1) y NO serán tocados:
sql
SELECT rif,
       SUM(status_id = 1) AS activos_status_1,
       COUNT(*) AS total
FROM empresas
WHERE rif IS NOT NULL AND rif <> ''
GROUP BY rif
HAVING COUNT(*) > 1 AND SUM(status_id = 1) > 1;
Si aquí sale algo, lo dejamos para revisión manual (tal como pediste).

Fase 2: Crear el mapa (dup_id -> canonical_id)
Ejecuta completo este bloque (esto crea empresas_merge_map):
sql
DROP TABLE IF EXISTS empresas_merge_map;
 
CREATE TABLE empresas_merge_map (
  rif VARCHAR(50) NOT NULL,
  canonical_id BIGINT NOT NULL,
  dup_id BIGINT NOT NULL,
  PRIMARY KEY (dup_id),
  KEY idx_rif (rif),
  KEY idx_canonical (canonical_id)
);
 
INSERT INTO empresas_merge_map (rif, canonical_id, dup_id)
SELECT
  e_dup.rif,
  e_can.id AS canonical_id,
  e_dup.id AS dup_id
FROM empresas e_dup
JOIN (
  SELECT rif, MIN(id) AS id
  FROM empresas
  WHERE status_id = 1
    AND rif IS NOT NULL AND rif <> ''
  GROUP BY rif
  HAVING COUNT(*) = 1
) e_can ON e_can.rif = e_dup.rif
WHERE e_dup.rif IS NOT NULL AND e_dup.rif <> ''
  AND e_dup.id <> e_can.id
  AND (e_dup.status_id = 3 OR e_dup.deleted_at IS NOT NULL);

  Verifica cuántos duplicados van a corregirse:
sql
SELECT COUNT(*) AS total_dups_a_corregir FROM empresas_merge_map;
 
SELECT rif, canonical_id, COUNT(*) AS dups
FROM empresas_merge_map
GROUP BY rif, canonical_id
ORDER BY dups DESC
LIMIT 50;


Fase 3: Preconteo del impacto (solo lectura)
Cuántos registros de declaraciones se van a tocar:
sql
SELECT COUNT(*) AS declaraciones_a_actualizar
FROM declaraciones d
JOIN empresas_merge_map m ON m.dup_id = d.empresa_id;
Cuántos registros de personas_discapacidades_empresas se van a tocar:
sql
SELECT COUNT(*) AS pde_a_actualizar
FROM personas_discapacidades_empresas pde
JOIN empresas_merge_map m ON m.dup_id = pde.empresa_id;
Si estos números te parecen coherentes, pasas a la corrección.

Fase 4: Corrección (MODIFICA DATA) en transacción + backups
Ejecuta este bloque completo (idealmente en una sola corrida):
sql
START TRANSACTION;
 
-- Backups (solo filas afectadas)
DROP TABLE IF EXISTS declaraciones_backup_merge;
CREATE TABLE declaraciones_backup_merge AS
SELECT d.*
FROM declaraciones d
JOIN empresas_merge_map m ON m.dup_id = d.empresa_id;
 
DROP TABLE IF EXISTS pde_backup_merge;
CREATE TABLE pde_backup_merge AS
SELECT pde.*
FROM personas_discapacidades_empresas pde
JOIN empresas_merge_map m ON m.dup_id = pde.empresa_id;
 
-- UPDATE declaraciones
UPDATE declaraciones d
JOIN empresas_merge_map m ON m.dup_id = d.empresa_id
SET d.empresa_id = m.canonical_id;
 
-- PDE: prevenir duplicados (persona_id + empresa_id)
DELETE pde
FROM personas_discapacidades_empresas pde
JOIN empresas_merge_map m ON m.dup_id = pde.empresa_id
JOIN personas_discapacidades_empresas pde2
  ON pde2.personas_discapacidad_id = pde.personas_discapacidad_id
 AND pde2.empresa_id = m.canonical_id;
 
UPDATE personas_discapacidades_empresas pde
JOIN empresas_merge_map m ON m.dup_id = pde.empresa_id
SET pde.empresa_id = m.canonical_id;
 
COMMIT;
Si algo falla en medio (error por FK, timeout, etc.) ejecutas:

sql
ROLLBACK;
Fase 5: Verificación final (post)
Confirmar que ya no quedan referencias a empresas status_id=3/eliminadas:
sql
SELECT COUNT(*) AS quedan_declaraciones_malas
FROM declaraciones d
JOIN empresas e ON e.id = d.empresa_id
WHERE e.status_id = 3 OR e.deleted_at IS NOT NULL;
 
SELECT COUNT(*) AS quedan_pde_malas
FROM personas_discapacidades_empresas pde
JOIN empresas e ON e.id = pde.empresa_id
WHERE e.status_id = 3 OR e.deleted_at IS NOT NULL;