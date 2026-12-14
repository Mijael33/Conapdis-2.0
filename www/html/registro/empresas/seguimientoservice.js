'use strict';

angular.module('webJbApp.declaracionModule')
    .service('seguimientoCrudService', ['$http','config','$q' ,function ($http,config,$q) {
         

        this.getTotalTrabajadoresDiscapacidad= function (idempresa,token) {
            var urlBase =  config.host+'/declaraciones/cantidadtrabajadorescondiscapacidad/'+ idempresa;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});

        };

         

        this.postDeclarar = function (token,data) {
            var urlBase =  config.host+'/declaraciones/register';
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        this.getDeclaraciones= function (token,idempresa) {
            var urlBase =  config.host+'/declaraciones/busine/'+ idempresa;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        this.getPersonasVinculadas= function (token,idempresa) {
            var urlBase =  config.host+'/declaraciones/personasvinculadas/'+ idempresa;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };


        this.getDeclaracionesPdf= function (token,id) {
            var urlBase =  config.host+'/declaraciones/empresas/pdf/'+ id;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        this.deleteDeclaracion = function (token,id) {
            console.log("el valor del id", id)
            var urlBase =  config.host+'/declaraciones/' +id +'/eliminar';
            return $http.delete(urlBase,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;

            }});

        };
       

    }]);

