'use strict';

angular.module('webJbApp.vincularModule').controller('vincularCreateCtrl',['$auth','$location','$rootScope','vincularCrudService','$scope','messageBoxComunService','$cookieStore','loginCrudService','catalogoService','$filter','$q','broadCastComunService','$routeParams','personaCrudService','$mdDialog',function($auth,$location,$rootScope,vincularCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,$routeParams,personaCrudService,$mdDialog){
    $scope.clear=true;
    $scope.tieneCertificado=false;
    $scope.trabajaActualmente=false;
    $scope.personaExiste=false;
    $scope.NoIngFechaEgreso=false;
    $scope.tabSelectedIndex=0;
    $scope.modelo = {
        id:'',
        cedula:'',
        idempresa:'',
        idpersona:'',
        nombreempresa:'',
        nombrepersona:'',
        certificado:'',
        fechaingreso:'',
        fechaegreso:'',
        trabajaActualmente:'Si',
        cargo:'',
        sueldo:'',
        situacionlaboral:'Fijo',
        motivo:'',
    };

    function initModelo(){
        $scope.modelo.id='';
        $scope.modelo.cedula='';
        $scope.Form.cedula.$touched = false;
        $scope.modelo.idpersona='';
        $scope.Form.fechaIngreso.$touched = false;
        $scope.modelo.nombrepersona='';
        $scope.modelo.certificado='';
        $scope.modelo.fechaingreso='';
        $scope.modelo.fechaegreso='';
        $scope.modelo.trabajaActualmente='Si';
        $scope.modelo.cargo='';
        $scope.modelo.sueldo='';
        $scope.Form.sueldo.$touched = false;
        $scope.modelo.situacionlaboral='Fijo';
        $scope.modelo.motivo='';

    }    

    loginCrudService.getLoginUserName($auth.getToken()).then(function(data){

        $rootScope.user=data.data.user; 
        vincularCrudService.getEmpresByResponsableAplicacion($auth.getToken(),$rootScope.user.username.username).then(function(response){
            angular.forEach(response.data,function(obj){
                $scope.modelo.nombreempresa = obj.Nombre;
                $scope.modelo.idempresa= obj.Id;
                //$scope.getDataGrid();
            });
        });
    
    });    
    
    
    catalogoService.getCargos($auth.getToken()).then(function(response){
        $scope.arrayCargos = response.data;
    }); 



    $scope.verificarSiexistePersona=function($cedula){
        console.log($cedula);
        if($cedula!=undefined){
            personaCrudService.getCertificacionByBasicosIdCedula($cedula,$scope.modelo.idempresa,$auth.getToken()).then(function(response){
                    $scope.modelo.nombrepersona=response.data[0].nombres + " " + response.data[0].apellidos;
                     $scope.personaExiste=true;
                    if(response.data[0].certificado){
                        $scope.modelo.certificado=response.data[0].certificado;
                        $scope.tieneCertificado=true;
                        $scope.modelo.idpersona=  response.data[0].id;        
                    }else{
                        $scope.modelo.certificado="";
                        $scope.tieneCertificado=false;

                    }
                    if(response.data[0].trabajaactualmente=="Si"){
                       $scope.trabajaActualmente=true; 

                    }else{
                        $scope.trabajaActualmente=false;                        
                    }
                    if(response.data[0].trabajaactualmenteenlaempresa=="Si"){
                       $scope.trabajaActualmenteEnsuEmpresa=true; 

                    }else{
                        $scope.trabajaActualmenteEnsuEmpresa=false;                        
                    }
                    if(response.data[0].vencido=="Si"){
                       $scope.vencido=true; 

                    }else{
                        $scope.vencido=false;                        
                    }


            }).catch(function(err){
                $scope.modelo.nombrepersona= "";
                $scope.modelo.certificado="";
                $scope.modelo.trabajaActualmente="No";
                $scope.tieneCertificado=true;
                $scope.personaExiste=false;
                $scope.trabajaActualmente=false;
            });
           
        }    
    }


         $scope.validarFechaIngresoEdad= function(fecha){
            if(fecha){
                if(fecha.getTime()>Date.now()){
                    $scope.fechaIngresoMayor=true;
                }else{
                    $scope.fechaIngresoMayor=false;
                }
            }    
        };




    $scope.mostrarModulos = function($id){

        loginCrudService.getModulosChildByIdAndRol($auth.getToken(),$id).then(function(data){
            $rootScope.menu =data.data;
            $rootScope.mostrarMenu=true;
            $rootScope.mostrarRegresar=false;
            $rootScope.mostrarHome=true;

        }).catch(function(err){
            loginCrudService.getModulosByRol($auth.getToken()).then(function(data){
                $rootScope.menu =data.data;
                $rootScope.mostrarMenu=true;
                $rootScope.mostrarRegresar=false

                $rootScope.mostrarHome=true;
            });

        });    
    };
    if(angular.isDefined($cookieStore.get('idAplicacion'))){
        $scope.mostrarModulos($cookieStore.get('idAplicacion'));
    }    

    function SuccesSendData(result){
        angular.forEach(result, function(value, key) {
            messageBoxComunService.showDialog(null, null,value.mensaje.msg,null,'alert');
            $scope.modelo.id=value.mensaje.id;
            $scope.getDataGrid();
            $scope.tabSelectedIndex+=1;
        }); 
        initModelo();
        
    }

    function ErrorSendData(error){
            var cadenaMensaje="<ul class='list-group'>"
            angular.forEach(error, function(value, key) {
                cadenaMensaje+= "<li class='list-group-item list-group-item-warning'>"+value.mensaje +"</li>";
            });  
            cadenaMensaje+="</ul>"
            messageBoxComunService.showDialog(null, null,cadenaMensaje,null,'alert');
        
    }
    $scope.onSubmitVincular = function(){
                vincularCrudService.postVincularPersona($auth.getToken(),$scope.modelo).then(function(response){
                        var result= angular.fromJson(response.data); 
                        SuccesSendData(result);
                
                }, function(data) {
                    var error= angular.fromJson(data.data); 
                    ErrorSendData(error);
                }); 
              /*  empresaCrudService.putDataInformacionBasica($auth.getToken(),$scope.modelo).then(function(response){
                        
                        var result= angular.fromJson(response.data); 
                        SuccesSendData(result);

                }, function(data) {
                    var error= angular.fromJson(data.data); 
                    ErrorSendData(error);
                });
            */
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

    $scope.getDataGrid = function(){
        vincularCrudService.getPersonasVinculadas($auth.getToken(),$scope.modelo.idempresa).then(function(response){
            $scope.grid.data = response.data;
        }); 
    }

    $scope.showDesvincular = function(ev) {
        if($scope.selectedItem){
            if(!$scope.selectedItem.Egreso){
                    $mdDialog.show({
                      controller: DialogController,
                      templateUrl: 'empresas/mddialogdesvincular.html',
                      parent: angular.element(document.body),
                      targetEvent: ev,
                      clickOutsideToClose:true,
                      fullscreen: $scope.customFullscreen // Only for -xs, -sm breakpoints.
                    })
                    .then(function(answer) {
                        if($scope.selectedItem){                
                             $scope.modelo.id=$scope.selectedItem.id;
                             $scope.modelo.cedula=$scope.selectedItem.Cedula;                     
                             
                             if (answer.modelo!=undefined){
                                 $scope.modelo.fechaegreso= answer.modelo.fechaegreso;
                                 $scope.modelo.motivo=answer.modelo.motivo;
                                 vincularCrudService.putDesvincularPersona($auth.getToken(),$scope.modelo).then(function(response){
                                    var result= angular.fromJson(response.data); 
                                    SuccesSendData(result);
                                    $scope.getDataGrid();
                                    $scope.NoIngFechaEgreso=false;

                                }, function(data) {
                                    var error= angular.fromJson(data.data); 
                                    ErrorSendData(error);
                                });
                             }else{
                                $scope.NoIngFechaEgreso=true;
                             }       
                        }      
                    }, function() {

                      //$scope.status = 'You cancelled the dialog.';
                    });
            }else{
                messageBoxComunService.showDialog(null, null,"Ya el registro esta desvinculado",null,'alert');

            }

        }    
    };

    function DialogController($scope, $mdDialog) {
        $scope.hide = function() {
           $mdDialog.hide();
        };

        $scope.cancel = function() {
           $mdDialog.cancel();
        };

        $scope.answer = function() {
           $mdDialog.hide($scope);
        };
      }

    if(angular.isDefined($routeParams.id)){
        var id = $routeParams.id;
        $scope.modelo.id=id;
        angular.element(function () {
                  
        });
    }else{
    }    

}]);
