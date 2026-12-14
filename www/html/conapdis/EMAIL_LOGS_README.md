# Historial de Correos (Email Logs)

Este módulo registra todos los correos electrónicos salientes del sistema para auditoría, control operativo, seguimiento y estadísticas. Cada envío queda asociado al usuario autenticado y a su módulo/gerencia (`modulo_id` en `fos_user`).

## ¿Qué se registra?
- Asunto del correo
- Destinatarios (To, CC, BCC)
- Estado del envío: `sending` | `sent` | `failed`
- Transport/driver de correo configurado
- Fechas de envío y/o fallo (`sent_at`, `failed_at`)
- Error en caso de fallo
- Usuario que originó el envío (`user_id`)
- Módulo/Gerencia del usuario (`modulo_id`)
- ID del mensaje (`message_id`) cuando el transport lo expone
- Copia HTML del correo (cuando aplica), almacenada en `storage/app/email-logs/`

> Nota: El `modulo_id` se toma del usuario autenticado (tabla `fos_user`) en el momento de disparar el envío; no se usan reglas por rutas.

## Dónde verlo en el panel
- Lista: `GET /admin/email-logs`
- Detalle: `GET /admin/email-logs/{id}`
- Ver HTML: `GET /admin/email-logs/{id}/html`

Estas rutas están dentro del grupo Admin existente, protegidas por los mismos middleware (ej. `auth`, `admin`, `2fa`, `log.presidenta`).

## Filtros disponibles
- Estado: `sending`, `sent`, `failed`
- Módulo/Gerencia (`modulo_id`)
- Rango de fechas (`Desde` / `Hasta` sobre `created_at`)

La lista muestra además contadores rápidos (Enviando / Enviados / Fallidos) basados en los filtros aplicados.

## Vista de detalle
- Muestra metadatos completos del envío
- Si existe snapshot HTML, botón “Ver HTML” abre el contenido (servido desde storage, sin exponerlo públicamente)

## Cómo funciona internamente
- Un suscriptor de eventos de correo (Mail) escucha:
  - `MessageSending`: crea el registro con estado `sending`, asigna `user_id` y `modulo_id`, guarda destinatarios y asunto.
  - `MessageSent`: marca `sent`, registra `message_id` y guarda una copia HTML (si aplica).
  - `JobFailed` (colas): si falla un mailable en cola, se marca el último `sending` como `failed` con el mensaje de error.
- Para correos “colgados” (nunca confirman `sent`), un comando marca como `failed` tras un umbral configurable.

## Comandos y programación
- Marcar colgados como fallidos (por defecto 30 minutos):

```powershell
php artisan email-logs:mark-stale
# Personalizar ventana de tiempo (minutos):
php artisan email-logs:mark-stale --minutes=45
```

- Tarea programada: se ejecuta cada 10 minutos automáticamente (definida en `app/Console/Kernel.php`).

## Requisitos previos / instalación
1) Migrar la tabla (ejecutar una sola vez):

```powershell
php artisan migrate
```

2) (Ya listo en el código) Suscriptor registrado en `App\Providers\EventServiceProvider::$subscribe`.

3) (Opcional) Enviar un correo de prueba para validar flujo:

```powershell
# Hay una ruta de prueba en desarrollo
# GET /send-test-email
# Abre la URL en el navegador para generar un envío sencillo
```

4) Ver registros en el panel:

```text
GET /admin/email-logs
```

## Buenas prácticas
- Usar colas para envíos masivos o altos volúmenes.
- Si usas throttling en tu proveedor SMTP, mantén la planificación de “colgados” (mark-stale) activa.
- Evitar datos sensibles en el asunto/cuerpo.

## Enlace de reenvío de certificado (control por `.env`)
- Base del enlace: configurada por `PRINT_URL` en `.env` y expuesta como `config('app.url_print')`.
- Plantilla del enlace en el correo: `${PRINT_URL}imprimir{personaId}`. Ejemplo: `https://app.conapdis.gob.ve:8087/#!/imprimir123`.
- Producción sin `/app` y con HTTPS:
  - `PRINT_URL=https://app.conapdis.gob.ve:8087/#!/`
- Desarrollo local con `/app`:
  - `PRINT_URL=http://certificaciones.test/app/#!/`
- Archivo que usa esta configuración: `resources/views/emails/reenvio_certificado.blade.php`.

## Seguridad y acceso
- Acceso restringido al grupo Admin existente (hereda sus middleware y políticas).
- Los snapshots HTML viven en `storage/app/email-logs/` y se sirven mediante un endpoint controlado (no público).

## Solución de problemas
- “No aparecen registros”: confirma que la migración está aplicada y que el suscriptor esté registrado (EventServiceProvider). Verifica que realmente se esté ejecutando un `Mail::send()`/`Mailable` en tu flujo.
- “HTML vacío o no disponible”: el correo puede ser solo texto (no HTML) o el transport no expone cuerpo HTML. Aun así, el envío queda registrado.
- “Muchos ‘sending’ y pocos ‘sent’”: revisa configuración SMTP/transport y la cola de jobs. El comando `email-logs:mark-stale` limpia colgados automáticamente.
- “Sin `modulo_id`”: asegúrate de que el usuario (`fos_user`) tenga asignado su `modulo_id`.

## Campos principales de `email_logs`
- `message_uuid` (string, único) – correlación interna
- `message_id` (string, nullable) – provisto por el transport
- `subject` (string, nullable)
- `to`, `cc`, `bcc` (JSON)
- `status` (string) – `sending|sent|failed`
- `error` (text, nullable)
- `user_id` (bigint, nullable)
- `modulo_id` (bigint, nullable)
- `transport` (string, nullable)
- `sent_at`, `failed_at` (timestamp, nullable)
- `html_path` (string, nullable) – ruta relativa en `storage/app`
- `created_at`, `updated_at`

## Extensiones posibles (opcionales)
- Agregar un ítem al menú Admin que apunte a “Historial de Correos”.
- Exportación CSV/Excel desde la lista filtrada.
- Búsqueda por destinatario/asunto.
- Botón “Reenviar” con política de reintento controlada.

---

Para dudas o mejoras, abre un ticket interno indicando URL, filtros aplicados y, si es posible, el `message_uuid` o `id` del log.