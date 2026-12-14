'use strict';

angular.module('webJbApp.jornadaModule')
    .service('jornadaCrudService', ['$http', 'config', '$q', function ($http, config, $q) {



        this.postDataJornada = function (token, data) {
            var urlBase = config.host + '/jornada/store';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataJornada = function (token, data) {
            var urlBase = config.host + '/jornada/update';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getJornadaBySearch = function (token, search) {
            var urlBase = config.host + '/jornada/search/' + search;
            return $http.get(urlBase, {
                transformResponse: function (data) {

                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };

        this.deleteJornada = function (id, token) {
            var urlBase = config.host + '/jornada/delete/' + id;
            return $http.delete(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getJornadas = function (token) {
            var urlBase = config.host + '/jornada/jornadas?bearer=' + token;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getJornadasAll = function (token) {
            var urlBase = config.host + '/jornada/jornadas';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getDataJornadaById = function (token, id) {
            var urlBase = config.host + '/jornada/data_by_id/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };





    }]);

