'use strict';

angular.module('webJbApp.usuarioModule')
    .service('usuarioCrudService', ['$http','config','$q', function ($http,config,$q) {
         
        this.getRolesAll= function (token) {
            var urlBase =  config.host+'/roles/list';
            return $http.get(urlBase);  
        };    
            
            
        this.postData = function (token,data) {
            var urlBase =  config.host+'/user/register';
            return $http.post(urlBase, data,{transformResponse: function(data) {
                console.log("post", data)
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        // Unidad Registro
        this.getUnidadRegistroAll = function() {
            var urlBase = config.host + '/unidadregistro/listado';
            return $http.get(urlBase, { transformResponse: function(data) { return angular.fromJson(data); }});
        };
        
        this.getUsuarioBySearch = function (token, search, newPage, pageSize) {
            var urlBase = config.host + '/user/search?search=' + encodeURIComponent(search) + '&page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase, {
                transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getUsuarioById= function (token,id) {
            var urlBase =  config.host+'/user/byid/' + id;
            return $http.get(urlBase,{transformResponse: function(data) {
               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
            
        };

            
        this.cargarEstados= function(id,catalogoService,token){
            var defered = $q.defer();
            var promise = defered.promise;
            if(id){
                catalogoService.getEstadoByPais(id,token).then(function(response){
                    if(!response.data.error){  
                         defered.resolve(response.data);
                    }     
                }).catch(function(err) {
                    defered.reject(err);
                });
            }
            return promise;        
    };
   
        this.getUsuarios= function (token) {
            var urlBase =  config.host+'/user';
            return $http.get(urlBase,{transformResponse: function(data) {               
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }}).catch(function(err){
                defered.reject(err);
            }); 
        };

        this.getUsuariosPaginate = function (newPage, pageSize) {
            var urlBase =  config.host+'/user' + '?page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase,{transformResponse: function(data) {    
                    var wrapped = angular.fromJson(data);
                    return wrapped;           
            }}).catch(function(err){
                defered.reject(err);
            }); 
        };


        this.getUserNameByEmail = function (token,email) {
            var urlBase =  config.host+'/user/byemail?email='+ email + '&bearer=' + token;
            return $http.get(urlBase);
        };        

        this.getUserNameByEmailAndEmpresaID = function (token,email,id) {
            var urlBase =  config.host+'/user/byemailandempresaid?email='+ email + '&id=' + id + '&bearer=' + token;
            return $http.get(urlBase);
        };        

        

        this.getUserName = function (token,username) {
            var urlBase =  config.host+'/user/byusername?username='+ username + '&bearer=' + token;
            return $http.get(urlBase);
        };        

        this.getUserNameAndEmpresaID = function (token,username,id) {
            var urlBase =  config.host+'/user/byusernameandempresaid?username='+ username + '&bearer=' + token + '&id=' + id ;
            return $http.get(urlBase);
        };        






        this.putData = function (data,token,id) {
            var urlBase =  config.host+'/user/' + id + '/register';
            
            return $http.put(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        this.putCambioPassword = function (data,token) {
            var urlBase =  config.host+'/user/cambiopassword';
            return $http.put(urlBase, data,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        
        
        this.deleteData = function (id, role, token) {
            var urlBase = `${config.host}/user/${id}/role/${role}`;
            return $http.delete(urlBase,{
                    headers: {
                        Authorization: `Bearer ${token}`
                    },
                })
                .then(response => {
                    const data = response.data;
                    const wrapped = angular.fromJson(data);
                    return wrapped;
                })
                    
            };
        
        this.deleteUser = function (id,token) {
            var urlBase = `${config.host}/user/${id}/delete`;
            return $http.delete(urlBase,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
        
        
    }]);

