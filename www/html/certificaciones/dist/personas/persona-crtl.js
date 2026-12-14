'use strict';

angular.module('webJbApp.personaModule')
.controller('personaCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.clear = true;
    $scope.validarDireccion = false;
    $scope.setModelo = function () {
    

        $scope.modelo = {
            id: '',
            paisdireccion: { "id": 1 },
            estadodireccion: '',
            municipiodireccion: '',
            parroquiadireccion: '',
            sectordireccion: '',
            avcalle: '',
            edifcasa: '',
            accesibilidad: '1',
            tipozona: '',
            tipovia: [],
            centrosalud: [],
            tenencia: '',
            tipovivienda: '',
            condicionderiesgo: '',
            inspeccion: "no",
            servicios: [],
            procedenciaagua: [],
            procedenciaelectricidad: [],
            residuosfecales: [],
        };
    };

    $scope.setModelo();

    // Cargar estados automáticamente para Venezuela preseleccionado
    angular.element(function() {
        if ($scope.modelo.paisdireccion && $scope.modelo.paisdireccion.id === 1) {
            $scope.clear = false; // Evitar limpiar los campos
            personaCrudService.cargarEstados(1, catalogoService, $auth.getToken()).then(function (data) {
                if (!data.error) {
                    $scope.arrayEstadosDireccion = data;
                }
                $scope.clear = true;
            });
        }
    });

    $scope.$on('getInsertIdpersona', function (ev, dataModel) {
        if (dataModel) {
            $scope.modelo.id = dataModel;
        }
    });

    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });


    console.log("ENTRE EN EL CONTROLADOR DE PERSONA personaCtrl" )
    
    $scope.$on('setIdpersona', function (ev, dataModel) {
        
        $scope.clear = false;
        $scope.modelo.id = dataModel.id;
        $scope.modelo.paisdireccion = { "id": dataModel.paisdireccion };

        var estadoPromise = $scope.cargarEstados({ "id": dataModel.paisdireccion });
            
        if (dataModel.paisdireccion != null) {
            
            estadoPromise.then(function (d) {
                $scope.modelo.estadodireccion = { "id": dataModel.estadodireccion };
                    

                if (dataModel.estadodireccion != null) {
                   
                    var municipioPromise = $scope.cargarMunicipios({ "id": dataModel.estadodireccion });
                    municipioPromise.then(function (d) {
                        if (dataModel.municipiodireccion != undefined) {
                            $scope.modelo.municipiodireccion = { "id": dataModel.municipiodireccion };
                            if (dataModel.municipiodireccion != null) {
                                var parroquiaPromise = $scope.cargarParroquias({ "id": dataModel.municipiodireccion });
                                parroquiaPromise.then(function (d) {
                                    $scope.modelo.parroquiadireccion = { "id": dataModel.parroquiadireccion };
                                    if (dataModel.parroquiadireccion != null) {
                                        var sectorPromise = $scope.cargarSectores({ "id": dataModel.parroquiadireccion });
                                        sectorPromise.then(function (d) {
                                            $scope.clear = true;
                                            $scope.modelo.sectordireccion = { "id": dataModel.sectordireccion };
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
        } else {
            
            $scope.clear = true;

        }
        $scope.modelo.avcalle = dataModel.avcalle;
        $scope.modelo.edifcasa = dataModel.edifcasa;
        $scope.modelo.accesibilidad = dataModel.accesibilidad;
        $scope.modelo.tipozona = dataModel.tipozona;
        $scope.modelo.tenencia = dataModel.tenencia;
        $scope.modelo.tipovivienda = dataModel.tipovivienda;
        $scope.modelo.condicionderiesgo = dataModel.condicionderiesgo;
        $scope.modelo.inspeccion = dataModel.inspeccion;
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
        personaCrudService.cargarEstados(id.id, catalogoService, $auth.getToken()).then(function (data) {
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
        personaCrudService.cargarMunicipios(id.id, catalogoService, $auth.getToken()).then(function (data) {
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
        personaCrudService.cargarParroquias(id.id, catalogoService, $auth.getToken()).then(function (data) {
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

    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "caracteristicas");

    }

    $scope.previoInformacionBasica = function () {
        $scope.$emit('setValueTabPrev', "informacionbasica");
    }


    function SuccesSendDataDireccion(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            /* if($scope.$parent.activarTabRepresentante){
                 $scope.$emit('setValueTabPrev',"representante");
             }else{
                 $scope.$emit('setValueTabPrev',"discapacidad");
             }*/
            $scope.$emit('setValueTabPrev', "representante");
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
        personaCrudService.putDataDireccion($auth.getToken(), $scope.modelo).then(function (response) {

            var result = angular.fromJson(response.data);
            SuccesSendDataDireccion(result);

        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataDireccion(error);
        });


    }

    // El catálogo de países se cargará cuando se acceda al tab de dirección
    // No cargar automáticamente para optimizar la carga inicial
    $scope.arrayPaisDireccion = [];
    
    // Función para cargar datos de dirección solo cuando se necesiten
    function loadDireccionData() {
        if (!$scope.$parent.modelo.id || $scope.direccionDataLoaded) {
            return;
        }
        $scope.direccionDataLoaded = true;

        $scope.arrayCondicionRiesgo=[{id:"Ninguna",valor:"Ninguna"},
                            {id:"Vulnerable",valor:"Vulnerable"},
                            {id:"En Riesgo",valor:"En Riesgo"},
                            {id:"En Alto Riesgo",valor:"En Alto Riesgo"},
                            {id:"Reparacion de Vivienda",valor:"Reparación de Vivienda"},
                            ];

        // Rastrear peticiones usando el scope padre si está disponible
        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getTipoViaByPersona($auth.getToken(),$scope.$parent.modelo.id), 'Cargando tipos de vía...').then(function(response){
            if(!response.data.error){  
                angular.forEach(response.data,function(obj){
                        $scope.modelo.tipovia.push({id:obj.id,valor:obj.valor});
                });    
            }    
        });
        trackFn(personaCrudService.getTiposCentroSaludByPersona($auth.getToken(),$scope.$parent.modelo.id), 'Cargando centros de salud...').then(function(response){
            if(!response.data.error){  
                angular.forEach(response.data,function(obj){
                        $scope.modelo.centrosalud.push({id:obj.id,valor:obj.valor});
                });    
            }    
        });
        trackFn(personaCrudService.getTipoServicioByPersona($auth.getToken(),$scope.$parent.modelo.id), 'Cargando tipos de servicio...').then(function(response){
            if(!response.data.error){  
                angular.forEach(response.data,function(obj){
                        $scope.modelo.servicios.push({id:obj.id,valor:obj.valor});
                });    
            }    
        });
        trackFn(personaCrudService.getProcedenciaAguaByPersona($auth.getToken(),$scope.$parent.modelo.id), 'Cargando procedencia de agua...').then(function(response){
            if(!response.data.error){  
                angular.forEach(response.data,function(obj){
                        $scope.modelo.procedenciaagua.push({id:obj.id,valor:obj.valor});
                });    
            }    
        });
        trackFn(personaCrudService.getProcedenciaElectricidadByPersona($auth.getToken(),$scope.$parent.modelo.id), 'Cargando procedencia de electricidad...').then(function(response){
            if(!response.data.error){  
                angular.forEach(response.data,function(obj){
                        $scope.modelo.procedenciaelectricidad.push({id:obj.id,valor:obj.valor});
                });    
            }    
        });
        trackFn(personaCrudService.getTipoResiduosByPersona($auth.getToken(),$scope.$parent.modelo.id), 'Cargando tipos de residuos...').then(function(response){
            if(!response.data.error){  
                angular.forEach(response.data,function(obj){
                        $scope.modelo.residuosfecales.push({id:obj.id,valor:obj.valor});
                });    
            }    
        });
    }

    // Cargar datos cuando se accede al tab de dirección (tab index 2)
    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 2) {
            // Cargar catálogo de países si no está cargado
            if (!$scope.arrayPaisDireccion || $scope.arrayPaisDireccion.length === 0) {
                var tracker = $scope.$parent.loadingTracker;
                var trackFn = tracker ? function(promise, desc) {
                    tracker.startRequest(desc);
                    return promise.finally(function() { tracker.endRequest(); });
                } : function(promise) { return promise; };
                
                trackFn(catalogoService.getPais($auth.getToken()), 'Cargando países...').then(function (response) {
                    $scope.arrayPaisDireccion = response.data;
                }).catch(function (err) {
                    console.log(err);
                    $scope.arrayPaisDireccion = [];
                });
            }
            loadDireccionData();
        }
    });

    $scope.direccionDataLoaded = false;
            

}]).controller('caracteristicasCtrl', ['$route','$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', function ($route, $auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout) {

     $scope.validarDireccionNacimiento = false;

    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            fenotipo: '',
            tiposangre: '',
            tipocabello: '',
            colorcabello: '',
            colorojos: '',
            alergia: [],
            peso: '',
            estatura: ''
        };
    };

    $scope.$on('setIdpersona', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.fenotipo = dataModel.fenotipo;
        $scope.modelo.tiposangre = dataModel.tiposangre;
        $scope.modelo.tipocabello = { "id": dataModel.tipocabello };
        $scope.modelo.colorcabello = { "id": dataModel.colorcabello };
        $scope.modelo.colorojos = { "id": dataModel.colorojos };
        $scope.modelo.peso = dataModel.peso;
        $scope.modelo.estatura = dataModel.estatura;
    });

    // Función para cargar alergias solo cuando se necesiten
    function loadAlergiasData() {
        if (!$scope.$parent.modelo.id || $scope.alergiasDataLoaded) {
            return;
        }
        $scope.alergiasDataLoaded = true;

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getAlergiasByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando alergias...').then(function (response) {
            angular.forEach(response.data, function (obj) {
                if (!response.data.error) {
                    $scope.modelo.alergia.push({ id: obj.id, valor: obj.valor });
                }
            });
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 1) {
            loadAlergiasData();
        }
    });

    $scope.alergiasDataLoaded = false;

    $scope.arrayTipoSangre = [{ id: "O Positivo", valor: "O Positivo" },
    { id: "O Negativo", valor: "O Negativo" },
    { id: "A Positivo", valor: "A Positivo" },
    { id: "A Negativo", valor: "A Negativo" },
    { id: "B Positivo", valor: "B Positivo" },
    { id: "B Negativo", valor: "B Negativo" },
    { id: "AB Positivo", valor: "AB Positivo" },
    { id: "AB Negativo", valor: "AB Negativo" },
    { id: "No sabe", valor: "No sabe" },

    ];


    $scope.arrayColorOjos = [{ id: "Castaño", valor: "Castaño" },
    { id: "Negro", valor: "Negro" },
    { id: "Marrón", valor: "Gris" },
    { id: "Verde", valor: "Verde" },
    { id: "Azul", valor: "Azul" },
    { id: "Heterocromia", valor: "Heterocromia" },

    ];

    $scope.arrayTipoCabello = [{ id: "Liso", valor: "Liso" },
    { id: "Rizado", valor: "Rizado" },
    { id: "Crespo", valor: "Crespo" },
    { id: "Ondulado", valor: "Ondulado" },
    { id: "No tiene", valor: "No tiene" },

    ];

    $scope.arrayColorCabello = [{ id: "Amarillo", valor: "Amarillo" },
    { id: "Negro", valor: "Negro" },
    { id: "Gris", valor: "Gris" },
    { id: "Marron", valor: "Marron" },
    { id: "Castaño", valor: "Castaño" },
    { id: "No tiene", valor: "No tiene" }

    ];


    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });
    $scope.setModelo();


    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "informacionbasica");
    }


    function SuccesSendDatosCaracteristicas(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTabPrev', "direccion");
            // Usar $timeout para asegurar que el cambio de tab ocurra después del mensaje
            $timeout(function() {
                $scope.$emit('setValueTab', 2);
            }, 100);
        });

    }

    function ErrorSendDatosCaracteristicas(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');


    }
    $scope.onSubmitDatosCaracteristicas = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        
        // Preparar datos para enviar, extrayendo valores primitivos de objetos selectize
        var dataToSend = angular.copy($scope.modelo);
        
        // Extraer el value del objeto registromedico si es un objeto
        if (dataToSend.registromedico && angular.isObject(dataToSend.registromedico)) {
            dataToSend.registromedico = dataToSend.registromedico.value || dataToSend.registromedico.id || dataToSend.registromedico;
        }
        
        // Mostrar overlay de carga
        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc || 'Guardando datos...');
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };
        
        var promise = personaCrudService.putDatosCaracteristicas($auth.getToken(), dataToSend);
        trackFn(promise).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDatosCaracteristicas(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDatosCaracteristicas(error);
        });
    }

}]).controller('representantePersonaCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            cedularepresentante: '',
            nombresrepresentante: '',
            apellidosrepresentantes: '',
            nropartida: '',
            telefonolocalrepresentante: '',
            emailrepresentante: '',
            direccionrepresentante: '',
            representante: '',
            cuidador: '',
            tutor: ''
        };
    }
    $scope.setModelo();
    $scope.$on('setIdRepresentante', function (ev, dataModel) {
        $scope.modelo.id = dataModel.id;
        $scope.modelo.cedularepresentante = parseInt(dataModel.cedularepresentante);
        $scope.modelo.nombresrepresentante = dataModel.nombresrepresentante;
        $scope.modelo.apellidosrepresentantes = dataModel.apellidosrepresentantes;
        $scope.modelo.nropartida = dataModel.nropartida;
        $scope.modelo.telefonolocalrepresentante = dataModel.telefonolocalrepresentante;
        $scope.modelo.emailrepresentante = dataModel.emailrepresentante;
        $scope.modelo.direccionrepresentante = dataModel.direccionrepresentante;
        $scope.modelo.representante = dataModel.representante;
        $scope.modelo.cuidador = dataModel.cuidador;
        $scope.modelo.tutor = dataModel.tutor;

        // $scope.modelo.nrofolio=dataModel.nrofolio;

    });

    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "direccion");
    }


    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });

    $scope.$on('setMenorDeEdad', function (ev, menorDeEdad) {
        $scope.menorDeEdad = menorDeEdad;
    });


    function SuccesSendDataRepresentante(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            // Marcar que estamos avanzando hacia adelante antes de emitir los eventos
            $scope.$parent.lastMovedForward = true;
            // Primero habilitar el tab de documentos
            $scope.$emit('setValueTabPrev', "documentos");
            // Luego avanzar al siguiente tab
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
        personaCrudService.putDataRepresentante($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataRepresentante(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataRepresentante(error);
        });
    }


}]).controller('documentosPcdCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', '$filter', '$q', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, $filter, $q) {

    $scope.subiendo = false;
    $scope.errores = {};
    $scope.archivos = { cedula: null, informeClasificacion: [], informeMedico: [] };
    $scope.documentosExistentes = [];
    $scope.cargandoDocumentos = false;
    $scope.mostrarOverlay = false;

    function validarArchivo(file) {
        if (!file) return 'Archivo inválido';
        var permitido = ['image/jpeg','image/jpg','image/png','application/pdf'];
        if (permitido.indexOf(file.type) === -1) return 'Formato no permitido';
        if (file.size > 2 * 1024 * 1024) return 'Tamaño máximo 2MB';
        return null;
    }

    $scope.onFileSeleccion = function (event, tipo) {
        $scope.errores = $scope.errores || {};
        var input = event.target;
        var files = input.files || [];
        if (tipo === 1) {
            var err = validarArchivo(files[0]);
            $scope.errores.cedula = err;
            $scope.archivos.cedula = err ? null : files[0];
        } else if (tipo === 2) {
            $scope.archivos.informeClasificacion = [];
            for (var i=0;i<files.length;i++){
                var e = validarArchivo(files[i]);
                if (e) { $scope.errores.informeClasificacion = e; $scope.archivos.informeClasificacion = []; break; }
                $scope.errores.informeClasificacion = null;
                $scope.archivos.informeClasificacion.push(files[i]);
            }
        } else if (tipo === 3) {
            $scope.archivos.informeMedico = [];
            for (var j=0;j<files.length;j++){
                var em = validarArchivo(files[j]);
                if (em) { $scope.errores.informeMedico = em; $scope.archivos.informeMedico = []; break; }
                $scope.errores.informeMedico = null;
                $scope.archivos.informeMedico.push(files[j]);
            }
        }
        $scope.$applyAsync();
    };

    $scope.cargarDocumentosExistentes = function() {
        if (!$scope.$parent.modelo || !$scope.$parent.modelo.id || $scope.documentosDataLoaded) {
            return;
        }
        $scope.documentosDataLoaded = true;
        
        $scope.cargandoDocumentos = true;
        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { 
                tracker.endRequest();
                $scope.cargandoDocumentos = false;
            });
        } : function(promise) { 
            return promise.finally(function() { $scope.cargandoDocumentos = false; });
        };
        
        trackFn(personaCrudService.getDocumentosPcd($auth.getToken(), $scope.$parent.modelo.id), 'Cargando documentos...').then(function(response) {
            if (response.data && response.data.success) {
                $scope.documentosExistentes = response.data.documentos || [];
            }
        }, function(error) {
            console.error('Error al cargar documentos:', error);
        });
    };

    $scope.getDocumentoByTipo = function(tipo) {
        return $scope.documentosExistentes.find(function(doc) {
            return doc.tipo === tipo;
        });
    };

    $scope.getUrlDocumento = function(documento) {
        return personaCrudService.downloadDocumentoPcd($auth.getToken(), documento.id);
    };

                $scope.abrirDocumentoEnNuevaPestana = function(documento) {
                // Usar personaCrudService para hacer la petición autenticada
                var url = $scope.getUrlDocumento(documento);
                
                // Crear un enlace temporal y simular un click
                var link = document.createElement('a');
                link.href = url;
                link.target = '_blank';
                link.style.display = 'none';
                document.body.appendChild(link);
                
                // Simular click en el enlace
                link.click();
                
                // Remover el enlace temporal
                setTimeout(function() {
                    document.body.removeChild(link);
                }, 100);
            };

    // Los documentos se cargarán cuando se acceda al tab de documentos (tab index 4)
    // No cargar automáticamente para optimizar la carga inicial
    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 4) {
            $scope.cargarDocumentosExistentes();
        }
    });

    $scope.documentosDataLoaded = false;

    $scope.previo = function(){
        $scope.$emit('setValueTabPrev', 'representante');
    };

    $scope.canGuardarDocumentos = function () {
        return !($scope.errores.cedula || $scope.errores.informeClasificacion || $scope.errores.informeMedico);
    };

    $scope.onSubmitDocumentos = function(){
        if (!$scope.canGuardarDocumentos()) { return; }
        
        // Prevenir múltiples clicks
        if ($scope.subiendo) { return; }
        
        var clasif = $scope.archivos.informeClasificacion || [];
        var medico = $scope.archivos.informeMedico || [];
        var tieneArchivos = $scope.archivos.cedula || clasif.length > 0 || medico.length > 0;
        
        // Si no hay archivos nuevos para subir, simplemente avanzar al siguiente tab
        if (!tieneArchivos) {
            $scope.$parent.lastMovedForward = true;
            $scope.$emit('setValueTabPrev', 'discapacidad');
            $scope.$emit('setValueTab', 1);
            return;
        }
        
        $scope.subiendo = true;
        $scope.mostrarOverlay = true;
        
        var formData = new FormData();
        formData.append('id', $scope.$parent.modelo.id);
        if ($scope.archivos.cedula){ formData.append('cedula', $scope.archivos.cedula); }
        for (var i=0;i<clasif.length;i++){ formData.append('informe_clasificacion[]', clasif[i]); }
        for (var j=0;j<medico.length;j++){ formData.append('informe_medico[]', medico[j]); }

        personaCrudService.postDocumentosPcd($auth.getToken(), formData).then(function(response){
            $scope.subiendo = false;
            $scope.mostrarOverlay = false;
            var result = angular.fromJson(response.data);
            
            // Recargar documentos existentes después de guardar
            $scope.documentosDataLoaded = false;
            $scope.cargarDocumentosExistentes();
            
            // Mostrar modal de éxito y avanzar automáticamente
            messageBoxComunService.showDialog(null, null, 'Documentos guardados exitosamente', null, 'alert').then(function() {
                // Marcar que estamos avanzando hacia adelante antes de emitir los eventos
                $scope.$parent.lastMovedForward = true;
                // Primero habilitar el tab de discapacidades
                $scope.$emit('setValueTabPrev', 'discapacidad');
                // Luego avanzar al siguiente tab
                $scope.$emit('setValueTab', 1);
            });
            
        }, function(err){
            $scope.subiendo = false;
            $scope.mostrarOverlay = false;
            var mensaje = 'Error al subir documentos';
            if (err && err.data) {
                try {
                    var errorData = angular.fromJson(err.data);
                    if (errorData && errorData.error) {
                        mensaje = errorData.error;
                    }
                } catch (e) {
                    if (err.data.error) {
                        mensaje = err.data.error;
                    }
                }
            }
            messageBoxComunService.showDialog(null, null, mensaje, null, 'alert');
        });
    };

}]).controller('discapacidadesCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.validIngDiscapacidad = false;
    $scope.validIngDiscapacidadGeneral = false;
    $scope.validCountDiscapacidades = true;
    $scope.validIngDiscapacidadEspecifica = false;
    $scope.validIngAfectacion = false;
    $scope.validIngLocalizacion = false;
    $scope.validIngNivelDependencia = false;
    $scope.validIngCausaDiscapacidadEspecifica = false;
    $scope.validIngNivelFuncionamiento = false;
    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            discapacidades: []
        };


    };

    $scope.arrayNivelFuncionamiento = [{ id: 1, valor: "1" },
    { id: 2, valor: "2" },
    { id: 3, valor: "3" },
    { id: 4, valor: "4" }

    ];



    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "documentos");

    }

    $scope.previoDireccion = function () {
        $scope.$emit('setValueTabPrev', "direccion");

    }


    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
            $scope.limpiar();

        }
    });

    $scope.setModelo();

    $scope.cargarDiscapacidadGeneral = function (id) {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.selecteDiscapacidadGeneral = undefined;
            $scope.selecteDiscapacidadEspecifica = undefined;
            $scope.selecteAfectacion = undefined;
            //   $scope.selecteCondicion=undefined;
            $scope.selecteLocalizacion = undefined;
            $scope.arrayDiscapacidadGeneral = [];

        }
        personaCrudService.cargarDiscapacidadGeneral(id.id, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayDiscapacidadGeneral = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayDiscapacidadGeneral = [];
            $scope.arrayDiscapacidadEspecifica = [];
            $scope.arrayAfectacion = [];
            $scope.selecteDiscapacidadGeneral = undefined;
            $scope.selecteDiscapacidadEspecifica = undefined;
            $scope.selecteAfectacion = undefined;
            // $scope.selecteCondicion=undefined;
            //$scope.selecteLocalizacion=undefined;
            //$scope.selecteCausaDiscapacidad=undefined;
            // $scope.selecteCausaEspecifica=undefined;
        });
        return deferred.promise;
    };

    $scope.cargarDiscapacidadEspecifica = function (id) {
        $scope.cargarLocalizacion(id);
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.selecteDiscapacidadEspecifica = undefined;
            $scope.selecteAfectacion = undefined;
            //$scope.selecteCondicion=undefined;
            //$scope.selecteLocalizacion=undefined;

        }
        personaCrudService.cargarDiscapacidadEspecifica(id.id, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayDiscapacidadEspecifica = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayDiscapacidadEspecifica = [];
            $scope.selecteDiscapacidadEspecifica = undefined;
            $scope.selecteAfectacion = undefined;
            //$scope.selecteCondicion=undefined;

            //$scope.selecteLocalizacion=undefined;

        });
        return deferred.promise;
    };

    $scope.cargarAfectacion = function (id) {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.selecteAfectacion = undefined;
            //$scope.selecteCondicion=undefined;
            //$scope.selecteLocalizacion=undefined;

        }
        personaCrudService.cargarAfectacion(id.id, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayAfectacion = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayAfectacion = [];
            $scope.selecteAfectacion = undefined;
            //$scope.selecteCondicion=undefined;
            // $scope.selecteLocalizacion=undefined;

        });
        return deferred.promise;
    };


    $scope.cargarCausaEspecifica = function (id) {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.selecteCausaEspecifica = undefined;
        }
        personaCrudService.cargarCausaEspecifica(id.id, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayCausasEspecifica = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayCausasEspecifica = [];
            $scope.selecteCausaEspecifica = undefined;
        });
        return deferred.promise;
    };


    /*$scope.cargarCondicion= function(id){
        var deferred = $q.defer();
        if($scope.clear){   
            $scope.selecteCondicion=undefined;
            $scope.selecteLocalizacion=undefined;

        }    
        personaCrudService.cargarCondicion(id.id,catalogoService,$auth.getToken()).then(function(data){
            $scope.arrayCondicion=data;
            deferred.resolve(data);
        }).catch(function(err){
            $scope.arrayCondicion=[];
            $scope.selecteCondicion=undefined;
            $scope.selecteLocalizacion=undefined;

        });
        return deferred.promise;
    };*/

    $scope.cargarLocalizacion = function (id) {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.selecteLocalizacion = undefined;
        }
        personaCrudService.cargarLocalizacion(id.id, catalogoService, $auth.getToken()).then(function (data) {
            $scope.arrayLocalizacion = data;
            deferred.resolve(data);
        }).catch(function (err) {
            $scope.arrayLocalizacion = [];
            $scope.selecteLocalizacion = undefined;
        });
        return deferred.promise;
    };

    $scope.limpiar = function () {
        $scope.selecteDiscapacidadGeneral = undefined;
        $scope.selecteDiscapacidadEspecifica = undefined;
        $scope.selecteAfectacion = undefined;
        //$scope.selecteCondicion=undefined;
        $scope.selecteCausaEspecifica = undefined;
        $scope.selecteLocalizacion = undefined;
        $scope.selecteDiscapacidad = undefined;
        $scope.selecteCausaDiscapacidad = undefined;
        //$scope.selecteGrado=undefined;
        $scope.selecteNivelDependencia = undefined;
        $scope.selecteNivelFuncionamiento = undefined;
    }

    $scope.addDiscapacidad = function () {
        var existe = false;
        var validar = true;

        /* angular.forEach($scope.modelo.discapacidades, function(discapacidad) {
             if($scope.selecteDiscapacidad.valor ==discapacidad.valorDiscapacidad){
                 existe=true;
             }
         });*/
        if (!angular.isObject($scope.selecteNivelFuncionamiento)) {
            $scope.validIngNivelFuncionamiento = true;
            validar = false;

        }

        if (!angular.isObject($scope.selecteDiscapacidad)) {
            $scope.validIngDiscapacidad = true;
            validar = false;
        }
        if (!angular.isObject($scope.selecteDiscapacidadGeneral)) {
            $scope.validIngDiscapacidadGeneral = true;
            validar = false;
        }
        if (!angular.isObject($scope.selecteDiscapacidadEspecifica)) {
            $scope.validIngDiscapacidadEspecifica = true;
            validar = false;
        }
        if (!angular.isObject($scope.selecteAfectacion)) {
            $scope.validIngAfectacion = true;
            validar = false;
        }
        if (!angular.isObject($scope.selecteLocalizacion)) {
            $scope.validIngLocalizacion = true;
            validar = false;
        }

        if (!angular.isObject($scope.selecteCausaDiscapacidad)) {
            $scope.validIngCausaDiscapacidad = true;
            validar = false;
        }

        if (!angular.isObject($scope.selecteCausaEspecifica)) {
            $scope.validIngCausaDiscapacidadEspecifica = true;
            validar = false;
        }

        if (!angular.isObject($scope.selecteGrado)) {
            $scope.validIngGrado = true;
            validar = false;
        }
        if (!angular.isObject($scope.selecteNivelDependencia)) {
            $scope.validIngNivelDependencia = true;
            validar = false;
        }



        if (validar) {
            existe = ($scope.modelo.discapacidades || []).some(function (discapacidad) {
                return discapacidad.idDiscapacidad === $scope.selecteDiscapacidad.id &&
                    discapacidad.idDiscapacidadGeneral === $scope.selecteDiscapacidadGeneral.id &&
                    discapacidad.idDiscapacidadEspecifica === $scope.selecteDiscapacidadEspecifica.id &&
                    discapacidad.idAfectacion === $scope.selecteAfectacion.id &&
                    discapacidad.idLocalizacion === $scope.selecteLocalizacion.id &&
                    discapacidad.idCausaDiscapacidad === $scope.selecteCausaDiscapacidad.id &&
                    discapacidad.idCausaEspecifica === $scope.selecteCausaEspecifica.id &&
                    discapacidad.idNivelDependencia === $scope.selecteNivelDependencia.id &&
                    discapacidad.idGradosDispacacidades === $scope.selecteGrado.id &&
                    discapacidad.valorNivelFuncionamiento === $scope.selecteNivelFuncionamiento.valor;
            });

            $scope.validIngDiscapacidad = false;
            $scope.validIngCausaDiscapacidad = false;
            if (!existe) {
                $scope.validCountDiscapacidades = false;
                $scope.modelo.discapacidades.push({
                    idRegistroDiscapacidad: null,
                    idDiscapacidad: angular.isUndefined($scope.selecteDiscapacidad) ? null : $scope.selecteDiscapacidad.id,
                    valorDiscapacidad: angular.isUndefined($scope.selecteDiscapacidad) ? null : $scope.selecteDiscapacidad.valor,
                    idDiscapacidadGeneral: angular.isUndefined($scope.selecteDiscapacidadGeneral) ? null : $scope.selecteDiscapacidadGeneral.id,
                    valorDiscapacidadGeneral: angular.isUndefined($scope.selecteDiscapacidadGeneral) ? null : $scope.selecteDiscapacidadGeneral.valor,
                    idDiscapacidadEspecifica: angular.isUndefined($scope.selecteDiscapacidadEspecifica) ? null : $scope.selecteDiscapacidadEspecifica.id,
                    valorDiscapacidadEspecifica: angular.isUndefined($scope.selecteDiscapacidadEspecifica) ? null : $scope.selecteDiscapacidadEspecifica.valor,
                    idAfectacion: angular.isUndefined($scope.selecteAfectacion) ? null : $scope.selecteAfectacion.id,
                    valorAfectacion: angular.isUndefined($scope.selecteAfectacion) ? null : $scope.selecteAfectacion.valor,
                    // idCondicion:angular.isUndefined($scope.selecteCondicion)?null:$scope.selecteCondicion.id,
                    // valorCondicion:angular.isUndefined($scope.selecteCondicion)?null:$scope.selecteCondicion.valor,
                    idLocalizacion: angular.isUndefined($scope.selecteLocalizacion) ? null : $scope.selecteLocalizacion.id,
                    valorLocalizacion: angular.isUndefined($scope.selecteLocalizacion) ? null : $scope.selecteLocalizacion.valor
                    , idCausaDiscapacidad: angular.isUndefined($scope.selecteCausaDiscapacidad) ? null : $scope.selecteCausaDiscapacidad.id,
                    valorCausaDiscapacidad: angular.isUndefined($scope.selecteCausaDiscapacidad) ? null : $scope.selecteCausaDiscapacidad.valor,
                    idCausaEspecifica: angular.isUndefined($scope.selecteCausaEspecifica) ? null : $scope.selecteCausaEspecifica.id,
                    valorCausaEspecifica: angular.isUndefined($scope.selecteCausaEspecifica) ? null : $scope.selecteCausaEspecifica.valor,
                    idNivelDependencia: angular.isUndefined($scope.selecteNivelDependencia) ? null : $scope.selecteNivelDependencia.id,
                    valorNivelDependencia: angular.isUndefined($scope.selecteNivelDependencia) ? null : $scope.selecteNivelDependencia.valor,
                    idGradosDispacacidades: angular.isUndefined($scope.selecteGrado) ? null : $scope.selecteGrado.id,
                    valorGradosDiscapacidades: angular.isUndefined($scope.selecteGrado) ? null : $scope.selecteGrado.valor,
                    valorNivelFuncionamiento: angular.isUndefined($scope.selecteNivelFuncionamiento) ? null : $scope.selecteNivelFuncionamiento.valor
                });
                $scope.limpiar();
            } else {
                messageBoxComunService.showDialog(null, null, 'La Discapacidad ya se encuentra registrada', null, 'alert');
            }
        }
    }


    $scope.$on('existeJgh', function (ev, dataModel) {
        $scope.getJgh();
    });


    $scope.getJgh = function () {
        if ($scope.$parent.modelo.id != undefined) {
            personaCrudService.getJghSoloNumero($scope.$parent.modelo.id, $auth.getToken()).then(function (response) {
                $scope.selecteGrado = { "id": response.data }
                console.log(response.data);
                //$scope.mensajeJgh= response.data;                                                                                                                                                                                                                                                                                                                                                                  

            }).catch(function (err) {


            });
        }

    }

    $scope.removeItem = function (index) {
        var item = $scope.modelo.discapacidades[index];
        if (!item) {
            return;
        }

        messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
            if (result.result) {
                if (!item.idRegistroDiscapacidad) {
                    $scope.modelo.discapacidades.splice(index, 1);
                    $scope.validCountDiscapacidades = $scope.modelo.discapacidades.length === 0;
                    return;
                }

                personaCrudService.deleteDiscapacidad($scope.$parent.modelo.id, item.idRegistroDiscapacidad, $auth.getToken()).then(function (response) {
                    var mensaje = 'Discapacidad eliminada exitosamente';
                    if (response && response.data && response.data.message) {
                        mensaje = response.data.message;
                    }
                    if (response && response.data && angular.isArray(response.data)) {
                        angular.forEach(response.data, function (value) {
                            if (value && value.mensaje) {
                                mensaje = value.mensaje;
                            }
                        });
                    }

                    $scope.modelo.discapacidades.splice(index, 1);
                    $scope.validCountDiscapacidades = $scope.modelo.discapacidades.length === 0;
                    messageBoxComunService.showDialog(null, null, mensaje, null, 'alert');
                }, function (data) {
                    var mensajeError = 'Error al eliminar la discapacidad';
                    if (data && data.data && data.data.error) {
                        mensajeError = data.data.error;
                    }
                    if (data && data.data && angular.isArray(data.data)) {
                        angular.forEach(data.data, function (value) {
                            if (value) {
                                messageBoxComunService.showDialog(null, null, value, null, 'alert');
                            }
                        });
                        return;
                    }
                    messageBoxComunService.showDialog(null, null, mensajeError, null, 'alert');
                });
            }
        });


    }



    function SuccesSendDataDiscapacidades(result) {
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTabPrev', "actividadlimitada");
            /*if($scope.menorDeEdad){
                $scope.$emit('setValueTabPrev',"educativos");    
            }else{
                $scope.$emit('setValueTabPrev',"situacion");    
            }*/


            $scope.$emit('setValueTab', 1);

        });
    }

    function ErrorSendDataDiscapacidades(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.onSubmitDiscapacidades = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        $scope.habilitarBotonGuardar = true;
        // Unificar envío al mismo endpoint que guarda Actividades/Ayudas/Discapacidades
        personaCrudService.postDataActividadLimitada($auth.getToken(), $scope.modelo).then(function (response) {
            $scope.habilitarBotonGuardar = false;
            var result = angular.fromJson(response.data);
            SuccesSendDataDiscapacidades(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataDiscapacidades(error);
        });
    }



    // Función para cargar datos de discapacidades solo cuando se necesiten
    function loadDiscapacidadesData() {
        if (!$scope.$parent.modelo.id || $scope.discapacidadesDataLoaded) {
            return;
        }
        $scope.discapacidadesDataLoaded = true;

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        if ($scope.getJgh) {
            $scope.getJgh();
        }
        trackFn(personaCrudService.getDiscapacidadesByIdPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando discapacidades...').then(function (response) {
            $scope.modelo.discapacidades = [];
            $scope.validCountDiscapacidades = true;
            if (!response.data.error) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.discapacidades.push({
                        idRegistroDiscapacidad: obj.idRegistroDiscapacidad,
                        idDiscapacidad: obj.idTipoDiscapacidadId, valorDiscapacidad: obj.TipoDiscapacidad
                        , idCausaDiscapacidad: obj.idCausaDiscapacidad, valorCausaDiscapacidad:
                            obj.valorCausaDiscapacidad, idNivelDependencia: obj.idNivelDependencia,
                        valorNivelDependencia: obj.valorNivelDependencia,
                        idDiscapacidadGeneral: obj.idDiscapacidadGeneral, valorDiscapacidadGeneral: obj.valorDiscapacidadGeneral,
                        idDiscapacidadEspecifica: obj.idDiscapacidadEspecifica, valorDiscapacidadEspecifica: obj.valorDiscapacidadEspecifica,
                        idAfectacion: obj.idAfectacion, valorAfectacion: obj.valorAfectacion,
                        idLocalizacion: obj.idLocalizacion, valorLocalizacion: obj.valorLocalizacion,
                        idGradosDispacacidades: obj.idGradosDispacacidades, valorGradosDiscapacidades: obj.valorGradosDiscapacidades,
                        idCausaEspecifica: obj.idCausaEspecifica,
                        valorCausaEspecifica: obj.valorCausaEspecifica,
                        valorNivelFuncionamiento: obj.nivelFuncionamiento || obj.nivel_funcionamiento || null
                    });
                    $scope.validCountDiscapacidades = false;
                });
            }
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 5) {
            loadDiscapacidadesData();
        }
    });

    $scope.discapacidadesDataLoaded = false;

}]).controller('actividadesCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout) {

    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            actividadesLimitadas: [],
            necesitaayuda: 0,
            ayudatecnica: [],
            requieredonaciontecnica: 0,
            ayudatecnicaquerequiere: [],
            asistenciaanimalrequiere: 0,
            asistenciaanimal: []
        };
        $scope.ayudatecnicaValideOn = false;
        $scope.requieredonaciontecnicaValideOn = false;
        $scope.asistenciaanimalValideOn = false;

    };

    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });

    $scope.setModelo();


    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "discapacidad");
    }


    $scope.$on('setActividades', function (ev, dataModel) {
        console.log('[DEBUG Tab 6] setActividades recibido:', {
            necesitaayuda: dataModel.necesitaayuda,
            requieredonaciontecnica: dataModel.requieredonaciontecnica,
            typeNecesita: typeof dataModel.necesitaayuda,
            typeRequiere: typeof dataModel.requieredonaciontecnica
        });
        
        // Usar $timeout para asegurar que los cambios se apliquen correctamente al DOM
        $timeout(function() {
            // Convertir a boolean correctamente - el valor puede ser boolean, string o número
            var necesita = dataModel.necesitaayuda;
            var requiere = dataModel.requieredonaciontecnica;
            
            if (typeof necesita === 'boolean') {
                $scope.modelo.necesitaayuda = necesita;
            } else {
                $scope.modelo.necesitaayuda = (necesita === 1 || necesita === '1' || necesita === true);
            }
            
            if (typeof requiere === 'boolean') {
                $scope.modelo.requieredonaciontecnica = requiere;
            } else {
                $scope.modelo.requieredonaciontecnica = (requiere === 1 || requiere === '1' || requiere === true);
            }
            
            console.log('[DEBUG Tab 6] Valores asignados:', {
                necesitaayuda: $scope.modelo.necesitaayuda,
                requieredonaciontecnica: $scope.modelo.requieredonaciontecnica
            });
        }, 0);
    });

    $scope.$watch('modelo.necesitaayuda', function (newVal, oldVal) {
        if (!newVal) {
            $scope.ayudatecnicaValideOn = false;
        }
    });

    $scope.$watch('modelo.requieredonaciontecnica', function (newVal, oldVal) {
        if (!newVal) {
            $scope.requieredonaciontecnicaValideOn = false;
        }
    });

    $scope.$watch('modelo.asistenciaanimalrequiere', function (newVal, oldVal) {
        if (!newVal) {
            $scope.asistenciaanimalValideOn = false;
        }
    });

    $scope.$watch('modelo.actividadesLimitadas', function (newVal, oldVal) {
        $scope.encontro = false;
        angular.forEach(oldVal, function (valueOld) {
            angular.forEach(newVal, function (valueNew) {
                if (valueOld.id == valueNew.id) {
                    $scope.encontro = true;
                }

            });
            if ($scope.encontro == false) {
                console.log(valueOld.id);
            }
            $scope.encontro = false;
        });
    });






    function SuccesSendDataActividades(result) {
        // El backend devuelve: {message: "..."} o formato antiguo
        // Adaptar al formato esperado por el código existente
        if (result.message || (result[0] && result[0].mensaje)) {
            var message = result.message || (result[0] && result[0].mensaje.msg) || 'Datos de actividades limitadas guardados exitosamente';
            $scope.$emit('setValueTabPrev', "atencion");
            $timeout(function() {
                $scope.$emit('setValueTab', 7); // Avanzar al tab 7 (Atención Médica)
            }, 100);
            messageBoxComunService.showDialog(null, null, message, null, 'alert');
        } else {
            // Formato antiguo (por compatibilidad)
            angular.forEach(result, function (value, key) {
                $scope.$emit('setValueTabPrev', "atencion");
                $timeout(function() {
                    $scope.$emit('setValueTab', 7); // Avanzar al tab 7
                }, 100);
                messageBoxComunService.showDialog(null, null, value.mensaje ? value.mensaje.msg : value.message, null, 'alert');
            });
        }
    }
    function ErrorSendDataActividades(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }
    

    $scope.clearTipoAyuda = function () {
        //  $scope.modelo.ayudatecnica="";
    }

    $scope.onSubmitActividades = function () {
        if ($scope.modelo.necesitaayuda && $scope.modelo.ayudatecnica.length == 0) {
            $scope.ayudatecnicaValideOn = true;
            return false;
        }
        if ($scope.modelo.requieredonaciontecnica && $scope.modelo.ayudatecnicaquerequiere.length == 0) {
            $scope.requieredonaciontecnicaValideOn = true;
            return false;
        }
        if ($scope.modelo.asistenciaanimalrequiere && $scope.modelo.asistenciaanimal.length == 0) {
            $scope.asistenciaanimalValideOn = true;
            return false;
        }

        $scope.modelo.id = $scope.$parent.modelo.id;

        // Sincronizar con el modelo padre para que al volver al tab se conserven los valores
        $scope.$parent.modelo.actividadesLimitadas = angular.copy($scope.modelo.actividadesLimitadas);
        $scope.$parent.modelo.necesitaayuda = $scope.modelo.necesitaayuda ? 1 : 0;
        $scope.$parent.modelo.ayudatecnica = angular.copy($scope.modelo.ayudatecnica);
        $scope.$parent.modelo.requieredonaciontecnica = $scope.modelo.requieredonaciontecnica ? 1 : 0;
        $scope.$parent.modelo.ayudatecnicaquerequiere = angular.copy($scope.modelo.ayudatecnicaquerequiere);
        $scope.$parent.modelo.asistenciaanimalrequiere = $scope.modelo.asistenciaanimalrequiere ? 1 : 0;
        $scope.$parent.modelo.asistenciaanimal = angular.copy($scope.modelo.asistenciaanimal);

        $scope.habilitarBotonGuardar = true;
        personaCrudService.postDataActividadLimitada($auth.getToken(), $scope.modelo).then(function (response) {
            $scope.habilitarBotonGuardar = false;
            var result = angular.fromJson(response.data);
            SuccesSendDataActividades(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataActividades(error);
        });


    }


    // Función para cargar datos de actividades solo cuando se necesiten
    function loadActividadesData() {
        if (!$scope.$parent.modelo.id || $scope.actividadesDataLoaded) {
            return;
        }
        $scope.actividadesDataLoaded = true;

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getActividadesLimitadasByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando actividades limitadas...').then(function (response) {
            if (!response.data.error) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.actividadesLimitadas.push({ id: obj.ActividadLimitadaId, valor: obj.ActividaLimitada });
                });
            }
        });
        trackFn(personaCrudService.getAyudaTecnicaByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando ayudas técnicas...').then(function (response) {
            if (!response.data.error) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.ayudatecnica.push({ id: obj.AyudaTecnicaId, valor: obj.AyudaTecnica });
                });
            }
        });
        trackFn(personaCrudService.getAyudaTecnicaQueRequiereByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando ayudas técnicas requeridas...').then(function (response) {
            if (!response.data.error) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.ayudatecnicaquerequiere.push({ id: obj.AyudaQueRequiereTecnicaId, valor: obj.AyudaTecnicaQueRequiere });
                });
            }
        });
        if (personaCrudService.getAsistenciaAnimalByPersona) {
            trackFn(personaCrudService.getAsistenciaAnimalByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando asistencia animal...').then(function (response) {
                if (!response.data.error) {
                    if (response.data && response.data.length) {
                        angular.forEach(response.data, function (obj) {
                            $scope.modelo.asistenciaanimal.push({ id: obj.id, valor: obj.valor });
                        });
                        $scope.modelo.asistenciaanimalrequiere = true;
                    }
                }
            });
        }
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 6) {
            loadActividadesData();
            
            // Sincronizar los valores de los checkboxes desde el modelo del padre
            // Esto es necesario porque el evento setActividades puede haberse disparado antes
            $timeout(function() {
                if ($scope.$parent && $scope.$parent.modelo) {
                    var parentNecesitaayuda = $scope.$parent.modelo.necesitaayuda;
                    var parentRequieredonacion = $scope.$parent.modelo.requieredonaciontecnica;
                    
                    console.log('[DEBUG Tab 6] Sincronizando desde padre:', {
                        parentNecesitaayuda: parentNecesitaayuda,
                        parentRequieredonacion: parentRequieredonacion,
                        typeNecesita: typeof parentNecesitaayuda,
                        typeRequiere: typeof parentRequieredonacion
                    });
                    
                    // Convertir a boolean correctamente - el valor puede ser boolean, string o número
                    if (parentNecesitaayuda !== undefined) {
                        if (typeof parentNecesitaayuda === 'boolean') {
                            $scope.modelo.necesitaayuda = parentNecesitaayuda;
                        } else {
                            $scope.modelo.necesitaayuda = (parentNecesitaayuda === 1 || parentNecesitaayuda === '1' || parentNecesitaayuda === true);
                        }
                    }
                    if (parentRequieredonacion !== undefined) {
                        if (typeof parentRequieredonacion === 'boolean') {
                            $scope.modelo.requieredonaciontecnica = parentRequieredonacion;
                        } else {
                            $scope.modelo.requieredonaciontecnica = (parentRequieredonacion === 1 || parentRequieredonacion === '1' || parentRequieredonacion === true);
                        }
                    }
                    
                    console.log('[DEBUG Tab 6] Valores sincronizados:', {
                        necesitaayuda: $scope.modelo.necesitaayuda,
                        requieredonaciontecnica: $scope.modelo.requieredonaciontecnica
                    });
                }
            }, 100);
        }
    });

    $scope.actividadesDataLoaded = false;


}]).controller('actividadesAtencionMedica', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout) {

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            presentaenfermedad: 0,
            medicado: 0,
            asisteterapia: 0,
            terapiaQueAsiste: [],
            dondeRecibeTerapia: '',
            necesitaTerapia: 0,
            terapiaQueNecesita: [],
            enfermedades: [],
            medicamentos: [],
            requiereIntervencion: 0,
            intervencionQueRequiere: '',
            requiereSupervicion: 0,
            supervicionQueRequiere: ''
        };
        $scope.terapiaQueAsisteValideOn = false;
        $scope.presentaenfermedadValideOn = false;
        $scope.medicamentosValideOn = false;
        $scope.terapiaQueNecesitaValideOn = false;
    };

    // Los catálogos de enfermedades y medicamentos se cargarán cuando se acceda al tab (tab 7)
    // No cargar automáticamente para optimizar la carga inicial
    $scope.arrayEnfermedades = [];
    $scope.arrayMedicamentos = [];


    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "actividadlimitada");
    }


    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });

    $scope.setModelo();


    function SuccesSendDataAtencionMedica(result) {
        // El backend devuelve: {message: "..."} o formato antiguo
        // Adaptar al formato esperado por el código existente
        if (result.message || (result[0] && result[0].mensaje)) {
            var message = result.message || (result[0] && result[0].mensaje.msg) || 'Datos de atención médica guardados exitosamente';
            $scope.$emit('setValueTabPrev', "situacion");
            $timeout(function() {
                $scope.$emit('setValueTab', 8); // Avanzar al tab 8 (Situación Laboral)
            }, 100);
            messageBoxComunService.showDialog(null, null, message, null, 'alert');
        } else {
            // Formato antiguo (por compatibilidad)
            angular.forEach(result, function (value, key) {
                $scope.$emit('setValueTabPrev', "situacion");
                $timeout(function() {
                    $scope.$emit('setValueTab', 8);
                }, 100);
                messageBoxComunService.showDialog(null, null, value.mensaje ? value.mensaje.msg : value.message, null, 'alert');
            });
        }
    }
    function ErrorSendDataAtencionMedica(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }


    $scope.onSubmitAtencionMedica = function () {
        if ($scope.modelo.presentaenfermedad && $scope.modelo.enfermedades.length == 0) {
            $scope.presentaenfermedadValideOn = true;
            return false;
        }
        $scope.terapiaQueAsisteValideOn = false;
        if ($scope.modelo.asisteterapia && $scope.modelo.terapiaQueAsiste.length == 0) {
            $scope.terapiaQueAsisteValideOn = true;
            return false;
        }
        $scope.presentaenfermedadValideOn = false;

        if ($scope.modelo.medicado && $scope.modelo.medicamentos.length == 0) {
            $scope.medicamentosValideOn = true;
            return false;
        }
        $scope.medicamentosValideOn = false;

        if ($scope.modelo.necesitaTerapia && $scope.modelo.terapiaQueNecesita.length == 0) {
            $scope.terapiaQueNecesitaValideOn = true;
            return false;
        }
        $scope.terapiaQueNecesitaValideOn = false;

        // Sincronizar con el modelo padre para conservar el estado al volver al tab
        $scope.$parent.modelo.presentaenfermedad = $scope.modelo.presentaenfermedad ? 1 : 0;
        $scope.$parent.modelo.enfermedades = angular.copy($scope.modelo.enfermedades);
        $scope.$parent.modelo.medicado = $scope.modelo.medicado ? 1 : 0;
        $scope.$parent.modelo.medicamentos = angular.copy($scope.modelo.medicamentos);
        $scope.$parent.modelo.asisteterapia = $scope.modelo.asisteterapia ? 1 : 0;
        $scope.$parent.modelo.terapiaQueAsiste = angular.copy($scope.modelo.terapiaQueAsiste);
        $scope.$parent.modelo.dondeTerapia = $scope.modelo.dondeRecibeTerapia;
        $scope.$parent.modelo.dondeRecibeTerapia = $scope.modelo.dondeRecibeTerapia;
        $scope.$parent.modelo.necesitaTerapia = $scope.modelo.necesitaTerapia ? 1 : 0;
        $scope.$parent.modelo.terapiaQueNecesita = angular.copy($scope.modelo.terapiaQueNecesita);
        $scope.$parent.modelo.requiereIntervencion = $scope.modelo.requiereIntervencion ? 1 : 0;
        $scope.$parent.modelo.intervencionQueRequiere = angular.copy($scope.modelo.intervencionQueRequiere);
        $scope.$parent.modelo.requiereSupervicion = $scope.modelo.requiereSupervicion ? 1 : 0;
        $scope.$parent.modelo.supervicionQueRequiere = angular.copy($scope.modelo.supervicionQueRequiere);

        $scope.modelo.id = $scope.$parent.modelo.id;
        personaCrudService.putDataAtencionMedica($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataAtencionMedica(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataAtencionMedica(error);
        });

    }

    // Configuración de selectize para enfermedades - usando id y valor (formato del API, igual que arrayTerapias)
    $scope.myConfig = {
        create: false,
        valueField: 'id',
        labelField: 'valor',
        searchField: ['valor'],
        placeholder: 'Seleccione',
        onInitialize: function (selectize) {
            // recibe el objeto selectize como argumento
        },
    };

    // Configuración de selectize para medicamentos - usando id y valor (formato del API, igual que arrayTerapias)
    $scope.myConfigMedicado = {
        create: false,
        valueField: 'id',
        labelField: 'valor',
        searchField: ['valor'],
        placeholder: 'Seleccione',
        onInitialize: function (selectize) {
            // recibe el objeto selectize como argumento
        },
    };
    
    // Watchers simples para limpiar cuando se desmarca el checkbox
    $scope.$watch('modelo.presentaenfermedad', function (newVal, oldVal) {
        if (!newVal) {
            $scope.presentaenfermedadValideOn = false;
            $scope.modelo.enfermedades = [];
        } else {
            // Cuando se marca el checkbox, asegurar que los datos estén cargados
            if (!$scope.arrayEnfermedades || $scope.arrayEnfermedades.length === 0) {
                catalogoService.getEnfermedades($auth.getToken()).then(function(response){
                    $scope.arrayEnfermedades = response.data;
                });
            }
        }
    });

    $scope.$watch('modelo.medicado', function (newVal, oldVal) {
        if (!newVal) {
            $scope.medicamentosValideOn = false;
            $scope.modelo.medicamentos = [];
        } else {
            // Cuando se marca el checkbox, asegurar que los datos estén cargados
            if (!$scope.arrayMedicamentos || $scope.arrayMedicamentos.length === 0) {
                catalogoService.getMedicamentos($auth.getToken()).then(function(response){
                    $scope.arrayMedicamentos = response.data;
                });
            }
        }
    });
    
    


    $scope.$on('setAtencionMedica', function (ev, dataModel) {
        $scope.modelo.id = dataModel;
        $scope.modelo.presentaenfermedad = (!!parseInt(dataModel.presentaenfermedad) ? true : false);
        $scope.modelo.asisteterapia = (!!parseInt(dataModel.asisteterapia) ? true : false);
        $scope.modelo.medicado = (!!parseInt($scope.$parent.modelo.medicado) ? true : false);
        $scope.modelo.necesitaTerapia = (!!parseInt($scope.$parent.modelo.necesitaTerapia) ? true : false);
        $scope.modelo.dondeRecibeTerapia = $scope.$parent.modelo.dondeRecibeTerapia;

        $scope.modelo.requiereIntervencion = (!!parseInt($scope.$parent.modelo.requiereIntervencion) ? true : false);
        $scope.modelo.intervencionQueRequiere = $scope.$parent.modelo.intervencionQueRequiere;
        $scope.modelo.requiereSupervicion = (!!parseInt($scope.$parent.modelo.requiereSupervicion) ? true : false);
        $scope.modelo.supervicionQueRequiere = $scope.$parent.modelo.supervicionQueRequiere;
    });

    // Función para cargar datos de atención médica solo cuando se necesiten
    function loadAtencionMedicaData() {
        if (!$scope.$parent.modelo.id) {
            return;
        }
        
        // Inicializar arrays si no existen
        if (!$scope.modelo.terapiaQueAsiste) {
            $scope.modelo.terapiaQueAsiste = [];
        }
        if (!$scope.modelo.terapiaQueNecesita) {
            $scope.modelo.terapiaQueNecesita = [];
        }
        if (!$scope.modelo.enfermedades) {
            $scope.modelo.enfermedades = [];
        }
        if (!$scope.modelo.medicamentos) {
            $scope.modelo.medicamentos = [];
        }
        
        // Limpiar arrays antes de cargar nuevos datos (siempre limpiar para evitar duplicados)
        $scope.modelo.terapiaQueAsiste = [];
        $scope.modelo.terapiaQueNecesita = [];
        $scope.modelo.enfermedades = [];
        $scope.modelo.medicamentos = [];
        
        // No usar el flag atencionMedicaDataLoaded para evitar recargas
        // Siempre cargar los datos cuando se accede al tab en modo edición

        // Función helper para convertir valores a booleanos de manera segura
        function toBoolean(value) {
            if (value === null || value === undefined || value === '') {
                return false;
            }
            if (typeof value === 'boolean') {
                return value;
            }
            if (typeof value === 'string') {
                return value === '1' || value.toLowerCase() === 'true' || parseInt(value) === 1;
            }
            return parseInt(value) === 1 || value === true;
        }

        // Debug: Verificar valores del modelo padre
        console.log('[DEBUG loadAtencionMedicaData] Valores del modelo padre:', {
            presentaenfermedad: $scope.$parent.modelo.presentaenfermedad,
            asisteterapia: $scope.$parent.modelo.asisteterapia,
            medicado: $scope.$parent.modelo.medicado,
            necesitaTerapia: $scope.$parent.modelo.necesitaTerapia
        });

        // Cargar valores de checkboxes desde el modelo padre
        $scope.modelo.presentaenfermedad = toBoolean($scope.$parent.modelo.presentaenfermedad);
        $scope.modelo.asisteterapia = toBoolean($scope.$parent.modelo.asisteterapia);
        $scope.modelo.medicado = toBoolean($scope.$parent.modelo.medicado);
        $scope.modelo.necesitaTerapia = toBoolean($scope.$parent.modelo.necesitaTerapia);
        
        // Debug: Verificar valores convertidos
        console.log('[DEBUG loadAtencionMedicaData] Valores convertidos:', {
            presentaenfermedad: $scope.modelo.presentaenfermedad,
            asisteterapia: $scope.modelo.asisteterapia,
            medicado: $scope.modelo.medicado,
            necesitaTerapia: $scope.modelo.necesitaTerapia
        });
        $scope.modelo.dondeRecibeTerapia = $scope.$parent.modelo.dondeTerapia || $scope.$parent.modelo.dondeRecibeTerapia || '';
        
        // Debug: Verificar valores de intervención y supervisión
        console.log('[DEBUG loadAtencionMedicaData] Valores de intervención y supervisión del modelo padre:', {
            requiereIntervencion: $scope.$parent.modelo.requiereIntervencion,
            tipoIntervencionId: $scope.$parent.modelo.tipoIntervencionId,
            requiereSupervicion: $scope.$parent.modelo.requiereSupervicion,
            tipoSupervicionId: $scope.$parent.modelo.tipoSupervicionId
        });
        
        $scope.modelo.requiereIntervencion = toBoolean($scope.$parent.modelo.requiereIntervencion);
        // Cargar intervencionQueRequiere desde tipo_intervencion_id si existe
        if ($scope.$parent.modelo.tipoIntervencionId || $scope.$parent.modelo.tipo_intervencion_id) {
            var intervencionId = $scope.$parent.modelo.tipoIntervencionId || $scope.$parent.modelo.tipo_intervencion_id;
            $scope.modelo.intervencionQueRequiere = { id: intervencionId };
        }
        $scope.modelo.requiereSupervicion = toBoolean($scope.$parent.modelo.requiereSupervicion);
        // Cargar supervicionQueRequiere desde tipo_supervicion_id si existe
        if ($scope.$parent.modelo.tipoSupervicionId || $scope.$parent.modelo.tipo_supervicion_id) {
            var supervicionId = $scope.$parent.modelo.tipoSupervicionId || $scope.$parent.modelo.tipo_supervicion_id;
            $scope.modelo.supervicionQueRequiere = { id: supervicionId };
        }
        
        // Debug: Verificar valores convertidos
        console.log('[DEBUG loadAtencionMedicaData] Valores convertidos de intervención y supervisión:', {
            requiereIntervencion: $scope.modelo.requiereIntervencion,
            intervencionQueRequiere: $scope.modelo.intervencionQueRequiere,
            requiereSupervicion: $scope.modelo.requiereSupervicion,
            supervicionQueRequiere: $scope.modelo.supervicionQueRequiere
        });

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getEnfermedadesByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando enfermedades...').then(function (response) {
            var enfermedades = [];
            console.log('[DEBUG] Respuesta de getEnfermedadesByPersona:', response.data);
            if (response.data && !response.data.error && response.data.length > 0) {
                angular.forEach(response.data, function (obj) {
                    // El backend puede devolver {EnfermedadId} o {id}
                    var enfermedadId = obj.EnfermedadId || obj.id;
                    if (enfermedadId && !response.data.error) {
                        enfermedades.push(enfermedadId);
                    }
                });
            }
            console.log('[DEBUG] Enfermedades cargadas (IDs):', enfermedades);
            $scope.modelo.enfermedades = enfermedades;
        }).catch(function(error) {
            console.error('Error al cargar enfermedades:', error);
            $scope.modelo.enfermedades = [];
        });
        trackFn(personaCrudService.getTerapiasByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando terapias...').then(function (response) {
            console.log('[DEBUG] Respuesta de getTerapiasByPersona:', response.data);
            if (response.data && !response.data.error && response.data.length > 0) {
                angular.forEach(response.data, function (obj) {
                    // El backend puede devolver {TerapiaId, Terapia} o {id, valor}
                    var terapiaId = obj.TerapiaId || obj.id;
                    var terapiaValor = obj.Terapia || obj.valor;
                    if (terapiaId) {
                        // Buscar en arrayTerapias el objeto correspondiente
                        var terapiaEnArray = $scope.arrayTerapias.find(function(t) { return t.id == terapiaId; });
                        if (terapiaEnArray) {
                            $scope.modelo.terapiaQueAsiste.push(terapiaEnArray);
                        } else {
                            $scope.modelo.terapiaQueAsiste.push({ id: terapiaId, valor: terapiaValor || '' });
                        }
                    }
                });
            }
            console.log('[DEBUG] Terapias que asiste cargadas:', $scope.modelo.terapiaQueAsiste);
        }).catch(function(error) {
            console.error('Error al cargar terapias:', error);
        });
        trackFn(personaCrudService.getMedicamentosByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando medicamentos...').then(function (response) {
            var medicamentos = [];
            console.log('[DEBUG] Respuesta de getMedicamentosByPersona:', response.data);
            if (response.data && !response.data.error && response.data.length > 0) {
                angular.forEach(response.data, function (obj) {
                    // El backend puede devolver {medicamentoId} o {id}
                    var medicamentoId = obj.medicamentoId || obj.id;
                    if (medicamentoId && !response.data.error) {
                        medicamentos.push(medicamentoId);
                    }
                });
            }
            console.log('[DEBUG] Medicamentos cargados (IDs):', medicamentos);
            $scope.modelo.medicamentos = medicamentos;
        }).catch(function(error) {
            console.error('Error al cargar medicamentos:', error);
            $scope.modelo.medicamentos = [];
        });
        trackFn(personaCrudService.getTerapiasQueNecesitaByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando terapias requeridas...').then(function (response) {
            console.log('[DEBUG] Respuesta de getTerapiasQueNecesitaByPersona:', response.data);
            if (response.data && !response.data.error && response.data.length > 0) {
                angular.forEach(response.data, function (obj) {
                    // El backend devuelve {TerapiaQueNecesitaId, TerapiaQueNecesita}
                    var terapiaId = obj.TerapiaQueNecesitaId || obj.id;
                    var terapiaValor = obj.TerapiaQueNecesita || obj.valor;
                    if (terapiaId) {
                        // Buscar en arrayTerapias el objeto correspondiente
                        var terapiaEnArray = $scope.arrayTerapias.find(function(t) { return t.id == terapiaId; });
                        if (terapiaEnArray) {
                            $scope.modelo.terapiaQueNecesita.push(terapiaEnArray);
                        } else {
                            $scope.modelo.terapiaQueNecesita.push({ id: terapiaId, valor: terapiaValor || '' });
                        }
                    }
                });
            }
            console.log('[DEBUG] Terapias que necesita cargadas:', $scope.modelo.terapiaQueNecesita);
        }).catch(function(error) {
            console.error('Error al cargar terapias requeridas:', error);
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 7) {
            // Cargar catálogos de enfermedades y medicamentos si no están cargados
            if (!$scope.arrayEnfermedades || $scope.arrayEnfermedades.length === 0) {
                var tracker = $scope.$parent.loadingTracker;
                var trackFn = tracker ? function(promise, desc) {
                    tracker.startRequest(desc);
                    return promise.finally(function() { tracker.endRequest(); });
                } : function(promise) { return promise; };
                
                trackFn(catalogoService.getEnfermedades($auth.getToken()), 'Cargando catálogo de enfermedades...').then(function (response) {
                    $scope.arrayEnfermedades = response.data;
                });
                trackFn(catalogoService.getMedicamentos($auth.getToken()), 'Cargando catálogo de medicamentos...').then(function (response) {
                    $scope.arrayMedicamentos = response.data;
                });
            }
            // Cargar datos de atención médica (siempre que haya un ID de persona)
            loadAtencionMedicaData();
        }
    });

    $scope.atencionMedicaDataLoaded = false;

}]).controller('participacionSocialCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            existeconsejocumunal: 0,
            cualconsejoexiste: '',
            participacomunal: 0,
            cualconsejocomunalparcitipa: '',
            comitecomunitario: 0,
            cualcomitecomunitario: '',
            existecomuna: 0,
            participacomuna: 0,
            cualcomunaparticipa: '',
            cualcomunaexiste: '',
            integranteproyecto: 0,
            participarproyecto: 0,
            cualproyectosocioparticipar: '',
            misiones: [],
            beneficiariomision: 0,
            inscritoseguro: 0,
            nuevourbanismo: 0,
            cualurbanismo: '',
            refugio: 0,
            cualrefugio: '',
            beneficio: [],
        };
    };

    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });
    $scope.setModelo();


    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "atencion");
    }



    function SuccesSendDataParticipacion(result) {
        angular.forEach(result, function (value, key) {
            /*if($scope.$parent.activarTabRepresentante){
                $scope.$emit('setValueTabPrev',"representante");
            }else{
                $scope.$emit('setValueTabPrev',"discapacidad");
            }**/
            //$scope.$emit('setValueTabPrev',"educativos");    

            if ($scope.menorDeEdad) {
                $scope.$emit('setValueTabPrev', "educativos");
            } else {
                $scope.$emit('setValueTabPrev', "situacion");
            }
            $scope.$emit('setValueTab', 1);
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
        });
    }
    function ErrorSendDataParticipacion(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.myConfigConsejoComunal = {
        placeholder: 'Seleccione Consejo Comunal',
        maxItems: 1,
        valueField: 'id',
        labelField: 'valor',
        searchField: ['valor'],

        onInitialize: function (selectize) {
            // receives the selectize object as an argument
        },
    };



    $scope.onSubmitParticipacion = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        personaCrudService.putDataParticipacion($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataParticipacion(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataParticipacion(error);
        });

    }

    $scope.$on('setParticipacionSocial', function (ev, dataModel) {

        $scope.modelo.existeconsejocumunal = (!!parseInt(dataModel.existeconsejocumunal) ? true : false);
        $scope.modelo.participacomunal = (!!parseInt(dataModel.participacomunal) ? true : false);
        $scope.modelo.comitecomunitario = (!!parseInt(dataModel.comitecomunitario) ? true : false);
        $scope.modelo.cualcomitecomunitario = dataModel.cualcomitecomunitario;
        $scope.modelo.existecomuna = (!!parseInt(dataModel.existecomuna) ? true : false);
        $scope.modelo.cualcomunaexiste = dataModel.cualcomunaexiste;
        $scope.modelo.cualconsejoexiste = dataModel.cualconsejoexiste;
        $scope.modelo.participacomuna = (!!parseInt(dataModel.participacomuna) ? true : false);
        $scope.modelo.cualcomunaparticipa = dataModel.cualcomunaparticipa;
        $scope.modelo.cualconsejocomunalparcitipa = dataModel.cualconsejocomunalparcitipa;
        $scope.modelo.integranteproyecto = (!!parseInt(dataModel.integranteproyecto) ? true : false);
        $scope.modelo.participarproyecto = (!!parseInt(dataModel.participarproyecto) ? true : false);
        $scope.modelo.cualproyectosocioproductivo = dataModel.cualproyectosocioproductivo;
        $scope.modelo.cualproyectosocioparticipar = dataModel.cualproyectosocioparticipar;
        $scope.modelo.beneficiariomision = (!!parseInt(dataModel.beneficiariomision) ? true : false);
        $scope.modelo.inscritoseguro = (!!parseInt(dataModel.inscritoseguro) ? true : false);
        $scope.modelo.nuevourbanismo = (!!parseInt(dataModel.nuevourbanismo) ? true : false);
        $scope.modelo.cualurbanismo = dataModel.cualurbanismo;
        $scope.modelo.refugio = (!!parseInt(dataModel.refugio) ? true : false);
        $scope.modelo.cualrefugio = dataModel.cualrefugio;
    });


    $scope.$on('setMenorDeEdad', function (ev, menorDeEdad) {
        $scope.menorDeEdad = menorDeEdad;
    });

    $scope.$on('setParticipacion', function (ev, dataModel) {
        $scope.modelo.id = dataModel;

    });

    // Función para cargar datos de participación social solo cuando se necesiten
    function loadParticipacionSocialData() {
        if (!$scope.$parent.modelo.id || $scope.participacionSocialDataLoaded) {
            return;
        }
        $scope.participacionSocialDataLoaded = true;

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getMisionesByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando misiones...').then(function (response) {
            angular.forEach(response.data, function (obj) {
                if (!response.data.error) {
                    $scope.modelo.misiones.push({ id: obj.MisionId, valor: obj.Mision });
                }
            });
        });
        trackFn(personaCrudService.getBeneficioByPersona($auth.getToken(), $scope.$parent.modelo.id), 'Cargando beneficios...').then(function (response) {
            angular.forEach(response.data, function (obj) {
                if (!response.data.error) {
                    $scope.modelo.beneficio.push({ id: obj.id, valor: obj.valor });
                }
            });
        });
    }

    // Nota: participacionSocialCtrl no tiene tab visible actualmente
    // Los datos se cargan via broadcast 'setParticipacionSocial' desde personaCreateCtrl

    $scope.participacionSocialDataLoaded = false;

}]).controller('datosLaboralCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout) {

    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            idDatoLaboral: '',
            activo: false,
            razon: '',
            requiereayuda: '',
            tipoEmpresa: '',
        };
    };

    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });
    $scope.setModelo();

    $scope.previo = function () {
        //$scope.$emit('setValueTabPrev',"participacion");    
        $scope.$emit('setValueTabPrev', "atencion");

    }


    $scope.arrayEmpresa = [
        { id: "Publica", valor: "Publica" },
        { id: "Privada", valor: "Privada" },
        { id: "Mixta", valor: "Mixta" },
    ];



    function SuccesSendDataDatosLaborales(result) {
        // El backend devuelve: {id: X, message: "..."}
        // Adaptar al formato esperado por el código existente
        if (result.id) {
            messageBoxComunService.showDialog(null, null, result.message || 'Datos laborales guardados exitosamente', null, 'alert');
            $scope.modelo.idDatoLaboral = result.id;
            $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', result.id);
            // Activar tabs relacionados después de guardar
            $scope.$emit('setVisibleTabdatosLaboral', 1);
            // Avanzar al tab 10 (saltando el tab 9 que está oculto)
            // Usar un timeout más largo para asegurar que el mensaje se muestre primero
            $timeout(function() {
                $scope.$emit('setValueTabPrev', "educativos");
                // Usar $evalAsync para asegurar que se ejecute en el siguiente ciclo de digest
                $scope.$evalAsync(function() {
                    $scope.$emit('setValueTab', 10); // Avanzar al tab 10 (Actividad Académica, Física y Cultural)
                    console.log('[DEBUG] SuccesSendDataDatosLaborales - Emitido setValueTab(10)');
                });
            }, 500);
        } else {
            // Formato antiguo (por compatibilidad)
            angular.forEach(result, function (value, key) {
                messageBoxComunService.showDialog(null, null, value.mensaje ? value.mensaje.msg : value.message, null, 'alert');
                $scope.modelo.idDatoLaboral = value.mensaje ? value.mensaje.id : value.id;
                $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', $scope.modelo.idDatoLaboral);
                // Activar tabs relacionados después de guardar
                $scope.$emit('setVisibleTabdatosLaboral', 1);
                // Avanzar al tab 10 (saltando el tab 9 que está oculto)
                // Usar un timeout más largo para asegurar que el mensaje se muestre primero
                $timeout(function() {
                    $scope.$emit('setValueTabPrev', "educativos");
                    // Usar $evalAsync para asegurar que se ejecute en el siguiente ciclo de digest
                    $scope.$evalAsync(function() {
                        $scope.$emit('setValueTab', 10); // Avanzar al tab 10
                        console.log('[DEBUG] SuccesSendDataDatosLaborales - Emitido setValueTab(10)');
                    });
                }, 500);
            });
        }
    }
    function ErrorSendDataDatosLaborales(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.$on('setMenorDeEdad', function (ev, menorDeEdad) {
        $scope.visibleBotonExperiencialLaboral = false;
    });


    $scope.onSubmitDatosLaborales = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        $scope.habilitarBotonGuardar = true;
        
        // Función helper para extraer el valor de un objeto o retornar el valor primitivo
        function getValue(field) {
            if (!field) return null;
            if (angular.isObject(field)) {
                // Si es un objeto, extraer el id o valor
                return field.id !== undefined ? field.id : (field.valor !== undefined ? field.valor : null);
        }
            return field;
        }
        
        // Función helper específica para tipoEmpresa (necesita el valor, no el id)
        function getTipoEmpresaValue(field) {
            if (!field) {
                console.log('[DEBUG] getTipoEmpresaValue: field es null o undefined');
                return null;
            }
            if (angular.isObject(field)) {
                // Para tipoEmpresa, usar el valor (string) en lugar del id
                var valor = field.valor !== undefined ? field.valor : (field.id !== undefined ? field.id : null);
                console.log('[DEBUG] getTipoEmpresaValue: objeto convertido:', { original: field, valor: valor });
                return valor;
            }
            console.log('[DEBUG] getTipoEmpresaValue: valor primitivo:', field);
            return field;
        }
        
        // Preparar datos para el backend (el backend espera personas_discapacidad_id)
        // Convertir objetos de md-select a valores primitivos
        var tipoTrabajoValue = getTipoEmpresaValue($scope.modelo.tipoEmpresa);
        var dataToSend = {
            personas_discapacidad_id: $scope.modelo.id,
            situacion_laboral: $scope.modelo.activo ? 1 : 0,
            tipo_trabajo: tipoTrabajoValue,
            razon: getValue($scope.modelo.razon),
            requiereayuda: $scope.modelo.requiereayuda || null
        };
        
        console.log('[DEBUG] Datos a enviar al backend:', dataToSend);
        console.log('[DEBUG] Modelo antes de enviar:', {
            activo: $scope.modelo.activo,
            tipoEmpresa: $scope.modelo.tipoEmpresa,
            tipoTrabajoValue: tipoTrabajoValue,
            razon: $scope.modelo.razon,
            requiereayuda: $scope.modelo.requiereayuda
        });
        
        // Validar que si activo es true, tipo_trabajo debe tener un valor
        if ($scope.modelo.activo && !tipoTrabajoValue) {
            console.warn('[DEBUG] ADVERTENCIA: activo es true pero tipo_trabajo es null o undefined');
        }
        
        // Mostrar overlay de carga
        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc || 'Guardando datos laborales...');
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };
        
        var promise = personaCrudService.postDataDatosLaborales($auth.getToken(), dataToSend);
        trackFn(promise).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataDatosLaborales(result);
            $scope.habilitarBotonGuardar = false;
        }, function (data) {
            $scope.habilitarBotonGuardar = false;
            var error = angular.fromJson(data.data);
            ErrorSendDataDatosLaborales(error);
        });
    }

    // Función para cargar datos laborales solo cuando se necesiten
    function loadDatosLaboralesData() {
        if (!$scope.$parent.modelo.id) {
            return;
        }
        
        // No usar el flag datosLaboralesDataLoaded para permitir recargar datos al editar
        // Siempre cargar los datos cuando se accede al tab en modo edición

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id), 'Cargando datos laborales...').then(function (response) {
            console.log('[DEBUG Tab 8] Respuesta de getDataLaboral:', response.data);
            console.log('[DEBUG Tab 8] Tipo de respuesta:', typeof response.data);
            console.log('[DEBUG Tab 8] Es array:', Array.isArray(response.data));
            
            // La respuesta puede ser un array o un objeto directo
            var data = response.data;
            if (Array.isArray(data) && data.length > 0) {
                data = data[0];
            } else if (data && data.error) {
                console.warn('[DEBUG] Error en respuesta:', data.error);
                return;
            }
            
            if (data && data.id) {
                // Usar $timeout para asegurar que todas las asignaciones se procesen correctamente en el DOM
                $timeout(function() {
                    $scope.modelo.idDatoLaboral = data.id;
                    
                    // Mapear activo - convertir a boolean correctamente
                    var activoValue = data.activo;
                    if (activoValue === null || activoValue === undefined) {
                        $scope.modelo.activo = false;
                    } else {
                        $scope.modelo.activo = (activoValue === 1 || activoValue === '1' || activoValue === true);
                    }
                    console.log('[DEBUG Tab 8] activo asignado:', $scope.modelo.activo);
                    
                    // Mapear razón de inactividad
                    if (data.idRazonInactividad) {
                        var razonObj = $scope.arrayRazonInactividad ? $scope.arrayRazonInactividad.find(function(r) {
                            return r.id == data.idRazonInactividad;
                        }) : null;
                        $scope.modelo.razon = razonObj || { "id": data.idRazonInactividad };
                    } else {
                        $scope.modelo.razon = null;
                    }
                    
                    // Mapear tipo de empresa
                    if (!$scope.arrayEmpresa || $scope.arrayEmpresa.length === 0) {
                        $scope.arrayEmpresa = [
                            { id: "Publica", valor: "Publica" },
                            { id: "Privada", valor: "Privada" },
                            { id: "Mixta", valor: "Mixta" }
                        ];
                    }
                    
                    if (data.tipoEmpresa && data.tipoEmpresa !== null && data.tipoEmpresa !== '') {
                        var tipoEmpresaValue = String(data.tipoEmpresa).trim();
                        var tipoEmpresaObj = $scope.arrayEmpresa.find(function(emp) {
                            var empValor = String(emp.valor || '').toLowerCase().trim();
                            var empId = String(emp.id || '').toLowerCase().trim();
                            var dataValor = tipoEmpresaValue.toLowerCase().trim();
                            return empValor === dataValor || empId === dataValor;
                        });
                        $scope.modelo.tipoEmpresa = tipoEmpresaObj || { "id": tipoEmpresaValue, "valor": tipoEmpresaValue };
                    } else {
                        $scope.modelo.tipoEmpresa = null;
                    }
                    
                    // Mapear requiereayuda
                    if (data.necesitaAyudaAmbito !== undefined && data.necesitaAyudaAmbito !== null) {
                        if (data.necesitaAyudaAmbito === 1 || data.necesitaAyudaAmbito === '1' || data.necesitaAyudaAmbito === 'si' || data.necesitaAyudaAmbito === true) {
                            $scope.modelo.requiereayuda = 'si';
                        } else if (data.necesitaAyudaAmbito === 0 || data.necesitaAyudaAmbito === '0' || data.necesitaAyudaAmbito === 'no' || data.necesitaAyudaAmbito === false) {
                            $scope.modelo.requiereayuda = 'no';
                        } else {
                            $scope.modelo.requiereayuda = data.necesitaAyudaAmbito;
                        }
                    } else {
                        $scope.modelo.requiereayuda = null;
                    }
                    
                    console.log('[DEBUG Tab 8] Datos laborales cargados:', {
                        idDatoLaboral: $scope.modelo.idDatoLaboral,
                        activo: $scope.modelo.activo,
                        razon: $scope.modelo.razon,
                        tipoEmpresa: $scope.modelo.tipoEmpresa,
                        requiereayuda: $scope.modelo.requiereayuda
                    });
                    
                    $scope.$emit('setVisibleTabdatosLaboral', 1);
                }, 0);
            } else {
                console.warn('[DEBUG] No se encontraron datos laborales o falta el id. Data recibida:', data);
            }
        }).catch(function(error) {
            console.error('Error al cargar datos laborales:', error);
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        console.log('[DEBUG Tab 8] Evento loadTabData recibido, tabIndex:', tabIndex);
        if (tabIndex === 8) {
            console.log('[DEBUG Tab 8] Cargando datos laborales...');
            console.log('[DEBUG Tab 8] $scope.$parent.modelo.id:', $scope.$parent.modelo.id);
            // Resetear flag para permitir recargar datos
            $scope.datosLaboralesDataLoaded = false;
            loadDatosLaboralesData();
        }
    });

    $scope.datosLaboralesDataLoaded = false;


}]).controller('datosEducativosCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout) {

    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            idDatoLaboral: '',
            nivelInstruccion: '',
            area: '',
            graduado: 0,
            estudia: 0,
            institucion: '',
            gustariaestudia: 0,
            quegustariaestudiar: '',
            eduacionespecial: 0,
            institucionespecial: '',
            practicadeporte: 0,
            deportequepractica: '',
            gustariapracticadeporte: 0,
            deportequegustariapractica: '',
            actividadcultural: 0,
            actividadculturalquehace: '',
            gustariaactividadcultural: 0,
            actividadculturalquegustaria: '',
        };

    }
    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });
    $scope.setModelo();

    $scope.previo = function () {
        // Si Situación Laboral está visible (mayor de 18), ir a situacion
        // Si está oculto (menor de 18), ir a atencion (Atención Médica)
        if ($scope.$parent.activarTabSituacionLaboral) {
            $scope.$emit('setValueTabPrev', "situacion");
        } else {
            $scope.$emit('setValueTabPrev', "atencion");
        }
    }

    $scope.previoParticipacion = function () {
        // Si Situación Laboral está visible (mayor de 18), ir a situacion
        // Si está oculto (menor de 18), ir a atencion (Atención Médica)
        if ($scope.$parent.activarTabSituacionLaboral) {
            $scope.$emit('setValueTabPrev', "situacion");
        } else {
            $scope.$emit('setValueTabPrev', "atencion");
        }
    }

    function SuccesSendDataDatosEducativos(result) {
        // El backend devuelve: {message: "..."}
        // Adaptar al formato esperado por el código existente
        if (result.message) {
            $scope.$emit('setValueTabPrev', "grupo");
            $timeout(function() {
                $scope.$emit('setValueTab', 11); // Avanzar al tab 11 (Capacitación Laboral)
            }, 100);
            messageBoxComunService.showDialog(null, null, result.message || 'Datos educativos guardados exitosamente', null, 'alert');
        } else {
            // Formato antiguo (por compatibilidad)
            angular.forEach(result, function (value, key) {
                $scope.$emit('setValueTabPrev', "grupo");
                $timeout(function() {
                    $scope.$emit('setValueTab', 11);
                }, 100);
                messageBoxComunService.showDialog(null, null, value.mensaje ? value.mensaje.msg : value.message, null, 'alert');
            });
        }
    }
    function ErrorSendDataDatosEducativos(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.cargarEspecialidad = function (id) {
        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.area = undefined;
        }
        catalogoService.getEspecialidades($auth.getToken(), id.id).then(function (response) {
            if (!response.error) {
                $scope.arrayEspecialidades = response.data;
                deferred.resolve(response);
            }
        }).catch(function (err) {
            $scope.arrayEspecialidades = [];
            $scope.modelo.area = undefined;
        });
        return deferred.promise;
    };

    $scope.$on('setDataCapacitacionIdDatalaboral', function (ev, dataModel) {
        $scope.modelo.idDatoLaboral = dataModel;
    });

    $scope.onSubmitDatosEducativos = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        
        // Si el tab de Situación Laboral NO está activo (menor de 18), no exigir idDatoLaboral
        if (!$scope.$parent.activarTabSituacionLaboral) {
            $scope.continueSubmitDatosEducativos();
            return;
        }

        // Si está activo y no existe idDatoLaboral, intentar cargarlo desde el backend
        if (!$scope.modelo.idDatoLaboral && $scope.$parent.modelo.id) {
            var tracker = $scope.$parent.loadingTracker;
            var trackFn = tracker ? function(promise, desc) {
                tracker.startRequest(desc || 'Cargando datos laborales...');
                return promise.finally(function() { tracker.endRequest(); });
            } : function(promise) { return promise; };
            
            trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id)).then(function (response) {
                if (response.data && response.data.id) {
                    $scope.modelo.idDatoLaboral = response.data.id;
                    // Continuar con el guardado llamando a la función interna
                    $scope.continueSubmitDatosEducativos();
                } else {
                    messageBoxComunService.showDialog(null, null, 'Debe guardar primero los datos laborales en el tab "Situación Laboral"', null, 'alert');
                }
            }).catch(function(error) {
                messageBoxComunService.showDialog(null, null, 'Debe guardar primero los datos laborales en el tab "Situación Laboral"', null, 'alert');
            });
            return;
        }
        
        // Validar que existe idDatoLaboral si Situación Laboral está activo
        if (!$scope.modelo.idDatoLaboral && $scope.$parent.activarTabSituacionLaboral) {
            messageBoxComunService.showDialog(null, null, 'Debe guardar primero los datos laborales en el tab "Situación Laboral"', null, 'alert');
            return;
        }
        
        // Continuar con el guardado
        $scope.continueSubmitDatosEducativos();
    }
    
    // Función interna para continuar con el guardado después de validar/cargar idDatoLaboral
    $scope.continueSubmitDatosEducativos = function () {
        
        $scope.habilitarBotonGuardar = true;
        
        // Función helper para extraer el valor de un objeto o retornar el valor primitivo
        function getValue(field) {
            if (!field) return null;
            if (angular.isObject(field)) {
                return field.id !== undefined ? field.id : (field.valor !== undefined ? field.valor : null);
            }
            return field;
        }
        
        // Preparar datos para el backend
        var dataToSend = {
            datos_laboral_id: $scope.modelo.idDatoLaboral,
            persona_id: $scope.$parent.modelo.id,
            grado_instruccion_id: getValue($scope.modelo.nivelInstruccion),
            especialidad_id: getValue($scope.modelo.area) || null,
            // Campos de estudio
            graduado: $scope.modelo.graduado ? 1 : 0,
            estudia: $scope.modelo.estudia ? 1 : 0,
            institucion: $scope.modelo.institucion || null,
            gustariaestudia: $scope.modelo.gustariaestudia ? 1 : 0,
            quegustariaestudiar: getValue($scope.modelo.quegustariaestudiar),
            eduacionespecial: $scope.modelo.eduacionespecial ? 1 : 0,
            institucionespecial: $scope.modelo.institucionespecial || null,
            // Campos de deporte
            practicadeporte: $scope.modelo.practicadeporte ? 1 : 0,
            deportequepractica: getValue($scope.modelo.deportequepractica),
            gustariapracticadeporte: $scope.modelo.gustariapracticadeporte ? 1 : 0,
            deportequegustariapractica: getValue($scope.modelo.deportequegustariapractica),
            // Campos de actividad cultural
            actividadcultural: $scope.modelo.actividadcultural ? 1 : 0,
            actividadculturalquehace: getValue($scope.modelo.actividadculturalquehace),
            gustariaactividadcultural: $scope.modelo.gustariaactividadcultural ? 1 : 0,
            actividadculturalquegustaria: getValue($scope.modelo.actividadculturalquegustaria)
        };
        
        // Mostrar overlay de carga
        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc || 'Guardando datos educativos...');
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        var promise = personaCrudService.postDataDatosEducativos($auth.getToken(), dataToSend);
        trackFn(promise).then(function (response) {
            var raw = response.data;
            var result = angular.isString(raw) ? angular.fromJson(raw) : raw;
            // Servidor puede crear datos_laborales al guardar (sin id previo); mantener id en sesión
            if (result && (result.datos_laboral_id || result.id)) {
                $scope.modelo.idDatoLaboral = result.datos_laboral_id || result.id;
                $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', $scope.modelo.idDatoLaboral);
            }
            SuccesSendDataDatosEducativos(result);
            $scope.habilitarBotonGuardar = false;
        }, function (data) {
            $scope.habilitarBotonGuardar = false;
            var error = angular.fromJson(data.data);
            ErrorSendDataDatosEducativos(error);
        });
    }

    // Función para cargar datos educativos solo cuando se necesiten
    function loadDatosEducativosData() {
        if (!$scope.$parent.modelo.id) {
            return;
        }
        
        // No usar el flag datosEducativosDataLoaded para permitir recargar datos al editar
        // Siempre cargar los datos cuando se accede al tab en modo edición

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id), 'Cargando datos educativos...').then(function (response) {
            console.log('[DEBUG Tab 10] Respuesta getDataLaboral:', response.data);
            
            // La respuesta puede ser un array o un objeto directo
            var data = response.data;
            if (Array.isArray(data) && data.length > 0) {
                data = data[0];
            }
            
            if (data && data.id) {
                $scope.modelo.idDatoLaboral = data.id;
                // Emitir evento para que otros controladores también tengan el idDatoLaboral
                $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', data.id);
                
                $scope.modelo.nivelInstruccion = { "id": data.gradoInstruccion };
                if (data.gradoInstruccion) {
                    var especialidadesPromise = $scope.cargarEspecialidad({ "id": data.gradoInstruccion });
                    if ($scope.modelo.nivelInstruccion != null) {
                        especialidadesPromise.then(function (d) {
                            $scope.modelo.area = { "id": data.areaOMencionId };
                        });
                    } else {
                        $scope.clear = true;
                    }
                }
                $scope.modelo.graduado = (!!parseInt(data.graduado) ? true : false);
                $scope.modelo.estudia = (!!parseInt(data.estudiaActualmente) ? true : false);
                $scope.modelo.institucion = data.institucion;
                $scope.modelo.gustariaestudia = (!!parseInt(data.leGustariaEstudia) ? true : false);
                $scope.modelo.quegustariaestudiar = { "id": data.queGustariaEstudiar };
                $scope.modelo.eduacionespecial = (!!parseInt(data.educacionEspecial) ? true : false);
                $scope.modelo.institucionespecial = data.institucionEspecial;
                $scope.modelo.practicadeporte = (!!parseInt(data.pactricaDeporte) ? true : false);
                $scope.modelo.deportequepractica = { "id": data.queDeportePractica };
                $scope.modelo.gustariapracticadeporte = (!!parseInt(data.gustariaPracticarDeporte) ? true : false);
                $scope.modelo.deportequegustariapractica = { "id": data.queDeporteGustariaPractica };
                $scope.modelo.actividadcultural = (!!parseInt(data.actividadCultural) ? true : false);
                $scope.modelo.actividadculturalquehace = { "id": data.cualActividadCultural };
                $scope.modelo.gustariaactividadcultural = (!!parseInt(data.gustariaActividadCultural) ? true : false);
                $scope.modelo.actividadculturalquegustaria = { "id": data.queActividadCulturalGustaria };
                
                console.log('[DEBUG Tab 10] Datos cargados:', {
                    practicadeporte: $scope.modelo.practicadeporte,
                    deportequepractica: $scope.modelo.deportequepractica,
                    gustariapracticadeporte: $scope.modelo.gustariapracticadeporte,
                    actividadcultural: $scope.modelo.actividadcultural,
                    actividadculturalquehace: $scope.modelo.actividadculturalquehace,
                    rawPactricaDeporte: data.pactricaDeporte,
                    rawGustariaPracticarDeporte: data.gustariaPracticarDeporte,
                    rawQueDeportePractica: data.queDeportePractica,
                    rawQueDeporteGustariaPractica: data.queDeporteGustariaPractica,
                    arrayDeportesLength: $scope.arrayDeportes ? $scope.arrayDeportes.length : 'NO CARGADO'
                });
            } else {
                console.warn('[DEBUG Tab 10] No se encontraron datos o falta el id');
            }
        }).catch(function(error) {
            console.error('[DEBUG Tab 10] Error al cargar datos:', error);
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 10) {
            // Si no hay idDatoLaboral, intentar cargarlo antes de cargar los datos educativos
            if (!$scope.modelo.idDatoLaboral && $scope.$parent.modelo.id) {
                var tracker = $scope.$parent.loadingTracker;
                var trackFn = tracker ? function(promise, desc) {
                    tracker.startRequest(desc || 'Cargando datos laborales...');
                    return promise.finally(function() { tracker.endRequest(); });
                } : function(promise) { return promise; };
                
                trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id)).then(function (response) {
                    if (response.data && response.data.id) {
                        $scope.modelo.idDatoLaboral = response.data.id;
                        $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', response.data.id);
                    }
                    // Ahora cargar los datos educativos
                    loadDatosEducativosData();
                }).catch(function(error) {
                    // Si falla, intentar cargar los datos educativos de todas formas
                    loadDatosEducativosData();
                });
            } else {
                // Si ya existe idDatoLaboral, cargar los datos educativos directamente
                loadDatosEducativosData();
            }
        }
    });

    $scope.datosEducativosDataLoaded = false;


}]).controller('CapacitacionLaboralCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.habilitarBotonGuardar = false;
    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            idDatoLaboral: '',
            competencias: [],
            word: 0,
            powerpoint: 0,
            excel: 0,
            otroidioma: 0,
            braile: 0,
            senas: 0,
            capacitacioComplementaria: [],
            competenciasCertificadas: [],

        };
    }
    $scope.arrayMeses = [];
    $scope.arrayAno = [];

    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "educativos");
    }


    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });
    $scope.setModelo();

    $scope.arrayMeses.push({ id: 'Enero', text: 'Enero' }, { id: 'Febrero', text: 'Febrero' }, { id: 'Marzo', text: 'Marzo' }, { id: 'Abril', text: 'Abril' },
        { id: 'Mayo', text: 'Mayo' }, { id: 'Junio', text: 'Junio' }, { id: 'Julio', text: 'Julio' }, { id: 'Agosto', text: 'Agosto' }
        , { id: 'Septiembre', text: 'Septiembre' }, { id: 'Octubre', text: 'Octubre' }, { id: 'Noviembre', text: 'Noviembre' }, { id: 'Diciembre', text: 'Diciembre' });

    $scope.date = new Date();

    for (var i = $scope.date.getUTCFullYear(); i >= 1990; i--) {
        $scope.arrayAno.push({ id: i, text: i });
    }


    $scope.addCapacidades = function () {
        var existe = false;
        var validar = true;
        angular.forEach($scope.modelo.competencias, function (competencia) {
            if ($scope.nombreActividad == competencia.nombreActividad) {
                existe = true;
            }
        });
        if (!angular.isObject($scope.selecteMes)) {
            $scope.validIngMes = true;
            validar = false;
        }
        if (!angular.isObject($scope.ano)) {
            $scope.validIngAno = true;
            validar = false;
        }
        if (!$scope.duracion) {
            $scope.validIngDuracion = true;
            validar = false;
        }
        if (!$scope.nombreActividad) {
            $scope.validIngActividad = true;
            validar = false;
        }
        if (!$scope.institucion) {
            $scope.validIngInstitucion = true;
            validar = false;
        }

        $scope.limpiar = function limpiar() {

        }

        if (validar) {
            $scope.validIngMes = false;
            $scope.validIngAno = false;
            $scope.validIngActividad = false;
            $scope.validIngDuracion = false;
            $scope.validIngInstitucion = false;

            if (!existe) {
                $scope.tableCapacidadesVisible = true;
                $scope.modelo.competencias.push({
                    nombreActividad: $scope.nombreActividad, institucion: $scope.institucion,
                    duracion: $scope.duracion, selecteMes: $scope.selecteMes.id, ano: $scope.ano.id,
                    relacionaocupacion: $scope.relacionaocupacion, ince: $scope.ince, programa: $scope.programa
                });
            } else {
                messageBoxComunService.showDialog(null, null, 'Capacitación ya se encuentra registrada', null, 'alert');
            }

        }
    }

    $scope.removeItem = function (index) {

        messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
            if (result.result) {
                if ($scope.modelo.competencias[index].idCapacidad) {
                    personaCrudService.deleteCapacidad($scope.modelo.competencias[index].idCapacidad, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        angular.forEach(result, function (value) {
                            $scope.modelo.competencias.splice(index, 1);
                            messageBoxComunService.showDialog(null, null, value.mensaje, null, 'alert');
                        });
                    }, function (data) {
                        var error = angular.fromJson(data.data);
                        angular.forEach(error, function (value, key) {
                            messageBoxComunService.showDialog(null, null, value, null, 'alert');
                        });
                    });
                } else {
                    $scope.modelo.competencias.splice(index, 1);
                    messageBoxComunService.showDialog(null, null, "Registro Eliminado", null, 'alert');

                }
            }
        });
    }



    $scope.$on('setDataCapacitacionIdDatalaboral', function (ev, dataModel) {
        $scope.modelo.idDatoLaboral = dataModel;
    });


    function SuccesSendDataCapacitacionLaboral(result) {
        angular.forEach(result, function (value, key) {
            $scope.$emit('setValueTabPrev', "grupo");
            $scope.$emit('setValueTab', 1);
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
        });
    }
    function ErrorSendDataCapacitacionLaboral(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }

    $scope.onCapacitacionSubmit = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        $scope.habilitarBotonGuardar = true;
        personaCrudService.postDataCapacitacionLaboral($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataCapacitacionLaboral(result);
            $scope.habilitarBotonGuardar = false;
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataCapacitacionLaboral(error);
        });
    }

    // Función para cargar datos de capacitación laboral solo cuando se necesiten
    function loadCapacitacionLaboralData() {
        if (!$scope.$parent.modelo.id || $scope.capacitacionLaboralDataLoaded) {
            return;
        }
        $scope.capacitacionLaboralDataLoaded = true;

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id), 'Cargando datos de capacitación...').then(function (response) {
            $scope.modelo.idDatoLaboral = response.data.id;
            $scope.modelo.word = { "id": response.data.word };
            $scope.modelo.powerpoint = { "id": response.data.excel };
            $scope.modelo.excel = { "id": response.data.powerpoint };
            $scope.modelo.otroidioma = (!!parseInt(response.data.hablaOtroIdioma) ? true : false);
            $scope.modelo.braile = (!!parseInt(response.data.dominaEscrituraBraile) ? true : false);
            $scope.modelo.senas = (!!parseInt(response.data.dominaLenguajeDeSenas) ? true : false);
            $scope.modelo.idDatoLaboral = response.data.id;
            trackFn(personaCrudService.getDataLaboralCompetencias($auth.getToken(), $scope.modelo.idDatoLaboral), 'Cargando competencias...').then(function (response) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.capacitacioComplementaria.push({ id: obj.idCompetencia, valor: obj.nombreCompetencia });
                });
            });
            trackFn(personaCrudService.getDataLaboralCompetenciasCertificar($auth.getToken(), $scope.modelo.idDatoLaboral), 'Cargando competencias certificadas...').then(function (response) {
                angular.forEach(response.data, function (obj) {
                    $scope.modelo.competenciasCertificadas.push({ id: obj.idCompetencia, valor: obj.nombreCompetencia });
                });
            });
            trackFn(personaCrudService.getCapacidadesByIdPersonal($auth.getToken(), $scope.$parent.modelo.id), 'Cargando capacidades...').then(function (response) {
                angular.forEach(response.data, function (obj) {
                    if (!response.data.error) {
                        $scope.modelo.competencias.push({
                            idCapacidad: obj.idCapacidad, nombreActividad: obj.nombre, institucion: obj.instituto,
                            duracion: obj.duracion, selecteMes: obj.mesCulminacion, ano: obj.anoCulminacion,
                            relacionaocupacion: obj.relacionadaActividadPrincipal, ince: obj.realizadaInce, programa: obj.realizadaProgramaMision
                        });
                        $scope.tableCapacidadesVisible = true;
                    }
                });
            });
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 11) {
            loadCapacitacionLaboralData();
        }
    });

    $scope.capacitacionLaboralDataLoaded = false;

}]).controller('ExperienciaLaboralCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            idDatoLaboral: '',
            experiencias: []
        };
    };


    $scope.$on('setDataCapacitacionIdDatalaboral', function (ev, dataModel) {
        $scope.modelo.idDatoLaboral = dataModel;
    });


    $scope.arrayMeses = [];
    $scope.arrayAno = [];
    $scope.arrayPersonasBajoSupervicion = [];
    $scope.arrayTipoEmpleo = [];

    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
            $scope.limpiarCampos();
        }
    });
    $scope.setModelo();

    $scope.previo = function () {
        $scope.$emit('setValueTabPrev', "situacion");

    }


    $scope.arrayMeses.push({ id: 'Enero', valor: 'Enero' }, { id: 'Febrero', valor: 'Febrero' }, { id: 'Marzo', valor: 'Marzo' }, { id: 'Abril', valor: 'Abril' },
        { id: 'Mayo', valor: 'Mayo' }, { id: 'Junio', valor: 'Junio' });

    $scope.arrayPersonasBajoSupervicion.push({ id: '0', valor: '0' }, { id: '1 a 5', valor: '1 a 5' }, { id: '6 a 10', valor: '6 a 10' }, { id: 'Más de 10', valor: 'Más de 10' });

    $scope.arrayTipoEmpleo.push({ id: 'Empleado', valor: 'Empleado' }, { id: 'Cuenta Propia', valor: 'Cuenta Propia' });

    function SuccesSendDataExperienciaLaboral(result) {
        angular.forEach(result, function (value, key) {
            $scope.$emit('setValueTabPrev', "educativos");

            $scope.$emit('setValueTab', 1);
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
        });
    }
    function ErrorSendDataExperienciaLaboral(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }


    $scope.onExperienciaSubmit = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;
        if ($scope.modelo.experiencias.length <= 0) {
            // messageBoxComunService.showDialog(null, null,"Debe registrar al menos una experiencia laboral",null,'alert');                    
            $scope.$emit('setValueTabPrev', "educativos");
            $scope.$emit('setValueTab', 1);
        } else {
            $scope.habilitarBotonGuardar = true;
            personaCrudService.postDataExperienciaLaboral($auth.getToken(), $scope.modelo).then(function (response) {
                $scope.habilitarBotonGuardar = false;
                var result = angular.fromJson(response.data);
                SuccesSendDataExperienciaLaboral(result);
            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendDataExperienciaLaboral(error);
            });
        }
    }


    $scope.removeItem = function (index) {

        messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
            if (result.result) {
                if ($scope.modelo.experiencias[index].idExperiencia != undefined) {
                    personaCrudService.deleteExperienciaLaboral($scope.modelo.experiencias[index].idExperiencia, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        angular.forEach(result, function (value) {
                            $scope.modelo.experiencias.splice(index, 1);
                            messageBoxComunService.showDialog(null, null, value.mensaje, null, 'alert');
                        });
                    }, function (data) {
                        var error = angular.fromJson(data.data);
                        angular.forEach(error, function (value, key) {
                            messageBoxComunService.showDialog(null, null, value, null, 'alert');
                        });
                    });
                } else {
                    $scope.modelo.experiencias.splice(index, 1);
                    messageBoxComunService.showDialog(null, null, "Registro Eliminado", null, 'alert');

                }
            }
        });
    }

    $scope.darFormatoNumero = function (numero) {
        $scope.sueldo = $filter('currency')(numero, "", 2)
    }


    $scope.limpiarCampos = function () {
        $scope.tipoEmpleo = '';
        $scope.actividadEconomica = '';
        $scope.selecteMesIngreso = '';
        $scope.selecteAnoIngreso = '';
        $scope.selecteMesEgreso = '';
        $scope.selecteAnoEgreso = '';
        $scope.cargo = '';
        $scope.sueldo = "";
        $scope.selectePersonaBajoSupervicion = "";
        $scope.motivoCulminacion = "";
        $scope.tareas = "";
    }

    $scope.addExperiencia = function () {
        var existe = false;
        var validar = true;

        if (!angular.isObject($scope.tipoEmpleo)) {
            $scope.validIngTipoEmpleo = true;
            validar = false;
        }
        if (!angular.isObject($scope.actividadEconomica)) {
            $scope.validIngActividadEconomica = true;
            validar = false;
        }
        /*  if(!angular.isObject($scope.selecteMesIngreso)){
             $scope.validIngMesIngreso=true; 
             validar=false;
          }
          if(!angular.isObject($scope.selecteAnoIngreso)){
             $scope.validIngAnoIngreso=true; 
             validar=false;
          }*/
        /* if(!angular.isObject($scope.selecteMesEgreso)){
            $scope.validIngMesEgreso=true; 
            validar=false;
         }
         if(!angular.isObject($scope.selecteAnoEgreso)){
            $scope.validIngAnoEgreso=true; 
            validar=false;
         }*/

        if (validar) {
            $scope.validIngTipoEmpleo = false;
            $scope.validIngActividadEconomica = false;
            $scope.validIngMesIngreso = false;
            $scope.validIngAnoIngreso = false;
            $scope.validIngMesEgreso = false;
            $scope.validIngAnoEgreso = false;
            $scope.validIngAnoEgreso = false;
            $scope.tableExperienciaVisible = true;
            $scope.modelo.experiencias.push({
                tipoEmpleo: $scope.tipoEmpleo, actividadEconomica: $scope.actividadEconomica,
                mesIngreso: $scope.selecteMesIngreso, anoIngreso: $scope.selecteAnoIngreso, mesEgreso: $scope.selecteMesEgreso,
                anoEgreso: $scope.selecteAnoEgreso, cargo: $scope.cargo, sueldo: $scope.sueldo, motivoCulminacion: $scope.motivoCulminacion,
                personaBajosupervicion: $scope.selectePersonaBajoSupervicion, tarea: $scope.tareas
            });
            $scope.limpiarCampos();
        }
    }

    $scope.date = new Date();

    for (var i = $scope.date.getUTCFullYear(); i >= 1990; i--) {
        $scope.arrayAno.push({ id: i, valor: i });
    }

    // Función para cargar datos de experiencia laboral solo cuando se necesiten
    function loadExperienciaLaboralData() {
        if (!$scope.$parent.modelo.id || $scope.experienciaLaboralDataLoaded) {
            return;
        }
        $scope.experienciaLaboralDataLoaded = true;

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id), 'Cargando experiencia laboral...').then(function (response) {
            $scope.modelo.idDatoLaboral = response.data.id;
            trackFn(personaCrudService.getDataExperienciaLaboral($auth.getToken(), $scope.modelo.idDatoLaboral), 'Cargando experiencias...').then(function (response) {
                if (!response.data.error) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.experiencias.push({
                            tipoEmpleo: { id: obj.tipoEmpleo, valor: obj.tipoEmpleo }, actividadEconomica: { "id": obj.actividadId, "valor": obj.actividadNombre },
                            mesIngreso: { id: obj.mesIngreso, valor: obj.mesIngreso }, anoIngreso: { id: obj.anoIngreso, valor: obj.anoIngreso },
                            mesEgreso: { id: obj.mesEgreso, valor: obj.mesEgreso }, anoEgreso: { id: obj.anoEgreso, valor: obj.anoEgreso }
                            , cargo: { id: obj.cargoId, valor: obj.cargoNombre }, sueldo: obj.salario1, motivoCulminacion: {
                                id: obj.motivoRetiroId,
                                valor: obj.motivoRetiroNombre
                            }, personaBajosupervicion: { id: obj.cantidadPersonasACargo, valor: obj.cantidadPersonasACargo },
                            idExperiencia: obj.idExperiencia
                        });
                    });
                    $scope.tableExperienciaVisible = true;
                }
            }).catch(function (response) {
                console.log(response);
            });
        }).catch(function (response) {
            console.log(response);
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        if (tabIndex === 9) {
            loadExperienciaLaboralData();
        }
    });

    $scope.experienciaLaboralDataLoaded = false;

}]).controller('GrupoFamiliarCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {
    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {
        $scope.modelo = {
            id: '',
            idDatoLaboral: '',
            jefe: 0,
            personas: 0,
            menos18: 0,
            mas18: 0,
            dependienteMenos18: 0,
            dependienteMas18: 0,
            estudiantesMenos18: 0,
            estudiantesMas18: 0,
            discapacidadMenos18: 0,
            discapacidadMas18: 0,
            atencion: 0
        };
    };

    $scope.$on('newRegister', function (ev, newRegister) {
        if (newRegister) {
            $scope.setModelo();
        }
    });
    $scope.setModelo();

    $scope.$on('setDataCapacitacionIdDatalaboral', function (ev, dataModel) {
        $scope.modelo.idDatoLaboral = dataModel;
    });

    $scope.$on('setMenorDeEdad', function (ev, menorDeEdad) {
        $scope.menorDeEdad = menorDeEdad;
    });


    /*   $scope.previoParticipacion=function(){
               $scope.$emit('setValueTabPrev',"participacion");   
       }
   
       $scope.previo=function(){
               $scope.$emit('setValueTabPrev',"capacitacion");   
       }*/

    $scope.previo = function () {
        //$scope.$emit('setValueTabPrev',"atencion");        
        $scope.$emit('setValueTabPrev', "educativos");

    }


    $scope.calcularCatindadIntegrantes = function () {

        if ($scope.modelo.personas < $scope.modelo.menos18 + $scope.modelo.mas18) {
            $scope.totalComposicion = true;
        } else if ($scope.modelo.personas < $scope.modelo.dependienteMenos18 + $scope.modelo.dependienteMas18) {
            $scope.totalComposicion = true;
        } else if ($scope.modelo.personas < $scope.modelo.estudiantesMenos18 + $scope.modelo.estudiantesMas18) {
            $scope.totalComposicion = true;
        } else if ($scope.modelo.personas < $scope.modelo.discapacidadMenos18 + $scope.modelo.discapacidadMas18) {
            $scope.totalComposicion = true;
        } else {
            $scope.totalComposicion = false;
        }
        console.log($scope.totalComposicion);

    }


    function SuccesSendDataGrupoFamiliar(result) {
        // Manejar formato nuevo (objeto directo) y formato antiguo (array)
        var message = '';
        if (result.mensaje && result.mensaje.msg) {
            message = result.mensaje.msg;
        } else if (result.message) {
            message = result.message;
        } else if (angular.isArray(result)) {
            angular.forEach(result, function (value) {
                if (value.mensaje && value.mensaje.msg) {
                    message = value.mensaje.msg;
                }
            });
        }
        
        if (message) {
            messageBoxComunService.showDialog(null, null, message, null, 'alert');
        }
        $location.path("/persona/discapacidad/consultar");
    }
    function ErrorSendDataGrupoFamiliar(error) {
        var cadenaMensaje = "<ul class='list-group'>"
        angular.forEach(error, function (value, key) {
            cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
        });
        cadenaMensaje += "</ul>"
        messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
    }


    $scope.onGrupoFamiliarSubmit = function () {
        $scope.modelo.id = $scope.$parent.modelo.id;

        // Si no existe datos_laborales (caso de nuevo PCD o menor), crear registro primero (POST)
        var ensureDatosLaborales = function() {
            if (!$scope.modelo.idDatoLaboral) {
                var payload = {
                    personas_discapacidad_id: $scope.$parent.modelo.id,
                    situacion_laboral: 0
                };
                return personaCrudService.postDataDatosLaborales($auth.getToken(), payload).then(function(resp) {
                    // Guardar id para futuras operaciones
                    if (resp && resp.id) { $scope.modelo.idDatoLaboral = resp.id; }
                    return true;
                }, function() { return true; });
            }
            return Promise.resolve(true);
        };

        ensureDatosLaborales().then(function() {
            personaCrudService.putDataGrupoFamiliar($auth.getToken(), $scope.modelo).then(function (response) {
                var result = angular.fromJson(response.data);
                SuccesSendDataGrupoFamiliar(result);
            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendDataGrupoFamiliar(error);
            });
        });

    }

    $scope.$on('setMenorDeEdad', function (ev, menorDeEdad) {
        $scope.menorDeEdad = menorDeEdad;
    });

    // Función para cargar datos de grupo familiar solo cuando se necesiten
    function loadGrupoFamiliarData() {
        if (!$scope.$parent.modelo.id) {
            return;
        }
        
        // No usar el flag grupoFamiliarDataLoaded para permitir recargar datos al editar
        // Siempre cargar los datos cuando se accede al tab en modo edición

        var tracker = $scope.$parent.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        trackFn(personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id), 'Cargando grupo familiar...').then(function (response) {
            console.log('[DEBUG Tab 12] Respuesta getDataLaboral:', response.data);
            
            // La respuesta puede ser un array o un objeto directo
            var data = response.data;
            if (Array.isArray(data) && data.length > 0) {
                data = data[0];
            }
            
            if (!data || data.error) {
                console.warn('[DEBUG Tab 12] Error o sin datos:', data);
                // Si no hay datos, mantener los campos en cero
                $scope.setModelo();
                return;
            }
            
            $scope.modelo.idDatoLaboral = data.id;
            $scope.modelo.jefe = (!!parseInt(data.jefeDeHogar) ? true : false);
            $scope.modelo.personas = data.numeroPersonasHogar;
            $scope.modelo.menos18 = data.numeroHijosMenos18;
            $scope.modelo.mas18 = data.numeroHijosMas18;
            $scope.modelo.dependienteMenos18 = data.numeroDependientesMenos18;
            $scope.modelo.dependienteMas18 = data.numeroDependientesMas18;
            $scope.modelo.estudiantesMenos18 = data.numeroEstudiantesMenos18;
            $scope.modelo.estudiantesMas18 = data.numeroEstudiantesMas18;
            $scope.modelo.discapacidadMenos18 = data.numeroPersonasDiscapacidadMenos18;
            $scope.modelo.discapacidadMas18 = data.numeroPersonasDiscapacidadMas18;
            $scope.modelo.atencion = (!!parseInt(data.recibenAtencionProfesional) ? true : false);
            
            console.log('[DEBUG Tab 12] Datos cargados:', {
                jefe: $scope.modelo.jefe,
                personas: $scope.modelo.personas,
                menos18: $scope.modelo.menos18,
                mas18: $scope.modelo.mas18
            });
        }).catch(function(error) {
            console.error('[DEBUG Tab 12] Error al cargar datos:', error);
        });
    }

    $scope.$on('loadTabData', function(event, tabIndex) {
        console.log('[DEBUG GrupoFamiliarCtrl] loadTabData recibido, tabIndex:', tabIndex);
        if (tabIndex === 12) {
            console.log('[DEBUG GrupoFamiliarCtrl] Cargando datos para Tab 12, persona id:', $scope.$parent.modelo.id);
            // Resetear flag para permitir recargar datos
            $scope.grupoFamiliarDataLoaded = false;
            loadGrupoFamiliarData();
        }
    });

    $scope.grupoFamiliarDataLoaded = false;

}]).controller('personaCreateCtrl', ['$route','$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$routeParams', '$q', 'broadCastComunService', '$timeout', function ($route, $auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $routeParams, $q, broadCastComunService, $timeout) {

    $scope.clear = true;
    // ============================================
    // SISTEMA DE TRACKING DE PETICIONES
    // ============================================
    /**
     * Sistema para rastrear peticiones activas y controlar el loading de forma precisa
     */
    $scope.loadingTracker = {
        activeRequests: 0,
        startRequest: function(description) {
            this.activeRequests++;
            $scope.isLoading = true;
            if (description) {
                $scope.tituloCargando = description;
            }
        },
        endRequest: function() {
            this.activeRequests = Math.max(0, this.activeRequests - 1);
            if (this.activeRequests === 0) {
                $scope.isLoading = false;
                $scope.tituloCargando = "Cargando....";
            }
        },
        reset: function() {
            this.activeRequests = 0;
            $scope.isLoading = false;
        }
    };

    // Wrapper para promesas que automáticamente rastrea peticiones
    function trackPromise(promise, description) {
        $scope.loadingTracker.startRequest(description);
        return promise.finally(function() {
            $scope.loadingTracker.endRequest();
        });
    }

    // Inicialización
    $scope.isLoading = false;
    $scope.tituloCargando = "Cargando....";

    // ============================================
    // FLAGS DE CARGA POR TAB
    // ============================================
    $scope.validarDireccionNacimiento = false;
    $scope.tabLoadCero = false;
    
    // Inicializar arrays de ubicaciones geográficas para el tab 0
    $scope.arrayEstados = [];
    $scope.arrayMunicipios = [];
    $scope.arrayParroquias = [];
    $scope.arraySectores = [];
    $scope.tabLoadUno = false;
    $scope.tabLoadDos = false;
    $scope.tabLoadTres = false;
    $scope.tabLoadFor = false;
    $scope.tabLoadFive = false;
    $scope.tabLoadSix = false;
    $scope.tabLoadSiete = false;
    $scope.tabLoadOcho = false;
    $scope.tabLoadNigth = false;
    $scope.tabLoadTen = false;
    $scope.tabLoadOnce = false;
    $scope.tabLoadDoce = false;

    console.log("ENTRE EN EL CONTROLADOR DE PERSONA personaCreateCtrl" )
    if (angular.isDefined($routeParams.id)) {
        $scope.botonPrevionformacionBasica = false;
        $scope.TabInformacionBasica = false;
        $scope.TabCaracteristicas = false;
        $scope.TabDireccion = false;
        $scope.TabRepresentante = false;
        $scope.TabDocumentos = false;
        $scope.TabDiscapacidades = false;
        $scope.TabActividadesLimitadas = false;
        $scope.TabDatosMedicos = false;
        $scope.TabParticipacionSocial = false;
        $scope.TabSituacionLaboral = false;
        $scope.TabEducativos = false;
        $scope.TabExperienciaLaboral = false;
        $scope.TabCapacitacionLaboral = false;
        $scope.TabGrupoFamiliar = false;
    } else {
        $scope.botonPrevionformacionBasica = true;
        $scope.TabInformacionBasica = false;
        $scope.TabCaracteristicas = true;
        $scope.TabDireccion = true;
        $scope.TabRepresentante = true;
        $scope.TabDocumentos = true;
        $scope.TabDiscapacidades = true;
        $scope.TabActividadesLimitadas = true;
        $scope.TabDatosMedicos = true;
        $scope.TabParticipacionSocial = true;
        $scope.TabSituacionLaboral = true;
        $scope.TabEducativos = true;
        $scope.TabExperienciaLaboral = true;
        $scope.TabCapacitacionLaboral = true;
        $scope.TabGrupoFamiliar = true;
    }

    $scope.activarTabCaracteristicas = true;
    $scope.activarTabDireccion = true;
    $scope.activarTabRepresentante = true;
    $scope.activarTabDiscapacidades = true;
    $scope.activarTabActividadesLimitadas = true;
    $scope.activarTabDatosMedicos = true;
    $scope.labeledad = "Años";
    $scope.activarTabParticipacionSocial = true;
    $scope.activarTabSituacionLaboral = true;
    $scope.activarTabGrupoFamiliar = true;
    $scope.requiredCedula = true;
    $scope.fechaNacimientoMayor = false;
    $scope.$on('setVisibleTabdatosLaboral', function (ev, dataModel) {
        $scope.activarTabEducativos = true;
        $scope.activarTabExperienciaLaboral = true;
        $scope.activarTabCapacitacionLaboral = true;
    });
    $scope.enabledPersonaCalificada = false;

    $scope.setModelo = function () {
        $scope.modelo = {
            id: null,
            propietario: 'propia',
            sexo: '',
            tipocedula: '',
            cedula: '',
            nombres: '',
            apellidos: '',
            pais: { "id": 1 },
            estado: '',
            municipio: '',
            parroquia: '',
            sector: '',
            fechanacimiento: '',
            edad: '',
            telefonolocal: '',
            telefonocelular: '',
            email: '',
            venezolano: false,
            estadocivil: '',
            tienehijos: '',
            etnia: 0,
            cualetnia: '',
            id: '',
            paisdireccion: { "id": 1 },
            estadodireccion: null,
            municipiodireccion: '',
            parroquiadireccion: '',
            sectordireccion: '',
            avcalle: '',
            edifcasa: '',
            accesibilidad: '',
            cedularepresentante: '',
            nombresrepresentante: '',
            apellidosrepresentantes: '',
            telefonolocalrepresentante: '',
            emailrepresentante: '',
            direccionrepresentante: '',
            nropartida: '',
            nrofolio: '',
            necesitaayuda: 0,
            ayudatecnica: '',
            presentaenfermedad: 0,
            asisteterapia: 0,
            necesitaTerapia: 0,
            medicado: 0,
            existeconsejocumunal: 0,
            cualconsejoexiste: '',
            participacomunal: 0,
            cualcomunaexiste: '',
            cualconsejocomunalparcitipa: '',
            comitecomunitario: 0,
            existecomuna: 0,
            participacomuna: 0,
            cualcomunaparticipa: '',
            integranteproyecto: 0,
            cualproyectosocioproductivo: '',
            participarproyecto: 0,
            misiones: '',
            beneficiariomision: 0,
            inscritoseguro: 0,
            nuevourbanismo: 0,
            cualurbanismo: '',
            refugio: 0,
            cualrefugio: '',
            carnetpatria: '',
            serial: '',
            calificada: 'si',
            condicioncalle: 'no',
            bonojose: "no",
            viveEn: "si",
            encamado: "no",
            embarazada: "no",
            semanasgestacion: 0,
            miliciano: 'no',
            privada: "no",
            albergues: "no",
            crp: "no",
            adulto_mayor: "no",
            jornada: $cookieStore.get('idJornada'),
            tiposangre: '',
            colorcabello: '',
            colorojos: '',
            peso: '',
            estatura: '',
            tipocabello: '',
            fenotipo: '',
            alergia: [],
            tipozona: '',
            inspeccion: "no",
            tenencia: '',
            tipovivienda: '',
            condicionderiesgo: '',
            iccd: '',
            asic: '',
            requiereIntervencion: 0,
            intervencionQueRequiere: '',
            requiereSupervicion: 0,
            supervicionQueRequiere: '',
            motivocalifica: '',
            observacionCalifica: '',
            observacion: '',
            usuariocreacion: '',
            fechacreacion: '',
            fechamodificacion: '',
            usuariomodificacion: ''

        };
    }

    $scope.verificarSiexisteEmail = function ($email) {

        /*        if($email!=undefined){
                    $scope.validEmailDuplicado=false;
                    personaCrudService.getPersonaByEmail($auth.getToken(),$email).then(function(response){
                        angular.forEach(response.data,function(obj){
                           if(obj.id){
                             $scope.validEmailDuplicado=true;
                           }else{
                             $scope.validEmailDuplicado=false;                    
                           }
                       });    
                    }).catch(function(err){
                            $scope.validEmailDuplicado=false;
                    });
                }    */

    }

    $scope.onNew = function ($id) {
        $scope.setModelo();
        $scope.activarTabDiscapacidades = false;
        $scope.activarTabCaracteristicas = false;
        $scope.activarTabActividadesLimitadas = false;
        $scope.activarTabDatosMedicos = false;
        $scope.activarTabParticipacionSocial = false;
        $scope.activarTabSituacionLaboral = false;
        $scope.activarTabGrupoFamiliar = false;
        $scope.activarTabEducativos = false;
        $scope.activarTabCapacitacionLaboral = false;
        $scope.activarTabExperienciaLaboral = false;
        $scope.tabSelectedIndex = 0;
        $scope.lastMovedForward = false;
        $rootScope.$broadcast('newRegister', true);
        $scope.clear = true;
        $scope.validarDireccionNacimiento = false;
        $scope.activarTabDireccion = false;
        $scope.activarTabCaracteristicas = false;
        $scope.activarTabRepresentante = false;
        $scope.activarTabDiscapacidades = false;
        $scope.activarTabActividadesLimitadas = false;
        $scope.activarTabDatosMedicos = false;
        $scope.labeledad = "Años";
        $scope.activarTabParticipacionSocial = false;
        $scope.activarTabSituacionLaboral = false;
        $scope.activarTabGrupoFamiliar = false;
        $scope.requiredCedula = false;
        $scope.fechaNacimientoMayor = false;
    };

    // Configuración específica para registro médico en tab 0 (separada de la de enfermedades en tab 7)
    // Selección simple (no múltiple)
    $scope.myConfigRegistroMedico = {
        create: false,
        maxItems: 1,
        valueField: 'value',
        labelField: 'text',
        searchField: ['text'],
        placeholder: 'Seleccione Registro Medico'
    };
    
    // Watch para establecer el valor del registro médico cuando las opciones estén disponibles
    // Ahora usa md-select con trackBy: '$value.id', por lo que el modelo debe ser un objeto con propiedad 'id'
    $scope.$watch('arrayRegistroMedicos', function(newVal) {
        if (newVal && newVal.length > 0 && $scope._registroMedicoIdPendiente) {
            var valorPendiente = $scope._registroMedicoIdPendiente;
            console.log('[DEBUG] Registro médico - opciones cargadas, buscando valor:', valorPendiente);
            
            // Buscar la opción correspondiente por id
            var opcionEncontrada = newVal.find(function(opt) {
                return opt.id == valorPendiente;
            });
            
            if (opcionEncontrada) {
                console.log('[DEBUG] Registro médico encontrado:', opcionEncontrada);
                // Asignar el objeto completo para que md-select lo reconozca
                $scope.modelo.registromedico = opcionEncontrada;
            }
            
            // Limpiar el valor pendiente
            $scope._registroMedicoIdPendiente = null;
        }
    });

    $scope.$on('setValueTab', function (ev, dataModel) {
        console.log("setValueTab recibido:", dataModel, "tabSelectedIndex actual:", $scope.tabSelectedIndex);
        
        // El valor 1 significa "incrementar en 1" (comportamiento original de master)
        // Valores mayores a 1 significan "ir directamente a ese tab" (para tabs ocultos)
        if (dataModel === 1) {
            // Comportamiento original: incrementar en 1
            $scope.tabSelectedIndex += 1;
            console.log("setValueTab - Incrementando en 1, nuevo índice:", $scope.tabSelectedIndex);
        } else if (angular.isNumber(dataModel) && dataModel > 1) {
            // Mapear el número del tab al índice real del DOM
            // Tabs 9 y 11 están ocultos (ng-if="false"), por lo que no cuentan en el DOM
            var tabIndexMap = {
                2: 2, 3: 3, 4: 4, 5: 5, 6: 6, 7: 7, 8: 8,
                9: null, // oculto
                10: 9,    // Actividad Académica (índice 9 en DOM porque tab 9 está oculto)
                11: null, // oculto
                12: 10    // Grupo Familiar (índice 10 en DOM porque tabs 9 y 11 están ocultos)
            };
            
            if (tabIndexMap[dataModel] !== null && tabIndexMap[dataModel] !== undefined) {
                $scope.tabSelectedIndex = tabIndexMap[dataModel];
                console.log("setValueTab - Mapeado:", dataModel, "-> índice DOM:", tabIndexMap[dataModel]);
            } else {
                $scope.tabSelectedIndex = dataModel;
                console.log("setValueTab - Sin mapeo, usando valor directo:", dataModel);
            }
        } else {
            // Fallback: incrementar en 1
            $scope.tabSelectedIndex += 1;
            console.log("setValueTab - Fallback, incrementando en 1:", $scope.tabSelectedIndex);
        }
        $scope.lastMovedForward = true;
        
        console.log("tabSelectedIndex establecido en:", $scope.tabSelectedIndex);
    });

    $scope.$on('setValueTabPrev', function (ev, dataModel) {
        console.log("entre en on setValueTab", ev, dataModel)
        if (!angular.isDefined($routeParams.id)) {
            if (dataModel == "informacionbasica") {
                $scope.TabInformacionBasica = false;
            } else {
                $scope.TabInformacionBasica = true;
            }
            if (dataModel == "caracteristicas") {
                $scope.TabCaracteristicas = false;
            } else {
                $scope.TabCaracteristicas = true;
            }
            if (dataModel == "direccion") {
                $scope.TabDireccion = false;
            } else {
                $scope.TabDireccion = true;
            }
            if (dataModel == "discapacidad") {
                $scope.TabDiscapacidades = false;
            } else {
                $scope.TabDiscapacidades = true;
            }

            if (dataModel == "representante") {
                $scope.TabRepresentante = false;
            } else {
                $scope.TabRepresentante = true;
            }

            if (dataModel == "actividadlimitada") {
                $scope.TabActividadesLimitadas = false;
            } else {
                $scope.TabActividadesLimitadas = true;
            }
            if (dataModel == "atencion") {
                $scope.TabDatosMedicos = false;
            } else {
                $scope.TabDatosMedicos = true;
            }

            if (dataModel == "participacion") {
                $scope.TabParticipacionSocial = false;
            } else {
                $scope.TabParticipacionSocial = true;
            }
            if (dataModel == "situacion") {
                $scope.TabSituacionLaboral = false;
            } else {
                $scope.TabSituacionLaboral = true;
            }
            if (dataModel == "experiencia") {
                $scope.TabExperienciaLaboral = false;
            } else {
                $scope.TabExperienciaLaboral = true;
            }
            if (dataModel == "educativos") {
                $scope.TabEducativos = false;
            } else {
                $scope.TabEducativos = true;
            }
            if (dataModel == "capacitacion") {
                $scope.TabCapacitacionLaboral = false;
            } else {
                $scope.TabCapacitacionLaboral = true;
            }

            if (dataModel == "grupo") {
                $scope.TabGrupoFamiliar = false;
            } else {
                $scope.TabGrupoFamiliar = true;
            }

            if (dataModel == "documentos") {
                $scope.TabDocumentos = false;
            } else {
                $scope.TabDocumentos = true;
            }

        }

        // Si este evento proviene de un clic en "Previo" (no de un avance por guardado),
        // navegar directamente al tab indicado por dataModel, respetando tabs ocultos.
        if (!$scope.lastMovedForward) {
            // Mapa de nombres -> índice DOM
            var labelToIndex = {
                informacionbasica: 0,
                caracteristicas: 1,
                direccion: 2,
                representante: 3,
                documentos: 4,
                discapacidad: 5,
                actividadlimitada: 6,
                atencion: 7,
                situacion: 8,       // puede estar oculto si menor
                experiencia: 9,     // oculto
                educativos: 10,
                capacitacion: 11,   // oculto
                grupo: 12
            };

            var target = labelToIndex[dataModel];

            if (angular.isNumber(target)) {
                var newIndex = target;

                // Ajuste por tabs ocultos o no habilitados
                // Tab 9 (Experiencia Laboral) siempre oculto
                // Tab 11 (Capacitación Laboral) siempre oculto
                // Tab 8 (Situación Laboral) puede estar oculto si menor de 18
                if (newIndex === 9 || newIndex === 11) {
                    // Si el objetivo es un tab oculto, retroceder al anterior visible
                    newIndex = newIndex - 1;
                }
                if (newIndex === 8 && !$scope.activarTabSituacionLaboral) {
                    // Si Situación Laboral está oculta, ir a Atención Médica
                    newIndex = 7;
                }

                // Asegurar que no caiga en otro tab oculto tras el ajuste
                while (newIndex >= 0) {
                    if (newIndex === 9 || newIndex === 11) { newIndex--; continue; }
                    if (newIndex === 8 && !$scope.activarTabSituacionLaboral) { newIndex--; continue; }
                    break;
                }

                if (newIndex >= 0) {
                    $scope.tabSelectedIndex = newIndex;
                }
            } else if ($scope.tabSelectedIndex > 0) {
                // Fallback: retroceder una pestaña, saltando tabs ocultos
                var backIndex = $scope.tabSelectedIndex - 1;
                while (backIndex >= 0) {
                    if (backIndex === 9 || backIndex === 11) { backIndex--; continue; }
                    if (backIndex === 8 && !$scope.activarTabSituacionLaboral) { backIndex--; continue; }
                    break;
                }
                if (backIndex >= 0) { $scope.tabSelectedIndex = backIndex; }
            }
        }
        // Siempre reiniciar la bandera tras procesar el evento
        $scope.lastMovedForward = false;

    });

    // Esta configuración parece no estar en uso, pero la mantenemos por compatibilidad
    // El registro médico ahora usa myConfigRegistroMedico
    $scope.myConfigRegistroMedicoBackup = {
        placeholder: 'Registro Medico',
        maxItems: 1,
        onInitialize: function (selectize) {
            // receives the selectize object as an argument
        },
    };
    loginCrudService.getLoginUserName($auth.getToken()).then(function (response) {
        $rootScope.user = (response && response.data && response.data.user) ? response.data.user : null;
    }).catch(function () {
        $rootScope.user = null;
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
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.modelo.id = value.mensaje.id;


            if ($scope.modelo.calificada == "si") {
                console.log("voy por aca")
                $scope.activarTabDiscapacidades = true;
                $scope.activarTabActividadesLimitadas = true;
                $scope.activarTabDatosMedicos = true;
                $scope.activarTabParticipacionSocial = true;
                $scope.activarTabEducativos = true;
                $scope.activarTabGrupoFamiliar = true;
                $scope.activarTabCaracteristicas = true;

                if ($scope.modelo.edad < 18) {
                    $scope.activarTabSituacionLaboral = false;
                    $scope.activarTabExperienciaLaboral = false;
                } else {
                    $scope.activarTabSituacionLaboral = true;
                    $scope.activarTabExperienciaLaboral = true;
                }

                if ($scope.modelo.venezolano) {
                    $scope.activarTabDireccion = true;
                    $scope.activarTabCaracteristicas = true;
                }
                if ($scope.modelo.edad <= 18) {
                    $scope.activarTabRepresentante = true;
                    $scope.requiredCedula = true;
                } else {
                    /*if($scope.modelo.encamado=="si"){
                        $scope.activarTabRepresentante=true;
                    }else{
                        $scope.activarTabRepresentante=false;
                    }*/
                    $scope.activarTabRepresentante = true;

                    $scope.requiredCedula = true;
                }
            } else {
                console.log("aca no puede entrar imposuble")
                $scope.activarTabDireccion = true;
                $scope.activarTabDiscapacidades = false;
                $scope.activarTabActividadesLimitadas = false;
                //$scope.activarTabRepresentante=false;               
                $scope.activarTabDatosMedicos = false;
                $scope.activarTabParticipacionSocial = false;
                $scope.activarTabSituacionLaboral = false;
                $scope.activarTabGrupoFamiliar = false;
                $scope.activarTabEducativos = false;
                $scope.activarTabCapacitacionLaboral = false;
                $scope.activarTabExperienciaLaboral = false;
                $scope.activarTabCaracteristicas = true;

                $scope.requiredCedula = true;

            }
            //   $scope.activarTabEducativos=true;
            $scope.$emit('setValueTab', 1);
            $scope.$emit('setValueTabPrev', "caracteristicas");
            console.log("llegue hasta aca", $scope)
           // $scope.tabSelectedIndex = 1;
            /*if($scope.modelo.propietario=="representante"){
                $scope.activarTabRepresentante=true;
            }*/
            console.log("termine", $scope.tabSelectedIndex)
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
        // Preparar datos para enviar, extrayendo valores primitivos de objetos selectize
        var dataToSend = angular.copy($scope.modelo);
        
        // Extraer el value del objeto registromedico si es un objeto
        if (dataToSend.registromedico && angular.isObject(dataToSend.registromedico)) {
            dataToSend.registromedico = dataToSend.registromedico.value || dataToSend.registromedico.id || dataToSend.registromedico;
        }
        
        // Validar duplicado de cédula antes de guardar (crear/editar)
        var tipocedulaId = (dataToSend.tipocedula && angular.isObject(dataToSend.tipocedula))
            ? (dataToSend.tipocedula.id || dataToSend.tipocedula.value)
            : dataToSend.tipocedula;
        var cedulaValor = dataToSend.cedula;

        function guardarSinValidacion() {
            if ($scope.modelo.id == '') {
                $scope.habilitarBotonGuardar = true;
                personaCrudService.postDataInformacionBasica($auth.getToken(), dataToSend).then(function (response) {

                    var result = angular.fromJson(response.data);
                    SuccesSendData(result);
                    $rootScope.$broadcast('getInsertIdpersona', $scope.modelo.id);
                    $scope.habilitarBotonGuardar = false;

                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendData(error);
                });
            } else {
                $scope.habilitarBotonGuardar = true;
                personaCrudService.putDataInformacionBasica($auth.getToken(), dataToSend).then(function (response) {
                    $scope.habilitarBotonGuardar = false;
                    var result = angular.fromJson(response.data);
                    SuccesSendData(result);

                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSendData(error);
                });
            }
        }

        // Si no hay cédula/tipo aún, guardar normal (las reglas actuales ya manejan required)
        if (!cedulaValor || !tipocedulaId) {
            guardarSinValidacion();
            return;
        }

        $scope.habilitarBotonGuardar = true;
        personaCrudService.getPersonaByCedula(cedulaValor, tipocedulaId, $auth.getToken()).then(function (response) {
            var data = (response && response.data) ? response.data : [];
            var existe = Array.isArray(data) && data.length > 0;
            if (!existe) {
                $scope.validCedulaDubplicada = false;
                guardarSinValidacion();
                return;
            }

            // Si estamos editando, permitir si el único encontrado es el mismo id
            var mismoRegistro = false;
            if ($scope.modelo.id != '' && data.length === 1 && data[0] && data[0].id) {
                mismoRegistro = (parseInt(data[0].id, 10) === parseInt($scope.modelo.id, 10));
            }

            if (mismoRegistro) {
                $scope.validCedulaDubplicada = false;
                guardarSinValidacion();
                return;
            }

            $scope.validCedulaDubplicada = true;
            $scope.habilitarBotonGuardar = false;
            messageBoxComunService.showDialog(null, null, 'Ya existe un PCD registrado con esa cédula', null, 'alert');
        }).catch(function () {
            // Si falla el chequeo, no bloqueamos el guardado por UX, pero igual permitimos continuar
            $scope.validCedulaDubplicada = false;
            guardarSinValidacion();
        });
    }

    $scope.arrayTieneHijos = [{ id: "Si", valor: "Si" }, { id: "No", valor: "No" }];

    // ============================================
    // CONFIGURACIÓN DE CATÁLOGOS POR TAB
    // ============================================
    /**
     * Mapeo de catálogos que se deben cargar por cada tab
     * essential: Catálogos críticos que siempre se necesitan
     * optional: Catálogos que solo se cargan si son necesarios
     */
    var TAB_CATALOGS_CONFIG = {
        0: { // Información Básica
            essential: [
                { service: 'getTiposCedulas', scopeVar: 'arrayTiposCedulas', desc: 'Tipos de Cédulas' },
                { service: 'getSexos', scopeVar: 'arraySexos', desc: 'Sexos' },
                { service: 'getGeneros', scopeVar: 'arrayGeneros', desc: 'Géneros' },
                { service: 'getPais', scopeVar: 'arrayPais', desc: 'Países' },
                { service: 'getEstadosCiviles', scopeVar: 'arrayEstadosCiviles', desc: 'Estados Civiles' },
                { service: 'getRegistroMedicos', scopeVar: 'arrayRegistroMedicos', desc: 'Registro Médicos' }
            ],
            optional: [
                { service: 'getEtnias', scopeVar: 'arrayEtnias', desc: 'Etnias', condition: function() { return $scope.modelo.etnia; } },
                { service: 'getRolesAll', scopeVar: 'arrayRoles', desc: 'Roles', serviceObj: 'personaCrudService' },
                { service: 'getModuloPadre', scopeVar: 'arrayPadre', desc: 'Módulos Padre', serviceObj: 'personaCrudService' }
            ]
        },
        1: { // Características
            essential: [
                { service: 'getFenotipo', scopeVar: 'arrayFenotipo', desc: 'Fenotipos' },
                { service: 'getAlergia', scopeVar: 'arrayAlergia', desc: 'Alergias' }
            ],
            optional: []
        },
        2: { // Dirección
            essential: [
                { service: 'getTipoZona', scopeVar: 'arrayZona', desc: 'Tipos de Zona' },
                { service: 'getTipoVia', scopeVar: 'arrayVia', desc: 'Tipos de Vía' },
                { service: 'getCentroSalud', scopeVar: 'arrayCentroSalud', desc: 'Centros de Salud' },
                { service: 'getTipoTenencia', scopeVar: 'arrayTipoTenencia', desc: 'Tipos de Tenencia' },
                { service: 'getTipoVivienda', scopeVar: 'arrayTipoVivienda', desc: 'Tipos de Vivienda' },
                { service: 'getTipoProcedenciaAgua', scopeVar: 'arrayTipoProcedenciaAgua', desc: 'Procedencia de Agua' },
                { service: 'getTipoProcedenciaElectricidad', scopeVar: 'arrayTipoProcedenciaElectricidad', desc: 'Procedencia de Electricidad' },
                { service: 'getTipoResiduos', scopeVar: 'arrayTipoResiduos', desc: 'Tipos de Residuos' },
                { service: 'getTipoServicio', scopeVar: 'arrayTipoServicio', desc: 'Tipos de Servicio' }
            ],
            optional: []
        },
        5: { // Discapacidades
            essential: [
                { service: 'getTiposDiscapacidades', scopeVar: 'arrayDiscapacidades', desc: 'Tipos de Discapacidades', afterLoad: function() { if ($scope.getJgh) $scope.getJgh(); } },
                { service: 'getCausasDiscapacidad', scopeVar: 'arrayCausasDiscapacidad', desc: 'Causas de Discapacidad' },
                { service: 'getNivelDependencia', scopeVar: 'arrayNivelDependencia', desc: 'Niveles de Dependencia' },
                { service: 'getGradosDiscapacidades', scopeVar: 'arrayGradoDiscapacidad', desc: 'Grados de Discapacidad' }
            ],
            optional: []
        },
        6: { // Actividades Limitadas
            essential: [
                { service: 'getActividadesLimitadas', scopeVar: 'arrayActividadesLimitadas', desc: 'Actividades Limitadas' },
                { service: 'getTipoAyudaTecnica', scopeVar: 'arrayTipoAyudaTecnica', desc: 'Tipos de Ayuda Técnica' }
            ],
            optional: [
                { service: 'getAssistenciaAnimal', scopeVar: 'arrayAssistenciaAnimal', desc: 'Asistencia Animal', condition: function() { return catalogoService.getAssistenciaAnimal; } }
            ]
        },
        7: { // Atención Médica
            essential: [
                { service: 'getEnfermedades', scopeVar: 'arrayEnfermedades', desc: 'Enfermedades' },
                { service: 'getMedicamentos', scopeVar: 'arrayMedicamentos', desc: 'Medicamentos' },
                { service: 'getTerapias', scopeVar: 'arrayTerapias', desc: 'Terapias' },
                { service: 'getIntervencion', scopeVar: 'arrayIntervencion', desc: 'Intervenciones' },
                { service: 'getSupervicion', scopeVar: 'arraySupervicion', desc: 'Supervisiones' }
            ],
            optional: []
        },
        8: { // Participación Social / Situación Laboral
            essential: [
                { service: 'getTipoMision', scopeVar: 'arrayTipoMision', desc: 'Tipos de Misión' },
                { service: 'getConsejoComunal', scopeVar: 'arrayConsejoComunal', desc: 'Consejos Comunales' },
                { service: 'getBeneficios', scopeVar: 'arrayBeneficio', desc: 'Beneficios' },
                { service: 'getLaboralInactivo', scopeVar: 'arrayRazonInactividad', desc: 'Razones de Inactividad' },
                { service: 'getActividadesEconomicas', scopeVar: 'arrayActividadEconomica', desc: 'Actividades Económicas' },
                { service: 'getCargos', scopeVar: 'arrayCargos', desc: 'Cargos' },
                { service: 'getMotivoRetiro', scopeVar: 'arrayMotivoCulminacion', desc: 'Motivos de Retiro' }
            ],
            optional: []
        },
        10: { // Educativos
            essential: [
                { service: 'getGradoInstrucciones', scopeVar: 'arrayGradoInstruccion', desc: 'Grados de Instrucción' },
                { service: 'getDeporte', scopeVar: 'arrayDeportes', desc: 'Deportes' },
                { service: 'getActividadCultural', scopeVar: 'arrayActividadCultural', desc: 'Actividades Culturales' },
                { service: 'getCarrera', scopeVar: 'arrayCarrera', desc: 'Carreras' }
            ],
            optional: []
        },
        11: { // Capacitación Laboral
            essential: [
                { service: 'getTiposCompetencias', scopeVar: 'arrayCompetencias', desc: 'Competencias' },
                { service: 'getTiposCompetencias', scopeVar: 'arrayCompetenciasCertificados', desc: 'Competencias Certificados' },
                { service: 'getDominioRangos', scopeVar: 'arrayDominioRangos', desc: 'Rangos de Dominio' }
            ],
            optional: []
        }
    };

    /**
     * Carga un catálogo específico usando el servicio correspondiente
     * @param {Object} catalogConfig - Configuración del catálogo
     * @param {Boolean} isOptional - Si es opcional, verificar condición antes de cargar
     * @returns {Promise} - Promesa de la petición
     */
    function loadCatalog(catalogConfig, isOptional) {
        // Si es opcional y tiene condición, verificar antes de cargar
        if (isOptional && catalogConfig.condition && !catalogConfig.condition()) {
            return $q.resolve();
        }

        var service = catalogConfig.service;
        var scopeVar = catalogConfig.scopeVar;
        var description = catalogConfig.desc || 'Cargando catálogo...';

        // Determinar qué servicio usar (catalogoService o personaCrudService)
        // Si está especificado en la configuración, usar ese; si no, intentar detectarlo
        var serviceObj = catalogConfig.serviceObj === 'personaCrudService' 
            ? personaCrudService 
            : (catalogoService[service] ? catalogoService : personaCrudService);
        
        if (!serviceObj[service]) {
            console.warn('[Wizard] Servicio no encontrado:', service);
            return $q.resolve();
        }

        var promise = serviceObj[service]($auth.getToken()).then(function(response) {
            $scope[scopeVar] = response.data || response;
            // Ejecutar callback después de cargar si existe
            if (catalogConfig.afterLoad && typeof catalogConfig.afterLoad === 'function') {
                catalogConfig.afterLoad();
            }
        }).catch(function(err) {
            console.error('[Wizard] Error cargando catálogo', service, ':', err);
            $scope[scopeVar] = [];
        });

        return trackPromise(promise, description);
    }

    /**
     * Carga todos los catálogos necesarios para un tab específico
     * @param {Number} tabIndex - Índice del tab
     * @param {Boolean} forceReload - Forzar recarga aunque ya esté cargado
     */
    function loadCatalogsForTab(tabIndex, forceReload) {
        var config = TAB_CATALOGS_CONFIG[tabIndex];
        if (!config) {
            // Tab sin catálogos configurados
            return $q.resolve();
        }

        // Verificar si ya está cargado
        var loadFlag = 'tabLoad' + ['Cero', 'Uno', 'Dos', 'Tres', 'For', 'Cinco', 'Six', 'Siete', 'Ocho', 'Nueve', 'Ten', 'Once', 'Doce'][tabIndex];
        if (!forceReload && $scope[loadFlag]) {
            return $q.resolve(); // Ya cargado
        }

        // Cargar catálogos esenciales
        var essentialPromises = config.essential.map(function(catalog) {
            return loadCatalog(catalog, false);
        });

        // Cargar catálogos opcionales
        var optionalPromises = config.optional.map(function(catalog) {
            return loadCatalog(catalog, true);
        });

        // Retornar promesa que se resuelve cuando todos los esenciales terminen
        return $q.all(essentialPromises).then(function() {
            $scope[loadFlag] = true;
            // El registro médico se maneja automáticamente con el $watch en arrayRegistroMedicos
        });
    }

    /**
     * Función para cargar ubicaciones geográficas cuando se accede al tab de información básica
     * Basada en la lógica del archivo OLD que funcionaba correctamente
     */
    function loadLocationData() {
        if (!$scope.pendingLocationData || $scope.locationDataLoaded) {
            return;
        }
        
        $scope.locationDataLoaded = true;
        var data = $scope.pendingLocationData;
        var wasClear = $scope.clear;
        $scope.clear = false;
        
        var tracker = $scope.loadingTracker;
        var trackFn = tracker ? function(promise, desc) {
            tracker.startRequest(desc);
            return promise.finally(function() { tracker.endRequest(); });
        } : function(promise) { return promise; };

        if (!data.pais) {
            $scope.clear = wasClear;
            return;
        }

        // Cargar estados directamente con el ID del país (como funcionaba en el OLD)
        var estadoPromise = trackFn($scope.cargarEstados({ id: data.pais }), 'Cargando estados...');
        estadoPromise.then(function() {
            if (data.estado != null) {
                $scope.modelo.estado = { "id": data.estado };
                
                // Cargar municipios
                var municipioPromise = trackFn($scope.cargarMunicipios({ id: data.estado }), 'Cargando municipios...');
                municipioPromise.then(function() {
                    if (data.municipio != null) {
                        $scope.modelo.municipio = { "id": data.municipio };
                        
                        // Cargar parroquias
                        var parroquiaPromise = trackFn($scope.cargarParroquias({ "id": data.municipio }), 'Cargando parroquias...');
                        parroquiaPromise.then(function() {
                            if (data.parroquia != null) {
                                $scope.modelo.parroquia = { "id": data.parroquia };
                                
                                // Cargar sectores
                                var sectorPromise = trackFn($scope.cargarSectores({ "id": data.parroquia }), 'Cargando sectores...');
                                sectorPromise.then(function() {
                                    $scope.clear = wasClear;
                                    if (data.sector != null) {
                                        $scope.modelo.sector = { "id": data.sector };
                                    }
                                });
                            } else {
                                $scope.clear = wasClear;
                            }
                        });
                    } else {
                        $scope.clear = wasClear;
                    }
                });
            } else {
                $scope.clear = wasClear;
            }
        });
    }

    // Flag para rastrear si es la primera carga automática del tab 0
    var isInitialLoad = true;

    /**
     * Función principal que se ejecuta al cambiar de tab
     * @param {Number} index_tab - Índice del tab seleccionado
     */
    $scope.cambiarDatos = function(index_tab) {
        console.log('[Wizard] Cambiando a tab:', index_tab);
        
        // Para el tab 0 (Información Básica), SIEMPRE cargar catálogos esenciales y ubicaciones
        // ya que son necesarios para el formulario básico
        if (index_tab === 0) {
            // Evitar que las cargas automáticas limpien los selects ya llenados al regresar
            var previousClear = $scope.clear;
            $scope.clear = false;

            // Cargar catálogos esenciales del tab 0 (sexo, genero, registromedico, tiposcedulas, pais, estadosciviles)
            // Estos son necesarios desde el inicio del formulario
            var catalogPromise = loadCatalogsForTab(index_tab, false);
            
            // Después de cargar los catálogos, cargar ubicaciones geográficas
            catalogPromise.then(function() {
                // Si hay datos pendientes (modo edición), cargar ubicaciones completas
                if ($scope.pendingLocationData) {
                    $timeout(function() {
                        loadLocationData();
                    }, 100);
                } else if ($scope.modelo.pais && $scope.modelo.pais.id) {
                    // Si no hay datos pendientes pero hay un país seleccionado (por defecto Venezuela id: 1),
                    // cargar automáticamente los estados para ese país
                    $timeout(function() {
                        if ($scope.arrayPais && $scope.arrayPais.length > 0) {
                            // Buscar el país completo en el array para tener el objeto completo con id y valor
                            var paisCompleto = null;
                            for (var i = 0; i < $scope.arrayPais.length; i++) {
                                if ($scope.arrayPais[i].id == $scope.modelo.pais.id) {
                                    paisCompleto = $scope.arrayPais[i];
                                    break;
                                }
                            }
                            if (paisCompleto) {
                                $scope.cargarEstados(paisCompleto);
                            } else {
                                // Si no se encuentra, usar el objeto del modelo directamente
                                $scope.cargarEstados($scope.modelo.pais);
                            }
                        }
                    }, 100);
                }
            });
            // Restaurar el flag clear después de la carga
            $timeout(function() { $scope.clear = previousClear; }, 200);
            
            // Marcar que ya no es la carga inicial
            isInitialLoad = false;
        } else {
            // Para otros tabs, solo cargar si no es la primera carga automática
            // Esto evita cargar datos innecesarios al inicio
            if (isInitialLoad && index_tab !== 0) {
                // Si es la primera carga y no es el tab 0, no cargar nada aún
                return;
            }
            
            // Marcar que ya no es la carga inicial
            isInitialLoad = false;
            
            // Cargar catálogos para este tab
            loadCatalogsForTab(index_tab, false);
        }
        
        // Disparar evento para que los controladores hijos carguen sus datos
        $rootScope.$broadcast('loadTabData', index_tab);
        
        // Mantener compatibilidad con código existente para tabs sin configuración
        if (index_tab == 3 && !$scope.tabLoadTres) {
            $scope.tabLoadTres = true;
        }
        if (index_tab == 4 && !$scope.tabLoadFor) {
            $scope.tabLoadFor = true;
        }
        if (index_tab == 9 && !$scope.tabLoadNueve) {
            $scope.tabLoadNueve = true;
        }
        if (index_tab == 12 && !$scope.tabLoadDoce) {
            $scope.tabLoadDoce = true;
        }
    };
    
    $scope.cargarEstados = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        
        // Mostrar overlay de carga cuando el usuario selecciona manualmente
        if ($scope.clear) {
            $scope.loadingEstados = true;
            $scope.modelo.estado = undefined;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;
            $scope.arrayMunicipios = [];
            $scope.arrayParroquias = [];
            $scope.arraySectores = [];
        }
        
        if (id.valor == "Venezuela" || (id.id && $scope.arrayPais)) {
            // Si no tiene valor, buscar en el array de países
            if (!id.valor && $scope.arrayPais) {
                for (var i = 0; i < $scope.arrayPais.length; i++) {
                    if ($scope.arrayPais[i].id == id.id) {
                        if ($scope.arrayPais[i].valor == "Venezuela") {
                            $scope.validarDireccionNacimiento = true;
                        } else {
                            $scope.validarDireccionNacimiento = false;
                        }
                        break;
                    }
                }
            } else {
                $scope.validarDireccionNacimiento = true;
            }
        } else {
            $scope.validarDireccionNacimiento = false;
        }
        
        personaCrudService.cargarEstados(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayMunicipios = [];
                $scope.arrayParroquias = [];
                $scope.arraySectores = [];
                $scope.arrayEstados = data;
                deferred.resolve(data);
            } else {
                $scope.arrayEstados = [];
                deferred.resolve([]);
            }
        }).catch(function (err) {
            $scope.arrayEstados = [];
            $scope.modelo.estado = undefined;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;
            deferred.resolve([]);
        }).finally(function() {
            $scope.loadingEstados = false;
        });
        
        return deferred.promise;
    };

    $scope.cargarMunicipios = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        
        // Mostrar overlay de carga cuando el usuario selecciona manualmente
        if ($scope.clear) {
            $scope.loadingMunicipios = true;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;
            $scope.arrayParroquias = [];
            $scope.arraySectores = [];
        }
        
        personaCrudService.cargarMunicipios(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayMunicipios = data;
                $scope.arrayParroquias = [];
                $scope.arraySectores = [];
                deferred.resolve(data);
            } else {
                $scope.arrayMunicipios = [];
                deferred.resolve([]);
            }
        }).catch(function (err) {
            $scope.arrayMunicipios = [];
            deferred.resolve([]);
        }).finally(function() {
            $scope.loadingMunicipios = false;
        });
        
        return deferred.promise;
    };

    $scope.cargarParroquias = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        
        // Mostrar overlay de carga cuando el usuario selecciona manualmente
        if ($scope.clear) {
            $scope.loadingParroquias = true;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;
            $scope.arraySectores = [];
        }
        
        personaCrudService.cargarParroquias(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arrayParroquias = data;
                $scope.arraySectores = [];
                deferred.resolve(data);
            } else {
                $scope.arrayParroquias = [];
                deferred.resolve([]);
            }
        }).catch(function (err) {
            $scope.arrayParroquias = [];
            deferred.resolve([]);
        }).finally(function() {
            $scope.loadingParroquias = false;
        });

        return deferred.promise;
    };

    $scope.cargarSectores = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        
        // Mostrar overlay de carga cuando el usuario selecciona manualmente
        if ($scope.clear) {
            $scope.loadingSectores = true;
            $scope.modelo.sector = undefined;
        }
        
        personaCrudService.cargarSectores(id.id, catalogoService, $auth.getToken()).then(function (data) {
            if (!data.error) {
                $scope.arraySectores = data;
                deferred.resolve(data);
            } else {
                $scope.arraySectores = [];
                deferred.resolve([]);
            }
        }).catch(function (err) {
            $scope.arraySectores = [];
            deferred.resolve([]);
        }).finally(function() {
            $scope.loadingSectores = false;
        });

        return deferred.promise;
    };

    $scope.personaCalificada = function () {
        if ($scope.modelo.id) {
            if ($scope.modelo.calificada == "no") {
                $scope.activar_tab(false);
            } else {

                personaCrudService.verSiNoesCalificado($scope.modelo.id, $auth.getToken()).then(function (data) {
                    if (!data.error) {
                        $scope.verSiNocalifica = data.data[0].calificada;
                        deferred.resolve(data);
                    }
                });
                $scope.activar_tab(true);
            }
        }
    }

    $scope.calcularEdad = function (fechanacimiento) {
        fechanacimiento = new Date($filter('date')(fechanacimiento, 'yyyy-M-dd'));
        var result = $filter('edadFiltro')(fechanacimiento);
        $scope.modelo.edad = result.num;
        $scope.labeledad = result.descripcion;
        if ($scope.modelo.id != '') {
            if ($scope.modelo.edad <= 18) {
                $scope.activarTabRepresentante = true;
                $scope.activarTabSituacionLaboral = false;
                $scope.activarTabExperienciaLaboral = false;
                $scope.activarTabCapacitacionLaboral = false;
                $scope.requiredCedula = true;
                $scope.esMayor = false;
                $rootScope.$broadcast('setMenorDeEdad', true);
            } else {
                $scope.esMayor = true;
                if ($scope.modelo.encamado == "si") {
                    $scope.activarTabRepresentante = true;
                } else {
                    $scope.activarTabRepresentante = false;
                }
                $scope.activarTabSituacionLaboral = true;
                $scope.activarTabExperienciaLaboral = true;
                $scope.activarTabCapacitacionLaboral = true;
                $scope.requiredCedula = true;
                $rootScope.$broadcast('setMenorDeEdad', false);
            }
        } else {
            if ($scope.modelo.edad <= 18) {
                $scope.requiredCedula = true;
                $scope.esMayor = false;
                $rootScope.$broadcast('setMenorDeEdad', true);
            } else {
                $scope.esMayor = true;
                $scope.requiredCedula = true;
                $rootScope.$broadcast('setMenorDeEdad', false);

            }

        }
        if (fechanacimiento.getTime() > Date.now()) {
            $scope.fechaNacimientoMayor = true;
        } else {
            $scope.fechaNacimientoMayor = false;
        }

    };

    $scope.ClasificarTipoRegistro = function (tipo) {
        /* if(tipo=='representante'){
             if($scope.modelo.id!=''){
                 $scope.activarTabRepresentante=true;            
             }
         }else{
             $scope.activarTabRepresentante=false;            
         }*/
    }

    $scope.verificarSiexisteConValidacion = function ($cedula, $tipocedula) {
            // Validar que la cédula tenga al menos 3 caracteres
            if ($cedula != undefined && $cedula.toString().length >= 3) {
                var tipocedulaId = ($tipocedula && angular.isObject($tipocedula))
                    ? ($tipocedula.id || $tipocedula.value)
                    : $tipocedula;
                $scope.verificarSiexiste($cedula, tipocedulaId);
            } else {
                // Limpiar el estado de validación si no cumple con la longitud mínima
                $scope.validCedulaDubplicada = false;
            }
        }

    $scope.getJgh = function ($cedula) {
        if ($cedula != undefined) {
            personaCrudService.getJgh($cedula, $auth.getToken()).then(function (response) {
                console.log(response, response.data)
                
                // Asegurar que el mensaje sea siempre un string, sin "[object Object]"
                var payload = (response && response.data) ? response.data : response;
                var lista = Array.isArray(payload) ? payload : (payload && Array.isArray(payload.data) ? payload.data : null);
                var item = (lista && lista.length) ? lista[0] : null;
                var mensaje = null;
                if (item && item.mensaje) {
                    mensaje = (typeof item.mensaje === 'string') ? item.mensaje : (item.mensaje.msg || null);
                }
                if (!mensaje && payload && payload.mensaje) {
                    mensaje = (typeof payload.mensaje === 'string') ? payload.mensaje : (payload.mensaje.msg || null);
                }
                if (!mensaje) {
                    mensaje = 'Calificación no Realizada';
                }

                messageBoxComunService.showDialog(null, null, mensaje, null, 'alert');

                $scope.$emit('existeJgh', "si");
                $rootScope.$broadcast('existeJgh', "si");

                //$scope.mensajeJgh= response.data;
                $scope.existeJgh = false;
            }).catch(function (err) {
                messageBoxComunService.showDialog(null, null, "Calificación no Realizada", null, 'alert');
                $scope.modelo.calificacionjgh = "";
                //  $scope.mensajeJgh= err.data;
                $scope.existeJgh = false;
            });
        }

    }

    $scope.getJghConValidacion = function ($cedula) {
        // Validar que la cédula tenga al menos 3 caracteres
        if ($cedula != undefined && $cedula.toString().length >= 3) {
            $scope.getJgh($cedula);
        }
    }
    $scope.verificarSiexiste = function ($cedula, $tipocedula) {
        if ($cedula != undefined) {
            personaCrudService.getPersonaByCedula($cedula, $tipocedula, $auth.getToken()).then(function (response) {
                var data = (response && response.data) ? response.data : [];
                var existe = Array.isArray(data) && data.length > 0;

                if (!existe) {
                    $scope.validCedulaDubplicada = false;
                    return;
                }

                // Si estamos editando, permitir si el único encontrado es el mismo id
                if ($scope.modelo && $scope.modelo.id != '' && data.length === 1 && data[0] && data[0].id) {
                    var mismoRegistro = (parseInt(data[0].id, 10) === parseInt($scope.modelo.id, 10));
                    $scope.validCedulaDubplicada = !mismoRegistro;
                    return;
                }

                $scope.validCedulaDubplicada = true;
            }).catch(function (err) {
                // En error de consulta, no bloquear por duplicado (pero tampoco afirmar que es única)
                $scope.validCedulaDubplicada = false;
            });
        }

    }

    // Validación automática (debounce) al escribir cédula/tipo cédula
    var _cedulaCheckDebounce = null;
    $scope.$watchGroup(['modelo.cedula', 'modelo.tipocedula'], function () {
        if (_cedulaCheckDebounce) {
            $timeout.cancel(_cedulaCheckDebounce);
        }
        _cedulaCheckDebounce = $timeout(function () {
            if (!($scope.modelo && $scope.modelo.cedula && $scope.modelo.tipocedula)) {
                $scope.validCedulaDubplicada = false;
                return;
            }
            $scope.verificarSiexisteConValidacion($scope.modelo.cedula, $scope.modelo.tipocedula);
        }, 400);
    });

    $scope.clasificarTipoCedula = function (obj) {
        
        if (obj.TipoCedulaValor != 'Pasaporte Extranjero') {
            $scope.modelo.pais = { id: obj.Pais };
            $scope.cargarEstados({ id: obj.EstadoNacimiento });
            $scope.modelo.venezolano = true;
            if ($scope.modelo.id != '') {
                $scope.activarTabDireccion = true;
            }
            $scope.validarDireccionNacimiento = true;
            // $rootScope.$broadcast('activarTabDireccion', {data:true});
        } else {
            // $rootScope.$broadcast('activarTabDireccion', {data:false});
            $scope.modelo.venezolano = false;
            $scope.activarTabDireccion = true;
            $scope.validarDireccionNacimiento = false;
        }
    }

    $scope.setModelo();


    $scope.activar_tab = function ($valor) {
        $scope.activarTabRepresentante = $valor;
        $scope.activarTabDiscapacidades = $valor;
        $scope.activarTabActividadesLimitadas = $valor;
        $scope.activarTabDatosMedicos = $valor;
        $scope.activarTabParticipacionSocial = $valor;
        $scope.activarTabSituacionLaboral = $valor;
        $scope.activarTabEducativos = $valor;
        $scope.activarTabGrupoFamiliar = $valor;
        $scope.activarTabExperienciaLaboral = $valor;
        $scope.activarTabCapacitacionLaboral = $valor;
        $scope.activarTabCaracteristicas = $valor;
    }

    if (angular.isDefined($routeParams.cName)) {
        $scope.visibleDatosLaborales = true;

    };

    

    if (angular.isDefined($routeParams.id)) {
        var id = $routeParams.id;
        $scope.modelo.id = id;
        //broadCastComunService.emitMsg('somemsg1',id);
        angular.element(function () {
            var dataPromise = personaCrudService.getDataInformacionBasicaById($auth.getToken(), id);
            trackPromise(dataPromise, 'Cargando información básica...');
            
            dataPromise.then(function (response) {
                angular.forEach(response.data, function (obj) {
                    // Debug: Verificar valores de atención médica que vienen del backend
                    console.log('[DEBUG getDataInformacionBasicaById] Valores de atención médica del backend:', {
                        presenta_enfermedad: obj.presenta_enfermedad,
                        presentaEnfermedad: obj.presentaEnfermedad,
                        asiste_terapia: obj.asiste_terapia,
                        asisteTerapia: obj.asisteTerapia,
                        esta_medicado: obj.esta_medicado,
                        estaMedicado: obj.estaMedicado,
                        necesita_terapia: obj.necesita_terapia,
                        necesitaTerapia: obj.necesitaTerapia
                    });
                    $scope.modelo.propietario = obj.TipoRegistro;
                    $scope.modelo.cedula = parseInt(obj.Cedula);
                    $scope.modelo.tipocedula = { "id": obj.TipoCedula };
                    $scope.modelo.nombres = obj.Nombres;
                    $scope.modelo.apellidos = obj.Apellidos;
                    
                    $scope.modelo.fechanacimiento = null;
                    if (obj.FechaNacimiento && typeof obj.FechaNacimiento === 'string') {
                        try {
                            var fecha = obj.FechaNacimiento.split("/");
                            if (fecha.length === 3) {
                                var dt1 = new Date(fecha[2], fecha[0] - 1, fecha[1]);
                                if (!isNaN(dt1.getTime())) {
                                    $scope.modelo.fechanacimiento = dt1;
                                } else {
                                    console.warn('Fecha de nacimiento inválida:', obj.FechaNacimiento);
                                }
                            } else {
                                console.warn('Formato de fecha inválido:', obj.FechaNacimiento);
                            }
                        } catch (error) {
                            console.warn('Error al procesar la fecha de nacimiento:', error);
                        }
                    }
                    
                    $scope.modelo.pais = { "id": obj.Pais };
                    // Guardar los IDs de ubicación para cargarlos cuando se acceda al tab de información básica
                    // Esto evita cargar estados/municipios/parroquias/sectores automáticamente
                    $scope.pendingLocationData = {
                        pais: obj.Pais,
                        estado: obj.EstadoNacimiento,
                        municipio: obj.MunicipioNacimiento,
                        parroquia: obj.ParroquiaNacimiento,
                        sector: obj.SectorNacimiento
                    };
                    // Resetear el flag para que se carguen las ubicaciones cuando se acceda al tab 0
                    $scope.locationDataLoaded = false;
                    // Las ubicaciones geográficas se cargarán cuando se acceda al tab de información básica (tab 0)
                    $scope.clasificarTipoCedula(obj);
                    $scope.modelo.estadocivil = { "id": obj.EstadoCivil };
                    $scope.modelo.telefonolocal = obj.TelefonoLocal;
                    $scope.modelo.telefonocelular = obj.TelefonoCelular;
                    $scope.modelo.email = obj.Email;
                    $scope.modelo.tienehijos = { "id": obj.tienehijos };
                    $scope.modelo.etnia = (!!parseInt(obj.Etnia) ? true : false);
                    $scope.modelo.cualetnia = { "id": obj.cualEtnia };
                    $scope.calcularEdad($scope.modelo.fechanacimiento);
                    $scope.modelo.paisdireccion = obj.PaisDireccion;
                    $scope.modelo.estadodireccion = obj.EstadoDireccion;
                    $scope.modelo.municipiodireccion = obj.MunicipioDireccion;
                    $scope.modelo.parroquiadireccion = obj.ParroquiaDireccion;
                    $scope.modelo.sectordireccion = obj.SectorDireccion;
                    $scope.modelo.avcalle = obj.avOCalle;
                    $scope.modelo.edifcasa = obj.edifOCasa;
                    $scope.modelo.accesibilidad = obj.tieneAccesibilidad;
                    $scope.modelo.cedularepresentante = obj.cedulaRepresentante;
                    $scope.modelo.nombresrepresentante = obj.nombresRepresentante;
                    $scope.modelo.apellidosrepresentantes = obj.apellidosRepresentante;
                    $scope.modelo.nropartida = obj.partidaNacimientoRepresentado;
                    $scope.modelo.nrofolio = parseInt(obj.folioPartidaNacimientoRepresentado);
                    $scope.modelo.telefonolocalrepresentante = obj.telefonorepresentante;
                    $scope.modelo.emailrepresentante = obj.emailrepresentante;
                    $scope.modelo.direccionrepresentante = obj.direccionrepresentante;
                    $scope.modelo.representante = (!!parseInt(obj.representante) ? true : false);
                    $scope.modelo.cuidador = (!!parseInt(obj.cuidador) ? true : false);
                    $scope.modelo.tutor = (!!parseInt(obj.tutor) ? true : false);
                    // Convertir a boolean para que ng-if funcione correctamente
                    $scope.modelo.necesitaayuda = (!!parseInt(obj.utilizaAyudaTecnica) ? true : false);
                    $scope.modelo.requieredonaciontecnica = (!!parseInt(obj.requiereAyudaTecnica) ? true : false);
                    // Convertir necesitaTerapia a entero para asegurar consistencia
                    // El backend devuelve snake_case, pero también verificar camelCase por compatibilidad
                    $scope.modelo.necesitaTerapia = parseInt(obj.necesita_terapia || obj.necesitaTerapia) || 0;
                    $scope.modelo.observacionCalifica = obj.observacionNoCalifica;
                    $scope.modelo.fechacreacion = obj.fechacreacion;
                    $scope.modelo.usuariocreacion = obj.createdBy;
                    $scope.modelo.fechamodificacion = obj.fechamodificacion;
                    $scope.modelo.usuariomodificacion = obj.updatedBy;
                    if ($scope.modelo.observacionCalifica) {
                        $scope.verSiNocalifica = "no";
                        // console.log("Aquiiiiiiiiiii");         
                    }
                    //  $scope.modelo.ayudatecnica={"id":obj.tiposAyudaTecnicaId};
                    // Convertir valores a enteros para asegurar consistencia
                    // El backend devuelve snake_case, pero también verificar camelCase por compatibilidad
                    $scope.modelo.presentaenfermedad = parseInt(obj.presenta_enfermedad || obj.presentaEnfermedad) || 0;
                    $scope.modelo.asisteterapia = parseInt(obj.asiste_terapia || obj.asisteTerapia) || 0;
                    $scope.modelo.medicado = parseInt(obj.esta_medicado || obj.estaMedicado) || 0;
                    $scope.modelo.existeconsejocumunal = obj.existeConsejoComunal;
                    // $scope.modelo.cualconsejocomunalparcitipa={"id":obj.consejoComunalparticipaId};
                    $scope.modelo.cualconsejocomunalparcitipa = obj.consejoComunalparticipaId;

                    // $scope.modelo.cualconsejoexiste={"id":obj.consejoComunalId};
                    $scope.modelo.cualconsejoexiste = obj.consejoComunalId;

                    $scope.modelo.participacomunal = obj.participaConsejoComunal;
                    $scope.modelo.comitecomunitario = obj.participaComiteComunitario;
                    $scope.modelo.cualcomitecomunitario = { "id": obj.cualComiteComunitarioparticipaId };
                    $scope.modelo.existecomuna = obj.existeComuna;
                    $scope.modelo.cualcomunaexiste = { "id": obj.cualComunaExiste };
                    $scope.modelo.participacomuna = obj.participaComuna;
                    $scope.modelo.cualcomunaparticipa = { "id": obj.cualComunaParticipa };
                    $scope.modelo.integranteproyecto = obj.integranteProcesoSocioProductivo;
                    $scope.modelo.cualproyectosocioproductivo = obj.cualProcesoSocioProductivoIntegrante;
                    $scope.modelo.cualproyectosocioparticipar = obj.cualProcesoSocioProductivoGustaria;
                    $scope.modelo.participarproyecto = obj.gustariaProcesoSocioProductivo;
                    // $scope.modelo.misiones:'',
                    $scope.modelo.beneficiariomision = obj.beneficiarioMision;
                    $scope.modelo.inscritoseguro = obj.inscritoSeguroSocial;
                    $scope.modelo.nuevourbanismo = obj.perteneceNuevoUrbanismo;
                    $scope.modelo.cualurbanismo = obj.cualUrbanismo;
                    $scope.modelo.refugio = obj.perteneceRefugio;
                    $scope.modelo.cualrefugio = obj.cualRefugio;
                    $scope.modelo.sexo = { "id": obj.sexoId };
                    $scope.modelo.genero = { "id": obj.generoId };
                    $scope.modelo.carnetpatria = obj.carnetPatria;
                    $scope.modelo.serial = obj.serial;
                    $scope.modelo.calificada = obj.calificada;
                    // Sincronizar el tab educativo según el valor de calificada
                    if (obj.calificada === "si") {
                        $scope.activarTabEducativos = true;
                    } else {
                        $scope.activarTabEducativos = false;
                    }
                    $scope.modelo.condicioncalle = obj.condicionCalle;
                    $scope.modelo.bonojose = obj.bonoJose;
                    $scope.modelo.viveEn = obj.viveEn;
                    $scope.modelo.embarazada = obj.embarazada;
                    $scope.modelo.semanasgestacion = obj.semanasGestacion;
                    $scope.modelo.encamado = obj.encamado;
                    $scope.modelo.privada = obj.privada;
                    $scope.modelo.albergues = obj.albergues;
                    $scope.modelo.crp = obj.crp;
                    $scope.modelo.adulto_mayor = obj.adulto_mayor;
                    $scope.modelo.miliciano = obj.miliciano;
                    $scope.modelo.dondeRecibeTerapia = obj.dondeTerapia;
                    $scope.modelo.dondeTerapia = obj.dondeTerapia; // También guardar como dondeTerapia para compatibilidad
                    $scope.modelo.jornada = $cookieStore.get('idJornada');
                    $scope.modelo.colorojos = obj.colorojos;
                    $scope.modelo.colorcabello = obj.colorcabello;
                    $scope.modelo.tipocabello = obj.tipocabello;
                    $scope.modelo.peso = parseFloat(obj.peso);
                    $scope.modelo.estatura = parseFloat(obj.estatura);
                    $scope.modelo.tiposangre = { "id": obj.tipoSangre };
                    $scope.modelo.fenotipo = { "id": obj.fenotipoId };
                    $scope.modelo.tipozona = { "id": obj.tipozona };
                    $scope.modelo.tenencia = { "id": obj.tipotenencia };
                    $scope.modelo.tipovivienda = { "id": obj.tipovivienda };
                    $scope.modelo.condicionderiesgo = { "id": obj.condicionriesgo };
                    $scope.modelo.inspeccion = obj.inspeccion;
                    $scope.modelo.iccd = obj.iccd;
                    $scope.modelo.asic = obj.asic;
                    // Cargar registromedico - ahora usa md-select con trackBy: '$value.id'
                    console.log('[DEBUG Tab 0] Registro médico del backend:', obj.registromedico);
                    if (obj.registromedico) {
                        // Guardar el ID para usarlo cuando el array esté disponible
                        $scope._registroMedicoIdPendiente = obj.registromedico;
                        // Si el array ya está cargado, buscar y asignar el objeto completo
                        if ($scope.arrayRegistroMedicos && $scope.arrayRegistroMedicos.length > 0) {
                            var medicoEncontrado = $scope.arrayRegistroMedicos.find(function(m) {
                                return m.id == obj.registromedico;
                            });
                            if (medicoEncontrado) {
                                $scope.modelo.registromedico = medicoEncontrado;
                                $scope._registroMedicoIdPendiente = null;
                            }
                        }
                    }
                    // Convertir a enteros para asegurar consistencia (0 o 1)
                    $scope.modelo.requiereIntervencion = parseInt(obj.requiere_intervencion || obj.requiereIntervencion) || 0;
                    $scope.modelo.tipoIntervencionId = obj.tipoIntervencion;
                    $scope.modelo.intervencionQueRequiere = obj.tipoIntervencion ? { "id": obj.tipoIntervencion } : null;
                    $scope.modelo.requiereSupervicion = parseInt(obj.requiere_supervicion || obj.requiereSupervicion) || 0;
                    $scope.modelo.tipoSupervicionId = obj.tipoSupervicion;
                    $scope.modelo.supervicionQueRequiere = obj.tipoSupervicion ? { "id": obj.tipoSupervicion } : null;
                    $scope.modelo.motivocalifica = obj.motivocalifica;
                    $scope.modelo.observacion = obj.observacion;
                    if (obj.calificada == "no") {
                        $scope.activar_tab(false);
                        $scope.requiredCedula = true;
                    } else {
                        if ($scope.modelo.edad <= 18) {
                            $scope.activarTabRepresentante = true;
                            $scope.requiredCedula = true;
                            $scope.esMayor = false;
                        } else {
                            if ($scope.modelo.encamado == "si") {
                                $scope.activarTabRepresentante = true;
                            } else {
                                $scope.activarTabRepresentante = false;
                            }
                            $scope.requiredCedula = true;
                            $scope.esMayor = true;
                        }
                    }
                    var roles = ($rootScope.user && $rootScope.user.roles) ? $rootScope.user.roles : [];
                    $scope.prueba = $filter('filter')(roles, "ROLE_ADMIN");
                        console.log("$scope.prueba", $scope, $scope.prueba, $rootScope.user)
                    if ($scope.prueba.length > 0) {
                        $scope.enabledPersonaCalificada = false;
                    } else {
                        $scope.enabledPersonaCalificada = true;
                    }
                    $rootScope.$broadcast('setIdpersona', $scope.modelo);
                    $rootScope.$broadcast('setIdRepresentante', $scope.modelo);
                    $rootScope.$broadcast('setAtencionMedica', $scope.modelo);
                    $rootScope.$broadcast('setParticipacionSocial', $scope.modelo);
                    $rootScope.$broadcast('setActividades', $scope.modelo);

                    // Cargar los selectores del Tab 0 (ubicación) inmediatamente después de cargar los datos
                    // Primero cargar catálogos esenciales, luego las ubicaciones geográficas
                    $timeout(function() {
                        console.log('[DEBUG] Iniciando carga de catálogos y ubicaciones para edición');
                        console.log('[DEBUG] pendingLocationData:', $scope.pendingLocationData);
                        console.log('[DEBUG] locationDataLoaded:', $scope.locationDataLoaded);
                        
                        // Resetear flags para forzar recarga
                        $scope.tabLoadCero = false;
                        $scope.locationDataLoaded = false;
                        
                        // Cargar catálogos esenciales primero
                        var catalogPromise = loadCatalogsForTab(0, true); // forzar recarga
                        catalogPromise.then(function() {
                            console.log('[DEBUG] Catálogos cargados, ahora cargar ubicaciones');
                            console.log('[DEBUG] arrayPais:', $scope.arrayPais ? $scope.arrayPais.length : 'undefined');
                            
                            // Ahora cargar las ubicaciones geográficas
                            if ($scope.pendingLocationData && !$scope.locationDataLoaded) {
                                loadLocationData();
                            }
                        });
                    }, 300);

                });
            });

        });
    } else {
        $scope.activarTabDireccion = false;
        $scope.activar_tab(false);
        $scope.loadingTracker.reset();
    }

}]).controller('personaIndexCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$timeout', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $timeout) {


    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    console.log("Aca");
    loginCrudService.getLoginUserName($auth.getToken()).then(function (response) {
        $rootScope.user = (response && response.data && response.data.user) ? response.data.user : null;
    }).catch(function () {
        $rootScope.user = null;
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
                if ($scope.search) {
                    // Mantener búsqueda durante el cambio de página
                    $scope.fetchSearch(newPage, pageSize);
                } else {
                    $scope.getPersonasPaginate(newPage, pageSize);
                }
            })
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    // Debounce de búsqueda (ms)
    $scope.searchDebounceMs = 3000;
    var searchDebouncePromise = null;

    $scope.fetchSearch = function(page, pageSize){
        $scope.showOverlay = true;
        personaCrudService.getPersonasBySearch($auth.getToken(), $scope.search, page, pageSize).then(function(response){
            var payload = response.data || {};
            $scope.grid.data = payload.data || payload || [];
            $scope.grid.totalItems = payload.total || ($scope.grid.data ? $scope.grid.data.length : 0);
            $scope.showOverlay = false;
        }).catch(function(){ $scope.showOverlay = false; });
    };

    $scope.select = function (reset) {
        if ($scope.search) {
            var currentPage = ($scope.gridOptions1 && $scope.gridOptions1.pagination) ? $scope.gridOptions1.pagination.getPage() : 1;
            var page = reset ? 1 : currentPage;
            var pageSize = $scope.grid.paginationPageSize;
            $scope.fetchSearch(page, pageSize);
        } else {
            $scope.getPersonasPaginate(1, $scope.grid.paginationPageSize);
        }
    };

    $scope.onSearchInputChange = function(){
        if (searchDebouncePromise) { $timeout.cancel(searchDebouncePromise); }
        searchDebouncePromise = $timeout(function(){
            $scope.select(true);
        }, $scope.searchDebounceMs);
    };

    $scope.onEnterSearch = function(){
        if (searchDebouncePromise) { $timeout.cancel(searchDebouncePromise); searchDebouncePromise = null; }
        $scope.select(true);
    };



    /* $scope.getDataGrid = function () {
        personaCrudService.getPersonas($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data;
        });
    }

    $scope.getDataGrid(); */

    $scope.getPersonasPaginate = function (newPage, pageSize) {
        $scope.showOverlay = true;
        personaCrudService.getPersonasPaginate(newPage, pageSize).then(function (response) {
            var payload = response.data || {};
            $scope.grid.data = payload.data || payload || [];
            $scope.grid.totalItems = payload.total || ($scope.grid.data ? $scope.grid.data.length : 0);
            $scope.showOverlay = false;
        });
    }

    $scope.getPersonasPaginate(1, $scope.grid.paginationPageSize);

    // Limpiar timers al destruir el scope
    $scope.$on('$destroy', function(){
        if (searchDebouncePromise) { $timeout.cancel(searchDebouncePromise); searchDebouncePromise = null; }
    });

    $scope.editarItem = function () {
        if ($scope.selectedItem) {
            $location.path("/persona/discapacidad/registrar" + $scope.selectedItem.Id);
        }
    }

    $scope.editarItemLaboral = function () {
        if ($scope.selectedItem) {
            $location.path("/persona/discapacidad/registrar/" + $scope.selectedItem.Id + "/formacion/" + $scope.selectedItem.Id);
        }
    }


    $scope.removeItem = function () {
        if ($scope.selectedItem) {
            messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
                if (result.result) {
                    personaCrudService.deletePersona($scope.selectedItem.Id, $auth.getToken()).then(function (response) {
                        var result = angular.fromJson(response.data);
                        angular.forEach(result, function (value) {
                            var index = $scope.grid.data.indexOf($scope.selectedItem);
                            $scope.grid.data.splice(index, 1);
                            $scope.selectedItem = "";
                            $scope.activarBotonEliminar = false;
                            $scope.activarBotonEditar = false;
                            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                        });
                    }, function (data) {
                        var error = angular.fromJson(data.data);
                        angular.forEach(error, function (value, key) {
                            var msg = value.mensaje ? value.mensaje.msg : value;
                            messageBoxComunService.showDialog(null, null, msg, null, 'alert');
                        });
                    });
                }
            });
        }
    };
    $scope.create = function () {
        $location.path("/persona/discapacidad/registrar");
    }

}]).filter('edadFiltro', function () {
    function calculateAge(birthday) {
        var ageDifMs = Date.now() - birthday.getTime();
        var ageDate = new Date(ageDifMs);
        return Math.abs(ageDate.getUTCFullYear() - 1970);
    }
    function monthDiff(d1, d2) {
        if (d1 < d2) {
            var months = d2.getMonth() - d1.getMonth();
            return months <= 0 ? { num: 0, descripcion: '/Meses' } : { num: months, descripcion: '/Meses' };
        }
        return 0;
    }
    return function (birthdate) {
        var age = calculateAge(birthdate);
        if (age == 0)
            return monthDiff(birthdate, new Date());
        return { num: age, descripcion: age <= 1 ? '/Meses' : '/Meses' };
    };
}).filter('propsFilter', function () {
    return function (items, props) {
        var out = [];

        if (angular.isArray(items)) {
            var keys = Object.keys(props);

            items.forEach(function (item) {
                var itemMatches = false;

                for (var i = 0; i < keys.length; i++) {
                    var prop = keys[i];
                    var text = props[prop].toLowerCase();
                    if (item[prop].toString().toLowerCase().indexOf(text) !== -1) {
                        itemMatches = true;
                        break;
                    }
                }

                if (itemMatches) {
                    out.push(item);
                }
            });
        } else {
            // Let the output be the input untouched
            out = items;
        }

        return out;
    };
});
