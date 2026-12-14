'use strict';

angular.module('webJbApp.certificarModule').controller('ventanaVerificaCtrl',['$auth','$location','$rootScope','certificarCrudService','$scope',
                                                                         'messageBoxComunService','$cookieStore','loginCrudService',
                                                                         'catalogoService','$filter','$q','broadCastComunService','$timeout', '$log','personaCrudService','Upload','config','$base64','$routeParams',
                                                                         function($auth,$location,$rootScope,
                                                                              certificarCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$timeout,  $log,personaCrudService,Upload,config,$base64,$routeParams){  
    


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

    if(angular.isDefined($routeParams.id)){
        var id=$routeParams.id;
        angular.element(function () {
            certificarCrudService.getCertificadoByQrCode($auth.getToken(),id).then(function(response){
                angular.forEach(response.data,function(obj){

                    $scope.modelo.idcertificado=obj.numeroCertificado;
                    $scope.modelo.medico= {"id":obj.codigoMedigo}; 
                    $scope.modelo.medico.registromedico=obj.RegistroMedico;
                    $scope.modelo.historiamedica= obj.numeroHistoriaMedica; 
                    $scope.modelo.urlFoto=config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/fotos/'+obj.urlFoto;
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

                   /* certificarCrudService.getDiscapacidadesLimitByIdPersona($auth.getToken(),obj.personaId).then(function(response){
                        $scope.modelo.discapacidades= angular.fromJson(response.data); 
                        $scope.discapacidadesRegistradas=false;    
                    
                    }, function(data) {
                        $scope.discapacidadesRegistradas=true;    
                        var error= angular.fromJson(data.data);
                    });
                    */
                });
            }, function(data) {
                $scope.TieneCertificados=false;                
                var error= angular.fromJson(data.data); 
            });  
        });

    }         




}]);