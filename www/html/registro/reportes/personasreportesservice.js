'use strict';
angular.module('webJbApp.personaReporte')
    .service('personaReporteCrudService', ['$http','config','$q','$filter' ,function ($http,config,$q,$filter) {
        

        this.getPersonasByfechas= function (token,fechadesde,fechahasta) {
        	var fechadesdeC =   fechadesde.getFullYear() + "-"  + (fechadesde.getMonth() + 1)  +  "-" + fechadesde.getDate();
            var fechahastaC =   fechahasta.getFullYear() + "-" + (fechahasta.getMonth() +  1) +  "-" + fechahasta.getDate();
             var urlBase =  config.host+'/personadiscapacidad/byfechas' + '?bearer=' + token + '&fechadesde=' + 
            fechadesdeC + '&fechahasta='  + fechahastaC  ;
            return $http.get(urlBase,{transformResponse: function(data) {  
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };


        this.getPersonasExcel= function (token,fechadesde,fechahasta,estado,municipio) {
            var fechadesdeC =   fechadesde.getFullYear() + "-"  + (fechadesde.getMonth() + 1)  +  "-" + fechadesde.getDate();
            var fechahastaC =   fechahasta.getFullYear() + "-" + (fechahasta.getMonth() +  1) +  "-" + fechahasta.getDate();
             var urlBase =  config.host+'/estadisticas/excel/personasregistradas?fechadesde=' + 
            fechadesdeC + '&fechahasta='  + fechahastaC + '&estado='  + estado.id + '&municipio='  + municipio.id  ;
             return $http.get(urlBase,{transformResponse: function(data) {  
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
 }]);

