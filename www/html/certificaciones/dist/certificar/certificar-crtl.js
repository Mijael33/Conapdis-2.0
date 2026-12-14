'use strict';

angular.module('webJbApp.certificarModule').controller('certificarCtrl', ['$auth', '$location', '$rootScope', 'certificarCrudService', '$scope',
    'messageBoxComunService', '$cookieStore', 'loginCrudService',
    'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'personaCrudService', 'Upload', 'config', '$base64', '$routeParams',
    function ($auth, $location, $rootScope,
        certificarCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, personaCrudService, Upload, config, $base64, $routeParams) {
        var _video = null,
            patData = null;
        $scope.data = null;
        $scope.selectedItem = null;
        $scope.searchText = null;
        $scope.sitio = "si";
        $scope.mostrarCamara = true;
        $scope.validaCertificadoExiste = false;
        $scope.botonSuccesVisible = true;
        $scope.imagenCargada = false;
        $scope.desActivarTabFoto = true;
        $scope.desBotonSiguiente = true;
        $scope.sexonoregistrado = false;
        $scope.direccionregistrada = false;
        $scope.buscandoPersonas = false;  // Estado para el loading overlay

        // Detectar si estamos en HTTPS para habilitar la cámara
        $scope.esHTTPS = (window.location.protocol === 'https:' || window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1');



        $scope.setModelo = function () {
            $scope.modelo = {
                idcertificado: '',
                autocompleteField: '',
                jornada: $cookieStore.get('idJornada'),
                id: '',
                snapshotData: '',
                medico: '',
                historiamedica: '',
                folio: '',
                fechaemision: '',
                fechavencimiento: '',
                discapacidades: [],
                url: '',
                registromedico: '',
                idpersona: '',
                presidente: ''
            };
        }

        $scope.setModelo();


        $scope.NewCertificado = function () {
            $scope.setModelo();
            $scope.tabIndex = 0;
            $scope.desActivarTabFoto = true;
            $scope.selectedItem = null;
            // $scope.searchForm.setPristine();
            // $scope.searchForm.setUntouched();
            $scope.validaCertificadoExiste = false;
            $scope.botonSuccesVisible = true;

        }


        $scope.onActivarTabFoto = function (me) {
            $scope.tabIndex = 1;
            $scope.desActivarTabFoto = false;
            // Si no hay HTTPS, usar "Desde Archivo" por defecto
            if (!$scope.esHTTPS) {
                $scope.sitio = 'no';
                $scope.mostrarCamara = false;
                $timeout(function () {
                    messageBoxComunService.showDialog(null, null,
                        'La cámara web requiere una conexión segura (HTTPS). Se ha seleccionado automáticamente la opción "Desde Archivo".',
                        null, 'alert');
                });
            }
        }

        $scope.patOpts = { x: 0, y: 0, w: 25, h: 25 };

        // Nueva integración con webcam-capture (sin módulo 'webcam')
        $scope.webcamError = null;
        $scope.fotoTomada = function (dataUri) {
            // Pintar previsualización en canvas existente (#snapshot)
            var canvas = document.querySelector('#snapshot');
            if (canvas) {
                var ctx = canvas.getContext('2d');
                var img = new Image();
                img.onload = function () {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);
                };
                img.src = dataUri;
            }
            $scope.modelo.snapshotData = dataUri;
            $scope.imagenCargada = true;
            if (!$scope.$$phase) $scope.$apply();
        };
        $scope.errorCam = function (err) {
            $scope.webcamError = err;
            console.error('Error en cámara:', err);
            // Si hay error y no es HTTPS, sugerir usar archivo
            if (!$scope.esHTTPS) {
                messageBoxComunService.showDialog(null, null,
                    'La cámara requiere una conexión segura (HTTPS). Por favor, use la opción "Desde Archivo" para cargar una imagen.',
                    null, 'alert');
            }
            if (!$scope.$$phase) $scope.$apply();
        };
        $scope.capturarFoto = function () {
            // Buscar el botón de captura dentro de la directiva webcam-capture
            $timeout(function () {
                var webcamElement = document.querySelector('webcam-capture');
                if (webcamElement) {
                    // Buscar cualquier botón dentro de la directiva que pueda ser el de captura
                    var buttons = webcamElement.querySelectorAll('button');
                    if (buttons && buttons.length > 0) {
                        // Generalmente el primer botón es el de capturar
                        buttons[0].click();
                    } else {
                        // Intentar buscar por texto "Foto" o "Capturar"
                        var allButtons = document.querySelectorAll('button');
                        for (var i = 0; i < allButtons.length; i++) {
                            var btnText = allButtons[i].textContent || allButtons[i].innerText;
                            if (btnText && (btnText.toLowerCase().includes('foto') || btnText.toLowerCase().includes('capturar'))) {
                                // Verificar que esté dentro del elemento webcam
                                if (webcamElement.contains(allButtons[i])) {
                                    allButtons[i].click();
                                    return;
                                }
                            }
                        }
                        // Si no encontramos el botón, intentar disparar evento directamente
                        var event = new Event('capture', { bubbles: true });
                        webcamElement.dispatchEvent(event);
                    }
                } else {
                    messageBoxComunService.showDialog(null, null,
                        'Por favor, espere a que la cámara se active completamente antes de capturar la foto.',
                        null, 'alert');
                }
            }, 100);
        };
        $scope.confirmarFoto = function () {
            // Validar que hay una foto tomada
            if ($scope.modelo.snapshotData) {
                $scope.imagenCargada = true;
            }
        };
        $scope.cancelarFoto = function () {
            // Limpiar la foto capturada y permitir tomar otra
            $scope.modelo.snapshotData = null;
            $scope.imagenCargada = false;
            var canvas = document.getElementById('snapshot');
            if (canvas) {
                var ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
        };




        /**
         * Redirect the browser to the URL given.
         * Used to download the image by passing a dataURL string
         */
        $scope.downloadSnapshot = function downloadSnapshot(dataURL) {
            window.location.href = dataURL;
        };

        $scope.selectedItemChange = function () {
            if ($scope.selectedItem) {
                $scope.modelo.discapacidades = [];
                // Poblar datos del certificado desde el item seleccionado (primera certificación)
                try {
                    $scope.nombres = angular.uppercase(($scope.selectedItem.Nombres || $scope.selectedItem.nombres || '').toString());
                    $scope.apellidos = angular.uppercase(($scope.selectedItem.Apellidos || $scope.selectedItem.apellidos || '').toString());
                    $scope.sexo = angular.uppercase(($scope.selectedItem.sexo || $scope.selectedItem.Sexo || '').toString());
                    $scope.telefono = ($scope.selectedItem.telefono || $scope.selectedItem.Telefono || '').toString();
                    $scope.cedula = ($scope.selectedItem.Cedula || $scope.selectedItem.cedula || '').toString();
                    // 'documento' puede venir como tipo/documento; si no existe, usar etiqueta genérica
                    $scope.documento = ($scope.selectedItem.documento || ($scope.cedula ? 'C.I.' : '')).toString();
                    // Compatibilidad de nombres de campo para fecha de nacimiento
                    $scope.fechancimiento = (
                        $scope.selectedItem.FechaNacimiento ||
                        $scope.selectedItem.fechaNacimiento ||
                        $scope.selectedItem.fecha_nacimiento ||
                        ''
                    ).toString();
                    $scope.TipoSangre = (
                        $scope.selectedItem.TipoSangre ||
                        $scope.selectedItem.tipoSangre ||
                        $scope.selectedItem.tiposangre ||
                        ''
                    ).toString();
                } catch (e) {
                    // No bloquear flujo por datos faltantes
                }
                if (!$scope.selectedItem.sexo) {
                    $scope.sexonoregistrado = true;
                } else {
                    $scope.sexonoregistrado = false;
                }
                if (!$scope.selectedItem.pais) {
                    $scope.direccionregistrada = true;
                } else {
                    $scope.direccionregistrada = false;
                }
                if (!$scope.selectedItem.estado) {
                    $scope.direccionregistrada = true;
                } else {
                    $scope.direccionregistrada = false;
                }
                if (!$scope.selectedItem.municipio) {
                    $scope.direccionregistrada = true;
                } else {
                    $scope.direccionregistrada = false;
                }

                certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(), $scope.selectedItem.Id).then(function (response) {
                    $scope.modelo.discapacidades = angular.fromJson(response.data);
                    $scope.modelo.idpersona = $scope.selectedItem.Id;
                    $scope.discapacidadesRegistradas = false;
                }, function (data) {
                    $scope.discapacidadesRegistradas = true;
                    var error = angular.fromJson(data.data);
                });

                certificarCrudService.getCertificadoByIdPersona($auth.getToken(), $scope.selectedItem.Id).then(function (response) {
                    if (response && response.data && response.data.length > 0) {
                        $scope.validaCertificadoExiste = true;
                        $scope.desBotonSiguiente = true;
                    } else {
                        $scope.validaCertificadoExiste = false;
                        $scope.desBotonSiguiente = false;
                    }
                }, function (data) {
                    $scope.validaCertificadoExiste = false;
                    $scope.desBotonSiguiente = false;
                    var error = angular.fromJson(data.data);
                });
            }
        }

        var getVideoData = function getVideoData(x, y, w, h) {
            var hiddenCanvas = document.createElement('canvas');
            hiddenCanvas.width = _video.width;
            hiddenCanvas.height = _video.height;
            var ctx = hiddenCanvas.getContext('2d');
            ctx.drawImage(_video, 0, 0, _video.width, _video.height);
            return ctx.getImageData(x, y, w, h);
        };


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


        /**
         * This function could be used to send the image data
         * to a backend server that expects base64 encoded images.
         *
         * In this example, we simply store it in the scope for display.
         */
        var sendSnapshotToServer = function sendSnapshotToServer(imgBase64) {
            $scope.modelo.snapshotData = imgBase64;
            $scope.modelo.url = $scope.modelo.idpersona + ".png";
        };




        $scope.fechaemision = moment();
        $scope.fechavencimiento = moment();
        $scope.fechavencimiento.add(10, 'years');
        $scope.modelo.fechavencimiento = $scope.fechavencimiento;
        $scope.modelo.fechaemision = moment();

        //$scope.fechavencimiento= $scope.fechavencimiento.setDate($scope.fechavencimiento.getDate() + 5);

        $scope.fechavencimiento = $filter('date')($scope.fechavencimiento.toDate(), "d/MM/y");
        $scope.fechaemision = $filter('date')($scope.fechaemision.toDate(), "d/MM/y");



        function SuccesSend(result) {
            angular.forEach(result, function (value, key) {
                messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                $scope.modelo.idcertificado = value.mensaje.certificado;
                $scope.modelo.id = value.mensaje.certificado;
                // Asignar url y qr_base64 si vienen en la respuesta
                if (value.mensaje.url) {
                    $scope.modelo.url = value.mensaje.url;
                }
                if (value.mensaje.qr_base64) {
                    $scope.modelo.qr_base64 = value.mensaje.qr_base64;
                }

                $scope.botonSuccesVisible = false;
            });
        }

        function ErrorSend(error) {
            var cadenaMensaje = "<ul class='list-group'>"
            angular.forEach(error, function (value, key) {
                cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
            });
            cadenaMensaje += "</ul>"
            messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
        }


        $scope.onSubmit = function () {
            certificarCrudService.postDataCerticar($auth.getToken(), $scope.modelo).then(function (response) {
                var result = angular.fromJson(response.data);
                SuccesSend(result);
            }, function (data) {
                var error = angular.fromJson(data.data);
                ErrorSend(error);
            });

        }


        catalogoService.getPresidenteActual($auth.getToken()).then(function (response) {
            try {
                if (response && Array.isArray(response.data) && response.data.length && response.data[0] && typeof response.data[0].nombre !== 'undefined') {
                    $scope.modelo.presidente = response.data[0].nombre;
                } else {
                    // Valor por defecto si la respuesta viene vacía o inesperada
                    $scope.modelo.presidente = '';
                }
            } catch (e) {
                $scope.modelo.presidente = '';
            }
        }).catch(function () {
            $scope.modelo.presidente = '';
        });


        catalogoService.getMedicos($auth.getToken()).then(function (response) {
            $scope.arrayMedicos = response.data;
        }).catch(function (err) {
            //console.log(err);
        });

        catalogoService.getJornadas($auth.getToken()).then(function (response) {
            $scope.arrayJornadas = response.data;
        }).catch(function (err) {
            // console.log(err);
        });

        $scope.querySearch = function (query) {
            // Siempre retornar una promesa válida desde el inicio
            var deferred = $q.defer();

            try {
                $scope.desActivarTabFoto = true;
                $scope.desBotonSiguiente = true;

                // Validar que query sea válido (reducido a 3 caracteres para mejor UX)
                if (!query || typeof query !== 'string') {
                    query = '';
                }

                var trimmedQuery = query.trim();

                if (trimmedQuery.length < 3) {
                    $scope.personas = [];
                    $scope.buscandoPersonas = false;
                    deferred.resolve([]);
                    return deferred.promise;
                }

                // Activar loading overlay
                $scope.buscandoPersonas = true;

                // Validar que el servicio esté disponible
                if (!certificarCrudService || typeof certificarCrudService.getPersonasForAutocomplete !== 'function') {
                    console.error('El servicio certificarCrudService no está disponible');
                    $scope.personas = [];
                    $scope.buscandoPersonas = false;
                    deferred.resolve([]);
                    return deferred.promise;
                }

                // Validar que $auth esté disponible
                if (!$auth || typeof $auth.getToken !== 'function') {
                    console.error('El servicio $auth no está disponible');
                    $scope.personas = [];
                    $scope.buscandoPersonas = false;
                    deferred.resolve([]);
                    return deferred.promise;
                }

                // Obtener el token
                var token = null;
                try {
                    token = $auth.getToken();
                } catch (e) {
                    console.error('Error al obtener el token:', e);
                    $scope.personas = [];
                    $scope.buscandoPersonas = false;
                    deferred.resolve([]);
                    return deferred.promise;
                }

                // Llamar al servicio con un pequeño delay para evitar problemas de timing
                $timeout(function () {
                    try {
                        var prom = certificarCrudService.getPersonasForAutocomplete(token, trimmedQuery);

                        // Validar que retorne una promesa válida
                        if (!prom || typeof prom !== 'object' || typeof prom.then !== 'function') {
                            console.error('El servicio no retornó una promesa válida:', prom);
                            $scope.personas = [];
                            $scope.buscandoPersonas = false;
                            deferred.resolve([]);
                            return;
                        }

                        // Manejar la promesa
                        prom.then(function (response) {
                            $scope.buscandoPersonas = false;
                            try {
                                if (response && response.data) {
                                    var data = angular.fromJson(response.data);
                                    $scope.personas = Array.isArray(data) ? data : [];
                                    // Forzar actualización de Angular para que el autocomplete muestre los resultados
                                    if (!$scope.$$phase) {
                                        $scope.$apply(function () {
                                            deferred.resolve($scope.personas);
                                        });
                                    } else {
                                        deferred.resolve($scope.personas);
                                    }
                                } else {
                                    $scope.personas = [];
                                    deferred.resolve([]);
                                }
                            } catch (e) {
                                console.error('Error al procesar la respuesta:', e);
                                $scope.personas = [];
                                $scope.buscandoPersonas = false;
                                deferred.resolve([]);
                            }
                        }, function (error) {
                            $scope.buscandoPersonas = false;
                            $scope.personas = [];
                            console.error('Error al buscar personas:', error);
                            deferred.resolve([]);
                        });
                    } catch (e) {
                        console.error('Error al llamar al servicio:', e);
                        $scope.personas = [];
                        $scope.buscandoPersonas = false;
                        deferred.resolve([]);
                    }
                }, 0);

                return deferred.promise;

            } catch (e) {
                $scope.buscandoPersonas = false;
                $scope.personas = [];
                console.error('Excepción en querySearch:', e);
                deferred.resolve([]);
                return deferred.promise;
            }
        }


        $scope.cargarDesdeArchivo = function () {
            if ($scope.sitio == "si") {
                // Si intenta usar cámara sin HTTPS, sugerir usar archivo
                if (!$scope.esHTTPS) {
                    $timeout(function () {
                        messageBoxComunService.showDialog(null, null,
                            'La cámara web requiere una conexión segura (HTTPS). Por favor, seleccione la opción "Desde Archivo" para cargar una imagen manualmente.',
                            null, 'alert');
                        // Cambiar automáticamente a "Desde Archivo" si no hay HTTPS
                        $scope.sitio = 'no';
                        $scope.mostrarCamara = false;
                        var canvas = document.querySelector('#snapshotCargar');
                        if (canvas) {
                            var ctx = canvas.getContext('2d');
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                            ctx.font = 'italic 18px Arial';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            ctx.fillStyle = 'red';
                            ctx.fillText('Seleccione el archivo que desea Cargar!', 200, 100);
                        }
                        if (!$scope.$$phase) $scope.$apply();
                    });
                    return;
                }
                $scope.mostrarCamara = true;
                $scope.url = "";
                // Solo limpiar imagen cuando cambiamos de "Desde Archivo" a "Cámara Web"
                $scope.imagenCargada = false;
            } else {
                // Cuando cambiamos a "Desde Archivo", NO limpiar imagenCargada para mantener la imagen cargada
                $scope.snapshotData = null;
                $scope.mostrarCamara = false;
                var canvas = document.querySelector('#snapshotCargar');
                if (canvas) {
                    var ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.font = 'italic 18px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = 'red';
                    ctx.fillText('Seleccione el archivo que desea Cargar!', 200, 100);
                }
            }
        }




        $scope.uploadFiles = function (file, errFiles) {
            $scope.f = file;
            $scope.errFile = errFiles && errFiles[0];
            var canvas = document.querySelector('#snapshotCargar');
            var ctx = canvas.getContext('2d');
            var img = new Image;

            // Manejo de errores de ng-file-upload
            if (errFiles && errFiles.length > 0) {
                var errorMsg = 'Error al cargar el archivo: ';
                if (errFiles[0].$error === 'maxSize') {
                    errorMsg += 'El archivo es muy grande. Máximo permitido: 1MB.';
                } else if (errFiles[0].$error === 'maxHeight') {
                    errorMsg += 'La imagen es muy alta. Máximo permitido: 1000px.';
                } else {
                    errorMsg += errFiles[0].$error || 'Error desconocido';
                }
                messageBoxComunService.showDialog(null, null, errorMsg, null, 'alert');
                $scope.imagenCargada = false;
                if (!$scope.$$phase) $scope.$apply();
                return;
            }

            // Validar que el archivo existe y es válido
            if (!file || file.$error || file.size === 0) {
                // Limpiar el estado si no hay archivo válido
                $scope.modelo.url = '';
                $scope.imagenCargada = false;
                if (canvas) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
                return;
            }

            // Validar tipo de archivo
            if (!file.type || !file.type.match('image.*')) {
                messageBoxComunService.showDialog(null, null, 'El archivo seleccionado no es una imagen válida. Por favor, seleccione un archivo de imagen (JPG, PNG, etc.).', null, 'alert');
                return;
            }

            // Previsualizar la imagen localmente antes de subirla
            if (file && file.type && file.type.match('image.*')) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $timeout(function () {
                        var previewImg = new Image();
                        previewImg.onload = function () {
                            if (canvas) {
                                canvas.width = 400;
                                canvas.height = 300;
                                ctx.clearRect(0, 0, canvas.width, canvas.height);
                                ctx.drawImage(previewImg, 0, 0, previewImg.width, previewImg.height, 0, 0, 400, 300);
                            }

                            // Guardar snapshotData para previsualización local
                            // PERO NO establecer imagenCargada = true hasta que se confirme la carga desde el servidor
                            $scope.modelo.snapshotData = e.target.result;
                            // NO establecer imagenCargada aquí - se establecerá cuando la imagen se cargue desde el servidor
                            $scope.imagenCargada = false;

                            console.log('Previsualización local cargada - esperando confirmación del servidor');
                            console.log('modelo.snapshotData:', $scope.modelo.snapshotData ? 'existe' : 'no existe');

                            // Forzar actualización de Angular
                            $timeout(function () {
                                $scope.$apply();
                            }, 0);
                        };
                        previewImg.onerror = function () {
                            messageBoxComunService.showDialog(null, null, 'No se pudo cargar la imagen. El archivo puede estar corrupto o no es compatible.', null, 'alert');
                            $scope.imagenCargada = false;
                            if (!$scope.$$phase) $scope.$apply();
                        };
                        previewImg.src = e.target.result;
                    }, 0);
                };
                reader.onerror = function () {
                    messageBoxComunService.showDialog(null, null, 'Error al leer el archivo. Por favor, intente nuevamente.', null, 'alert');
                    $scope.imagenCargada = false;
                    if (!$scope.$$phase) $scope.$apply();
                };
                reader.readAsDataURL(file);
            } else {
                $scope.imagenCargada = false;
                if (!$scope.$$phase) $scope.$apply();
            }

            // Validar que idpersona existe antes de subir
            if (!$scope.modelo || !$scope.modelo.idpersona) {
                messageBoxComunService.showDialog(null, null, 'Error: No se ha seleccionado una persona. Por favor, primero busque y seleccione una persona en la pestaña "Información PCD".', null, 'alert');
                $scope.imagenCargada = false;
                if (canvas) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
                return;
            }

            // Enviar siempre idpersona en el form-data
            file.upload = Upload.upload({
                url: config.host + '/certificar/upload/image/' + $scope.modelo.idpersona,
                data: {
                    file: file,
                    idpersona: $scope.modelo.idpersona
                }
            });

            file.upload.then(function (response) {
                $timeout(function () {
                    // Validar que la respuesta tenga la estructura correcta
                    if (!response || !response.data || !response.data.ruta || !response.data.nombrearchivo) {
                        console.error('Respuesta del servidor inválida:', response);
                        messageBoxComunService.showDialog(null, null, 'Error: El servidor no retornó la información de la imagen correctamente. Intente nuevamente.', null, 'alert');
                        $scope.imagenCargada = false;
                        $scope.modelo.url = '';
                        if (canvas) {
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                        }
                        if (!$scope.$$phase) $scope.$apply();
                        return;
                    }

                    file.result = response.data;

                    // Si la ruta ya es absoluta, usarla tal cual
                    var ruta = response.data.ruta;
                    // Construir la URL completa de la imagen
                    var imgUrl = null;
                    if (ruta && !ruta.startsWith('http')) {
                        // Extraer solo el dominio base (sin /api/v1 o /api)
                        var hostUrl = config.host;
                        if (!hostUrl.startsWith('http://') && !hostUrl.startsWith('https://')) {
                            hostUrl = 'http://' + hostUrl;
                        }

                        // Remover /api/v1 o /api del final de config.host si existe
                        var hostBase = hostUrl.replace(/\/api\/v1\/?$/, '').replace(/\/api\/?$/, '');

                        // Si la ruta empieza con "api/", remover ese prefijo
                        var rutaSinApi = ruta;
                        if (ruta.startsWith('api/')) {
                            rutaSinApi = ruta.substring(4); // Remover "api/" del inicio
                        }

                        // Construir la URL: dominio + ruta sin prefijo api/
                        // Asegurarse de que no haya doble slash
                        var separador = rutaSinApi.startsWith('/') ? '' : '/';
                        imgUrl = hostBase + separador + rutaSinApi;
                    } else if (ruta && ruta.startsWith('http')) {
                        // Si ya es absoluta, usarla tal cual
                        imgUrl = ruta;
                    } else {
                        console.error('No se recibió una ruta válida del servidor');
                        messageBoxComunService.showDialog(null, null, 'Error: No se recibió una ruta válida de la imagen del servidor.', null, 'alert');
                        $scope.imagenCargada = false;
                        $scope.modelo.url = '';
                        if (canvas) {
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                        }
                        if (!$scope.$$phase) $scope.$apply();
                        return;
                    }

                    console.log('Intentando cargar imagen desde el servidor:', imgUrl);
                    console.log('Response data completo:', response.data);
                    console.log('Config host original:', config.host);
                    console.log('Ruta recibida:', ruta);
                    console.log('Host base extraído (sin /api/v1 y sin /api):', hostBase);

                    // Configurar los manejadores de eventos ANTES de asignar src
                    img.onload = function () {
                        try {
                            canvas.width = 400;
                            canvas.height = 300;
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                            ctx.drawImage(img, 0, 0, img.width, img.height, 0, 0, 400, 300);
                            $scope.imagenCargada = true;
                            $scope.modelo.url = response.data.nombrearchivo;
                            console.log('Imagen cargada correctamente desde el servidor');
                            if (!$scope.$$phase) $scope.$apply();
                        } catch (e) {
                            console.error('Error al dibujar la imagen en el canvas:', e);
                            messageBoxComunService.showDialog(null, null, 'Error al procesar la imagen. Intente con otra imagen.', null, 'alert');
                            $scope.imagenCargada = false;
                            $scope.modelo.url = '';
                            if (!$scope.$$phase) $scope.$apply();
                        }
                    };

                    img.onerror = function () {
                        console.error('Error al cargar la imagen desde el servidor');
                        console.error('URL intentada:', imgUrl);
                        console.error('Response data:', response.data);
                        messageBoxComunService.showDialog(null, null, 'No se pudo cargar la imagen desde el servidor. Verifique la conexión e intente nuevamente.', null, 'alert');
                        $scope.imagenCargada = false;
                        $scope.modelo.url = '';
                        if (canvas) {
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                        }
                        if (!$scope.$$phase) $scope.$apply();
                    };

                    // Intentar cargar la imagen desde el servidor
                    // NOTA: Si el servidor soporta CORS, podemos usar crossOrigin
                    // Por ahora intentamos sin crossOrigin primero
                    try {
                        img.src = imgUrl;
                    } catch (e) {
                        console.error('Excepción al intentar cargar imagen:', e);
                        messageBoxComunService.showDialog(null, null, 'Error al procesar la imagen del servidor. Intente nuevamente.', null, 'alert');
                        $scope.imagenCargada = false;
                        $scope.modelo.url = '';
                        if (canvas) {
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                        }
                        if (!$scope.$$phase) $scope.$apply();
                    }
                });
            }, function (response) {
                var errorMsg = 'Error al subir la imagen: ';
                if (response && response.status > 0) {
                    if (response.data && typeof response.data === 'object') {
                        // Si response.data es un objeto, intentar extraer el mensaje de error
                        if (response.data.message) {
                            errorMsg += response.data.message;
                        } else if (response.data.error) {
                            errorMsg += response.data.error;
                        } else {
                            errorMsg += response.status + ': ' + JSON.stringify(response.data);
                        }
                    } else {
                        errorMsg += response.status + ': ' + (response.data || 'Error desconocido');
                    }
                } else {
                    errorMsg += 'No se pudo conectar con el servidor. Verifique su conexión a internet e intente nuevamente.';
                }
                console.error('Error al subir imagen:', response);
                messageBoxComunService.showDialog(null, null, errorMsg, null, 'alert');
                // Limpiar el estado si hubo error en la subida
                $scope.modelo.url = '';
                $scope.imagenCargada = false;
                if (canvas) {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
                if (!$scope.$$phase) $scope.$apply();
            }, function (evt) {
                file.progress = Math.min(100, parseInt(100.0 *
                    evt.loaded / evt.total));
            });
        }


        function preLoadImage() {
            var promises = [];

            function loadImage(src) {
                return $q(function (resolve, reject) {
                    // Si ya es una data URL (base64), convertirla directamente
                    if (src && src.startsWith('data:image')) {
                        var base64Data = src.replace(/^data:image\/(png|jpg|jpeg);base64,/, '');
                        resolve(base64Data);
                        return;
                    }

                    // Si es una URL HTTP, SIEMPRE usar crossOrigin para evitar "tainted canvas"
                    var image = new Image();
                    var loaded = false;

                    // Para URLs HTTP, configurar crossOrigin ANTES de asignar src
                    if (src && (src.startsWith('http://') || src.startsWith('https://'))) {
                        image.crossOrigin = "Anonymous";
                        console.log('Cargando imagen con crossOrigin:', src);
                    }

                    image.onload = function () {
                        if (loaded) return;
                        loaded = true;
                        try {
                            var canvas = document.createElement('canvas');
                            canvas.width = this.naturalWidth;
                            canvas.height = this.naturalHeight;
                            var ctx = canvas.getContext('2d');
                            ctx.drawImage(this, 0, 0);
                            var base64Data = canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, '');
                            console.log('Imagen convertida exitosamente a base64');
                            resolve(base64Data);
                        } catch (e) {
                            console.error('Error al convertir imagen a base64:', e);
                            console.error('URL de la imagen:', src);
                            reject(e);
                        }
                    };

                    image.onerror = function (e) {
                        if (loaded) return;
                        loaded = true;
                        console.error('Error al cargar imagen desde:', src);
                        console.error('crossOrigin configurado:', image.crossOrigin);
                        reject(e);
                    };

                    // Asignar src después de configurar crossOrigin
                    image.src = src;
                });
            }

            if (!$scope.images || $scope.images.length === 0) {
                console.error('No hay imágenes para cargar');
                return $q.reject(new Error('No hay imágenes para cargar'));
            }

            console.log('Cargando imágenes:', $scope.images);
            $scope.images.forEach(function (src, index) {
                promises.push(loadImage(src).catch(function (error) {
                    console.error('Error al cargar imagen ' + index + ':', src, error);
                    // Retornar un placeholder o re-lanzar el error
                    throw error;
                }));
            });

            return $q.all(promises).then(function (results) {
                console.log('Todas las imágenes cargadas exitosamente');
                $scope.results = results;
                return results;
            }).catch(function (error) {
                console.error('Error al cargar una o más imágenes:', error);
                messageBoxComunService.showDialog(null, null, 'Error al cargar las imágenes para el PDF. Verifique que las imágenes estén disponibles en el servidor.', null, 'alert');
                throw error;
            });
        }

        // Construye el docDefinition del carnet usando la misma plantilla para emisión y reimpresión
        function buildCarnetDoc(response, carnet, fechaEmisionTxt, fechaVencimientoTxt, frontImg, backImg, tableBody, alergiaTxt, sangreTxt, etniaTxt) {
            var contentNodes = [];
            if (frontImg) {
                contentNodes.push({ image: 'front', width: 240, height: 155, margin: [0, 0] });
            }
            contentNodes.push({
                columns: [
                    { image: 'data:image/png;base64,' + response[0], width: 65, height: 65, absolutePosition: { x: 5, y: 15 } },
                    {
                        stack: [
                            { text: 'N° D- ' + carnet.id, absolutePosition: { x: 165, y: 15 }, width: 250, style: { bold: false, fontSize: 8, color: 'black' } },
                            { text: 'NOMBRES: ' + carnet.nombres, absolutePosition: { x: 90, y: 50 }, width: 250, style: { bold: true, fontSize: 6 } },
                            { text: 'APELLIDOS: ' + carnet.apellidos, absolutePosition: { x: 90, y: 60 }, width: 250, style: { bold: true, fontSize: 6 } },
                            { text: carnet.documento + ' ' + carnet.cedula, absolutePosition: { x: 90, y: 70 }, width: 250, style: { bold: true, fontSize: 6 } },
                            { text: 'FECHA DE NACIMIENTO: ' + carnet.fechaNac, absolutePosition: { x: 90, y: 80 }, width: 300, style: { bold: false, fontSize: 6 } },
                            { text: 'SEXO: ' + carnet.sexo, absolutePosition: { x: 90, y: 90 }, width: 250, style: { bold: false, fontSize: 6 } },
                            { text: 'TELÉFONO:' + carnet.telefono, absolutePosition: { x: 150, y: 90 }, width: 65, style: { bold: false, fontSize: 6 } },
                            {
                                alignment: 'justify',
                                columns: [
                                    { text: 'FECHA EMISIÖN:\n' + fechaEmisionTxt, absolutePosition: { x: 90, y: 100 }, width: 65, style: { bold: false, fontSize: 6 } },
                                    { text: 'FECHA VENC.:\n' + fechaVencimientoTxt, absolutePosition: { x: 150, y: 100 }, width: 65, style: { bold: false, fontSize: 6 } },
                                ]
                            },
                        ],
                    }
                ]
            });
            if (backImg) {
                contentNodes.push({ image: 'back', width: 240, height: 155, margin: [0, 0], pageBreak: 'before' });
            } else {
                contentNodes.push({ text: ' ', pageBreak: 'before' });
            }
            contentNodes.push({
                alignment: 'justify',
                columns: [
                    { image: 'data:image/png;base64,' + response[1], width: 65, height: 65, absolutePosition: { x: 5, y: 60 } },
                    {
                        width: 70,
                        absolutePosition: { x: 80, y: 25 },
                        stack: [
                            {
                                style: 'superMargin',
                                table: {
                                    headerRows: 1,
                                    widths: [45, 50, 30],
                                    body: tableBody || []
                                },
                                layout: 'headerLineOnly'
                            },
                        ]
                    },
                    {
                        alignment: 'justify',
                        columns: [
                            { text: 'Alergia a: ' + (alergiaTxt || 'Ningún Componente'), absolutePosition: { x: 80, y: 100 }, width: 120, style: { bold: false, fontSize: 7 } },
                            { text: 'Grupo Sanguineo: ' + (sangreTxt || ''), absolutePosition: { x: 80, y: 110 }, width: 90, style: { bold: false, fontSize: 7 } },
                        ]
                    },
                    {
                        alignment: 'left',
                        columns: [
                            { text: etniaTxt || '', absolutePosition: { x: 80, y: 120 }, width: 400, style: { bold: false, fontSize: 7 } },
                        ]
                    },
                ],
            });

            return {
                content: contentNodes,
                styles: {
                    tituloposterior: {
                        fontSize: 12,
                        bold: true,
                        alignment: 'left',
                        margin: [110, 0, 0, 0]
                    },
                    titulofrente: {
                        fontSize: 12,
                        bold: true,
                        alignment: 'left',
                        margin: [80, 0, 0, 0]
                    },
                    subheader: {
                        fontSize: 14,
                        alignment: 'left',
                        margin: [0, 0, 0, 0]

                    },
                    superMargin: {
                        margin: [0, 0, 0, 0],
                        fontSize: 10
                    },
                    tableHeader: {
                        width: [20],
                        fontSize: 10,
                        bold: true,
                        alignment: 'center',
                    },

                },
                defaultStyle: {
                    columnGap: 1
                },
                pageSize: 'Letter',
                pageOrientation: 'landscape',
                pageMargins: [0, 0, 5, 5],
                images: (function () {
                    var imgs = {};
                    if (frontImg) imgs.front = frontImg;
                    if (backImg) imgs.back = backImg;
                    return imgs;
                })()
            };
        }




        $scope.downloadPDF = function (boton) {
            // Validar que existan los datos necesarios
            if (!$scope.modelo || !$scope.modelo.url) {
                messageBoxComunService.showDialog(null, null, 'Error: No se encontró la imagen del certificado. Por favor, guarde el certificado nuevamente.', null, 'alert');
                return;
            }

            if (!$scope.modelo.qr_base64) {
                messageBoxComunService.showDialog(null, null, 'Error: No se encontró el código QR. Por favor, guarde el certificado nuevamente.', null, 'alert');
                return;
            }

            $scope.images = [];

            // Si snapshotData tiene base64, usarlo directamente (evita CORS entre dominios)
            if ($scope.modelo.snapshotData && $scope.modelo.snapshotData.startsWith('data:image')) {
                $scope.images.push($scope.modelo.snapshotData);
            } else {
                // Fallback: construir URL HTTP para la imagen del servidor
                var currentProtocol = window.location.protocol;
                var baseUrl = config.host;
                if (!baseUrl.startsWith('http://') && !baseUrl.startsWith('https://')) {
                    if (baseUrl.includes('web.conapdis.gob.ve')) {
                        baseUrl = 'https://' + baseUrl;
                    } else {
                        baseUrl = currentProtocol + '//' + baseUrl;
                    }
                } else {
                    if (baseUrl.includes('web.conapdis.gob.ve')) {
                        baseUrl = baseUrl.replace('http://', 'https://');
                    } else if (currentProtocol === 'http:' && baseUrl.startsWith('https://')) {
                        baseUrl = baseUrl.replace('https://', 'http://');
                    } else if (currentProtocol === 'https:' && baseUrl.startsWith('http://')) {
                        baseUrl = baseUrl.replace('http://', 'https://');
                    }
                }
                if (baseUrl.endsWith('/')) baseUrl = baseUrl.slice(0, -1);
                var hostBase = baseUrl.replace(/\/api\/v1\/?$/, '').replace(/\/api\/?$/, '');

                if ($scope.modelo.url && $scope.modelo.url.startsWith('http')) {
                    var imageUrl = $scope.modelo.url;
                    if (imageUrl.includes('web.conapdis.gob.ve')) {
                        imageUrl = imageUrl.replace('http://', 'https://');
                    } else if (currentProtocol === 'http:' && imageUrl.startsWith('https://')) {
                        imageUrl = imageUrl.replace('https://', 'http://');
                    } else if (currentProtocol === 'https:' && imageUrl.startsWith('http://')) {
                        imageUrl = imageUrl.replace('http://', 'https://');
                    }
                    $scope.images.push(imageUrl);
                } else {
                    var imageUrl = hostBase + '/storage/uploads/pcd/' + $scope.modelo.url;
                    $scope.images.push(imageUrl);
                }
            }
            $scope.images.push('data:image/png;base64,' + $scope.modelo.qr_base64);
            console.log('URLs de imágenes para PDF:', $scope.images);
            var promise = preLoadImage();
            promise.then(function (response) {
                if (!response || response.length < 2) {
                    console.error('No se recibieron suficientes imágenes:', response);
                    messageBoxComunService.showDialog(null, null, 'Error: No se pudieron cargar todas las imágenes necesarias para el PDF.', null, 'alert');
                    return;
                }
                // Normalizar campos para evitar 'undefined' en el carnet/PDF
                var carnet = {
                    id: ($scope.modelo.idcertificado || '').toString(),
                    nombres: ($scope.nombres || '').toString(),
                    apellidos: ($scope.apellidos || '').toString(),
                    documento: ($scope.documento || '').toString(),
                    cedula: ($scope.cedula || '').toString(),
                    fechaNac: ($scope.fechancimiento || '').toString(),
                    sexo: ($scope.sexo || '').toString(),
                    telefono: ($scope.telefono || '').toString()
                };
                var fechaEmisionTxt = '';
                var fechaVencimientoTxt = '';
                try { fechaEmisionTxt = $filter('date')($scope.modelo.fechaemision.toDate(), "dd/MM/y"); } catch (e) { fechaEmisionTxt = ''; }
                try { fechaVencimientoTxt = $filter('date')($scope.modelo.fechavencimiento.toDate(), "dd/MM/y"); } catch (e) { fechaVencimientoTxt = ''; }
                var frontImg = (typeof config !== 'undefined' && config.front) ? config.front : null;
                var backImg = (typeof config !== 'undefined' && config.back) ? config.back : null;
                // Construcción idéntica a reimpresión para evitar diferencias
                var dd = {
                    content: [
                        { image: 'front', width: 240, height: 155, margin: [0, 0] },
                        {
                            columns: [
                                { image: 'data:image/png;base64,' + response[0], width: 65, height: 65, absolutePosition: { x: 5, y: 15 } },
                                {
                                    stack: [
                                        { text: 'N° D-' + ($scope.modelo.idcertificado || ''), absolutePosition: { x: 165, y: 15 }, width: 250, style: { bold: false, fontSize: 8, color: 'black' } },
                                        { text: 'NOMBRES: ' + ($scope.nombres || ''), absolutePosition: { x: 90, y: 50 }, width: 250, style: { bold: true, fontSize: 6 } },
                                        { text: 'APELLIDOS: ' + ($scope.apellidos || ''), absolutePosition: { x: 90, y: 60 }, width: 250, style: { bold: true, fontSize: 6 } },
                                        { text: ($scope.documento || '') + ' ' + ($scope.cedula || ''), absolutePosition: { x: 90, y: 70 }, width: 250, style: { bold: true, fontSize: 6 } },
                                        { text: 'FECHA DE NACIMIENTO: ' + ($scope.fechancimiento || ''), absolutePosition: { x: 90, y: 80 }, width: 300, style: { bold: false, fontSize: 6 } },
                                        { text: 'SEXO: ' + ($scope.sexo || ''), absolutePosition: { x: 90, y: 90 }, width: 250, style: { bold: false, fontSize: 6 } },
                                        { text: 'TELÉFONO:' + ($scope.telefono || ''), absolutePosition: { x: 150, y: 90 }, width: 65, style: { bold: false, fontSize: 6 } },
                                        {
                                            alignment: 'justify',
                                            columns: [
                                                { text: 'FECHA EMISIÓN:\n' + $filter('date')(moment($scope.modelo.fechaemision, "DD/MM/YYYY").toDate(), "dd/MM/y"), absolutePosition: { x: 90, y: 100 }, width: 65, style: { bold: false, fontSize: 6 } },
                                                { text: 'FECHA VENC.:\n' + $filter('date')(moment($scope.modelo.fechavencimiento, "DD/MM/YYYY").toDate(), "dd/MM/y"), absolutePosition: { x: 150, y: 100 }, width: 65, style: { bold: false, fontSize: 6 } },
                                            ]
                                        },
                                    ],
                                }
                            ]
                        },
                        { image: 'back', width: 240, height: 155, margin: [0, 0], pageBreak: 'before' },
                        {
                            alignment: 'justify',
                            columns: [
                                { image: 'data:image/png;base64,' + response[1], width: 65, height: 65, absolutePosition: { x: 5, y: 60 } },
                                {
                                    width: 70,
                                    absolutePosition: { x: 80, y: 25 },
                                    stack: [
                                        {
                                            style: 'superMargin',
                                            table: {
                                                headerRows: 1, widths: [45, 50, 30],
                                                body: $scope.buildTableBodyPvc(response)
                                            },
                                            layout: 'headerLineOnly'
                                        },
                                    ]
                                },
                                {
                                    alignment: 'justify',
                                    columns: [
                                        { text: 'Alergia a: ' + (($scope.alergia) ? $scope.alergia : 'Ningún Componente'), absolutePosition: { x: 80, y: 100 }, width: 120, style: { bold: false, fontSize: 7 } },
                                        { text: 'Grupo Sanguineo: ' + ($scope.TipoSangre || ''), absolutePosition: { x: 80, y: 110 }, width: 90, style: { bold: false, fontSize: 7 } },
                                    ]
                                },
                                {
                                    alignment: 'left',
                                    columns: [
                                        { text: ($scope.etnia || ''), absolutePosition: { x: 80, y: 120 }, width: 400, style: { bold: false, fontSize: 7 } },
                                    ]
                                },
                            ],
                        },
                    ],
                    styles: {
                        tituloposterior: { fontSize: 12, bold: true, alignment: 'left', margin: [110, 0, 0, 0] },
                        titulofrente: { fontSize: 12, bold: true, alignment: 'left', margin: [80, 0, 0, 0] },
                        subheader: { fontSize: 14, alignment: 'left', margin: [0, 0, 0, 0] },
                        superMargin: { margin: [0, 0, 0, 0], fontSize: 10 },
                        tableHeader: { width: [20], fontSize: 10, bold: true, alignment: 'center' },
                    },
                    defaultStyle: { columnGap: 1 },
                    pageSize: 'Letter',
                    pageOrientation: 'landscape',
                    pageMargins: [0, 0, 5, 5],
                    images: {
                        front: frontImg || config.front,
                        back: backImg || config.back,
                    }
                };
                if (boton == "pdf") {
                    pdfMake.createPdf(dd).download();
                } else if (boton == "print") {
                    pdfMake.createPdf(dd).print();
                } else if (boton == "preview") {
                    pdfMake.createPdf(dd).open();
                }

                // $scope.downloadEmail();
            }).catch(function (error) {
                console.error('Error al generar PDF:', error);
                messageBoxComunService.showDialog(null, null, 'Error al generar el PDF. Verifique la consola del navegador para más detalles.', null, 'alert');
            });
        };


        $scope.buildTableBodyPvc = function (response) {
            var body = [];
            var dataRow = [];
            body.push([{ text: 'Discapacidad', style: { fontSize: 6, alignment: 'center' } }, { text: 'Específica', style: { fontSize: 6, alignment: 'center' } }, { text: 'Grado', style: { fontSize: 6, alignment: 'center' } }]);
            angular.forEach($scope.modelo.discapacidades, function (value, key) {
                dataRow = [
                    { text: value.general, style: { fontSize: 6, alignment: 'center' } },
                    { text: value.especifica, style: { fontSize: 6, alignment: 'center' } },
                    { text: value.valorGradosDiscapacidades, style: { fontSize: 6, alignment: 'center' } }
                ];

                body.push(dataRow);
            });
            return body;
        }






        $scope.buildTableBody = function (response) {
            var body = [];
            var dataRow = [];
            body.push([{ text: 'Discapacidad', style: { fontSize: 7, alignment: 'center' } }, { text: 'Específica', style: { fontSize: 7, alignment: 'center' } }, { text: 'Grado', style: { fontSize: 7, alignment: 'center' } }]);
            angular.forEach($scope.modelo.discapacidades, function (value, key) {
                dataRow = [
                    { text: value.TipoDiscapacidad, style: { fontSize: 7, alignment: 'center' } },
                    { text: value.especifica, style: { fontSize: 7, alignment: 'center' } },
                    { text: value.valorGradosDiscapacidades, style: { fontSize: 7, alignment: 'center' } }

                ];

                body.push(dataRow);
            });
            return body;
        }

        $scope.getDataUri = function (url) {
            var deferred = $q.defer();
            var image = new Image();
            var canvas = document.createElement('canvas');
            image.onload = function () {
                canvas.width = this.naturalWidth; // or 'width' if you want a special/scaled size
                canvas.height = this.naturalHeight; // or 'height' if you want a special/scaled size
                canvas.getContext('2d').drawImage(this, 0, 0);
                deferred.resolve(canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, ''));
            };
            image.src = url;
            return deferred.promise;
        }


    }]).controller('certificadoReimpresionCtrl1', ['$auth', '$location', '$rootScope', 'certificarCrudService', '$scope',
        'messageBoxComunService', '$cookieStore', 'loginCrudService',
        'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'personaCrudService', 'Upload', 'config', '$base64', '$routeParams',
        function ($auth, $location, $rootScope,
            certificarCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, personaCrudService, Upload, config, $base64, $routeParams) {
            // Refactor: eliminamos uso de _video / channel para snapshots
            var patData = null;

            $scope.data = null;
            $scope.selectedItem = null;
            $scope.searchText = null;
            $scope.sitioReimpresion = "no";
            $scope.mostrarCamara = true;
            $scope.validaCertificadoExiste = false;
            $scope.botonSuccesVisible = true;
            $scope.imagenCargada = false;
            $scope.personaReimpresion = [];
            $scope.desActivarTabFoto = true;
            $scope.desBotonSiguiente = true;
            $scope.enabledBotonCamara = true;

            $scope.setModelo = function () {
                $scope.modelo = {
                    idcertificado: '',
                    autocompleteField: '',
                    jornada: $cookieStore.get('idJornada'),
                    id: '',
                    snapshotData: '',
                    medico: '',
                    historiamedica: '',
                    folio: '',
                    fechaemision: '',
                    fechavencimiento: '',
                    discapacidades: [],
                    url: '',
                    registromedico: '',
                    idpersona: '',
                    presidente: '',
                    motivo: ''
                };
            }

            $scope.setModelo();

            $scope.onActivarTabFoto = function (me) {
                $scope.tabIndex = 1;
                $scope.desActivarTabFoto = false;
            }


            $scope.patOpts = { x: 0, y: 0, w: 25, h: 25 };

            // Nueva integración con webcam-capture
            $scope.webcamError = null;
            $scope.fotoTomada = function (dataUri) {
                var canvas = document.querySelector('#snapshot');
                if (canvas) {
                    var ctx = canvas.getContext('2d');
                    var img = new Image();
                    img.onload = function () {
                        canvas.width = img.width;
                        canvas.height = img.height;
                        ctx.drawImage(img, 0, 0);
                    };
                    img.src = dataUri;
                }
                $scope.modelo.snapshotData = dataUri;
                $scope.imagenCargada = true;
            };
            $scope.errorCam = function (err) { $scope.webcamError = err; };
            $scope.confirmarFoto = function () { /* placeholder */ };


            $scope.loadFotoFromServerReimpresion = function ($strDataURI) {
                var imgFile = new Image();
                imgFile.crossOrigin = 'anonymous';
                imgFile.onload = function () {
                    try {
                        var tmpCanvas = document.createElement('canvas');
                        tmpCanvas.width = imgFile.naturalWidth || imgFile.width;
                        tmpCanvas.height = imgFile.naturalHeight || imgFile.height;
                        var tmpCtx = tmpCanvas.getContext('2d');
                        tmpCtx.drawImage(imgFile, 0, 0);
                        $scope.modelo.snapshotData = tmpCanvas.toDataURL('image/png');
                        $scope.imagenCargada = true;
                        if (!$scope.$$phase) { $scope.$apply(); }
                    } catch (e) {
                        $scope.modelo.snapshotData = "http://" + $strDataURI;
                        $scope.imagenCargada = true;
                        if (!$scope.$$phase) { $scope.$apply(); }
                    }
                    // Dibujar en el canvas visible si existe
                    var myCanvas = document.querySelector('#snapshot');
                    if (myCanvas) {
                        var ctx = myCanvas.getContext('2d');
                        myCanvas.width = 300;
                        myCanvas.height = 200;
                        ctx.clearRect(0, 0, myCanvas.width, myCanvas.height);
                        ctx.drawImage(imgFile, 0, 0, imgFile.width, imgFile.height, 0, 0, 300, 200);
                    }
                };
                imgFile.onerror = function () {
                    $scope.modelo.snapshotData = "http://" + $strDataURI;
                    $scope.imagenCargada = true;
                    if (!$scope.$$phase) { $scope.$apply(); }
                };
                imgFile.src = "http://" + $strDataURI;
            }


            /**
             * Redirect the browser to the URL given.
             * Used to download the image by passing a dataURL string
             */
            $scope.downloadSnapshot = function downloadSnapshot(dataURL) {
                window.location.href = dataURL;
            };

            // getVideoData eliminado; no se requiere con la directiva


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


            /**
             * This function could be used to send the image data
             * to a backend server that expects base64 encoded images.
             *
             * In this example, we simply store it in the scope for display.
             */
            var sendSnapshotToServer = function sendSnapshotToServer(imgBase64) {
                $scope.modelo.snapshotData = imgBase64;
                $scope.modelo.url = $scope.modelo.idpersona + ".png";

            };


            catalogoService.getMotivoReimpresion($auth.getToken()).then(function (response) {
                $scope.arrayMotivo = response.data;
            }).catch(function (err) {
                //console.log(err);
            });



            catalogoService.getPresidenteActual($auth.getToken()).then(function (response) {
                try {
                    if (response && Array.isArray(response.data) && response.data.length && response.data[0] && typeof response.data[0].nombre !== 'undefined') {
                        $scope.modelo.presidente = response.data[0].nombre;
                    } else {
                        $scope.modelo.presidente = '';
                    }
                } catch (e) {
                    $scope.modelo.presidente = '';
                }
            }).catch(function () {
                $scope.modelo.presidente = '';
            });

            $scope.fechaemision = moment();
            $scope.fechavencimiento = moment();
            $scope.fechavencimiento.add(10, 'years');
            $scope.modelo.fechavencimiento = $scope.fechavencimiento;
            $scope.modelo.fechaemision = moment();

            $scope.fechavencimiento = $filter('date')($scope.fechavencimiento.toDate(), "d/MM/y");
            $scope.fechaemision = $filter('date')($scope.fechaemision.toDate(), "d/MM/y");



            function SuccesSend(result) {

                angular.forEach(result, function (value, key) {
                    messageBoxComunService.showDialog(null, null, value.mensaje.msg, null, 'alert');
                    $scope.botonSuccesVisible = false;
                    $scope.enabledBotonCamara = false;

                });
            }

            function ErrorSend(error) {
                var cadenaMensaje = "<ul class='list-group'>"
                angular.forEach(error, function (value, key) {
                    cadenaMensaje += "<li class='list-group-item list-group-item-warning'>" + value.mensaje + "</li>";
                });
                cadenaMensaje += "</ul>"
                messageBoxComunService.showDialog(null, null, cadenaMensaje, null, 'alert');
            }


            $scope.onSubmit = function () {
                certificarCrudService.putDataCerticar($auth.getToken(), $scope.modelo).then(function (response) {
                    var result = angular.fromJson(response.data);
                    SuccesSend(result);
                }, function (data) {
                    var error = angular.fromJson(data.data);
                    ErrorSend(error);
                });

            }


            catalogoService.getMedicos($auth.getToken()).then(function (response) {
                $scope.arrayMedicos = response.data;
            }).catch(function (err) {
                //console.log(err);
            });

            catalogoService.getJornadas($auth.getToken()).then(function (response) {
                $scope.arrayJornadas = response.data;
            }).catch(function (err) {
                // console.log(err);
            });



            $scope.cargarDesdeArchivoReimpresion = function () {
                $scope.imagenCargada = false;

                if ($scope.sitioReimpresion == "si") {
                    $scope.mostrarCamara = true;
                    $scope.url = "";
                } else {
                    $scope.snapshotData = null;
                    $scope.mostrarCamara = false;
                    var canvas = document.querySelector('#snapshotCargar');
                    var ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.font = 'italic 18px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = 'red';  // a color name or by using rgb/rgba/hex values
                    ctx.fillText('Seleccione el archivo que desea Cargar!', 200, 100); // text and position
                }
            }




            $scope.uploadFiles = function (file, errFiles) {
                $scope.f = file;
                $scope.errFile = errFiles && errFiles[0];
                var canvas = document.querySelector('#snapshotCargar');
                var ctx = canvas.getContext('2d');
                var img = new Image;
                if (file) {
                    file.upload = Upload.upload({
                        url: config.host + '/certificar/upload/image/' + $scope.modelo.idpersona,
                        data: { file: file }
                    });
                    file.upload.then(function (response) {
                        $timeout(function () {
                            file.result = response.data;
                            img.onload = function () {
                                canvas.width = 400;
                                canvas.height = 300;
                                ctx.drawImage(img, 0, 0, img.width, img.height, 0, 0, 400, 300); // Or at whatever offset you like

                            };
                            img.src = 'http://' + config.host1 + "/" + response.data.ruta;
                            $scope.modelo.url = response.data.nombrearchivo;
                            $scope.imagenCargada = true;
                        });
                    }, function (response) {
                        if (response.status > 0)
                            $scope.errorMsg = response.status + ': ' + response.data;
                    }, function (evt) {
                        file.progress = Math.min(100, parseInt(100.0 *
                            evt.loaded / evt.total));
                    });
                }
            }


            function preLoadImage() {
                var promises = [];

                function loadImage(src) {
                    return $q(function (resolve, reject) {
                        // Si ya es una data URL (base64), convertirla directamente
                        if (src && src.startsWith('data:image')) {
                            var base64Data = src.replace(/^data:image\/(png|jpg|jpeg);base64,/, '');
                            resolve(base64Data);
                            return;
                        }

                        // Si es una URL HTTP, intentar cargarla
                        var image = new Image();
                        var loaded = false;

                        // Intentar primero sin crossOrigin
                        image.onload = function () {
                            if (loaded) return;
                            loaded = true;
                            try {
                                var canvas = document.createElement('canvas');
                                canvas.width = this.naturalWidth;
                                canvas.height = this.naturalHeight;
                                var ctx = canvas.getContext('2d');
                                ctx.drawImage(this, 0, 0);
                                var base64Data = canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, '');
                                resolve(base64Data);
                            } catch (e) {
                                console.error('Error al convertir imagen a base64:', e);
                                reject(e);
                            }
                        };

                        image.onerror = function (e) {
                            if (loaded) return;
                            console.error('Error al cargar imagen desde:', src);
                            // Si falla sin crossOrigin y es una URL HTTP, intentar con crossOrigin
                            if (src && src.startsWith('http') && !image.crossOrigin) {
                                console.log('Reintentando con crossOrigin...');
                                var image2 = new Image();
                                image2.crossOrigin = "Anonymous";
                                image2.onload = function () {
                                    try {
                                        var canvas = document.createElement('canvas');
                                        canvas.width = this.naturalWidth;
                                        canvas.height = this.naturalHeight;
                                        var ctx = canvas.getContext('2d');
                                        ctx.drawImage(this, 0, 0);
                                        var base64Data = canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, '');
                                        resolve(base64Data);
                                    } catch (e2) {
                                        console.error('Error al convertir imagen a base64 (con crossOrigin):', e2);
                                        reject(e2);
                                    }
                                };
                                image2.onerror = function (e2) {
                                    console.error('Error al cargar imagen con crossOrigin:', e2);
                                    reject(e2);
                                };
                                image2.src = src;
                            } else {
                                reject(e);
                            }
                        };

                        // Intentar cargar sin crossOrigin primero
                        image.src = src;
                    });
                }

                if (!$scope.images || $scope.images.length === 0) {
                    console.error('No hay imágenes para cargar');
                    return $q.reject(new Error('No hay imágenes para cargar'));
                }

                console.log('Cargando imágenes (reimpresión):', $scope.images);
                $scope.images.forEach(function (src, index) {
                    promises.push(loadImage(src).catch(function (error) {
                        console.error('Error al cargar imagen ' + index + ':', src, error);
                        throw error;
                    }));
                });

                return $q.all(promises).then(function (results) {
                    console.log('Todas las imágenes cargadas exitosamente (reimpresión)');
                    $scope.results = results;
                    return results;
                }).catch(function (error) {
                    console.error('Error al cargar una o más imágenes (reimpresión):', error);
                    messageBoxComunService.showDialog(null, null, 'Error al cargar las imágenes para el PDF. Verifique que las imágenes estén disponibles en el servidor.', null, 'alert');
                    throw error;
                });
            }


            $scope.downloadPDFother = function (boton) {
                // Validar que existan los datos necesarios
                if (!$scope.modelo || !$scope.modelo.url) {
                    messageBoxComunService.showDialog(null, null, 'Error: No se encontró la imagen del certificado. Por favor, guarde el certificado nuevamente.', null, 'alert');
                    return;
                }

                if (!$scope.modelo.qr_base64) {
                    messageBoxComunService.showDialog(null, null, 'Error: No se encontró el código QR. Por favor, guarde el certificado nuevamente.', null, 'alert');
                    return;
                }

                $scope.images = [];

                // Si snapshotData tiene base64, usarlo directamente (evita CORS entre dominios)
                if ($scope.modelo.snapshotData && $scope.modelo.snapshotData.startsWith('data:image')) {
                    $scope.images.push($scope.modelo.snapshotData);
                } else {
                    // Fallback: construir URL HTTP para la imagen del servidor
                    var baseUrl = config.host_base;
                    if (!baseUrl.startsWith('http://') && !baseUrl.startsWith('https://')) {
                        baseUrl = 'http://' + baseUrl;
                    }
                    if (baseUrl.endsWith('/')) baseUrl = baseUrl.slice(0, -1);
                    var hostBase = baseUrl.replace(/\/api\/v1\/?$/, '').replace(/\/api\/?$/, '');

                    if ($scope.modelo.url && $scope.modelo.url.startsWith('http')) {
                        $scope.images.push($scope.modelo.url);
                    } else {
                        var imageUrl = hostBase + '/storage/uploads/pcd/' + $scope.modelo.url;
                        $scope.images.push(imageUrl);
                    }
                }
                $scope.images.push('data:image/png;base64,' + $scope.modelo.qr_base64);

                console.log('URLs de imágenes para PDF (reimpresión):', $scope.images);
                var promise = preLoadImage();
                promise.then(function (response) {
                    if (!response || response.length < 2) {
                        console.error('No se recibieron suficientes imágenes (reimpresión):', response);
                        messageBoxComunService.showDialog(null, null, 'Error: No se pudieron cargar todas las imágenes necesarias para el PDF.', null, 'alert');
                        return;
                    }
                    // Normalizar campos para evitar 'undefined' en el carnet/PDF (reimpresión)
                    var carnet = {
                        id: ($scope.modelo.idcertificado || '').toString(),
                        nombres: ($scope.nombres || '').toString(),
                        apellidos: ($scope.apellidos || '').toString(),
                        documento: ($scope.documento || '').toString(),
                        cedula: ($scope.cedula || '').toString(),
                        fechaNac: ($scope.fechancimiento || '').toString(),
                        sexo: ($scope.sexo || '').toString(),
                        telefono: ($scope.telefono || '').toString()
                    };
                    var fechaEmisionTxt = '';
                    var fechaVencimientoTxt = '';
                    try { fechaEmisionTxt = $filter('date')($scope.modelo.fechaemision.toDate(), "dd/MM/y"); } catch (e) { fechaEmisionTxt = ''; }
                    try { fechaVencimientoTxt = $filter('date')($scope.modelo.fechavencimiento.toDate(), "dd/MM/y"); } catch (e) { fechaVencimientoTxt = ''; }
                    var frontImg2 = (typeof config !== 'undefined' && config.front) ? config.front : null;
                    var backImg2 = (typeof config !== 'undefined' && config.back) ? config.back : null;
                    var tableBody2 = $scope.buildTableBodyPvc(response);
                    var dd = buildCarnetDoc(
                        response,
                        carnet,
                        fechaEmisionTxt,
                        fechaVencimientoTxt,
                        frontImg2,
                        backImg2,
                        tableBody2,
                        ($scope.alergia || ''),
                        ($scope.TipoSangre || ''),
                        ($scope.etnia || '')
                    );
                    if (boton == "pdf") {
                        pdfMake.createPdf(dd).download();
                        //pdfMake.createPdf(dd).download();
                    } else if (boton == "print") {
                        pdfMake.createPdf(dd).print();
                    } else if (boton == "preview") {
                        pdfMake.createPdf(dd).open();
                    }

                    // $scope.downloadEmail();
                }).catch(function (error) {
                    console.error('Error al generar PDF (reimpresión):', error);
                    messageBoxComunService.showDialog(null, null, 'Error al generar el PDF. Verifique la consola del navegador para más detalles.', null, 'alert');
                });


            };


            $scope.buildTableBodyPvc = function (response) {
                var body = [];
                var dataRow = [];
                body.push([{ text: 'Discapacidad', style: { fontSize: 6, alignment: 'center' } }, { text: 'Específica', style: { fontSize: 6, alignment: 'center' } }, { text: 'Grado', style: { fontSize: 6, alignment: 'center' } }]);
                angular.forEach($scope.modelo.discapacidades, function (value, key) {
                    dataRow = [
                        { text: value.general, style: { fontSize: 6, alignment: 'center' } },
                        { text: value.especifica, style: { fontSize: 6, alignment: 'center' } },
                        { text: value.valorGradosDiscapacidades, style: { fontSize: 6, alignment: 'center' } }
                    ];

                    body.push(dataRow);
                });
                return body;
            }



            $scope.buildTableBody = function (response) {
                var body = [];
                var dataRow = [];
                body.push([{ text: 'Discapacidad', style: { fontSize: 7, alignment: 'center' } }, { text: 'Específica', style: { fontSize: 7, alignment: 'center' } }, { text: 'Grado', style: { fontSize: 7, alignment: 'center' } }]);
                angular.forEach($scope.modelo.discapacidades, function (value, key) {
                    dataRow = [
                        { text: value.TipoDiscapacidad, style: { fontSize: 7, alignment: 'center' } },
                        { text: value.especifica, style: { fontSize: 7, alignment: 'center' } },
                        { text: value.valorGradosDiscapacidades, style: { fontSize: 7, alignment: 'center' } }

                    ];

                    body.push(dataRow);
                });
                return body;
            }





            $scope.getDataUri = function (url) {
                var deferred = $q.defer();
                var image = new Image();
                var canvas = document.createElement('canvas');
                image.onload = function () {
                    canvas.width = this.naturalWidth; // or 'width' if you want a special/scaled size
                    canvas.height = this.naturalHeight; // or 'height' if you want a special/scaled size
                    canvas.getContext('2d').drawImage(this, 0, 0);
                    deferred.resolve(canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, ''));
                };
                image.src = url;
                return deferred.promise;
            }

            if (angular.isDefined($routeParams.id)) {
                var id = $routeParams.id;
                //$scope.modelo.idpersona=$routeParams.id;
                angular.element(function () {
                    certificarCrudService.getCertificadoByIdCertificado($auth.getToken(), id).then(function (response) {
                        angular.forEach(response.data, function (obj) {
                            $scope.modelo.idcertificado = obj.numeroCertificado;
                            $scope.modelo.medico = { "id": obj.codigoMedigo };
                            $scope.modelo.medico.registromedico = obj.RegistroMedico;
                            $scope.modelo.historiamedica = obj.numeroHistoriaMedica;
                            $scope.modelo.id = obj.id;
                            $scope.modelo.idpersona = obj.personaId;
                            $scope.documento = obj.documento;
                            //$scope.modelo.fechaemision=  obj.fechaVencimiento; 
                            //$scope.modelo.fechavencimiento=  obj.fechaEmision;
                            $scope.modelo.folio = obj.numeroFolio;
                            $scope.nombres = angular.uppercase(obj.Nombres);
                            $scope.cedula = obj.Cedula;
                            $scope.apellidos = angular.uppercase(obj.Apellidos);
                            $scope.sexo = angular.uppercase(obj.Sexo);
                            $scope.alergia = obj.Alergia;
                            $scope.etnia = obj.etnia;
                            $scope.TipoSangre = obj.TipoSangre || obj.tipoSangre || obj.tiposangre || '';
                            $scope.telefono = obj.telefono;
                            $scope.modelo.discapacidades = [];
                            $scope.fechancimiento = obj.FechaNacimiento;
                            $scope.loadFotoFromServerReimpresion(config.host1 + '/upload/fotos/' + obj.urlFoto);
                            $scope.modelo.url = obj.urlFoto;

                            certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(), obj.personaId).then(function (response) {
                                $scope.modelo.discapacidades = angular.fromJson(response.data);
                                $scope.discapacidadesRegistradas = false;
                            }, function (data) {
                                messageBoxComunService.showDialog(null, null, "La persona no tiene discapacidad asociada y no podrá emitir el certificado", null, 'alert');
                                $scope.discapacidadesRegistradas = true;
                                var error = angular.fromJson(data.data);
                            });
                        });
                    });
                });
            }

        }]).controller('certificadoIndexCtrl', ['$auth', '$location', '$rootScope', 'certificarCrudService', '$scope',
            'messageBoxComunService', '$cookieStore', 'loginCrudService',
            'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'personaCrudService', 'Upload', 'config', '$base64',
            function ($auth, $location, $rootScope,
                certificarCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, personaCrudService, Upload, config, $base64) {

                // Estado de carga para mostrar overlay
                $scope.isLoading = false;
                $scope.loadingMessage = 'Cargando certificados...';

                $scope.activarBotonEditar = false;


                loginCrudService.getLoginUserName($auth.getToken()).then(function (data) {
                    $rootScope.user = data.data.user;
                }).catch(function (error) {
                    console.warn('No se pudo cargar el usuario autenticado en reimpresion de certificados', error);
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

                // Variables para paginación server-side
                $scope.serverPage = 1;
                $scope.serverPageSize = 100; // Cantidad que trae del servidor
                $scope.totalServerRecords = 0;

                $scope.grid = {
                    enableRowSelection: true,
                    enableRowHeaderSelection: true,
                    useExternalPagination: true,
                    paginationPageSizes: [10, 25, 50],
                    paginationPageSize: 10,
                    // Normaliza datos para evitar 'undefined' en columnas
                    // Se asegura que exista 'numeroCertificado' por compatibilidad con diferentes APIs
                    // (backends pueden devolver 'Certificado', 'numero_certificado', etc.)

                    columnDefs: [
                        { field: 'Codigo', displayName: 'Código', width: 80 },
                        {
                            field: 'numeroCertificado',
                            displayName: 'Certificado',
                            width: 140,
                            cellTemplate: '<div class="ui-grid-cell-contents">{{ (row.entity.numeroCertificado || row.entity.Certificado || row.entity.certificado || row.entity.numero_certificado || row.entity.codigoCertificado || row.entity.Codigo) }}</div>'
                        },
                        { field: 'Cedula', displayName: 'Cédula', width: 100 },
                        { field: 'Nombres', displayName: 'Nombres', width: '*' },
                        { field: 'Apellidos', displayName: 'Apellidos', width: '*' }
                    ],
                    onRegisterApi: function (gridApi) {
                        $scope.gridApi = gridApi;

                        gridApi.selection.on.rowSelectionChanged($scope, function (row) {
                            $scope.selectedItem = row.entity;
                            $scope.activarBotonEditar = true;
                            $scope.activarBotonEliminar = true;
                        });

                        // Evento de paginación
                        gridApi.pagination.on.paginationChanged($scope, function (newPage, pageSize) {
                            // Calcular si necesitamos cargar más datos del servidor
                            var startRecord = (newPage - 1) * pageSize;
                            var endRecord = startRecord + pageSize;
                            var currentDataLength = $scope.grid.data ? $scope.grid.data.length : 0;

                            // Si necesitamos registros que no tenemos, cargar del servidor
                            if (endRecord > currentDataLength && currentDataLength < $scope.totalServerRecords) {
                                // Calcular qué página del servidor necesitamos
                                var neededServerPage = Math.ceil(endRecord / $scope.serverPageSize);
                                if (neededServerPage > $scope.serverPage) {
                                    $scope.loadMoreData(neededServerPage);
                                }
                            }
                        });
                    }
                };
                $scope.grid.multiSelect = false;
                $scope.grid.modifierKeysToMultiSelect = false;
                $scope.grid.noUnselect = true;

                // Helper: normaliza campos del grid para evitar 'undefined'
                $scope.normalizeGridData = function (list) {
                    if (!Array.isArray(list)) return [];
                    return list.map(function (row) {
                        // numeroCertificado: unifica distintas claves provenientes del backend
                        row.numeroCertificado = row.numeroCertificado || row.Certificado || row.certificado || row.numero_certificado || row.codigoCertificado || row.Codigo || '';
                        // Otros campos opcionales podrían normalizarse aquí si fuese necesario
                        return row;
                    });
                };

                $scope.select = function () {
                    $scope.isLoading = true;

                    if ($scope.search) {
                        certificarCrudService.getCerfificadosBySearh($auth.getToken(), $scope.search).then(function (response) {
                            $scope.grid.data = $scope.normalizeGridData(response.data);
                            $scope.totalServerRecords = response.data.length;
                            $scope.grid.totalItems = response.data.length;
                        }).finally(function () {
                            $scope.isLoading = false;
                        });
                    } else {
                        // Si no hay búsqueda, recargar desde el servidor
                        $scope.serverPage = 1;
                        $scope.getDataGrid();
                    }
                }

                // Cargar más datos del servidor
                $scope.loadMoreData = function (serverPage) {
                    $scope.isLoading = true;
                    $scope.serverPage = serverPage;

                    certificarCrudService.getCerfificados($auth.getToken(), serverPage, $scope.serverPageSize).then(function (response) {
                        // Agregar los nuevos datos al array existente
                        if (response.data.data && response.data.data.length > 0) {
                            $scope.grid.data = $scope.grid.data.concat($scope.normalizeGridData(response.data.data));
                        }
                    }).finally(function () {
                        $scope.isLoading = false;
                    });
                }

                $scope.getDataGrid = function () {
                    $scope.isLoading = true;
                    $scope.serverPage = 1;

                    certificarCrudService.getCerfificados($auth.getToken(), 1, $scope.serverPageSize).then(function (response) {
                        $scope.grid.data = $scope.normalizeGridData(response.data.data);
                        $scope.totalServerRecords = response.data.totalCount;
                        $scope.grid.totalItems = response.data.totalCount;
                    }).finally(function () {
                        $scope.isLoading = false;
                    });
                }
                $scope.getDataGrid();

                $scope.editarItem = function () {
                    if ($scope.selectedItem) {
                        $location.path("/persona/discapacidad/editar/id" + $scope.selectedItem.Codigo);
                    }
                }

            }]);

