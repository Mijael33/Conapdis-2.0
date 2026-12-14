'use strict';

angular.module('webJbApp.dashboardModule')
    .service('dashboardCrudService', ['$http', 'config', function ($http, config) {
        this.getSexoEstadisticas = function (token, periodo) {
            var urlBase = config.host + '/sexo/sexos/estadisticas' + (periodo ? ('?periodo=' + periodo) : '');
            return $http.get(urlBase);
        };
        this.getTiposCedulasEstadisticas = function (token, periodo) {
            var urlBase = config.host + '/tiposcedulas/estadisticas' + (periodo ? ('?periodo=' + periodo) : '');
            return $http.get(urlBase);
        };

        this.getTiposDiscapacidadEstadisticas = function (token, periodo) {
            var urlBase = config.host + '/tiposdiscapacidad/estadisticas' + (periodo ? ('?periodo=' + periodo) : '');
            return $http.get(urlBase);
        };

        this.getPersonasRegistradas = function (token, periodo) {
            var urlBase = config.host + '/estadisticas/personasregistradas' + (periodo ? ('?periodo=' + periodo) : '');
            return $http.get(urlBase);
        };

        this.getPersonasRegistradasPorEstado = function (token) {
            var urlBase = config.host + '/estadisticas/personasregistradas/porestado';
            return $http.get(urlBase);
        };

        this.getPersonasCertificadasPorEstado = function (token) {
            var urlBase = config.host + '/estadisticas/personascertificadas/porestado';
            return $http.get(urlBase);
        };

        this.getPersonasRegistradasBono = function (token) {
            var urlBase = config.host + '/estadisticas/personasregistradas/josegregorio';
            return $http.get(urlBase);
        };


        this.getPersonasRegistradasRangoEdad = function (token) {
            var urlBase = config.host + '/estadisticas/personasregistradas/rangoedad';
            return $http.get(urlBase);
        };

        this.getPersonasRegistradasDiscapacidadGeneral = function (token) {
            var urlBase = config.host + '/estadisticas/personasregistradas/discapacidad/general';
            return $http.get(urlBase);
        };

        this.getPersonasRegistradasDiscapacidadEspecifica = function (token) {
            var urlBase = config.host + '/estadisticas/personasregistradas/discapacidad/especifica';
            return $http.get(urlBase);
        };

    }]);

