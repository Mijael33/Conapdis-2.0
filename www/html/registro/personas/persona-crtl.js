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

    catalogoService.getPais($auth.getToken()).then(function (response) {
        $scope.arrayPaisDireccion = response.data;
    }).catch(function (err) {
        console.log(err);
    });
    
    angular.element(function(){
        if($scope.$parent.modelo.id){
  
                $scope.arrayCondicionRiesgo=[{id:"Ninguna",valor:"Ninguna"},
                                    {id:"Vulnerable",valor:"Vulnerable"},
                                    {id:"En Riesgo",valor:"En Riesgo"},
                                    {id:"En Alto Riesgo",valor:"En Alto Riesgo"},
                                    {id:"Reparacion de Vivienda",valor:"Reparación de Vivienda"},
                                    ];


                personaCrudService.getTipoViaByPersona($auth.getToken(),$scope.$parent.modelo.id).then(function(response){
                    if(!response.data.error){  
                        angular.forEach(response.data,function(obj){
                                $scope.modelo.tipovia.push({id:obj.id,valor:obj.valor});
                              //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                        });    
                    }    
                });
                personaCrudService.getTiposCentroSaludByPersona($auth.getToken(),$scope.$parent.modelo.id).then(function(response){
                    if(!response.data.error){  
                        angular.forEach(response.data,function(obj){
                                $scope.modelo.centrosalud.push({id:obj.id,valor:obj.valor});
                              //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                        });    
                    }    
                });

                personaCrudService.getTipoServicioByPersona($auth.getToken(),$scope.$parent.modelo.id).then(function(response){
                    if(!response.data.error){  
                        angular.forEach(response.data,function(obj){
                                $scope.modelo.servicios.push({id:obj.id,valor:obj.valor});
                              //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                        });    
                    }    
                });

                personaCrudService.getProcedenciaAguaByPersona($auth.getToken(),$scope.$parent.modelo.id).then(function(response){
                    if(!response.data.error){  
                        angular.forEach(response.data,function(obj){
                                $scope.modelo.procedenciaagua.push({id:obj.id,valor:obj.valor});
                              //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                        });    
                    }    
                });

                personaCrudService.getProcedenciaElectricidadByPersona($auth.getToken(),$scope.$parent.modelo.id).then(function(response){
                    if(!response.data.error){  
                        angular.forEach(response.data,function(obj){
                                $scope.modelo.procedenciaelectricidad.push({id:obj.id,valor:obj.valor});
                              //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                        });    
                    }    
                });

                personaCrudService.getTipoResiduosByPersona($auth.getToken(),$scope.$parent.modelo.id).then(function(response){
                    if(!response.data.error){  
                        angular.forEach(response.data,function(obj){
                                $scope.modelo.residuosfecales.push({id:obj.id,valor:obj.valor});
                              //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                        });    
                    }    
                });



        }
  });
            

}]).controller('caracteristicasCtrl', ['$route','$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($route, $auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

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

    angular.element(function () {
        if ($scope.$parent.modelo.id) {
            personaCrudService.getAlergiasByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                angular.forEach(response.data, function (obj) {
                    if (!response.data.error) {
                        $scope.modelo.alergia.push({ id: obj.id, valor: obj.valor });
                    }
                });
            });
        }
    });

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
            $scope.$emit('setValueTab', 1);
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
        $scope.modelo.id = $scope.$parent.modelo.id
        personaCrudService.putDatosCaracteristicas($auth.getToken(), $scope.modelo).then(function (response) {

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
            $scope.$emit('setValueTab', 1);
            $scope.$emit('setValueTabPrev', "documentos");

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
        if (!$scope.$parent.modelo || !$scope.$parent.modelo.id) {
            return;
        }
        
        $scope.cargandoDocumentos = true;
        personaCrudService.getDocumentosPcd($auth.getToken(), $scope.$parent.modelo.id).then(function(response) {
            $scope.cargandoDocumentos = false;
            if (response.data && response.data.success) {
                $scope.documentosExistentes = response.data.documentos || [];
            }
        }, function(error) {
            $scope.cargandoDocumentos = false;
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

    // Cargar documentos existentes cuando se inicializa el controlador
    $scope.$watch('$parent.modelo.id', function(newVal, oldVal) {
        if (newVal && newVal !== oldVal) {
            $scope.cargarDocumentosExistentes();
        }
    });

    // También cargar al inicializar si ya hay un ID
    if ($scope.$parent.modelo && $scope.$parent.modelo.id) {
        $scope.cargarDocumentosExistentes();
    }

    $scope.previo = function(){
        $scope.$emit('setValueTabPrev', 'representante');
    };

    $scope.onSubmitDocumentos = function(){
        if ($scope.errores.cedula || $scope.errores.informeClasificacion || $scope.errores.informeMedico){ return; }
        
        // Prevenir múltiples clicks
        if ($scope.subiendo) { return; }
        
        $scope.subiendo = true;
        $scope.mostrarOverlay = true;
        
        var formData = new FormData();
        formData.append('id', $scope.$parent.modelo.id);
        if ($scope.archivos.cedula){ formData.append('cedula', $scope.archivos.cedula); }
        var clasif = $scope.archivos.informeClasificacion || [];
        var medico = $scope.archivos.informeMedico || [];
        for (var i=0;i<clasif.length;i++){ formData.append('informe_clasificacion[]', clasif[i]); }
        for (var j=0;j<medico.length;j++){ formData.append('informe_medico[]', medico[j]); }

        personaCrudService.postDocumentosPcd($auth.getToken(), formData).then(function(response){
            $scope.subiendo = false;
            $scope.mostrarOverlay = false;
            var result = angular.fromJson(response.data);
            
            // Recargar documentos existentes después de guardar
            $scope.cargarDocumentosExistentes();
            
            // Mostrar modal de éxito y avanzar automáticamente
            messageBoxComunService.showDialog(null, null, 'Documentos guardados exitosamente', null, 'alert').then(function() {
                // Callback que se ejecuta cuando se cierra el modal
                $scope.$emit('setValueTabPrev', 'discapacidad');
                $scope.$emit('setValueTab', 1);
            });
            
        }, function(err){
            $scope.subiendo = false;
            $scope.mostrarOverlay = false;
            messageBoxComunService.showDialog(null, null, 'Error al subir documentos', null, 'alert');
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
        $scope.$emit('setValueTabPrev', "representante");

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

            $scope.validIngDiscapacidad = false;
            $scope.validIngCausaDiscapacidad = false;
            if (!existe) {
                $scope.validCountDiscapacidades = false;
                $scope.modelo.discapacidades.push({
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

        messageBoxComunService.showDialog(null, null, "Desea eliminar el registro", null, 'confirm', { okMessage: "Si", cancelMessage: "No" }, '').then(function (result) {
            if (result.result) {
                personaCrudService.deleteDiscapacidad($scope.$parent.modelo.id, $scope.modelo.discapacidades[index].idDiscapacidad, $auth.getToken()).then(function (response) {
                    var result = angular.fromJson(response.data);
                    angular.forEach(result, function (value) {
                        $scope.modelo.discapacidades.splice(index, 1);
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



    angular.element(function () {
        if ($scope.$parent.modelo.id) {
            $scope.getJgh();
            personaCrudService.getDiscapacidadesByIdPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                if (!response.data.error) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.discapacidades.push({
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
                            valorNivelFuncionamiento: obj.nivelFuncionamiento
                        });
                        $scope.validCountDiscapacidades = false;
                    });
                }
            });
        }
    });

}]).controller('actividadesCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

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

        $scope.modelo.necesitaayuda = (!!parseInt(dataModel.necesitaayuda) ? true : false);
        $scope.modelo.requieredonaciontecnica = (!!parseInt(dataModel.requieredonaciontecnica) ? true : false);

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
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.$emit('setValueTabPrev', "atencion");
            $scope.$emit('setValueTab', 1);
            if ($scope.$parent && angular.isNumber($scope.$parent.tabSelectedIndex)) {
                $scope.$parent.tabSelectedIndex = $scope.$parent.tabSelectedIndex + 1;
            }
        });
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


    angular.element(function () {
        if ($scope.$parent.modelo.id) {
            personaCrudService.getActividadesLimitadasByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                if (!response.data.error) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.actividadesLimitadas.push({ id: obj.ActividadLimitadaId, valor: obj.ActividaLimitada });
                        //  $scope.modelo.necesitaayuda= (!!parseInt($scope.$parent.modelo.necesitaayuda) ? true : false);
                        //console.log($scope.$parent.modelo.necesitaayuda);
                        //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                    });
                }
            });

            personaCrudService.getAyudaTecnicaByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                if (!response.data.error) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.ayudatecnica.push({ id: obj.AyudaTecnicaId, valor: obj.AyudaTecnica });
                        //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                    });
                }
            });

            personaCrudService.getAyudaTecnicaQueRequiereByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                if (!response.data.error) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.ayudatecnicaquerequiere.push({ id: obj.AyudaQueRequiereTecnicaId, valor: obj.AyudaTecnicaQueRequiere });
                        //  $scope.modelo.ayudatecnica=$scope.$parent.modelo.ayudatecnica;
                    });
                }
            });

            if (personaCrudService.getAsistenciaAnimalByPersona) {
                personaCrudService.getAsistenciaAnimalByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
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

    });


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
            enfermedades: new Array(),
            medicamentos: new Array(),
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

    $scope.$watch('modelo.presentaenfermedad', function (newVal, oldVal) {
        if (!newVal) {
            $scope.presentaenfermedadValideOn = false;
        }
    });

    $scope.$watch('modelo.asisteterapia', function (newVal, oldVal) {
        if (!newVal) {
            $scope.terapiaQueAsisteValideOn = false;
        }
    });

    $scope.$watch('modelo.medicado', function (newVal, oldVal) {
        if (!newVal) {
            $scope.medicamentosValideOn = false;
        }
    });

    $scope.$watch('modelo.necesitaTerapia', function (newVal, oldVal) {
        if (!newVal) {
            $scope.terapiaQueNecesitaValideOn = false;
        }
    });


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
        angular.forEach(result, function (value, key) {
            // $scope.$emit('setValueTabPrev',"participacion");        
            $scope.$emit('setValueTabPrev', "situacion");
            $scope.$emit('setValueTab', 1);
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
        });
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

        $scope.modelo.id = $scope.$parent.modelo.id;
        personaCrudService.putDataAtencionMedica($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataAtencionMedica(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataAtencionMedica(error);
        });

    }

    $scope.myConfig = {
        create: false,
        valueField: 'value',
        labelField: 'text',
        searchField: ['text'],
        placeholder: 'Seleccione',
        onInitialize: function (selectize) {
            // receives the selectize object as an argument
        },
    };

    $scope.myConfigMedicado = {
        create: false,
        valueField: 'value',
        labelField: 'text',
        searchField: ['text'],
        placeholder: 'Seleccione',
        onInitialize: function (selectize) {
            // receives the selectize object as an argument
        },
    };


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

    angular.element(function () {
        if ($scope.$parent.modelo.id) {

            $scope.modelo.presentaenfermedad = (!!parseInt($scope.$parent.modelo.presentaenfermedad) ? true : false);
            $scope.modelo.asisteterapia = ($scope.$parent.modelo.asisteterapia == 1 ? true : false);;
            $scope.modelo.medicado = (!!parseInt($scope.$parent.modelo.medicado) ? true : false);;
            personaCrudService.getEnfermedadesByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                var enfermedades = new Array();
                angular.forEach(response.data, function (obj) {
                    if (!response.data.error) {
                        enfermedades.push(obj.EnfermedadId);
                    }
                });
                $scope.modelo.enfermedades = enfermedades;
            });
            personaCrudService.getTerapiasByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                if (!response.data.error) {

                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.terapiaQueAsiste.push({ id: obj.TerapiaId, valor: obj.Terapia });
                    });
                }
            });
            personaCrudService.getMedicamentosByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                var medicamentos = new Array();

                angular.forEach(response.data, function (obj) {
                    if (!response.data.error) {
                        medicamentos.push(obj.medicamentoId);
                    }
                });
                $scope.modelo.medicamentos = medicamentos;
            });
            personaCrudService.getTerapiasQueNecesitaByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                if (!response.data.error) {

                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.terapiaQueNecesita.push({ id: obj.TerapiaQueNecesitaId, valor: obj.TerapiaQueNecesita });
                    });

                }
            });
            /*$scope.onTimeout = function(){
                $scope.modelo.enfermedades=$scope.modelo.enfermedades;
                console.log($scope.modelo.enfermedades);
                mytimeout = $timeout($scope.onTimeout,1000);
            }
            var mytimeout = $timeout($scope.onTimeout,1000);*/

        }
    });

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

    angular.element(function () {
        if ($scope.$parent.modelo.id) {

            personaCrudService.getMisionesByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                angular.forEach(response.data, function (obj) {
                    if (!response.data.error) {

                        $scope.modelo.misiones.push({ id: obj.MisionId, valor: obj.Mision });
                    }
                });
            });
            personaCrudService.getBeneficioByPersona($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                angular.forEach(response.data, function (obj) {
                    if (!response.data.error) {
                        $scope.modelo.beneficio.push({ id: obj.id, valor: obj.valor });
                    }
                });
            });

        }
    });

}]).controller('datosLaboralCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

    $scope.habilitarBotonGuardar = false;

    $scope.setModelo = function () {

        $scope.modelo = {
            id: '',
            idDatoLaboral: '',
            activo: 0,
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
        angular.forEach(result, function (value, key) {
            // $scope.$emit('setValueTabPrev',"experiencia");    
            $scope.$emit('setValueTabPrev', "educativos");
            $scope.$emit('setValueTab', 1);
            $scope.$emit('setVisibleTabdatosLaboral', 1);
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $scope.modelo.idDatoLaboral = value.mensaje.id;
            $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', value.mensaje.id);

        });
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
        personaCrudService.postDataDatosLaborales($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataDatosLaborales(result);
            $scope.habilitarBotonGuardar = false;
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataDatosLaborales(error);
        });
    }

    angular.element(function () {

        if ($scope.$parent.modelo.id) {
            personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                $scope.modelo.razon = { "id": response.data.idRazonInactividad };
                $scope.modelo.idDatoLaboral = response.data.id;
                $scope.modelo.activo = (!!parseInt(response.data.activo) ? true : false);
                $scope.modelo.requiereayuda = response.data.necesitaAyudaAmbito;
                $scope.modelo.tipoEmpresa = { "id": response.data.tipoEmpresa };
                $scope.$emit('setVisibleTabdatosLaboral', 1);

            });
        }
    });


}]).controller('datosEducativosCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$q', 'broadCastComunService', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService) {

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
        $scope.$emit('setValueTabPrev', "experiencia");

    }

    $scope.previoParticipacion = function () {
        // $scope.$emit('setValueTabPrev',"participacion");    
        $scope.$emit('setValueTabPrev', "situacion");

    }

    function SuccesSendDataDatosEducativos(result) {
        angular.forEach(result, function (value, key) {
            // $scope.$emit('setValueTabPrev',"capacitacion");    
            $scope.$emit('setValueTabPrev', "grupo");

            $scope.$emit('setValueTab', 1);
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
        });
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
        $scope.habilitarBotonGuardar = true;

        personaCrudService.postDataDatosEducativos($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataDatosEducativos(result);
            $scope.habilitarBotonGuardar = false;
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataDatosEducativos(error);
        });
    }

    angular.element(function () {
        if ($scope.$parent.modelo.id) {
            personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                $scope.modelo.nivelInstruccion = { "id": response.data.gradoInstruccion };
                $scope.modelo.idDatoLaboral = response.data.id;
                if (response.data.gradoInstruccion) {
                    var especialidadesPromise = $scope.cargarEspecialidad({ "id": response.data.gradoInstruccion });
                    if ($scope.modelo.nivelInstruccion != null) {
                        especialidadesPromise.then(function (d) {
                            $scope.modelo.area = { "id": response.data.areaOMencionId };
                        });
                    } else {
                        $scope.clear = true;

                    }
                }
                $scope.modelo.graduado = (!!parseInt(response.data.graduado) ? true : false);
                $scope.modelo.estudia = (!!parseInt(response.data.estudiaActualmente) ? true : false);
                $scope.modelo.institucion = response.data.institucion;
                $scope.modelo.gustariaestudia = (!!parseInt(response.data.leGustariaEstudia) ? true : false);
                $scope.modelo.quegustariaestudiar = { "id": response.data.queGustariaEstudiar };
                $scope.modelo.eduacionespecial = (!!parseInt(response.data.educacionEspecial) ? true : false);
                $scope.modelo.institucionespecial = response.data.institucionEspecial;
                $scope.modelo.practicadeporte = (!!parseInt(response.data.pactricaDeporte) ? true : false);
                $scope.modelo.deportequepractica = { "id": response.data.queDeportePractica };
                $scope.modelo.gustariapracticadeporte = (!!parseInt(response.data.gustariaPracticarDeporte) ? true : false);
                $scope.modelo.deportequegustariapractica = { "id": response.data.queDeporteGustariaPractica };
                $scope.modelo.actividadcultural = (!!parseInt(response.data.actividadCultural) ? true : false);
                $scope.modelo.actividadculturalquehace = { "id": response.data.cualActividadCultural };
                $scope.modelo.gustariaactividadcultural = (!!parseInt(response.data.gustariaActividadCultural) ? true : false);
                $scope.modelo.actividadculturalquegustaria = { "id": response.data.queActividadCulturalGustaria };

                // $rootScope.$broadcast('setDataCapacitacionIdDatalaboral', response.data.id);

            });
        }
    });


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

    angular.element(function () {
        if ($scope.$parent.modelo.id) {
            personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                $scope.modelo.idDatoLaboral = response.data.id;
                $scope.modelo.word = { "id": response.data.word };
                $scope.modelo.powerpoint = { "id": response.data.excel };
                $scope.modelo.excel = { "id": response.data.powerpoint };
                $scope.modelo.otroidioma = (!!parseInt(response.data.hablaOtroIdioma) ? true : false);
                $scope.modelo.braile = (!!parseInt(response.data.dominaEscrituraBraile) ? true : false);
                $scope.modelo.senas = (!!parseInt(response.data.dominaLenguajeDeSenas) ? true : false);
                $scope.modelo.idDatoLaboral = response.data.id;
                personaCrudService.getDataLaboralCompetencias($auth.getToken(), $scope.modelo.idDatoLaboral).then(function (response) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.capacitacioComplementaria.push({ id: obj.idCompetencia, valor: obj.nombreCompetencia });
                    });

                });

                personaCrudService.getDataLaboralCompetenciasCertificar($auth.getToken(), $scope.modelo.idDatoLaboral).then(function (response) {
                    angular.forEach(response.data, function (obj) {
                        $scope.modelo.competenciasCertificadas.push({ id: obj.idCompetencia, valor: obj.nombreCompetencia });
                    });

                });

            });
            personaCrudService.getCapacidadesByIdPersonal($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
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

        }
    });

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

    angular.element(function () {
        if ($scope.$parent.modelo.id) {

            personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                $scope.modelo.idDatoLaboral = response.data.id;
                personaCrudService.getDataExperienciaLaboral($auth.getToken(), $scope.modelo.idDatoLaboral).then(function (response) {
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

    });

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
        angular.forEach(result, function (value, key) {
            messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
            $location.path("/persona/discapacidad/consultar");

        });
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
        personaCrudService.putDataGrupoFamiliar($auth.getToken(), $scope.modelo).then(function (response) {
            var result = angular.fromJson(response.data);
            SuccesSendDataGrupoFamiliar(result);
        }, function (data) {
            var error = angular.fromJson(data.data);
            ErrorSendDataGrupoFamiliar(error);
        });

    }

    $scope.$on('setMenorDeEdad', function (ev, menorDeEdad) {
        $scope.menorDeEdad = menorDeEdad;
    });

    angular.element(function () {
        if ($scope.$parent.modelo.id) {
            personaCrudService.getDataLaboral($auth.getToken(), $scope.$parent.modelo.id).then(function (response) {
                $scope.modelo.idDatoLaboral = response.data.id;
                $scope.modelo.jefe = (!!parseInt(response.data.jefeDeHogar) ? true : false);
                $scope.modelo.personas = response.data.numeroPersonasHogar;
                $scope.modelo.menos18 = response.data.numeroHijosMenos18;
                $scope.modelo.mas18 = response.data.numeroHijosMas18;
                $scope.modelo.dependienteMenos18 = response.data.numeroDependientesMenos18;
                $scope.modelo.dependienteMas18 = response.data.numeroDependientesMas18;
                $scope.modelo.estudiantesMenos18 = response.data.numeroEstudiantesMenos18;
                $scope.modelo.estudiantesMas18 = response.data.numeroEstudiantesMas18;
                $scope.modelo.discapacidadMenos18 = response.data.numeroPersonasDiscapacidadMenos18;
                $scope.modelo.discapacidadMas18 = response.data.numeroPersonasDiscapacidadMas18;
                $scope.modelo.atencion = (!!parseInt(response.data.recibenAtencionProfesional) ? true : false);


            });
        }

    });

}]).controller('personaCreateCtrl', ['$route','$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', '$routeParams', '$q', 'broadCastComunService', function ($route, $auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $routeParams, $q, broadCastComunService) {

    $scope.clear = true;
    $scope.isLoading = true;
    $scope.tituloCargando = "Cargando....";

    $scope.validarDireccionNacimiento = false;
    $scope.tabLoadCero = false;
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

    $scope.myConfig = {
        create: false,
        valueField: 'value',
        labelField: 'text',
        searchField: ['text'],
        placeholder: 'Seleccione Registro Medico',
        onInitialize: function (selectize) {
            // receives the selectize object as an argument
        },
    };

    $scope.$on('setValueTab', function (ev, dataModel) {
        console.log("imprimo", ev, dataModel)
        $scope.tabSelectedIndex += 1;
        $scope.lastMovedForward = true;
        
        console.log("valor de on slectValueTab es:", $scope.tabSelectedIndex)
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

        }

        // Si este evento proviene de un clic en "Previo" (no de un avance por guardado),
        // retrocedemos una pestaña.
        if (!$scope.lastMovedForward && $scope.tabSelectedIndex > 0) {
            $scope.tabSelectedIndex -= 1;
        }
        // Siempre reiniciar la bandera tras procesar el evento
        $scope.lastMovedForward = false;

    });

    $scope.myConfig = {
        placeholder: 'Registro Medico',
        maxItems: 1,
        onInitialize: function (selectize) {
            // receives the selectize object as an argument
        },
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
        if ($scope.modelo.id == '') {
            $scope.habilitarBotonGuardar = true;
            personaCrudService.postDataInformacionBasica($auth.getToken(), $scope.modelo).then(function (response) {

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
            personaCrudService.putDataInformacionBasica($auth.getToken(), $scope.modelo).then(function (response) {
                $scope.habilitarBotonGuardar = false;
                var result = angular.fromJson(response.data);
                SuccesSendData(result);

            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSendData(error);
            });
        }

    }

    $scope.arrayTieneHijos = [{ id: "Si", valor: "Si" }, { id: "No", valor: "No" }];

    $scope.cambiarDatos = function(index_tab) {
        console.log('Se seleccionó la pestaña', index_tab);
        if(index_tab == 0 && !$scope.tabLoadCero){
            catalogoService.getTiposCedulas($auth.getToken()).then(function (response) {
                $scope.arrayTiposCedulas = response.data;
            });
            catalogoService.getSexos($auth.getToken()).then(function (response) {
                $scope.arraySexos = response.data;
            });
            catalogoService.getGeneros($auth.getToken()).then(function (response) {
                $scope.arrayGeneros = response.data;
            });
            catalogoService.getPais($auth.getToken()).then(function (response) {
                
                $scope.arrayPais = response.data;
            });
            catalogoService.getEstadosCiviles($auth.getToken()).then(function (response) {
                $scope.arrayEstadosCiviles = response.data;
            });
            personaCrudService.getRolesAll($auth.getToken()).then(function (response) {
                $scope.arrayRoles = response.data;
            });
            personaCrudService.getModuloPadre($auth.getToken()).then(function (response) {
                $scope.arrayPadre = response.data;
            });
            catalogoService.getEtnias($auth.getToken()).then(function (response) {
                $scope.arrayEtnias = response.data;
            });
            catalogoService.getRegistroMedicos($auth.getToken()).then(function (response) {
                $scope.arrayRegistroMedicos = response.data;
            });
            $scope.tabLoadCero = true;
        }
        if(index_tab == 1 && !$scope.tabLoadUno){
            catalogoService.getFenotipo($auth.getToken()).then(function (response) {
                $scope.arrayFenotipo = response.data;
            });

            catalogoService.getAlergia($auth.getToken()).then(function (response) {
                $scope.arrayAlergia = response.data;
            });
            $scope.tabLoadUno = true;
        } 
        if(index_tab == 2 && !$scope.tabLoadDos){
            

            catalogoService.getTipoZona($auth.getToken()).then(function (response) {
                $scope.arrayZona = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoVia($auth.getToken()).then(function (response) {
                $scope.arrayVia = response.data;
            }).catch(function (err) {
                console.log(err);
            });
            catalogoService.getCentroSalud($auth.getToken()).then(function (response) {
                $scope.arrayCentroSalud = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoTenencia($auth.getToken()).then(function (response) {
                $scope.arrayTipoTenencia = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoVivienda($auth.getToken()).then(function (response) {
                $scope.arrayTipoVivienda = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoProcedenciaAgua($auth.getToken()).then(function (response) {
                $scope.arrayTipoProcedenciaAgua = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoProcedenciaElectricidad($auth.getToken()).then(function (response) {
                $scope.arrayTipoProcedenciaElectricidad = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoResiduos($auth.getToken()).then(function (response) {
                $scope.arrayTipoResiduos = response.data;
            }).catch(function (err) {
                console.log(err);
            });

            catalogoService.getTipoServicio($auth.getToken()).then(function (response) {
                $scope.arrayTipoServicio = response.data;
            }).catch(function (err) {
                console.log(err);
            });

        
            $scope.tabLoadDos = true;
        }
        if(index_tab == 3 && !$scope.tabLoadTres){

            $scope.tabLoadTres = true;
        }
        if(index_tab == 4 && !$scope.tabLoadFor){
            catalogoService.getTiposDiscapacidades($auth.getToken()).then(function (response) {
                $scope.getJgh();
                $scope.arrayDiscapacidades = response.data;
            });

            catalogoService.getCausasDiscapacidad($auth.getToken()).then(function (response) {
                $scope.arrayCausasDiscapacidad = response.data;
            });

            catalogoService.getNivelDependencia($auth.getToken()).then(function (response) {
                $scope.arrayNivelDependencia = response.data;
            });

            catalogoService.getGradosDiscapacidades($auth.getToken()).then(function (response) {
                $scope.arrayGradoDiscapacidad = response.data;
            });

            /*catalogoService.cargarLocalizacion($auth.getToken()).then(function(response){
                $scope.arrayLocalizacion = response.data;
            }));*/
            $scope.tabLoadFor = true;
        }
        if(index_tab == 5 && !$scope.tabLoadFive){
            catalogoService.getActividadesLimitadas($auth.getToken()).then(function (response) {
                $scope.arrayActividadesLimitadas = response.data;
            });

            catalogoService.getTipoAyudaTecnica($auth.getToken()).then(function (response) {
                $scope.arrayTipoAyudaTecnica = response.data;
            });
            if (catalogoService.getAssistenciaAnimal) {
                catalogoService.getAssistenciaAnimal($auth.getToken()).then(function (response) {
                    $scope.arrayAssistenciaAnimal = response.data;
                });
            }
            $scope.tabLoadFive = true;
        }
        if(index_tab == 6 && !$scope.tabLoadSix){
            catalogoService.getEnfermedades($auth.getToken()).then(function (response) {
                $scope.arrayEnfermedades = response.data;
            });
            catalogoService.getMedicamentos($auth.getToken()).then(function (response) {
                $scope.arrayMedicamentos = response.data;
            });


            catalogoService.getTerapias($auth.getToken()).then(function (response) {
                $scope.arrayTerapias = response.data;
            });


            catalogoService.getIntervencion($auth.getToken()).then(function (response) {
                $scope.arrayIntervencion = response.data;
            });

            catalogoService.getSupervicion($auth.getToken()).then(function (response) {
                $scope.arraySupervicion = response.data;
            });
            $scope.tabLoadSix = true;
        }
        if(index_tab == 7 && !$scope.tabLoadSiete){
            catalogoService.getTipoMision($auth.getToken()).then(function (response) {
                $scope.arrayTipoMision = response.data;
            });

            catalogoService.getConsejoComunal($auth.getToken()).then(function (response) {
                $scope.arrayConsejoComunal = response.data;
            });
            catalogoService.getComitesComunitarios($auth.getToken()).then(function (response) {
                $scope.arrayComiteComunitario = response.data;
            });
            catalogoService.getComunas($auth.getToken()).then(function (response) {
                $scope.arrayComuna = response.data;
            });

            catalogoService.getBeneficios($auth.getToken()).then(function (response) {
                $scope.arrayBeneficio = response.data;
            });
            $scope.tabLoadSiete = true;
        }
        if(index_tab == 8 && !$scope.tabLoadOcho){
            catalogoService.getLaboralInactivo($auth.getToken()).then(function (response) {
                $scope.arrayRazonInactividad = response.data;
            });
            $scope.tabLoadOcho = true;
        }
        if(index_tab == 9 && !$scope.tabLoadNigth){
            catalogoService.getActividadesEconomicas($auth.getToken()).then(function (response) {
                $scope.arrayActividadEconomica = response.data;
            });


            catalogoService.getCargos($auth.getToken()).then(function (response) {
                $scope.arrayCargos = response.data;
            });

            catalogoService.getMotivoRetiro($auth.getToken()).then(function (response) {
                $scope.arrayMotivoCulminacion = response.data;
            });
            $scope.tabLoadNigth = true;
        }
        if(index_tab == 10 && !$scope.tabLoadTen){
            catalogoService.getGradoInstrucciones($auth.getToken()).then(function (response) {
                $scope.arrayGradoInstruccion = response.data;
            });
            catalogoService.getDeporte($auth.getToken()).then(function (response) {
                $scope.arrayDeportes = response.data;
            });
            catalogoService.getActividadCultural($auth.getToken()).then(function (response) {
                $scope.arrayActividadCultural = response.data;
            });

            catalogoService.getCarrera($auth.getToken()).then(function (response) {
                $scope.arrayCarrera = response.data;
            });
            $scope.tabLoadTen = true;
        }
        if(index_tab == 11 && !$scope.tabLoadOnce){
            catalogoService.getTiposCompetencias($auth.getToken()).then(function (response) {
                $scope.arrayCompetencias = response.data;
            });

            catalogoService.getTiposCompetencias($auth.getToken()).then(function (response) {
                $scope.arrayCompetenciasCertificados = response.data;
            });

            catalogoService.getDominioRangos($auth.getToken()).then(function (response) {
                $scope.arrayDominioRangos = response.data;
            });
            $scope.tabLoadOnce = true;
        }
        if(index_tab == 12 && !$scope.tabLoadDoce){
            $scope.tabLoadDoce = true;
        }    
    };
    
    $scope.cargarEstados = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        if ($scope.clear) {
            $scope.modelo.estado = undefined;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;
            $scope.arrayMunicipios = [];
            $scope.arrayParroquias = [];
            $scope.arraySectores = [];

        }
        if (id.valor == "Venezuela") {
            $scope.validarDireccionNacimiento = true;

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
            }
        }).catch(function (err) {
            $scope.arrayEstados = [];
            $scope.modelo.estado = undefined;
            $scope.modelo.municipio = undefined;
            $scope.modelo.parroquia = undefined;
            $scope.modelo.sector = undefined;

        });
        return deferred.promise;
    };

    $scope.cargarMunicipios = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        if ($scope.clear) {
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
            }
        }).catch(function (err) {
            $scope.arrayMunicipios = [];
        });
        return deferred.promise;

    };

    $scope.cargarParroquias = function (id) {
        if (id == undefined)
            return;

        var deferred = $q.defer();
        if ($scope.clear) {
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
            }
        }).catch(function (err) {
            $scope.arrayParroquias = [];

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
                $scope.verificarSiexiste($cedula, $tipocedula);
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
                angular.forEach(response.data, function (obj) {
                    if (obj.Nombres) {
                        $scope.validCedulaDubplicada = true;
                    } else {
                        $scope.validCedulaDubplicada = false;

                    }
                });
            }).catch(function (err) {

            });
        }

    }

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
            personaCrudService.getDataInformacionBasicaById($auth.getToken(), id).then(function (response) {
                $scope.isLoading = true;

                angular.forEach(response.data, function (obj) {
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
                    $scope.clear = false;
                    var estadoPromise = $scope.cargarEstados({ id: obj.Pais });
                    if (obj.Pais != null) {
                        estadoPromise.then(function (d) {
                            $scope.modelo.estado = { "id": obj.EstadoNacimiento };
                            if (obj.EstadoNacimiento != null) {
                                var municipioPromise = $scope.cargarMunicipios({ id: obj.EstadoNacimiento });
                                municipioPromise.then(function (d) {
                                    $scope.modelo.municipio = { "id": obj.MunicipioNacimiento };
                                    var parroquiaPromise = $scope.cargarParroquias({ "id": obj.MunicipioNacimiento });
                                    if (obj.MunicipioNacimiento != null) {
                                        parroquiaPromise.then(function (d) {
                                            $scope.modelo.parroquia = { "id": obj.ParroquiaNacimiento };
                                            var sectorPromise = $scope.cargarSectores({ "id": obj.ParroquiaNacimiento });
                                            sectorPromise.then(function (d) {
                                                $scope.clear = true;
                                                $scope.modelo.sector = { "id": obj.SectorNacimiento };

                                            });
                                        });
                                    } else {
                                        
                                        $scope.clear = true;
                                    }
                                });
                            } else {
                                
                                $scope.clear = true;
                            }
                        });
                    }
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
                    $scope.modelo.necesitaayuda = obj.utilizaAyudaTecnica;
                    $scope.modelo.requieredonaciontecnica = obj.requiereAyudaTecnica;
                    $scope.modelo.necesitaTerapia = obj.necesitaTerapia;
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
                    $scope.modelo.presentaenfermedad = obj.presentaEnfermedad;
                    $scope.modelo.asisteterapia = obj.asisteTerapia;
                    $scope.modelo.medicado = obj.estaMedicado;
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
                    $scope.modelo.registromedico = obj.registromedico;
                    $scope.modelo.requiereIntervencion = parseInt(obj.requiereIntervencion);;
                    $scope.modelo.intervencionQueRequiere = { "id": obj.tipoIntervencion };
                    $scope.modelo.requiereSupervicion = parseInt(obj.requiereSupervicion);
                    $scope.modelo.supervicionQueRequiere = { "id": obj.tipoSupervicion };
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
                    $scope.prueba = $filter('filter')($rootScope.user.roles, "ROLE_ADMIN");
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

                });
                $scope.isLoading = false;
            });

        });
    } else {
        $scope.activarTabDireccion = false;
        $scope.activar_tab(false);
        $scope.isLoading = false;

    }

}]).controller('personaIndexCtrl', ['$auth', '$location', '$rootScope', 'personaCrudService', '$scope', 'messageBoxComunService', '$cookieStore', 'loginCrudService', 'catalogoService', '$filter', function ($auth, $location, $rootScope, personaCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter) {


    $scope.activarBotonEditar = false;
    $scope.activarBotonEliminar = false;
    console.log("Aca");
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
                $scope.getPersonasPaginate(newPage, pageSize);
            })
        }
    };
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    $scope.select = function () {
        if ($scope.search) {

            var newPage = $scope.gridOptions1.pagination.getPage();
            var pageSize = $scope.grid.paginationPageSize;
            
            personaCrudService.getPersonasBySearch($auth.getToken(), $scope.search, newPage, pageSize).then(function(response) {
                console.log(response, response.data);
                    $scope.grid.data = response.data || [];
                    $scope.grid.totalItems = response.data.total || 0;
                    $scope.showOverlay = false;
                
                
            });

        } else {
             $scope.getPersonasPaginate(1, $scope.grid.paginationPageSize);
        }
    }



    /* $scope.getDataGrid = function () {
        personaCrudService.getPersonas($auth.getToken()).then(function (response) {
            $scope.grid.data = response.data;
        });
    }

    $scope.getDataGrid(); */

    $scope.getPersonasPaginate = function (newPage, pageSize) {
        $scope.showOverlay = true;
        personaCrudService.getPersonasPaginate(newPage, pageSize).then(function (response) {
           
            $scope.grid.data = response.data.data;
            $scope.grid.totalItems = response.data.total;
            $scope.showOverlay = false;
        });
    }

    $scope.getPersonasPaginate(1, $scope.grid.paginationPageSize);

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
