// Interceptor global para manejar errores 401 y redirigir al login

angular.module('webJbApp').factory('APIInterceptor', function($q, $location) {
    return {
        responseError: function(response) {
            // Permitir acceso público a /imprimir:id aunque el backend responda 401
            var currentUrl = $location.url();
            if (response.status === 401) {
                if (!/\/imprimir/.test(currentUrl)) {
                    localStorage.removeItem('satellizer__csrf_token');
                    $location.url('/login');
                }
                // Si es /imprimir, no redirigir
            }
            return $q.reject(response);
        }
    };
});

angular.module('webJbApp').config(['$httpProvider', function($httpProvider) {
    $httpProvider.interceptors.push('APIInterceptor');
}]);
'use strict';

/**
 * Route configuration for the RDash module.
 */
angular.module('webJbApp').config(['$locationProvider', '$routeProvider',
    function ($locationProvider, $routeProvider) {

        $locationProvider.hashPrefix('!');

        $routeProvider.when('/view1', {
            templateUrl: 'view1/view1.html',
            controller: 'View1Ctrl'
        }).when("/aplicaciones/:id", {
            templateUrl: 'seguridad/aplicaciones.html',
        }).when('/aplicaciones', {
            templateUrl: 'seguridad/aplicaciones.html',
        }).when('/usuario', {
            templateUrl: 'seguridad/usuarioindex.html',
        }).when('/usuario/crear', {
            templateUrl: 'seguridad/usuario.html',
        }).when('/usuario/editar:id', {
            templateUrl: 'seguridad/usuarioeditar.html',
        }).when('/usuario/cambio/password', {
            templateUrl: 'seguridad/usuariocambiopassw.html',
        }).when('/modulos', {
            templateUrl: 'seguridad/moduloindex.html',
        }).when('/modulo/crear', {
            templateUrl: 'seguridad/modulo.html',
        }).when('/modulo/editar:id', {
            templateUrl: 'seguridad/moduloeditar.html',
        }).when('/roles', {
            templateUrl: 'seguridad/rolesindex.html',
        }).when('/roles/crear', {
            templateUrl: 'seguridad/roles.html',
        }).when('/roles/editar:id', {
            templateUrl: 'seguridad/roleseditar.html',
        })
            .when('/login', {
                templateUrl: 'seguridad/login.html',
                //    templateUrl: 'personas/prueba.html',
            }).when('/prueba', {
                //       templateUrl: 'seguridad/login.html',
                templateUrl: 'personas/prueba.html',


            }).when('/persona/discapacidad/registrar', {
                templateUrl: 'personas/persona.html',
            }).when('/persona/discapacidad/consultar', {
                templateUrl: 'personas/personaindex.html',
            }).when('/persona/discapacidad/consultarlaboralindex', {
                templateUrl: 'personas/personalaboralindex.html',
            }).when('/persona/discapacidad/registrar:id', {
                templateUrl: 'personas/persona.html',
            }).when('/persona/discapacidad/registrar/:id/formacion/:cName', {
                templateUrl: 'personas/persona.html',
            }).when('/persona/discapacidad/certificar', {
                templateUrl: 'certificar/certificar.html',
            }).when('/persona/discapacidad/reimprimir/certificado', {
                templateUrl: 'certificar/certificadosindex.html',
            }).when('/persona/discapacidad/editar/id:id', {
                templateUrl: 'certificar/reimpresion.html',
                // templateUrl: 'certificar/certificar.html',
            }).when('/index', {
                //templateUrl: 'dashboard.html'
            }).when('/empresa/registrar', {
                templateUrl: 'empresas/empresa.html',
            }).when('/empresa/registrar/sa', {
                templateUrl: 'empresas/empresas_registro.html',
            }).when('/empresa/consultar', {
                templateUrl: 'empresas/empresasindex.html',
            }).when('/empresa/seguimiento', {
                templateUrl: 'empresas/empresaindexseguimiento.html',
            }).when('/empresa/seguimientodetalle:id/:nombre', {
                templateUrl: 'empresas/seguimiento.html',
            }).when('/empresa/activarempresas:id', {
                templateUrl: 'empresas/activarempresa.html',
            }).when('/empresa/desactivarempresas:id', {
                templateUrl: 'empresas/desactivarempresa.html',
            }).when('/empresa/editar:id', {
                templateUrl: 'empresas/empresa.html',
            }).when('/empresa/actuar:act', {
                templateUrl: 'empresas/empresa.html',
            }).when('/registroexitoso', {
                templateUrl: 'empresas/registroexitoso.html',
            }).when('/empresas/vincular', {
                templateUrl: 'empresas/vincularPersonaDiscapacidad.html',
            }).when('/declaracion', {
                templateUrl: 'empresas/declaracion.html',
            }).when('/catalogo', {
                templateUrl: 'catalogo/catalogo.html',
            }).when('/discapacidadgeneral', {
                templateUrl: 'catalogo/discapacidadgeneral.html',
            }).when('/discapacidadespecifica', {
                templateUrl: 'catalogo/discapacidadespecifica.html',
            }).when('/causaespecifica', {
                templateUrl: 'catalogo/causaespecifica.html',
            }).when('/afectacion', {
                templateUrl: 'catalogo/afectacion.html',
                /*}).when('/condicion', {
                    templateUrl: 'catalogo/condicion.html', */
            }).when('/localizacion', {
                templateUrl: 'catalogo/localizacion.html',
            }).when('/estado', {
                templateUrl: 'catalogo/estados.html',
            }).when('/municipio', {
                templateUrl: 'catalogo/municipio.html',
            }).when('/parroquia', {
                templateUrl: 'catalogo/parroquia.html',
            }).when('/sector', {
                templateUrl: 'catalogo/sector.html',
            }).when('/unidad-registro', {
                templateUrl: 'catalogo/unidadRegistro.html',
            }).when('/medico', {
                templateUrl: 'medico/medico.html',
            }).when('/medico/consultar', {
                templateUrl: 'medico/medicoindex.html',
            }).when('/medico/editar:id', {
                templateUrl: 'medico/medico.html',
            }).when('/dashboard', {
                templateUrl: 'dashboard/dashboard.html',
            }).when('/reportes/personas/discapacidad', {
                templateUrl: 'reportes/personasreportes.html',
            }).when('/reportes/personas/resumen/discapacidad', {
                templateUrl: 'reportes/reportespdresumen.html',
            }).when('/reportes/empresas/resumen', {
                templateUrl: 'reportes/empresaresumen.html',
            }).when('/especialidad', {
                templateUrl: 'catalogo/especialidad.html',
            }).when('/perfil', {
                templateUrl: 'seguridad/perfil.html',
            }).when('/imprimir:id', {
                templateUrl: 'certificar/imprimir.html',
            }).when('/jornadas', {
                templateUrl: 'jornada/jornadaindex.html',
            }).when('/jornada', {
                templateUrl: 'jornada/jornada.html',
            }).when('/jornada/editar:id', {
                templateUrl: 'jornada/jornada.html',
            }).when('/ong', {
                templateUrl: 'ong/ongindex.html',
            }).when('/ong/editar:id', {
                templateUrl: 'ong/ongver.html',
                /* }).when('/ong', {
                    templateUrl: 'ong/ong.html',*/
            }).when('/verificar/persona:id', {
                templateUrl: 'seguridad/ventaverificacionqr.html',

            }).when('/reenviar', {
                templateUrl: 'certificar/reenviar.html',

            }).otherwise({ redirectTo: '/login' });
        // }).otherwise({redirectTo: '/prueba'});





    }
]);
// Evitar acceso a /login si existe token
angular.module('webJbApp').run(['$rootScope', '$location', '$auth', 'messageBoxComunService', function ($rootScope, $location, $auth, messageBoxComunService) {
    $rootScope.$on('$routeChangeStart', function (event, next, current) {
        var usuarioJSON = localStorage.getItem('result_user');
        var usuarioData = usuarioJSON ? JSON.parse(usuarioJSON) : null;
        var user = usuarioData && usuarioData.data ? usuarioData.data.user : null;
        var roles = user ? user.roles : null;
        var rolesStr = (roles !== null && roles !== undefined) ? String(roles) : '';
        var empresaId = user ? user.empresa_id : null;
        if (rolesStr.indexOf('ROLE_USUARIO_EMPRESA') !== -1 && empresaId !== null) {
            event.preventDefault();
            localStorage.removeItem('result_user');
            localStorage.removeItem('satellizer__csrf_token');
            if ($auth.logout) {
                $auth.logout();
            }
            messageBoxComunService.showDialog(null, null, 'Tu usuario debe ingresar por el portal de empresas.', null, 'alert', { okMessage: 'OK', clickOutsideToClose: false })
                .then(function () {
                    window.location.href = 'https://app.conapdis.gob.ve/login';
                });
            return;
        }
        var token = $auth.getToken();
        // Verifica si la ruta es /login y el token existe y no está vacío
        if (next && next.$$route && next.$$route.originalPath === '/login' && token) {
            event.preventDefault();
            $location.path('/dashboard');
        }
    });
}]);