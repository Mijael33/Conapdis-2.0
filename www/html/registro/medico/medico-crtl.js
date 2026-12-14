'use strict';

angular.module('webJbApp.medicoModule').controller('medicoCreateCtrl', ['personaCrudService', '$auth', '$location', '$rootScope', 'medicoCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$routeParams', '$q', 'broadCastComunService', function (personaCrudService, $auth, $location, $rootScope, medicoCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $routeParams, $q, broadCastComunService) {

    $scope.clear = true;

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            tipocedula: '',
            cedula: '',
            nombres: '',
            apellidos: '',
            estado: '',
            nacionalidad: '',
            hospital: '',
            registromedico: '',
            especialidad: '',
            jornada: $cookieStore.get('idJornada')
        };
    }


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
            medicoCrudService.postDataMedico($auth.getToken(), $scope.modelo).then(function (response) {
                var result = angular.fromJson(response.data);
                SuccesSendData(result);
                $scope.showOverlay = false;

            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendData(error);
                $scope.showOverlay = false;
            });
        } else {
            medicoCrudService.putDataMedico($auth.getToken(), $scope.modelo).then(function (response) {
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
    /* catalogoService.getTiposCedulas($auth.getToken()).then(function(response){
         $scope.arrayTiposCedulas = response.data;
     });*/

    medicoCrudService.getTiposCedulasEmpresas($auth.getToken()).then(function (response) {
        $scope.arrayTiposCedulas = response.data;
    });

    medicoCrudService.getNacionalidades($auth.getToken()).then(function (response) {
        $scope.arrayNacionalidad = response.data;
    });

    medicoCrudService.getEspecialidadesMedicas($auth.getToken()).then(function (response) {
        $scope.arrayEspecialidadesMedicas = response.data;
    });

    medicoCrudService.getHospitales($auth.getToken()).then(function (response) {
        $scope.arrayHospitales = response.data;
    });



    $scope.cargarEstados = function () {

        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.estado = undefined;
        }
        personaCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayEstados = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayEstados = [];

        });
        return deferred.promise;
    };



    $scope.verificarSiexiste = function ($cedula) {
        if ($cedula != undefined) {
            medicoCrudService.getMedicoByCedula($cedula, $auth.getToken()).then(function (response) {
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
    $scope.cargarEstados();



    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;

        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {

            medicoCrudService.getDataMedicoById($auth.getToken(), id).then(function (response) {
                var obj = response.data;

                $scope.modelo.tipocedula = { "id": obj.tiposCedulaId };
                $scope.modelo.cedula = parseInt(obj.cedula);
                $scope.modelo.nombres = obj.nombres;
                $scope.modelo.apellidos = obj.apellidos;
                $scope.modelo.nacionalidad = { "id": obj.nacionalidadId };
                $scope.modelo.hospital = { "id": obj.hospitalId };
                $scope.modelo.registromedico = obj.numeroRegistroMedico;
                $scope.modelo.especialidad = { "id": obj.especialidadesMedicaId };
                $scope.clear = false;
                var estadoPromise = $scope.cargarEstados({ id: 1 });
                estadoPromise.then(function (d) {
                    $scope.modelo.estado = { "id": obj.estadoId };
                });

            });
        });
    } else {
    }

}]).controller('medicoIndexCtrl', ['$auth', '$location', '$rootScope', 'medicoCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', function ($auth, $location, $rootScope, medicoCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter) {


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
            medicoCrudService.getMedicoBySearch($auth.getToken(), $scope.search).then(function (response) {
                $scope.grid.data = response.data;
            });

        } else {
            $scope.getDataGrid();
        }
    }



    $scope.getDataGrid = function () {
        $scope.showOverlay = true;
        medicoCrudService.getMedicos($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data;
            $scope.showOverlay = false;
        });
    }
    $scope.getDataGrid();

    $scope.editarItem = function () {
        if ($scope.selectedItem) {
            $location.path("/medico/editar" + $scope.selectedItem.id);
        }
    }

    $scope.removeItem = function () {
        if ($scope.selectedItem) {
            messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                if (result.result) {
                    $scope.showOverlay = true;
                    medicoCrudService.deleteMedico($scope.selectedItem.id, $auth.getToken()).then(function (response) {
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
        $location.path("/medico");
    }


}]);



