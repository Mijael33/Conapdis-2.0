'use strict';

angular.module('webJbApp.catalogoModule').controller('catalogoCtrl', ['$auth', '$location', '$rootScope', '$scope',
    'messageBoxComunService', '$cookieStore', 'loginCrudService',
    'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'Upload', 'config', '$base64', '$routeParams', 'personaCrudService',
    function ($auth, $location, $rootScope,
        $scope, messageBoxComunService, $cookieStore, loginCrudService,
        catalogoService, $filter, $q, broadCastComunService, $timeout,
        $log, Upload, config, $base64, $routeParams, personaCrudService) {
        $scope.modelo = {
            id: '',
            descripcion: '',
            estatus: '',
            tabla: ''
        };


        $scope.statusVisible = false;
        $scope.mostrarModulos = function ($id) {

            loginCrudService.getModulosChildByIdAndRol($auth.getToken(), $id).then(function (data) {
                $rootScope.menu = data.data;
                $rootScope.mostrarMenu = true;
                $rootScope.mostrarRegresar = false;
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
            $scope.statusVisible = $selected.statusvisible;
            $scope.activarBotonEditar = false;
            $scope.modelo.id = "";
            $scope.modelo.descripcion = "";
            $scope.getDataGrid();

        }


        $scope.cargarEstados = function (id) {
            var deferred = $q.defer();
            personaCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
                if (!data.error) {
                    $scope.arrayEstadosDireccion = data;
                    deferred.resolve(data);
                }
            }).catch(function (err) {
                $scope.arrayEstadosDireccion = [];
            });
            return deferred.promise;
        };

        $scope.cargarEstados();

        $scope.arrayTabla = [
            { id: 1, valor: "Estatus", ruta: 'status/store', rutaconsulta: 'status', rutaactualizar: 'status/update', rutaeliminar: 'status/destroy', statusvisible: false },
            { id: 2, valor: "País", ruta: 'pais/store', rutaconsulta: 'pais', rutaactualizar: 'pais/update', rutaeliminar: 'pais/destroy', statusvisible: false },
            { id: 3, valor: "Tipos de Cedula", ruta: 'tiposcedulas/store', rutaconsulta: 'tiposcedulas', rutaactualizar: 'tiposcedulas/update', rutaeliminar: 'tiposcedulas/destroy', statusvisible: false },
            { id: 4, valor: "Estado Civil", ruta: 'estadosciviles/store', rutaconsulta: 'estadosciviles', rutaactualizar: 'estadosciviles/update', rutaeliminar: 'estadosciviles/destroy', statusvisible: false },
            { id: 5, valor: "Tipo Discapacidad", ruta: 'tiposdiscapacidad/store', rutaconsulta: 'tiposdiscapacidad', rutaactualizar: 'tiposdiscapacidad/update', rutaeliminar: 'tiposdiscapacidad/destroy', statusvisible: false },
            { id: 6, valor: "Grado Discapacidad", ruta: 'gradosdiscapacidades/store', rutaconsulta: 'gradosdiscapacidades', rutaactualizar: 'gradosdiscapacidades/update', rutaeliminar: 'gradosdiscapacidades/destroy', statusvisible: false },
            { id: 7, valor: "Origen de la Discapacidad", ruta: 'causasdiscapacidad/store', rutaconsulta: 'causasdiscapacidad', rutaactualizar: 'causasdiscapacidad/update', rutaeliminar: 'causasdiscapacidad/destroy', statusvisible: false },
            { id: 8, valor: "Niveles de Dependencia", ruta: 'nivelesdependencia/store', rutaconsulta: 'nivelesdependencia', rutaactualizar: 'nivelesdependencia/update', rutaeliminar: 'nivelesdependencia/destroy', statusvisible: false },
            { id: 9, valor: "Enfermedades", ruta: 'enfermedad/store', rutaconsulta: 'enfermedad', rutaactualizar: 'enfermedad/update', rutaeliminar: 'enfermedad/destroy', statusvisible: false },
            { id: 10, valor: "Medicamentos", ruta: 'medicamento/store', rutaconsulta: 'medicamento', rutaactualizar: 'medicamento/update', rutaeliminar: 'medicamento/destroy', statusvisible: false },
            { id: 11, valor: "Terapias", ruta: 'terapia/store', rutaconsulta: 'terapia', rutaactualizar: 'terapia/update', rutaeliminar: 'terapia/destroy', statusvisible: false },
            { id: 12, valor: "Actividades Limitadas", ruta: 'actividadeslimitadas/store', rutaconsulta: 'actividadeslimitadas', rutaactualizar: 'actividadeslimitadas/update', rutaeliminar: 'actividadeslimitadas/destroy', statusvisible: false },
            { id: 13, valor: "Tipo Ayuda Técnica", ruta: 'ayudatecnica/store', rutaconsulta: 'ayudatecnica', rutaactualizar: 'ayudatecnica/update', rutaeliminar: 'ayudatecnica/destroy', statusvisible: false },
            { id: 14, valor: "Tipo Misión", ruta: 'tipomision/store', rutaconsulta: 'tipomision', rutaactualizar: 'tipomision/update', rutaeliminar: 'tipomision/destroy', statusvisible: false },
            { id: 15, valor: "Razones de Inactividad", ruta: 'laboralinactivo/store', rutaconsulta: 'laboralinactivo', rutaactualizar: 'laboralinactivo/update', rutaeliminar: 'laboralinactivo/destroy', statusvisible: false },
            { id: 16, valor: "Grado de Instrucción", ruta: 'gradoinstruccion/store', rutaconsulta: 'gradoinstruccion', rutaactualizar: 'gradoinstruccion/update', rutaeliminar: 'gradoinstruccion/destroy', statusvisible: false },
            { id: 17, valor: "Especialidades-Mención", ruta: 'especialidades/store', rutaconsulta: 'especialidades', rutaactualizar: 'especialidades/update', rutaeliminar: 'especialidades/destroy', statusvisible: false },
            { id: 18, valor: "Tipos de Competencia", ruta: 'tiposcompetencia/store', rutaconsulta: 'tiposcompetencia', rutaactualizar: 'tiposcompetencia/update', rutaeliminar: 'tiposcompetencia/destroy', statusvisible: false },
            { id: 19, valor: "Rangos-Dominios", ruta: 'rangosdominios/store', rutaconsulta: 'rangosdominios', rutaactualizar: 'rangosdominios/update', rutaeliminar: 'rangosdominios/destroy', statusvisible: false },
            { id: 20, valor: "Actividades Económicas", ruta: 'actividadeseconomicas/store', rutaconsulta: 'actividadeseconomicas', rutaactualizar: 'actividadeseconomicas/update', rutaeliminar: 'actividadeseconomicas/destroy', statusvisible: false },
            { id: 21, valor: "Cargos", ruta: 'cargo/store', rutaconsulta: 'cargo', rutaactualizar: 'cargo/update', rutaeliminar: 'cargo/destroy', statusvisible: false },
            { id: 22, valor: "Motivos de Retiro", ruta: 'motivoretiro/store', rutaconsulta: 'motivoretiro', rutaactualizar: 'motivoretiro/update', rutaeliminar: 'motivoretiro/destroy', statusvisible: false },
            { id: 23, valor: "Sexos", ruta: 'sexo/store', rutaconsulta: 'sexo', rutaactualizar: 'sexo/update', rutaeliminar: 'sexo/destroy', statusvisible: false },
            { id: 24, valor: "Consejos Comunales", ruta: 'consejocomunal/store', rutaconsulta: 'consejocomunal', rutaactualizar: 'consejocomunal/update', rutaeliminar: 'consejocomunal/destroy', statusvisible: false },
            { id: 25, valor: "Tipos de Rif", ruta: 'tiposrif/store', rutaconsulta: 'tiposrif', rutaactualizar: 'tiposrif/update', rutaeliminar: 'tiposrif/destroy', statusvisible: false },
            { id: 26, valor: "Tipos de Empresa", ruta: 'tiposempresas/store', rutaconsulta: 'tiposempresas', rutaactualizar: 'tiposempresas/update', rutaeliminar: 'tiposempresas/destroy', statusvisible: false },
            { id: 27, valor: "Tipos de Sectores de Empresas", ruta: 'tipossectorempresa/store', rutaconsulta: 'tipossectorempresa', rutaactualizar: 'tipossectorempresa/update', rutaeliminar: 'tipossectorempresa/destroy', statusvisible: false },
            { id: 28, valor: "Periodos", ruta: 'periodo/store', rutaconsulta: 'periodo', rutaactualizar: 'periodo/update', rutaeliminar: 'periodo/destroy', statusvisible: true },
            { id: 29, valor: "Nacionalidades", ruta: 'nacionalidades/store', rutaconsulta: 'nacionalidades', rutaactualizar: 'nacionalidades/update', rutaeliminar: 'nacionalidades/destroy', statusvisible: false },
            { id: 30, valor: "Especialidades Medícas", ruta: 'especialidadesmedicas/store', rutaconsulta: 'especialidadesmedicas', rutaactualizar: 'especialidadesmedicas/update', rutaeliminar: 'especialidadesmedicas/destroy', statusvisible: false },
            { id: 31, valor: "Hospitales", ruta: 'hospitales/store', rutaconsulta: 'hospitales', rutaactualizar: 'hospitales/update', rutaeliminar: 'hospitales/destroy', statusvisible: false },
            { id: 32, valor: "Fenotipos", ruta: 'fenotipo/store', rutaconsulta: 'fenotipo', rutaactualizar: 'fenotipo/update', rutaeliminar: 'fenotipo/destroy', statusvisible: false },
            { id: 33, valor: "Alergias", ruta: 'alergia/store', rutaconsulta: 'alergia', rutaactualizar: 'alergia/update', rutaeliminar: 'alergia/destroy', statusvisible: false },
            { id: 34, valor: "Zonas", ruta: 'tipozona/store', rutaconsulta: 'tipozona', rutaactualizar: 'tipozona/update', rutaeliminar: 'tipozona/destroy', statusvisible: false },
            { id: 35, valor: "Vías", ruta: 'tipovia/store', rutaconsulta: 'tipovia', rutaactualizar: 'tipovia/update', rutaeliminar: 'tipovia/destroy', statusvisible: false },
            { id: 36, valor: "Centros de Salud", ruta: 'centrosalud/store', rutaconsulta: 'centrosalud', rutaactualizar: 'centrosalud/update', rutaeliminar: 'centrosalud/destroy', statusvisible: false },
            { id: 37, valor: "Tenencia de la Vivienda", ruta: 'tipotenencia/store', rutaconsulta: 'tipotenencia', rutaactualizar: 'tipotenencia/update', rutaeliminar: 'tipotenencia/destroy', statusvisible: false },
            { id: 38, valor: "Tipo de Vivienda", ruta: 'tipovivienda/store', rutaconsulta: 'tipovivienda', rutaactualizar: 'tipovivienda/update', rutaeliminar: 'tipovivienda/destroy', statusvisible: false },
            { id: 39, valor: "Tipo de Servicios", ruta: 'tiposervicio/store', rutaconsulta: 'tiposervicio', rutaactualizar: 'tiposervicio/update', rutaeliminar: 'tiposervicio/destroy', statusvisible: false },
            { id: 40, valor: "Procedencia del Agua", ruta: 'tipoprocedenciaagua/store', rutaconsulta: 'tipoprocedenciaagua', rutaactualizar: 'tipoprocedenciaagua/update', rutaeliminar: 'tipoprocedenciaagua/destroy', statusvisible: false },
            { id: 41, valor: "Procedencia de la Electricidad", ruta: 'tipoprocedenciaelectricidad/store', rutaconsulta: 'tipoprocedenciaelectricidad', rutaactualizar: 'tipoprocedenciaelectricidad/update', rutaeliminar: 'tipoprocedenciaelectricidad/destroy', statusvisible: false },
            { id: 42, valor: "Disposición de Residuos Fecales", ruta: 'tiporesiduos/store', rutaconsulta: 'tiporesiduos', rutaactualizar: 'tiporesiduos/update', rutaeliminar: 'tiporesiduos/destroy', statusvisible: false },
            { id: 43, valor: "Deportes", ruta: 'deporte/store', rutaconsulta: 'deporte', rutaactualizar: 'deporte/update', rutaeliminar: 'deporte/destroy', statusvisible: false },
            { id: 44, valor: "Actividades Culturales", ruta: 'actividadcultural/store', rutaconsulta: 'actividadcultural', rutaactualizar: 'actividadcultural/update', rutaeliminar: 'actividadcultural/destroy', statusvisible: false },
            { id: 45, valor: "Estudios o Carreras", ruta: 'carrera/store', rutaconsulta: 'carrera', rutaactualizar: 'carrera/update', rutaeliminar: 'carrera/destroy', statusvisible: false },
            { id: 46, valor: "Tipo de Beneficios", ruta: 'beneficio/store', rutaconsulta: 'beneficio', rutaactualizar: 'beneficio/update', rutaeliminar: 'beneficio/destroy', statusvisible: false },
            { id: 47, valor: "Etnias", ruta: 'etnia/store', rutaconsulta: 'etnia', rutaactualizar: 'etnia/update', rutaeliminar: 'etnia/destroy', statusvisible: false },
            { id: 48, valor: "Localización", ruta: 'localizacion/store', rutaconsulta: 'localizacion', rutaactualizar: 'localizacion/update', rutaeliminar: 'localizacion/destroy', statusvisible: false },
            { id: 49, valor: "Tipo de Intervención", ruta: 'tipointervencion/store', rutaconsulta: 'tipointervencion', rutaactualizar: 'tipointervencion/update', rutaeliminar: 'tipointervencion/destroy', statusvisible: false },
            { id: 50, valor: "Tipo de Supervisión", ruta: 'tiposupervicion/store', rutaconsulta: 'tiposupervicion', rutaactualizar: 'tiposupervicion/update', rutaeliminar: 'tiposupervicion/destroy', statusvisible: false },
            { id: 51, valor: "Presidente", ruta: 'presidente/store', rutaconsulta: 'presidente', rutaactualizar: 'presidente/update', rutaeliminar: 'presidente/destroy', statusvisible: false },
            { id: 52, valor: "Tipo Jornada", ruta: 'tiposjornadas/store', rutaconsulta: 'tiposjornadas', rutaactualizar: 'tiposjornadas/update', rutaeliminar: 'tiposjornadas/destroy', statusvisible: false },
            { id: 53, valor: "Motivo de Reimpresión", ruta: 'motivoreimpresion/store', rutaconsulta: 'motivoreimpresion', rutaactualizar: 'motivoreimpresion/update', rutaeliminar: 'motivoreimpresion/destroy', statusvisible: false },
            { id: 54, valor: "Géneros", ruta: 'genero/store', rutaconsulta: 'genero', rutaactualizar: 'genero/update', rutaeliminar: 'genero/destroy', statusvisible: false },
            { id: 55, valor: "Tipo Organizaciones Sociales", ruta: 'sociales/store', rutaconsulta: 'sociales', rutaactualizar: 'sociales/update', rutaeliminar: 'sociales/destroy', statusvisible: false },
            { id: 56, valor: "Animales Asistenciales", ruta: 'animales/store', rutaconsulta: 'animales', rutaactualizar: 'animales/update', rutaeliminar: 'animales/destroy', statusvisible: false },
            { id: 57, valor: "Profesiones", ruta: 'profesiones/store', rutaconsulta: 'profesiones', rutaactualizar: 'profesiones/update', rutaeliminar: 'profesiones/destroy', statusvisible: true },
        ];


        $scope.columnDefs = [
            { name: 'id', displayName: 'Id' },
            { name: 'valor', displayName: 'Valor' }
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
                    $scope.botonChangeStatus = true;

                });
            }
        };
        $scope.grid.multiSelect = false;
        $scope.grid.modifierKeysToMultiSelect = false;
        $scope.grid.noUnselect = true;

        $scope.getDataGrid = function () {
            catalogoService.getConsultaGeneral($auth.getToken(), $scope.modelo.tabla.rutaconsulta).then(function (response) {
                if (!response.data.error) {
                    $scope.construirEncabezado();
                    $scope.grid.data = response.data;
                } else {
                    $scope.grid.data = [];
                }

            }).catch(function (err) {
                $scope.grid.data = [];

            });
        }

        $scope.editarItem = function () {
            $scope.modelo.id = $scope.selectedItem.id;
            $scope.modelo.descripcion = $scope.selectedItem.valor;
            if ($scope.modelo.tabla.id == 28) {
                $scope.modelo.estatus = { id: $scope.selectedItem.estatus };
            }
            if ($scope.modelo.tabla.id == 31) {
                $scope.modelo.estadodireccion = { id: $scope.selectedItem.idEstado };
            }
        }



        $scope.arrayEstatus = [
            { id: 1, valor: "Activo" },
            { id: 2, valor: "Inactivo" }
        ];

        angular.element(function () {

            $scope.modelo.tabla = { id: 1, valor: "Estatus", ruta: 'status/store', rutaconsulta: 'status', rutaactualizar: 'status/update', rutaeliminar: 'status/destroy', statusvisible: false };
            $scope.getDataGrid();
        });
        $scope.construirEncabezado = function () {
            if ($scope.modelo.tabla.id == 31) {
                if ($scope.columnDefs.length < 3) {
                    $scope.columnDefs.push({ field: 'Estado', enableSorting: true }, { field: 'idEstado', enableSorting: true, visible: false });
                }
            } else {
                if ($scope.columnDefs.length > 2) {
                    $scope.columnDefs.splice($scope.columnDefs.length - 1, 1);
                    $scope.columnDefs.splice($scope.columnDefs.length - 1, 1);

                }
            }
        }

        function SuccesSendDataDatos(result) {
            $scope.$emit('setValueTab', 1);
            $scope.$emit('setVisibleTabdatosLaboral', 1);
            messageBoxComunService.showDialog(null, null, result.msg, null, 'alert');
            $scope.getDataGrid();
            $scope.modelo.id = null;
            $scope.modelo.descripcion = null;
            $scope.modelo.estatus = null;
            if ($scope.modelo.tabla.id == 31) {
                $scope.modelo.estadodireccion = null;
            }
            /*  angular.forEach(result, function (value, key) {
        
             }); */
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
                        catalogoService.delete($auth.getToken(), $scope.modelo.tabla.rutaeliminar, $scope.selectedItem.id).then(function (response) {
                            console.log(response)
                            var result = angular.fromJson(response.data);
                            var index = $scope.grid.data.indexOf($scope.selectedItem);
                            $scope.grid.data.splice(index, 1);
                            $scope.selectedItem = "";
                            messageBoxComunService.showDialog(null, null, response.data.msg, null, 'alert');
                            $scope.showOverlay = false;

                        }, function (data) {
                            var error = angular.fromJson(data.data);
                            messageBoxComunService.showDialog(null, null, error[0].mensaje.msg, null, 'alert');
                        });
                    }
                });
            }
        };

        $scope.cambiarStatus = function () {
            if ($scope.selectedItem) {
                messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                    if (result.result) {
                        catalogoService.putChangeStatus($auth.getToken(), $scope.modelo.tabla.rutaeliminar, $scope.selectedItem.id).then(function (response) {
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
            $scope.showOverlay = true;
            if (!$scope.modelo.id) {
                catalogoService.postDataDatos($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    if (result) {
                        SuccesSendDataDatos(result);
                        $scope.showOverlay = false;
                    }


                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                    $scope.showOverlay = false;
                });
            } else {
                catalogoService.putDataDatos($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    if (result) {
                        SuccesSendDataDatos(result);
                        $scope.showOverlay = false;
                    }


                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendDataDatos(error);
                    $scope.showOverlay = false;
                });
            }
        }
    }]);

