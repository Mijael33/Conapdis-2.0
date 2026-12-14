# Laravel Bancamiga PM

Este package permite integrar la pasarela de pago móvil de Bancamiga en Laravel.

## Instalación

1. Agrega el repositorio al `composer.json` de tu proyecto principal:

```
"repositories": [
    {
        "type": "path",
        "url": "packages/eulehdd/laravel-bancamiga-pm"
    }
]
```

2. Ejecuta:

```
composer require eulehdd/laravel-bancamiga-pm:@dev
```

3. Publica el archivo de configuración:

```
php artisan vendor:publish --tag=config
```

4. Agrega a tu `.env`:

```
BANCAMIGA_HOST=https://api.bancamiga.com
BANCAMIGA_DNI=J500969920
BANCAMIGA_PASS=claveSeguraYUnica2025
BANCAMIGA_ACCESS_TOKEN=
BANCAMIGA_REFRESH_TOKEN=
```

## Endpoints Webhook

El package expone el endpoint `/api/bancamiga/webhook` para recibir notificaciones automáticas de pagos.

---
Desarrollado por EuleHDD 🚀
