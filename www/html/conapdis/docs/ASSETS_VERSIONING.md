# Dashboard JS externalization and cache busting

This project now serves each dashboard's JavaScript from compiled, versioned assets via Laravel Mix. This fixes recurring issues with inline JS (syntax errors, hard-to-debug stack traces) and prevents browser cache staleness after deployments.

## What changed

- Extracted large inline scripts from Blade views into `resources/js/dashboard/*.js`.
- Added Mix entries and enabled `.version()` and `.sourceMaps()` in `webpack.mix.js`.
- Introduced a Blade partial to include versioned assets: `resources/views/partials/mix_script.blade.php`.
- Replaced inline `<script>` blocks with: `@include('partials.mix_script', ['src' => 'js/dashboard/<file>.js'])`.

Affected dashboards so far:
- super_admin → `resources/js/dashboard/super_admin.js`
- gerente_gestion → `resources/js/dashboard/gerente_gestion.js`
- gerente_fiscalizacion → `resources/js/dashboard/gerente_fiscalizacion.js`

## How to add a new dashboard script

1) Create the JS file
- Path: `resources/js/dashboard/<name>.js`
- Wrap your code in an IIFE to avoid leaking globals and “Illegal return” errors:

```
(function(){
  // your dashboard code here
})();
```

- Guard optional libs and DOM lookups:
```
if (typeof echarts !== 'undefined') { /* ... */ }
var el = document.getElementById('grafica'); if (!el) return;
```

2) Register it in Mix
- Edit `webpack.mix.js` and add:
```
mix.js('resources/js/dashboard/<name>.js', 'public/js/dashboard')
```
- Keep `.version()` and `.sourceMaps()` enabled.

3) Include it in the Blade view
- Replace the inline script with:
```
@include('partials.mix_script', ['src' => 'js/dashboard/<name>.js'])
```
- Keep external CDN libs (ECharts, Highcharts, DataTables, XLSX, CountUp, etc.) loaded in the layout or the view, before the include.

4) Build assets
- Production build (recommended for deploy):
  - `npm run production`
- Dev build with watch (local):
  - `npm run dev`

5) Clear Laravel caches (if needed)
- Run the workspace task “Laravel clear caches” or equivalent artisan commands.

## Troubleshooting

- Script not updating in browser
  - Ensure Mix ran without errors and `mix-manifest.json` updated
  - Confirm the Blade uses `partials.mix_script` and not a hard-coded `<script src>`
  - Hard refresh: Ctrl+F5 (or clear browser cache)

- Console error: Illegal return statement
  - Remove any top-level `return` from scripts; wrap code in an IIFE `(function(){ ... })()`.

- Console error: library not defined (e.g., echarts)
  - Make sure the CDN for that library is included before your dashboard script.

- Source maps
  - Enabled by default to improve stack traces in Sentry; ensure production doesn’t expose sensitive inline code.

## Notes

- Keep AJAX endpoints unchanged to avoid breaking server routes.
- Prefer small, focused functions; check elements exist before using them.
- Consider adding ESLint for consistency in `resources/js/dashboard` (deferred for now).
