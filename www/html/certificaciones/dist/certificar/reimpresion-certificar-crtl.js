
'use strict';

angular.module('webJbApp.certificarModule').controller('certificadoReimpresionCtrl', ['$auth', '$location', '$rootScope', 'certificarCrudService', '$scope',
    'messageBoxComunService', '$cookieStore', 'loginCrudService',
    'catalogoService', '$filter', '$q', 'broadCastComunService', '$timeout', '$log', 'personaCrudService', 'Upload', 'config', '$base64', '$routeParams',
    function ($auth, $location, $rootScope,
        certificarCrudService, $scope, messageBoxComunService, $cookieStore, loginCrudService, catalogoService, $filter, $q, broadCastComunService, $timeout, $log, personaCrudService, Upload, config, $base64, $routeParams) {
        // Refactor: removemos _video/canal para usar directiva webcam-capture
        var patData = null;

        $scope.data = null;
        $scope.selectedItem = null;
        $scope.searchText = null;
        $scope.sitioReimpresion = null;
        $scope.mostrarCamara = true;
        $scope.validaCertificadoExiste = false;
        $scope.botonSuccesVisible = true;
        $scope.imagenCargada = false;
        $scope.personaReimpresion = [];
        $scope.desActivarTabFoto = true;
        $scope.desBotonSiguiente = true;
        $scope.enabledBotonCamara = true;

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
                presidente: '',
                motivo: ''
            };
        }
        $scope.setModelo();

        $scope.pendingFotoUrl = null;
        $scope.fotoPreviewUrl = null;

        function buildFotoUrl(obj) {
            if (!obj) {
                return null;
            }
            if (obj.url_foto) {
                return obj.url_foto;
            }
            if (!obj.file_name) {
                return null;
            }
            var baseUrl = config.ipbackend || config.host || '';
            if (baseUrl && baseUrl.indexOf('http://') !== 0 && baseUrl.indexOf('https://') !== 0) {
                baseUrl = window.location.protocol + '//' + baseUrl;
            }
            baseUrl = baseUrl.replace(/\/api\/v1\/?$/, '').replace(/\/api\/?$/, '');
            if (baseUrl.endsWith('/')) {
                baseUrl = baseUrl.slice(0, -1);
            }
            return baseUrl + '/storage/uploads/pcd/' + obj.file_name;
        }

        $scope.onActivarTabFoto = function (me) {
            $scope.tabIndex = 1;
            $scope.desActivarTabFoto = false;
            // Si no hay HTTPS, usar "Desde Archivo" por defecto
            if ($scope.esHTTPS) {
                $scope.sitioReimpresion = 'si';
            } else {
                $scope.sitioReimpresion = 'no';
                $timeout(function () {
                    messageBoxComunService.showDialog(null, null,
                        'La cámara web requiere una conexión segura (HTTPS). Se ha seleccionado automáticamente la opción "Desde Archivo".',
                        null, 'alert');
                });
            }
            if ($scope.pendingFotoUrl) {
                $timeout(function () {
                    $scope.loadFotoFromServerReimpresion($scope.pendingFotoUrl);
                }, 0);
            }
        }


        $scope.patOpts = { x: 0, y: 0, w: 25, h: 25 };

        // Nueva integración: callbacks de webcam-capture
        $scope.webcamError = null;
        $scope.fotoTomada = function (dataUri) {
            var canvas = document.getElementById('snapshot');
            if (canvas) {
                var ctx = canvas.getContext('2d');
                var img = new Image();
                img.onload = function () {
                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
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
            // La directiva puede tener el botón en diferentes lugares, intentamos varios selectores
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


        $scope.loadFotoFromServerReimpresion = function (urlFoto) {
            // No intentar convertir a base64 (falla por CORS/tainted canvas entre dominios).
            // Simplemente guardar la URL para mostrarla como preview.
            // snapshotData queda vacío: solo se llena cuando el usuario toma/sube una foto NUEVA.
            // El backend usará modelo.url (nombre de archivo existente) si snapshotData está vacío.
            var cacheBuster = (urlFoto && urlFoto.indexOf('?') === -1) ? ('?t=' + Date.now()) : '';
            $scope.fotoPreviewUrl = urlFoto + cacheBuster;
            $scope.imagenCargada = true;
            if (!$scope.$$phase) { $scope.$apply(); }
        }


        /**
         * Redirect the browser to the URL given.
         * Used to download the image by passing a dataURL string
         */
        $scope.downloadSnapshot = function downloadSnapshot(dataURL) {
            window.location.href = dataURL;
        };

        // getVideoData eliminado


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
                } else { $scope.modelo.presidente = ''; }
            } catch (e) { $scope.modelo.presidente = ''; }
        }).catch(function () { $scope.modelo.presidente = ''; });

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
                // Asignar url y qr_base64 si vienen en la respuesta
                if (value.mensaje.url) {
                    $scope.modelo.url = value.mensaje.url;
                }
                if (value.mensaje.qr_base64) {
                    $scope.modelo.qr_base64 = value.mensaje.qr_base64;
                }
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

        $scope.querySearch = function (query) {
            $scope.desActivarTabFoto = true;
            var personasPromise = certificarCrudService.getPersonasForAutocomplete($auth.getToken(), query).then(function (response) {
                $scope.personas = angular.fromJson(response.data);
                return response.data;
            });
        }


        $scope.cargarDesdeArchivoReimpresion = function () {
            // Limpiar imagen cuando se cambia de "Desde Archivo" a "Cámara Web"
            // Pero NO limpiar cuando se cambia a "Desde Archivo" (para mantener la imagen cargada)
            if ($scope.sitioReimpresion == 'si') {
                // Solo limpiar si cambiamos de "Desde Archivo" a "Cámara Web"
                // No hacer nada si cambiamos a "Desde Archivo"
            } else if ($scope.sitioReimpresion == 'si' && !$scope.esHTTPS) {
                // Si intenta usar cámara sin HTTPS, sugerir usar archivo
                $timeout(function () {
                    messageBoxComunService.showDialog(null, null,
                        'La cámara web requiere una conexión segura (HTTPS). Por favor, seleccione la opción "Desde Archivo" para cargar una imagen manualmente.',
                        null, 'alert');
                    // Cambiar automáticamente a "Desde Archivo" si no hay HTTPS
                    $scope.sitioReimpresion = 'no';
                    if (!$scope.$$phase) $scope.$apply();
                });
            }
        }


        $scope.cargarDesde = function () {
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

            if (file) {
                // Validar tipo de archivo
                if (!file.type || !file.type.match('image.*')) {
                    messageBoxComunService.showDialog(null, null, 'El archivo seleccionado no es una imagen válida. Por favor, seleccione un archivo de imagen (JPG, PNG, etc.).', null, 'alert');
                    $scope.imagenCargada = false;
                    if (!$scope.$$phase) $scope.$apply();
                    return;
                }

                var reader = new FileReader();
                reader.onload = function (e) {
                    $timeout(function () {
                        var img = new Image();
                        img.onload = function () {
                            var canvas = document.getElementById('snapshot');
                            if (canvas) {
                                // Mantener proporción del canvas pero ajustar la imagen
                                var canvasWidth = 320;
                                var canvasHeight = 240;
                                canvas.width = canvasWidth;
                                canvas.height = canvasHeight;
                                var ctx = canvas.getContext('2d');
                                ctx.clearRect(0, 0, canvas.width, canvas.height);
                                // Centrar y escalar la imagen manteniendo proporción
                                var scale = Math.min(canvas.width / img.width, canvas.height / img.height);
                                var x = (canvas.width - img.width * scale) / 2;
                                var y = (canvas.height - img.height * scale) / 2;
                                ctx.drawImage(img, 0, 0, img.width, img.height, x, y, img.width * scale, img.height * scale);
                            }

                            // Establecer las variables en el scope SIEMPRE, incluso si el canvas no existe
                            $scope.modelo.snapshotData = e.target.result;
                            $scope.modelo.url = $scope.modelo.idpersona + '.png';
                            $scope.fotoPreviewUrl = null; // Limpiar preview del servidor, ahora se usa snapshotData
                            $scope.imagenCargada = true;

                            console.log('Archivo cargado - imagenCargada:', $scope.imagenCargada);
                            console.log('modelo.snapshotData:', $scope.modelo.snapshotData ? 'existe' : 'no existe');

                            // Forzar actualización de Angular
                            $timeout(function () {
                                $scope.$apply();
                            }, 0);
                        };
                        img.onerror = function () {
                            messageBoxComunService.showDialog(null, null, 'No se pudo cargar la imagen. El archivo puede estar corrupto o no es compatible. Por favor, seleccione otra imagen.', null, 'alert');
                            $scope.imagenCargada = false;
                            if (!$scope.$$phase) $scope.$apply();
                        };
                        img.src = e.target.result;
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
        }



        function preLoadImage() {
            //    var deferred = $q.defer();
            var promises = [];

            function loadImage(src) {
                return $q(function (resolve, reject) {
                    // Si ya es una data URL (base64), convertirla directamente
                    if (src && src.startsWith('data:image')) {
                        var base64Data = src.replace(/^data:image\/(png|jpg|jpeg);base64,/, '');
                        resolve(base64Data);
                        return;
                    }

                    var image = new Image();
                    var loaded = false;

                    // Intentar primero con crossOrigin
                    if (src && (src.startsWith('http://') || src.startsWith('https://'))) {
                        image.crossOrigin = 'Anonymous';
                        console.log('Cargando imagen con crossOrigin:', src);
                    }

                    image.onload = function () {
                        if (loaded) return;
                        loaded = true;
                        try {
                            var canvas = document.createElement('canvas');
                            canvas.width = this.naturalWidth;
                            canvas.height = this.naturalHeight;
                            canvas.getContext('2d').drawImage(this, 0, 0);
                            var base64Data = canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, '');
                            console.log('Imagen convertida exitosamente a base64');
                            resolve(base64Data);
                        } catch (e) {
                            console.error('Error al convertir imagen a base64 (probablemente CORS):', e);
                            console.error('URL de la imagen:', src);
                            // Si falla por CORS, intentar cargar la imagen usando fetch/proxy
                            console.warn('Intentando cargar imagen sin crossOrigin como fallback...');
                            // Rechazar el error para que el usuario sepa que hay un problema de CORS
                            reject(new Error('Error de CORS: El servidor no permite acceso desde este origen. URL: ' + src));
                        }
                    };

                    image.onerror = function (e) {
                        if (loaded) return;
                        loaded = true;
                        console.error('Error al cargar imagen desde:', src);
                        console.error('crossOrigin configurado:', image.crossOrigin);

                        // Si falló con crossOrigin, intentar sin crossOrigin (aunque esto causará "tainted canvas")
                        if (image.crossOrigin && src && (src.startsWith('http://') || src.startsWith('https://'))) {
                            console.warn('Reintentando sin crossOrigin (esto puede causar problemas con canvas)...');
                            var image2 = new Image();
                            // NO configurar crossOrigin esta vez
                            image2.onload = function () {
                                try {
                                    var canvas = document.createElement('canvas');
                                    canvas.width = this.naturalWidth;
                                    canvas.height = this.naturalHeight;
                                    canvas.getContext('2d').drawImage(this, 0, 0);
                                    // Intentar convertir a base64 - esto probablemente fallará por "tainted canvas"
                                    var base64Data = canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, '');
                                    console.log('Imagen cargada sin crossOrigin (puede tener problemas)');
                                    resolve(base64Data);
                                } catch (e2) {
                                    console.error('Error: No se puede convertir imagen a base64 sin CORS:', e2);
                                    reject(new Error('Error de CORS: El servidor no permite acceso desde este origen. Por favor, configure CORS en el servidor web para permitir acceso desde ' + window.location.origin + '. URL: ' + src));
                                }
                            };
                            image2.onerror = function (e2) {
                                console.error('Error al cargar imagen sin crossOrigin:', e2);
                                reject(new Error('No se pudo cargar la imagen. Verifique que la URL sea correcta y que el servidor permita acceso CORS. URL: ' + src));
                            };
                            image2.src = src;
                        } else {
                            reject(new Error('No se pudo cargar la imagen. URL: ' + src));
                        }
                    };

                    // Asignar src DESPUÉS de configurar crossOrigin
                    image.src = src;
                })
            }
            $scope.images.forEach(function (src) {
                promises.push(loadImage(src));
            })
            return $q.all(promises).then(function (results) {
                $scope.results = results;
                return results;
            });
        }


        $scope.downloadPDFReimpresion = function (boton) {
            $scope.images = [];
            var currentProtocol = window.location.protocol;

            // Si snapshotData tiene base64, usarlo directamente (evita CORS entre dominios)
            if ($scope.modelo.snapshotData && $scope.modelo.snapshotData.startsWith('data:image')) {
                $scope.images.push($scope.modelo.snapshotData);
            } else {
                // Fallback: construir URL HTTP para la imagen del servidor
                var baseUrl = config.host_base;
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
                var cacheBuster = '?t=' + Date.now();

                if ($scope.modelo.url && $scope.modelo.url.startsWith('http')) {
                    var imageUrl = $scope.modelo.url;
                    if (currentProtocol === 'http:' && imageUrl.startsWith('https://')) {
                        imageUrl = imageUrl.replace('https://', 'http://');
                    } else if (currentProtocol === 'https:' && imageUrl.startsWith('http://')) {
                        imageUrl = imageUrl.replace('http://', 'https://');
                    }
                    $scope.images.push(imageUrl + cacheBuster);
                } else {
                    var separador = 'storage/uploads/pcd/'.startsWith('/') ? '' : '/';
                    $scope.images.push(hostBase + separador + 'storage/uploads/pcd/' + $scope.modelo.url + cacheBuster);
                }
            }
            // Si el QR es una url relativa, construir la ruta igual que la imagen
            if ($scope.modelo.qr_base64 && $scope.modelo.qr_base64.startsWith('http')) {
                // Si la URL ya tiene protocolo, ajustarlo al protocolo actual si es diferente
                var qrUrl = $scope.modelo.qr_base64;
                if (currentProtocol === 'http:' && qrUrl.startsWith('https://')) {
                    qrUrl = qrUrl.replace('https://', 'http://');
                } else if (currentProtocol === 'https:' && qrUrl.startsWith('http://')) {
                    qrUrl = qrUrl.replace('http://', 'https://');
                }
                $scope.images.push(qrUrl);
            } else if ($scope.modelo.qr_base64 && $scope.modelo.qr_base64.match(/^[A-Za-z0-9+/=]+$/) && !$scope.modelo.qr_base64.startsWith('data:image')) {
                // Es base64 puro, no nombre de archivo
                $scope.images.push('data:image/png;base64,' + $scope.modelo.qr_base64);
            } else if ($scope.modelo.qr_base64 && !$scope.modelo.qr_base64.startsWith('data:image')) {
                // Usar la ruta directa de storage con CORS configurado en Laravel
                var separadorQR = 'storage/uploads/pcd/'.startsWith('/') ? '' : '/';
                $scope.images.push(hostBase + separadorQR + 'storage/uploads/pcd/' + $scope.modelo.qr_base64);
            } else {
                $scope.images.push($scope.modelo.qr_base64);
            }

            console.log('certificadoReimpresionCtrl archivo REIMPRESION')

            var promise = preLoadImage();

            promise.then(function (response) {
                if (!response[0] || !response[1]) {
                    alert('No se pudo cargar la imagen o el QR. Verifica que la URL de la foto y el QR sean correctas y accesibles.');
                    return;
                }

                var dd = {
                    content: [
                        { image: 'front', width: 240, height: 155, margin: [0, 0] },
                        {
                            columns: [
                                { image: 'data:image/png;base64,' + response[0], width: 65, height: 65, absolutePosition: { x: 5, y: 15 } },
                                {
                                    stack: [
                                        { text: 'N° D-' + $scope.modelo.idcertificado, absolutePosition: { x: 165, y: 15 }, width: 250, style: { bold: false, fontSize: 8, color: 'black' } },
                                        { text: 'NOMBRES: ' + $scope.nombres, absolutePosition: { x: 90, y: 50 }, width: 250, style: { bold: true, fontSize: 6 } },
                                        { text: 'APELLIDOS: ' + $scope.apellidos, absolutePosition: { x: 90, y: 60 }, width: 250, style: { bold: true, fontSize: 6 } },
                                        { text: $scope.documento + ' ' + $scope.cedula, absolutePosition: { x: 90, y: 70 }, width: 250, style: { bold: true, fontSize: 6 } },
                                        { text: 'FECHA DE NACIMIENTO: ' + $scope.fechancimiento, absolutePosition: { x: 90, y: 80 }, width: 300, style: { bold: false, fontSize: 6 } },
                                        { text: 'SEXO: ' + $scope.sexo, absolutePosition: { x: 90, y: 90 }, width: 250, style: { bold: false, fontSize: 6 } },
                                        { text: 'TELÉFONO:' + $scope.telefono, absolutePosition: { x: 150, y: 90 }, width: 65, style: { bold: false, fontSize: 6 } },
                                        {

                                            alignment: 'justify',
                                            columns: [
                                                { text: 'FECHA EMISIÓN:\n' + $filter('date')(moment($scope.modelo.fechaemision, "DD/MM/YYYY").toDate(), "dd/MM/y"), absolutePosition: { x: 90, y: 100 }, width: 65, style: { bold: false, fontSize: 6 } },
                                                { text: 'FECHA VENC.:\n' + $filter('date')(moment($scope.modelo.fechavencimiento, "DD/MM/YYYY").toDate(), "dd/MM/y"), absolutePosition: { x: 150, y: 100 }, width: 65, style: { bold: false, fontSize: 6 } },
                                            ]
                                        },

                                        //{text: $scope.modelo.presidente,absolutePosition: {x: 15, y: 120},width: 250,style:{bold:true, fontSize: 7,color:"white"}},
                                        //{text: 'PRESIDENTE', absolutePosition: {x: 16, y: 130},width: 250,style:{bold:true, fontSize: 7,color:"white"}}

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
                                        //{text: 'INF. MÉDICA:\n'+$scope.modelo.historiamedica, absolutePosition: {x: 80, y: 65},width: 65,style:{bold:true, fontSize: 6}},
                                        //{text: 'ALERGIA A:\n'+$scope.selectedItem.Alergia, absolutePosition: {x:125, y: 65},width: 65,style:{bold:true, fontSize: 6}},
                                        // {text: 'GRUPO SANGUINIO:\n'+$scope.selectedItem.TipoSangre, absolutePosition: {x: 170, y: 65},width: 90,style:{bold:true, fontSize: 6}},
                                        { text: 'Alergia a: ' + ($scope.alergia ? $scope.alergia : 'Ningún Componente'), absolutePosition: { x: 80, y: 100 }, width: 120, style: { bold: false, fontSize: 7 } },
                                        { text: 'Grupo Sanguineo: ' + $scope.TipoSangre, absolutePosition: { x: 80, y: 110 }, width: 90, style: { bold: false, fontSize: 7 } },
                                    ]
                                },
                                {
                                    alignment: 'left',
                                    columns: [

                                        { text: $scope.etnia, absolutePosition: { x: 80, y: 120 }, width: 400, style: { bold: false, fontSize: 7 } },
                                    ]
                                },
                            ],
                        },

                    ],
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
                    images: {
                        building: 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABQUAAABVCAIAAAB/1BUHAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAWfZJREFUeNrsfQl8FdXZ/tyEkEtCSBBIICCJaMJmADVRkSAoqAguLFoVF4TPVkPtp1Qt1PZf1FZFa4vWCvazBVGJC4uoBKuCbHFNBAx7IpgEEkhCIHtys9z7f2bee09OZuZObhbC9j6/S5g5c857lnnPmfOc5T02l8ulMBgMBoPBYDAYDAaDcY7Bj4uAwWAwGAwGg8FgMBjMhxkMBoPBYDAYDAaDwWA+zGAwGAwGg8FgMBgMBvNhBoPBYDAYDAaDwWAwmA8zGAwGg8FgMBgMBoPBfJjBYDAYDAaDwWAwGAzmwwwGg8FgMBgMBoPBYDAfZjAYDAaDwWAwGAwGg/kwg8FgMBgMBoPBYDAYzIcZDAaDwWAwGAwGg8FgPsxgMBgMBoPBYDAYDAbzYQaDwWAwGAwGg8FgMJgPMxgMBoPBYDAYDAaDwXyYwWAwGAwGg8FgMBgM5sMMBoPBYDAYDAaDwWAwH2YwGAwGg8FgMBgMBoP5MIPBYDAYDAaDwWAwGMyHGQwGg8FgMBgMBoPBYD7MYDAYDAaDwWAwGAwG82EGg8FgMBgMBoPBYDCYDzMYDAaDwWAwGAwGg8F8mMFgMBgMBoPBYDAYDObDDAaDwWAwGAwGg8FgnDT8fwEGAHr9FfyJeAgqAAAAAElFTkSuQmCC',
                        front: config.front,
                        back: config.back,
                    }

                }
                if (boton == "pdf") {
                    pdfMake.createPdf(dd).download();
                } else if (boton == "print") {
                    pdfMake.createPdf(dd).print();
                } else if (boton == "preview") {
                    pdfMake.createPdf(dd).open();
                }

                // $scope.downloadEmail();
            }, function (data) {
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





        if (angular.isDefined($routeParams.id)) {
            var id = $routeParams.id;
            angular.element(function () {
                certificarCrudService.getCertificadoByIdCertificado($auth.getToken(), id).then(function (response) {
                    angular.forEach(response.data, function (obj) {
                        // Asignar todos los valores del formulario según la respuesta del backend
                        $scope.modelo.idcertificado = obj.numero_certificado || '';
                        $scope.modelo.medico = { id: obj.codigoMedico, nombre: obj.nombreMedico, registromedico: obj.RegistroMedico } || {};
                        $scope.modelo.historiamedica = obj.numero_historia_medica || '';
                        $scope.modelo.id = obj.id || '';
                        $scope.modelo.idpersona = obj.personaId || '';
                        $scope.modelo.folio = obj.numero_folio || '';
                        // No sobrescribir las fechas del modelo con las antiguas del backend.
                        // Las fechas frescas (hoy y hoy+10 años) ya fueron asignadas en la inicialización.
                        // Solo guardar las fechas antiguas para referencia visual si se necesitan.
                        $scope.fechaemisionOriginal = obj.fechaEmision || '';
                        $scope.fechavencimientoOriginal = obj.fechaVencimiento || '';

                        $scope.modelo.numeroImpresiones = obj.numeroImpresiones || '';
                        $scope.modelo.createdBy = obj.createdBy || '';
                        $scope.modelo.updatedBy = obj.updatedBy || '';
                        $scope.modelo.createdAt = obj.createdAt || '';
                        $scope.modelo.updatedAt = obj.updatedAt || '';
                        $scope.nombres = obj.Nombres ? angular.uppercase(obj.Nombres) : '';
                        $scope.apellidos = obj.Apellidos ? angular.uppercase(obj.Apellidos) : '';
                        $scope.cedula = obj.Cedula || '';
                        $scope.sexo = obj.Sexo ? angular.uppercase(obj.Sexo) : '';
                        $scope.etnia = obj.etnia || '';
                        $scope.TipoSangre = obj.TipoSangre || obj.tipoSangre || obj.tiposangre || '';
                        $scope.alergia = obj.Alergia || '';
                        $scope.telefono = obj.telefono || '';
                        $scope.modelo.discapacidades = [];
                        $scope.fechancimiento = obj.FechaNacimiento || '';

                        $scope.modelo.url = obj.file_name || '';
                        var fotoUrl = buildFotoUrl(obj);
                        if (fotoUrl) {
                            $scope.pendingFotoUrl = fotoUrl;
                            if (!$scope.desActivarTabFoto) {
                                $scope.loadFotoFromServerReimpresion(fotoUrl);
                            }
                        }
                        $scope.modelo.qr_base64 = obj.qr_base64 || '';
                        $scope.modelo.motivo = obj.motivo || '';
                        $scope.modelo.presidente = obj.presidente || '';
                        $scope.documento = obj.documento || '';
                        certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(), obj.personaId).then(function (response) {
                            $scope.modelo.discapacidades = angular.fromJson(response.data);
                            $scope.discapacidadesRegistradas = false;
                        }, function (data) {
                            messageBoxComunService.showDialog(null, null, "La persona no tiene discapacidad asociada y no podrá emitir el certificado", null, 'alert');
                            $scope.discapacidadesRegistradas = true;
                        });
                    });
                });
            });
        }

    }]);