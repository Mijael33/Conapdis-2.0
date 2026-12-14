const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
     .js('resources/js/dashboard/super_admin.js', 'public/js/dashboard')
     .js('resources/js/dashboard/gerente_gestion.js', 'public/js/dashboard')
     .js('resources/js/dashboard/gerente_fiscalizacion.js', 'public/js/dashboard')
     .postCss('resources/css/app.css', 'public/css', [
          //
     ])
     .sourceMaps()
     .version();
