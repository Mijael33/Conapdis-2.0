# Flujo de Postulantes, Citas y Contratación

Este documento describe el flujo funcional y los criterios de prueba tanto en el Frontend (Vue.js para Empresas) como en el Admin (Blade) para la gestión de postulantes, entrevistas (citas) y contratación.

## 1) Alcance

- Gestión de postulantes dentro de una oferta laboral: aprobar, citar, registrar asistencia, rechazar y contratar.
- Reglas de visibilidad/edición de controles según estado del postulante.
- Asegurar que, si el postulante está Rechazado o Contratado, no sea posible editar la cita (solo visualizarla).

## 2) Definiciones de estado de postulante

- pending: Postulación recibida, a la espera de decisión.
- accepted: Postulante aprobado. Puede crear/editar cita y puede ser contratado.
- rejected: Postulante rechazado. No se puede contratar. Si tenía cita, solo puede visualizarla (sin editar).
- hired: Postulante contratado. No se puede contratar nuevamente. Si tenía cita, solo puede visualizarla (sin editar).

## 3) Frontend (Vue.js) – Empresas

Pantalla: `Ofertas > Listado de Postulantes` (componente `PostulantesOferta.vue`).

### 3.1 Botones y chips por fila

- Chip "Status":
  - Muestra colores: pending (warning), accepted (primary), rejected (error), hired (success).
- Botón "Aprobar" (icono account-check): visible solo si status = pending.
- Botón "Descargar CV": siempre visible.
- Botón "Cita" (warning):
  - Si no existe cita: muestra el icono de crear (briefcase-plus) y está habilitado únicamente si status = accepted.
  - Si existe cita: muestra el icono de ver (file-eye). Siempre se puede abrir, pero:
    - Si status = rejected o hired, el modal abrirá en modo Solo lectura (sin guardar/actualizar).
    - Si status = accepted, el modal permitirá editar/actualizar.
- Botón "No contratar" (rechazar): visible si status = pending o accepted.
- Botón "Contratar y vincular" (handshake): visible solo si (status = accepted o existe cita) y NO está rejected ni hired.

### 3.2 Modal de Cita

- Campos: Fecha, Hora, Contacto, Teléfono, Modalidad, Asistió.
- Modo edición (status = accepted): campos habilitados, botón Guardar/Actualizar visible.
- Modo solo lectura (status = rejected o hired):
  - Todos los campos deshabilitados.
  - Solo se muestra el botón "Cerrar" (sin Guardar/Actualizar).
- Crear cita: únicamente si status = accepted (sin cita previa).
- Ver/editar cita existente: si existe cita y status = accepted.

### 3.3 Contratar

- Acción bloqueada en UI para status = rejected o hired (no se muestra el botón).
- Guardia adicional al hacer click (por si se forzara por consola): muestra snackbar y NO navega si status = rejected/hired.

### 3.4 Casos de prueba (Frontend)

1. Aprobación de postulante
   - Dado un postulante en pending, al presionar "Aprobar" debe:
     - Cambiar a accepted.
     - Mostrar notificación de éxito.
     - Permitir abrir el modal de "Crear Cita" en modo edición.

2. Crear Cita (accepted)
   - Dado status = accepted y sin cita existente:
     - Al abrir el modal, poder seleccionar fecha/hora/contacto/teléfono/modalidad/asistencia.
     - Guardar con éxito y ver notificación.
     - La fila debe mostrar el chip "Citado" con fecha/hora.

3. Ver/Editar Cita (accepted)
   - Dado status = accepted y con cita existente:
     - Abrir modal y permitir actualizar campos.
     - Guardar cambios y ver notificación.

4. Rechazar (desde pending/accepted)
   - Al presionar "No contratar", ingresar motivo y confirmar.
   - Debe cambiar a status = rejected, ocultar botón "Contratar y vincular".
   - Si existía cita: al abrir el modal, los campos deben estar deshabilitados (solo "Cerrar").

5. Contratar (accepted o con cita, pero no rejected/hired)
   - Si status = accepted o existe cita y no está rejected/hired:
     - Debe mostrarse el botón "Contratar y vincular".
     - Al presionar, navegar a la pantalla de vinculación.

6. Estados rechazado/contratado con cita existente
   - En ambos casos, al abrir la cita debe estar en solo lectura.
   - No debe ofrecer opción de Guardar/Actualizar.

## 4) Admin (Blade)

Vistas relevantes: `resources/views/admin/ofertas/*.blade.php`.

Objetivo de pruebas en Admin:
- Verificar que el estado del postulante se visualiza correctamente en las pantallas administrativas.
- Si el Admin provee acciones para gestionar citas/contratación, validar que:
  - No sea posible contratar a un postulante con estado rejected o hired.
  - Si hay formulario/modal de cita en Admin, aplicar la misma restricción: rejected/hired en solo lectura.

Notas:
- Si no existe edición de citas desde Admin, basta con verificar coherencia de estados y que no existan acciones que contradigan las reglas (ej. contratar un rechazado).
- Recomendación de backend (ver siguiente sección) asegura que aunque el Admin o algún cliente intente forzar la acción, el servidor lo bloquee.

## 5) Validaciones recomendadas en Backend (Laravel)

Implementado:
- Bloqueo en edición/creación de citas cuando el postulante está en estado rejected o hired.
  - Endpoint afectado: `POST /api/v1/oferta/oferta_cita_pcd` (OfertaApiController@updateOfertaCitaPcd)
  - Si la última postulación (por oferta y persona) tiene estado `rejected` o `hired`, responde 422 y no guarda.
- Bloqueo opcional en vinculación (contratación) cuando se indique explícitamente la oferta en la petición.
  - Endpoint afectado: `POST /api/v1/positions/linked` (PositionsApiController@linked)
  - Si el request incluye `ofert_id` y `personas_discapacidad_id`, y la última postulación tiene estado `rejected` o `hired`, responde 422 y no vincula.

Notas:
- La validación de vinculación es opt-in (requiere `ofert_id` en el request) para no romper clientes existentes que no pasan contexto de oferta.

Casos de aceptación backend:
- Dado `ofert_id` y `personas_discapacidad_id` con postulación `rejected/hired`, al invocar `oferta/oferta_cita_pcd` devuelve 422 y no modifica datos.
- Dado `ofert_id` y `personas_discapacidad_id` con postulación `rejected/hired`, al invocar `positions/linked` (incluyendo `ofert_id` en el body) devuelve 422 y no realiza la vinculación.

## 6) Datos y configuración de prueba

- Oferta con al menos 3 postulantes para cubrir estados: pending, accepted con cita, rejected con cita.
- Empresa (usuario business) con sesión iniciada para validar el flujo en Vue.
- Admin con permisos para visualizar la oferta y los postulantes en Blade.

## 7) Resumen

- Los estados controlan la visibilidad y edición de acciones en la UI.
- Rejected/Hired: no se puede contratar; la cita (si existe) es solo lectura.
- Accepted: crear/editar cita y posibilidad de contratar.
- Backend debe reforzar las reglas para evitar inconsistencias aún si se intenta forzar por API.
