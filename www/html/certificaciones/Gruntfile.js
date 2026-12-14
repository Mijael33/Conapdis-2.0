/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
module.exports = function (grunt) {
    // Project configuration.
    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),

        clean: {
            build: ['dist']
        },

        copy: {
            main: {
                files: [
                    // Copia HTML y favicon
                    {expand: true, cwd: 'app/', src: ['index.html', 'imprimircertificado.html', 'favicon.ico'], dest: 'dist/'},
                    // Copia imágenes
                    {expand: true, cwd: 'app/img', src: ['**'], dest: 'dist/img'},
                    // Copia fuentes de vendor y bower
                    {expand: true, cwd: 'app/vendor/rdash-ui/dist/fonts', src: ['**'], dest: 'dist/fonts'},
                    {expand: true, cwd: 'app/bower_components/bootstrap/dist/fonts', src: ['**'], dest: 'dist/fonts'},
                    {expand: true, cwd: 'app/bower_components/font-awesome/fonts', src: ['**'], dest: 'dist/fonts'},
                    {expand: true, cwd: 'app/bower_components/material-design-icons/iconfont', src: ['**'], dest: 'dist/iconfont'},
                    // Copia templates si existen
                    {expand: true, cwd: 'app/templates', src: ['**'], dest: 'dist/templates', noErrorOnMissing: true},
                    // Copia carpetas de módulos y sus archivos JS
                    {expand: true, cwd: 'app/master', src: ['**'], dest: 'dist/master'},
                    {expand: true, cwd: 'app/personas', src: ['**'], dest: 'dist/personas'},
                    {expand: true, cwd: 'app/seguridad', src: ['**'], dest: 'dist/seguridad'},
                    {expand: true, cwd: 'app/empresas', src: ['**'], dest: 'dist/empresas'},
                    {expand: true, cwd: 'app/catalogo', src: ['**'], dest: 'dist/catalogo'},
                    {expand: true, cwd: 'app/certificar', src: ['**'], dest: 'dist/certificar', createEmptyFiles: true},
                    {expand: true, cwd: 'app/dashboard', src: ['**'], dest: 'dist/dashboard'},
                    {expand: true, cwd: 'app/jornada', src: ['**'], dest: 'dist/jornada'},
                    {expand: true, cwd: 'app/medico', src: ['**'], dest: 'dist/medico'},
                    {expand: true, cwd: 'app/ong', src: ['**'], dest: 'dist/ong'},
                    {expand: true, cwd: 'app/reportes', src: ['**'], dest: 'dist/reportes'},
                    {expand: true, cwd: 'app/routes', src: ['**'], dest: 'dist/routes'},
                    {expand: true, cwd: 'app/lib', src: ['**'], dest: 'dist/lib'},
                    // Copia archivos JS personalizados
                    {expand: true, cwd: 'app/js', src: ['file-model.js'], dest: 'dist/js', noErrorOnMissing: true},
                    {expand: true, cwd: 'app/js', src: ['FileSaver.js'], dest: 'dist/js', noErrorOnMissing: true},
                    // Copy sentry init helper and webcam directive wrapper so index.html can load them directly
                    {expand: true, cwd: 'app/js', src: ['sentry-init.js'], dest: 'dist/js', noErrorOnMissing: true},
                    {expand: true, cwd: 'app/js/directives', src: ['webcam.js'], dest: 'dist/js/directives', noErrorOnMissing: true},
                    {expand: true, cwd: 'app/js/ng-currency-mask-master/dist', src: ['ng-currency-mask.js'], dest: 'dist/js/ng-currency-mask-master/dist', noErrorOnMissing: true},
                    // Copy module-specific or page-specific CSS referenced directly in templates
                    {expand: true, cwd: 'app/css', src: ['style.css'], dest: 'dist/css/', noErrorOnMissing: true},
                ],
                options: {
                    mode: true
                }
            },
            libs: {
                files: [
                    // JS de terceros
                    {expand: true, cwd: 'app/bower_components/jquery/dist', src: ['jquery.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular', src: ['angular.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-route', src: ['angular-route.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-ui-router/release', src: ['angular-ui-router.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/bootstrap/dist/js', src: ['bootstrap.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-bootstrap', src: ['ui-bootstrap-tpls.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-cookies', src: ['angular-cookies.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/satellizer/dist', src: ['satellizer.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-ui-grid', src: ['ui-grid.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-ui-grid', src: ['*.woff', '*.ttf', '*.eot', '*.svg'], dest: 'dist/fonts/'},
                    {expand: true, cwd: 'app/bower_components/angular-aria', src: ['angular-aria.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-animate', src: ['angular-animate.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-jquery/dist', src: ['angular-jquery.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-material', src: ['angular-material.min.js'], dest: 'dist/js/'},
                    // WebcamJS sits in bower_components/webcamjs and provides webcam.js
                    {expand: true, cwd: 'app/bower_components/webcamjs', src: ['webcam.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/ng-file-upload', src: ['ng-file-upload.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/ng-file-upload-shim', src: ['ng-file-upload-shim.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/pdfmake/build', src: ['pdfmake.min.js','vfs_fonts.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-base64', src: ['angular-base64.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/moment/min', src: ['moment.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-moment', src: ['angular-moment.min.js'], dest: 'dist/js/'},
                    // CSS de terceros
                    {expand: true, cwd: 'app/bower_components/bootstrap/dist/css', src: ['bootstrap.min.css'], dest: 'dist/css/'},
                    {expand: true, cwd: 'app/bower_components/font-awesome/css', src: ['font-awesome.min.css'], dest: 'dist/css/'},
                    {expand: true, cwd: 'app/vendor/rdash-ui/dist/css', src: ['rdash.css'], dest: 'dist/css/'},
                    {expand: true, cwd: 'app/bower_components/angular-material', src: ['angular-material.min.css'], dest: 'dist/css/'},
                    {expand: true, cwd: 'app/bower_components/material-design-icons/iconfont', src: ['material-icons.css'], dest: 'dist/iconfont/'},
                    {expand: true, cwd: 'app/bower_components/angular-ui-grid', src: ['ui-grid.min.css'], dest: 'dist/css/'},
                    {expand: true, cwd: 'app/bower_components/selectize/dist/css', src: ['selectize.default.css'], dest: 'dist/css/'},
                    {expand: true, cwd: 'app/bower_components/angular-translate', src: ['angular-translate.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-sanitize', src: ['angular-sanitize.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-ui-select/dist', src: ['select.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/ngMask/dist', src: ['ngMask.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/chart.js/dist', src: ['Chart.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/angular-chart.js/dist', src: ['angular-chart.min.js'], dest: 'dist/js/'},
                    {expand: true, cwd: 'app/bower_components/selectize/dist/js/standalone', src: ['selectize.min.js'], dest: 'dist/js/'},
                    // angular-selectize2 package provides a 'selectize.js' file in its dist/ folder.
                    // Copy it into dist/js and also provide an explicitly named angular-selectize.js target
                    {expand: true, cwd: 'app/bower_components/angular-selectize2/dist', src: ['selectize.js'], dest: 'dist/js/'},
                    {src: 'app/bower_components/angular-selectize2/dist/selectize.js', dest: 'dist/js/angular-selectize.js'}
                ]
            }
        },

        concat: {
            js: {
                src: [
                    'app/app.js',
                    'app/AppCtrl.js',
                    'app/js/file-model.js',
                    'app/js/FileSaver.js',
                    'app/js/controllers/*.js',
                    'app/js/directives/*.js',
                    // Agrega aquí otros scripts propios si es necesario
                ],
                dest: 'dist/js/app.concat.js'
            },
            css: {
                src: [
                    // Corrige la ruta: el archivo está bajo app/css y no en app/
                    'app/css/style.css',
                    'app/css/app.css',
                    // Agrega aquí otros CSS propios si es necesario
                ],
                dest: 'dist/css/app.concat.css'
            }
        },

        uglify: {
            js: {
                files: {
                    'dist/js/app.min.js': ['dist/js/app.concat.js']
                }
            }
        },

        cssmin: {
            css: {
                files: {
                    'dist/css/app.min.css': ['dist/css/app.concat.css']
                }
            }
        }
    });

    grunt.loadNpmTasks('grunt-contrib-clean');
    grunt.loadNpmTasks('grunt-contrib-copy');
    grunt.loadNpmTasks('grunt-contrib-concat');
    grunt.loadNpmTasks('grunt-contrib-uglify');
    grunt.loadNpmTasks('grunt-contrib-cssmin');
    grunt.loadNpmTasks('grunt-text-replace');

    grunt.registerTask('default', [
        'clean',
        'copy:main',
        'concat',
        'uglify',
        'cssmin',
        'copy:libs',
        'replace:indexpaths',
        'copy:uiGridFonts'
    ]);
    grunt.config.merge({
        copy: {
            uiGridFonts: {
                files: [
                    // Put ui-grid fonts under dist/css/fonts so paths like css/fonts/ui-grid.woff resolve
                    {expand: true, cwd: 'app/bower_components/angular-ui-grid', src: ['ui-grid.woff', 'ui-grid.ttf'], dest: 'dist/css/fonts/'}
                ]
            }
        }
    });

    grunt.config.merge({
        replace: {
            indexpaths: {
                src: ['dist/index.html'],
                overwrite: true,
                replacements: [
                    // JS
                    { from: /bower_components\/jquery\/dist\/jquery\.min\.js/g, to: 'js/jquery.min.js' },
                    { from: /bower_components\/angular\/angular\.min\.js/g, to: 'js/angular.min.js' },
                    { from: /bower_components\/angular-route\/angular-route\.min\.js/g, to: 'js/angular-route.min.js' },
                    { from: /bower_components\/angular-ui-router\/release\/angular-ui-router\.min\.js/g, to: 'js/angular-ui-router.min.js' },
                    { from: /bower_components\/bootstrap\/dist\/js\/bootstrap\.min\.js/g, to: 'js/bootstrap.min.js' },
                    { from: /bower_components\/angular-bootstrap\/ui-bootstrap-tpls\.min\.js/g, to: 'js/ui-bootstrap-tpls.min.js' },
                    { from: /bower_components\/angular-cookies\/angular-cookies\.min\.js/g, to: 'js/angular-cookies.min.js' },
                    { from: /bower_components\/satellizer\/dist\/satellizer\.min\.js/g, to: 'js/satellizer.min.js' },
                    { from: /bower_components\/angular-ui-grid\/ui-grid\.min\.js/g, to: 'js/ui-grid.min.js' },
                    { from: /bower_components\/angular-aria\/angular-aria\.min\.js/g, to: 'js/angular-aria.min.js' },
                    { from: /bower_components\/angular-animate\/angular-animate\.min\.js/g, to: 'js/angular-animate.min.js' },
                    { from: /bower_components\/angular-jquery\/dist\/angular-jquery\.min\.js/g, to: 'js/angular-jquery.min.js' },
                    { from: /bower_components\/angular-material\/angular-material\.min\.js/g, to: 'js/angular-material.min.js' },
                    // Normalize absolute /dist/ paths to relative ones so dist/index.html works when served from dist/
                    { from: /\/dist\/js\//g, to: 'js/' },
                    { from: /\/dist\/css\//g, to: 'css/' },
                    { from: /\/dist\/iconfont\//g, to: 'iconfont/' },
                    { from: /bower_components\/webcam\/app\/scripts\/webcam\.js/g, to: 'js/webcam.js' },
                    { from: /bower_components\/webcamjs\/webcam\.js/g, to: 'js/webcam.js' },
                    { from: /bower_components\/ng-file-upload\/ng-file-upload\.min\.js/g, to: 'js/ng-file-upload.min.js' },
                    { from: /bower_components\/ng-file-upload-shim\/ng-file-upload-shim\.min\.js/g, to: 'js/ng-file-upload-shim.min.js' },
                    { from: /bower_components\/pdfmake\/build\/pdfmake\.min\.js/g, to: 'js/pdfmake.min.js' },
                    { from: /bower_components\/pdfmake\/build\/vfs_fonts\.js/g, to: 'js/vfs_fonts.js' },
                    { from: /bower_components\/angular-base64\/angular-base64\.js/g, to: 'js/angular-base64.js' },
                    { from: /bower_components\/moment\/min\/moment\.min\.js/g, to: 'js/moment.min.js' },
                    { from: /bower_components\/angular-moment\/angular-moment\.min\.js/g, to: 'js/angular-moment.min.js' },
                    // CSS
                    { from: /bower_components\/bootstrap\/dist\/css\/bootstrap\.min\.css/g, to: 'css/bootstrap.min.css' },
                    { from: /bower_components\/font-awesome\/css\/font-awesome\.min\.css/g, to: 'css/font-awesome.min.css' },
                    { from: /vendor\/rdash-ui\/dist\/css\/rdash\.css/g, to: 'css/rdash.css' },
                    { from: /bower_components\/angular-material\/angular-material\.min\.css/g, to: 'css/angular-material.min.css' },
                    { from: /bower_components\/material-design-icons\/iconfont\/material-icons\.css/g, to: 'iconfont/material-icons.css' },
                    { from: /bower_components\/angular-ui-grid\/ui-grid\.min\.css/g, to: 'css/ui-grid.min.css' },
                    { from: /bower_components\/selectize\/dist\/css\/selectize\.default\.css/g, to: 'css/selectize.default.css' },
                    { from: /bower_components\/angular-translate\/angular-translate\.min\.js/g, to: 'js/angular-translate.min.js' },
                    { from: /bower_components\/angular-sanitize\/angular-sanitize\.min\.js/g, to: 'js/angular-sanitize.min.js' },
                    { from: /bower_components\/angular-ui-select\/dist\/select\.min\.js/g, to: 'js/select.min.js' },
                    { from: /bower_components\/ngMask\/dist\/ngMask\.min\.js/g, to: 'js/ngMask.min.js' },
                    { from: /bower_components\/chart\.js\/dist\/Chart\.min\.js/g, to: 'js/Chart.min.js' },
                    { from: /bower_components\/angular-chart\.js\/dist\/angular-chart\.min\.js/g, to: 'js/angular-chart.min.js' },
                    { from: /bower_components\/selectize\/dist\/js\/standalone\/selectize\.min\.js/g, to: 'js/selectize.min.js' },
                    { from: /bower_components\/angular-selectize2\/dist\/angular-selectize\.js/g, to: 'js/angular-selectize.js' },
                    // favicon
                    { from: /\{\{\s*asset\('favicon\.ico'\)\s*\}\}/g, to: 'favicon.ico' },
                    // CSS
                    { from: /css\/app\.css/g, to: 'css/app.min.css' },
                    // Agrega aquí más reemplazos según tus librerías
                ]
            }
        }
    });
};
