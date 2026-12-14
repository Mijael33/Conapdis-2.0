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
    $scope.sitio="si";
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
        $scope.images=[];
        //$scope.images.push('http://localhost/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+$scope.modelo.idpersona+'.png');
        $scope.images.push(config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+$scope.modelo.url);
        $scope.images.push(config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/qr/'+$scope.modelo.idcertificado+'.png');
        
        var promise= preLoadImage();     
        promise.then(function(response){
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
                                    {text: 'Alergia a: '+$scope.alergia, absolutePosition: {x:80, y:100 },width: 120,style:{bold:false, fontSize: 7}},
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
                    building: 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABQUAAABVCAIAAAB/1BUHAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAWfZJREFUeNrsfQl8FdXZ/tyEkEtCSBBIICCJaMJmADVRkSAoqAguLFoVF4TPVkPtp1Qt1PZf1FZFa4vWCvazBVGJC4uoBKuCbHFNBAx7IpgEEkhCIHtys9z7f2bee09OZuZObhbC9j6/S5g5c857lnnPmfOc5T02l8ulMBgMBoPBYDAYDAaDcY7Bj4uAwWAwGAwGg8FgMBjMhxkMBoPBYDAYDAaDwWA+zGAwGAwGg8FgMBgMBvNhBoPBYDAYDAaDwWAwmA8zGAwGg8FgMBgMBoPBfJjBYDAYDAaDwWAwGAzmwwwGg8FgMBgMBoPBYDAfZjAYDAaDwWAwGAwGg/kwg8FgMBgMBoPBYDAYzIcZDAaDwWAwGAwGg8FgPsxgMBgMBoPBYDAYDAbzYQaDwWAwGAwGg8FgMJgPMxgMBoPBYDAYDAaDwXyYwWAwGAwGg8FgMBiMNqETFwGDwWAwGAwGg8FgtBrv7Sha/1PJwF5dcB0U4DczoTf+crGcEbC5XK4zMd0NdaX+AaH8/hgMBoPBYDAYDMapwrbD5fsKq77IPC479gwOGHVB6Bf7T+Dif67o07+7nQuK+XA74+dv7rxg5Hv8/hgMBoPBYDAYDEbH47N9x1ZnFFbVOq29BXX2mzosfPSA7kGd/bnQmA+3D0qPrM3+5o7hUyv5/TEYDAaDwWAwGIyORFVtw983/rz3aEWLQl3WP/TGwb0G9+7KBXha4czbP1xblXvohwf5zTEYDAaDwWAwGIwORnZx1d82HCiqcLQ04Pc/FzudTubDpxvOsH3eDXWlOd/dib+KYuOXx2AwGAwGg8FgMDqQDFfOX7vnaElVQ31DK34FJVWVtfWmkm0emESand29e3fhYc2aNS0K/vTTT9sknNTyKSkpueCCC0RcL7/8stHPpk2bRHZwgVujB3p6zTXXGIPDUcg39XCW8+HDOx6qKctQXyPTYcYpQlFR0Z49e3Kys7koGOcy9mjgcmCw0jIYjHMEG/cVvp+W+8KneyuqHM6G+tb9DhaW/emjXZUOE0o8duxYb1EvW7YMPDMsLCw6Ohq3r7zySouCR0VF4emIESNwDSEntZR27NgB9o5YKLqPPvrI6Gfz5s3ITrQGXOBW50EENwUeiey0C84kPpz3Y1L50bVMhRmnFqi0zzz9NBomLgrGuQzUAvy4HBistAwG41zAdweLX1m/793vso+UVDW0DQcKyv74YYaREm/cuNE6DY8++ujSpUu90nXvwe+//348nT9/vjVtbkcgxoULFzbrB/DGeC2C4xGyM3ny5PbKzhnDh/N3zi7NW66SYRszYgaDwWAwGAwGg9FBeGNTprO+ob1+B46WPvvJzg7Owo8//khUswPiOtmz0Io2EY2/w4cPb7uoM8CelrO+NG/HvZXHtmgL48/Q86EYDAaDwWAwGAzGGYmjJypOuUAwwNDQ0FbHSNt0x4wZc1ILCnx748aN4MOmi7rbEZSddqH3pzsfdlTsOrJzRm1ltpgWttkUl02xMStmnN7Izc1NTl4eFxc3adJN5LJz586UlLWJiaMTExNTU1PhggvTgKmpW6dPv9v4qLCwoKCgEDKbjX3Bgufnzft9ixJsEcT4CFlDOsUtkjR+/PjAQHuzZeIta97QuogsYFHyDAaDwWAwGKa468oLPtqW271b11rFr3f3rl0DO/UN6VRaWd1QV5+Re7ygtKqlAp0NDQcLywaEd/PF8yOPPPLyyy+v0UC3p5ZAWgBMuKSkZMqUKfjb6qQ2i+zsbHlD9dnMh0sO/f149ovOeqe2TFolwmDCikvR/jAYpztCQ0NlLpebmyNG9Sz4WP/+/b0xxszMLB+jbikZbgWQSCQVFw5HTUpKSlpa+kkimR0WEYPBYDAYDIYpgkPDuobX12nTcwXV+NUfKKnHXY/goNGX9BgQ1mn/oWOf/3iowlHno8D84xV//XjH4geu9sUzaDDoH6gs6B+uP/roI9o96ztodTGCt2gl85w5cyhgs3ub5YhAhhVtZ+/ChQtPEv0mbt9ee6E7jg9XHttaXZrRUFdaUbRFrHkGwe1kjw7qMSbiojtlz1XFq0oO/72uKkdsGFY5sI2IME0TMyNmnAF82OFwFBYWhIdH4DYrK0tM7e7cqW4awe2GDevxNDV1a2lpKVjftGnTcIGn48aNR8BVq1bhFnLgroXKILGxsTHr16+HN7vdHh+fQPwwJWUtPIOBw3NaWhqR6qysTPgk4ePHj6eUCEACRZ2QkEAu4JxGydYIDFR9Qg5ovml0yCPlNyYmhoIga/CGpCIv8BYTEwsPcMRfuMycOasVESEWhE1NTa2pqUF2UICKNr0sBhfgQZ5aR3Rg1wUFBbgm/5SAzMxMvDWkoS1LkhgMBoPBYJw1KKqo3XOkLL5PYM8uKnUqqqx1NNgOldUdq6w9WlJ3tKQK5GxQePDvb7v8REnFW5v3wsUXsVn5x+Gzd1hQsz5zcsCJFHDgMWPGgA9nt/yUk9YRSJBb42FIvkSEpIIML1u2DBK8Gc1qC9p3L/TJ5cPO+tKSw8mVxVtL89e6AKf6B7wW/2iGF3y4oSE1uKd7aMRZl1ddsgZkuLY6x1nfIJ+kRWRYvVAUniBmnCkAW8vMzAJbI+4nFvqCyNFFgYZZs2Zp5C0ZfAyeiaSB2oGngQGmp6fBHdSUpknxlxb9zpkzh0JBMpge/IAZEnMGkaZYQPmmTp2GIBACx6Sk2SJteAqKOH36dAQHtyRHU8nNZpNyZxodUoWnSUlJNTWO1atXBQYGatQ9BWLBVEFBEcvMmREICyJK3loXEQoNT8Fj7fZAKklEIc/PwwOIt7hFqMTE0fADabSyHVGnpaXhXeA1MRlmMBgMBuNcwBPLv83IKR4ZG3FVbO+rYiO62gOMfrYfLNyXmV1QWi07RoR2iY3sbg/uuq9IPVJ4Z17tzrwTQ3qHPHn7yEMFx1/79MeKmubnipdt3DN3SnwHZJMIZEutT/k+LSx3L4mpgrQ/9dRTYOAngw+3717ok8WHq0u+Kst/ryRvubPB6XI6tbXO2jQvyLDEZm02V9h5fsGd3q84tKa+/qCzoYbOqlYZMPFgm7ZjmP5TybDbpNbGPRcNm8xVmHG6AwQMnBNUNisrUyZjMkB6iSfDg8wGQR1BEfEIVI08hIaGaX9DQfYmTZpUUFBIoSCcWCvIsyyZ3IlF4xHNwYopYnpKtyDSNIXrTbIRyBeRW4fDUVNTAxpJFFQXHSQg+0g/frgA4YQj/NMYAdF7+FHU2fJh5K11EdE18VhERH4sXg3YODwjIDXcVPKQqZtCZzAYDAaDcRbjuov7bj9YkLo3Dz/cjhrYZ3hUjwt7u4fFf8w+9lXm0QNHS40B84+X44eL64f379+n15afiovKHTsPHccvIar7yw9cs2Vn7oqvM61Z8fDonh2TzY7ZPNxhoFXcp+/8cG3l7uKDf6oqTnU6GxS3+SuNB2s02LgBuL7O1VCZ6vS3u/yDFFugezrYPSdM/yuagxZOWyZ98FjPV9aPfeRJr8MS2pRUjpgaioiIQDdX9JV9wU4VGQhIqy69eUAP3pfZsw7AW8uWeVs7MWTo0CEafJeWk51N5+tGR0ffN2PGZkCrRXR7krIgYhkzduzJtn3XYYDilWoAs502bZrpBmBv1qHAUVNVbBVWuMQj0EIQS3ELRTWVAI4nCwerlPm2/FRc+ChZo69uLm23B9KFaXQQqIsFjoC27LmxBCymhX2MiEYKJIE11q8mPR0ZTUMGeSqYwWAwGIxzFtcPP9/lci36r3s6N3XPYfxaJOGzbT8rys83jIi6+sI+azPyKx313/xUmJF7/Kbhkf/59fX/WLttqxeBz907evSQfr5H1LqV0kBJSQkF7JjDh4l+N5vUlq7ENnL79jrVqT35sLOhrDTv5bL8N5wNDYqfTaXA9Eeh/cK0Cdjl3gNscy+Zrq7ChVN1x1+by7072O3f5v7r/qnuWcd7PfbJLU6bVx67YcN6XVeYlqSi7ztp0k0+0lfah9msh/79o06Tygyd27Nnj+kjcr/t9ttvu+02H6VVVlXJ0oqKirwJb0eIWEDgz6Z2FpQYagkGCC7nu0EsRbOeNW7cePzIVLXMh0HhoMxE5LTpVnMyqRn0yhG3hYWFMveTn4r12z5KBpAdmqG1jo6WN8uxaOvGA8W23qysTIii2em2RCTngjZd6+TgFUhBCjIzM+fMmUO8eunSJdwhYDAYDAbj3MQNI/pf2Lvbgg/TDxwpabWQT7f9HLzn8O1XxdbZOn28/VBZXV3y1we+ySp4ZMKI20fF/vn9r40HLJVVOXwUThNFOzS0gtZ2/OSwNdeNioqS/dCt72jfyeH25MN11XuPH3yotjq3yY5fm4cSa0TX25Lp+jqnv7/T5XJqgWyNi6WVRiJMzDi9IOrJz26qqVPsfg5TMpySspa6y4mJo2NjY6iziw53amoqKDGe4pGub906kJwzaGZp5YoVLZ0lZrQLaMm0MCXlO3buzADri4sbBvIm5mlpfS8cV69eRQwZuq1bJi2AKoCo4YH22YaHh8sai6epqVvpKbyRo4+SfY8uISEhOTlZ0WZ3NeNh4USSEQuE0x5mbwa0WhSRoq2sRizg8LQvmuqpVvjqwm/BlhVtAhn0ODc3FxeQQBu2GQwGg8FgnJu4qHfYv5PGr/g6880vd1dU1+qeThnx2VUDth0o6l9Q3vPHvMEHi8ypRHllw5IvMi7qE3b/yIs27is4UFielX/i4Te/vvuqC996dNIbn+94b3OT6aUjxeU6Cd7264IAb9++HQQSnRlwY2982FtwcSZwB5TkjBkz5GWeppHef//90dHRmzdvRj8NaTPNjkWaJ0+eTKa2Ty8+XFO6puTQXGeD08N+BanV5oIla1geQ1pNl0zXuvwDQYadLsWpKP6e0ApJ85iYtn3084int0zoXO/oZKtx2vQTxA5HDfXpwRzQFZaXU6I3jH4zOuXo9aLv2y58OE7DaVifwXj/NH++uE1PS1u8eHFlZSVdt44PQ60pYHBQ0MlLuYilV69eZ0HDCmJGJBbkjZbWK9KCXnEBP/ApO4qA06ZNW78erG8r3KdOnaa47VEXkG0tONLCZrBKUkVZsekatQBUUyO9Of37RyUkNDHYgKfTp99NT2lnr6LtvLWWbEy2LNAYXXh4BBKPeodrsuFMWUtLS4dPu92Op8SQTYvR94gUz7ZhXEAmrawmU9vwSQa0IYoi0qbBJ1E2Y2Nj4RkNCBwt1oczGAwGg8E4u3H7VbE3Xhr9Qer+FV/tL/fs+x01YNtDo5bjYlifveRS4Qj66uClq3dcf+CYCafYn3d8f973vxg1cEhk6IdpP8Nl2eZ9qXvzH795+NVDz386ecuR4+6J4ksujDDyXm9pG6HBOv3egkdr6Jgy9DGusRosPIAJd1h2NONUbUNl4R+rT3zYUN8APuysbwBcDbjWbtVrJ6D9dWnLosnKNBFjNznuGe4X0sPu8u+i/pTOZFLLqf11qWLrS2o6P5c+4aPMoX61jkBHTSeHo7PDkf/fF+VkoMMN8oDutbeDUrKyMletWgUPjz46h1xKS0vlqSF5MzDt2wQNSEwcDT+0AFv2kKuhvwZyQUccUZBP9Krl7cqQpXW1w+kwGLHKGv14Ot9F66mrZ8nIxEOXPPTahV0lI555+mn3YuOmfBj420svUb8flOCxxx8X7ps3bwZDJqoMCjpm7FjBliEKAoW0PRrIW1FRkSDeMruGqGzNFrwqaswYeIP8Pbt309Pg4GB4vnHiRLpduXKl4MBvLVuGNCAUNLuyqkqWbBQSn5AgxpyEkNtuu03Oi3H7MRKvJk/bxkApgYeg4ODWKTzipcl2XTkzTi20JeWj22W0i+EL7rzjDvx97/33uSgYrLQMBuPsw7ofDv7n8x/Lq4qWz5zbNVB/fhIo8d1LX8BfCwl9ugffOWboFzsPC3Ncs2+Iu354/5dWff3Jt2rnf+0zd0WeF0KPvsk4+M3OA74kbGTchSOHDZBdDhec+GB9uuzy27uvMwZc8UX6ocITdH1+ePfbr2vervW/16SWVVZbBMHTz77eLYsdOezCfhHddd6azZ0xU9YSfEy/j2jr/HBl4TxH+VrPAmf3pK5ia7zT9g8bl0y7PEcnqairc2lPnOoWYr8mS6bx4NvimCe+m3qkJMjfz9G/V+jRvFqXn59xflgccOptoikmJnbWrFnCeKxxpzH4LfinPLdcWFiITrapB1yDMFP/2+Goocln2SfZ6SWTwjTFR9ZxSSxdgD/LoUCMhdkkPEpJSdElD7R22rRpLbJ/W1VZKbazC/qak5390ksvCWYr6DFYYtLs2UYh4JNggCQBxBU+jcR72bJlJHDGjBmQ/8wzzxA7FUDiEXDBCy8o2uJtd6SbNolkVFVVEW+/7fbbIdybkE/XrdMJKSospCSJ1IJCi4wsXrRIfkpC1q1b9/jjj0d11FAZg8FgMBgMBuMMwsTLBtw4rCIn6+GQztWaQeAm+Gz3VWXVgYrSYCEhr7jsb6u/uWP04AE9u/53u9obf3Xtti27Dj17T+LYuKj0zHxBhlW+t/PgwuQNPqVsuk1HHf/9Uep/PvpKdhk6IPKGkXpzPCs2bEMs4rZf7/NGxllR0BXrf3j6jbUSZR0gU1CQ8L8nr4cfY8Dbx1/22+njZVbcbO4WKhv6hXd/6lc33zDSfCnrU298sufgEdnlhqsu7hZsb5d37deWwPXV39aWrnSfguSn0V8/sVC6cdm0Z/uvZz+wGtTm/qeh1qFoJrWcirpemvyrOFzd45fpv7rr64dxAdEum99vJlx21zXDL76gDyixLjFELK0NXAkmqZ1fuhZsMzY2Nilp9rx5vwfPtNvtEEIHtxLgQVt9fTc8TJp0E3mgA1plgLjCHU8hBD4hEGIRFu6ygR+4JCQkgPGKPZkIhVv4B1GnhZq0rJSOV6XY8Qgy6WwYcrd+KTk5Oc88/bT4/eY3vyHCGR0dTbOmYMgyGQ6WpknBG9/SzEpbYIxn6QJYpxAC7iqu4xMSIJ94LE3GivXPYObpku1iRZsBpgv40bFT34Ug2eRH5AUuOdooALIjk2EhBPGCbFc1JduMMxrjx4+PiAjncmAwGAwGg9F2uJyltcW/jOhaTBxF98s82tfpXg/bzO/dTbt2/Zx/75hB9k62+rq6H7Lyb1uwpl+vsCduH9WEkoFL+QjDpOAX3+3VeYGLMUegabKfP//bilOUVdY88++UJtH6Ncb7+bd7bnzk1VVfbjdNINzxFH5alLv8Y6W/eu4dOVQj9y48sS+7QOff1Gfr0Lb5YTIKrThtfp1szsZdw42HBvu5LWS5rUxrm4g3HRn0U3GvjPy+RaVBRce7dK6rD6yrXfzElssHHHVLs/kdqu754t4bP8iOV+pqFZtD8fMDAQ4Ltj98/aVb9+Tesv6HAJu5gWnd5DAddaPzo61b3qpdRNC2TEWbPZ4+PXTJkiW0EFp4ps2NirZ1U6O+a9PS0mRLv3SUDvmktZq02zM5eTnNJ4sTm+QjcygBkkvo9OnTFy5cCA6MULTuGnLEZDUkgxIvXrwIFNr6YFVwSFNb0ElJSbRCeN2nnwoWmjR7NpFkMYm6bt0667OOiJqSBAQhm9UIRU9B+IODguChSlv5/Oqrr1Kk8+bOpWnq7Jyc+IRGE01gsLSEW53HzsmRebLvQuDzhRdegB9w4Llz57ppc04OXETCkKkZM2bABYXzN41pA8uWLTOdD2ecieBzgxkMBoPBYLQX6kv+4nT86O1pfkl3Z4PTR1H7co/hd/OVsT8dLc3KO15SXr95Z05MZHcjWfVFmsxLVWr63d78Y2W6sF98v88YkOiwuN2bXbD0k69n3nyVaSx4VFFdK/tHcLr4dtfPDz6vmkq1SDDCws+/nrz7+isGtyh3T/xj9fVXDjEl/DpHsO7bxl16GvBhlfI6Xa4GxebvmREG/3cal0yX1wdtyB+yMW/wpkOxSn1dp7q6gLo6f/z8ap1+tgY/v2WHrr98wLLc6h4pRYnJh0bvOt4H3hRbrcfAtF9oUOCKWWMR42v//QECXb6VKaijfMwpAcSSGK/Odi4d6yLz4djYWJlgg4WS/eqCgkLhCO6qeI44lqUhLOTIy6GNJFYOIm8MplBxccNkR6QEMsG9NYtELTblBaJI7FdMrk6cOFFQXzwS871p6enWZrcQkE4n3rxpE/Hh9PR0QTvBOeV11OCoMtHVAcFFXLI3UFyjkEov07lIDxHmKG17PXFm5EXkFKybyDDx+RsnTqS11iLZDAaDwWAwGAwGwVmzpaHsnzbF5s2Dywk63NAimWu+3hsfEzk8uucPWUeMlrSmXXvplRdfYAy15+ejf1nyqewy5II+8u367/cZuSLoKOjitGsvsabc/3h/E+I1rjrOKyzBI51n4uF4lLTgXflR3/NKZ0/4KrJHaXmVfdF/r9qX15i1ua9+OPSCPn3Dw1QuJwX54eK/iOtNZbH/V3j1/preIuVgv9dpLFpg9cYdxjx+vycHiYHwU86HXQrIsAsEWN0PrBaT002E6bAlFF2eo+c/Mieszx9SXt3Jv67W5ldv0xizU30ltpCQoKqSMqfNb/WOuOXHPlCC7Eonf3Xa2VZPTHjyoN5rdh3CxfDze0b17KZyyPBQl83PGx/WzQbrTlcSRFecg2ogqFHw43DUEBE1zjgRYZZd6IBWMNgFC543pqewsFBOjAUfNoYyPtUOsM20PhsGhPC+GTPEbVVl5cqVK7M9i4cT4uPFdmJ5ipWIIk0Rg3xa82GQXsgEOwXnlJkqSKyQCVFgy82eWmy9g7cVQoIkC9hknUvRjjWTrWeJ3FV21HppOq3adFbf9JG8Jt9uD7Swo3YyQENCiLTVx4n5LoFMzTVrql23akO2Y9cKmEba9ly3r5yzA9SckhkFgfT0NLiQmfR2iQWivJ1+Z/HI9JDqFlVei1xbNO+yHrZXCTDaF1BaYerS2pJlW6qGL0oCb9oBe3G+qHSrY2FFZTCM+OSHwL+uePbO+C13XLYlxF5t9HBRj8M/ZA9oqdi0fYcH9usxemi/Pt276h71Cw/rZ6B2ZZU1zy79zCaxnqnXjNBxxfVp+4WH3lXK0aBGdz0f1gix7FJeXfvqB5v+MHOCLt7f/XONzUC1bNr88D8+2IRQ4umgPgVLk94L6eI+B3fckAP/++aUL3fHCPnw/8LDk7WttX4ygxQYG5IZ4u94MKeRvOzNLpDzCNK7N6dQBO8cXFVb6c7kF9/vu/+mK085H1YHUPRLplVW7KfYnN+VDHo5a+K3RReqM70NdYqtzqWueLfR4mfitK8+etujL71fXVJmq3Mozgb1xCWXOHTYNqJ36PyxMY9cETXn422bDhTkFJdf/vS7ZSfKOqvB9QM2ERERIIraea2NXw7dqUimlLVdYLfbw8Pbbe+ibEarpQAh1LFZ0MXfPPyw4n0pNUFsvm2WJYJbxsfHE3nGX7H6WmwtFgubZf7ZLK3VwSikSMOZ2KqiQ6MduRTn4yPdogZ0R6ZPn95h64HJVlxbjtf2XQJ584UP68pE3n3Q8u6dSaRtz3X7yjk7YLcHpqSslfkwFL6l51qfJCxdukScNXBKqI5mkZFpxulIhpOTk/FBRyNDwzegoC09I719W2N5ZB/fC4sD6k4GWFEZ5yauGeq3Z893734/am3GpS9OWRYbka/z0LVzpauF88OEfbmFeUUlinKVL56fe/Oz/bmF/oJ8Rvf+Y1PuCtJbWV0rPPziZ9drcW6K9GV6ZnllTYg09+vn5+dvYLlvrft+6jWXDI6OkGWm7801+kRwpHzN5gzxKMTuePOBFSH+9Uqtf2Oap352+5He+SXuZgr+//eOsSCAssCGKuFfpXSX2A7JT21NWd6Hm38UT+3dS/ErOdhVCD8d+LBLmxzWTlJyTwmrhHhvRb/5e+/45hiYcL3iV+fmt37w4ffSHYlPJG8GE+4X0f1/r79k1MXRaW/OXfF52uMf/KDUgw877x/S4829xfAfHdpl/ujoEb27zVm3a8eRMsXm94+Nu0uq62waGXbZ9C8JXS7w4aysLF9G/UFfwTnx2TN8e9Qlu2IkuLS0ROdBnu+Voe31vbu9KiHNQhcWFuh6VJSetnwIaV8usUrdPLDgq0OGDm1WzsSJE4kPp6WlNfJhbfW1fLJRUlISzRgvXrSoRemEcKOQZ55+unV8WBeqw0g1VJGW08uvTCPAO5ud9aUd49QfSk5evn79erqliQsorzwDCRda8kCO8FNQUBgREZ6ZmUVzC8KnmGg1BtdNmVJEuuCaRfRCbel+jDHxlDWjflKkzc4Dm6ZNBkoAxYJYwGTQSUUXjcSiplA6kSRKszyBLMQKR8gRZxp7S7NODlkiQJF6K3yRO/xFELLsJV6WL3PgZyVoEIeOpiMXbXI4RqaLVE1MS1WUP14xHpE+JyTEwzO9NSpVlDZeKEobT0kHRP2iR/K7IJkQSMYaSL5ORak2IVWQAFUXdtqsKy9kIoU6XfJF+UUJnLN6clohLS0dWiEMf+AaLbAw22GqKrSIQDjqlM1UE3z/KEBCSsraWbNmGR9Rgyy3mbraZBGLaX1hbWQwBIIc//7tNWsv63fw8VX3Ji3/1evT34gNb2LcGI/e8Hn/sA5lFTWP/HPtkiemhQQFWnj7cHPGmi07xbwomO2CX9+qW9u8IS1TeLiw1HXV0YZFwwMamW165pQxw2SeaTNbYPv8ss/fmn8vXZdX1Ty/7AtTbwj9/Z5c+dG9V27r1qlOqW/iGS73Xrn9xc+vbZrIJlE3VGiJ9KxH397QX36q2yD94ebGQrD3ON6lZ1FpdrQYXNiXXTAouq0zRm2yL60aliaTWq4GsjJd1hD86O5fXv/9n78pGUw0OKxLoII82NTf1bGR940cWPCPX96bODT7WFnOsbJQ7aX+v3994l9bM6JX0OSLuj8yIuL+wT2ju9lHRHQd219dNrCjoEy1y2Xz+3DXIRIV4Kyb9NPHurSgk0Qsd/XqVUaiq0iLpUVXjI5okgkA+ZHJg06C53jhcJ0oUHHdUm18wBYseJ72G7cUlABarCUnD2xfi70Fbx2kV+ai8qHBK1euzPFMwAr+qUjLiS0Q5TkIW3DLhIQEst4stgFHRUWJ5dMtnRwWYmUhLeWxCfHxIuCnHsNa6gJyz0FNCQkncZKKaBv+QjeEVXCoEBypI7J48WKjsTdTYoxOCa2aQ0CESk1N3bkzY/HiRUS20VeDmuXm5oBpeGJUzwlLTk6Gi3AkKqKZeXP7pGqCCwqOv/LpYkgzYklN3QoPQqVXrVoFnxs2rIdwXS0TNJV+0txCKsRq54etFaKMME2bt9oBUE1EENR3YP369aIoEBcukEg5duSFLsgb+feWZqMctBVUpKiVVCbeSo984hXAw5IlS9LS0ijvRrv05whQy1D44hYFSPWOiktUExSXUFSNfqhBUPhU/nhfKHwQTvzwuvHSSWeoVPEUBY4fHlGTi7dAJwXQI1xoqqu25whL5+EpnoUYEEKh8KZIRfGUEoPoEJy0hZ5qg00FxsqraUuyFjZD6JJRskVDQek5Z/Xk9IFxwc706XeTC7TRo2AZQlWgUfTG8ZRen07ZvOkYKaG1XmmfgKjY2FiwdJ27iK60tER8VnS1ySIW0/rC2shgEOoLHmwoewfMpmvnaqez4eoLdz+24u78kjB1EavnF9vriLqDuLW/vTkFf/jPZxZp2JdT8Pzb61Xi4/k9OeP6wQbit2FblvBw2ZH6wCpHdJlLuHy4ZWdT2tcorW9Ed3H9/b5D4N7kZdmnaXnFZeTerWuQHAS/fTmF8u01Fx5Q6mzG37Vwl7ztzS3UZkYbXRoqOtGvvqLTD5UD/lE1oUnaeoXJ5SDSg58t6Jgr4JjsWZ/HVqFN88Odgkd5DklSf//KvvHFrFtLHXb1MC6bU+XAfn73X9Jv04GCsAAbCPD8Gy8J69L5x0PH3v5mH4g+XH792se2hoYhF/XdmVtSUl6zdGJMmL3TmH4hb+4pyj5RtbCmfuYnu4lLk1Utl83Wp6rotoyVnWv034zAQPu4cePRuFNzHx+fEBsbEx4eQX0a9EoFubXbA/E0UwM+Y7Ryj5ZIaU/VCQH69tCxTJMm3URj/9QJ043g0sJI+MRTYYxafISsz3/yhri4YQiOBIvYkTw6gQnJsx6yBfO88447TB+BwYLHiqndysrKZ555htYhy2QY8IW+3jhxosy0hWmuYM8OXvXU4pUro6Oi1q1b11Iq2y5CkFmRl2XawUtg1+np6WJBOBkDO0kg1aJlZuhV0NID9GCEHXJoEW2k9GF8JIy0MT1dNTyelDQbagY+DLEITnMO48eP143gBAYGkuk4sAuyc4544Q2pQjJQI4iz0aFfSCf84FoQUUo8+SSx2obP0TQrC5moI/IiOnSekDaawiXj6qS3cIfGQo0RnEimaZaNaTMuN0UfVBsXKEE6xVNcIyBqOk2/ICKye0d24KnYcQH/SLBu7s40zUihUQ75R8pFmViXHgGPIiLCEenChQu1lJyLaw5RjOCTeEdQeJSttrUkwrSaUEOq2QtUaDVEQkI8GnN6CjnwiRJGYVIVwFvTCG2iNGjoEAHhTTeaKULhL6oDXiI8QyDSkJSURK26GDSJiYmhGUJRp1DdROXFtXx2QNOniUT1TSUblR9ZRgbpM2TMEaPjgTdiujmFZn09LzRRqAqdKEED5WmqEcdEnbJ50zFf9MrTkiQuWbKEujTCUWu7pguZaJEgVlebLGKBKhrrC2sjg6GS4aMPNpQup2NhY3sd7RpQtXHfwOkJ38z/eOobdy8V3kI6O/CovKb1xgU2pGetSd09OdFkVWZ5lePhhR+Wq6ti3euK75sQL8/0uiX8kCX7iT1Webxz3YUlATnnuZcTp+07nHestG9Pd+dHmx92e+4X3n3K2OGvrXKfWvz88i/HJwwsq6p5bfXXws/vZ1z35L/WiegQel9uoXgKDOpeLK+UFojsUiF7yz9WpprUklyuVf7Q6NvlOZqXCjY4cHxC47fywy275ID1AXn1VYp/SLGzMtwzIvDT7+8bfyr5sOK2L+08VHHer7cnpZZcrFrDUpmwewNwmD1gzAU9Fk4YMnNl+qafjj79eUZOcXTusbKonqE5R4s/+eGngLpaf83QdOe6uuyi8h1Hy8dGd998uFwlb6H2mZ9mbjp4TDtySZXm8rONPfT9jfs+rXIq1V46XkQ58J3Qhjb1lqUjIiImTZpEXxR4xrcNHTV8G8LDw6nTg76a+MDQLfxkZWUJD5BAxEPGtGnTwKU1Hr6I1nPSd8iXjZGmIG6AtOliB/ClbJ1hD1p4TCwxafZsorJghmnSWb4gzI9rpx/5NO0TH/9WcLDRkpawtoVrMRMb7PG5Z/duxQcWai0kR9pXbA1kB5zffUqTBvEIhWBtzauNIKYkXigRM+386q2i7w7K6gsflmUq2jwtBRdrpKEn6C1BXdGJxy31gmgsRqxfEKwACi82qNPUGfnRbekUpF0EFI6eJaZNCJ7QecVjl07IJ/6MBJOLtyzr0mY2b+MeAoyNjUVFFpWaUk5TGdpmvwxKDOKKixsGsTT1EasiRtfx9ZZmnRzTMrEoPfKmDWGkWRvAO+uhLTmOzczMIkXVNYlyNRHvEeUmL1WgcqZ2mwrf254RYcTB2EgmJCSgfYa2IAHyAh8xeyxUglxoEEqXVDEK46EK3p5GeZNsVH76ZOCzpc5EFxa2ox0KRns36erbEaqFtyxrpqx1OmXzpmO+6JWQPGnSTSkpKfI2ZlSctLR02i1CjYyxNomegzEWqKKxvrA2Mhj1R5IaSt8V62dDOtdunvPC8rQrKmrsl53/c3r2BfFRjYehxPTKT89p0pOMDCsJsdfsP9rbx+ief3vDuEsvMq6afvKNT/OPV9j83TxwUP9ev793nAmj3vaT8GOvawh2lB+3KwOKbRtjQiXO/NN9N1zmZm1+/sI/rmdMSPgodU/esTLcVtTUv/bh1/tyCoWHywedP+XquD/8u3ESm3ip8KCizt8rQ5S8qfHa/JoE9I4n7x0fEtT4Ef9y+wER0NXlUFm5aonLz57nV+M2so2CAksf1L9N7VWb7Wm5nO8eHPX7jPtLXaFKgNsa1uSY89bsL0Lu548ZMHmg+qlYs/eoOser2GYmf+VfV+tXV6f4+WlWplW4/PwaUE4Ox7Ifj0755KcRkd0gJLu8NvtEnThvqVdNyS/T3ok6drBKU1Jv5s/x+UGXlyxDii8BOk/0ZZL7Ivi6oJeGvpdmhSuXuAS+JdTTopFddKapRys80CyH8ECe8TnEVwofGHBXQZtpKknuRhvJhqkj7XbDxwzCRUYodnxlvRlVivZO7UAjhwwZQichCbYJF/BMMVkKQjtm7NiJN95IfoI9RrlILJ7KtwT4vHHiRJXfNl14rJ639Kc/gc0S0w7WvIE80xFNirZiWSzJDpbMQYtYcGEtBGn2JkSkkBZvk5zNGsSG5Pj4+IkTJ55UMmwB0V+hd032ya1BM2aiEy9LEJpMs6NQGNBOb8aK0CHDUzBJ+JTHQWRyeDLMtFBVEpWxFWkj0ESuoacYqGsBRB1BidFWXpAxsHeqSj6aUNLJ0W2dMMJYenTYmzY3PmnJkiXncvcChYCWFi0zXoEYyDBCzK7LCqM03Z/Saowbp64+yMrK1Ob2C2jdjdBJuU5Rw2stzWI9vwyjZKMflAxSRZ8niPWm/IwOA9RPN5NP5jx0H19xDkWzygZl9lHHLPQKqQI7FQuYaUU0WQyFNFrS76Moi0esjYxznQznJ2kzw3rcHf8d/pbX2F/fkhjfXzpD1OlUPCa1IkNLn7llbd9dnUIiqj4a2u+vX1znS4xlFVXqFt+rm4wUv/35ti+3HxQ7ZrsFBb766BTT4BslbxcWnyjurE4XhlZU252Rjk5uivfRV3sEH1bkTbx+NvDwefdc+7//cG9BffuL7Rp3dXuYd8818i0F6duzmy0zTzjknwiLDC4zJqy8NlAO2K2r3dvWZSMGRTU2tvtyi9RxAU/AWqWgrlzds+3XcDRIkvb259uffeCGU8mH7974yNqjVyoBAUqAZmhaPSpJWTg2esaQXnPW/zTni6yx/cNe+eZgWJfOJZXVmw4WKZopLM3QtJ/dWTeseH94RUH3iqLOjrIMV/Gb6d2VkK6bDtGGYfHzu2dPyoT9G2y11RoZtvnZXH4urweC4ROFT5Ev9kvR4nubqpINU5taVtRZrsYHSe5gGfvxzboYHS2SZ4R8xpIvAF1Mmj3b21NwRfn43zEajN7U9cZmk70I/phhnlkWKF97i6V1QozlQLwdvw5uVcFR09PTiL+J/YRwRL9Kns/0ZoQW5JA4GP6CRSAgzbNRz0xbypuC/hkULzl5Of5OmzYN1Hrx4kUSH8tISIinXhcCEmejkRrRywFFAWejdGr7YNVlfl6y0+iTsiMzFsVz4DYeadOAGaIPZ7fb4T5+/HiQUvS0tNpkfviNLm0tL3A1hYiLFl3X1NRERIxH4RQWFs6cOQtFkZycrNubZ5pmUznNlomx9CguROHLkMfZDbzW9RqM5oLkapKWll5aWpKQkLBq1SoaeaQ92LNmtdW0L+1nmT59Oo0zyjpGE2J2eyCxHSiMbrxJl1SqvKhWVKeMT7VVtRmoHaaSzazN5aBSUFPfOnsTjPYevhkGDcHrI13FC0U7gDermWErJGIMRzTLaHXRrDWrbNY6Zq1XMlApFi9eTCOAZNeQVlZr++oLTWuTWObgYyysjYxzGc6S5Q0lyy08hATWPHHdevmgoPjzc9IOno+LawZl/fmWlOLNEbufGxlZ0fWO91e9aDC1dfmQ/ntzCsor9V2CvMImtnv3Hyp68f0tfv6NZO/ZX07oq504q8OX2w9UOOqEz33n98Kvkbp6LjLzivOPlUVqEvw0A9NuDxqfHHfpRUhY+v7DOuG3jhpCM65yShBkcFTEx9/sEy4/5EVHRu8ypm1T9kA5IFFc2SV+YD83c65yIMty2MUff/vKwzcLMi+H6lJ/JX7uG2myeeOOg218+23lw2tzLlOnhZ3O6G6B2ZX1uNj4iyG4XpNVnF3uCOsSMPOT3TvyjisN9dp2YpXcBjlrx+Wlj8zb0auioFpRqpyuapdS7XJFFWdt1UxMuxeSa2vJbzqQet/2lWEVx+CHZoYhw8+l+Nt87QbJ3yEfQeZ5FW1ewtsAsPDTxpP9Tjk8E9rhHXnC7bkA2qMOggpCqHimMdHVQF+fOCrtXPVmUqugoEAsGYWO0awa6ARkErUgmoEuEfgDbmn3F+JCFETAcE2OtDhC0abx0TlbsOB5YTO5f/844ahoU83eV6JGaAv21pJP3XiQIm1AABCjyBd6bOhNipR4k29MW0sLHCmU80LUC/1O9E3FMIFu0Mo0zaZyfIlRV3oIiA4oXjdehFwg5yzHSE3dCv5gHFgU1YRqhGa9PBb9/vDwcPTyUY/a3jRBJqSBWtOmSlIDXC9dugS8BSpK5+uQnXDjIfNiYJQqL9JpNL2rCVlOT6nKexybSDbVfG1sK037VHEjfDroahxoIbSFhvx27swQW5/EC4Vm0hISIx82VTYLHbPWKxnaqulJtO6adAkKjC8LEoO/6JMYa5OYhTbGIq/ZZm1kMPKKSmr3z4sMs7Uo1EOjv4rsVhpid1wzUG0Kvv2sP8KHT99VWhiqND2KqW942Ft/ugcX3+/JwQ8cOK9I7RX07RU648bGCTyQw0deS5HnUZNuvuLaSy40jX3jjp99nHF9Z8OO391xtaJN9oog4uLZ/7l+wrw3mzD/oMC5d47ReaPrhEH9ZJc39l59U6SJySG4y97GXXrhlzsOyi5Lf9c4nZZfXHb7M+8i7+58/fhzYx5/9CmPFY46yL92xIBWK4DN5XK1RYFsj32sBHRSOgc8Ne6iHcdqdhyvGRsVNv/KyDU/HZ+z4YDirFePXAIZVo8gru9TVjBz76dj89JrnIrGgdVtwFUuV7V6qybjzevn5/UfonQJHFiSO3n/hpv3fWmvrawBc1AU+KnS/Fe63BT6/x3MbzZ5qSq2iqNrfOfD6I3hs2FxxinZ1MF3xdt82pkC6sqbrkRlmGIlsGLFkCFDTCeodaClztQxEoMy8l5cMgqqG6+Ru+PGoya1o2Ic8hCGbnSG9utCe7W9xKXym6X0kPUpMU5Ew0YiInG2EO2AFdciIovTL0ksntKBT3Io02EpORmmaZMHtoyjNt586lKoG/TRhTJNs+9lYuFTHHyF92Wa/jMaZLfvvfff932QUVZF+RAmUmn5qa5U6bwl8fp0dYeeKk0tIZE3OaCu4oi3I96UXCMUz/JmXQ01qpxOIYXiieAWyi+f5kWZlYuFcQqVlk7PUqRz2mRNluu7qap4a6WFJtD6INHB8KZXxo0Y8Ck3ZYpnjYPwJtcmXXA5FqNie9NG1knGOcKHk/7y15AAtR8CfnvPFdv6hpVFhpX5LqG8oMvOtwfZ9vUe0K/mqyuq53/f5HjhP8ycMGPSFc0K+Z+/r0nf37gaOT428j+PTfHmOXHOG+VVtb6kLbJHyKfP3afK/9uH6Zn5RuEvfrB1+YbGkyCe+EXiPeOG0/XwB1/TpUcWAtzUd+efLl4nR/fMrolr8+J0oRav/f71TxoXZ/34r1/LQXRPkVqkef+hY7/4y/s+lv8tVw3684xxrVaAtu8fduEX3S3w1oG9xlzQcM37u5WosClrf9pRUEFLncm+dt/qEw/u/OjGnG8dGrn1k2Z6PRe2OsU1d8Of63pGJZTmdFUUOjyr1qU9VRp//p6AJw/40sTExGgmojO88WEadj2pB/YwzgKI3kZ4eBOb5LKyyY+MHixkykJMgxiJqwgr+9d5k291j7xFZEy5Lo/eQsnupmnzlpEW+dR583bbujKxuBUZx8XJ2Jh9BsGoA6av3lupyh5EQFF3LGqZHFAXi5wkXfJ0Ou+t8vqikL4ov5xZJh6nT9NtOurho6pYt9J0cpgsx9t7t27NZBUy1XNdcItPj4U2sk4yzgWUVdQMuih+789H92YfVW+rOj87+XNbS7hGt/DqmOsOn+jsV5PT4/V9FzidjeuluwXbp4wd3qyE11PSf/jpiM2zPDikS+DLs73u9fv42/0VjnrhOfK8EBBI2cP+w8Xl1e4Z1yMllfsPHxvYr6c6P+yvnx9W1Fnoyz/5Lov8w5sgw6o3/ybzw/j7uztG3/HcCuGYcnR4RUPQnIFf9LGXHqkJXbj/us1FMTZpMXPSzepAgGZPy+tM76Dze8lP84vLkZ2Pv9svOyJhIV06y6HSsxpp+aaMnPLqWp2HDuTD6lZyV3SoPTrMvim3FNdv7ipSOvmJ3b8h9TX37l43O2ONUyO3NpvEhF3Eb0GaXXABs651ufodz6n3hxi3ySyb59dInj2U+KSCTjyiwz+MHzbttPoaxWPRmsE4rWC3BwpjbwwGg8E4rUDj6dx/YDBOFzJcWXPXH/9TVtloam5Pfo+yqsC+oS0jG7XlAWUHuq+4NODQT121k2jdmDHpClDiZoODDPtJBwtVOurHPLHM1OdlMX3AlmXPz8y4Nj4mUvbz0qqvkzc27uwF3SU+LELJfBjSfnd74vx3NuH6idtHyXLkWCgI5Dxz37VPvbNZuG8tHrT160FSkMbgD068LD42UuPDNlmUDpE9uslPURQItWlnruz47zm36ujunQtWZR4uFsW1KSP75itiW6cD7TI/7Nx08NiOo+WvfHtIJbJgyC73ccHxR3f9ZcuifhVFxGzFHK+b3yoqxbV5iC4cHYpSpyj1LoX2EPvpfo2UWKXQ3lLU7J5hsbjUYtmnOFUY361x4yK8fczk1Y/imCWLVZG0kMlb2uipcnKGY31JnoBYr8v7is9EQLtatEGAwWAwGB0G4wnDDAbjFGLPz0dKyqtkl5KqgFsX3fH85A1TL9nXPJ2uCexmV3vv4XHHXj2i7D8aopscnnnzVb4kQzZ21azPSsmSFliijgwDt1w58L0tjTt7U9J+enzaSKM9LYGbr4xdm5bV57wQnSidPS0h/OiJyv/77zbrdN415mLwYQ+XtlnkbmC/HvLTrPwT+FtQUikcL7uoj3Hu99aRA/+2+ltxu3ln7qnjwyoBVn9T3tle0qCoe4m1FdQhdZUPfv/uvbvWylm3CTLs5edwuWpdtnpFabC5+a5KqymUND/sbb00+OT69et1xyzpmHBKSkpmZqbMe73ZECIzRRofHq8TQhKEfV3wTLIuK/yAKouTmZKTl+PRrFmzVq1aJWzqkEFgwYqzslQjSeKp3a6ayKal2hTctOwTE0fn5ubgqW6fM+2aFo66YtElT5c1yrLs6M0zg8FgMBgMBoNxRqNbkN3ldBrdn1131XWDfiaua4F5q675w8SvDp8IefbTUUP6FD95w9Z7lt4qns68eaQvk8NuPuzn76NPRZq5jY/ta/QT27dH356hR45X0G2lo36zOt3aGIWfwU7VY1NH9jmvqyEufyMfBn5146UD+/X8+5rvRBQyIOe3k68YE9c4vadOD1vm7prhFyCFdL1l96Hy6lrZP54ag4yNi164pnHXMYVq3ZLp9lkvjV9JVa3SOUAlw05nTNHBv36x4PyyQpBWV9NlzzYPobV5dg77uxonfutdSq2i1LlUPuzUjEjbxByygTwbuVxycjLZ9gSFwwUteJY9LFmyhKwmxsTE4C+dR7p06ZKkpCQj36MzQiBHdxQh2dgQxkIhEBLkeLOyshB1YWHh9OnThVhKmzB3hFBwoaNQ4ZkONqDzZjQzHpkgtEgwqLiO0ivSTC+dVGwNSKOoyWqrt+SJRBYUFFD5hIaGIeO4JXpscZoUo9Vonf1zhrEunNE73GisymK5ylkAtmPfLjhrzjVgMBjcMJ4+GDKgT87a55/6v09WfJFeKq2aLqkK+O5A5HWDs62DXx6Vd/VL00GbH7lm28yRO/cc7dHgYdehwfb/uXWUj8mg9cy++IyNPE+RFjzffHmMqbebr4jdduCouD1aUilHQUKaUujzjEJotbNpENBd/Lbsyt12oCAz/7jwc+mFEVdfrP9IRZ4XIosy4q4xQ0Haxe269AOy/8su6m3KupHHIycaCXlW/vFLL+x9Kviwtl7affKwxo0nZG3841eLA7QFz7pJXJrstYk9wI0/95HCdYrL4dL4sCe4TZ5PJtqs/Y26Ur/2IC0tnVjfrFmzqGVJSEgAARYeaAJW9pCYmEgMEI+MfI8IZKYGmQ/rDl/1nFAaIeglEW+IRZLkaVvEKyxPwgNCkaFISKDUioloYshpaeqxqLrZaeK3WgLi6EQf6/dDlF5OHhF4Y/IQKZFhMTqAp8gsJIBCc3PZ7sArFlPxuvUCbQEdWeTLemnffcr8E8luxWJsH+Oi1RDz5v3eF2Igr/WA3qKmtGg/HiSkpqaiaiNhtKRCtrKOeyg/ak1LX4ow7u3NFJ+MrKxM5IKMERDJgRpYdIxMi9H3QjslEENydCs3dKdPl1ScbUbw9vpEURsVRoa3p22sm2LktHUKb53mZvXWWs1MhesWN7ViqdGZqPCmRYeCbcUQBp3+IN64WDV2NkFWEhqLJyWBI2nUafK+8C58UTnf3zWqM/UerducdodcVVvRBzi78dSvbsavrLL60b+9v3vPt9cPzl3yzdBDx7u6Z/a8Y9qIrMERx/t1L+8XVgHPQyKOi9nmWbeO6hbcxccEPHprO9vofeD64YoyvI1CFiXdYO0B1NfIfo2YlHAhfhYewGMXJTWhsneMHtys2P9356h2Kat2Wy9NZPi3X78+KXurkQm7+bDiJrQ2pcm2YfztPXho2OChRw/nln//bZ1iq9coMZmY1m0h7pMwcuhvHutzxUhD45JBbYr43KIjS+eLerqeKqmTv8fa8aTuQ/lM5z/pND8ERNdZkEmQRsVjCUOsnUbXpKnY0RrbaTRPjS+ZZAQV/DSC5IjzAOU+IoSjowzodi8TByB+68uELVJLX5qpUxs72RQXkoco5PYX7ki23R4o91cozaLJZrQXNOvlO2NjY6EYtKAdb3bmzFltl4yX6OM0o+8+ZQ7vbfV+BwPVFinRTkEeBj1HxwJpa5EVsbS09LS0NBrqQkBdaZSWlrSCDLeUhiEXVB/xF/SbDpdu6VoMlED//lGnrarTcam0LYWOqUNpyyOMpwm0U3WixHWzni2qj/XT1oGGotDyU6OdomJtbGyM7/TyZKTKx3ZG0/YctHihoWFnH6M7qRAcTFtTtlx3+NPZATGMQju20GKQy6niaR0QLxp/qs6TJk0SHNX69OmTVDfZ7qYRoK8PTB49NTVj5pW7BkUUj7zgaLN8uFtg3ZXR2jSsx+fAiKI9R84L7drll5NHd0yy0USsW5dy113T2yjn3XeT2y7kTEQ7zQ87XUGOynmpr192bL9LM3WlOmsmoz2Got18uIlVLZty3qChl8944PzxEwK7dYOHvD27l950Xa1LqQfRtrlNagkW3W/KL/pM+UWPy0d6UwVFW3YiO4JvEB/WTFXVUDNkegy9qR1pdNrIqhZIMbVTNDkMsdSICFG5GuTOtEiSaQcLpFNOtuI5jVCAUkucWZBhms2myV4fq4dgX03dS3TCFemURTLrpS3qLjlNyM+ZiNWrV4lhDjq7S96pLlb5EuhUW6EJUDMogJhOwasn+odXD894cfhgk0x4gN7K1+h3amvs42jdgUb81IOyETu+uHSSJE1CCp9i37hu4zqtj6AjVREE2g7QI4oLUdCADnziu67rmkORaM+8fCyZaVymQCGgKGi0SDd5DslEhgV1tNsDaX8EPIsN87hGOlGL5Y3xJE2MoCELSAb118Eu8BzBQTVQyLQznyq+XJimU3M02K81GjE+ZpYaE7xK0gq8F+gMfIo8UjJooEpE53A4aEZFvEf41OpyoiJZIsBTWTfAmdH9kl+ELiPwBPXQDklWu2jtOBBAL4WY29Sp0xARpRnpRKoQu3ytU1p677osoBit1ZWIHzyT7lEdFMsxvE3CgwzrXpCxJjYdamxUGNI3kR7dU2MtkE1OiBSa+tQ15igTGkqYOlWdQENDjVSZvjvrVFF3nHYPWcwzi5YHhQbFE+5GNbPscydqouIXLlyIBBQWxpi+em+VxajwunrX7noLJUQ5U+Mj3o6ISJQY6SoUlXRSLFexWOUhKrV476KEm53w18jSMCoHo2bKiYEjKZKoQcayRUqoOsjtgLzoRuRCTGMa8yX8y4k3pg2vDyknIdbLQ+AZTfrSpUvoLHqy3iLqhZwdY7ziYyS8UZuAjFt7k1tacoEfeKaWh166XCUtJOiqiQU8jb971R4C0rihrlTFCkFvHyBjs2bahJIEcpG34Ik+gGzC5jRcwtPxKC2veuOujf1Cq24fcUC9d7b4SJs5Y3/8z9eD7rj+8m5du3RMmp98ct5DD81uOxk+Z1+6X1sFaJPDQbWVT6b+bXDRfqfiNg0tpoh1c8WCEoPcjn575YSPPr9o6i+IDAN9hwztd8XIWm0jcYPHVHlgv/P7PvzY5eu/vfj5hd7IsIDxhEkPvXSINgINnPzTedAB7Sl9/unWY0lL/9HSydTxTwvQpxHNkE6CkYiitaL1zEbi4Q30UfE9eWijX3554ZIlS/AhIW8ypWe0CIGBgVA2fNuoYOlzLulVDL3TxYsX4ZOmcR43n0HJE9ND+cMDeYM+oG8Bd8gk3aDJf9Jb+Vob8Skg1YJnfLYhiuYWoMyQAA+kAMInejC0RAJPhXrgKeJFEMSr6WcqEknjOGAO0EC4QD6SjS8uTXXqSgAu6Bzgqby+wDQu094/7RdAcIpdfkp7+MWeBRq6AteiAR10JhAEAZFg6kjRbDw4EhyRJEgTBwKHh4fTmBcVII06iSkLQVpEYRKXFn0Omd5ADtJAQwa+ZBaNiW5CG8GpI+ItGZQSein0gshFqATyTn0gXNMboazR5DmaR9OMCA80MYKoSW/bBUgt0gAuBA2EeickxCMiz4hbKbW94lpOHl6GaRas1RWdOVyvXr0KRYSuHqShGUS8WVlZCKLZIMw11Tp0DVM98FYTm/Jhd41DIvHSkeCYmBhqunVPjbXAY8HhbiSYUujNpzxeSTYv0EQjd4gCVQ/v2tu7s04VTUYhCGq0Tpl1Hx1qeZBOMX5qqma+TIhp41Z2b6/eW2UxKrxukq3d9ZasZsycOWvOnDmkLbQCBfmdN+/3qKRUYvAGd7iAYSJhKElcIwjy6K1ZQ1nBM7wlJc3GqyRSCv9wATUijmRZhjkodk2ZM5E8mjoWjYBIDEoStQDX+EspIT9IG0IhrEbnHLRSA97Q5lCOTHOBR0gbHOGi65YI//AAb9TSUtogQcSLUMjpo4/OmTVrlqb5BdbZRGOOFh4pFJ8nY3aM8SKWpKQkOOK7QFWYPnBIibU38VLQOJAyIxRiFy8dEkSVtJYgVxNrUOMvLyqEDlPHksZHEC8quNZfTfX2ATJt1kybUDyi7ynVI7kGUYJRo+lzQ2sqeSJkSLctNww61EhmWv5D8A9mfTEldElN6istWjjw1VepOnYKR5mmwgO9IOGIW5DhQ4fgrXH3AZ7KHXhZrMDrry++557p+MlP77prOtx1JFlOGC5+/eukW26ZBG8iClzgFo54ZNoA6mRCCAkUedSlkNxfeGGB/CM/kK8rJZ2HUzU/7OxS63h026J+5XlOm0aGXdrUrs3DhLUJYrET2GZTQhNG9nvy6eBBQ03l3fmvpVmrP+hcURakKMF9+4VcPjKg7/ktnYuw8OBtJYxuYlkAzRzaETRe+NDSl1uM0PsitlnQdBAt+zR76p5GFqOALVrDSa0tzQ0261n0+cisl7Duo9tZx/ARdIQ1vus0o0uLBuWBG3yuaESW2JroeVOHgF4ELfLHX1zTNCZt8/Y9GfTqaWkWJNBXUzf6Axc8pTcObcdXlj7MIlLahS4OISPqjt6b8ACWTd16oZxUWdCDoQ26on30FpdxMgSdJ7HswmLFvrz5E4UcGxuD8qGz0NA7wVMxmLVzZ4bDoc5je9ZIR2mTzMOQPPEJoYF/+IEj2gTcIpticQdNd4SHp+m6C5Q7FIs2M5koGIKPmVWabqJDv8oiGbIm6DZ60LnoyDUSSWUuup5icxrNiusyQh1xchRbSCiWtkMbvwukPpa2JzC12eUtlBKhVLosvPzyetNSRZZJw6nnh7dcUFBIXVtcz5wZQf1yb6Of8hofRGRaE03HHGU9x4W2RiPXuhZAPhTVSAuNPpt+ZaYTQSWrFrS/3fTdQYJFquiDRflVR4C8Vy5SYF3LY6FmphCbYPGxQwq9DT032woZFf7k6S2E0OePNAEpAcej0QcUrCgxiovWoSge8341Khzeuh+0gEW8d6QcpYqMaCo6y7RlEH0bFAVSsnr1KnimuPAWiMnIiUF1g3poNch9JCS0l8yCUEFRKdGHnroftC/dNBc0sIuIpk6dpksbiaXPGZUPbcKiooO0xYsXy2sE4C08PNxb4ViMLJtmR44Xj4SxUk2jGzflag2dnfagIdc6b3gXNA1L5SCv4yMNpC8a8iJO2bSQAPm+z4V4a08gmWou6Tx0Q6yV0LXbFs2argmVm31yNO0801eGF1ED5/cd0LDP1hYJrlpXbZajdv9em/9v/YLCOl86w5dQ4LT4RI4alehhesvBTuEIuouXMnGie3U9dTboKRTg4YeT/vnPxXABGwQj3bxZnb3AU9Trd95JFqPzQiwBxBX9H3jAq4d8uMADyYTC0FIUwUtFwhDFCy88T9Hh0b33Tv/4Y3UGAhdz5/7+oYeSEBDXzz23QBcdooCL6ALhduLEm0SMuoyLvM+dO49YMV0QkICyslLEK76z9BT15Q9/mEdpOwV82F5b/WDGv/pU5ouZYaf3yWEw2+jnFgZbzvHau3WLu/+B1hFLapvkmiy+04Lu6mz5okVLS0v3RoYVjx1pYhHUG6AZYx1f1dmGJZJjIVbmRdo4caHu/VEbR47UDyBuoyPDps2WyDU91b6j4brFftRnatodyaDcyZ89wSUYLQWxx9zcHA89jjOOglO3RpuJUudG8BWkDzktW0A/AL0HYoN0oUgr7VsxX+3tkRypPGNpHVfTVNlNaQa5y7rnLS7jt3np0iWKl52cQrEVz7730tISqiNiklysSKeOFOl8mgaLHQeeLqBdylSNLjvWw0++Z5YGF8ToCfg56qDoKHtLhngpxrdDobQFyZm6ojPs17AbFaBpdI72qgi0BhI/mpjSjOenWpMW05SILPiiQroMImraqm3Rz9PZszGtic0qDHrevigGrV00nh1g9Kn7WIBQaUYrstBzpWlM03fXbKrIpKJWOwKtzUMY9c1CzbwVLH0raZjV29RTs62QmcKfLL2VYlf7FdoS1rXUQTRVIbwRvFOk0JpIpKe72x/hjVYp02C06Y5ZMZAqtJfOvBBfFqNmgvbQflSkmbQaQeSpSE+5BfqSi2nTpiHNGutOEYOJovxluyQ6FxFRsy2nofEvkauGdXYoXlpT7XA4UBpiy4nhPTqM3rQhiUDTDhWNVujS36wEXanSjgDjrInc+IvxoNjYGLnmkjSLD5BFs2ZaKSyaF3wQaZG2sGHRwTuZTzf4nXdjQ5c4V+WuVoR1Vjjrfq4DGVacTpvGsRxfveIjH/aGhx6a/frri0AXje9asFMitCCioKngpdSv8LYZmPpL5A0yEer11xcLOgoFWLcuhZ6i3r322uJdu9wDPYsXL3r77WRKBrFxXGj7lu+m4EgJmCrIto4Pa9POiyCKYm/1mAtthUPWwMx1UUBpR40aDWp9avjwvdsXR1QdcdpsNDksyLBTcR+Y5PIQ4h73PdDr4cf8Q7qdJPWNiYnRNnukivZa47ppoiEgE1ao6nKrBDKMdhbtGh195G2ij4bkaSWk3JNDB4XaNXxFZBqJW/g3nUnWAS0gEkA9G2mLYM3q1atos014eCGN3cp7CKVWNUzTjxzaPSjGF0UPkoYJdEZ6RPKSkmYbu1zyrek4IsNH0PZ1fDvlDpAYq8N7R/nDHRpFy4Px3SJvtNNYDO7I307TFextXCVIsVC9EIOCvoSSUlWi60x4KKt+I72PcVFHH10xeDAaUadQ6FyiRtBSc+JaQj6dK45iQdS0vwstQFJSEi29hkBTIwI6pi34to8FKIfyJbM0t0bHuVHVxrUcqWkyZE0wEmxqoIj/kwutLfcx/eKdttf8gDAChNdBc5UofB0BM2qvJyUlpilphbpSOyavOPCxTHQ10XvRlVBioJPyB8JbLSBSNHPmLDTFNMzqzafc90WHlfYNAqCX6AqLFkP37qxTRYskaZcgiLHFphjTlqelamZhI0B+9d5ea7MKf5L0Vo5UrGqmNBvnAGlRsdio6W3qD8o/Z84cIiQ03oecol7QJ0Bskza2dYYx+ijJomeWkdbizeLnsRmeSOUjqKO3UjLmgppQ6jzQBhm5SyOLhY6J7pDIbyteB2LMysrShjhLfckOxYu/0GdSctQU0W8R3lAXUGi09Fr2puOlwpwE5U4MOsjWPawl6GoTDdeaDpeLdWGUC23pRxx5ppqrNLfg0aJZ0zWhTWtKibHM8UGkKUfa+qTZazin+bA6gXfJl67Sr52lX+G64fD/KQ3NbB5sKHbVH2moPVzfUFRv6+Sy+ePneXRkR9vT8+yzC0AyxXyvt1Zi4sRJt9wyiajs3Lnz7rlnOkijsRkpKyuVSQEUQ56AFUJIZ2QlRED5lkJBbShGi4k6bUVeDgkEMQZ/bt2yfDB8fCbOP7//Cy88T3wYKk3LpLVF11vljHQoH+5Zkd+gkmGXU7ERB3Z6TGEpnslhv5Bu5z+/sNu4CSdVd9GOoBnFZx4tJhk/QMslt01oT+l7Qx40QxEZ9GGznqwAZd2wwb1zxjg8PH78eDQf+M4JsWQnVh7ZtQCacjIDA9KL7wdNGJI5Cu3sgVgQY8WzrFq3i1KoKe2Xo94JWQGR+yJkSAOsTBjOoeTR4igBigJRk1gaTeBtJG2BWGyvK2rFs2CBDI1QUaP8xXIAvE1c0/4ubUvPMJBn0gRdrxTfb/LZlnTK8pFai4MfSEnI3AiZLCKzYTS5rePD9MnX7TrzMS4SJVZGGJ8iOuR68eJFmn1p9+QwSIIuXrI9hpqlbaHMQYtMm/BR/rSMAgovd8pR2dPTI2izGbo72grP5msxNREUSt4EaJ1ZarLQemisPowmh6mELZIBF6EJurQZk0GrCpsFChMpoXWYtAy+vTpDeB1iIyIdaa5I9ggpkcZtk6T/tIbF+GX1XV116oS20fcGjfY76GqiqWRZ31Dysikab7WA+tC0KsTap26kEi+XBnc8lh1jtH65ybuzThV9NQQb96VlEC1Pq9VMjt346r29VguFP3l6i9yhMampcRBFBFug3dd0SJvRf2BgIO3NpuX6po2GZhlR9UCvj0qeNnSQYS0f+TwKigqEjNIjaoNtvwy0dfAGVaGJVgpCi9WRfuPKZ4tcpKSkJCaqo4q6aVuj2JkzZ4m0ofTgYroLzHSkQDRuYpRTsgbaTHYQL1JOZhRockLMmcMbEWnaBg85Om/U24E32moBxRM1heYqIB9VSYxxGCMiC1UkQSzwkV+66YAdElNYqE51UBWgr5JnPXMc1VxauE4bhlvarOmaULk1M/2kIqfURaTe4+l8YEFHwhZ6lX+oerarf+SvajZOcR7bFRDZuIi6NtfZUO5ylrvqjjjrCpx+KgF2KZ0aaXATtnxkh3+fEW3rp6nbKtetS/E2eCfQrVtjM/LccwuefHKeKYvWBdTNJF98cRxt09Vtt5SFK9o2YFBTxYfNqjTcSbGQLcbW8uHlImpfIvUd/k899VRbwn/xyt8CbLYAm9IJfxV1QriTTf3r7zkeKXjw0IveWhk0/LKTrbhoPgYMGLB3797i4uK9GiorK2kbFTUHWrsXduhQLnkgiyb0TR07dqzVmEGnTghCnvGF0H0SevToQf08RERi4Zl8Ei0naxyUAHn6Szgi2cePH0eo/Px8mi9CypEdfIbr6xu2b98O//X19bkG4AtKto6QNsrUwYMHkVpkBxdo0ZD9yMi+qNTwLIqFkgcVHzx4iODYSAlud+3aSWuxkAz4pP4HhCN25Bo55fYR2KOhV69eYyzVhnQS3TW8zVtvvRXvRac2eIo3jtLGX7LPHBzclcb+oQ60N2zChAkIqH1QbXhxCNXQ0ACBHj20VVZWwENCwuVQBviHBDJDDaXCi8Mj6pEIR3iDHESBW+GofTLD8vPz8KKhtFdeOVIOIl8jAYgdaYO2aFtbIxAL7VQ0dgGRHnhGdAMGXAifXbt29RaX1DFyp5lyh7BQYMjBBf7KZQhRkAP/e/fuwV88hahLLrmE4u3UKQBRIEbUBfiEEAikWoYLlCrCUl6Avn37QjIVINyHDBmMngGCwwN8ktrLhSlfiyYCsaAcIB8xai1PFBkDt8gsFADFSPMhqLC4HTZsGComLiDQNBm0tQyVFFEgAUQYRHrwFwKhEug4RkZGUjaRKqEb3jKCR5R+BMQFVFGnrqZYuXIl/t52++3W3iCwrExtG5F40lWUgzYkEaGlzYFciBKjhhEpJ3szN910E4LosmCtrrKGi4BDhgwhVRw5cqR41/L0iAiim4XT1URRYnKSZH1D0eFN6Z4aa0FUlPphgjs63zQIQnpu9ClrC/ygrSAb2qQVSKG3d2eRKlzTain4HD16NCJFeYLAGAtBtDzBwcFQThS4j2qmq846tTd99d5eq4XCt0JvfVFaKCFaEtRKvH28IGo9kACwHbQhSA8aYThCq/v2jaT84oUiFNXiSy65FFmTWRASDJ89NNAoMzVKKHNEJCSPHXuNrndBBg6MLAhh8bFGdLgYPTqRNFMkBm8Bj/BlQUnecMMEGmmFH/QlkGbkSDODrBapUDCKyJiLARrIMSKi98iRV8olrBNLy6AobRAICdQFknMhp1O4iC4N5MAnvXqRwmazg3iRcvKDUKjjKEyoKPo2UM5vv/2GOjyI1NSbZvCvjPaLUfNLiYQ24hFZL4Nn0kBTCZoSqhJQREiMLoPeepVo4VE3ob24RkTCdjeuaRiL+nI0IW/abiMxxmbNtAkl0o4qD9VF8ep6C4hi2LA4vG54wF/jp4qh+NnrSy4q+ON79UcV+zCVEldudZZ+2lB70FmX73RWqofH2rSfduGy6f8qAQMn+Pca5MvKlPT0NDEoo7HHu0FbtNMuVDz22BzFvcGqPz2FfzGbomhmq9Cixscn0FNtfVNheno6tbdyXC+++Dw8iEZv9epV0H8KpWgb+t58cwnc585V18WINNDQj6AzINszZ87CU7BTIR+h0AjoiDQ8gAk/88xTWkpGk5IjiC6PTfn53SIsPVq3LiUwMBDEh74XyFpcXBxyB8lwobEk2pjTmuEPl8vVJj788kudNT4coNBflQ+jvfRX3JS494wHTt4aadPFNpmZWWLrYEREeEFBobxnWPYgdjT5IpYWWHpbm2chlo4v0u3gNTpqi6myxAePjicR8XqhW+58idUycKGhYoSSFznQLBNtI9EljwJSSkxzQUm13np3TgE9qpUrVqCH/af585tVm8WL1X0d3sbjfZ+sUDzLDpcsWaJNyMzmF8E4tbjzjjvw9733329HmbSER5y5ymB0vNJqi3JHn33H/J5rWLDg+XOwJeEm9CSh5oevjiZNtnVS+vzFr6FUKV5S72pwuddFd3KB9kjzw04b/VUfaX/9Xfbx8+3XzvcloltumQQeSMeqlZaWPPecajMZECuTx4xJfOed5FGjEuFT2LKiIGCD69atJUNT9FTIHDVqtG4hMZgz7dqDhBdeeP7tt5MhQQ51zz0qyUQCiJFSGshcFkgyGAE1lTSr/OtfJ9GZhbI0OTqyiYVIX3990Y4dO4VAihG3kCYWYV18cRxZ6pLDUpKQHiGZwsrWtnCNNOj2FXcQH2YwzjU0zg+PGWPhjXYI2+12cQ5Qq0FmM8Qt27pgnA5wT7Xddht35hhnk9IyH2Y+zHyY4Y0PR/zBv3x9Q81up0p9febDneNnBE1d6ktE4JPr1qVoqyriyKA0rZwXLZJYBi9bHaIjkUQQ8iae6iQIaPxZPTwPnFZsUhOhyHKV2HwuJIgUIi65LwpHShvcjfNnZBxByBEXFCOuhcku4sOUHTmsLnniVja7IKeZ+TCDcVqAartuXUCrIVYKtJdABuM0BK1GYSrCOLVKqJ1axM3smQ3fbUNyE8rwnQ+HTfUrXVevGo5uCR8OTHyky8SFXIynM5gPMxgMBoPBYDAYDIYVH/bvoTgrnb7z4c7DbgmMnxEw5FYuw9McnbgIGAwGg8FgMBgMBsMCDaUumw/Myf+8qC7X/qZz3C1+57GxbubDDAaDwWAwGAwGg3G2w79Hf/tlN9lH3dOp3zAuDebDDAaDwWAwGAwGg3Hmk6U+Vluy/Xv273LFpKCr7+7Un22dMh9mMBgMBoPBYDAYjLOJLEWeb79slOPHr5o4hvfvctXEoGunB0QzDT7jwfa0GAwGg8FgMBgMBsMctZm7Trzyx5qdqQH9zrdfOipk6oMBA5gGMx9mMBgMBoPBYDAYDAbjTIYfFwGDwWAwGAwGg8FgMJgPMxgMBoPBYDAYDAaDwXyYwWAwGAwGg8FgMBgM5sMMBoPBYDAYDAaDwWAwH2YwGAwGg8FgMBgMBoP5MIPBYDAYDAaDwWAwGMyHGQwGg8FgMBgMBoPBYD7MYDAYDAaDwWAwGAwG82EGg8FgMBgMBoPBYDCYDzMYDAaDwWAwGAwGg8F8mMFgMBgMBoPBYDAYDObDDAaDwWAwGAwGg8FgnDT8fwEGAHr9FfyJeAgqAAAAAElFTkSuQmCC',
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
                    $scope.modelo.numeroImpresiones=obj.numeroImpresiones;
                    $scope.modelo.createdBy=obj.createdBy;
                    $scope.modelo.updatedBy=obj.updatedBy; 
                    $scope.modelo.createdAt=obj.createdAt;
                    $scope.modelo.updatedAt=obj.updatedAt;                                        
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

}]);