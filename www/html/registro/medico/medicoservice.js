'use strict';

angular.module('webJbApp.personaModule')
    .service('medicoCrudService', ['$http', 'config', '$q', function ($http, config, $q) {


        this.getMedicoByCedula = function (cedula, token) {
            var urlBase = config.host + '/medicos/bycedula/' + cedula;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDataMedico = function (token, data) {
            var urlBase = config.host + '/medicos/store';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getMedicoBySearch = function (token, search) {
            var urlBase = config.host + '/medicos/search/' + search;
            return $http.get(urlBase, {
                transformResponse: function (data) {

                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };

        this.deleteMedico = function (id, token) {
            var urlBase = config.host + '/medicos/delete/' + id;
            return $http.delete(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getMedicos = function (token) {
            var urlBase = config.host + '/medicos/list';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getDataMedicoById = function (token, id) {
            var urlBase = config.host + '/medicos/data/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataMedico = function (token, data) {
            var urlBase = config.host + '/medicos/update';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getTiposCedulasEmpresas = function (token) {
            var urlBase = config.host + '/medicos/cedula';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.getNacionalidades = function (token) {
            var urlBase = config.host + '/medicos/nacionalidades';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.getEspecialidadesMedicas = function (token) {
            var urlBase = config.host + '/medicos/especialidadesmedicas';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getHospitales = function (token) {
            var urlBase = config.host + '/medicos/hospitales';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };



    }]);

