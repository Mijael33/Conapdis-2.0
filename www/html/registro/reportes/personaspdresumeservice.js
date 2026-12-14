'use strict';
angular.module('webJbApp.personaReportePd')
    .service('personaReportePdCrudService', ['$http','config','$q','$filter' ,function ($http,config,$q,$filter) {
        this.getPersonasByfechas= function (token,fechadesde,fechahasta,pais,estado,municipio,parroquia,sector) {
            var fechadesdeC =   fechadesde.getFullYear() + "-"  + (fechadesde.getMonth() + 1)  +  "-" + fechadesde.getDate();
            var fechahastaC =   fechahasta.getFullYear() + "-" + (fechahasta.getMonth() +  1) +  "-" + fechahasta.getDate();
            var urlBase =  config.host+'/estadisticas/resumen/personasregistradas' + '?bearer=' + token + '&fechadesde=' + 
            fechadesdeC + '&fechahasta='  + fechahastaC + '&pais='  + pais.id + '&estado='  + estado.id;
            return $http.get(urlBase,{transformResponse: function(data) {  
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };
 }]);

