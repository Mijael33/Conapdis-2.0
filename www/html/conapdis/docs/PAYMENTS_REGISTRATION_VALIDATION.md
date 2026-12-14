# Validación de Registro y Pagos (Frontend + API)

Este documento explica cómo el frontend valida que los usuarios empresa tengan su registro/pagos al día, los endpoints involucrados, y el flujo de bloqueo/redirección.

---

## Objetivo
- Bloquear el acceso a la mayoría de las rutas cuando el registro único de la empresa esté pendiente de pago, permitiendo únicamente el Centro de Pagos y la salida de sesión.
- Consultar el estado real en backend para evitar inconsistencias y mantener la UX clara.

---

## Frontend (Vue 2)

- Ubicación del guard/middleware: `src/router/index.ts`.
- Cliente HTTP: `src/utils/http.ts` (configura `URL`/`URLBASE` y crea instancias Axios `http`/`get_http`).
- Módulo pagos: `src/store/modules/paymentModule.ts` (procesa pagos y refresca estado local `_pending_registration`).

### Rutas permitidas cuando hay registro pendiente
- Permitidas: `paymentcenter`, `Login`, `Logout`.
- Todas las demás rutas con sesión activa se redirigen a `paymentcenter` con `?notice=pending`.

### Cómo detecta “pendiente”
- Función `isRegistrationPending()` en `src/router/index.ts`:
  - Primero consulta: `GET /payments/registration-status/{bussines.id}`.
    - Se espera un objeto con `pending: boolean`.
  - Fallback si no viene `pending`: `GET /payments/pending/{bussines.id}`.
    - Considera “pendiente” si existe algún pago del tipo `App\Models\SingleRegistration` cuyo `status` NO esté en:
      - `paid`, `pagado`, `processed`, `procesada`, `completed`, `completado`.
- En caso de error de red/autorización, por seguridad no bloquea (retorna `false`).

### Flags y almacenamiento local
- `storageData.set('_pending_registration', boolean)`: mantiene el estado de bloqueo en el cliente.
- `storageData.get('_bussines')`: se usa para obtener el `id` de la empresa y consultar el estado.

### Base URL
- `src/utils/http.ts` define:
  - Local: `http://conapdis.test/api/v1`.
  - Producción (comentado): `https://web.conapdis.gob.ve/api/v1`.
- Ajusta `URL`/`URLBASE` según entorno para que `get_http` apunte a la API correcta.

---

## Backend (API de Pagos)

- Controlador: `app/Http/Controllers/Api/V1/Admin/PaymentApiController.php`.
- Endpoints utilizados por el frontend:
  - `GET /api/v1/payments/registration-status/{empresaId}`
    - Contract esperado: `{ "pending": true|false }`.
    - Debe evaluar si hay algún pago de registro único sin completar.
  - `GET /api/v1/payments/pending/{empresaId}`
    - Lista pagos pendientes de la empresa. El guard filtra por `payable_type = App\Models\SingleRegistration` y estado no pagado.

### Ejemplos de respuesta
- Estado explícito:
```json
{
  "pending": true
}
```
- Listado de pagos (fallback):
```json
[
  { "payable_type": "App\\Models\\SingleRegistration", "status": "pending" },
  { "payable_type": "App\\Models\\Other", "status": "paid" }
]
```

---

## Runbook de pruebas

1) Autenticarse en el frontend y asegurar que existe `_bussines` con `id` en storage.
2) Probar estado desde consola/cURL:
```bash
# Producción
curl -H "Authorization: Bearer <TOKEN>" \
  https://web.conapdis.gob.ve/api/v1/payments/registration-status/<EMPRESA_ID>

curl -H "Authorization: Bearer <TOKEN>" \
  https://web.conapdis.gob.ve/api/v1/payments/pending/<EMPRESA_ID>
```
3) Navegar a una ruta no permitida (p. ej. Dashboard) con registro pendiente:
   - Debe redirigir a `paymentcenter?notice=pending`.
4) Completar el pago en `PaymentCenter`:
   - `paymentModule.processPayment()` refresca `_pending_registration` y revalida con `/payments/pending/{id}`.
   - Al completar, el guard permite navegar al resto de rutas.

---

## Troubleshooting
- Si el guard no consulta correctamente:
  - Verifica `URL`/`URLBASE` en `src/utils/http.ts` (debe apuntar al entorno activo).
  - Confirmar que existe `_token` y `_bussines.id` en storage.
  - Revisar CORS/credenciales (`axios.defaults.withCredentials = true`).
- Si `registration-status` no retorna `{pending}`:
  - Asegura el contrato en el controlador backend o deja activo el fallback de `pending/{id}`.
- Si tras pagar sigue bloqueado:
  - `paymentModule.processPayment()` fuerza un re-check; valida que el backend marque el pago como `paid/processed/completed`.

---

## Referencias de código
- Router guard: `conapdis_frontend/src/router/index.ts`
- Cliente HTTP y baseURLs: `conapdis_frontend/src/utils/http.ts`
- Módulo pagos (post pago y refresh de estado): `conapdis_frontend/src/store/modules/paymentModule.ts`
- API Controller: `conapdis/app/Http/Controllers/Api/V1/Admin/PaymentApiController.php`
