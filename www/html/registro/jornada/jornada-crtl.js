'use strict';

angular.module('webJbApp.jornadaModule').controller('jornadaCreateCtrl', ['personaCrudService', '$auth', '$location', '$rootScope', 'jornadaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$routeParams', '$q', 'broadCastComunService', function (personaCrudService, $auth, $location, $rootScope, jornadaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $routeParams, $q, broadCastComunService) {

    $scope.clear = true;

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            tipojornada: '',
            nombre: '',
            fechainicio: null,
            fechafin: null,
            estadodireccion: '',
            municipiodireccion: '',
            parroquiadireccion: '',
            sectordireccion: '',
            avcalle: '',
            sitio: ''
        };
    }


    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
    });


    $scope.validarfecha = function () {
        var fechaInicio = new Date($filter('date')($scope.modelo.fechainicio, 'yyyy-M-dd'))
        var fechaFin = new Date($filter('date')($scope.modelo.fechafin, 'yyyy-M-dd'))
        if (angular.isDate(fechaFin)) {
            if (fechaInicio.getTime() > fechaFin.getTime()) {
                $scope.fechaInValida = true;
            } else {
                $scope.fechaInValida = false;

            }
        }
    };

    $scope.cargarEstados = function (id) {
        var deferred = $q.defer();
        if (id.valor == "Venezuela") {
            $scope.validarDireccion = true;
        } else {
            $scope.validarDireccion = false;
        }
        if ($scope.clear) {
            $scope.modelo.estadodireccion = undefined;
            $scope.modelo.municipiodireccion = undefined;
            $scope.modelo.parroquiadireccion = undefined;
            $scope.modelo.sectordireccion = undefined;
        }
        personaCrudService.cargarEstados(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayEstadosDireccion = data;
                deferred.resolve(data);
            }
        }).catch(function (err) {
            $scope.arrayEstadosDireccion = [];
            $scope.modelo.estadodireccion = undefined;
            $scope.modelo.municipiodireccion = undefined;
            $scope.modelo.parroquiadireccion = undefined;
            $scope.modelo.sectordireccion = undefined;

        });
        return deferred.promise;

    };

    $scope.cargarMunicipios = function (id) {
        if (id == undefined)
            return;
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.municipiodireccion = undefined;
            $scope.modelo.parroquiadireccion = undefined;
            $scope.modelo.sectordireccion = undefined;

        }
        personaCrudService.cargarMunicipios(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayMunicipiosDireccion = data;
                deferred.resolve(data);
            }
        }).catch(function (err) {
            $scope.arrayMunicipiosDireccion = [];
            //console.log(err);
        });
        return deferred.promise;
    };

    $scope.cargarParroquias = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.parroquiadireccion = undefined;
            $scope.modelo.sectordireccion = undefined;

        }
        personaCrudService.cargarParroquias(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayParroquiasDireccion = data;
                deferred.resolve(data);
            }
        }).catch(function (err) {
            console.log(err);
        });
        return deferred.promise;
    };

    $scope.cargarSectores = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.sector = undefined;
        }
        personaCrudService.cargarSectores(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arraySectores = data;
                deferred.resolve(data);
            }
        }).catch(function (err) {
            $scope.arraySectores = [];
        });

        return deferred.promise;

    };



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

    function SuccesSendData(result) {
        messageBoxComunService.showDialog(null, null, result.msg, null, 'alert');
        $scope.modelo.id = result.id;
        goback();
    }

    function goback() {
        history.back();
    }

    function ErrorSendData(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.onSubmit = function () {
        $scope.showOverlay = true;
        if ($scope.modelo.id == '') {
            jornadaCrudService.postDataJornada($auth.getToken(), $scope.modelo).then(function (response) {
                var result = angular.fromJson(response.data);
                SuccesSendData(result);
                $scope.showOverlay = false;
            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendData(error);
                $scope.showOverlay = false;
            });
        } else {
            jornadaCrudService.putDataJornada($auth.getToken(), $scope.modelo).then(function (response) {
                var result = angular.fromJson(response.data);
                SuccesSendData(result);
                $scope.showOverlay = false;
            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendData(error);
                $scope.showOverlay = false;
            });
        }
    }
    catalogoService.getTipoJornada($auth.getToken()).then(function (response) {
        $scope.arrayTipoJornada = response.data;
    });




    $scope.verificarSiexiste = function ($cedula) {
        if ($cedula != undefined) {
            jornadaCrudService.getJornadaByCedula($cedula, $auth.getToken()).then(function (response) {
                if (!response.data.error) {

                    angular.forEach(response.data, function (obj) {
                        if (obj.Nombres) {
                            $scope.validCedulaDubplicada = true;
                        } else {
                            $scope.validCedulaDubplicada = false;

                        }
                    });
                } else {
                    $scope.validCedulaDubplicada = false;

                }
            }).catch(function (err) {

            });
        }

    }
    $scope.setModelo();
    $scope.cargarEstados({ id: 1 });



    if (angular.isDefined($routeParams.id)) {
        console.log($routeParams.id)
        var id = $routeParams.id;
        $scope.modelo.id = id;

        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {

            jornadaCrudService.getDataJornadaById($auth.getToken(), id).then(function (response) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.tipojornada = { "id": obj.tipoJornada };
                    $scope.modelo.nombre = obj.nombre;
                    $scope.modelo.fechainicio = obj.fechaInicio;
                    $scope.modelo.fechafin = obj.fechaFin;
                    $scope.clear = false;
                    var estadoPromise = $scope.cargarEstados({ id: 1 });
                    estadoPromise.then(function (d) {
                        $scope.modelo.estadodireccion = { "id": obj.EstadoDireccion };
                        if (obj.EstadoDireccion != null) {
                            var municipioPromise = $scope.cargarMunicipios({ "id": obj.EstadoDireccion });
                            municipioPromise.then(function (d) {
                                if (obj.MunicipioDireccion != undefined) {
                                    $scope.modelo.municipiodireccion = { "id": obj.MunicipioDireccion };
                                    if (obj.MunicipioDireccion != null) {
                                        var parroquiaPromise = $scope.cargarParroquias({ "id": obj.MunicipioDireccion });
                                        parroquiaPromise.then(function (d) {
                                            $scope.modelo.parroquiadireccion = { "id": obj.ParroquiaDireccion };
                                            if (obj.ParroquiaDireccion != null) {
                                                var sectorPromise = $scope.cargarSectores({ "id": obj.ParroquiaDireccion });
                                                sectorPromise.then(function (d) {
                                                    $scope.clear = true;
                                                    $scope.modelo.sectordireccion = { "id": obj.SectorDireccion };
                                                });
                                            } else {
                                                $scope.clear = true;
                                            }

                                        });
                                    } else {
                                        $scope.clear = true;
                                    }
                                }
                            });
                        } else {
                            $scope.clear = true;
                        }
                    });
                    $scope.modelo.sitio = obj.sitio;
                    $scope.modelo.avcalle = obj.avCalle;


                });
            });
        });
    } else {
    }

}]).controller('jornadaIndexCtrl', ['$auth', '$location', '$rootScope', 'jornadaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', function ($auth, $location, $rootScope, jornadaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter) {


    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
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



    $scope.grid = {
        enableRowSelection: true,
        enableRowHeaderSelection: true,
        paginationPageSizes: [10, 15, 20],
        paginationPageSize: 10,
        onRegisterApi: function (gridApi) {
            $scope.gridOptions1 = gridApi;
            gridApi.selection.on.rowSelectionChanged($scope, function (row) {
                $scope.selectedItem = row.entity;
                $scope.activarBotonEditar = true;
                $scope.activarBotonEliminar = true;
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        if ($scope.search) {
            jornadaCrudService.getJornadaBySearch($auth.getToken(), $scope.search).then(function (response) {
                $scope.grid.data = response.data;
            });

        } else {
            $scope.getDataGrid();
        }
    }



    $scope.getDataGrid = function () {
        $scope.showOverlay = true;
        jornadaCrudService.getJornadasAll($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data;
            $scope.showOverlay = false;
        });
    }
    $scope.getDataGrid();

    $scope.editarItem = function () {
        console.log($scope.selectedItem)
        if ($scope.selectedItem) {
            $location.path("/jornada/editar" + $scope.selectedItem.id);
        }
    }

    $scope.removeItem = function () {
        if ($scope.selectedItem) {
            messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                if (result.result) {
                    $scope.showOverlay = true;
                    jornadaCrudService.deleteJornada($scope.selectedItem.id, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        var index = $scope.grid.data.indexOf($scope.selectedItem);
                        $scope.grid.data.splice(index, 1);
                        $scope.selectedItem = "";
                        messageBoxComunService.showDialog(null, null, result.msg, null, 'alert');
                        $scope.showOverlay = false;
                    }, function (data) {
                        var error = angular.fromJson(data.data);
                        angular.forEach(error, function (value, key) {
                            messageBoxComunService.showDialog(null, null, value, null, 'alert');
                        });
                    });
                }
            });
        }
    };
    $scope.create = function () {
        $location.path("/jornada");
    }


}]);



