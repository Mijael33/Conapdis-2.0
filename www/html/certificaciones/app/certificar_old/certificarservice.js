'use strict';

angular.module('webJbApp.certificarModule')
    .service('certificarCrudService', ['$http','config','$q' ,function ($http,config,$q,personaCrudService) {
         
        this.getPersonasForAutocomplete= function (token,$search) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/personadiscapacidad/autocomplete' + '?bearer=' + token + '&search=' + $search;
=======
            var urlBase =  config.host+'/personadiscapacidad/autocomplete' + '&search=' + $search;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});

        };

        this.postDataReenviar = function (token,data) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/reenviar'
=======
            var urlBase =  config.host+'/certificar/reenviar'
>>>>>>> master
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };



        this.putDataCerticar = function (token,data) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/update' + '?bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/update' + '?bearer=' + token;
>>>>>>> master
            return $http.put(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        this.postDataCerticar = function (token,data) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/register' + '?bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/register' + '?bearer=' + token;
>>>>>>> master
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        

        this.getDiscapacidadesLimitByIdPersona= function (token,id) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/capacidadeslimitbyidpersona?idpersona='+id+'&bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/capacidadeslimitbyidpersona?idpersona='+id+'&bearer=' + token;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 

        this.getDiscapacidadesLimitByIdPersonaSinAuten= function (id) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/capacidadeslimitbyidpersona/sinautenticar?idpersona='+id;
=======
            var urlBase =  config.host+'/certificar/capacidadeslimitbyidpersona/sinautenticar?idpersona='+id;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 


       this.getCertificadoByIdPersona= function (token,id) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/personas/certificados?id='+id+'&bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/personas/certificados?id='+id+'&bearer=' + token;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 

       this.getCertificadoByIdCertificado= function (token,id) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/personas/certificados/byidcertificado?id='+id+'&bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/personas/certificados/byidcertificado?id='+id+'&bearer=' + token;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 


       this.getCertificadoByIdCertificadoSinAuthenticar= function (id) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/personas/certificados/sinautenticar/byidcertificado?id='+id;
=======
            var urlBase =  config.host+'/certificar/personas/certificados/sinautenticar/byidcertificado?id='+id;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 


       this.getCertificadoByQrCode= function (token,qrCode) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/personas/certificados/byqr?qrcode='+qrCode;
=======
            var urlBase =  config.host+'/certificar/personas/certificados/byqr?qrcode='+qrCode;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 




       this.getCerfificados= function (token,id) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/personas/listados?bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/personas/listados?bearer=' + token;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 


       this.getCerfificadosBySearh= function (token,search) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/personas/search?search=' + search + '&bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/personas/search?search=' + search + '&bearer=' + token;
>>>>>>> master
            return $http.get(urlBase,{transformResponse: function(data) {   
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        }; 



        

}]);

