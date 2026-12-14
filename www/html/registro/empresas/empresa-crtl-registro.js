'use strict';

angular.module('webJbApp.empresaModule').controller('empresaCreateRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$routeParams', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $routeParams) {
    $scope.clear = true;
    $rootScope.mostrarEmpresasRegistrada = true;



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

    // reCAPTCHA.setPublicKey('6LcxaJcUAAAAAJjJS5DDomkIFIbSfPV5embmR0ne');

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
        telefonolocal: '',
        telefonolocal1: '',
        telefonolocal2: '',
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
        telefonolocal: '',
        telefonolocal1representante: '',
        telefonolocal2representante: '',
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
        username: ''
    };


    $scope.activar_tab = function ($valor) {
        $scope.activarTabRepresentante = $valor;
        $scope.activarTabResponsable = $valor;
        $scope.activarTabDireccion = $valor;
        $scope.activarTabAccesibilidad = $valor;
        $scope.activarTabOtros = $valor;
    }

    /*    $scope.mostrarModulos = function($id){
    
            loginCrudService.getModulosChildByIdAndRol($auth.getToken(),$id).then(function(data){
                $rootScope.menu =data.data;
                $rootScope.mostrarMenu=true;
                $rootScope.mostrarRegresar=true;
            })
        };
        if(angular.isDefined($cookieStore.get('idAplicacion'))){
            $scope.mostrarModulos($cookieStore.get('idAplicacion'));
        }    */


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
                angular.forEach(response.data, function (obj) {
                    if (obj.Nombre) {
                        $scope.validRifDuplicado = true;
                    } else {
                        $scope.validRifDuplicado = false;

                    }
                });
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


    $scope.getEmpresaId = function () {
        empresaCrudService.getEmpresaIdByToken($auth.getToken()).then(function (data) {
            if (data) {
                if (data.data[0].Id) {
                    var id = data.data[0].Id;
                    $scope.modelo.id = id;
                    $scope.activar_tab(true);

                    //broadCastComunService.emitMsg('somemsg1',id);
                    angular.element(function () {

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
                                $scope.modelo.telefonolocal = obj.telefono1;
                                $scope.modelo.telefonolocal1 = obj.telefono2;
                                $scope.modelo.telefonolocal2 = obj.telefono3;
                                $scope.modelo.fax = obj.fax;
                                $scope.modelo.nombresresponsable = obj.responsableAplicacion;
                                $scope.modelo.apellidosresponsable = obj.ApellidoResposanble;
                                $scope.modelo.emailresponsable = obj.EmailResponsable;
                                $scope.modelo.tipocedula = { "id": obj.CodigoTipoCedulaRepresentante };
                                $scope.modelo.cedularepresentante = obj.cedulaRepresentanteLegal;
                                $scope.modelo.nombresrepresentante = obj.nombresRepresentanteLegal;
                                $scope.modelo.apellidosrepresentantes = obj.apellidosRepresentanteLegal;
                                $scope.modelo.telefonolocal = obj.telefono1RepresentanteLegal;
                                $scope.modelo.telefonolocal1representante = obj.telefono2RepresentanteLegal;
                                $scope.modelo.telefonolocal2representante = obj.telefono3RepresentanteLegal;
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
                                $scope.modelo.username = obj.username;
                                $rootScope.$broadcast('setIdempresa', $scope.modelo);
                            });
                        });
                    });
                } else {
                    $scope.activar_tab(false);
                }
            }
        })
    };

    $scope.getEmpresaId();

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
        $scope.activar_tab(true);

        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {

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
                    $scope.modelo.telefonolocal = obj.telefono1;
                    $scope.modelo.telefonolocal1 = obj.telefono2;
                    $scope.modelo.telefonolocal2 = obj.telefono3;
                    $scope.modelo.fax = obj.fax;
                    $scope.modelo.nombresresponsable = obj.responsableAplicacion;
                    $scope.modelo.apellidosresponsable = obj.ApellidoResposanble;
                    $scope.modelo.emailresponsable = obj.EmailResponsable;
                    $scope.modelo.tipocedula = { "id": obj.CodigoTipoCedulaRepresentante };
                    $scope.modelo.cedularepresentante = obj.cedulaRepresentanteLegal;
                    $scope.modelo.nombresrepresentante = obj.nombresRepresentanteLegal;
                    $scope.modelo.apellidosrepresentantes = obj.apellidosRepresentanteLegal;
                    $scope.modelo.telefonolocal = obj.telefono1RepresentanteLegal;
                    $scope.modelo.telefonolocal1representante = obj.telefono2RepresentanteLegal;
                    $scope.modelo.telefonolocal2representante = obj.telefono3RepresentanteLegal;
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
                    $scope.modelo.username = obj.username;
                    $rootScope.$broadcast('setIdempresa', $scope.modelo);
                });
            });
        });
    } else {
        $scope.activar_tab(false);
    }





}]).controller('direccionRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
        estadodireccion: '',
        municipiodireccion: '',
        parroquiadireccion: '',
        sectordireccion: '',
        direccion: '',
        telefonolocal: '',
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
            if (dataModel.municipiodireccion !== null) {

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
        $scope.modelo.telefonolocal = dataModel.telefonolocal;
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



}]).controller('userRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', 'usuarioCrudService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, usuarioCrudService) {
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


}]).controller('representanteRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
        tipocedula: '',
        cedularepresentante: '',
        nombresrepresentante: '',
        apellidosrepresentantes: '',
        telefonolocal: '',
        telefonolocal1representante: '',
        telefonolocal2representante: '',
        fax: '',
        emailrepresentante: '',
        cargo: '',
    };

    catalogoService.getTiposCedulasEmpresas($auth.getToken()).then(function (response) {
        $scope.arrayTiposCedulas = response.data;
    });



    catalogoService.getCargos($auth.getToken()).then(function (response) {
        $scope.arrayCargos = response.data;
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
        $scope.modelo.telefonolocal = dataModel.telefonolocal;
        $scope.modelo.telefonolocal1representante = dataModel.telefonolocal1representante;
        $scope.modelo.telefonolocal2representante = dataModel.telefonolocal2representante;
        $scope.modelo.fax = dataModel.fax;
        $scope.modelo.emailrepresentante = dataModel.emailrepresentante
        $scope.modelo.cargo = dataModel.cargo;

    });



}]).controller('accesibilidadRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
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
        herramienta: 'No'
    };

    function SuccesSendDataAccesibilidad(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTab', 1);
        });
    }

    function ErrorSendDataAccesibilidad(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.onSubmitAccesibilidad = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        empresaCrudService.putDataAccesibilidad($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataAccesibilidad(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataAccesibilidad(error);
        });
    }

    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.rampas = dataModel.rampas;
        $scope.modelo.accesibilidad = dataModel.accesibilidad;
        $scope.modelo.accesodirecto = dataModel.accesodirecto;
        $scope.modelo.transportepublico = dataModel.transportepublico;
        $scope.modelo.transporteempresa = dataModel.transporteempresa;
        $scope.modelo.vialidad = dataModel.vialidad;
        $scope.modelo.banosacondicionados = dataModel.banosacondicionados;
        $scope.modelo.escaleras = dataModel.escaleras;
        $scope.modelo.pasamanos = dataModel.pasamanos;
        $scope.modelo.pasillos = dataModel.pasillos;
        $scope.modelo.ascensores = dataModel.ascensores;
        $scope.modelo.puertasadaptadas = dataModel.puertasadaptadas;
        $scope.modelo.buenailuminacion = dataModel.buenailuminacion;
        $scope.modelo.senalizacionesluminosas = dataModel.senalizacionesluminosas;
        $scope.modelo.estacionanimientos = dataModel.estacionanimientos;
        $scope.modelo.senalizacion = dataModel.senalizacion;
        $scope.modelo.herramienta = dataModel.herramienta;
    });





}]).controller('otrosRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.modelo = {
        id: '',
        observaciones: '',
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
        empresaCrudService.putDataOtros($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataOtros(result);
            $location.path("/registroexitoso");

        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataOtros(error);
        });
    }

    $scope.$on('setIdempresa', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.observaciones = dataModel.observaciones;
    });



}]).controller('empresaIndexRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter) {


    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    $scope.activarBotonEnviarPassword = false;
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
                if ($scope.selectedItem.Estatus == "Inactiva") {
                    $scope.activarBotonEnviarPassword = true;
                    $scope.activarBotonDesactivarEmpresa = false;

                }
                if ($scope.selectedItem.Estatus == "Activa") {
                    $scope.activarBotonEnviarPassword = false;
                    $scope.activarBotonDesactivarEmpresa = true;
                }

            });
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        if ($scope.search) {
            empresaCrudService.getEmpresaBySearch($auth.getToken(), $scope.search).then(function (response) {
                $scope.grid.data = response.data;
            });

        } else {
            $scope.getModulos();
        }
    }



    $scope.getDataGrid = function () {
        empresaCrudService.getEmpresas($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data;
        });
    }
    $scope.getDataGrid();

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
                            messageBoxComunService.showDialog(null, null, value.mensaje, null, 'alert');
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


}]).controller('activarEmpresaRegistroCtrl', ['$auth', '$location', '$rootScope', 'empresaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$routeParams', function ($auth, $location, $rootScope, empresaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $routeParams) {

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
        telefonolocal: '',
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
        telefonolocal: '',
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
                    $scope.modelo.telefonolocal = obj.telefono1;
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
                $data = $scope.downloadPDF();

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
        telefonolocal: '',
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
        telefonolocal: '',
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
                    $scope.modelo.telefonolocal = obj.telefono1;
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


}]);
