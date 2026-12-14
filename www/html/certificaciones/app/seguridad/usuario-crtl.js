'use strict';

angular.module('webJbApp.usuarioModule').controller('usuarioCtrl', ['$auth', '$http', '$timeout', 'config', '$location', '$rootScope', 'usuarioCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', function ($auth, $http, $timeout, config, $location, $rootScope, usuarioCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService) {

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


    $scope.gridOptions = {
        data: [],
        enableSorting: true,
        enableRowSelection: true,
        enableRowHeaderSelection: true,
        paginationPageSizes: [10, 15, 20],
        paginationPageSize: 10,
        enablePaginationControls: true,
        totalItems: 0,
        useExternalPagination: true,
        onRegisterApi: function (gridApi) {
            $scope.gridOptions1 = gridApi;
            gridApi.selection.on.rowSelectionChanged($scope, function (row) {
                $scope.selectedItem = row.entity;
                $scope.activarBotonEditar = true;
                $scope.activarBotonEliminar = true;
            });
            gridApi.pagination.on.paginationChanged($scope, function (newPage, pageSize) {
                $scope.getUsuariosPaginate(newPage, pageSize);
            })


        },
    };

    $scope.gridOptions.multiSelect = false;
    $scope.gridOptions.modifierKeysToMultiSelect = false;
    $scope.gridOptions.noUnselect = true;

    // Debounce para la búsqueda mientras escribe (ms)
    $scope.searchDebounceMs = 3000; // debounce de 3 segundos
    var searchDebouncePromise = null;

    $scope.select = function (reset) {
        if ($scope.search) {
            $scope.showOverlay = true;

            var currentPage = ($scope.gridOptions1 && $scope.gridOptions1.pagination)
                ? $scope.gridOptions1.pagination.getPage()
                : 1;
            var newPage = reset ? 1 : currentPage;
            var pageSize = $scope.gridOptions.paginationPageSize;

            usuarioCrudService.getUsuarioBySearch($auth.getToken(), $scope.search, newPage, pageSize).then(function (response) {
                $scope.gridOptions.data = response.data.data;
                $scope.gridOptions.totalItems = response.data.total;
                $scope.showOverlay = false;
            });

        } else {
            // Si se limpió el término de búsqueda, volvemos a la primera página
            $scope.getUsuariosPaginate(1, $scope.gridOptions.paginationPageSize);
        }
    }

    // Maneja el debounce al teclear
    $scope.onSearchInputChange = function () {
        if (searchDebouncePromise) {
            $timeout.cancel(searchDebouncePromise);
        }
        searchDebouncePromise = $timeout(function () {
            $scope.select(true); // nueva búsqueda => resetear a página 1
        }, $scope.searchDebounceMs);
    };

    // Enter ejecuta búsqueda inmediata
    $scope.onEnterSearch = function () {
        if (searchDebouncePromise) {
            $timeout.cancel(searchDebouncePromise);
            searchDebouncePromise = null;
        }
        $scope.select(true);
    };


    $scope.getUsuarios = function () {
        $scope.showOverlay = true;
        usuarioCrudService.getUsuarios($auth.getToken()).then(function (response) {
            $scope.gridOptions.data = response.data;
            $scope.gridOptions.totalItems = response.data.total;
            $scope.showOverlay = false;
        });
    }

    $scope.getUsuariosPaginate = function (newPage, pageSize) {
        $scope.showOverlay = true;
        usuarioCrudService.getUsuariosPaginate(newPage, pageSize).then(function (response) {
            $scope.gridOptions.data = response.data.data;
            $scope.gridOptions.totalItems = response.data.total;
            $scope.showOverlay = false;


        });
    }

    $scope.getUsuariosPaginate(1, $scope.gridOptions.paginationPageSize);

    $scope.editarItem = function () {
        if ($scope.selectedItem) {
            $location.path("/usuario/editar" + $scope.selectedItem.Id);
        }
    }

    $scope.removeItem = function () {
        if ($scope.selectedItem) {
            messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                if (result.result) {
                    usuarioCrudService.deleteUser($scope.selectedItem.Id, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        //angular.forEach(result, function (value) {
                        var index = $scope.gridOptions.data.indexOf($scope.selectedItem);
                        $scope.gridOptions.data.splice(index, 1);
                        $scope.selectedItem = "";
                        messageBoxComunService.showDialog(null, null, 'Usurio ELiminado', null, 'alert');
                        // });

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

    $scope.createUser = function () {
        $location.path("/usuario/crear");
    }

    // Limpiar timers al destruir el scope
    $scope.$on('$destroy', function () {
        if (searchDebouncePromise) {
            $timeout.cancel(searchDebouncePromise);
            searchDebouncePromise = null;
        }
    });

}]).controller('usuarioCreateCtrl', ['$auth', '$location', '$rootScope', 'usuarioCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', '$q', 'catalogoService', function ($auth, $location, $rootScope, usuarioCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, $q, catalogoService) {

    $scope.validIngRol = false;
    $scope.passwordStrength = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[_!@#\$%\^&\*])(?=.{8,})/";
    $scope.activarBotonGuardar = true;
    $scope.setModelo = function () {
        $scope.modelo = {
            cedula: '',
            username: '',
            password: '',
            email: '',
            nombres: '',
            initials: '',
            apellidos: '',
            passwordconfirm: '',
            estadodireccion: '',
            unidad_registro_id: null,
            roles: [],
        };
    }

    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {

        $rootScope.user = data.data.user;

    });

    $scope.cargarEstados = function (id) {
        var deferred = $q.defer();

        if ($scope.clear) {
            $scope.modelo.estadodireccion = undefined;
        }
        usuarioCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayEstadosDireccion = data;
                deferred.resolve(data);
            } else {
                $scope.arrayEstadosDireccion = [];
            }
        }).catch(function (err) {
            $scope.arrayEstadosDireccion = [];
        });
        return deferred.promise;

    };

    $scope.cargarEstados();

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
        var formData = new FormData();


        usuarioCrudService.postData($auth.getToken(), $scope.modelo).then(function (response) {

            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value, key) {
                var msg = (value && value.mensaje) ? value.mensaje : 'Registro Creado';
                messageBoxComunService
                    .showDialog(null, null, msg, null, 'alert')
                    .then(function () { $location.path('/usuario'); });
                $scope.setModelo();
                $scope.selectedRole = "";
                $scope.tabSelectedIndex = 1;
                $scope.Form.$setPristine();
                $scope.Form.$setUntouched();
            });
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

    $scope.onSubmit = function () {
        var formData = new FormData();


        usuarioCrudService.postData($auth.getToken(), $scope.modelo).then(function (response) {

            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value, key) {
                var msg = (value && value.mensaje) ? value.mensaje : 'Registro Creado';
                messageBoxComunService
                    .showDialog(null, null, msg, null, 'alert')
                    .then(function () { $location.path('/usuario'); });
                $scope.setModelo();
                $scope.selectedRole = "";
                $scope.tabSelectedIndex = 1;
                $scope.Form.$setPristine();
                $scope.Form.$setUntouched();
            });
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
    $scope.arrayRoles = usuarioCrudService.getRolesAll($auth.getToken()).then(function (response) {
        $scope.arrayRoles = response.data;
    });

    // Cargar Unidades de Registro
    usuarioCrudService.getUnidadRegistroAll().then(function (response) {
        $scope.unidadRegistros = response.data;
    });

    $scope.addRoles = function () {
        var existe = false;
        angular.forEach($scope.modelo.roles, function (rol) {
            if ($scope.selectedRole.rolNombre == rol.roleNombre) {
                existe = true;
            }
        });

        if (!$scope.modelo.roles) {
            $scope.validIngRol = true;
        } else {
            $scope.validIngRol = false;

            if (!existe) {
                $scope.modelo.roles.push({ roleNombre: $scope.selectedRole.rolNombre });
            } else {
                messageBoxComunService.showDialog(null, null, 'El rol ya se encuentra registrado', null, 'alert');
            }
        }
        if ($scope.modelo.roles.length > 0) {
            $scope.activarBotonGuardar = false;
        } else {
            $scope.activarBotonGuardar = true;
        }
    }

    $scope.removeItem = function (index) {
        $scope.modelo.roles.splice(index, 1);
        if (count($scope.modelo.roles) > 0) {
            $scope.activarBotonGuardar = false;
        } else {
            $scope.activarBotonGuardar = true;
        }

    }



    $scope.setModelo();


}]).controller('usuarioEditCtrl', ['$auth', '$location', '$rootScope', 'usuarioCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', '$routeParams', '$q', 'catalogoService', function ($auth, $location, $rootScope, usuarioCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, $routeParams, $q, catalogoService) {

    $scope.validIngRol = false;
    $scope.passwordStrength = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[_!@#\$%\^&\*])(?=.{8,})/";
    var id = $routeParams.id;

    $scope.setModelo = function () {
        $scope.modelo = {
            cedula: '',
            username: '',
            password: '',
            email: '',
            nombres: '',
            initials: '',
            apellidos: '',
            passwordconfirm: '',
            estadodireccion: '',
            unidad_registro_id: null,
            roles: [],
        };
    }

    $scope.arrayStatus = [
        { id: "1", valor: "Activo" },
        { id: "0", valor: "Desactivado" },
    ];




    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
    });

    $scope.cargarEstados = function () {
        var deferred = $q.defer();

        if ($scope.clear) {
            $scope.modelo.estadodireccion = undefined;
        }
        usuarioCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayEstadosDireccion = data;
                deferred.resolve(data);
            } else {
                $scope.arrayEstadosDireccion = [];
            }
        }).catch(function (err) {
            $scope.arrayEstadosDireccion = [];
        });
        return deferred.promise;

    };

    $scope.cargarEstados();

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
        usuarioCrudService.putData($scope.modelo, $auth.getToken(), id).then(function (response) {
            var result = angular.fromJson(response.data);
            messageBoxComunService
                .showDialog(null, null, result.msg, null, 'alert')
                .then(function () { $location.path('/usuario'); });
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



    $scope.onSubmit = function () {
        usuarioCrudService.putData($scope.modelo, $auth.getToken(), id).then(function (response) {
            var result = angular.fromJson(response.data);
            messageBoxComunService
                .showDialog(null, null, 'Registro Actualizado!!!', null, 'alert')
                .then(function () { $location.path('/usuario'); });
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
    $scope.arrayRoles = usuarioCrudService.getRolesAll($auth.getToken()).then(function (response) {
        $scope.arrayRoles = response.data;
    });

    // Cargar Unidades de Registro
    usuarioCrudService.getUnidadRegistroAll().then(function (response) {
        $scope.unidadRegistros = response.data;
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
                usuarioCrudService.deleteData(id, $scope.modelo.roles[index].roleNombre, $auth.getToken()).then(function (response) {

                    var result = angular.fromJson(response.data);
                    //angular.forEach(result, function (value) {
                    $scope.modelo.roles.splice(index, 1);
                    messageBoxComunService.showDialog(null, null, 'Role Eliminado con Éxito!!!', null, 'alert');

                    //});

                }, function (data) {
                    var error = angular.fromJson(data.data);

                    angular.forEach(error, function (value, key) {
                        messageBoxComunService.showDialog(null, null, 'Role Eliminado con Éxito!!!', null, 'alert');
                    });
                });

            }

        });

    }



    $scope.setModelo();

    angular.element(function () {
        console.log('aca en el editar user')
        usuarioCrudService.getUsuarioById($auth.getToken(), id).then(function (response) {
            angular.forEach(response.data, function (obj) {
                $scope.modelo.cedula = parseInt(obj.Cedula);
                $scope.modelo.username = obj.UserName;
                $scope.modelo.nombres = obj.Nombres;
                $scope.modelo.initials = obj.Iniciales;
                $scope.modelo.apellidos = obj.Apellidos;
                $scope.modelo.email = obj.Email;
                $scope.modelo.estadodireccion = { "id": obj.estadodireccionid };
                $scope.modelo.unidad_registro_id = obj.UnidadRegistroId || null;
                if (obj.Estatus) {
                    $scope.modelo.modStatus = { "id": 1 };
                } else {
                    $scope.modelo.modStatus = { "id": 0 };
                }
                angular.forEach(obj.Roles, function (rol) {
                    $scope.modelo.roles.push({ roleNombre: rol });
                });
            });
        });

    });


}]).controller('usuarioCambioPasswordCtrl', ['$auth', '$location', '$rootScope', 'usuarioCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', '$routeParams', function ($auth, $location, $rootScope, usuarioCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, $routeParams) {

    $scope.passwordStrength = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[_!@#\$%\^&\*])(?=.{8,})/";

    $scope.setModelo = function () {
        $scope.modelo = {
            password: '',
            passwordconfirm: '',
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
    $scope.mostrarModulos(2);

    $scope.onSubmit = function () {
        usuarioCrudService.putCambioPassword($scope.modelo, $auth.getToken()).then(function (response) {
            messageBoxComunService.showDialog(null, null, "Password Actualizado", null, 'alert');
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

    $scope.setModelo();


}]).directive('pwCheck', [function () {
    return {
        require: 'ngModel',
        link: function (scope, elem, attrs, ctrl) {
            var firstPassword = '#' + attrs.pwCheck;
            elem.add(firstPassword).on('keyup', function () {
                scope.$apply(function () {
                    var v = elem.val() === $(firstPassword).val();
                    ctrl.$setValidity('pwmatch', v);
                });
            });
        }
    }
}]);