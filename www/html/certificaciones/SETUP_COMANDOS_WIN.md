# Puesta en marcha del proyecto "certificaciones" en Windows (Laragon)

Este proyecto tiene una app AngularJS legacy bajo `/app` y un build estático bajo `/dist`.
Para evitar errores 404 de dependencias (bower), dejamos `/app/index.html` consumiendo los assets compilados de `/dist`.

## Requisitos
- Laragon o Apache/Nginx con DocumentRoot apuntando a `C:\laragon2\www` (o equivalente) y un host local:
  - Dominio: `certificaciones.test`
  - Raíz del sitio: `C:\laragon2\www\certificaciones` (asegúrate de que `/app` y `/dist` sean accesibles)
- Git
- Node.js (opcional para reconstruir `dist`)

## Primer arranque (sin reconstruir)
No hace falta instalar Bower. Simplemente abre:
- `http://certificaciones.test/app/#!/login`
- Alternativa (build): `http://certificaciones.test/dist/#!/login`

> Si no carga, confirma que `/dist/js/angular.min.js` responde 200: `http://certificaciones.test/dist/js/angular.min.js`

## Reconstruir dependencias (opcional, sólo si cambias la app)
Si necesitas reinstalar dependencias legacy o regenerar `dist`:

```powershell
# 1) Clonar el repo
cd C:\laragon2\www
git clone https://github.com/eulemis/certificaciones.git
cd certificaciones

# 2) Instalar npm (trae bower local)
npm install

# 3) Limpiar bower cache e instalar dependencias (por si hay corrupción)
# Nota: Bower está deprecado; estos pasos sólo si es estrictamente necesario.
npx bower cache clean
npx bower install --force

# 4) (Opcional) Copiar bower_components a /app si alguna vez se necesitan rutas directas
robocopy .\bower_components .\app\bower_components /E

# 5) Levantar (sólo navegación estática; no hay servidor Node requerido)
# Abre en el navegador: http://certificaciones.test/app/#!/login
```

## Notas
- Los assets de vendor en `app/index.html` ahora referencian a `/dist/css` y `/dist/js` para garantizar carga sin 404.
- No subas `node_modules/` ni `app/bower_components/`. Ya están en `.gitignore`.
- Configuración de API en `app/master/config.js` o `dist/master/config.js` según el entorno.
