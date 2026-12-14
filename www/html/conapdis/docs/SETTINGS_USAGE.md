# Guía de Uso de Settings

Esta guía explica cómo agregar, modificar y consumir variables de configuración dinámicas almacenadas en la tabla `settings`.

## Objetivo
Permitir que ciertos valores de configuración (flags, límites, credenciales cifradas, textos personalizables) se gestionen desde la interfaz administrativa sin redeploy y con:
- Caché en memoria (reducción de queries).
- Cifrado automático para claves sensibles.
- Tipado básico (bool, int, arrays vía JSON).
- Preservación segura de secretos cuando se edita.

## Componentes Clave
- Modelo: `App\Models\Setting` (incluye eventos para limpiar caché y cifrar claves sensibles).
- Helper estático: `App\Helpers\Utilities` (métodos `get`, `set`, `getBool`, `getInt`, `getString`).
- Helpers globales: funciones `setting()`, `setting_bool()`, `setting_int()` disponibles en todo el proyecto.
- Vistas: `admin/settings` (edición con máscara para valores confidenciales).

## Convención de Claves Sensibles
Se consideran sensibles (se cifran automáticamente y se ocultan en listas) las claves que en su nombre contengan:
- `secret` (por ejemplo: `services.bancamiga.secret`)
- `token`
- `password`
- exactamente `app.key`

Al guardarse: el valor se cifra con `Crypt::encryptString` y se almacena con prefijo `{ENC}`; si el usuario deja el campo vacío en un edit para una clave sensible, se **preserva** el valor anterior.

## Crear una Nueva Configuración
1. Ir a: Panel Admin → Configuraciones.
2. Pulsar "Agregar".
3. Definir la clave siguiendo notación de puntos (ej: `features.reportes.enabled`).
4. Valor:
   - Texto simple: escribir directamente.
   - JSON (array/objeto): pegar algo como `{"max_items": 20, "modo": "estricto"}`.
   - Secreto: usar un nombre que cumpla convención (ej: `services.bancamiga.secret`); el formulario mostrará un campo tipo password y el valor no se revelará posteriormente.
5. Guardar.

## Editar una Configuración Existente
- Para claves normales: el valor se muestra (si es JSON, puedes editarlo directamente); al guardar se reemplaza.
- Para claves sensibles: el campo aparece vacío. Dejar vacío para mantener el secreto; escribir uno nuevo para reemplazarlo (se cifrará automáticamente).

## Consumir un Valor en Código
```php
// Lectura genérica con default
$modo = setting('features.modo_operacion', 'normal');

// Booleano tipado
if (setting_bool('features.reportes.enabled', false)) {
    // lógica cuando el flag está activo
}

// Entero
$limite = setting_int('reportes.max_items', 50);

// Array vía JSON
$configExtra = setting('reportes.extra', []); // Devuelve array si se guardó JSON
```

## Guardar/Actualizar desde Código
```php
use App\Helpers\Utilities;

// Guardar flag
Utilities::set('features.reportes.enabled', true);

// Guardar estructura (array se almacena como JSON)
Utilities::set('reportes.extra', ['max_pages' => 5, 'color' => 'azul']);

// Guardar secreto (cifrado automático)
Utilities::set('services.bancamiga.secret', 'valor-super-secreto');
```

> Después de `set`, la caché de esa clave se invalida, así que la siguiente llamada a `get/setting()` recargará desde DB.

## Tipado y Parsing
- Si el valor almacenado comienza con `{` o `[` y es JSON válido, `setting()` lo devuelve como `array` (decodificado).
- Si se almacenó `true`, `false`, `1`, `0`, puedes usar `setting_bool()` para interpretación robusta.
- Para números: `setting_int()` realiza cast seguro.

## Preguntas Frecuentes
**1. ¿Cómo defino un default global?**
Usa simplemente el segundo parámetro de `setting('clave', 'default')`. Para defaults más centralizados puedes crear un archivo `config/settings.php` y hacer tu propio wrapper, pero no es obligatorio.

**2. ¿Qué pasa si borro una clave usada en código?**
`setting('mi.clave', 'default')` devolverá el default. Evita excepciones.

**3. ¿Puedo migrar secretos existentes a este sistema?**
Sí: crea la clave sensible y pega el valor; se cifrará. Luego elimina la variable `.env` si no es necesaria. Procura documentar el cambio.

**4. ¿Cómo veo el valor real de un secreto?**
No se muestra en la UI por seguridad. Para inspección controlada puedes: `dd(setting('services.bancamiga.secret'));` en un entorno seguro (local/staging), nunca en producción en logs públicos.

**5. ¿Puedo invalidar toda la caché de settings?**
Puedes ejecutar: `php artisan cache:clear` o manualmente `Cache::flush()`. Las claves se reconstruyen bajo demanda.

## Buenas Prácticas
- Prefiere nombres jerárquicos (`modulo.submodulo.propiedad`).
- Evita guardar grandes blobs; si necesitas texto largo, considera otra entidad.
- No dupliques claves para el mismo concepto: reutiliza o documenta alias.
- Usa `Utilities::set` en jobs/seeders para poblar valores iniciales.
- Revisa logs ante errores de cifrado (se registra y se almacena el valor plano si falla, para no cortar operación).

## Integración Futura (Opcional)
Puedes crear un ServiceProvider que cargue un subset de settings y los refleje en `config()` con whitelist (ej: `config(['mail.from.address' => setting('mail.from.address', 'default@dominio.com')]);`). Mantén la lista pequeña y controlada.

## Troubleshooting
- Autoload error tras cambios: si Composer falla pero la clase `BancamigaServiceProvider` existe, revisa permisos o ruta del paquete en `composer.json` principal. Ejecute nuevamente `composer dump-autoload -o`.
- Valor aparece cifrado en DB (`{ENC}...`): es normal; se descifra automáticamente al leer con `setting()`.
- JSON inválido: se devolverá el string original; corrige el contenido en la UI.

---
Última actualización: {{ date('Y-m-d') }}
