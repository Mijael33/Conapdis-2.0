'use strict';

angular.module('webJbApp.reenviarModule')
    .service('certificarCrudService', ['$http','config','$q' ,function ($http,config,$q) {
         
        this.postDataReenviar = function (token,data) {
            var urlBase =  config.host+'/certificar/reenviar';
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        

}]);

