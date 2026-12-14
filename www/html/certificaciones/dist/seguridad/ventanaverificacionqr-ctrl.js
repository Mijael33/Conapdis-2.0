'use strict';

angular.module('webJbApp.certificarModule').controller('ventanaVerificaCtrl',['$auth','$location','$rootScope','certificarCrudService','$scope',
                                                                         'messageBoxComunService','$cookieStore','loginCrudService',
                                                                         'catalogoService','$filter','$q','broadCastComunService','$timeout', '$log','personaCrudService','Upload','config','$base64','$routeParams','$mdSidenav',
                                                                         function($auth,$location,$rootScope,
                                                                             certificarCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$timeout,  $log,personaCrudService,Upload,config,$base64,$routeParams,$mdSidenav){  
    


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
            urlFoto:'',
            registromedico:'',
            idpersona:'',
            presidente:'',
            foto:'',
        };
    } 

    $scope.setModelo();
    $scope.loading = true;
    // Oculta menú/cintillo/barra lateral para esta vista
    try { $rootScope.mostrarMenu = false; } catch(e) {}
    // Cierra sidenav izquierdo si está presente (Angular Material)
    try { if ($mdSidenav && $mdSidenav('left')) { $mdSidenav('left').close(); } } catch(e) {}

    if(angular.isDefined($routeParams.id)){
        // Los QR vienen en la ruta como ":hash"; quitar el prefijo ':' y decodificar
        var id = ($routeParams.id || '').replace(/^:/,'');
        angular.element(function () {
            certificarCrudService.getCertificadoByQrCode($auth.getToken(),id).then(function(response){
                angular.forEach(response.data,function(obj){

                    $scope.modelo.idcertificado=obj.numeroCertificado;
                    $scope.modelo.medico= {"id":obj.codigoMedigo}; 
                    $scope.modelo.medico.registromedico=obj.RegistroMedico;
                    $scope.modelo.historiamedica= obj.numeroHistoriaMedica; 
                    $scope.modelo.urlFoto=obj.urlFoto;
                    $scope.modelo.id=obj.id;
                    $scope.modelo.idpersona=obj.personaId;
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
                    $scope.modelo.fechaEmision=obj.fechaEmision;
                    $scope.modelo.fechaVencimiento=obj.fechaVencimiento;
                    $scope.modelo.documento=obj.documento;
                    $scope.TieneCertificados=true;                
                    $scope.loading = false;

                   /* certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(),obj.personaId).then(function(response){
                        $scope.modelo.discapacidades= angular.fromJson(response.data); 
                        $scope.discapacidadesRegistradas=false;    
                    
                    }, function(data) {
                        $scope.discapacidadesRegistradas=true;    
                        var error= angular.fromJson(data.data);
                    });
                    */

                    // Lectura automática de accesibilidad (TTS)
                    $timeout(function(){
                        if (window && window.speechSynthesis) {
                            try {
                                var texto = 'Certificado de discapacidad. Número de registro ' + ($scope.modelo.idcertificado || '') + '. ' +
                                    'Nombre ' + ($scope.nombres || '') + ' ' + ($scope.apellidos || '') + '. ' +
                                    'Sexo ' + ($scope.sexo || '') + '. ' +
                                    'Sangre ' + ($scope.TipoSangre || '') + '. ' +
                                    'Fecha de nacimiento ' + ($scope.fechancimiento || '') + '. ' +
                                    'Documento ' + ($scope.modelo.documento || '') + ' ' + ($scope.cedula || '') + '. ' +
                                    'Emisión ' + ($scope.modelo.fechaEmision || '') + '. ' +
                                    'Vencimiento ' + ($scope.modelo.fechaVencimiento || '') + '.';
                                var utter = new SpeechSynthesisUtterance(texto);
                                utter.lang = 'es-VE';
                                utter.rate = 1;
                                utter.pitch = 1;
                                window.speechSynthesis.cancel();
                                window.speechSynthesis.speak(utter);
                            } catch(e) { /* noop */ }
                        }
                    }, 300);
                });
            }, function(data) {
                $scope.TieneCertificados=false;                
                $scope.loading = false;
                var error= angular.fromJson(data.data); 
            });  
        });

    }  else {
        $scope.loading = false;
    }       

    // Controles de accesibilidad manuales
    $scope.announcePCDInfo = function(){
        if (window && window.speechSynthesis) {
            var texto = 'Certificado de discapacidad. Número de registro ' + ($scope.modelo.idcertificado || '') + '. ' +
                'Nombre ' + ($scope.nombres || '') + ' ' + ($scope.apellidos || '') + '. ' +
                'Sexo ' + ($scope.sexo || '') + '. ' +
                'Sangre ' + ($scope.TipoSangre || '') + '. ' +
                'Fecha de nacimiento ' + ($scope.fechancimiento || '') + '. ' +
                'Documento ' + ($scope.modelo.documento || '') + ' ' + ($scope.cedula || '') + '. ' +
                'Emisión ' + ($scope.modelo.fechaEmision || '') + '. ' +
                'Vencimiento ' + ($scope.modelo.fechaVencimiento || '') + '.';
            var utter = new SpeechSynthesisUtterance(texto);
            utter.lang = 'es-VE';
            utter.rate = 1;
            utter.pitch = 1;
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(utter);
        }
    };

    $scope.stopAnnouncement = function(){
        if (window && window.speechSynthesis) {
            window.speechSynthesis.cancel();
        }
    };




}]);