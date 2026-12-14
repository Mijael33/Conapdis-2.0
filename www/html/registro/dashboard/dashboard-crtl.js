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

    dashboardCrudService.getPersonasRegistradas($auth.getToken(), 2018).then(function (data) {
        $scope.personasregistradas = data.data.totalregistradas;
        $scope.personasregistradasfemeninas = data.data.femeninos;
        $scope.personasregistradasmasculinos = data.data.masculinos;
        $scope.personascertificadas = data.data.certificadas;
        $scope.personascalificadas = data.data.calificadas;
        $scope.personasnocalificadas = data.data.nocalificadas;
        $scope.personasembarazadas = data.data.embarazadas;
        $scope.personasencamadas = data.data.encamados;

    }
    ).catch(function (error) {

    });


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



    dashboardCrudService.getTiposCedulasEstadisticas($auth.getToken(), 2018).then(function (data) {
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

    dashboardCrudService.getTiposDiscapacidadEstadisticas($auth.getToken(), 2018).then(function (data) {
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


