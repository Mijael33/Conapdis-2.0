
'use strict';

angular.module('webJbApp.certificarModule').controller('certificadoReimpresionCtrl',['$auth','$location','$rootScope','certificarCrudService','$scope',
                                                                         'messageBoxComunService','$cookieStore','loginCrudService',
                                                                         'catalogoService','$filter','$q','broadCastComunService','$timeout', '$log','personaCrudService','Upload','config','$base64','$routeParams',
                                                                         function($auth,$location,$rootScope,
                                                                              certificarCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$timeout,  $log,personaCrudService,Upload,config,$base64,$routeParams){  
    var _video = null,
    patData = null;

    $scope.data = null;
    $scope.selectedItem = null;
    $scope.searchText = null;
    $scope.sitio=null;
    $scope.mostrarCamara=true;
    $scope.validaCertificadoExiste=false;    
    $scope.botonSuccesVisible=true;
    $scope.imagenCargada=false;
    $scope.personaReimpresion=[];
    $scope.desActivarTabFoto=true;
    $scope.desBotonSiguiente=true;
    $scope.enabledBotonCamara=true;

    $scope.setModelo= function(){
        $scope.modelo = {
            idcertificado:'',
            autocompleteField:'',
            jornada:$cookieStore.get('idJornada'),
            id:'',
            snapshotData:'',
            medico:'',
            historiamedica:'',
            folio:'',
            fechaemision:'',
            fechavencimiento:'',
            discapacidades:[],
            url:'',
            registromedico:'',
            idpersona:'',
            presidente:'',
            motivo:''
        };
    } 

    $scope.setModelo();

    $scope.onActivarTabFoto=function(me){
        $scope.tabIndex=1;
        $scope.desActivarTabFoto=false;
        $scope.activarCamara(); // Activar la cámara al seleccionar el radio botón
    }


    $scope.patOpts = {x: 0, y: 0, w: 25, h: 25};

    // Setup a channel to receive a video property
    // with a reference to the video element
    // See the HTML binding in main.html
    $scope.channel = {};

    $scope.webcamError = false;


    $scope.onError = function (err) {
        if (!$scope.$$phase) {
            $scope.$apply(function() {
                $scope.webcamError = err;
            });
        } else {
            $scope.webcamError = err;
        }
    };

    $scope.onSuccess = function () {
        // The video element contains the captured camera data
        _video = $scope.channel.video;
        if (!$scope.$$phase) {
            $scope.$apply(function() {
                $scope.patOpts.w = _video.width;
                $scope.patOpts.h = _video.height;
                //$scope.showDemos = true;
            });
        } else {
            $scope.patOpts.w = _video.width;
            $scope.patOpts.h = _video.height;
            //$scope.showDemos = true;
        }
    };

    $scope.onStream = function (stream) {
        // You could do something manually with the stream.
    };

    $scope.makeSnapshot = function() {
        // Si la cámara no está activa, la activa primero
        if (!_video || !_video.srcObject) {
            $scope.activarCamara();
            // Esperar a que el video esté listo antes de tomar la foto
            var checkReady = setInterval(function() {
                if (_video && _video.readyState === 4) { // HAVE_ENOUGH_DATA
                    clearInterval(checkReady);
                    $scope.makeSnapshot();
                }
            }, 300);
            return;
        }
        // Mostrar el video antes de capturar
        $scope.mostrarCamara = true;
        var patCanvas = document.getElementById('snapshot');
        if (!patCanvas) return;
        // Fijar tamaño uniforme
        patCanvas.width = 300;
        patCanvas.height = 200;
        var ctxPat = patCanvas.getContext('2d');
        ctxPat.clearRect(0, 0, patCanvas.width, patCanvas.height);
        // Calcular escala y centrado
        var scale = Math.min(patCanvas.width / _video.videoWidth, patCanvas.height / _video.videoHeight);
        var x = (patCanvas.width - _video.videoWidth * scale) / 2;
        var y = (patCanvas.height - _video.videoHeight * scale) / 2;
        ctxPat.drawImage(_video, 0, 0, _video.videoWidth, _video.videoHeight, x, y, _video.videoWidth * scale, _video.videoHeight * scale);
        sendSnapshotToServer(patCanvas.toDataURL());
        $scope.imagenCargada = true;
        // No apagar la cámara automáticamente, dejar que el usuario decida
        if (!$scope.$$phase) $scope.$apply();
    };

    // Función para apagar la cámara y liberar el stream
    $scope.apagarCamara = function() {
        if (_video && _video.srcObject) {
            var tracks = _video.srcObject.getTracks();
            tracks.forEach(function(track) {
                track.stop();
            });
            _video.srcObject = null;
        }
        $scope.mostrarCamara = false;
        if (!$scope.$$phase) $scope.$apply();
        _video = null;
    };

    // Función para activar la cámara web (ahora en el lugar correcto)
    $scope.activarCamara = function() {
        function startCamera() {
            var videoElement = document.querySelector('#videoWebcam');
            if (!videoElement) {
                // Si el elemento aún no existe, reintentar en 200ms
                setTimeout(startCamera, 200);
                return;
            }
            $scope.mostrarCamara = true;
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true })
                    .then(function(stream) {
                        videoElement.srcObject = stream;
                        videoElement.play();
                        $scope.channel.video = videoElement;
                        _video = videoElement;
                        if (!$scope.$$phase) $scope.$apply();
                    })
                    .catch(function(err) {
                        $scope.webcamError = err;
                        if (!$scope.$$phase) $scope.$apply();
                        alert('No se pudo acceder a la cámara: ' + err);
                    });
            } else {
                alert('getUserMedia no es soportado en este navegador');
            }
        }
        startCamera();
    };


    $scope.loadFotoFromServerReimpresion = function(urlFoto) {
        var myCanvas = document.getElementById('snapshot');
        if (!myCanvas) return;
        var ctx = myCanvas.getContext('2d');
        var img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = function() {
            myCanvas.width = 300;
            myCanvas.height = 200;
            ctx.clearRect(0, 0, myCanvas.width, myCanvas.height);
            // Centrar y escalar la imagen
            var scale = Math.min(myCanvas.width / img.width, myCanvas.height / img.height);
            var x = (myCanvas.width - img.width * scale) / 2;
            var y = (myCanvas.height - img.height * scale) / 2;
            ctx.drawImage(img, 0, 0, img.width, img.height, x, y, img.width * scale, img.height * scale);
            $scope.imagenCargada = true;
        };
        img.src = urlFoto;
    }

    
    /**
     * Redirect the browser to the URL given.
     * Used to download the image by passing a dataURL string
     */
    $scope.downloadSnapshot = function downloadSnapshot(dataURL) {
        window.location.href = dataURL;
    };
    
    var getVideoData = function getVideoData(x, y, w, h) {
        var hiddenCanvas = document.createElement('canvas');
        hiddenCanvas.width = _video.width;
        hiddenCanvas.height = _video.height;
        var ctx = hiddenCanvas.getContext('2d');
        ctx.drawImage(_video, 0, 0, _video.width, _video.height);
        return ctx.getImageData(x, y, w, h);
    };


    $scope.mostrarModulos = function($id){
        loginCrudService.getModulosChildByIdAndRol($auth.getToken(),$id).then(function(data){
            $rootScope.menu =data.data;
            $rootScope.mostrarMenu=true;
            $rootScope.mostrarRegresar=true;
        })
    };
    if(angular.isDefined($cookieStore.get('idAplicacion'))){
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
        $scope.modelo.url=$scope.modelo.idpersona+".png";

    };

  
    catalogoService.getMotivoReimpresion($auth.getToken()).then(function(response){
        $scope.arrayMotivo = response.data;
    }).catch(function(err){
        //console.log(err);
    });

    
  
    catalogoService.getPresidenteActual($auth.getToken()).then(function(response){
        $scope.modelo.presidente = response.data[0].nombre;
    }).catch(function(err){
        //console.log(err);
    });

    $scope.fechaemision=moment();
    $scope.fechavencimiento=moment();
    $scope.fechavencimiento.add(10, 'years');
    $scope.modelo.fechavencimiento=$scope.fechavencimiento;
    $scope.modelo.fechaemision=moment();

    $scope.fechavencimiento = $filter('date')($scope.fechavencimiento.toDate(),"d/MM/y");
    $scope.fechaemision = $filter('date')($scope.fechaemision.toDate(),"d/MM/y");
   


    function SuccesSend(result){
        angular.forEach(result, function(value, key) {
            messageBoxComunService.showDialog(null, null,value.mensaje.msg,null,'alert');
            // Asignar url y qr_base64 si vienen en la respuesta
            if (value.mensaje.url) {
                $scope.modelo.url = value.mensaje.url;
            }
            if (value.mensaje.qr_base64) {
                $scope.modelo.qr_base64 = value.mensaje.qr_base64;
            }
            $scope.botonSuccesVisible=false;
            $scope.enabledBotonCamara=false;
        });         
    }

    function ErrorSend(error){
            var cadenaMensaje="<ul class='list-group'>"
            angular.forEach(error, function(value, key) {
                cadenaMensaje+= "<li class='list-group-item list-group-item-warning'>"+value.mensaje +"</li>";
            });  
            cadenaMensaje+="</ul>"
            messageBoxComunService.showDialog(null, null,cadenaMensaje,null,'alert');        
    }


    $scope.onSubmit = function(){
        certificarCrudService.putDataCerticar($auth.getToken(),$scope.modelo).then(function(response){
            var result= angular.fromJson(response.data); 
            SuccesSend(result);
        }, function(data) {
            var error= angular.fromJson(data.data); 
            ErrorSend(error);
        });             
       
    }


    catalogoService.getMedicos($auth.getToken()).then(function(response){
        $scope.arrayMedicos = response.data;
    }).catch(function(err){
        //console.log(err);
    });

    catalogoService.getJornadas($auth.getToken()).then(function(response){
        $scope.arrayJornadas = response.data;
    }).catch(function(err){
       // console.log(err);
    });
    
    $scope.querySearch = function (query) {
       $scope.desActivarTabFoto=true;
        var personasPromise = certificarCrudService.getPersonasForAutocomplete($auth.getToken(),query).then(function(response){
            $scope.personas=angular.fromJson(response.data); 
            return response.data;
        });        
    }
    

    $scope.cargarDesdeArchivoReimpresion=function(){
    }


    $scope.cargarDesde=function(){
        $scope.imagenCargada=false;  
        if($scope.sitio=="si"){
            $scope.mostrarCamara=true;
            $scope.url=""; 
        }else{
            $scope.snapshotData=null;
            $scope.mostrarCamara=false;
            var canvas = document.querySelector('#snapshotCargar');
            var ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.font = 'italic 18px Arial';
            ctx.textAlign = 'center';
            ctx. textBaseline = 'middle';
            ctx.fillStyle = 'red';  // a color name or by using rgb/rgba/hex values
            ctx.fillText('Seleccione el archivo que desea Cargar!', 200, 100); // text and position
        }

    }



    $scope.uploadFiles = function(file, errFiles) {
        $scope.f = file;
        $scope.errFile = errFiles && errFiles[0];
        if (file) {
            // Validar tipo de archivo
            if (!file.type.match('image.*')) {
                alert('El archivo seleccionado no es una imagen válida.');
                return;
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                $timeout(function() {
                    var img = new Image();
                    img.onload = function() {
                        var canvas = document.getElementById('snapshot');
                        if (canvas) {
                            canvas.width = 300;
                            canvas.height = 200;
                            var ctx = canvas.getContext('2d');
                            ctx.clearRect(0, 0, canvas.width, canvas.height);
                            // Centrar y escalar la imagen
                            var scale = Math.min(canvas.width / img.width, canvas.height / img.height);
                            var x = (canvas.width - img.width * scale) / 2;
                            var y = (canvas.height - img.height * scale) / 2;
                            ctx.drawImage(img, 0, 0, img.width, img.height, x, y, img.width * scale, img.height * scale);
                            $scope.imagenCargada = true;
                            $scope.modelo.snapshotData = e.target.result;
                            $scope.modelo.url = $scope.modelo.idpersona + '.png';
                            if (!$scope.$$phase) $scope.$apply();
                        }
                    };
                    img.onerror = function() {
                        alert('No se pudo cargar la imagen. El archivo puede estar corrupto o no es compatible.');
                    };
                    img.src = e.target.result;
                });
            };
            reader.onerror = function() {
                alert('Error al leer el archivo.');
            };
            reader.readAsDataURL(file);
        }
    }
    


    function preLoadImage() {
           //    var deferred = $q.defer();
            var promises = [];

            function loadImage(src) {
                return $q(function(resolve,reject) {
                    var image = new Image();
                    image.src = src;
                    //image.origin = 'anonymous';
                    image.crossOrigin = 'anonymous';
                    image.onload = function() {
                      var canvas = document.createElement('canvas');
                      canvas.width = this.naturalWidth; // or 'width' if you want a special/scaled size
                      canvas.height = this.naturalHeight; // or 'height' if you want a special/scaled size
                      canvas.getContext('2d').drawImage(this, 0, 0);
                      resolve(canvas.toDataURL('image/png').replace(/^data:image\/(png|jpg);base64,/, ''));
                    };
                    image.onerror = function(e) {
                      reject(e);
                    };
                })
            }
            $scope.images.forEach(function(src) {
              promises.push(loadImage(src));
            })
            return $q.all(promises).then(function(results) {
               $scope.results = results;
                return results;
            });
    }


    $scope.downloadPDFReimpresion = function(boton) {
        $scope.images = [];
        var baseUrl = config.host;
        if (baseUrl.endsWith('/')) baseUrl = baseUrl.slice(0, -1);

        baseUrl = baseUrl.replace(/\/(api|v1)(?=\/|$)/g, '');
        // Asegurar que baseUrl termina con una sola barra
        if (!baseUrl.endsWith('/')) baseUrl = baseUrl + '/';

        if ($scope.modelo.url && $scope.modelo.url.startsWith('http')) {
            $scope.images.push($scope.modelo.url);
        } else {
            $scope.images.push(baseUrl + 'storage/uploads/pcd/' + $scope.modelo.url);
        }
        // Si el QR es una url relativa, construir la ruta igual que la imagen
        if ($scope.modelo.qr_base64 && $scope.modelo.qr_base64.startsWith('http')) {
            $scope.images.push($scope.modelo.qr_base64);
        } else if ($scope.modelo.qr_base64 && $scope.modelo.qr_base64.match(/^[A-Za-z0-9+/=]+$/) && !$scope.modelo.qr_base64.startsWith('data:image')) {
            // Es base64 puro, no nombre de archivo
            $scope.images.push('data:image/png;base64,' + $scope.modelo.qr_base64);
        } else if ($scope.modelo.qr_base64 && !$scope.modelo.qr_base64.startsWith('data:image')) {
            $scope.images.push(baseUrl + 'storage/uploads/pcd/' + $scope.modelo.qr_base64);
        } else {
            $scope.images.push($scope.modelo.qr_base64);
        }

        console.log('certificadoReimpresionCtrl archivo REIMPRESION')

        var promise= preLoadImage();
       
        promise.then(function(response){
             if (!response[0] || !response[1]) {
                alert('No se pudo cargar la imagen o el QR. Verifica que la URL de la foto y el QR sean correctas y accesibles.');
                return;
            }
            
            var dd = {
                content: [
                                    {image:'front',width: 240,height: 155, margin: [0, 0]},
                    {                        
                        columns: [
                            {image: 'data:image/png;base64,'+response[0],width: 65,height:65, absolutePosition: {x: 5, y: 15}},
                            {
                                stack: [
                                    {text: 'N° D-'+$scope.modelo.idcertificado, absolutePosition: {x: 165, y: 15},width: 250,style:{bold:false, fontSize: 8,color:'black'}},
                                    {text: 'NOMBRES: '+$scope.nombres, absolutePosition: {x: 90, y: 50},width: 250,style:{bold:true, fontSize: 6}},
                                    {text: 'APELLIDOS: '+$scope.apellidos, absolutePosition: {x: 90, y: 60},width: 250,style:{bold:true, fontSize:6}},
                                    {text: $scope.documento+' '+$scope.cedula,absolutePosition: {x: 90, y: 70},width: 250,style:{bold:true, fontSize: 6}},
                                    {text: 'FECHA DE NACIMIENTO: '+$scope.fechancimiento, absolutePosition: {x: 90, y: 80},width: 300,style:{bold:false, fontSize:6}},
                                    {text: 'SEXO: '+$scope.sexo, absolutePosition: {x: 90, y: 90},width: 250,style:{bold:false, fontSize:6}},
                                    {text: 'TELÉFONO:'+$scope.telefono, absolutePosition: {x: 150, y: 90},width: 65,style:{bold:false, fontSize: 6}},
                                    {

                                         alignment: 'justify',
                                        columns: [
                                            {text: 'FECHA EMISIÓN:\n'+$filter('date')(moment($scope.modelo.fechaemision, "DD/MM/YYYY").toDate(),"dd/MM/y"), absolutePosition: {x: 90, y: 100},width: 65,style:{bold:false, fontSize: 6}},
                                            {text: 'FECHA VENC.:\n'+$filter('date')(moment($scope.modelo.fechavencimiento, "DD/MM/YYYY").toDate(),"dd/MM/y"), absolutePosition: {x: 150, y: 100}, width: 65,style:{bold:false, fontSize: 6}},
                                        ]
                                    },

                                    //{text: $scope.modelo.presidente,absolutePosition: {x: 15, y: 120},width: 250,style:{bold:true, fontSize: 7,color:"white"}},
                                    //{text: 'PRESIDENTE', absolutePosition: {x: 16, y: 130},width: 250,style:{bold:true, fontSize: 7,color:"white"}}

                                ],
                                
                            }
                        ]
                    },
                    {image:'back',width: 240,height: 155, margin: [0, 0] ,pageBreak: 'before'},
                    {

                        alignment: 'justify',
                        columns: [
                            {image: 'data:image/png;base64,'+response[1],width: 65,height: 65, absolutePosition: {x: 5, y: 60}},
                            {
                                width: 70,
                                absolutePosition: {x: 80, y: 25},
                                stack: [
                                    {style: 'superMargin',
                                        table: {
                                            headerRows: 1,widths: [45,50,30],
                                            body: $scope.buildTableBodyPvc(response)},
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
                                    {text: 'Alergia a: '+($scope.alergia ? $scope.alergia : 'Ningún Componente'), absolutePosition: {x:80, y:100 },width: 120,style:{bold:false, fontSize: 7}},
                                    {text: 'Grupo Sanguineo: '+$scope.TipoSangre, absolutePosition: {x: 80, y: 110},width: 90,style:{bold:false, fontSize: 7}},
                                ]
                            },
                            {
                             alignment: 'left',
                                columns: [
                                
                                    {text: $scope.etnia,absolutePosition: {x: 80, y: 120},width: 400,style:{bold:false, fontSize: 7}},                                                                             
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
                pageMargins: [ 0, 0, 5, 5 ],
                images: {
                    building: 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABQUAAABVCAIAAAB/1BUHAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAWfZJREFUeNrsfQl8FdXZ/tyEkEtCSBBIICCJaMJmADVRkSAoqAguLFoVF4TPVkPtp1Qt1PZf1FZFa4vWCvazBVGJC4uoBKuCbHFNBAx7IpgEEkhCIHtys9z7f2bee09OZuZObhbC9j6/S5g5c857lnnPmfOc5T02l8ulMBgMBoPBYDAYDAaDcY7Bj4uAwWAwGAwGg8FgMBjMhxkMBoPBYDAYDAaDwWA+zGAwGAwGg8FgMBgMBvNhBoPBYDAYDAaDwWAwmA8zGAwGg8FgMBgMBoPBfJjBYDAYDAaDwWAwGAzmwwwGg8FgMBgMBoPBYDAfZjAYDAaDwWAwGAwGg/kwg8FgMBgMBoPBYDAYzIcZDAaDwWAwGAwGg8FgPsxgMBgMBoPBYDAYDAbzYQaDwWAwGAwGg8FgMJgPMxgMBoPBYDAYDAaDwXyYwWAwGAwGg8FgMBgM5sMMBoPBYDAYDAaDwWAwH2YwGAwGg8FgMBgMBoP5MIPBYDAYDAaDwWAwGMyHGQwGg8FgMBgMBoPBYD7MYDAYDAaDwWAwGAwG82EGg8FgMBgMBoPBYDCYDzMYDAaDwWAwGAwGg8F8mMFgMBgMBoPBYDAYDObDDAaDwWAwGAwGg8FgnDT8fwEGAHr9FfyJeAgqAAAAAElFTkSuQmCC',
                    front: config.front,
                    back: config.back,
                }

            }
            if(boton=="pdf"){
                pdfMake.createPdf(dd).download();
            }else if(boton=="print"){
                pdfMake.createPdf(dd).print();
            }else if(boton=="preview"){
                pdfMake.createPdf(dd).open();
            }

           // $scope.downloadEmail();
        }, function(data) {
        });      


    };


    $scope.buildTableBodyPvc= function(response) {
        var body = [];
        var dataRow=[];
        body.push([{text: 'Discapacidad', style: {fontSize:6,alignment: 'center'}},{text: 'Específica', style: {fontSize: 6,alignment: 'center'}}, {text: 'Grado', style: {fontSize: 6,alignment: 'center'}}]);
        angular.forEach($scope.modelo.discapacidades,function(value,key) {
            dataRow = [
                         {text: value.general, style: {fontSize: 6,alignment: 'center'}},
                         {text: value.especifica, style: {fontSize: 6,alignment: 'center'}},
                         {text: value.valorGradosDiscapacidades,style: {fontSize: 6,alignment: 'center'}}
                      ];

            body.push(dataRow);
        });
        return body;
    }



  
   
    if(angular.isDefined($routeParams.id)){
        var id=$routeParams.id;
        angular.element(function () {
            certificarCrudService.getCertificadoByIdCertificado($auth.getToken(),id).then(function(response){
                angular.forEach(response.data,function(obj){
                    // Asignar todos los valores del formulario según la respuesta del backend
                    $scope.modelo.idcertificado = obj.numero_certificado || '';
                    $scope.modelo.medico = { id: obj.codigoMedico, nombre: obj.nombreMedico, registromedico: obj.RegistroMedico } || {};
                    $scope.modelo.historiamedica = obj.numero_historia_medica || '';
                    $scope.modelo.id = obj.id || '';
                    $scope.modelo.idpersona = obj.personaId || '';
                    $scope.modelo.folio = obj.numero_folio || '';
                    $scope.modelo.fechaemision = obj.fechaEmision || '';
                    $scope.modelo.fechavencimiento = obj.fechaVencimiento || '';
                    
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
                    $scope.TipoSangre = obj.TipoSangre || '';
                    $scope.alergia = obj.Alergia || '';
                    $scope.telefono = obj.telefono || '';
                    $scope.modelo.discapacidades = [];
                    $scope.fechancimiento = obj.FechaNacimiento || '';

                    $scope.modelo.url = obj.file_name || '';
                    if(obj.url_foto){
                        $scope.loadFotoFromServerReimpresion(obj.url_foto);
                    }
                    $scope.modelo.qr_base64 = obj.qr_base64 || '';
                    $scope.modelo.motivo = obj.motivo || '';
                    $scope.modelo.presidente = obj.presidente || '';
                    $scope.documento = obj.documento || '';
                    certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(), obj.personaId).then(function(response){
                        $scope.modelo.discapacidades = angular.fromJson(response.data);
                        $scope.discapacidadesRegistradas = false;
                    }, function(data) {
                        messageBoxComunService.showDialog(null, null, "La persona no tiene discapacidad asociada y no podrá emitir el certificado", null, 'alert');
                        $scope.discapacidadesRegistradas = true;
                    });
                });
            });
        });
    }         

}]);