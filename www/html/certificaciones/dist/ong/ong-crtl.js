'use strict';

angular.module('webJbApp.ongModule')
.controller('ongCtrl', ['$auth','$scope', '$location', '$cookieStore', '$rootScope', 'ongCrudService','loginCrudService','catalogoService',
    '$routeParams','messageBoxComunService', '$timeout',
function($auth, $scope, $location, $cookieStore, $rootScope, ongCrudService, loginCrudService, catalogoService, 
    $routeParams, messageBoxComunService, $timeout) {
    
    $scope.modelo = {
        tiporif: null,
        rif: '',
        name: '',
        tipo_organizacion_social_id: null,
        company_name: '',
        official_gazette: '',
        took: '',
        folio: '',
        number: '',
        year: '',
        state_id: null,
        municipality_id: null,
        parishe_id: null,
        address: '',
        phone_1: '',
        phone_2: '',
        object: ''
    };

    

    /* $scope.activar_tab = function ($valor) {
        $scope.activarTabRepresentante = $valor;
        $scope.activarTabResponsable = $valor;
        $scope.activarTabDireccion = $valor;
        $scope.activarTabAccesibilidad = $valor;
        $scope.activarTabOtros = $valor;
    } */

    $scope.activarBotonVer = false;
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
        enableRowSelection: true,
        enableRowHeaderSelection: true,
        paginationPageSizes: [10, 15, 20],
        paginationPageSize: 10,
        enablePaginationControls: true,
        totalItems: 0,
        useExternalPagination: true,
        multiSelect: false, // <-- Solo una fila a la vez
        modifierKeysToMultiSelect: false, // <-- No permite selección múltiple con Ctrl/Shift
        noUnselect: true, // <-- Siempre debe haber una fila seleccionada
        onRegisterApi: function(gridApi) {
            $scope.gridApi = gridApi;
            gridApi.pagination.on.paginationChanged($scope, function(newPage, pageSize) {
                if ($scope.search) {
                    $scope.fetchSearch(newPage, pageSize);
                } else {
                    $scope.loadOngs(newPage, pageSize);
                }
            });
            gridApi.selection.on.rowSelectionChanged($scope, function(row){
                $scope.selectedItem = row.entity;
            });
        }
    };

    // Debounce y búsqueda
    $scope.searchDebounceMs = 3000;
    var searchDebouncePromise = null;

    $scope.fetchSearch = function(page, pageSize){
        $scope.showOverlay = true;
        ongCrudService.getOngBySearch($auth.getToken(), $scope.search, page, pageSize).then(function (response) {
            var payload = response.data || {};
            $scope.gridOptions.data = payload.data || payload || [];
            $scope.gridOptions.totalItems = payload.total || ($scope.gridOptions.data ? $scope.gridOptions.data.length : 0);
            $scope.showOverlay = false;
        }).catch(function(){ $scope.showOverlay = false; });
    };

    $scope.select = function (reset) {
        if ($scope.search) {
            var currentPage = ($scope.gridApi && $scope.gridApi.pagination) ? $scope.gridApi.pagination.getPage() : 1;
            var newPage = reset ? 1 : currentPage;
            var pageSize = $scope.gridOptions.paginationPageSize || 10;
            $scope.fetchSearch(newPage, pageSize);
        } else {
            $scope.loadOngs(1, $scope.gridOptions.paginationPageSize);
        }
    };

    $scope.onSearchInputChange = function(){
        if (searchDebouncePromise) { $timeout.cancel(searchDebouncePromise); }
        searchDebouncePromise = $timeout(function(){ $scope.select(true); }, $scope.searchDebounceMs);
    };

    $scope.onEnterSearch = function(){
        if (searchDebouncePromise) { $timeout.cancel(searchDebouncePromise); searchDebouncePromise = null; }
        $scope.select(true);
    };

    $scope.loadOngs = function(page, pageSize) {
        $scope.showOverlay = true;
        ongCrudService.getAll(page, pageSize).then(function(response) {
            $scope.gridOptions.data = response.data.data || [];
            $scope.gridOptions.totalItems = response.data.total || 0;
            $scope.showOverlay = false;
        });
    };

    $scope.loadOngs(1, $scope.gridOptions.paginationPageSize);

    $scope.verItem = function(ong) {
        
        if ($scope.selectedItem) {
            $location.path("/ong/editar" + $scope.selectedItem.Id);
        }
    };

    $scope.delete = function(ong) {
        if(confirm('¿Seguro que desea eliminar esta ONG?')) {
            ongCrudService.delete(ong.id).then(function() {
                $scope.loadOngs(1, $scope.gridOptions.paginationPageSize);
            });
        }
    };

    // Limpiar timers al destruir
    $scope.$on('$destroy', function(){
        if (searchDebouncePromise) { $timeout.cancel(searchDebouncePromise); searchDebouncePromise = null; }
    });

    

}])
.controller('ongVerCtrl', ['$auth','$scope', '$location', '$routeParams', '$cookieStore', '$rootScope', 'ongCrudService','loginCrudService','catalogoService', '$q', 'empresaCrudService','messageBoxComunService', function($auth, $scope, $location, $routeParams, $cookieStore, $rootScope, ongCrudService, loginCrudService, catalogoService, $q, empresaCrudService,messageBoxComunService){
    $rootScope.tabSelectedIndex = $rootScope.tabSelectedIndex || 0;
    $scope.tabSelectedIndex = $rootScope.tabSelectedIndex;
    $scope.$watch('tabSelectedIndex', function(newVal) {
        $rootScope.tabSelectedIndex = newVal;
    });
    $scope.goToNextStep = function() {
        $scope.tabSelectedIndex = $scope.tabSelectedIndex + 1;
    };

    $scope.$on('goToTab', function(event, tabIndex) {
        $rootScope.tabSelectedIndex = tabIndex;
    });

    $scope.modelo = {
        tiporif: null,
        rif: '',
        name: '',
        tipo_organizacion_social_id: null,
        company_name: '',
        official_gazette: '',
        took: '',
        folio: '',
        number: '',
        year: '',
        state_id: null,
        municipality_id: null,
        parishe_id: null,
        address: '',
        phone_1: '',
        phone_2: '',
        object: ''
    };

    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {console.log(data, 'data');
        $rootScope.user = data.data.user;
    });
    $rootScope.mostrarMenu = true;
    $scope.mostrarModulos = function ($id) {
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
            $rootScope.menu = data.data;
            $rootScope.mostrarMenu = true;
            $rootScope.mostrarRegresar = true;
        })
    };

    $scope.clear = true;

    $scope.cargarEstados = function () {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.state_id = undefined;
            $scope.modelo.municipality_id = undefined;
            $scope.modelo.parishe_id = undefined;


        }
        empresaCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayEstados = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayEstados = [];
            $scope.modelo.state_id = undefined;
            $scope.modelo.municipality_id = undefined;
            $scope.modelo.parishe_id = undefined;


        });
        return deferred.promise;
    };

    $scope.cargarEstados();

    $scope.cargarMunicipios = function (id) {
    if (id == undefined) return $q.reject('id undefined');
    var deferred = $q.defer();
    if ($scope.clear) {
        $scope.modelo.municipality_id = undefined;
        $scope.modelo.parishe_id = undefined;
    }
    empresaCrudService.cargarMunicipios(id, catalogoService, $auth.getToken()).then(function (data) {
        $scope.arrayMunicipiosDireccion = !data.error ? data : [];
        deferred.resolve(data);
    }).catch(function (err) {
        $scope.arrayMunicipiosDireccion = [];
        deferred.reject(err);
    });
    return deferred.promise;
};

    $scope.cargarParroquias = function (id) {
        if (id == undefined) return $q.reject('id undefined');
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.parishe_id = undefined;
        }
        empresaCrudService.cargarParroquias(id, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayParroquiasDireccion = !data.error ? data : [];
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayParroquiasDireccion = [];
            deferred.reject(err);
        });
        return deferred.promise;
    };
    
    if (angular.isDefined($cookieStore.get('idAplicacion'))) {
        $scope.mostrarModulos($cookieStore.get('idAplicacion'));
    }

    catalogoService.getTiposRif($auth.getToken()).then(function (response) {
        if (!response.data.error) {
            $scope.arrayTiposRif = response.data;
        }
    });

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
            var newPage = 1;
        angular.element(function () {
            ongCrudService.getDataInformacion($auth.getToken(), id).then(function (response) {
                $rootScope.showOverlay = true;
                angular.forEach(response.data, function (obj) {
                    
                    $scope.modelo.type_rif_id = obj.type_rif_id ? parseInt(obj.type_rif_id, 10) : null;
                    $scope.modelo.rif = obj.rif;
                    $scope.modelo.name = obj.name;
                    $scope.modelo.tipo_organizacion_social_id = obj.tipo_organizacion_social_id ? parseInt(obj.tipo_organizacion_social_id, 10) : null;
                    $scope.modelo.company_name = obj.company_name;
                    $scope.modelo.official_gazette = obj.official_gazette ? obj.official_gazette : null;
                    $scope.modelo.took = obj.took ? parseInt(obj.took, 10) : null;
                    $scope.modelo.folio = obj.folio ? parseInt(obj.folio, 10) : null;
                    $scope.modelo.number = obj.number ? parseInt(obj.number, 10) : null;
                    $scope.modelo.year = obj.year ? parseInt(obj.year, 10) : null;
                    $scope.modelo.state_id  = obj.state_id ? parseInt(obj.state_id, 10) : null;
                    $scope.modelo.municipality_id = null;
                    $scope.modelo.parishe_id = null;
                    if ($scope.modelo.state_id) {
                        $scope.cargarMunicipios($scope.modelo.state_id).then(function () {
                            $scope.modelo.municipality_id = obj.municipality_id ? parseInt(obj.municipality_id, 10) : null;
                            if ($scope.modelo.municipality_id) {
                                $scope.cargarParroquias($scope.modelo.municipality_id).then(function () {
                                    $scope.modelo.parishe_id = obj.parishe_id ? parseInt(obj.parishe_id, 10) : null;
                                    
                                });
                            }
                        });
                    }
                    $scope.modelo.address = obj.address;
                    $scope.modelo.phone_1 = obj.phone_1 ? obj.phone_1 : null;
                    $scope.modelo.phone_2 = obj.phone_2 ? obj.phone_2 : null;
                    $scope.modelo.object = obj.object;
                    $rootScope.showOverlay = false;
                });
                var tiposObj = response.data.tipoOrganizacionSocial;
                    $scope.arrayTiposOng = [];
                    angular.forEach(tiposObj, function(valor, key) {
                        $scope.arrayTiposOng.push({ id: parseInt(key, 10), nombre: valor });
                    });

                var responsible = response.data.responsible;
                    $scope.arrayResponsible = [];
                    $scope.arrayResponsible = response.data.responsible;
                    /* angular.forEach(responsible, function(valor, key) {
                        $scope.arrayResponsible.push({ id: parseInt(key, 10), nombre: valor });
                    }); */
                    $scope.showOverlay = false;
            }).catch(function(error) {
                $scope.showOverlay = false;
            });
            
        });
    }


    $scope.onSubmit = function () {
        $rootScope.showOverlay = true;
        var id = $scope.modelo.id;
        ongCrudService.updateOng($auth.getToken(), id, $scope.modelo)
            .then(function(response) {
                messageBoxComunService.showDialog(null, null, 'ONG actualizada correctamente', null, 'alert');
                $scope.goToNextStep();
                 $rootScope.showOverlay = false;
            });
    }

    

    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.clear = false;
        $scope.modelo.id = dataModel.id;
        $scope.modelo.paisdireccion = { "id": dataModel.paisdireccion };
        var estadoPromise = $scope.cargarEstados();
        estadoPromise.then(function (d) {
            $scope.modelo.estadodireccion = { "id": dataModel.estadodireccion };
            if (dataModel.municipiodireccion != null) {
                if (dataModel.estadodireccion != undefined) {
                    var municipioPromise = $scope.cargarMunicipios({ "id": dataModel.estadodireccion });
                    municipioPromise.then(function (d) {
                        if (dataModel.municipiodireccion != undefined) {
                            $scope.modelo.municipiodireccion = { "id": dataModel.municipiodireccion };
                            var parroquiaPromise = $scope.cargarParroquias({ "id": dataModel.municipiodireccion });
                            parroquiaPromise.then(function (d) {
                                $scope.modelo.parroquiadireccion = { "id": dataModel.parroquiadireccion };
                                var sectorPromise = $scope.cargarSectores({ "id": dataModel.parroquiadireccion });
                                sectorPromise.then(function (d) {
                                    $scope.clear = true;
                                    $scope.modelo.sectordireccion = { "id": dataModel.sectordireccion };
                                });
                            });
                        } else {
                            $scope.clear = true;

                        }
                    });
                } else {
                    $scope.clear = true;

                }
            } else {
                $scope.clear = true;

            }
        });
        $scope.modelo.direccion = dataModel.direccion;
        $scope.modelo.telefonolocal3 = dataModel.telefonolocal3;
        $scope.modelo.telefonolocal1 = dataModel.telefonolocal1;
        $scope.modelo.telefonolocal2 = dataModel.telefonolocal2;
        $scope.modelo.fax = dataModel.fax;

    });
}])
.controller('ongResponsableCtrl', ['$auth','$scope', '$location', '$routeParams', '$cookieStore', '$rootScope', 'ongCrudService','loginCrudService','catalogoService', '$q', 'empresaCrudService', '$mdToast','messageBoxComunService', function($auth, $scope, $location, $routeParams, $cookieStore, $rootScope, ongCrudService, loginCrudService, catalogoService, $q, empresaCrudService, $mdToast,messageBoxComunService) {
    
    $scope.modelo = {
        ong_id: null,
        full_name: '',
        identity_card: null,
        email: '',
        phone_1_r: '',
        phone_2_r: ''
    };
    $rootScope.tabSelectedIndex = $rootScope.tabSelectedIndex || 0;
    $scope.tabSelectedIndex = $rootScope.tabSelectedIndex;
    $scope.$watch('tabSelectedIndex', function(newVal) {
        $rootScope.tabSelectedIndex = newVal;
    });
    $scope.goToNextStep = function() {
        $scope.tabSelectedIndex = $scope.tabSelectedIndex + 1;
    };
    

    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
    });
    $rootScope.mostrarMenu = true;
    $scope.mostrarModulos = function ($id) {
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
            $rootScope.menu = data.data;
            $rootScope.mostrarMenu = true;
            $rootScope.mostrarRegresar = true;
        })
    };

    $scope.clear = true;    
    if (angular.isDefined($cookieStore.get('idAplicacion'))) {
        $scope.mostrarModulos($cookieStore.get('idAplicacion'));
    }

    $scope.loadResponsable = function() {
        var id = $scope.modelo.id;
        if (id) {
            $rootScope.showOverlay = true;
            ongCrudService.getResponsable($auth.getToken(), id)
                .then(function(response) {
                    if (response.data && response.data.responsable) {
                        var responsable = response.data.responsable;
                            responsable.identity_card = responsable.identity_card ? parseInt(responsable.identity_card, 10) : null;
                            responsable.name = responsable.ong.name || '';
                           
                            responsable.phone_1_r = responsable.phone_1 || null;
                            responsable.phone_2_r = responsable.phone_2 || null;
                            $scope.modelo = responsable;
                            $rootScope.showOverlay = false;
                    }
                })
                .catch(function(error) {
                    // Manejo de error si lo deseas
                    $scope.modelo = {
                        ong_id: id,
                        full_name: '',
                        identity_card: null,
                        email: '',
                        phone_1_r: '',
                        phone_2_r: ''
                    };
                    $rootScope.showOverlay = false;
                });
        }
    };

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
        $scope.loadResponsable();
    }



    $scope.onSubmitResponsable = function () {
        $rootScope.showOverlay = true;
        var responsableToSend = {
            id: $scope.modelo.id,
            ong_id: $scope.modelo.ong_id,
            full_name: $scope.modelo.full_name,
            identity_card: $scope.modelo.identity_card,
            email: $scope.modelo.email,
            phone_1: $scope.modelo.phone_1_r,
            phone_2: $scope.modelo.phone_2_r
        };

        ongCrudService.updateResponsable($auth.getToken(), $scope.modelo.ong_id, responsableToSend)
            .then(function(response) {
                $rootScope.showOverlay = false;
                messageBoxComunService.showDialog(null, null, 'Responsable registrado exitosamente!', null, 'alert')
                .then(function() {
                    $scope.$parent.goToNextStep();
                });
            })
            .catch(function(error) {
                $rootScope.showOverlay = false;
                alert('Error al actualizar ONG');
            });
    }

   
}])
.controller('ongAyudasCtrl', [
  '$auth', '$scope', '$location', '$routeParams', '$cookieStore', '$rootScope',
  'ongCrudService', 'loginCrudService', 'catalogoService', '$q', 'empresaCrudService','$mdToast','$mdDialog','messageBoxComunService',
  function(
    $auth, $scope, $location, $routeParams, $cookieStore, $rootScope,
    ongCrudService, loginCrudService, catalogoService, $q, empresaCrudService, $mdToast, $mdDialog,messageBoxComunService
  ) {

    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
    });
    $rootScope.mostrarMenu = true;
    $scope.mostrarModulos = function ($id) {
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
            $rootScope.menu = data.data;
            $rootScope.mostrarMenu = true;
            $rootScope.mostrarRegresar = true;
        })
    };
    
    $rootScope.tabSelectedIndex = $rootScope.tabSelectedIndex || 0;
    $scope.tabSelectedIndex = $rootScope.tabSelectedIndex;
    $scope.$watch('tabSelectedIndex', function(newVal) {
        $rootScope.tabSelectedIndex = newVal;
    });
    $scope.goToNextStep = function() {
        $scope.tabSelectedIndex = $scope.tabSelectedIndex + 1;
    };

    $scope.clear = true;    
    if (angular.isDefined($cookieStore.get('idAplicacion'))) {
        $scope.mostrarModulos($cookieStore.get('idAplicacion'));
    }

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
    }

    $scope.ayudaSeleccionada = null;
    $scope.ayudasDisponibles = [];
    $scope.ayudasAsignadas = [];

    // Cargar ayudas técnicas disponibles
    catalogoService.getTipoAyudaTecnica($auth.getToken()).then(function(response) {
        $scope.ayudasDisponibles = response.data;
    });

    // Cargar ayudas ya asignadas a la ONG
    $scope.loadAyudasAsignadas = function() {
        var id = $routeParams.id || ($scope.modelo && $scope.modelo.id);
        if (id) {
            ongCrudService.getAyudasAsignadas($auth.getToken(), id)
                .then(function(response) {
                    $scope.ayudasAsignadas = response.data.ayudas || [];
                });
        }
    };

    // Agregar ayuda seleccionada
    $scope.agregarAyuda = function() {
        if (!$scope.ayudaSeleccionada) return;
        var id = $routeParams.id || ($scope.modelo && $scope.modelo.id);
        var ayuda = $scope.ayudaSeleccionada;
        ongCrudService.agregarAyuda($auth.getToken(), id, ayuda.id)
            .then(function(response) {
                $rootScope.showOverlay = false;
                //$scope.ayudasAsignadas.push(response.data.ayuda);
                $scope.ayudaSeleccionada = null;
                $scope.$emit('ayudasActualizadas');
                $scope.loadAyudasAsignadas();
                $mdToast.show(
                    $mdToast.simple()
                        .textContent('Ayuda técnica agregada')
                        .position('top right')
                        .hideDelay(2000)
                );
            });
    };

    // Editar ayuda
    $scope.editarAyuda = function(a) {
        a.editing = true;
        a.tipo_ayuda_tecnica_id_original = a.tipo_ayuda_tecnica_id;
    };

    $scope.guardarAyuda = function(a) {
    var id = $routeParams.id || ($scope.modelo && $scope.modelo.id);
    ongCrudService.actualizarAyuda($auth.getToken(), id, a.id, a.tipo_ayuda_tecnica_id)
        .then(function(response) {
            $rootScope.showOverlay = false;
            a.valor = response.data.ayuda.valor;
            a.editing = false;
            $scope.$emit('ayudasActualizadas');
            $mdToast.show(
                $mdToast.simple()
                    .textContent('Ayuda técnica actualizada')
                    .position('top right')
                    .hideDelay(2000)
            );
            $rootScope.showOverlay = false;
        });
};

    // Cancelar edición
    $scope.cancelarEdicion = function(a) {
        a.tipo_ayuda_tecnica_id = a.tipo_ayuda_tecnica_id_original;
        a.editing = false;
    };

    // Eliminar ayuda
    $scope.eliminarAyuda = function(a) {
        var confirm = $mdDialog.confirm()
            .title('¿Está seguro que desea eliminar esta ayuda?')
            .textContent('Esta acción no se puede deshacer.')
            .ariaLabel('Confirmar eliminación')
            .ok('Sí')
            .cancel('No');
        $mdDialog.show(confirm).then(function() {
            ongCrudService.eliminarAyuda($auth.getToken(), a.id)
                .then(function(response) {
                     $scope.loadAyudasAsignadas();
                     $scope.$emit('ayudasActualizadas');
                    $mdToast.show(
                        $mdToast.simple()
                            .textContent('Ayuda técnica eliminada')
                            .position('top right')
                            .hideDelay(2000)
                    );
                });
        });
    };
    

    if (angular.isDefined($routeParams.id)) {
        $scope.modelo.id = $routeParams.id;
        $scope.loadAyudasAsignadas();
    }

  }
])
.controller('ongBeneficiaryCtrl', [
  '$auth', '$scope', '$location', '$routeParams', '$cookieStore', '$rootScope',
  'ongCrudService', 'loginCrudService', 'catalogoService', '$q', 'empresaCrudService','$mdToast','$mdDialog','messageBoxComunService',
  function(
    $auth, $scope, $location, $routeParams, $cookieStore, $rootScope,
    ongCrudService, loginCrudService, catalogoService, $q, empresaCrudService, $mdToast, $mdDialog,messageBoxComunService
  ) {

    $scope.beneficiary = {
      identity_card_b: null,
      first_name: '',
      last_name: '',
      sex_id: null,
      email_b: '',
      birthdate: null,
      phone_1_b: '',
      phone_2_b: '',
      tipo_discapacidad_general_id: null,
      certificate_number: '',
      technical_help_id: null
    };

    

    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        $rootScope.user = data.data.user;
    });
    $rootScope.mostrarMenu = true;
    $scope.mostrarModulos = function ($id) {
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
            $rootScope.menu = data.data;
            $rootScope.mostrarMenu = true;
            $rootScope.mostrarRegresar = true;
        })
    };

    $scope.clear = true;    
    if (angular.isDefined($cookieStore.get('idAplicacion'))) {
        $scope.mostrarModulos($cookieStore.get('idAplicacion'));
    }

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
    }

    // Función para cargar las ayudas técnicas asignadas
    $scope.loadTechnicalHelps = function() {
        var id = $routeParams.id || ($scope.modelo && $scope.modelo.id);
        if (id) {
            ongCrudService.getTechnicalHelps($auth.getToken(), id).then(function(response) {
                $scope.technical_helps = response.data;
            });
        }
    };

    // Llama a la función al iniciar el controlador
    $scope.loadTechnicalHelps();

    // Escucha el evento y recarga la lista cuando se actualicen las ayudas
    $rootScope.$on('ayudasActualizadas', function() {
        $scope.loadTechnicalHelps();
        // Limpia la selección si ya no existe
        if ($scope.beneficiary.technical_help_id && 
            !$scope.technical_helps.some(h => h.id === $scope.beneficiary.technical_help_id)) {
            $scope.beneficiary.technical_help_id = null;
        }
    });

    $scope.beneficiaries = [];
    $scope.sexos = [];
    $scope.tipodiscapacidadgeneral = [];
    $scope.technical_helps = [];
    $scope.suspendWatch = false;


    catalogoService.getSexos($auth.getToken()).then(function(response) {
      $scope.sexos = response.data;
    });
    catalogoService.getTiposDiscapacidades($auth.getToken()).then(function(response) {
      $scope.tipodiscapacidadgeneral = response.data;
    });
    ongCrudService.getTechnicalHelps($auth.getToken(), $scope.modelo.id ).then(function(response) {
      $scope.technical_helps = response.data;
    });

    $scope.loadBeneficiaries = function() {
    var id = $scope.modelo.id;
        if (id) {
            ongCrudService.getBeneficiaries($auth.getToken(), id)
                .then(function(response) {
                    $scope.beneficiaries = response.data.beneficiaries || [];
                    $scope.$applyAsync();              
                });
        }
    };

    if (angular.isDefined($routeParams.id)) {
        $scope.modelo.id = $routeParams.id;
        $scope.loadBeneficiaries();
    }

    $scope.editingBeneficiary = false;
    $scope.editingIndex = null;


// Reemplaza el watch por función onBlur
$scope.buscarPorCedula = function() {
    var cedula = $scope.beneficiary.identity_card_b;
    if ($scope.suspendWatch) return;
    if (cedula && cedula.toString().length >= 5) {
        $rootScope.showOverlay = true;
        ongCrudService.buscarPersonaPorCedula($auth.getToken(), cedula)
            .then(function(response) {
                console.log("response", response)
                if (response.data && response.data.persona) {
                    var persona = response.data.persona;
                    $scope.beneficiary.first_name = persona.first_name || '';
                    $scope.beneficiary.last_name = persona.last_name || '';
                    $scope.beneficiary.sex_id = persona.sex_id || null;
                    $scope.beneficiary.email_b = persona.email || '';
                    $scope.beneficiary.birthdate = persona.birthdate ? new Date(persona.birthdate) : null;
                    $scope.beneficiary.phone_1_b = persona.phone_1 || '';
                    $scope.beneficiary.phone_2_b = persona.phone_2 || '';
                    $scope.beneficiary.tipo_discapacidad_general_id = persona.tipo_discapacidad_general_id || null;
                    $scope.beneficiary.certificate_number = persona.certificate_number || '';
                    $scope.beneficiary.technical_help_id = persona.technical_help_id || null;
                    $rootScope.showOverlay = false;
                } else {
                    $rootScope.showOverlay = false;
                    
                    messageBoxComunService.showDialog(null, null, '¡Debe registrar un PCD certificado antes de agregarlo como beneficiario!', null, 'alert')
                    // Limpiar campos si no existe
                    $scope.beneficiary.identity_card_b = '';
                    $scope.beneficiary.first_name = '';
                    $scope.beneficiary.last_name = '';
                    $scope.beneficiary.sex_id = null;
                    $scope.beneficiary.email_b = '';
                    $scope.beneficiary.birthdate = null;
                    $scope.beneficiary.phone_1_b = '';
                    $scope.beneficiary.phone_2_b = '';
                    $scope.beneficiary.tipo_discapacidad_general_id = null;
                    $scope.beneficiary.certificate_number = '';
                    $scope.beneficiary.technical_help_id = null;
                }
            });
    }
};

    $scope.onSubmitbeneficiary = function () {
        $scope.FormBeneficiary.$setSubmitted(); // Marca el formulario como enviado
        $rootScope.showOverlay = true;
        var id = $scope.modelo.id;
        if ($scope.FormBeneficiary.$valid) {
            var beneficiaryToSend = {
                identity_card: $scope.beneficiary.identity_card_b,
                first_name: $scope.beneficiary.first_name,
                last_name: $scope.beneficiary.last_name,
                sex_id: $scope.beneficiary.sex_id,
                email: $scope.beneficiary.email_b,
                birthdate: $scope.beneficiary.birthdate,
                phone_1: $scope.beneficiary.phone_1_b,
                phone_2: $scope.beneficiary.phone_2_b,
                tipo_discapacidad_general_id: $scope.beneficiary.tipo_discapacidad_general_id,
                certificate_number: $scope.beneficiary.certificate_number,
                technical_help_id: $scope.beneficiary.technical_help_id
            };

            if ($scope.editingBeneficiary && $scope.editingIndex !== null) {
                // Actualizar
                var beneficiaryId = $scope.beneficiaries[$scope.editingIndex].id;
                ongCrudService.updateBeneficiary($auth.getToken(), beneficiaryId, beneficiaryToSend)
                    .then(function(response) {
                        $scope.beneficiaries[$scope.editingIndex] = response.data.beneficiary;
                        $scope.editingBeneficiary = false;
                        $scope.editingIndex = null;
                        $scope.beneficiary = {  };
                        $scope.FormBeneficiary.$setPristine();
                        $scope.FormBeneficiary.$setUntouched();
                        $rootScope.showOverlay = false;
                        messageBoxComunService.showDialog(null, null, '¡Beneficiario actualizado exitosamente!', null, 'alert');
                    })
                    .catch(function(error) {
                        $rootScope.showOverlay = false;
                        messageBoxComunService.showDialog(null, null, 'Error al actualizar beneficiario', null, 'alert');
                    });
            } else {
                // Agregar
                ongCrudService.storeBeneficiary($auth.getToken(), id, beneficiaryToSend)
                    .then(function(response) {
                        $scope.beneficiaries.push(response.data.beneficiary);
                        $scope.beneficiary = { /* ...vacío... */ };
                        $scope.FormBeneficiary.$setPristine();
                        $scope.FormBeneficiary.$setUntouched();
                        $rootScope.showOverlay = false;
                        messageBoxComunService.showDialog(null, null, '¡Beneficiario guardado exitosamente!', null, 'alert');
                    })
                    .catch(function(error) {
                        $rootScope.showOverlay = false;
                        messageBoxComunService.showDialog(null, null, 'Error al guardar beneficiario', null, 'alert');
                    });
            }
        } else {
            $rootScope.showOverlay = false;
        }
    };

    $scope.editBeneficiary = function(index) {
        var beneficiary = $scope.beneficiaries[index];
        if (!beneficiary) return;
        $scope.suspendWatch = true;
        $scope.beneficiary = {
            identity_card_b: beneficiary.identity_card ? parseInt(beneficiary.identity_card, 10) : null,
            first_name: beneficiary.first_name,
            last_name: beneficiary.last_name,
            sex_id: beneficiary.sex_id,
            email_b: beneficiary.email,
            birthdate: beneficiary.birthdate ? new Date(beneficiary.birthdate) : null,
            phone_1_b: beneficiary.phone_1,
            phone_2_b: beneficiary.phone_2,
            tipo_discapacidad_general_id: beneficiary.tipo_discapacidad_general_id,
            certificate_number: beneficiary.certificate_number,
            technical_help_id: beneficiary.technical_help_id
        };
        $scope.editingBeneficiary = true;
        $scope.editingIndex = index;
    };

    $scope.removeBeneficiary = function(index) {
        var confirm = $mdDialog.confirm()
            .title('¿Está seguro que desea eliminar este beneficiario?')
            .textContent('Esta acción no se puede deshacer.')
            .ariaLabel('Confirmar eliminación')
            .ok('Sí')
            .cancel('No');
        $mdDialog.show(confirm).then(function() {
            var beneficiary = $scope.beneficiaries[index];
            ongCrudService.deleteBeneficiary($auth.getToken(), beneficiary.id)
                .then(function(response) {
                    $scope.beneficiaries.splice(index, 1);
                    $mdToast.show(
                        $mdToast.simple()
                            .textContent('Beneficiario eliminado')
                            .position('top right')
                            .hideDelay(2000)
                    );
                    // Limpiar formulario si el registro eliminado estaba siendo editado
                    if ($scope.editingBeneficiary && $scope.editingIndex === index) {
                        $scope.beneficiary = {
                            identity_card_b: null,
                            first_name: '',
                            last_name: '',
                            sex_id: null,
                            email_b: '',
                            birthdate: null,
                            phone_1_b: '',
                            phone_2_b: '',
                            tipo_discapacidad_general_id: null,
                            certificate_number: '',
                            technical_help_id: null
                        };
                        $scope.editingBeneficiary = false;
                        $scope.editingIndex = null;
                        if ($scope.FormBeneficiary) {
                            $scope.FormBeneficiary.$setPristine();
                            $scope.FormBeneficiary.$setUntouched();
                        }
                    }
                })
                .catch(function(error) {
                    $mdToast.show(
                        $mdToast.simple()
                            .textContent('Error al eliminar beneficiario')
                            .position('top right')
                            .hideDelay(2000)
                    );
                });
        }, function() {
            // Cancelado
        });        
    };

  }
])
.controller('ongDocumentacionCtrl', [
  '$auth', '$scope', '$routeParams', 'ongCrudService', '$mdToast','$location','messageBoxComunService','$rootScope',
  function($auth, $scope, $routeParams, ongCrudService, $mdToast, $location,messageBoxComunService,$rootScope) {

    $scope.documentacionOng = {};
    $scope.nuevoRif = null;
    $scope.nuevaActa = null;

    // Cargar documentación actual
    $scope.loadDocumentacion = function() {
        ongCrudService.getDocumentacion($auth.getToken(), $routeParams.id)
            .then(function(response) {
                $scope.documentacionOng = response.data.documentacion || {};
            });
    };

    $scope.loadDocumentacion();

    // Helpers para mostrar archivos
    $scope.isImage = function(filename) {
        return /\.(jpg|jpeg|png)$/i.test(filename || '');
    };
    $scope.getDocumentoUrl = function(filename) {
        return '/storage/uploads/ong/' + filename;
    };

    // Guardar o actualizar documentación
    $scope.guardarDocumentacion = function() {
        var formData = new FormData();

        if ($scope.nuevoRif) formData.append('rif', $scope.nuevoRif);
        if ($scope.nuevaActa) formData.append('acta', $scope.nuevaActa);
        if ($scope.documentacionOng.id) formData.append('id', $scope.documentacionOng.id);
        $rootScope.showOverlay = true;
        ongCrudService.guardarDocumentacion($auth.getToken(), $routeParams.id, formData)
            .then(function(response) {
                $rootScope.showOverlay = false;
                $mdToast.show(
                    $mdToast.simple()
                        .textContent('Documentación guardada correctamente')
                        .position('top right')
                        .hideDelay(3000)
                );
                $scope.loadDocumentacion();
                $scope.nuevoRif = null;
                $scope.nuevaActa = null;
                $location.path('/ong');
            })
            .catch(function(error) {
                $rootScope.showOverlay = false;
            });
    };
  }
]);
