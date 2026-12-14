/**
 * Master Controller
 */
'use strict';
angular.module('webJbApp')
    .controller('MasterCtrl', ['$auth','$scope', '$cookieStore','loginCrudService','$rootScope','$location', MasterCtrl]).run(function ($rootScope, $location) {

    var history = [];

    $rootScope.$on('$routeChangeSuccess', function() {
        history.push($location.$$path);
    });

    $rootScope.back1 = function () {
        var prevUrl = history.length > 1 ? history.splice(-2)[0] : "/";
        $location.path(prevUrl);
    };



});;

function MasterCtrl($auth,$scope, $cookieStore,loginCrudService,$rootScope,$location) {
    /**
     * Sidebar Toggle & Cookie Control
     */

    var mobileView = 992;
    $rootScope.volver=false;
    $scope.getWidth = function() {
        return window.innerWidth;
    };

    $scope.$watch($scope.getWidth, function(newValue, oldValue) {
        if (newValue >= mobileView) {
            if (angular.isDefined($cookieStore.get('toggle'))) {
                $scope.toggle = ! $cookieStore.get('toggle') ? false : true;
            } else {
                $scope.toggle = true;
            }
        } else {
            $scope.toggle = false;
        }

    });

    $scope.toggleSidebar = function() {
        $scope.toggle = !$scope.toggle;
        $cookieStore.put('toggle', $scope.toggle);
    };

    $scope.isMobileMenuOpen = false;

    $scope.toggleMobileMenu = function() {
        $scope.isMobileMenuOpen = !$scope.isMobileMenuOpen;
    };

    window.onresize = function() {
        $scope.$apply();
    };
    
     
    /*
        $scope.back = function() {
            window.history.back();
        };*/
    
        $scope.home = function() {
            $location.url('/dashboard');

        };
    
    
        $scope.mostrarModulos = function($id){
            $rootScope.menu = [];
            loginCrudService.getModulosChildByIdAndRol($auth.getToken(),$id).then(function(data){
                $rootScope.menu =data.data;
                $rootScope.mostrarRegresar=true;
                $rootScope.mostrarHome=false;

            }).catch(function(err){
                loginCrudService.getModulosByRol($auth.getToken()).then(function(data){
                    $rootScope.menu =data.data;
                    $rootScope.mostrarMenu=true;
                    $rootScope.mostrarRegresar=false
                    $rootScope.mostrarHome=true;

                });

            });
        };

    
    
        /**
            * @function mostrarAplicaciones
            * @param {integer} id del modulo
            * @param {integer} path de la aplicacion
        */   
        $scope.mostrarAplicaciones = function(id,modDir) {
                     if(!modDir){
                        $location.url('/aplicaciones/' + id);
                        $cookieStore.put('idAplicacion', id);
                    }else{                       
                        $location.url('/'+modDir);
                    } 

        };

    $scope.logOut = function () {
        $auth.logout()
        $location.path('/!#');
        $rootScope.mostrarMenu=false;
        $rootScope.mostrarRegresar=false
        $rootScope.mostrarHome=false;
        $rootScope.mostrarEmpresasRegistrada=true;
    };

    
}