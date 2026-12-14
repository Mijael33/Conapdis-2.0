'use strict';

angular.module('webJbApp.discapacidadGeneralModule').controller('discapacidadGeneralCtrl', ['$auth', '$location', '$rootScope', '$scope',
    'messageBoxComunService', '$cookieStore', 'loginCrudService',
    'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'Upload', 'config', '$base64', '$routeParams',
    function ($auth, $location, $rootScope,
        $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, Upload, config, $base64, $routeParams) {
        $scope.modelo = {
            id: '',
            descripcion: '',
            tabla: ''
        };


        $scope.statusVisible = false;
        $scope.mostrarModulos = function ($id) {

            loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
                $rootScope.menu = data.data;
                $rootScope.mostrarMenu = true;
                $rootScope.mostrarRegresar = true;
                $rootScope.mostrarHome = true;

            }).catch(function (err) {
                loginCrudService.getModulosByRol($auth.getToken()).then(function (data) {
                    $rootScope.menu = data.data;
                    $rootScope.mostrarMenu = true;
                    $rootScope.mostrarRegresar = false
                    $rootScope.mostrarHome = true;
                });

            });
        };
        if (angular.isDefined($cookieStore.get('idAplicacion'))) {
            $scope.mostrarModulos($cookieStore.get('idAplicacion'));
        }

        $scope.selectTable = function ($selected) {
            $scope.activarBotonEditar = false;
            $scope.modelo.id = "";
            $scope.modelo.descripcion = "";
            $scope.getDataGrid();

        }




        catalogoService.getTiposDiscapacidades($auth.getToken(), $scope.modelo.tabla.rutaconsulta).then(function (response) {
            $scope.arrayTabla = response.data;
        });


        $scope.columnDefs = [
            { name: 'id', displayName: 'Codigo' },
            { name: 'valor', displayName: 'Discapacidad General' },
            { name: 'TipoDiscapacidadGlobal', displayName: 'Discapacidad Global' },
            { name: 'codigodiscapacidadglobal', visible: false },

        ];

        $scope.grid = {
            enableRowSelection: true,
            enableRowHeaderSelection: true,
            paginationPageSizes: [10, 15, 20],
            paginationPageSize: 10,
            columnDefs: $scope.columnDefs,
            onRegisterApi: function (gridApi) {
                $scope.gridOptions1 = gridApi;
                gridApi.selection.on.rowSelectionChanged($scope, function (row) {
                    $scope.selectedItem = row.entity;
                    $scope.activarBotonEditar = true;

                });
            }
        };
        $scope.grid.multiSelect = false;
        $scope.grid.modifierKeysToMultiSelect = false;
        $scope.grid.noUnselect = true;

        $scope.getDataGrid = function () {
            $scope.showOverlay = true;
            if ($scope.modelo.tabla.id) {
                catalogoService.getDiscapacidadGeneralByCapacidadGlobalId($scope.modelo.tabla.id, $auth.getToken()).then(function (response) {
                    $scope.grid.data = response.data;
                    $scope.showOverlay = false;
                }).catch(function (err) {
                    $scope.grid.data = [];
                    $scope.showOverlay = false;
                });
            } else {
                catalogoService.getDiscapacidadGeneralAll($scope.modelo.tabla.id, $auth.getToken()).then(function (response) {
                    $scope.grid.data = response.data;
                    $scope.showOverlay = false;
                }).catch(function (err) {
                    $scope.grid.data = [];
                    $scope.showOverlay = false;
                });


            }
        }

        $scope.editarItem = function () {
            console.log($scope.selectedItem);
            $scope.modelo.id = $scope.selectedItem.id;
            $scope.modelo.descripcion = $scope.selectedItem.valor;
            $scope.modelo.tabla = { 'id': $scope.selectedItem.codigodiscapacidadglobal };
        }


        angular.element(function () {

            $scope.getDataGrid();
        });

        function SuccesSendDataDatos(result) {
            $scope.$emit('setValueTab', 1);
            $scope.$emit('setVisibleTabdatosLaboral', 1);
            messageBoxComunService.showDialog(null, null, result.msg, null, 'alert');
            $scope.getDataGrid();
            $scope.modelo.id = "";
            $scope.modelo.descripcion = "";
            //angular.forEach(result, function(value, key) {});         
        }
        function ErrorSendDataDatos(error) {
            var cadenaMensaje = "<ul class='list-group'>"
            angular.forEach(error, function (value, key) {
                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
        }

        $scope.removeItem = function () {
            if ($scope.selectedItem) {
                messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                    if (result.result) {
                        $scope.showOverlay = true;
                        catalogoService.deleteDiscapacidadGeneral($auth.getToken(), $scope.selectedItem.id).then(function (response) {
                            var result = angular.fromJson(response.data);
                            var index = $scope.grid.data.indexOf($scope.selectedItem);
                            $scope.grid.data.splice(index, 1);
                            $scope.selectedItem = "";
                            messageBoxComunService.showDialog(null, null, result.msg, null, 'alert');
                            $scope.showOverlay = false;
                        }, function (data) {
                            var error = angular.fromJson(data.data);
                            messageBoxComunService.showDialog(null, null, error[0].mensaje.msg, null, 'alert');
                        });
                    }
                });
            }
        };

        $scope.onSubmit = function () {
            $scope.showOverlay = true;
            if (!$scope.modelo.id) {
                catalogoService.postDiscapacidadGeneral($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSendDataDatos(result);
                    $scope.showOverlay = false;
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                    $scope.showOverlay = false;
                });
            } else {
                catalogoService.putDiscapacidadGeneral($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSendDataDatos(result);
                    $scope.showOverlay = false;
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                    $scope.showOverlay = true;
                });
            }
        }
    }]);

