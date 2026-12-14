'use strict';

angular.module('webJbApp.reenviarModule')
    .service('certificarCrudService', ['$http','config','$q' ,function ($http,config,$q) {
         
        this.postDataReenviar = function (token,data) {
<<<<<<< HEAD
            var urlBase = 'http://'+config.host+config.enviroment+'/certificar/reenviar' + '?bearer=' + token;
=======
            var urlBase =  config.host+'/certificar/reenviar' + '?bearer=' + token;
>>>>>>> master
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        

}]);

