'use strict';
angular.module('webJbApp.empresaReporte')
    .service('empresaReporteCrudService', ['$http','config','$q','$filter' ,function ($http,config,$q,$filter) {
        
        this.getEmpresasByfechas= function (token,fechadesde,fechahasta,pais,estado,municipio) {

            var fechadesdeC =   fechadesde.getFullYear() + "-"  + (fechadesde.getMonth() + 1)  +  "-" + fechadesde.getDate();
            var fechahastaC =   fechahasta.getFullYear() + "-" + (fechahasta.getMonth() +  1) +  "-" + fechahasta.getDate();
            var urlBase =  config.host+'/estadisticas/resumen/empresasregistradas' + '?bearer=' + token + '&fechadesde=' + 
            fechadesdeC + '&fechahasta='  + fechahastaC + '&pais='  + pais.id + '&estado='  + estado.id + '&municipio='  + municipio.id;
            return $http.get(urlBase,{transformResponse: function(data) {  
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };

        // Métodos agregados para reportes
        this.getReportes = function () {
            var urlBase = config.host +'/reportes?modulo=1';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.getReporte = function (reporteId) {
            var urlBase = config.host +'/reportes/' + reporteId;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.ejecutarReporte = function (reporteId, payload) {
            var urlBase = config.host +'/reportes/' + reporteId + '/execute';
            return $http.post(urlBase, payload || {}, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.exportarReporte = function (reporteId, tipo, parametros) {
            // Si necesitas una llamada AJAX, descomenta y ajusta:
            // var urlBase = '/api/v1/reportes/' + reporteId + '/export/' + tipo;
            // return $http.get(urlBase, {
            //     responseType: 'arraybuffer',
            //     transformResponse: function (data) { return data; }
            // });
            // Si solo necesitas la URL:
            var url = config.host + '/reportes/' + reporteId + '/export/' + tipo;
            if (parametros && Object.keys(parametros).length) {
                var q = [];
                // Solo se envían parámetros (para SQL); si se requieren filtros para visuales, adaptar aquí
                q.push('parameters=' + encodeURIComponent(angular.toJson(parametros)));
                url += '?' + q.join('&');
            }
            return url;
        };


 }]);

