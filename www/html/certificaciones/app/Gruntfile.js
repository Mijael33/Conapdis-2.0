/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
module.exports = function(grunt) {

  grunt.initConfig({
    concat: {           //Step 1
      css: {            //Step 2
        src: [
          "css/app.css", 
          "bower_components/bootstrap/dist/css/bootstrap.min.css",
          "bower_components/font-awesome/css/font-awesome.min.css",
          "vendor/rdash-ui/dist/css/rdash.css",
          "bower_components/angular-material/angular-material.min.css",
          "bower_components/material-design-icons/iconfont/material-icons.css",
          "bower_components/angular-ui-grid/ui-grid.min.css",
          "bower_components/selectize/dist/css/selectize.default.css"

        ],
        dest: 'build/css/app.css'
      },
      js : {
        src : [
          "bower_components/jquery/dist/jquery.min.js",
          'bower_components/angular/angular.min.js',
          'bower_components/angular-bootstrap/ui-bootstrap-tpls.min.js',
          'bower_components/angular-cookies/angular-cookies.min.js',
          'bower_components/angular-ui-router/release/angular-ui-router.min.js',
          'bower_components/satellizer/dist/satellizer.min.js',
          'bower_components/angular-ui-grid/ui-grid.min.js',
          'bower_components/angular-animate/angular-animate.min.js',
          'bower_components/angular-jquery/dist/angular-jquery.min.js',
          'bower_components/angular-material/angular-material.min.js',
          'bower_components/angular-route/angular-route.min.js',
          'bower_components/angular-aria/angular-aria.min.js',
          'bower_components/webcam/app/scripts/webcam.js',
          'bower_components/ng-file-upload/ng-file-upload.min.js',
          'bower_components/ng-file-upload-shim/ng-file-upload-shim.min.j',
          'bower_components/pdfmake/build/pdfmake.min.js',
          'bower_components/pdfmake/build/vfs_fonts.js',
          'bower_components/angular-base64/angular-base64.min.js',
          'bower_components/moment/min/moment.min.js',
          'bower_components/angular-moment/angular-moment.min.js',
          'bower_components/angular-translate/angular-translate.min.js',
          'bower_components/angular-sanitize/angular-sanitize.min.js',
          'bower_components/angular-ui-select/dist/select.min.js',
          'bower_components/ngMask/dist/ngMask.min.js',
          'bower_components/chart.js/dist/Chart.min.js',
          'bower_components/angular-chart.js/dist/angular-chart.min.js',
          'bower_components/selectize/dist/js/standalone/selectize.min.js',
          'bower_components/angular-selectize2/dist/angular-selectize.js',
          'master/master-module.js',
          'master/master-ctrl.js',
          'master/config.js',
          "routes/routes.js",
          "lib/mensajeservice.js",
          "lib/broadcastservice.js",    
          "seguridad/login.js",
          "seguridad/login-crtl.js",
          "seguridad/loginservice.js",
          "seguridad/aplicaciones-crtl.js",
          "seguridad/usuario.js",
          "seguridad/usuario-crtl.js",
          "seguridad/usuarioservice.js",
          "seguridad/modulo.js",
          "seguridad/modulo-crtl.js",
          "seguridad/moduloservice.js",
          "seguridad/role.js",
          "seguridad/role-crtl.js",
          "seguridad/roleservice.js",


          "personas/persona.js",
          "personas/persona-crtl.js",
          "personas/personaservice.js",

    "certificar/certificar.js",
    "certificar/certificar-crtl.js",
    "certificar/certificarservice.js",

    "empresas/empresa.js",
    "empresas/empresa-crtl.js",
    "empresas/empresa-crtl-registro.js",

    "empresas/empresaservice.js",

    "empresas/vincular.js",
    "empresas/vincular-crtl.js",
    "empresas/vincularservice.js",

    "empresas/declaracion.js",
    "empresas/declaracion-crtl.js",
    "empresas/declaracionsevice.js",
 
   "dashboard/dashboard.js",  
    "dashboard/dashboard-crtl.js",
    "dashboard/dashboardservice.js",


    "catalogo/catalogo.js",
    "catalogo/catalogo-crtl.js",
    

    "catalogo/discapacidadgeneral.js",
    "catalogo/discapacidadgeneral-crtl.js",

    "catalogo/discapacidadespecifica.js",
    "catalogo/discapacidadespecifical-crtl.js",

    "catalogo/afectacion.js",
    "catalogo/afectacion-crtl.js",

    "catalogo/condicion.js",
    "catalogo/condicion-crtl.js",

    "catalogo/localizacion.js",
    "catalogo/localizacion-crtl.js",

    "catalogo/estado.js",
    "catalogo/estado-crtl.js",

    "catalogo/municipio.js",
    "catalogo/municipio-crtl.js",

    "catalogo/parroquia.js",
    "catalogo/parroquia-crtl.js",

    "catalogo/sector.js",
    "catalogo/sector-crtl.js",

    "catalogo/unidadRegistro.js",
    "catalogo/unidadRegistro-crtl.js",

    "catalogo/especialidad.js",
    "catalogo/especialidad-crtl.js",

    "catalogo/causasespecifica.js",
    "catalogo/causaespecifica-crtl.js",

    "jornada/jornada.js",
    "jornada/jornada-crtl.js",
    "jornada/jornadaservice.js",

    "medico/medico.js",
    "medico/medico-crtl.js",
    "medico/medicoservice.js",

    "reportes/personasreportes.js",
    "reportes/personasreportes-crtl.js",
    "reportes/personasreportesservice.js",

    "certificar/reenviar.js",
    "certificar/reenviar-crtl.js",


    "certificar/imprimir.js",
    "certificar/imprimir-crtl.js",

    "seguridad/ventanaverificacionqr-ctrl.js",

    "js/ng-currency-mask-master/dist/ng-currency-mask.js",

    "master/masterservice.js",


    "catalogo/catalogoservice.js"

        ],
        dest : 'build/js/app.js'
      }
    },
    cssmin : {                                //Step 1
        css:{
            src: 'build/css/app.css',
            dest: 'build/css/app.min.css'
        }
    },
    uglify: {     //Step 1
        js: {
            files: {
                'build/js/app.min.js': ['build/js/app.js']
            }
        },
        options: {
          mangle: false
        }
    },
    processhtml : {   //Step 1
      dist: {
        files : {
          'build/index.html' : 'index.html',
          'build/seguridad/login.html' : 'seguridad/login.html',
          'build/seguridad/aplicaciones.html' : 'seguridad/aplicaciones.html',
          'build/seguridad/modulo.html' : 'seguridad/modulo.html',
          'build/seguridad/moduloeditar.html' : 'seguridad/moduloeditar.html',
          'build/seguridad/moduloindex.html' : 'seguridad/moduloindex.html',
          'build/seguridad/perfil.html' : 'seguridad/perfil.html',
          'build/seguridad/rolesindex.html' : 'seguridad/rolesindex.html',
          'build/seguridad/usuario.html' : 'seguridad/usuario.html',
          'build/seguridad/usuarioeditar.html' : 'seguridad/usuarioeditar.html',
          'build/seguridad/usuarioindex.html' : 'seguridad/usuarioindex.html',
          'build/seguridad/ventaverificacionqr.html' : 'seguridad/ventaverificacionqr.html',

          'build/catalogo/afectacion.html' : 'catalogo/afectacion.html',
          'build/catalogo/catalogo.html' : 'catalogo/catalogo.html',
          'build/catalogo/causaespecifica.html' : 'catalogo/causaespecifica.html',
          'build/catalogo/condicion.html' : 'catalogo/condicion.html',
          'build/catalogo/discapacidadespecifica.html' : 'catalogo/discapacidadespecifica.html',
          'build/catalogo/discapacidadgeneral.html' : 'catalogo/discapacidadgeneral.html',
          'build/catalogo/especialidad.html' : 'catalogo/especialidad.html',
          'build/catalogo/estados.html' : 'catalogo/estados.html',
          'build/catalogo/localizacion.html' : 'catalogo/localizacion.html',
          'build/catalogo/municipio.html' : 'catalogo/municipio.html',
          'build/catalogo/parroquia.html' : 'catalogo/parroquia.html',
          'build/catalogo/sector.html' : 'catalogo/sector.html',
         
          'build/certificar/certificadosindex.html' : 'certificar/certificadosindex.html',
          'build/certificar/certificar.html' : 'certificar/certificar.html',
          'build/certificar/imprimir.html' : 'certificar/imprimir.html',
          'build/certificar/reenviar.html' : 'certificar/reenviar.html',
          'build/certificar/reimpresion.html' : 'certificar/reimpresion.html',

          'build/dashboard/dashboard.html' : 'dashboard/dashboard.html',


          'build/empresas/activarempresa.html' : 'empresas/activarempresa.html',
          'build/empresas/declaracion.html' : 'empresas/declaracion.html',
          'build/empresas/desactivarempresa.html' : 'empresas/desactivarempresa.html',
          'build/empresas/empresa.html' : 'empresas/empresa.html',
          'build/empresas/empresas_registro.html' : 'empresas/empresas_registro.html',
          'build/empresas/empresasindex.html' : 'empresas/empresasindex.html',
          'build/empresas/mddialogdesvincular.html' : 'empresas/mddialogdesvincular.html',
          'build/empresas/registroexitoso.html' : 'empresas/registroexitoso.html',
          'build/empresas/vincularPersonaDiscapacidad.html' : 'empresas/vincularPersonaDiscapacidad.html',

          'build/jornada/jornada.html' : 'jornada/jornada.html',
          'build/jornada/jornadaindex.html' : 'jornada/jornadaindex.html',

          'build/ong/ongver.html' : 'ong/ongver.html',
          'build/ong/ongindex.html' : 'ong/ongindex.html',

          'build/medico/medico.html' : 'medico/medico.html',
          'build/medico/medicoindex.html' : 'medico/medicoindex.html',

          'build/persona/persona.html' : 'persona/persona.html',
          'build/persona/personaindex.html' : 'persona/personaindex.html',

          'build/reportes/personasreportes.html' : 'reportes/personasreportes.html',


//          'build/fonts/glyphicons-halflings-regular.woff2':'bower_components/bootstrap/fonts/glyphicons-halflings-regular.woff2'

        },
        files :[ {
            cwd:'bower_components/bootstrap/fonts/',
            expand: true,  
            src: '*',
            dest: 'build/fonts/'
          }
        ],
        files :[ {
            cwd:'bower_components/material-design-icons/iconfont/',
            expand: true,  
            src: '*',
            dest: 'build/css/'  
          }
        ],
        files :[ {
            cwd:'vendor/rdash-ui/dist/fonts/',
            expand: true,  
            src: '*',
            dest: 'build/fonts/'  
          }
        ],  
        files :[ {
            cwd:'bower_components/bootstrap/dist/fonts/',
            expand: true,  
            src: '*',
            dest: 'build/fonts/'  
          }
        ],

      }
    },
    imagemin: {
   png: {
      options: {
        optimizationLevel: 7
      },
      files: [
        {
          expand: true,
          cwd: 'img/', //current working directory
          src: ['**/*.png'],
          dest: 'build/img/',  // destination -- will be created
          ext: '.png'
        }
      ]
    },
    jpg: {
      options: {
        optimizationLevel: 7
      },
      files: [
        {
          expand: true,
          cwd: 'img/', //current working directory
          src: ['**/*.jpg'],
          dest: 'build/img/',  // destination -- will be created
          ext: '.jpg'
        }
      ]
    },
  },
  });

  // Load the plugins
  grunt.loadNpmTasks('grunt-contrib-concat'); //Step 3
  grunt.loadNpmTasks('grunt-contrib-cssmin'); //Step 3
  grunt.loadNpmTasks('grunt-contrib-uglify');  //Step 2
  grunt.loadNpmTasks('grunt-processhtml'); //Step 2
  grunt.loadNpmTasks('grunt-contrib-imagemin'); //Step 2

  // Default task(s).
  grunt.registerTask('default', ['concat:css','concat:js','cssmin:css','uglify:js','processhtml:dist','imagemin']);  //Step 4
// grunt.registerTask('default', ['processhtml:dist']);  //Step 4
};




