'use strict';

angular.module('webJbApp.vincularModule')
    .service('vincularCrudService', ['$http','config','$q' ,function ($http,config,$q) {
         

                
        this.getEmpresByResponsableAplicacion= function (token,username) {
            var urlBase =  config.host+'/busines/get_empresas';
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});

        };



        this.postVincularPersona = function (token,data) {
            var urlBase =  config.host+'/vincular/register' + '?bearer=' + token;
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };


        this.getPersonasVinculadas= function (token,idempresa) {
            var urlBase =  config.host+'/empresas/personasvinculadas?idempresa='+ idempresa +  '&bearer=' + token;
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };




        this.putDesvincularPersona = function (token,data) {
            
            var urlBase =  config.host+'/busines/unlinked';
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
         

        this.getEmpresaVinculadosActivos= function(cedula,idempresa,token){
            var urlBase =  config.host+'/empresas/personasvinculadaempresa?cedula='+cedula+'&idempresa='+idempresa+'&bearer=' + token;
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };


    }]);

