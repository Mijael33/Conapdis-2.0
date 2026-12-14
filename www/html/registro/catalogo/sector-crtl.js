'use strict';

angular.module('webJbApp.sectorModule').controller('sectorCtrl', ['$auth', '$location', '$rootScope', '$scope',
    'messageBoxComunService', '$cookieStore', 'loginCrudService',
    'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'Upload', 'config', '$base64', '$routeParams', 'personaCrudService',
    function ($auth, $location, $rootScope,
        $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, Upload, config, $base64, $routeParams, personaCrudService) {

        $scope.clear = true;

        $scope.modelo = {
            id: '',
            descripcion: '',
            tabla: '',
            selecteEstado: '',
            selecteMunicipio: '',
            selecteParroquia: '',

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
            //      $scope.modelo.id="";
            //        $scope.modelo.descripcion="";
            $scope.getDataGrid();

        }


        catalogoService.getPais($auth.getToken(), $scope.modelo.tabla.rutaconsulta).then(function (response) {
            $scope.arrayTabla = response.data;
        });

        $scope.cargarEstados = function (id) {
            if (id == undefined)
                return;

            var deferred = $q.defer();
            if ($scope.clear) {
                $scope.modelo.selecteEstado = undefined;
                $scope.modelo.selecteMunicipio = undefined;
                $scope.modelo.selecteParroquia = undefined;

            }
            personaCrudService.cargarEstados(id.id, catalogoService, $auth.getToken()).then(function (data) {
                $scope.arrayEstados = data;
                if ($scope.clear) {
                    $scope.modelo.selecteMunicipio = undefined;
                    $scope.modelo.selecteEstado = undefined;
                    $scope.modelo.selecteParroquia = undefined;

                }
                deferred.resolve(data);
            }).catch(function (err) {
                $scope.arrayEstados = [];
                $scope.modelo.selecteEstado = undefined;

            });
            return deferred.promise;
        };

        $scope.cargarMunicipios = function (id) {
            if (id == undefined)
                return;
            var deferred = $q.defer();
            if ($scope.clear) {
                $scope.modelo.selecteMunicipio = undefined;
                $scope.modelo.selecteParroquia = undefined;

            }
            personaCrudService.cargarMunicipios(id.id, catalogoService, $auth.getToken()).then(function (data) {
                $scope.arrayMunicipios = data;
                deferred.resolve(data);
            }).catch(function (err) {
                $scope.arrayMunicipios = [];
                //console.log(err);
            });
            return deferred.promise;
        };

        $scope.cargarParroquias = function (id) {
            if (id == undefined)
                return;

            var deferred = $q.defer();
            if ($scope.clear) {
                $scope.modelo.selecteParroquia = undefined;
            }
            personaCrudService.cargarParroquias(id.id, catalogoService, $auth.getToken()).then(function (data) {
                $scope.arrayParroquias = data;
                deferred.resolve(data);
            }).catch(function (err) {
                console.log(err);
            });

            return deferred.promise;

        };



        $scope.columnDefs = [
            { name: 'id', displayName: 'Codigo' },
            { name: 'valor', displayName: 'Parroquia' },
            { name: 'Municipio', displayName: 'Municipio' },
            { name: 'codigoMunicipio', visible: false },
            { name: 'Estado', displayName: 'Estado' },
            { name: 'codigoEstado', visible: false },
            { name: 'Pais', displayName: 'Pais' },
            { name: 'codigoPais', visible: false },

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
            if ($scope.modelo.selecteParroquia.id) {
                catalogoService.getSectorBySector($scope.modelo.selecteParroquia.id, $auth.getToken()).then(function (response) {
                    $scope.grid.data = response.data;
                    $scope.showOverlay = false;
                }).catch(function (err) {
                    $scope.grid.data = [];
                    $scope.showOverlay = false;
                });
            } else {
                catalogoService.getSectorAll($auth.getToken()).then(function (response) {
                    $scope.grid.data = response.data;
                    $scope.showOverlay = false;
                }).catch(function (err) {
                    $scope.grid.data = [];
                    $scope.showOverlay = false;
                });


            }
        }

        $scope.editarItem = function () {
            $scope.clear = false;
            var Pais = $scope.cargarEstados({ 'id': $scope.selectedItem.codigoPais });
            Pais.then(function (d) {
                $scope.modelo.tabla = { 'id': $scope.selectedItem.codigoPais };
                var estadoPromise = $scope.cargarEstados({ "id": $scope.modelo.tabla.id });
                estadoPromise.then(function (d) {
                    $scope.modelo.selecteEstado = { 'id': $scope.selectedItem.codigoEstado };
                    var municipioPromise = $scope.cargarMunicipios({ "id": $scope.modelo.selecteEstado.id });
                    municipioPromise.then(function (d) {
                        $scope.modelo.selecteMunicipio = { 'id': $scope.selectedItem.codigoMunicipio };
                        var parroquiaPromise = $scope.cargarParroquias({ "id": $scope.selectedItem.codigoMunicipio });
                        parroquiaPromise.then(function (d) {
                            $scope.modelo.selecteParroquia = { "id": $scope.selectedItem.codigoParroquia };
                            $scope.clear = true;

                        });
                    });
                });
            });

            $scope.modelo.id = $scope.selectedItem.id;
            $scope.modelo.descripcion = $scope.selectedItem.valor;

        }


        angular.element(function () {

            $scope.getDataGrid();
        });

        function SuccesSendDataDatos(result) {
            messageBoxComunService.showDialog(null, null, result.msg, null, 'alert');
            $scope.getDataGrid();
            $scope.modelo.id = "";
            $scope.modelo.descripcion = "";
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
                        catalogoService.deleteSector($auth.getToken(), $scope.selectedItem.id).then(function (response) {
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
                catalogoService.postSector($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSendDataDatos(result);
                    $scope.showOverlay = false;
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                    $scope.showOverlay = false;
                });
            } else {
                catalogoService.putSector($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSendDataDatos(result);
                    $scope.showOverlay = false;
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                    $scope.showOverlay = false;
                });
            }
        }
    }]);

