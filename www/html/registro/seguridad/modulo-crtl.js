'use strict';

angular.module('webJbApp.moduloModule').controller('moduloCtrl', ['$auth', '$location', '$rootScope', 'moduloCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', function ($auth, $location, $rootScope, moduloCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService) {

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
            moduloCrudService.getModuloBySearch($auth.getToken(), $scope.search).then(function (response) {
                $scope.grid.data = response.data;
            });

        } else {
            $scope.getModulos();
        }
    }

    $scope.getModulos = function () {
        $scope.showOverlay = true;
        moduloCrudService.getModulos($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data;
            $scope.showOverlay = false;
        });
    }
    $scope.getModulos();

    $scope.editarItem = function () {
        if ($scope.selectedItem) {
            $location.path("/modulo/editar" + $scope.selectedItem.Id);
        }
    }

    $scope.removeItem = function () {
        if ($scope.selectedItem) {
            messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                if (result.result) {
                    moduloCrudService.deleteModulo($scope.selectedItem.Id, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        angular.forEach(result, function (value) {
                            var index = $scope.grid.data.indexOf($scope.selectedItem);
                            $scope.grid.data.splice(index, 1);
                            $scope.selectedItem = "";
                            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                        });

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

    $scope.createModulo = function () {
        $location.path("/modulo/crear");
    }

}]).controller('moduloCreateCtrl', ['$auth', '$location', '$rootScope', 'moduloCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', function ($auth, $location, $rootScope, moduloCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService) {

    $scope.validIngRol = false;

    $scope.setModelo = function () {
        $scope.modelo = {
            modNombre: '',
            modDescripcion: '',
            modDir: '',
            modImagen: '',
            modStatus: '',
            padreId: '',
            roles: [],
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

    $scope.onSubmit = function () {

        moduloCrudService.postData($auth.getToken(), $scope.modelo).then(function (response) {

            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value, key,) {

                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                $scope.setModelo();
                $scope.selectedRole = "";
                $scope.tabSelectedIndex = 0;
                $scope.Form.$setPristine();
                $scope.Form.$setUntouched();
            });
        }, function (data) {
            var error = angular.fromJson(data.data.errors);
            var mensaje = data.data.message;

            var cadenaMensaje = "<ul class='list-group'>"
            angular.forEach(error, function (value, key) {

                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
        });

    }
    moduloCrudService.getRolesAll($auth.getToken()).then(function (response) {
        $scope.arrayRoles = response.data;
    });
    moduloCrudService.getModuloPadre($auth.getToken()).then(function (response) {
        $scope.arrayPadre = response.data;

    });
    $scope.addRoles = function () {
        var existe = false;

        if (!$scope.modelo.roles) {
            $scope.modelo.roles = [];
        }

        angular.forEach($scope.modelo.roles, function (rol) {
            if ($scope.selectedRole.rolNombre == rol.roleNombre) {
                existe = true;
            }
        });

        if (!$scope.modelo.roles) {
            $scope.validIngRol = true;
        } else {
            $scope.validIngRol = false;

            if (!$scope.selectedRole || !$scope.selectedRole.rolNombre) {
                messageBoxComunService.showDialog(null, null, 'Debe seleccionar un rol válido', null, 'alert');
                return;
            }

            if (!existe) {
                $scope.modelo.roles.push({ roleNombre: $scope.selectedRole.rolNombre });
            } else {
                messageBoxComunService.showDialog(null, null, 'El rol ya se encuentra registrado', null, 'alert');
            }
        }
    }

    $scope.removeItem = function (index) {
        $scope.modelo.roles.splice(index, 1);
    }

    $scope.setModelo();

}]).controller('moduloEditCtrl', ['$auth', '$location', '$rootScope', 'moduloCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', '$routeParams', 'catalogoService', function ($auth, $location, $rootScope, moduloCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, $routeParams, catalogoService) {

    $scope.validIngRol = false;
    var id = $routeParams.id;

    $scope.setModelo = function () {
        $scope.modelo = {
            modNombre: '',
            modDescripcion: '',
            modDir: '',
            modImagen: '',
            modStatus: '',
            padreId: '',
            roles: [],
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



    $scope.onSubmit = function () {

        moduloCrudService.putData($scope.modelo, $auth.getToken(), id).then(function (response) {
            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value, key) {
                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            });
            $scope.mostrarModulos($cookieStore.get('idAplicacion'));
        }, function (data) {
            var error = angular.fromJson(data.data);
            var cadenaMensaje = "<ul class='list-group'>"
            angular.forEach(error, function (value, key) {
                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');

        });

    }
    moduloCrudService.getRolesAll($auth.getToken()).then(function (response) {
        $scope.arrayRoles = response.data;
    });

    moduloCrudService.getModuloPadre($auth.getToken()).then(function (response) {
        $scope.arrayPadre = response.data;
    });

    catalogoService.getStatus($auth.getToken()).then(function (response) {
        $scope.arrayStatus = response.data;
    });

    $scope.addRoles = function () {
        var existe = false;
        if (!$scope.modelo.roles) {
            $scope.modelo.roles = [];
        }
        angular.forEach($scope.modelo.roles, function (rol) {
            if ($scope.selectedRole.rolNombre == rol.roleNombre) {
                existe = true;
            }
        });

        if (!$scope.modelo.roles) {
            $scope.validIngRol = true;
        } else {
            $scope.validIngRol = false;

            if (!$scope.selectedRole || !$scope.selectedRole.rolNombre) {
                messageBoxComunService.showDialog(null, null, 'Debe seleccionar un rol válido', null, 'alert');
                return;
            }

            if (!existe) {
                $scope.modelo.roles.push({ roleNombre: $scope.selectedRole.rolNombre });
            } else {
                messageBoxComunService.showDialog(null, null, 'El rol ya se encuentra registrado', null, 'alert');
            }
        }
    }

    $scope.removeItem = function (index) {

        messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
            if (result.result) {
                moduloCrudService.deleteData(id, $scope.modelo.roles[index].roleNombre, $auth.getToken()).then(function (response) {
                    var result = angular.fromJson(response.data);
                    angular.forEach(result, function (value) {
                        messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                        $scope.modelo.roles.splice(index, 1);
                    });

                }, function (data) {
                    var error = angular.fromJson(data.data);
                    angular.forEach(error, function (value, key) {
                        messageBoxComunService.showDialog(null, null, value, null, 'alert');
                    });
                });

            }
        });

    }

    $scope.setModelo();

    angular.element(function () {

        moduloCrudService.getModuloById($auth.getToken(), id).then(function (response) {

            var obj = response.data;
            //
            $scope.modelo.modNombre = obj.modNombre;
            $scope.modelo.modDescripcion = obj.modDescripcion;
            $scope.modelo.modDir = obj.modDir;
            $scope.modelo.modStatus = { "id": obj.statusId };
            $scope.modelo.padreId = { "Id": obj.padreId };
            $scope.modelo.modImagen = obj.modImagen;

            if (obj.roles != null) {
                angular.forEach(obj.roles, function (rol) {
                    console.log(rol);
                    $scope.modelo.roles.push({ roleNombre: rol.rol_nombre });
                });
            }

        });

    });


}]);