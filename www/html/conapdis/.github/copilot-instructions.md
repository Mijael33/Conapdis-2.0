# AI Guide: Conapdis (Laravel)

Purpose: Make AI agents productive fast in this Laravel app by documenting key architecture, workflows, and project-specific conventions.

## Big Picture
- Laravel monolith with admin and user modules. Notable subsystems:
  - Dynamic Reports Viewer: controller, service, Excel/PDF exports.
  - PDF rendering with shared header/footer partials sourced from Settings.
  - Email Logs module: event-subscribed auditing of all outbound mails.
- Assets built with Laravel Mix; multiple dashboard bundles emitted to `public/js`.

## Key Components
- Controller: app/Http/Controllers/ReportesController.php (viewer + export endpoints)
- Service: app/Services/ReportService.php (query building, filtering, export helpers)
- Export: app/Exports/DynamicReportExport.php (Laravel Excel)
- Views: resources/views/reportes/viewer.blade.php, resources/views/reportes/pdf.blade.php
- PDF partials: resources/views/admin/pdf/_pdf_header.blade.php, _pdf_footer.blade.php
- Email logs: provider subscription via App\Providers\EventServiceProvider::$subscribe

## Routes & Data Flow
- Viewer UI: GET /reportes → renders viewer with available reports (by `modulo_id`).
- Execute: POST /reportes/{id}/run → ReportesController delegates to ReportService.
- Export: GET /reportes/{id}/export/excel | /export/pdf → streaming via Excel/DomPDF.
- Admin CRUD (existing): /admin/reportes (index/create/edit/update/delete).
- Email Logs: /admin/email-logs, /admin/email-logs/{id}, /admin/email-logs/{id}/html.

## Developer Workflows
- PHP deps: `composer install`; env setup in `.env`.
- Migrations: `php artisan migrate` and targeted prod fixes like:
  - `php artisan migrate --path=database/migrations/production/2025_10_28_174435_fix_prod_schema.php`
- Seed menu (already run, but reference): `php artisan db:seed --class=ReportViewerMenuSeeder`.
- JS/CSS build (Laravel Mix):
  - Dev: `npm run dev` (aka `npm run development`)
  - Watch: `npm run watch` (or `watch-poll`)
  - Prod: `npm run prod`
- VS Code task available: "Copiar reporte-crud.js a public/js" (copies resources/js/reporte-crud.js → public/js).
- Email logs maintenance: `php artisan email-logs:mark-stale [--minutes=45]` (scheduled in Console\Kernel).

## Project Conventions
- PDFs must include shared partials:
  - Header: `@include('admin.pdf._pdf_header')`
  - Footer: `@include('admin.pdf._pdf_footer')`
  - Header asset path resolved by `Utilities::getPdfCintilloPath()`; fallback to `public/images/cabecera.png`.
- Report Viewer limits: default 50 rows; PDF max ~1000; Excel streams without hard cap.
- CSRF: meta tag in layout `<meta name="csrf-token" content="{{ csrf_token() }}">` and global `$.ajaxSetup`.
- Permissions: users see reports by their `modulo_id`; exports validate access.

## External Dependencies
- Excel: maatwebsite/excel (Laravel Excel).
- PDF: barryvdh/laravel-dompdf.

## Gotchas & Examples
- Ambiguous SQL columns fixed via normalization (see ReportService: `normalizeColumnName`).
- Asset outputs configured in `webpack.mix.js` (multiple dashboard bundles emitted).
- Logs and troubleshooting: use `storage/logs/laravel.log` and custom report logs where applicable.

Feedback: If any workflow (builds, seeds, migrations, or viewer exports) feels unclear, point to the file or route you’re working on and we’ll expand this guide.