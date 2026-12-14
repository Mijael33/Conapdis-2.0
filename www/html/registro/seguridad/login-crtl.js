'use strict';

angular.module('webJbApp.loginModule').controller('loginCtrl', ['$timeout', '$auth', '$location', '$rootScope', 'loginCrudService', 'catalogoService', '$cookieStore', '$filter', 'messageBoxComunService', function ($timeout, $auth, $location, $rootScope, loginCrudService, catalogoService, $cookieStore, $filter, messageBoxComunService) {
    var vm = this;
    vm.user = {};
    $rootScope.mostrarMenu = false;
    $rootScope.mostrarRegresar = false
    $rootScope.mostrarHome = false;
    $rootScope.mostrarEmpresasRegistrada = true;
    vm.mostrarJornada = true;

    this.autenticar = function () {
        $rootScope.showOverlay = true;
        $auth.login({

            email: vm.username,
            password: vm.password,
            jornada: vm.jornada

        }).then(function (response) {
            var result = angular.fromJson(response);
            $auth.setToken(result.data.access_token);
            $cookieStore.put('idJornada', vm.jornada);
            $location.path("/dashboard");

            $rootScope.user = result.data.user;
            localStorage.setItem("result_user", JSON.stringify(result));

            loginCrudService.getModulosByRol($auth.getToken()).then(function (data) {
                // $rootScope.user=data.data;
                $rootScope.menu = data.data;
                $rootScope.mostrarMenu = true;
                $rootScope.mostrarRegresar = true;
                $rootScope.mostrarEmpresasRegistrada = false;
                $rootScope.showOverlay = false;
            }).catch(function (error) {
                console.log(error);
                $rootScope.showOverlay = false;
            });

            //window.location.reload();
        }).catch(function (response) {
            var result = angular.fromJson(response);
            $rootScope.mostrarMenu = false;
            messageBoxComunService.showDialog(null, null, $filter('translate')(response.data.message), null, 'alert');
            $rootScope.showOverlay = false;
        });
    }


    // vm.loadJornadas = function() {
    // return $timeout(function() { 
    vm.isLoading = true;
    catalogoService.getJornadasNotAutenthicade().then(function (response) {
        vm.arrayJornadas = response.data;
        vm.isLoading = false;
    }).catch(function (err) {
        console.log(err);
    });
    //}, 1000);     
    // };



    vm.signup = function () {
        $auth.signup({
            username: vm.username,
            password: vm.password,
            jornada: vm.jornada
        })
            .then(function () {
                $location.path("/private");
            })
            .catch(function (response) {
                // Si ha habido errores, llegaremos a esta función
            });
    }

    vm.verificarUsuario = function (username) {
        catalogoService.getVerificarUsuario(username).then(function (response) {

            var result = angular.fromJson(response.data);
            if (result.res == "si") {
                vm.mostrarJornada = true;
            } else {
                vm.mostrarJornada = false;

            }
        }).catch(function (err) {
            console.log(err);
        });
    }

}]).controller('perfilCtrl', ['$auth', '$location', '$rootScope', 'loginCrudService', 'catalogoService', '$cookieStore', '$filter', 'messageBoxComunService', '$scope', function ($auth, $location, $rootScope, loginCrudService, catalogoService, $cookieStore, $filter, messageBoxComunService, $scope) {


    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
        $scope.perfil = data.data.user;
    });

    $scope.mostrarModulos = function ($id) {
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
            $rootScope.menu = data.data;
            $rootScope.mostrarMenu = true;
            $rootScope.mostrarRegresar = true;
        })
    };
    if (angular.isDefined($cookieStore.get('idAplicacion'))) {
        $scope.mostrarModulos($cookieStore.get('idAplicacion'));
    }

}]);
