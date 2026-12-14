'use strict';

angular.module('webJbApp.roleModule')
    .service('roleCrudService', ['$http','config', function ($http,config) {

        this.postData = function (token,data) {
            var urlBase =  config.host+'/admodulos';
            return $http.post(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        
        this.getRoleBySearch= function (token,search) {
            var urlBase =  config.host+'/role/search?search=' + search;
            return $http.get(urlBase,{transformResponse: function(data) {
    
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});            
        }; 

        this.getModuloById= function (token,id) {
            var urlBase =  config.host+'/admodulos/' + id;
            console.log(urlBase)
            return $http.get(urlBase,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        

        this.getModuloPadre= function (token) {
            var urlBase =  config.host+'/admodulos/padre';
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});

        };

        this.getRoles= function (token) {
            var urlBase =  config.host+'/roles/list';
            return $http.get(urlBase);  
        };    

        this.putData = function (data,token,id) {
            var urlBase =  config.host+'/admodulos/'+id;
            return $http.put(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        
        
        this.deleteData = function (id,role,token) {
            var urlBase =  config.host+'/user/'+ id +'/' + role;
            return $http.delete(urlBase,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        
        this.deleteModulo = function (id,token) {
            var urlBase =  config.host+'/admodulos/delete/' + id;
            return $http.delete(urlBase,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        
        
    }]);

    

