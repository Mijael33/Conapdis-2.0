'use strict';

angular.module('webJbApp.empresaReporte').controller('empresaReporteCtrl', ['$auth', '$location', '$rootScope', 'personaReporteCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', 'empresaCrudService', 'empresaReporteCrudService', 'config', '$window',
    function ($auth, $location, $rootScope, personaReporteCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, empresaCrudService, empresaReporteCrudService, config, $window) {
        $scope.setModelo = function () {

            $scope.modelo = {
                municipiodireccion: '',
                estadodireccion: '',
                sectordireccion: '',
                fechadesde: '',
                fechahasta: ''
            };
        };

        $scope.descargar = false;
        $scope.parametrosDefinidos = [];
        $scope.valoresParametros = {};
        $scope.esSql = false;

        $scope.setModelo();

        catalogoService.getPais($auth.getToken()).then(function (response) {
            $scope.arrayPaisDireccion = response.data;
        }).catch(function (err) {
            console.log(err);
        });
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
                $scope.arrayMunicipiosDireccion = [];
                $scope.arrayParroquiasDireccion = [];
                $scope.arraySectores = [];

            }
            empresaCrudService.cargarEstados(id.id, catalogoService, $auth.getToken()).then(function (data) {
                if (!data.error) {
                    $scope.arrayEstadosDireccion = data;
                    deferred.resolve(data);
                } else {
                    $scope.arrayEstadosDireccion = [];
                }
            }).catch(function (err) {
                $scope.arrayEstadosDireccion = [];
                $scope.modelo.estadodireccion = undefined;
                $scope.modelo.municipiodireccion = undefined;
                $scope.modelo.parroquiadireccion = undefined;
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
                $scope.arrayParroquiasDireccion = [];
                $scope.arraySectores = [];
            }
            empresaCrudService.cargarMunicipios(id.id, catalogoService, $auth.getToken()).then(function (data) {
                if (!data.error) {
                    $scope.arrayParroquiasDireccion = [];
                    $scope.arrayMunicipiosDireccion = data;
                    deferred.resolve(data);
                } else {
                    $scope.arrayMunicipiosDireccion = [];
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
                $scope.arraySectores = [];
            }
            empresaCrudService.cargarParroquias(id.id, catalogoService, $auth.getToken()).then(function (data) {
                if (!data.error) {
                    $scope.arrayParroquiasDireccion = data;
                    deferred.resolve(data);
                } else {
                    $scope.arrayParroquiasDireccion = [];
                }
            }).catch(function (err) {
                $scope.arrayParroquiasDireccion = [];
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
            empresaCrudService.cargarSectores(id.id, catalogoService, $auth.getToken()).then(function (data) {
                if (!data.error) {
                    $scope.arraySectores = data;
                    deferred.resolve(data);
                }
            }).catch(function (err) {
                $scope.arraySectores = [];
            });

            return deferred.promise;

        };


        /* $scope.onEs = function(){
            empresaReporteCrudService.getEmpresasByfechas($auth.getToken(),$scope.modelo.fechadesde,$scope.modelo.fechahasta,$scope.modelo.paisdireccion,$scope.modelo.estadodireccion,$scope.modelo.municipiodireccion).then(function(data){
                $scope.ruta= config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/excel/'+data.data.nombrearchivo;
                $scope.descargar=true;
            });
        
        }; */


        empresaReporteCrudService.getReportes().then(function (resp) {
            // Asegura que sea array, si viene como objeto con .data, usa eso
            var lista = Array.isArray(resp.data) ? resp.data : (resp.data && Array.isArray(resp.data.data) ? resp.data.data : []);
            $scope.reportes = lista;
            console.log(resp, $scope.reportes);
            $scope.reportesFiltrados = lista.filter(function (r) {
                return r.modulo_id === 1 && r.is_active;
            });
        });

        $scope.cargarDatosReporte = function () {
            if (!$scope.reporteSeleccionado) return;
            $scope.cargando = true;
            $scope.datos = [];
            $scope.columnas = [];
            $scope.parametrosDefinidos = [];
            $scope.valoresParametros = {};
            $scope.esSql = false;

            empresaReporteCrudService.getReporte($scope.reporteSeleccionado.id).then(function (resp) {
                var d = resp.data && resp.data.data ? resp.data.data : resp.data;
                $scope.esSql = !!d.is_sql;
                var savedParams = Array.isArray(d.sql_parameters) ? d.sql_parameters : [];

                // Auto-detectar placeholders del SQL que no estén en las definiciones guardadas
                var allParams = angular.copy(savedParams);
                var savedNames = {};
                savedParams.forEach(function (p) { savedNames[p.name] = true; });

                if ($scope.esSql && d.custom_sql) {
                    var regex = /:([a-zA-Z_][a-zA-Z0-9_]*)/g;
                    var match;
                    while ((match = regex.exec(d.custom_sql)) !== null) {
                        var pName = match[1];
                        if (!savedNames[pName]) {
                            // Inferir tipo por nombre común
                            var dateNames = ['desde', 'hasta', 'fecha', 'date', 'inicio', 'fin', 'fecha_desde', 'fecha_hasta'];
                            var inferredType = 'text';
                            if (dateNames.indexOf(pName.toLowerCase()) !== -1) {
                                inferredType = 'date';
                            } else if (pName.toLowerCase() === 'anio' || pName.toLowerCase() === 'ano' || pName.toLowerCase() === 'year') {
                                inferredType = 'number';
                            }
                            allParams.push({
                                name: pName,
                                type: inferredType,
                                required: false,
                                description: pName.charAt(0).toUpperCase() + pName.slice(1),
                                default_value: null
                            });
                            savedNames[pName] = true;
                        }
                    }
                }

                $scope.parametrosDefinidos = allParams;
                // Inicializar valores por defecto
                allParams.forEach(function (p) {
                    $scope.valoresParametros[p.name] = p.default_value != null ? p.default_value : '';
                });
                // Si es SQL y no requiere parámetros, ejecutar de una vez
                if ($scope.esSql && allParams.length === 0) {
                    $scope.ejecutar();
                } else if (!$scope.esSql) {
                    // Para visual, ejecutar de inmediato
                    $scope.ejecutar();
                }
            }).finally(function () {
                $scope.cargando = false;
            });
        };

        $scope.ejecutar = function () {
            if (!$scope.reporteSeleccionado) return;
            $scope.cargando = true;
            $scope.datos = [];
            $scope.columnas = [];
            $scope.erroresReporte = null;

            // Preparar parámetros: convertir Date objects a string ISO para el backend
            var params = {};
            if ($scope.esSql) {
                angular.forEach($scope.valoresParametros, function (val, key) {
                    if (val instanceof Date) {
                        // Formatear como YYYY-MM-DD para el backend
                        var y = val.getFullYear();
                        var m = ('0' + (val.getMonth() + 1)).slice(-2);
                        var d = ('0' + val.getDate()).slice(-2);
                        params[key] = y + '-' + m + '-' + d;
                    } else {
                        params[key] = val;
                    }
                });
            }
            var payload = $scope.esSql ? { parameters: params } : { filters: {} };

            empresaReporteCrudService.ejecutarReporte($scope.reporteSeleccionado.id, payload).then(function (resp) {
                var result = resp.data;
                if (result && result.success === false) {
                    $scope.erroresReporte = (result.errors && result.errors.length) ? result.errors.join('. ') : 'Error desconocido al ejecutar el reporte.';
                    $scope.datos = [];
                    $scope.columnas = [];
                } else if (result && result.data) {
                    $scope.datos = result.data;
                    $scope.columnas = result.columns || ($scope.datos.length ? Object.keys($scope.datos[0]) : []);
                } else {
                    $scope.datos = [];
                    $scope.columnas = [];
                }
            }, function (err) {
                var msg = 'Error de conexión al ejecutar el reporte.';
                if (err && err.data && err.data.errors) {
                    msg = err.data.errors.join('. ');
                } else if (err && err.data && err.data.message) {
                    msg = err.data.message;
                }
                $scope.erroresReporte = msg;
            }).finally(function () {
                $scope.cargando = false;
            });
        };

        $scope.exportar = function (tipo) {
            if (!$scope.reporteSeleccionado) return;
            // Formatear Date objects a YYYY-MM-DD para la URL
            var params = {};
            if ($scope.esSql) {
                angular.forEach($scope.valoresParametros, function (val, key) {
                    if (val instanceof Date) {
                        var y = val.getFullYear();
                        var m = ('0' + (val.getMonth() + 1)).slice(-2);
                        var d = ('0' + val.getDate()).slice(-2);
                        params[key] = y + '-' + m + '-' + d;
                    } else {
                        params[key] = val;
                    }
                });
            }
            var url = empresaReporteCrudService.exportarReporte($scope.reporteSeleccionado.id, tipo, params);
            $window.open(url, '_blank');
        };

    }]);