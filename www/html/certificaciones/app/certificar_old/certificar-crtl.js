'use strict';

angular.module('webJbApp.certificarModule').controller('certificarCtrl',['$auth','$location','$rootScope','certificarCrudService','$scope',
                                                                         'messageBoxComunService','$cookieStore','loginCrudService',
                                                                         'catalogoService','$filter','$q','broadCastComunService','$timeout', '$log','personaCrudService','Upload','config','$base64','$routeParams',
                                                                         function($auth,$location,$rootScope,
                                                                              certificarCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$timeout,  $log,personaCrudService,Upload,config,$base64,$routeParams){  
    var _video = null,
    patData = null;
    $scope.data = null;
    $scope.selectedItem = null;
    $scope.searchText = null;
    $scope.sitio="si";
    $scope.mostrarCamara=true;
    $scope.validaCertificadoExiste=false;    
    $scope.botonSuccesVisible=true;
    $scope.imagenCargada=false;
    $scope.desActivarTabFoto=true;
    $scope.desBotonSiguiente=true;
    $scope.sexonoregistrado=false;
    $scope.direccionregistrada=false;                                                                                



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
            presidente:''
        };
    } 

    $scope.setModelo();

  
    $scope.NewCertificado=function(){
        $scope.setModelo();
        $scope.tabIndex=0;        
        $scope.desActivarTabFoto=true;
        $scope.selectedItem=null;
       // $scope.searchForm.setPristine();
       // $scope.searchForm.setUntouched();
        $scope.validaCertificadoExiste=false;
        $scope.botonSuccesVisible=true;

    }


    $scope.onActivarTabFoto=function(me){
        $scope.tabIndex=1;        
        $scope.desActivarTabFoto=false;
    }

    $scope.patOpts = {x: 0, y: 0, w: 25, h: 25};

    // Setup a channel to receive a video property
    // with a reference to the video element
    // See the HTML binding in main.html
    $scope.channel = {};

    $scope.webcamError = false;
    $scope.onError = function (err) {
        $scope.$apply(
            function() {
                $scope.webcamError = err;
            }
        );
    };

    $scope.onSuccess = function () {
        // The video element contains the captured camera data
        _video = $scope.channel.video;
        $scope.$apply(function() {
            $scope.patOpts.w = _video.width;
            $scope.patOpts.h = _video.height;
            //$scope.showDemos = true;
        });
    };

    $scope.onStream = function (stream) {
        // You could do something manually with the stream.
    };

    $scope.makeSnapshot = function() {
        if (_video) {
            var patCanvas = document.querySelector('#snapshot');
            if (!patCanvas) return;

            patCanvas.width = _video.width;
            patCanvas.height = _video.height;
            var ctxPat = patCanvas.getContext('2d');

            var idata = getVideoData($scope.patOpts.x, $scope.patOpts.y, $scope.patOpts.w, $scope.patOpts.h);
            ctxPat.putImageData(idata, 0, 0);   
            sendSnapshotToServer(patCanvas.toDataURL());
            $scope.imagenCargada=true;
            patData = idata;
        }
    };



    
    /**
     * Redirect the browser to the URL given.
     * Used to download the image by passing a dataURL string
     */
    $scope.downloadSnapshot = function downloadSnapshot(dataURL) {
        window.location.href = dataURL;
    };
    
    $scope.selectedItemChange=function(){
        
        if($scope.selectedItem){
            $scope.modelo.discapacidades=[];
            if(!$scope.selectedItem.sexo){
                $scope.sexonoregistrado=true; 
            }else{
                $scope.sexonoregistrado=false; 

            }
            if(!$scope.selectedItem.pais){
                $scope.direccionregistrada=true; 
            }else{
                $scope.direccionregistrada=false; 

            }

            if(!$scope.selectedItem.estado){
                $scope.direccionregistrada=true; 
            }else{
                $scope.direccionregistrada=false; 

            }

            if(!$scope.selectedItem.municipio){
                $scope.direccionregistrada=true; 
            }else{
                $scope.direccionregistrada=false; 

            }
            

            certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(),$scope.selectedItem.Id).then(function(response){
                $scope.modelo.discapacidades= angular.fromJson(response.data); 
                $scope.modelo.idpersona=$scope.selectedItem.Id;
                $scope.discapacidadesRegistradas=false;        
                $scope.desBotonSiguiente=false;        
            }, function(data) {
                $scope.discapacidadesRegistradas=true;    
                var error= angular.fromJson(data.data); 
            });
            certificarCrudService.getCertificadoByIdPersona($auth.getToken(),$scope.selectedItem.Id).then(function(response){
                $scope.validaCertificadoExiste=true;    
            }, function(data) {
                $scope.validaCertificadoExiste=false;    
                var error= angular.fromJson(data.data); 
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


  

    $scope.fechaemision=moment();
    $scope.fechavencimiento=moment();
    $scope.fechavencimiento.add(10, 'years');
    $scope.modelo.fechavencimiento=$scope.fechavencimiento;
    $scope.modelo.fechaemision=moment();

    //$scope.fechavencimiento= $scope.fechavencimiento.setDate($scope.fechavencimiento.getDate() + 5);

    $scope.fechavencimiento = $filter('date')($scope.fechavencimiento.toDate(),"d/MM/y");
    $scope.fechaemision = $filter('date')($scope.fechaemision.toDate(),"d/MM/y");
   


    function SuccesSend(result){
        angular.forEach(result, function(value, key) {
            messageBoxComunService.showDialog(null, null,value.mensaje.msg,null,'alert');
            $scope.modelo.idcertificado=value.mensaje.certificado;
            $scope.botonSuccesVisible=false;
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
        certificarCrudService.postDataCerticar($auth.getToken(),$scope.modelo).then(function(response){
            var result= angular.fromJson(response.data); 
            SuccesSend(result);
        }, function(data) {
            var error= angular.fromJson(data.data); 
            ErrorSend(error);
        });             
       
    }

    
    catalogoService.getPresidenteActual($auth.getToken()).then(function(response){
        $scope.modelo.presidente = response.data[0].nombre;
    }).catch(function(err){
        //console.log(err);
    });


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
        $scope.desBotonSiguiente=true;
        if(query.length>=4){
            var personasPromise = certificarCrudService.getPersonasForAutocomplete($auth.getToken(),query).then(function(response){
                $scope.personas=angular.fromJson(response.data); 
                return response.data;
            });
        }  
    }
    

    $scope.cargarDesdeArchivo=function(){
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
        var canvas = document.querySelector('#snapshotCargar');
        var ctx = canvas.getContext('2d');
        var img = new Image;

        if (file) {
                file.upload = Upload.upload({
                url: 'http://'+config.host+'/certificar/upload/image' 
                     + '?bearer=' + $auth.getToken()+'&idpersona='+$scope.modelo.idpersona,
                data: {file: file}
            });
        
            file.upload.then(function (response) {
                $timeout(function () {
                    file.result = response.data;
                    img.onload = function(){
                      canvas.width=400;
                      canvas.height=300;
                      ctx.drawImage(img,0,0,img.width,img.height,0,0,400,300); // Or at whatever offset you like
                    };
                    img.src = 'http://'+config.host1+"/"+response.data.ruta;
                    $scope.modelo.url=response.data.nombrearchivo;
                    $scope.imagenCargada=true;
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
                return $q(function(resolve,reject) {
                    var image = new Image();
                    image.crossOrigin = "Anonymous";
                    image.src = src;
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
<<<<<<< HEAD
            $scope.images.forEach(function(src) {
              promises.push(loadImage(src));
=======
            console.log('por aquui::: ',$scope.images)
            $scope.images.forEach(function(src) {
              promises.push(loadImage(src));
              console.log("src", src)
>>>>>>> master
            })
            return $q.all(promises).then(function(results) {
               $scope.results = results;
                return results;
            });
    }



   
<<<<<<< HEAD
    $scope.downloadPDF = function(boton) {
=======
    $scope.downloadPDF = function(boton) { 
>>>>>>> master
        $scope.images=[];
        //$scope.images.push('http://localhost/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+$scope.modelo.idpersona+'.png');
        $scope.images.push(config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+$scope.modelo.url);
        $scope.images.push(config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/qr/'+$scope.modelo.idcertificado+'.png');
        var promise= preLoadImage();     
<<<<<<< HEAD
        promise.then(function(response){
=======
        console.log("promise", promise)
        promise.then(function(response){
            console.log("response", response)
            console.log("response", $scope.modelo)
            console.log("response", $scope.modelo.discapacidades)
>>>>>>> master
            var dd = {
                content: [                    
                    {image:'front',width: 240,height: 155, margin: [0, 0]},
                    {                        
                        columns: [
                            {image: 'data:image/png;base64,'+response[0],width: 65,height:65, absolutePosition: {x: 5, y: 15}},
                            {
                                stack: [
                                    {text: 'N° D- '+$scope.modelo.idcertificado, absolutePosition: {x: 165, y: 15},width: 250,style:{bold:true, fontSize: 8,color:'black'}},
                                    {text: 'NOMBRES: '+$scope.selectedItem.Nombres, absolutePosition: {x: 90, y: 50},width: 250,style:{bold:true, fontSize: 6}},
                                    {text: 'APELLIDOS: '+$scope.selectedItem.Apellidos, absolutePosition: {x: 90, y: 60},width: 250,style:{bold:true, fontSize:6}},
                                    {text: $scope.selectedItem.documento + ' ' + $scope.selectedItem.Cedula, absolutePosition: {x: 90, y: 70},width: 250,style:{bold:true, fontSize: 6}},
                                    {text: 'FECHA DE NACIMIENTO: '+$scope.selectedItem.FechaNacimiento, absolutePosition: {x: 90, y: 80},width: 300,style:{bold:false, fontSize:6}},
                                    {text: 'SEXO:'+$scope.selectedItem.sexo, absolutePosition: {x: 90, y: 90},width: 250,style:{bold:false, fontSize:6}},
                                    {text: 'TELÉFONO:'+$scope.selectedItem.telefono, absolutePosition: {x: 150, y: 90},width: 65,style:{bold:false, fontSize: 6}},
                                    {

<<<<<<< HEAD
                                         alignment: 'justify',
                                        columns: [
                                            {text: 'FECHA EMISIÖN:\n'+$filter('date')($scope.modelo.fechaemision.toDate(),"dd/MM/y"), absolutePosition: {x: 90, y: 100},width: 65,style:{bold:false, fontSize: 6}},
=======
                                        alignment: 'justify',
                                        columns: [
                                            {text: 'FECHA EMISIÓN:\n'+$filter('date')($scope.modelo.fechaemision.toDate(),"dd/MM/y"), absolutePosition: {x: 90, y: 100},width: 65,style:{bold:false, fontSize: 6}},
>>>>>>> master
                                            {text: 'FECHA VENC.:\n'+$filter('date')($scope.modelo.fechavencimiento.toDate(),"dd/MM/y"), absolutePosition: {x: 150, y: 100}, width: 65,style:{bold:false, fontSize: 6}},
                                        ]
                                    },



                                ],
                                
                            }
                        ]
<<<<<<< HEAD
                    },
=======
                    }, 
>>>>>>> master
                    {image:'back',width: 240,height: 155, margin: [0, 0] ,pageBreak: 'before'},
                    {

                        alignment: 'justify',
                        columns: [
                            {image: 'data:image/png;base64,'+response[1],width: 65,height: 65, absolutePosition: {x: 5, y: 60}},
                            {
                                width: 70,
<<<<<<< HEAD
                               // absolutePosition: {x: 80, y: 25},
                                stack: [
                                    {style: 'superMargin',
                                        table: {
                                            headerRows: 1,widths: [100],
=======
                                absolutePosition: {x: 80, y: 25},
                                stack: [
                                    {style: 'superMargin',
                                        table: {
                                            headerRows: 1,widths: [45,50,30],
>>>>>>> master
                                            body: $scope.buildTableBodyPvc(response)},
                                            layout: 'headerLineOnly'
                                    },
                                    
                                ]
                            },    
                            {
                                alignment: 'justify',
                                columns: [
<<<<<<< HEAD
                                    //{text: 'INF. MÉDICA:\n'+$scope.selectedItem.registroMedico, absolutePosition: {x: 80, y: 65},width: 65,style:{bold:true, fontSize: 6}},
                                    //{text: 'ALERGIA A:\n'+$scope.selectedItem.Alergia, absolutePosition: {x:125, y: 65},width: 65,style:{bold:true, fontSize: 6}},
                                   // {text: 'GRUPO SANGUINIO:\n'+$scope.selectedItem.TipoSangre, absolutePosition: {x: 170, y: 65},width: 90,style:{bold:true, fontSize: 6}},
                                    {text: 'Alergia a:'+$scope.selectedItem.Alergia, absolutePosition: {x:80, y:100 },width: 65,style:{bold:false, fontSize: 7}},
                                    {text: 'Grupo Sanguineo:'+$scope.selectedItem.TipoSangre, absolutePosition: {x: 80, y: 110},width: 90,style:{bold:false, fontSize: 7}},
                                ]
                            },
                            {
                             alignment: 'left',
                                columns: [
                                
                                    {text: $scope.selectedItem.etnia,absolutePosition: {x: 80, y: 120},width: 400,style:{bold:false, fontSize: 7}},                                             
                                
                             ]
                            },    
                        ],
                    },                             
=======
                    
                                ]
                            }                 
                        ],
                    },  
                                                
>>>>>>> master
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






    $scope.buildTableBody= function(response) {
        var body = [];
        var dataRow=[];
        body.push([{text: 'Discapacidad', style: {fontSize: 7,alignment: 'center'}},{text: 'Específica', style: {fontSize: 7,alignment: 'center'}}, {text: 'Grado', style: {fontSize: 7,alignment: 'center'}}]);
        angular.forEach($scope.modelo.discapacidades,function(value,key) {
            dataRow = [
                         {text: value.TipoDiscapacidad, style: {fontSize: 7,alignment: 'center'}},
                         {text: value.especifica, style: {fontSize: 7,alignment: 'center'}},
                         {text: value.valorGradosDiscapacidades,style: {fontSize: 7,alignment: 'center'}}

                      ];

            body.push(dataRow);
        });
        return body;
    }
    
    $scope.getDataUri =function(url) {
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

    
}]).controller('certificadoReimpresionCtrl1',['$auth','$location','$rootScope','certificarCrudService','$scope',
                                                                         'messageBoxComunService','$cookieStore','loginCrudService',
                                                                         'catalogoService','$filter','$q','broadCastComunService','$timeout', '$log','personaCrudService','Upload','config','$base64','$routeParams',
                                                                         function($auth,$location,$rootScope,
                                                                              certificarCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$timeout,  $log,personaCrudService,Upload,config,$base64,$routeParams){  
    var _video = null,
    patData = null;

    $scope.data = null;
    $scope.selectedItem = null;
    $scope.searchText = null;
    $scope.sitioReimpresion="no";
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
    }


    $scope.patOpts = {x: 0, y: 0, w: 25, h: 25};

    // Setup a channel to receive a video property
    // with a reference to the video element
    // See the HTML binding in main.html
    $scope.channel = {};

    $scope.webcamError = false;
    $scope.onError = function (err) {
        $scope.$apply(
            function() {
                $scope.webcamError = err;
            }
        );
    };

    $scope.onSuccess = function () {
        // The video element contains the captured camera data
        _video = $scope.channel.video;
        $scope.$apply(function() {
            $scope.patOpts.w = _video.width;
            $scope.patOpts.h = _video.height;
            //$scope.showDemos = true;
        });
    };

    $scope.onStream = function (stream) {
        // You could do something manually with the stream.
    };

    $scope.makeSnapshot = function() {
        if (_video) {
            var patCanvas = document.querySelector('#snapshot');
            if (!patCanvas) return;

            patCanvas.width = _video.width;
            patCanvas.height = _video.height;
            var ctxPat = patCanvas.getContext('2d');

            var idata = getVideoData($scope.patOpts.x, $scope.patOpts.y, $scope.patOpts.w, $scope.patOpts.h);
            ctxPat.putImageData(idata, 0, 0);   
            sendSnapshotToServer(patCanvas.toDataURL());
            $scope.imagenCargada=true;
            patData = idata;
        }
    };


    $scope.loadFotoFromServerReimpresion =function($strDataURI){
        var myCanvas = document.querySelector('#snapshot');
        var ctx = myCanvas.getContext('2d');
        var img = new Image();
        img.origin = 'anonymous';
        img.crossOrigin = 'anonymous';       
        img.onload = function(){
            myCanvas.width=300;
            myCanvas.height=200;
            ctx.drawImage(img,0,0,img.width,img.height,0,0,300,200); // Or at whatever offset you like
            $scope.imagenCargada=true;

         // ctx.drawImage(img,0,0); // Or at whatever offset you like
        };
        img.src = "http://"+$strDataURI;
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
<<<<<<< HEAD
=======
        console.log('en success send')
>>>>>>> master
        angular.forEach(result, function(value, key) {
            messageBoxComunService.showDialog(null, null,value.mensaje.msg,null,'alert');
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
        $scope.imagenCargada=false;  
        console.log($scope.sitioReimpresion); 
        if($scope.sitioReimpresion=="si"){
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
        var canvas = document.querySelector('#snapshotCargar');
        var ctx = canvas.getContext('2d');
        var img = new Image;
        if (file) {
            file.upload = Upload.upload({
                url: 'http://'+config.host+'/certificar/upload/image' + '?bearer=' + $auth.getToken()+'&idpersona='+$scope.modelo.idpersona,
                data: {file: file}
            });
            file.upload.then(function (response) {
                $timeout(function () {
                    file.result = response.data;
                    img.onload = function(){
                      canvas.width=400;
                      canvas.height=300;
                      ctx.drawImage(img,0,0,img.width,img.height,0,0,400,300); // Or at whatever offset you like

                    };
                    img.src = 'http://'+config.host1+"/"+response.data.ruta;
                    $scope.modelo.url=response.data.nombrearchivo;
                    $scope.imagenCargada=true;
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
           //    var deferred = $q.defer();
            var promises = [];

            function loadImage(src) {
                return $q(function(resolve,reject) {
                    var image = new Image();
                    image.src = src;
                   // image.origin = 'anonymous';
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


<<<<<<< HEAD
    $scope.downloadPDFReimpresion = function(boton) {
=======
    $scope.downloadPDFother = function(boton) {
>>>>>>> master
        $scope.images=[];
        //$scope.images.push('http://localhost/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+$scope.modelo.idpersona+'.png');
        $scope.images.push(config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+$scope.modelo.url);
        $scope.images.push(config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/qr/'+$scope.modelo.idcertificado+'.png');
<<<<<<< HEAD
        
=======
        console.log($scope.images)
>>>>>>> master
        var promise= preLoadImage();     
        promise.then(function(response){
            var dd = {
                content: [
<<<<<<< HEAD
                                    {image:'front',width: 240,height: 155, margin: [0, 0]},
=======
                        {image:'front',width: 240,height: 155, margin: [0, 0]},
>>>>>>> master
                    {                        
                        columns: [
                            {image: 'data:image/png;base64,'+response[0],width: 65,height:65, absolutePosition: {x: 5, y: 15}},
                            {
                                stack: [
                                    {text: 'N° D- '+$scope.modelo.idcertificado, absolutePosition: {x: 165, y: 15},width: 250,style:{bold:false, fontSize: 8,color:'black'}},
                                    {text: 'NOMBRES: '+$scope.nombres, absolutePosition: {x: 90, y: 50},width: 250,style:{bold:true, fontSize: 6}},
                                    {text: 'APELLIDOS: '+$scope.apellidos, absolutePosition: {x: 90, y: 60},width: 250,style:{bold:true, fontSize:6}},
                                    {text: $scope.documento+' '+$scope.cedula,absolutePosition: {x: 90, y: 70},width: 250,style:{bold:true, fontSize: 6}},
                                    {text: 'FECHA DE NACIMIENTO: '+$scope.fechancimiento, absolutePosition: {x: 90, y: 80},width: 300,style:{bold:false, fontSize:6}},
                                    {text: 'SEXO: '+$scope.sexo, absolutePosition: {x: 90, y: 90},width: 250,style:{bold:false, fontSize:6}},
                                    {text: 'TELÉFONO:'+$scope.telefono, absolutePosition: {x: 150, y: 90},width: 65,style:{bold:false, fontSize: 6}},
                                    {

                                         alignment: 'justify',
                                        columns: [
                                            {text: 'FECHA EMISIÖN:\n'+$filter('date')($scope.modelo.fechaemision.toDate(),"dd/MM/y"), absolutePosition: {x: 90, y: 100},width: 65,style:{bold:false, fontSize: 6}},
                                            {text: 'FECHA VENC.:\n'+$filter('date')($scope.modelo.fechavencimiento.toDate(),"dd/MM/y"), absolutePosition: {x: 150, y: 100}, width: 65,style:{bold:false, fontSize: 6}},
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
<<<<<<< HEAD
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
                                    {text: 'Alergia a: '+$scope.alergia, absolutePosition: {x:80, y:100 },width: 65,style:{bold:false, fontSize: 7}},
                                    {text: 'Grupo Sanguineo: '+$scope.TipoSangre, absolutePosition: {x: 80, y: 110},width: 90,style:{bold:false, fontSize: 7}},
                                ]
                            },
                            {
                             alignment: 'left',
                                columns: [
                                
                                    {text: $scope.etnia,absolutePosition: {x: 80, y: 120},width: 400,style:{bold:false, fontSize: 7}},                                                                             
                             ]
                            },                 
=======
                                      
>>>>>>> master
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
                    front: config.front,
                    back: config.back,
                }

            }
            if(boton=="pdf"){
                pdfMake.createPdf(dd).download();
<<<<<<< HEAD
=======
                //pdfMake.createPdf(dd).download();
>>>>>>> master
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



    $scope.buildTableBody= function(response) {
        var body = [];
        var dataRow=[];
        body.push([{text: 'Discapacidad', style: {fontSize: 7,alignment: 'center'}},{text: 'Específica', style: {fontSize:7,alignment: 'center'}}, {text: 'Grado', style: {fontSize: 7,alignment: 'center'}}]);
        angular.forEach($scope.modelo.discapacidades,function(value,key) {
            dataRow = [
                         {text: value.TipoDiscapacidad, style: {fontSize: 7,alignment: 'center'}},
                         {text: value.especifica, style: {fontSize: 7,alignment: 'center'}},
                         {text: value.valorGradosDiscapacidades,style: {fontSize: 7,alignment: 'center'}}

                      ];

            body.push(dataRow);
        });
        return body;
    }


    


    $scope.getDataUri =function(url) {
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
   
    if(angular.isDefined($routeParams.id)){
        var id=$routeParams.id;
        //$scope.modelo.idpersona=$routeParams.id;
        angular.element(function () {
            certificarCrudService.getCertificadoByIdCertificado($auth.getToken(),id).then(function(response){
                angular.forEach(response.data,function(obj){
                    $scope.modelo.idcertificado=obj.numeroCertificado;
                    $scope.modelo.medico= {"id":obj.codigoMedigo}; 
                    $scope.modelo.medico.registromedico=obj.RegistroMedico;
                    $scope.modelo.historiamedica= obj.numeroHistoriaMedica; 
                    $scope.modelo.id=obj.id;
                    $scope.modelo.idpersona=obj.personaId;
                    $scope.documento= obj.documento;
                    //$scope.modelo.fechaemision=  obj.fechaVencimiento; 
                    //$scope.modelo.fechavencimiento=  obj.fechaEmision;
                    $scope.modelo.folio=  obj.numeroFolio;
                    $scope.nombres= angular.uppercase(obj.Nombres);
                    $scope.cedula= obj.Cedula;
                    $scope.apellidos =angular.uppercase(obj.Apellidos);
                    $scope.sexo=angular.uppercase(obj.Sexo);
                    $scope.alergia=obj.Alergia;
                    $scope.etnia=obj.etnia;
                    $scope.TipoSangre=obj.TipoSangre;
                    $scope.telefono=obj.telefono;
                    $scope.modelo.discapacidades=[];
                    $scope.fechancimiento=obj.FechaNacimiento;
                    $scope.loadFotoFromServerReimpresion(config.host1+'/upload/fotos/'+obj.urlFoto);
                    $scope.modelo.url=obj.urlFoto;
             
                    certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(),obj.personaId).then(function(response){
                        $scope.modelo.discapacidades= angular.fromJson(response.data); 
                        $scope.discapacidadesRegistradas=false;                      
                    }, function(data) {
                        messageBoxComunService.showDialog(null, null,"La persona no tiene discapacidad asociada y no podrá emitir el certificado",null,'alert');
                        $scope.discapacidadesRegistradas=true;    
                        var error= angular.fromJson(data.data); 
                    });
                });
            });  
        });
    }         

}]).controller('certificadoIndexCtrl',['$auth','$location','$rootScope','certificarCrudService','$scope',
                                                                         'messageBoxComunService','$cookieStore','loginCrudService',
                                                                         'catalogoService','$filter','$q','broadCastComunService','$timeout', '$log','personaCrudService','Upload','config','$base64',
                                                                         function($auth,$location,$rootScope,
                                                                              certificarCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$timeout,  $log,personaCrudService,Upload,config,$base64){  
    

    $scope.activarBotonEditar=false;
       
   
    loginCrudService.getLoginUserName($auth.getToken()).then(function(data){
<<<<<<< HEAD
        $rootScope.user=data.data;
=======
        $rootScope.user=data.data.user;
>>>>>>> master
    });
   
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
    
    $scope.grid = {
        enableRowSelection: true,
        enableRowHeaderSelection: true,
        paginationPageSizes: [10, 15, 20],
        paginationPageSize: 10,
        onRegisterApi: function (gridApi) {
            $scope.gridOptions1 = gridApi;
            gridApi.selection.on.rowSelectionChanged($scope,function(row){
                $scope.selectedItem =row.entity;
                $scope.activarBotonEditar=true;
                $scope.activarBotonEliminar=true;
            });
        }
    };      
    $scope.grid.multiSelect = false;
    $scope.grid.modifierKeysToMultiSelect = false;
    $scope.grid.noUnselect = true;
    
    $scope.select =function(){
        if ($scope.search){
            certificarCrudService.getCerfificadosBySearh($auth.getToken(),$scope.search).then(function(response){
                $scope.grid.data = response.data;
            }); 
        }else{
            certificarCrudService.getCerfificados($auth.getToken()).then(function(response){
                $scope.grid.data = response.data;
            }); 
        }
    } 

    $scope.getDataGrid = function(){
        certificarCrudService.getCerfificados($auth.getToken()).then(function(response){
            $scope.grid.data = response.data;
        }); 
    }
    $scope.getDataGrid();

    $scope.editarItem = function(){
        if($scope.selectedItem){
            $location.path("/persona/discapacidad/editar/id"+$scope.selectedItem.Codigo);
        }
    }
     
}]);

