'use strict';

angular.module('webJbApp.declaracionModule')
    .service('declaracionCrudService', ['$http','config','$q' ,function ($http,config,$q) {
         

        this.getTotalTrabajadoresDiscapacidad= function (idempresa,token) {
            var urlBase =  config.host+'/declaraciones/cantidadtrabajadorescondiscapacidad?idempresa='+ idempresa + '&bearer=' + token;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});

        };

         

        this.postDeclarar = function (token,data) {
            var urlBase =  config.host+'/declaraciones/register' + '?bearer=' + token;
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        this.getDeclaraciones= function (token,idempresa) {
            var urlBase =  config.host+'/declaraciones/empresas?idempresa='+ idempresa +  '&bearer=' + token;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };


        this.getDeclaracionesPdf= function (token,id) {
            var urlBase =  config.host+'/declaraciones/empresas/pdf?id='+ id +  '&bearer=' + token;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
       

    }]);

