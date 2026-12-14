/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
'use strict';
angular.module('webextendmodule').constant('config', {
    host: 'pwsbackend',
    enviroment:'',
    ipbackend:'http://conapdis.test',
    moduloUrlUploadSeguridad : '/pwsbackend/seguridad/image',
})   .config(
    /**
        * @function Anonima (Config)
        * @param {Servicio-angular} $routeProvider Gestor URL
        * @param {Servicio-angular} $authProvider Servicio de Autenticacion basado en token (satellizer)
        * @param {objeto} config constantes del sistema
        * @param {Servicio-angular} $translateProvider Servicio de Internacionalización
        * @param {servicio-angular} $httpProvider cambiar el comportamiento predeterminado del $http service.
     */

    

    function($routeProvider,$authProvider,config,$mdDateLocaleProvider) {
                $mdDateLocaleProvider.formatDate = function(date) {
            if(angular.isDate(date)){
                return moment(date).format('DD/MM/YYYY');
            }
            return '';
        };

        
    }

).run(
        /**
            * @function callback (Run)
            * @param {Scope} $rootScope (Scope principal del Sistema )
        */

           
);
    