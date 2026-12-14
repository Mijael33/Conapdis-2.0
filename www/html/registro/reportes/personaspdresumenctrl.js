'use strict';

angular.module('webJbApp.personaReportePd').controller('personaReportePdCtrl',['$auth','$location','$rootScope','personaReporteCrudService','$scope','messageBoxComunService','$cookieStore','loginCrudService','catalogoService','$filter','$q','broadCastComunService','personaCrudService','personaReportePdCrudService','config',function($auth,$location,$rootScope,personaReporteCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,personaCrudService,personaReportePdCrudService,config){
    $scope.setModelo= function(){

        $scope.modelo = {
            paisdireccion:{"id":1},
            estadodireccion:'',
            municipiodireccion:'',
            parroquiadireccion:'',
            sectordireccion: '',
            fechadesde:'',
            fechahasta:''
        };
    };
  
  $scope.descargar=false;
    $scope.setModelo();

    catalogoService.getPais($auth.getToken()).then(function(response){
        $scope.arrayPaisDireccion = response.data;
    }).catch(function(err){
        console.log(err);
    });   
    $scope.cargarEstados= function(id){
        var deferred = $q.defer();
        if(id.valor=="Venezuela"){
            $scope.validarDireccion=true;
        }else{
            $scope.validarDireccion=false;
        }
        if($scope.clear){   
            $scope.modelo.estadodireccion=undefined;
            $scope.modelo.municipiodireccion=undefined;
            $scope.modelo.parroquiadireccion=undefined;
            $scope.arrayMunicipiosDireccion=[];
            $scope.arrayParroquiasDireccion=[];
            $scope.arraySectores=[];
    
        }    
        personaCrudService.cargarEstados(id.id,catalogoService,$auth.getToken()).then(function(data){
            if(!data.error){  
                $scope.arrayEstadosDireccion=data;
                deferred.resolve(data);
            }else{
                $scope.arrayEstadosDireccion=[];
            }    
        }).catch(function(err){
            $scope.arrayEstadosDireccion=[];
            $scope.modelo.estadodireccion=undefined;
            $scope.modelo.municipiodireccion=undefined;
            $scope.modelo.parroquiadireccion=undefined;
        });
        return deferred.promise;

    };

    $scope.cargarMunicipios= function(id){
        console.log(id)
        console.log($scope.modelo.estadodireccion)
            if(id==undefined)
                return;
            var deferred = $q.defer();
            if($scope.clear){   
                $scope.modelo.municipiodireccion=undefined;
                $scope.modelo.parroquiadireccion=undefined;
                $scope.arrayParroquiasDireccion=[];
                $scope.arraySectores=[];
            }    
            personaCrudService.cargarMunicipios(id.id,catalogoService,$auth.getToken()).then(function(data){
                if(!data.error){  
                    $scope.arrayParroquiasDireccion=[];
                    $scope.arrayMunicipiosDireccion=data;
                    deferred.resolve(data);
                }else{
                    $scope.arrayMunicipiosDireccion=[];
                }    
            }).catch(function(err){
                $scope.arrayMunicipiosDireccion=[];
                //console.log(err);
            });
            return deferred.promise;        
    };

    $scope.cargarParroquias= function(id){
            if(id==undefined)
                return;

            var deferred = $q.defer();        
            if($scope.clear){           
                $scope.modelo.parroquiadireccion=undefined;
                $scope.arraySectores=[];
            }    
            personaCrudService.cargarParroquias(id.id,catalogoService,$auth.getToken()).then(function(data){
                if(!data.error){  
                   $scope.arrayParroquiasDireccion=data;
                   deferred.resolve(data);
                }else{
                    $scope.arrayParroquiasDireccion=[];
                }   
            }).catch(function(err){
                $scope.arrayParroquiasDireccion=[];
                console.log(err);
            });
            return deferred.promise;        
    };

    $scope.cargarSectores= function(id){
        if(id==undefined)
            return;

        var deferred = $q.defer();        
        if($scope.clear){           
            $scope.modelo.sector=undefined;
        }    
        personaCrudService.cargarSectores(id.id,catalogoService,$auth.getToken()).then(function(data){
            if(!data.error){  
                $scope.arraySectores=data;
                deferred.resolve(data);
            }
        }).catch(function(err){
            $scope.arraySectores=[];
        });

        return deferred.promise;
        
    };


    $scope.onEs = function(){console.log($scope.modelo)
            personaReportePdCrudService.getPersonasByfechas($auth.getToken(),$scope.modelo.fechadesde,$scope.modelo.fechahasta,$scope.modelo.paisdireccion,$scope.modelo.estadodireccion).then(function(data){
                console.log(data);
                console.log(data.data);
                if(data.data.error){
                    messageBoxComunService.showDialog(null, null,data.data.error,null,'alert');
                    $scope.descargar=false;
                }else{
                    $scope.ruta= config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/excel/'+data.data.nombrearchivo;
                    $scope.descargar=true;
                }
      
            });
    
    };




    $scope.onSubmit = function(){

    	personaReportePdCrudService.getPersonasByfechas($auth.getToken(),$scope.modelo.fechadesde,
            $scope.modelo.fechahasta,$scope.modelo.paisdireccion,$scope.modelo.estadodireccion,$scope.modelo.municipiodireccion,
            $scope.modelo.parroquiadireccion,$scope.modelo.sectordireccion).then(function(data){
            if(!data.data.error){
                
                var fechadesdeC =   $scope.modelo.fechadesde.getFullYear() + "-"  + ($scope.modelo.fechadesde.getMonth() + 1)  +  "-" + $scope.modelo.fechadesde.getDate();
         
                var fechahastaC =   $scope.modelo.fechahasta.getFullYear() + "-" + ($scope.modelo.fechahasta.getMonth() +  1) +  "-" + $scope.modelo.fechahasta.getDate();
               
                var dd = {
                    content: 	
                    [
                    	{
    						columns: [
    							    {image: 'logo',width: 100,height: 100},
    							    {image: 'cintillo',width: 600,height: 50},
    			        
    						]
    					},
    					{
    						text: 'Personas Con Discapacidades Registradas',
    						style: 'header'
    					},
                        {
                            text: 'Desde '+ fechadesdeC+ ' Hasta' + fechahastaC ,
                            style: {                            
                                fontSize: 14,
                                alignment: 'center',
                                margin: [0, 0, 0, 0]
                            }
                        },

    					{style: 'superMargin',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableBody(data)}},

                        {
                            text: 'Personas Calificadas' ,
                            style:'titulossub',
                        },
                        {style: 'superMarginNoCalifica',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableNoCalificados(data)}},
                         {
                            text: 'Personas Certificadas' ,
                            style:'titulossub',
                        },
                        {style: 'superMargin',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableCertificados(data)}},

                         {
                            text: 'Etnias' ,
                            style:'titulossub',
                        },
                        {style: 'superMargin',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableEtnias(data)}},

                         {
                            text: 'Encamados' ,
                            style:'titulossub',
                        },
                        {style: 'superMargin',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableEncamados(data)}},

                         {
                            text: 'Embarazadas' ,
                            style:'titulossub',
                        },
                        {style: 'superMargin',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableEmbarazadas(data)}},

                         {
                            text: 'Milicianos' ,
                            style:'titulossub',
                        },
                        {style: 'superMargin',table: {headerRows: 1,widths: [80,95, 95,95,95,95,95],body: $scope.buildTableEmbarazadas(data)}},


                    ],
                    styles: {
                        header: {
                            fontSize: 16,
                            bold: true,
                            alignment: 'left',
                            margin: [240, 0, 0, 0]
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
                            margin: [150, 20, 100, 0],
                            fontSize: 10
                        },
                        superMarginNoCalifica: {
                            margin: [80, 20, 100, 0],
                            fontSize: 14
                        },
                        titulossub: {
                            margin: [300, 20, 100, 0],
                            fontSize: 14,
                            bold: true,

                        },
                        tableHeader: {
                            width: [20],
                            fontSize: 10,
                              bold: true,
                              alignment: 'center',
                        },
                        tableHeaderSinRegistro: {
                            width: [100],
                            fontSize: 10,
                              bold: true,
                              alignment: 'center',
                        },

                    },
                    defaultStyle: {
                        columnGap: 1
                    },
                    pageSize: 'LETTER',
                    pageOrientation: 'landscape',
                    pageMargins: [ 5, 15, 40, 60 ],
                    images: {
                        logo: 'data:image/png;base64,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',
                        cintillo: '',                   }

                }
                pdfMake.createPdf(dd).download();
            }else{
                messageBoxComunService.showDialog(null, null,"No se encontraron registros",null,'alert');

            }    


    	});


    };    

    $scope.buildTableBody= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: 'Genero', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.TotalRegistrados,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.nombre) ? value.nombre : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   

                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }


    $scope.buildTableNoCalificados= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: 'Genero', style:'tableHeader'},
                           {text: '¿Calificada?', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.NoCalifican,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.nombre) ? value.nombre : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.calificada) ? value.calificada : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   

                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }

    $scope.buildTableCertificados= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: 'Genero', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.Certificadas,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.nombre) ? value.nombre : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   

                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }

    $scope.buildTableEtnias= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: 'Genero', style:'tableHeader'},
                           {text: 'Etnias', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.Etnias,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.nombre) ? value.nombre : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.etnias) ? value.etnias : "", style: {fontSize: 8,alignment: 'center'}},   

                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   

                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }
    $scope.buildTableEncamados= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: 'Genero', style:'tableHeader'},
                           {text: '¿Encamados?', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.Encamados,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.nombre) ? value.nombre : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.encamado) ? value.encamado : "", style: {fontSize: 8,alignment: 'center'}},   

                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   

                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }

    $scope.buildTableEmbarazadas= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: '¿Embarazada?', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.Embarazadas,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.embarazada) ? value.embarazada : "", style: {fontSize: 8,alignment: 'center'}},   

                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   

                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }

    $scope.buildTableEmbarazadas= function(data) {
        var body = [];
        var dataRow=[];
                body.push([
                           {text: 'Estado', style: 'tableHeader'},
                           {text: 'Municipio', style: 'tableHeader'},
                           {text: 'Parroquia', style:'tableHeader'},
                           {text: 'Genero', style:'tableHeader'},
                           {text: '¿Miliciano?', style:'tableHeader'},
                           {text: 'Total', style:'tableHeader'}]);
                angular.forEach(data.data.Milicianos,function(value) {
                    dataRow = [
                         {text: (value.estado) ? value.estado : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.municipio) ? value.municipio : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.parroquia) ? value.parroquia : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.nombre) ? value.nombre : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.miliciano) ? value.miliciano : "", style: {fontSize: 8,alignment: 'center'}},   
                         {text: (value.total) ? value.total : "", style: {fontSize: 8,alignment: 'center'}},   
                    ];
                    
                    body.push(dataRow);
                });
        return body;
    }

}]);