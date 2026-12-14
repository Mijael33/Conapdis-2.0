'use strict';

angular.module('webJbApp.empresaReporte').controller('empresaReporteCtrl',['$auth','$location','$rootScope','personaReporteCrudService','$scope','messageBoxComunService','$cookieStore','loginCrudService','catalogoService','$filter','$q','broadCastComunService','empresaCrudService','empresaReporteCrudService','config','$window',
function($auth,$location,$rootScope,personaReporteCrudService,$scope,messageBoxComunService,$cookieStore,loginCrudService,catalogoService,$filter,$q,broadCastComunService,empresaCrudService,empresaReporteCrudService,config,$window){
    $scope.setModelo= function(){

        $scope.modelo = {
            municipiodireccion:'',
            estadodireccion:'',
            sectordireccion: '',
            fechadesde:'',
            fechahasta:''
        };
    };
  
    $scope.descargar=false;
    $scope.parametrosDefinidos = [];
    $scope.valoresParametros = {};
    $scope.esSql = false;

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
        empresaCrudService.cargarEstados(id.id,catalogoService,$auth.getToken()).then(function(data){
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
            if(id==undefined)
                return;
            var deferred = $q.defer();
            if($scope.clear){   
                $scope.modelo.municipiodireccion=undefined;
                $scope.modelo.parroquiadireccion=undefined;
                $scope.arrayParroquiasDireccion=[];
                $scope.arraySectores=[];
            }    
            empresaCrudService.cargarMunicipios(id.id,catalogoService,$auth.getToken()).then(function(data){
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
            empresaCrudService.cargarParroquias(id.id,catalogoService,$auth.getToken()).then(function(data){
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
        empresaCrudService.cargarSectores(id.id,catalogoService,$auth.getToken()).then(function(data){
            if(!data.error){  
                $scope.arraySectores=data;
                deferred.resolve(data);
            }
        }).catch(function(err){
            $scope.arraySectores=[];
        });

        return deferred.promise;
        
    };


    /* $scope.onEs = function(){
        empresaReporteCrudService.getEmpresasByfechas($auth.getToken(),$scope.modelo.fechadesde,$scope.modelo.fechahasta,$scope.modelo.paisdireccion,$scope.modelo.estadodireccion,$scope.modelo.municipiodireccion).then(function(data){
            $scope.ruta= config.ipbackend+'/pwsbackend/web/bundles/pwsbackend/upload/excel/'+data.data.nombrearchivo;
            $scope.descargar=true;
        });
    
    }; */


    empresaReporteCrudService.getReportes().then(function(resp) {
        // Asegura que sea array, si viene como objeto con .data, usa eso
        var lista = Array.isArray(resp.data) ? resp.data : (resp.data && Array.isArray(resp.data.data) ? resp.data.data : []);
        $scope.reportes = lista;
        console.log(resp, $scope.reportes);
        $scope.reportesFiltrados = lista.filter(function(r) {
            return r.modulo_id === 1 && r.is_active;
        });
    });

    $scope.cargarDatosReporte = function() {
        if (!$scope.reporteSeleccionado) return;
        $scope.cargando = true;
        $scope.datos = [];
        $scope.columnas = [];
        $scope.parametrosDefinidos = [];
        $scope.valoresParametros = {};
        $scope.esSql = false;

        empresaReporteCrudService.getReporte($scope.reporteSeleccionado.id).then(function(resp) {
            var d = resp.data && resp.data.data ? resp.data.data : resp.data;
            $scope.esSql = !!d.is_sql;
            var params = Array.isArray(d.sql_parameters) ? d.sql_parameters : [];
            $scope.parametrosDefinidos = params;
            // Inicializar valores por defecto
            params.forEach(function(p){
                $scope.valoresParametros[p.name] = p.default_value != null ? p.default_value : '';
            });
            // Si es SQL y no requiere parámetros, ejecutar de una vez
            if ($scope.esSql && params.length === 0) {
                $scope.ejecutar();
            } else if (!$scope.esSql) {
                // Para visual, ejecutar de inmediato
                $scope.ejecutar();
            }
        }).finally(function(){
            $scope.cargando = false;
        });
    };   

    $scope.ejecutar = function(){
        if (!$scope.reporteSeleccionado) return;
        $scope.cargando = true;
        $scope.datos = [];
        $scope.columnas = [];
        var payload = $scope.esSql ? { parameters: angular.copy($scope.valoresParametros) } : { filters: {} };
        empresaReporteCrudService.ejecutarReporte($scope.reporteSeleccionado.id, payload).then(function(resp){
            var result = resp.data;
            if (result && result.data) {
                $scope.datos = result.data;
                $scope.columnas = result.columns || ($scope.datos.length ? Object.keys($scope.datos[0]) : []);
            } else {
                $scope.datos = [];
                $scope.columnas = [];
            }
        }).finally(function(){
            $scope.cargando = false;
        });
    };

     $scope.exportar = function(tipo) {
        if (!$scope.reporteSeleccionado) return;
        var params = $scope.esSql ? $scope.valoresParametros : {};
        var url = empresaReporteCrudService.exportarReporte($scope.reporteSeleccionado.id, tipo, params);
        $window.open(url, '_blank');
    };

}]);