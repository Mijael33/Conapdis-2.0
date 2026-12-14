'use strict';

angular.module('webJbApp.condicionModule').controller('condicionCtrl', ['$auth', '$location', '$rootScope', '$scope',
    'messageBoxComunService', '$cookieStore', 'loginCrudService',
    'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'Upload', 'config', '$base64', '$routeParams', 'personaCrudService',
    function ($auth, $location, $rootScope,
        $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, Upload, config, $base64, $routeParams, personaCrudService) {

        $scope.clear = true;

        $scope.modelo = {
            id: '',
            descripcion: '',
            tabla: '',
            selecteDiscapacidadGeneral: '',
            selecteDiscapacidadEspecifica: '',
            selecteAfectacion: ''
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
            //$scope.modelo.id="";
            // $scope.modelo.descripcion="";
            $scope.getDataGrid();

        }


        catalogoService.getTiposDiscapacidades($auth.getToken(), $scope.modelo.tabla.rutaconsulta).then(function (response) {
            $scope.arrayTabla = response.data;
        }).catch(function (err) {
            $scope.grid.data = [];
            $scope.modelo.selecteDiscapacidadGeneral = undefined;
            $scope.modelo.selecteDiscapacidadEspecifica = undefined;
            $scope.modelo.selecteAfectacion = undefined;

        });


        $scope.cargarDiscapacidadGeneral = function (id) {
            var deferred = $q.defer();
            if ($scope.clear) {
                $scope.modelo.selecteDiscapacidadGeneral = undefined;
                $scope.modelo.selecteDiscapacidadEspecifica = undefined;
                $scope.modelo.selecteAfectacion = undefined;
                $scope.grid.data = [];

            }
            personaCrudService.cargarDiscapacidadGeneral(id.id, catalogoService, $auth.getToken()).then(function (data) {
                $scope.arrayDiscapacidadGeneral = data;
                deferred.resolve(data);
            }).catch(function (err) {
                $scope.grid.data = [];
                $scope.arrayDiscapacidadGeneral = [];
            });
            return deferred.promise;
        };

        $scope.cargarDiscapacidadEspecifica = function (id) {
            var deferred = $q.defer();
            if ($scope.clear) {
                $scope.modelo.selecteDiscapacidadEspecifica = undefined;
                $scope.modelo.selecteAfectacion = undefined;
                $scope.grid.data = [];
            }
            personaCrudService.cargarDiscapacidadEspecifica(id.id, catalogoService, $auth.getToken()).then(function (data) {
                $scope.arrayDiscapacidadEspecifica = data;
                deferred.resolve(data);
            }).catch(function (err) {
                $scope.arrayDiscapacidadEspecifica = [];

            });
            return deferred.promise;
        };


        $scope.cargarAfectacion = function (id) {
            var deferred = $q.defer();
            if ($scope.clear) {
                $scope.modelo.selecteAfectacion = undefined;

            }
            personaCrudService.cargarAfectacion(id.id, catalogoService, $auth.getToken()).then(function (data) {
                $scope.arrayAfectacion = data;
                deferred.resolve(data);
            }).catch(function (err) {
                $scope.arrayAfectacion = [];
                $scope.selecteAfectacion = undefined;

            });
            return deferred.promise;
        };

        $scope.columnDefs = [
            { name: 'id', displayName: 'Codigo' },
            { name: 'valor', displayName: 'Condición' },
            { name: 'Afectacion', displayName: 'Afectación' },
            { name: 'CodigoAfectacion', visible: false },
            { name: 'DiscapacidadEspecifica', displayName: 'Discapacidad Específica' },
            { name: 'CodigoDiscapacidadEspecifica', visible: false },
            { name: 'DiscapacidadGeneral', displayName: 'Discapacidad General' },
            { name: 'CodigoDiscapacidadGeneral', visible: false },
            { name: 'DiscapacidadGlobal', displayName: 'Discapacidad Global' },
            { name: 'CodigoDiscapacidadGlobal', visible: false },

        ];


        $scope.editarItem = function () {
            $scope.clear = false;

            $scope.modelo.tabla = { 'id': $scope.selectedItem.CodigoDiscapacidadGlobal };

            var discapacidadGlobal = $scope.cargarDiscapacidadGeneral({ 'id': $scope.selectedItem.CodigoDiscapacidadGlobal });
            discapacidadGlobal.then(function (d) {
                $scope.modelo.selecteDiscapacidadGeneral = { 'id': $scope.selectedItem.CodigoDiscapacidadGeneral };
                /* var municipioPromise =$scope.cargarMunicipios({id:obj.EstadoNacimiento});
                 municipioPromise.then(function(d){
                     $scope.modelo.municipio={"id":obj.MunicipioNacimiento};
                     var parroquiaPromise =$scope.cargarParroquias({"id":obj.MunicipioNacimiento});
                     parroquiaPromise.then(function(d){
                         $scope.modelo.parroquia={"id":obj.ParroquiaNacimiento}; 
                         var sectorPromise =$scope.cargarSectores({"id":obj.ParroquiaNacimiento});    
                         sectorPromise.then(function(d){
                             $scope.clear=true;
                             $scope.modelo.sector={"id":obj.SectorNacimiento};
     
                         });    
                     });
                  });*/
            });


            $scope.modelo.selecteDiscapacidadGeneral = { 'id': $scope.selectedItem.CodigoDiscapacidadGeneral };
            $scope.modelo.selecteDiscapacidadEspecifica = { 'id': $scope.selectedItem.CodigoDiscapacidadEspecifica };
            $scope.modelo.selecteAfectacion = { 'id': $scope.selectedItem.CodigoAfectacion };
            $scope.modelo.id = $scope.selectedItem.id;
            $scope.modelo.descripcion = $scope.selectedItem.valor;
        }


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
            if ($scope.modelo.selecteAfectacion.id) {
                catalogoService.getCondicionByAfectacionId($scope.modelo.selecteAfectacion.id, $auth.getToken()).then(function (response) {
                    $scope.grid.data = response.data;
                }).catch(function (err) {
                    $scope.grid.data = [];
                });
            } else {
                catalogoService.getCondicionAll($scope.modelo.tabla.id, $auth.getToken()).then(function (response) {
                    $scope.grid.data = response.data;
                }).catch(function (err) {
                    $scope.grid.data = [];
                });
            }
        }

        angular.element(function () {

            $scope.getDataGrid();
        });

        function SuccesSendDataDatos(result) {
            angular.forEach(result, function (value, key) {
                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                $scope.getDataGrid();
                $scope.modelo.id = "";
                $scope.modelo.descripcion = "";

            });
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
                        catalogoService.deleteCondicion($auth.getToken(), $scope.selectedItem.id).then(function (response) {
                            var result = angular.fromJson(response.data);
                            angular.forEach(result, function (value) {
                                var index = $scope.grid.data.indexOf($scope.selectedItem);
                                $scope.grid.data.splice(index, 1);
                                $scope.selectedItem = "";
                                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                            });
                        }, function (data) {
                            var error = angular.fromJson(data.data);
                            messageBoxComunService.showDialog(null, null, error[0].mensaje.msg, null, 'alert');
                        });
                    }
                });
            }
        };

        $scope.onSubmit = function () {
            if (!$scope.modelo.id) {
                catalogoService.postCondicion($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSendDataDatos(result);
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                });
            } else {
                catalogoService.putCondicion($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSendDataDatos(result);
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                });
            }
        }
    }]);

