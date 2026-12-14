// --- TABLAS Y CONTROLADORES PARA LOS NUEVOS TABS ---



'use strict';

angular.module('webJbApp.empresaModule').controller('empresaCreateCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$routeParams', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $routeParams) {
    $scope.clear = true;
    $scope.validarPeriodo = false;
    $scope.modelo = {
        id: '',
        tiporif: '',
        rif: '',
        razonsocial: '',
        tomo: '',
        folio: '',
        numero: '',
        ano: '',
        inscritoa: '',
        web: '',
        sectorempresa: '',
        tipoempresa: '',
        nropatronal: '',
        objeto: '',
        actividadEconomica: '',
        estadodireccion: '',
        municipiodireccion: '',
        parroquiadireccion: '',
        sectordireccion: '',
        direccion: '',
        telefonolocal1: '',
        telefonolocal2: '',
        telefonolocal3: '',
        fax: '',
        email: '',
        username: '',
        nombresresponsable: '',
        apellidosresponsable: '',
        emailresponsable: '',
        tipocedula: '',
        cedularepresentante: '',
        nombresrepresentante: '',
        apellidosrepresentantes: '',
        telefonolocal1representante: '',
        telefonolocal2representante: '',
        telefonolocal3representante: '',
        fax: '',
        emailrepresentante: '',
        cargo: '',
        rampas: 'No',
        accesibilidad: 'No',
        accesodirecto: 'No',
        transportepublico: 'No',
        transporteempresa: 'No',
        vialidad: 'No',
        banosacondicionados: 'No',
        escaleras: 'No',
        pasamanos: 'No',
        pasillos: 'No',
        ascensores: 'No',
        puertasadaptadas: 'No',
        buenailuminacion: 'No',
        senalizacionesluminosas: 'No',
        estacionanimientos: 'No',
        senalizacion: 'No',
        herramienta: 'No',
        observaciones: '',
        hospital_center: 'No',
        maintenance_and_repair: 'No',
        maintenance_and_repair_devices: 'No',
        ortesis_protesis: 'No',
        ortesis_laboratories: 'No',
        has_workers_interpretes: 'No',
        have_certificate: 'No',
        is_educational_center: 'No',
        has_delivered_homes: 'No',
        username: '',
        cesante: '',
    };


    $scope.activar_tab = function ($valor) {
        $scope.activarTabRepresentante = $valor;
        $scope.activarTabResponsable = $valor;
        $scope.activarTabDireccion = $valor;
        $scope.activarTabAccesibilidad = $valor;
        $scope.activarTabOtros = $valor;
    }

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


    $scope.toUpperCaseRif = function () {

        $scope.modelo.rif = $filter('uppercase')($scope.modelo.rif);
    }

    catalogoService.getTiposRif($auth.getToken()).then(function (response) {
        if (!response.data.error) {
            $scope.arrayTiposRif = response.data;
        }
    });

    catalogoService.getTiposSectorEmpresa($auth.getToken()).then(function (response) {
        if (!response.data.error) {
            $scope.arrayTiposSector = response.data;
        }
    });


    catalogoService.getTiposEmpresas($auth.getToken()).then(function (response) {
        if (!response.data.error) {

            $scope.arrayTiposEmpresas = response.data;
        }
    });

    catalogoService.getActividadesEconomicas($auth.getToken()).then(function (response) {
        if (!response.data.error) {

            $scope.arrayActividadEconomica = response.data;
        }
    });


    $scope.validarPeriodoRegistro = function (ano) {
        var fechanacimiento = new Date();

        if (fechanacimiento.getFullYear() < ano) {
            $scope.validarPeriodo = true;
        } else {
            $scope.validarPeriodo = false;
        }
    };

    function SuccesSendData(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.modelo.id = value.mensaje.id;
            $scope.tabSelectedIndex = 1;

        });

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
        if ($scope.modelo.id == '') {

            empresaCrudService.postDataInformacionBasica($auth.getToken(), $scope.modelo).then(function (response) {
                $scope.activar_tab(true);
                var result = angular.fromJson(response.data);
                SuccesSendData(result);
                $rootScope.$broadcast('getInsertIdempresa', $scope.modelo.id);

            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendData(error);
            });
        } else {
            empresaCrudService.putDataInformacionBasica($auth.getToken(), $scope.modelo).then(function (response) {

                var result = angular.fromJson(response.data);
                SuccesSendData(result);

            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendData(error);
            });
        }

    }

    $scope.verificarSiexisteRif = function ($rif) {

        if ($rif != undefined) {
            empresaCrudService.getEmpresaByRif($rif, $auth.getToken()).then(function (response) {

                if (response.data.length > 0) {
                    $scope.validRifDuplicado = response.data.length > 0;
                    console.log("$scope.validRifDuplicado", $scope.validRifDuplicado)

                }

            }).catch(function (err) {

            });
            var arr = $rif.split('-');
            if (arr[0].toLowerCase() == "g") {
                $scope.adscritoAvisible = false;
            } else {
                $scope.adscritoAvisible = true;
                $scope.modelo.inscritoa = "";
            }
        }




    }

    $scope.$on('setValueTab', function (ev, dataModel) {
        $scope.tabSelectedIndex += 1;
    });


    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
        $scope.activar_tab(true);

        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {
            $scope.showOverlay = true;
            empresaCrudService.getDataInformacionBasicaById($auth.getToken(), id).then(function (response) {
                angular.forEach(response.data, function (obj) {

                    $scope.modelo.tiporif = { "id": obj.codTipoRif };
                    $scope.modelo.rif = obj.Rif;
                    $scope.modelo.razonsocial = obj.Nombre;
                    $scope.modelo.tomo = obj.registroMercantilTomo;
                    $scope.modelo.folio = obj.registroMercantilFolio;
                    $scope.modelo.numero = parseInt(obj.registroMercantilNumero);
                    $scope.modelo.ano = parseInt(obj.registroMercantilAno);
                    $scope.modelo.inscritoa = obj.organismoInscritoA;
                    $scope.modelo.web = obj.paginaWeb;
                    $scope.modelo.sectorempresa = { "id": obj.codSectorEmpresa };
                    $scope.modelo.tipoempresa = { "id": obj.codTipoEmpresa };
                    $scope.modelo.nropatronal = obj.numeroPatronalIvss;
                    $scope.modelo.objeto = obj.objetoEmpresa;
                    $scope.modelo.actividadEconomica = { "id": obj.codActividadEconomica };
                    $scope.modelo.estadodireccion = obj.EstadoDireccion;
                    $scope.modelo.municipiodireccion = obj.MunicipioDireccion;
                    $scope.modelo.parroquiadireccion = obj.ParroquiaDireccion;
                    $scope.modelo.sectordireccion = obj.SectorDireccion;
                    $scope.modelo.direccion = obj.direccion;
                    $scope.modelo.telefonolocal3 = obj.telefono3;
                    $scope.modelo.telefonolocal1 = obj.telefono1;
                    $scope.modelo.telefonolocal2 = obj.telefono2;
                    $scope.modelo.fax = obj.fax;
                    $scope.modelo.nombresresponsable = obj.responsableAplicacion;
                    $scope.modelo.apellidosresponsable = obj.ApellidoResposanble;
                    $scope.modelo.emailresponsable = obj.EmailResponsable;
                    $scope.modelo.tipocedula = { "id": obj.CodigoTipoCedulaRepresentante };
                    $scope.modelo.cedularepresentante = obj.cedulaRepresentanteLegal;
                    $scope.modelo.nombresrepresentante = obj.nombresRepresentanteLegal;
                    $scope.modelo.apellidosrepresentantes = obj.apellidosRepresentanteLegal;
                    $scope.modelo.telefonolocal1representante = obj.telefonolocal1representante;
                    $scope.modelo.telefonolocal2representante = obj.telefonolocal2representante;
                    $scope.modelo.telefonolocal3representante = obj.telefonolocal3representante;
                    $scope.modelo.fax = obj.faxRepresentanteLegal;
                    $scope.modelo.emailrepresentante = obj.correoElectronicoRepresentanteLegal;
                    $scope.modelo.cargo = { "id": obj.CodigoCargoRepresentante };
                    $scope.modelo.rampas = obj.rampas;
                    $scope.modelo.accesibilidad = obj.accesibilidad;
                    $scope.modelo.accesodirecto = obj.accesoDirecto;
                    $scope.modelo.transportepublico = obj.transportePublico;
                    $scope.modelo.transporteempresa = obj.transporteEmpresa;
                    $scope.modelo.vialidad = obj.viabilidad;
                    $scope.modelo.banosacondicionados = obj.banosAcondicionados;
                    $scope.modelo.escaleras = obj.escaleras;
                    $scope.modelo.pasamanos = obj.pasamanos;
                    $scope.modelo.pasillos = obj.pasillos;
                    $scope.modelo.ascensores = obj.ascensores;
                    $scope.modelo.puertasadaptadas = obj.puertasAdaptadas;
                    $scope.modelo.buenailuminacion = obj.buenaIluminacion;
                    $scope.modelo.senalizacionesluminosas = obj.senalizacionesLuminosas;
                    $scope.modelo.estacionanimientos = obj.puestosDeEstacionamiento;
                    $scope.modelo.senalizacion = obj.senalizacion;
                    $scope.modelo.herramienta = obj.herramientasTecnologicas;
                    $scope.modelo.observaciones = obj.observaciones;
                    $scope.modelo.hospital_center = obj.hospital_center;
                    $scope.modelo.maintenance_and_repair = obj.maintenance_and_repair;
                    $scope.modelo.ortesis_protesis = obj.ortesis_protesis;
                    $scope.modelo.ortesis_laboratories = obj.ortesis_laboratories;
                    $scope.modelo.has_workers_interpretes = obj.has_workers_interpretes;
                    $scope.modelo.have_certificate = obj.have_certificate;
                    $scope.modelo.is_educational_center = obj.is_educational_center;
                    $scope.modelo.has_delivered_homes = obj.has_delivered_homes;
                    $scope.modelo.username = obj.username;
                    $rootScope.$broadcast('setIdempresa', $scope.modelo);
                    $rootScope.mostrarEmpresasRegistrada = false;
                });
                $scope.showOverlay = false;
            });
        });
    } else {
        $scope.activar_tab(false);
    }





}]).controller('direccionCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
        estadodireccion: '',
        municipiodireccion: '',
        parroquiadireccion: '',
        sectordireccion: '',
        direccion: '',
        telefonolocal3: '',
        telefonolocal1: '',
        telefonolocal2: '',
        fax: '',
        email: '',

    };

    $scope.clear = true;

    $scope.cargarEstados = function () {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.estado = undefined;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;

        }
        empresaCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayEstados = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayEstados = [];
            $scope.modelo.estado = undefined;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;

        });
        return deferred.promise;
    };

    $scope.cargarEstados();

    $scope.cargarMunicipios = function (id) {
        if (id == undefined)
            return;
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.municipiodireccion = undefined;
            $scope.modelo.parroquiadireccion = undefined;
        }
        empresaCrudService.cargarMunicipios(id.id, catalogoService, $auth.getToken()).then(function (data) {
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
        }
        empresaCrudService.cargarParroquias(id.id, catalogoService, $auth.getToken()).then(function (data) {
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

    function SuccesSendDataDireccion(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTab', 1);
        });

    }

    function ErrorSendDataDireccion(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');


    }
    $scope.onSubmitDireccion = function () {
        $scope.modelo.id = $scope.$parent.modelo.id
        empresaCrudService.putDataDireccion($auth.getToken(), $scope.modelo).then(function (response) {

            var result = angular.fromJson(response.data);
            SuccesSendDataDireccion(result);

        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataDireccion(error);
        });


    }



}]).controller('userCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', 'usuarioCrudService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, usuarioCrudService) {
    $scope.modelo = {
        id: '',
        nombresresponsable: '',
        apellidosresponsable: '',
        emailresponsable: '',
        username: ''
    };
    $scope.validEmailDuplicado = false;

    $scope.verificarSiexisteEmail = function ($email) {

        if ($email != undefined) {
            $scope.validEmailDuplicado = false;

            usuarioCrudService.getUserNameByEmailAndEmpresaID($auth.getToken(), $email, $scope.modelo.id).then(function (response) {

                angular.forEach(response.data, function (obj) {
                    if (obj.firstName) {
                        $scope.validEmailDuplicado = true;
                    } else {
                        $scope.validEmailDuplicado = false;

                    }
                });
            }).catch(function (err) {
                $scope.validEmailDuplicado = false;

            });
        }

    }
    /*
        $scope.$on('getInsertIdempresa', function(ev, dataModel){    
            $scope.modelo.id=dataModel;
        });    
    */
    function SuccesSendDataUser(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTab', 1);
        });

    }

    function ErrorSendDataUser(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');


    }
    $scope.onSubmitUser = function () {
        $scope.modelo.id = $scope.$parent.modelo.id
        empresaCrudService.putDataUser($auth.getToken(), $scope.modelo).then(function (response) {

            var result = angular.fromJson(response.data);
            SuccesSendDataUser(result);

        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataUser(error);
        });


    }


    $scope.verificarSiexisteUser = function ($username) {

        if ($username != undefined) {
            $scope.validUserDuplicado = false;

            usuarioCrudService.getUserNameAndEmpresaID($auth.getToken(), $username, $scope.modelo.id).then(function (response) {

                angular.forEach(response.data, function (obj) {
                    if (obj.firstName) {
                        $scope.validUserDuplicado = true;
                    } else {
                        $scope.validUserDuplicado = false;
                    }
                });
            }).catch(function (err) {
                $scope.validUserDuplicado = false;

            });
        }

    }


    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.nombresresponsable = dataModel.nombresresponsable;
        $scope.modelo.apellidosresponsable = dataModel.apellidosresponsable;
        $scope.modelo.emailresponsable = dataModel.emailresponsable;
        $scope.modelo.username = dataModel.username;
    });


}]).controller('representanteCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
        tipocedula: '',
        cedularepresentante: '',
        nombresrepresentante: '',
        apellidosrepresentantes: '',
        telefonolocal1representante: '',
        telefonolocal2representante: '',
        telefonolocal3representante: '',
        fax: '',
        emailrepresentante: '',
        cargo: '',
    };

    function getCatalogItemById(collection, value) {
        if (!angular.isArray(collection) || angular.isUndefined(value) || value === null || value === '') {
            return null;
        }

        var targetId = angular.isObject(value) ? value.id : value;
        var match = null;

        angular.forEach(collection, function (item) {
            if (match) {
                return;
            }

            if (String(item.id) === String(targetId)) {
                match = item;
            }
        });

        return match;
    }

    function syncRepresentanteSelections() {
        var tipoCedula = getCatalogItemById($scope.arrayTiposCedulas, $scope.modelo.tipocedula);
        if (tipoCedula) {
            $scope.modelo.tipocedula = tipoCedula;
        }

        var cargo = getCatalogItemById($scope.arrayCargos, $scope.modelo.cargo);
        if (cargo) {
            $scope.modelo.cargo = cargo;
        }
    }

    catalogoService.getTiposCedulasEmpresas($auth.getToken()).then(function (response) {
        $scope.arrayTiposCedulas = response.data;
        syncRepresentanteSelections();
    });

    catalogoService.getRepresentativeLegalPositions($auth.getToken()).then(function (response) {
        $scope.arrayCargos = response.data;
        syncRepresentanteSelections();
    });




    function SuccesSendDataRepresentante(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTab', 1);
        });
    }

    function ErrorSendDataRepresentante(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.onSubmitRepresentante = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        empresaCrudService.putDataRepresentante($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataRepresentante(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataRepresentante(error);
        });
    }


    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.tipocedula = dataModel.tipocedula;
        $scope.modelo.cedularepresentante = parseInt(dataModel.cedularepresentante);
        $scope.modelo.nombresrepresentante = dataModel.nombresrepresentante;
        $scope.modelo.apellidosrepresentantes = dataModel.apellidosrepresentantes;
        $scope.modelo.telefonolocal1representante = dataModel.telefonolocal1representante;
        $scope.modelo.telefonolocal2representante = dataModel.telefonolocal2representante;
        $scope.modelo.telefonolocal3representante = dataModel.telefonolocal3representante;
        $scope.modelo.fax = dataModel.fax;
        $scope.modelo.emailrepresentante = dataModel.emailrepresentante
        $scope.modelo.cargo = dataModel.cargo;

        syncRepresentanteSelections();

    });



}]).controller('accesibilidadCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$routeParams', '$mdDialog', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $routeParams, $mdDialog) {

    // Cargar documentos requeridos desde el backend para la empresa actual
    $scope.documentosRequeridos = [];
    $scope.documentosLoading = true;
    $scope.documentosError = false;

    function cargarDocumentosRequeridos() {


        if (!empresaId) {
            $scope.documentosLoading = false;
            $scope.documentosError = 'No se encontró el ID de la empresa.';
            return;
        }
        empresaCrudService.getDocumentosRequeridos(empresaId)
            .then(function (response) {
                $scope.documentosRequeridos = response.data;
                $scope.documentosLoading = false;
            })
            .catch(function () {
                $scope.documentosError = 'Error al cargar los documentos requeridos.';
                $scope.documentosLoading = false;
            });
    }
    var empresaId = $routeParams.id;
    // Si ya hay un id de empresa, cargar documentos al iniciar
    if (empresaId) {
        cargarDocumentosRequeridos();
    }

    // Escuchar cambios de empresa para recargar documentos
    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        cargarDocumentosRequeridos();
    });

    $scope.nextLastTab = function () {
        $scope.$emit('setValueTab', 1);
    };

    // Aprobar un documento
    $scope.aprobarDocumento = function (doc) {
        var docId = doc && (doc.document_bussine_id || doc.id);
        if (!docId) { return; }
        empresaCrudService.aprobarDocumento(docId)
            .then(function () {
                cargarDocumentosRequeridos();
                messageBoxComunService.showDialog(null, null, 'Documento aprobado correctamente.', null, 'alert');
            })
            .catch(function () {
                messageBoxComunService.showDialog(null, null, 'No se pudo aprobar el documento.', null, 'alert');
            });
    };

    // Denegar un documento con motivo
    $scope.denegarDocumento = function (doc) {
        var docId = doc && (doc.document_bussine_id || doc.id);
        if (!docId) { return; }
        $mdDialog.show({
            template: '<md-dialog aria-label="Denegar Documento">\
                            <form ng-cloak>\
                                <md-toolbar>\
                                    <div class="md-toolbar-tools">\
                                        <h2>Motivo de denegación</h2>\
                                    </div>\
                                </md-toolbar>\
                                <md-dialog-content style="max-width:800px;max-height:810px;">\
                                    <div class="md-dialog-content">\
                                        <md-input-container class="md-block">\
                                            <label>Indique el motivo</label>\
                                            <textarea ng-model="motivo" md-maxlength="500" rows="5"></textarea>\
                                        </md-input-container>\
                                    </div>\
                                </md-dialog-content>\
                                <md-dialog-actions layout="row">\
                                    <span flex></span>\
                                    <md-button ng-click="cancel()">Cancelar</md-button>\
                                    <md-button class="md-warn" ng-click="ok(motivo)">Denegar</md-button>\
                                </md-dialog-actions>\
                            </form>\
                        </md-dialog>',
            controller: ['$scope', '$mdDialog', function DialogCtrl($scope, $mdDialog) {
                $scope.motivo = '';
                $scope.cancel = function () { $mdDialog.cancel(); };
                $scope.ok = function (m) { $mdDialog.hide(m); };
            }]
        }).then(function (motivo) {
            if (!motivo) { return; }
            return empresaCrudService.denegarDocumento(docId, motivo)
                .then(function () {
                    cargarDocumentosRequeridos();
                    messageBoxComunService.showDialog(null, null, 'Documento denegado correctamente.', null, 'alert');
                })
                .catch(function () {
                    messageBoxComunService.showDialog(null, null, 'No se pudo denegar el documento.', null, 'alert');
                });
        });
    };
}]).controller('otrosCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
        observaciones: '',
        hospital_center: 'No',
        maintenance_and_repair: 'No',
        ortesis_protesis: 'No',
        ortesis_laboratories: 'No',
        has_workers_interpretes: 'No',
        have_certificate: 'No',
        is_educational_center: 'No',
        has_delivered_homes: 'No',
    };

    // Utilidad para saber si el switch debe estar checked
    $scope.isChecked = function (valor) {
        return valor === 'Si';
    };

    function SuccesSendDataOtros(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTab', 1);
        });
    }

    function ErrorSendDataOtros(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.onSubmitOtros = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        // Los switches ya envían 'Si' o 'No' según su estado
        empresaCrudService.putDataOtros($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataOtros(result);
            $location.path("/aplicaciones");
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataOtros(error);
        });
    }

    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.observaciones = dataModel.observaciones;
        $scope.modelo.hospital_center = dataModel.hospital_center === 'Si' ? 'Si' : 'No';
        $scope.modelo.maintenance_and_repair = dataModel.maintenance_and_repair === 'Si' ? 'Si' : 'No';
        $scope.modelo.ortesis_protesis = dataModel.ortesis_protesis === 'Si' ? 'Si' : 'No';
        $scope.modelo.ortesis_laboratories = dataModel.ortesis_laboratories === 'Si' ? 'Si' : 'No';
        $scope.modelo.has_workers_interpretes = dataModel.has_workers_interpretes === 'Si' ? 'Si' : 'No';
        $scope.modelo.have_certificate = dataModel.have_certificate === 'Si' ? 'Si' : 'No';
        $scope.modelo.is_educational_center = dataModel.is_educational_center === 'Si' ? 'Si' : 'No';
        $scope.modelo.has_delivered_homes = dataModel.has_delivered_homes === 'Si' ? 'Si' : 'No';
    });

}]).controller('empresaIndexCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$timeout', '$filter', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $timeout, $filter) {


    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.activarBotonEnviarPassword = false;
    $scope.activarBotonCese = false;
    $scope.activarBotonDesactivarEmpresa = false; // Agregar esta línea
    var handleUsuarioNoValido = function () {
        $rootScope.user = null;
        messageBoxComunService.showDialog(null, null, 'Sesion expirada. Por favor inicie sesion de nuevo.', null, 'alert');
        $location.path('/login');
    };

    loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
        if (data && data.data && data.data.user) {
            $rootScope.user = data.data.user;
        } else {
            handleUsuarioNoValido();
        }
    }, function () {
        handleUsuarioNoValido();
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
        data: [],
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

                if ($scope.selectedItem.Estatus == "Inactiva") {
                    $scope.activarBotonEnviarPassword = true;
                    $scope.activarBotonDesactivarEmpresa = false;

                }
                if ($scope.selectedItem.Estatus == "Activa") {
                    $scope.activarBotonEnviarPassword = false;
                    $scope.activarBotonDesactivarEmpresa = true;
                }

                // Lógica del cese para manejar diferentes formatos
                var cesanteValue = $scope.selectedItem.Cese;

                if (cesanteValue == "NO" || cesanteValue == "No" || cesanteValue == "no" || cesanteValue == false || cesanteValue == null || cesanteValue == undefined || cesanteValue == "") {
                    $scope.activarBotonCese = true;
                } else if (cesanteValue == "SI" || cesanteValue == "Si" || cesanteValue == "si" || cesanteValue == true) {
                    $scope.activarBotonCese = false;
                } else {
                    // Si no coincide con ningún valor esperado, por defecto activar
                    $scope.activarBotonCese = true;
                }
            });
            gridApi.pagination.on.paginationChanged($scope, function (newPage, pageSize) {
                $scope.getDataPaginate(newPage, pageSize);
            })
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;

    // Debounce de búsqueda (ms)
    $scope.searchDebounceMs = 3000;
    var searchDebouncePromise = null;

    $scope.select = function (reset) {
        if ($scope.search) {
            $scope.showOverlay = true;
            var currentPage = ($scope.gridOptions1 && $scope.gridOptions1.pagination)
                ? $scope.gridOptions1.pagination.getPage()
                : 1;
            var newPage = reset ? 1 : currentPage;
            var pageSize = $scope.grid.paginationPageSize || 10;

            empresaCrudService.getEmpresaBySearch($auth.getToken(), $scope.search, newPage, pageSize).then(function (response) {
                $scope.grid.data = response.data.data;
                $scope.grid.totalItems = response.data.total;
                $scope.showOverlay = false;
            });

        } else {
            // Sin término, recargar lista base desde página 1
            $scope.getDataGrid();
        }
    }

    // Ejecuta búsqueda con retardo mientras escribe
    $scope.onSearchInputChange = function () {
        if (searchDebouncePromise) {
            $timeout.cancel(searchDebouncePromise);
        }
        searchDebouncePromise = $timeout(function () {
            $scope.select(true);
        }, $scope.searchDebounceMs);
    };

    // Enter fuerza la búsqueda inmediata y cancela debounce
    $scope.onEnterSearch = function () {
        if (searchDebouncePromise) {
            $timeout.cancel(searchDebouncePromise);
            searchDebouncePromise = null;
        }
        $scope.select(true);
    };



    $scope.getDataGrid = function () {
        $scope.showOverlay = true;
        empresaCrudService.getEmpresas($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data.data;
            $scope.grid.totalItems = response.data.total;
            $scope.showOverlay = false;
        });
    }
    $scope.getDataGrid();

    $scope.getDataPaginate = function (newPage, pageSize) {
        $scope.showOverlay = true;
        empresaCrudService.getEmpresasPaginate(newPage, pageSize).then(function (response) {

            $scope.grid.data = response.data.data;
            $scope.grid.totalItems = response.data.total;
            $scope.showOverlay = false;
        });
    }

    // Limpiar timers al destruir el scope
    $scope.$on('$destroy', function () {
        if (searchDebouncePromise) {
            $timeout.cancel(searchDebouncePromise);
            searchDebouncePromise = null;
        }
    });



    $scope.editarItem = function () {
        if ($scope.selectedItem) {
            $location.path("/empresa/editar" + $scope.selectedItem.Id);
        }
    }

    $scope.removeItem = function () {
        if ($scope.selectedItem) {
            messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                if (result.result) {
                    empresaCrudService.deleteEmpresa($scope.selectedItem.Id, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        angular.forEach(result, function (value) {
                            var index = $scope.grid.data.indexOf($scope.selectedItem);
                            $scope.grid.data.splice(index, 1);
                            $scope.selectedItem = "";
                            messageBoxComunService.showDialog(null, null, 'Registro Eliminado', null, 'alert');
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
    $scope.create = function () {
        $location.path("/persona/discapacidad/registrar");
    }
    $scope.activarEmpresa = function () {
        /* empresaCrudService.postActivarEmpresa($auth.getToken(),$scope.selectedItem).then(function(response){
         }); */
        if ($scope.selectedItem.nombreResponsableAplicacion) {
            $location.path("/empresa/activarempresas" + $scope.selectedItem.Id);
        } else {
            messageBoxComunService.showDialog(null, null, "La empresa no registro un Responsable de la Aplicación", null, 'alert');
        }
    }
    $scope.desActivarEmpresa = function () {
        /* empresaCrudService.postActivarEmpresa($auth.getToken(),$scope.selectedItem).then(function(response){
         }); */
        $location.path("/empresa/desactivarempresas" + $scope.selectedItem.Id);
    }

    $scope.ceseEmpresa = function () {
        empresaCrudService.postCeseEmpresa($auth.getToken(), $scope.selectedItem.Id).then(function (response) {
            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value) {
                //$scope.modelo.cesante="SI"
                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                $scope.activarBotonCese = false;
                $scope.getDataGrid();
            });
        }, function (error) {
            var cadenaMensaje = "<ul class='list-group'>"
            var result = angular.fromJson(error.data);
            angular.forEach(result, function (value) {
                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');

        });

    }


}]).controller('empresaSeguimientoIndexCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter) {


    $scope.activarBotonEditar = false;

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
        data: [],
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
                if ($scope.selectedItem.Estatus == "Inactiva") {
                    $scope.activarBotonEnviarPassword = true;
                    $scope.activarBotonDesactivarEmpresa = false;

                }
                if ($scope.selectedItem.Estatus == "Activa") {
                    $scope.activarBotonEnviarPassword = false;
                    $scope.activarBotonDesactivarEmpresa = true;
                }
                if ($scope.selectedItem.Cesante == "NO") {
                    $scope.activarBotonCese = true
                    //$scope.activarBotonNoCese=true;   
                }
                if ($scope.selectedItem.Cesante == "SI") {
                    $scope.activarBotonCese = false;
                    //$scope.activarBotonNoCese=false;   
                }



            });
            gridApi.pagination.on.paginationChanged($scope, function (newPage, pageSize) {
                $scope.getDataPaginate(newPage, pageSize);
            })
        }
    };

    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        if ($scope.search) {
            console.log("Hay busqueda");
            $scope.showOverlay = true;
            var newPage = 1;
            var pageSize = $scope.grid.paginationPageSize || 10;

            if ($scope.gridOptions1 && $scope.gridOptions1.pagination) {
                newPage = $scope.gridOptions1.pagination.getPage();
                pageSize = $scope.grid.paginationPageSize;
            }


            empresaCrudService.getEmpresaBySearch($auth.getToken(), $scope.search, newPage, pageSize).then(function (response) {
                $scope.grid.data = response.data.data;
                $scope.grid.totalItems = response.data.total;
                $scope.showOverlay = false;
            });

        } else {
            console.log("No hay busqueda");
            $scope.getDataGrid();
        }
    }

    $scope.getDataGrid = function () {
        $scope.showOverlay = true;
        empresaCrudService.getEmpresas($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data.data;
            $scope.grid.totalItems = response.data.total;
            $scope.showOverlay = false;
        });
    }
    $scope.getDataGrid();

    $scope.getDataPaginate = function (newPage, pageSize) {
        $scope.showOverlay = true;
        empresaCrudService.getEmpresasPaginate(newPage, pageSize).then(function (response) {

            $scope.grid.data = response.data.data;
            $scope.grid.totalItems = response.data.total;
            $scope.showOverlay = false;
        });
    }

    $scope.editarItem = function () {
        if ($scope.selectedItem) {
            $location.path("/empresa/seguimientodetalle" + $scope.selectedItem.Id + "/" + $scope.selectedItem.Nombre);
        }
    }



}]).controller('activarEmpresaCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$routeParams', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $routeParams) {

    $scope.botonActivarEmpresa = true;

    $scope.modelo = {
        id: '',
        descTipoRif: '',
        rif: '',
        razonsocial: '',
        tomo: '',
        folio: '',
        numero: '',
        ano: '',
        inscritoa: '',
        web: '',
        sectorempresa: '',
        tipoempresa: '',
        nropatronal: '',
        objeto: '',
        actividadEconomica: '',
        estadodireccion: '',
        municipiodireccion: '',
        parroquiadireccion: '',
        sectordireccion: '',
        direccion: '',
        telefonolocal3: '',
        telefonolocal1: '',
        telefonolocal2: '',
        fax: '',
        email: '',
        nombresresponsable: '',
        apellidosresponsable: '',
        emailresponsable: '',
        tipocedula: '',
        cedularepresentante: '',
        nombresrepresentante: '',
        apellidosrepresentantes: '',
        telefonolocal3representante: '',
        telefonolocal1representante: '',
        telefonolocal2representante: '',
        fax: '',
        username: '',
        estatus: ''

    };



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

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;

        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {
            empresaCrudService.getDataInformacionBasicaById($auth.getToken(), id).then(function (response) {

                angular.forEach(response.data, function (obj) {
                    $scope.modelo.descTipoRif = obj.descTipoRif;
                    $scope.modelo.rif = obj.Rif;
                    $scope.modelo.razonsocial = obj.Nombre;
                    $scope.modelo.tomo = obj.registroMercantilTomo;
                    $scope.modelo.folio = obj.registroMercantilFolio;
                    $scope.modelo.numero = parseInt(obj.registroMercantilNumero);
                    $scope.modelo.ano = parseInt(obj.registroMercantilAno);
                    $scope.modelo.inscritoa = obj.organismoInscritoA;
                    $scope.modelo.web = obj.paginaWeb;
                    $scope.modelo.descripSectorEmpresa = obj.descripSectorEmpresa;
                    $scope.modelo.descripTipoEmpresa = obj.descripTipoEmpresa;
                    $scope.modelo.numeroPatronalIvss = obj.numeroPatronalIvss;
                    $scope.modelo.objeto = obj.objetoEmpresa;
                    $scope.modelo.descripcionActividadEconomica = obj.descripcionActividadEconomica;
                    $scope.modelo.estadodireccion = obj.EstadoDireccion;
                    $scope.modelo.municipiodireccion = obj.MunicipioDireccion;
                    $scope.modelo.parroquiadireccion = obj.ParroquiaDireccion;
                    $scope.modelo.sectordireccion = obj.SectorDireccion;
                    $scope.modelo.direccion = obj.direccion;
                    $scope.modelo.telefonolocal3 = obj.telefono1;
                    $scope.modelo.telefonolocal1 = obj.telefono2;
                    $scope.modelo.telefonolocal2 = obj.telefono3;
                    $scope.modelo.fax = obj.fax;
                    $scope.modelo.responsableAplicacion = obj.responsableAplicacion;
                    $scope.modelo.ApellidoResposanble = obj.ApellidoResposanble;
                    $scope.modelo.EmailResponsable = obj.EmailResponsable;
                    $scope.modelo.username = obj.username;
                    $scope.modelo.estatus = obj.Estatus;
                });
            });
        });

    }

    $scope.activarEmpresa = function () {
        empresaCrudService.postActivarEmpresa($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value) {
                $scope.modelo.estatus = "Activa"
                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                $scope.botonActivarEmpresa = false;
                //$data = $scope.downloadPDF();

            });
        }, function (error) {
            var cadenaMensaje = "<ul class='list-group'>"
            var result = angular.fromJson(error.data);

            angular.forEach(result, function (value) {
                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');

        });




    }






}]).controller('desactivarEmpresaCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$routeParams', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $routeParams) {

    $scope.botonDesActivarEmpresa = true;
    $scope.activarBotonCese = true;

    $scope.modelo = {
        id: '',
        descTipoRif: '',
        rif: '',
        razonsocial: '',
        tomo: '',
        folio: '',
        numero: '',
        ano: '',
        inscritoa: '',
        web: '',
        sectorempresa: '',
        tipoempresa: '',
        nropatronal: '',
        objeto: '',
        actividadEconomica: '',
        estadodireccion: '',
        municipiodireccion: '',
        parroquiadireccion: '',
        sectordireccion: '',
        direccion: '',
        telefonolocal3: '',
        telefonolocal1: '',
        telefonolocal2: '',
        fax: '',
        email: '',
        nombresresponsable: '',
        apellidosresponsable: '',
        emailresponsable: '',
        tipocedula: '',
        cedularepresentante: '',
        nombresrepresentante: '',
        apellidosrepresentantes: '',
        telefonolocal3representante: '',
        telefonolocal1representante: '',
        telefonolocal2representante: '',
        fax: '',
        username: '',
        estatus: ''

    };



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

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;

        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {
            empresaCrudService.getDataInformacionBasicaById($auth.getToken(), id).then(function (response) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.descTipoRif = obj.descTipoRif;
                    $scope.modelo.rif = obj.Rif;
                    $scope.modelo.razonsocial = obj.Nombre;
                    $scope.modelo.tomo = obj.registroMercantilTomo;
                    $scope.modelo.folio = obj.registroMercantilFolio;
                    $scope.modelo.numero = parseInt(obj.registroMercantilNumero);
                    $scope.modelo.ano = parseInt(obj.registroMercantilAno);
                    $scope.modelo.inscritoa = obj.organismoInscritoA;
                    $scope.modelo.web = obj.paginaWeb;
                    $scope.modelo.descripSectorEmpresa = obj.descripSectorEmpresa;
                    $scope.modelo.descripTipoEmpresa = obj.descripTipoEmpresa;
                    $scope.modelo.numeroPatronalIvss = obj.numeroPatronalIvss;
                    $scope.modelo.objeto = obj.objetoEmpresa;
                    $scope.modelo.descripcionActividadEconomica = obj.descripcionActividadEconomica;
                    $scope.modelo.estadodireccion = obj.EstadoDireccion;
                    $scope.modelo.municipiodireccion = obj.MunicipioDireccion;
                    $scope.modelo.parroquiadireccion = obj.ParroquiaDireccion;
                    $scope.modelo.sectordireccion = obj.SectorDireccion;
                    $scope.modelo.direccion = obj.direccion;
                    $scope.modelo.telefonolocal1 = obj.telefono1;
                    $scope.modelo.telefonolocal2 = obj.telefono2;
                    $scope.modelo.telefonolocal3 = obj.telefono3;
                    $scope.modelo.fax = obj.fax;
                    $scope.modelo.responsableAplicacion = obj.responsableAplicacion;
                    $scope.modelo.ApellidoResposanble = obj.ApellidoResposanble;
                    $scope.modelo.EmailResponsable = obj.EmailResponsable;
                    $scope.modelo.username = obj.username;
                    $scope.modelo.estatus = obj.Estatus;
                    $scope.modelo.cesante = obj.Cesante;
                });
            });
        });

    }

    $scope.desActivarEmpresa = function () {
        empresaCrudService.postDesActivarEmpresa($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            angular.forEach(result, function (value) {
                $scope.modelo.estatus = "Inactiva"
                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                $scope.botonActivarEmpresa = false;
            });
        }, function (error) {
            var cadenaMensaje = "<ul class='list-group'>"
            var result = angular.fromJson(error.data);
            angular.forEach(result, function (value) {
                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');

        });
    }

    /*$scope.ceseEmpresa = function(){
        empresaCrudService.postCeseEmpresa($auth.getToken(),$scope.modelo).then(function(response){
            var result = angular.fromJson(response.data);
             angular.forEach(result, function(value) { 
                    $scope.modelo.cesante="SI"
                    messageBoxComunService.showDialog(null, null,value.mensaje.msg,null,'alert');
                    $scope.activarBotonCese=false;
            }); 
        }, function(error) {
            var cadenaMensaje="<ul class='list-group'>"                  
            var result = angular.fromJson(error.data);
            angular.forEach(result, function(value) {
                    cadenaMensaje+= "<li class='list-group-item list-group-item-warning'>"+value.mensaje +"</li>";
            });  
            cadenaMensaje+="</ul>"
            messageBoxComunService.showDialog(null, null,cadenaMensaje,null,'alert');
         
        });

    }*/


}]).controller('maintenanceRepairCtrl', ['$scope', 'empresaCrudService', '$routeParams', function ($scope, empresaCrudService, $routeParams) {
    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.search = '';
    var empresaId = $routeParams.id;
    $scope.grid = {
        data: [],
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
                $scope.getDataPaginate(newPage, pageSize);
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        $scope.getDataGrid();
    };
    $scope.getDataGrid = function () {
        empresaCrudService.getMantenimientoReparacion(empresaId).then(function (response) {
            $scope.grid.data = response.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataPaginate = function (newPage, pageSize) {
        empresaCrudService.getMantenimientoReparacionPaginate(newPage, pageSize).then(function (response) {
            $scope.grid.data = response.data.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataGrid();
}]).controller('ortesisProtesisCtrl', ['$scope', 'empresaCrudService', '$routeParams', function ($scope, empresaCrudService, $routeParams) {
    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.search = '';
    var empresaId = $routeParams.id;
    $scope.grid = {
        data: [],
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
                $scope.getDataPaginate(newPage, pageSize);
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        $scope.getDataGrid();
    };
    $scope.getDataGrid = function () {
        empresaCrudService.getOrtesisProtesis(empresaId).then(function (response) {
            $scope.grid.data = response.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataPaginate = function (newPage, pageSize) {
        empresaCrudService.getOrtesisProtesisPaginate(newPage, pageSize).then(function (response) {
            $scope.grid.data = response.data.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataGrid();
}]).controller('ortesisLaboratoriesCtrl', ['$scope', 'empresaCrudService', '$routeParams', function ($scope, empresaCrudService, $routeParams) {
    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.search = '';
    var empresaId = $routeParams.id;
    $scope.grid = {
        data: [],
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
                $scope.getDataPaginate(newPage, pageSize);
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        $scope.getDataGrid();
    };
    $scope.getDataGrid = function () {
        empresaCrudService.getOrtesisLaboratories(empresaId).then(function (response) {
            $scope.grid.data = response.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataPaginate = function (newPage, pageSize) {
        empresaCrudService.getOrtesisLaboratoriesPaginate(newPage, pageSize).then(function (response) {
            $scope.grid.data = response.data.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataGrid();
}]).controller('interpretesCtrl', ['$scope', 'empresaCrudService', '$routeParams', function ($scope, empresaCrudService, $routeParams) {
    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.search = '';
    var empresaId = $routeParams.id;
    $scope.grid = {
        data: [],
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
                $scope.getDataPaginate(newPage, pageSize);
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        $scope.getDataGrid();
    };
    $scope.getDataGrid = function () {
        empresaCrudService.getInterpretes(empresaId).then(function (response) {
            $scope.grid.data = response.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataPaginate = function (newPage, pageSize) {
        empresaCrudService.getInterpretesPaginate(newPage, pageSize).then(function (response) {
            $scope.grid.data = response.data.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataGrid();
}]).controller('certificadosCtrl', ['$scope', 'empresaCrudService', '$routeParams', function ($scope, empresaCrudService, $routeParams) {
    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.search = '';
    var empresaId = $routeParams.id;
    $scope.grid = {
        data: [],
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
                $scope.getDataPaginate(newPage, pageSize);
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        $scope.getDataGrid();
    };
    $scope.getDataGrid = function () {
        empresaCrudService.getCertificados(empresaId).then(function (response) {
            $scope.grid.data = response.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataPaginate = function (newPage, pageSize) {
        empresaCrudService.getCertificadosPaginate(newPage, pageSize).then(function (response) {
            $scope.grid.data = response.data.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataGrid();
}]).controller('centroEducativoCtrl', ['$scope', 'empresaCrudService', '$routeParams', function ($scope, empresaCrudService, $routeParams) {
    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.search = '';
    var empresaId = $routeParams.id;
    $scope.grid = {
        data: [],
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
                $scope.getDataPaginate(newPage, pageSize);
            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        $scope.getDataGrid();
    };
    $scope.getDataGrid = function () {
        empresaCrudService.getCentroEducativo(empresaId).then(function (response) {
            $scope.grid.data = response.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataPaginate = function (newPage, pageSize) {
        empresaCrudService.getCentroEducativoPaginate(newPage, pageSize).then(function (response) {
            $scope.grid.data = response.data.data || [];
            $scope.grid.totalItems = response.data.total || 0;
        });
    };
    $scope.getDataGrid();
}]);

