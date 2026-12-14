/**
* @fileOverview Modulo de Gestión de Despliegue de Aplicaciones en el front
* @author Juan Blanco
* @version 0.1
*/

'use strict';

/**
* @module webApl.aplicaciones
*/
angular.module('webJbApp.aplicacionesModule',['ngMaterial']).controller('aplicacionesCtrl',['$auth','$rootScope','loginCrudService','$location','$routeParams',function($auth,$rootScope,loginCrudService,$location,$routeParams){      
    /**
        * @function callback (Controller)
        * @param {ScopeRoot} $rootScope (Scope principal del Sistema )
        * @param {Servicio} Servicio generador de menu en el sistema
        * @param {Servicio} Gestor de Url
        * @param {Servicioc} Gestor de Rutas

     */   
        var vm = this;
        var id = $routeParams.id;
        vm.mostrarModulos = function($id){
            loginCrudService.getModulosChildByIdAndRol($auth.getToken(),$id).then(function(data){
                $rootScope.menu =data.data;
                $rootScope.mostrarHome=true;
                $rootScope.mostrarRegresar=true;
                $rootScope.mostrarEmpresasRegistrada=false;

            }).catch(function(error){
                $rootScope.mostrarRegresar=false;
                $rootScope.mostrarHome=true;            
                $rootScope.mostrarEmpresasRegistrada=false;

            });
        };

        if(id){
            vm.mostrarModulos(id);
        }else{
        loginCrudService.getLoginUserName($auth.getToken()).then(function(data){
            $rootScope.user=data.data.user;

            loginCrudService.getModulosByRol($auth.getToken()).then(function(data){

                $rootScope.menu =data.data;
                $rootScope.mostrarMenu=true;
                $rootScope.mostrarRegresar=false;
                $rootScope.mostrarHome=true;
  
            })
        }).catch(function(error){
                        
        });

        }
        /**
            *@function mostrarAplicaciones
            *@param {integer} id del modulo
        */   
        
        /**
            * @function mostrarAplicaciones
            * @param {integer} id del modulo
            * @param {integer} path de la aplicacion
        */   
//        $rootScope.mostrarAplicaciones = function(id,modDir) {
//            if(!modDir){
//                vm.mostrarModulos(id);
//
//                $location.url('/aplicaciones/' + id);
//            }else{
//                $location.url('/'+modDir);
//            }    
//        };

    }            
]);


