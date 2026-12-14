/**
* @fileOverview Modulo de Gestión de Despliegue de Aplicaciones en el front
* @author Juan Blanco
* @version 0.1
*/

'use strict';

/**
* @module webApl.dashboard
*/
angular.module('webJbApp.dashboardModule', ['ngMaterial']).controller('dashboardCtrl', ['$auth', '$rootScope', 'loginCrudService', '$location', '$routeParams', '$scope', 'dashboardCrudService', function ($auth, $rootScope, loginCrudService, $location, $routeParams, $scope, dashboardCrudService) {
    /**
        * @function callback (Controller)
        * @param {ScopeRoot} $rootScope (Scope principal del Sistema )
        * @param {Servicio} Servicio generador de menu en el sistema
        * @param {Servicio} Gestor de Url
        * @param {Servicioc} Gestor de Rutas

     */


    $scope.periodo = new Date();
    // Selector de período: null (General) + últimos años disponibles
    var currentYear = (new Date()).getFullYear();
    $scope.periodosDisponibles = ['General'];
    for (var y = currentYear; y >= 2018; y--) { $scope.periodosDisponibles.push(y); }
    $scope.filtroPeriodo = 'General';

    $scope.etiquetas = [];
    $scope.series = [];
    $scope.datos = [];
    $scope.rango1 = [];
    $scope.rango2 = [];

    $scope.etiquetasTipoCedula = [];
    $scope.seriesTipoCedula = [];
    $scope.datosTipoCedula = [];

    $scope.arrayDatos = [];


    $scope.etiquetasDiscapacidadMacro = [];
    $scope.seriesDiscapacidadMacro = [];
    $scope.datosDiscapacidadMacro = [];


    var id = $routeParams.id;
    $scope.mostrarModulos = function ($id) {
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
            $rootScope.menu = data.data;
            $rootScope.mostrarHome = true;
            $rootScope.mostrarRegresar = true;
            $rootScope.mostrarEmpresasRegistrada = false;

        }).catch(function (error) {
            $rootScope.mostrarRegresar = false;
            $rootScope.mostrarHome = true;
            $rootScope.mostrarEmpresasRegistrada = false;

        });
    };

    if (id) {
        $scope.mostrarModulos(id);
    } else {
        loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {

            $rootScope.user = data.data.user;

            loginCrudService.getModulosByRol($auth.getToken()).then(function (data) {

                $rootScope.menu = data.data;
                $rootScope.mostrarMenu = true;
                $rootScope.mostrarRegresar = false;
                $rootScope.mostrarHome = true;

            })
        }).catch(function (error) {

        });
    }

    function fetchPersonasRegistradas(periodo) {
        var periodoParam = (periodo && periodo !== 'General') ? periodo : undefined;
        return dashboardCrudService.getPersonasRegistradas($auth.getToken(), periodoParam).then(function (data) {
        var total = Number((data.data||{}).totalregistradas) || 0;
        var fem = Number((data.data||{}).femeninos) || 0;
        var masc = Number((data.data||{}).masculinos) || 0;
        var noesp = total - (fem + masc);
        if (noesp < 0) {
            // Si la suma excede el total, advertimos y fijamos en 0
            try { console.warn('Inconsistencia en estadísticas: F+M > Total', { total: total, fem: fem, masc: masc }); } catch(e){}
            noesp = 0;
        }
        $scope.personasregistradas = total;
        $scope.personasregistradasfemeninas = fem;
        $scope.personasregistradasmasculinos = masc;
        $scope.personasregistradasNoEspecificado = noesp;
        $scope.personascertificadas = data.data.certificadas;
        $scope.personascalificadas = data.data.calificadas;
        $scope.personasnocalificadas = data.data.nocalificadas;
        $scope.personasembarazadas = data.data.embarazadas;
        $scope.personasencamadas = data.data.encamados;
        }).catch(function (error) { /* noop */ });
    }
    // Carga inicial (General)
    fetchPersonasRegistradas($scope.filtroPeriodo);
    // Exponer función para refrescar al cambiar periodo desde la vista
    $scope.refreshPeriodo = function() {
        fetchPersonasRegistradas($scope.filtroPeriodo);
    };


    dashboardCrudService.getPersonasRegistradasPorEstado($auth.getToken()).then(function (data) {
        $scope.personasRegistradasPorEstado = data.data;
    }
    ).catch(function (error) {

    });

    dashboardCrudService.getPersonasCertificadasPorEstado($auth.getToken()).then(function (data) {

        $scope.personasCerfiticadasPorEstado = data.data;

    }
    ).catch(function (error) {

    });



    dashboardCrudService.getPersonasRegistradasBono($auth.getToken()).then(function (data) {
        $scope.getPersonasRegistradasBono = data.data;
    }
    ).catch(function (error) {

    });

    dashboardCrudService.getPersonasRegistradasRangoEdad($auth.getToken()).then(function (data) {
        $scope.getPersonasRegistradasRangoEdad = data.data;
    }
    ).catch(function (error) {

    });

    dashboardCrudService.getPersonasRegistradasDiscapacidadGeneral($auth.getToken()).then(function (data) {
        $scope.getPersonasRegistradasDiscapacidadGeneral = data.data;
    }
    ).catch(function (error) {

    });

    dashboardCrudService.getPersonasRegistradasDiscapacidadEspecifica($auth.getToken()).then(function (data) {
        $scope.getPersonasRegistradasDiscapacidadEspecifica = data.data;
    }
    ).catch(function (error) {

    });




    /* dashboardCrudService.getSexoEstadisticas($auth.getToken(), 2018).then(function (data) {

        angular.forEach(data.data.etiqueta, function (value, key) {
            angular.forEach(value, function (valueIn, keyIn) {
                $scope.etiquetas.push(valueIn);
            });
        });

        angular.forEach(data.data.series, function (value, key) {
            $scope.series.push(value);

        });
        angular.forEach(data.data.data, function (value, key) {

            $scope.rango1.push(value.Femenino[0]);
            $scope.rango2.push(value.Masculino[0]);
        });
        $scope.datos.push($scope.rango1, $scope.rango2);
    }
    ).catch(function (error) {

    }); */



    dashboardCrudService.getTiposCedulasEstadisticas($auth.getToken(), undefined).then(function (data) {
        angular.forEach(data.data.etiqueta, function (value, key) {

            angular.forEach(value, function (valueIn, keyIn) {
                $scope.etiquetasTipoCedula.push(valueIn);
            });
        });
        var i = 0;
        angular.forEach(data.data.series, function (value, key) {

            $scope.seriesTipoCedula.push(value);
            $scope[value] = [];
            angular.forEach(data.data.data, function (valueData, keyData) {
                $scope[value].push(valueData[value][0]);
            });
            $scope.datosTipoCedula.push($scope[value]);

        });

    }
    ).catch(function (error) {

    });

    dashboardCrudService.getTiposDiscapacidadEstadisticas($auth.getToken(), undefined).then(function (data) {
        angular.forEach(data.data.etiqueta, function (value, key) {

            angular.forEach(value, function (valueIn, keyIn) {
                $scope.etiquetasDiscapacidadMacro.push(valueIn);
            });
        });
        var i = 0;
        angular.forEach(data.data.series, function (value, key) {

            $scope.seriesDiscapacidadMacro.push(value);
            $scope[value] = [];
            angular.forEach(data.data.data, function (valueData, keyData) {
                $scope[value].push(valueData[value][0]);
            });
            $scope.datosDiscapacidadMacro.push($scope[value]);

        });

    }
    ).catch(function (error) {

    });


}
]);


