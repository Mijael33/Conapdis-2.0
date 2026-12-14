'use strict';

angular.module('webJbApp.loginModule')
    .service('loginCrudService', ['$http', 'config', function ($http, config) {

        this.getLoginUserName = function (token) {
            let usuario = null;
            let usuarioJSON = localStorage.getItem("result_user");
            if (usuarioJSON) {
                try {
                    usuario = JSON.parse(usuarioJSON);
                } catch (error) {
                    usuario = null;
                }
            }
            return new Promise((resolve, reject) => {
                if (usuario && usuario.data && usuario.data.user) {
                    resolve(usuario);
                    return;
                }
                reject(new Error('No se encontró información válida del usuario autenticado en localStorage'));
            });
        };

        this.getModulosChildByIdAndRol = function (token, $id) {

            var urlBase = config.host + '/admodulos/' + $id + '/submodulo';

            return $http.get(urlBase);

        };

        this.getModulosParentByIdAndRol = function (token, $id) {

            var urlBase = config.host + '/admodulos/' + $id + '/modulosuperior' + '?bearer=' + token + '&id=' + $id;
            return $http.get(urlBase);

        };

        this.getModulosByRol = function (token) {
            var urlBase = config.host + '/roles/modulo';
            return $http.get(urlBase);
        };

        this.getRolesAll = function (token) {
            var urlBase = config.host + '/roles/modulo' + '?bearer=' + token;
            return $http.get(urlBase);
        };


        this.getModulosChildById = function (token, $id) {

            var urlBase = config.host + '/admodulos/' + $id + '/submodulobyid' + '?bearer=' + token + '&id=' + $id;
            return $http.get(urlBase);

        };



        this.postData = function (token, data) {
        };
        this.putData = function (token, data) {
        };
        this.deleteData = function (token, data) {
        };
    }]);

